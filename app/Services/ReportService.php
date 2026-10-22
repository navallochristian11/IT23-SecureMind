<?php

namespace App\Services;

use App\Models\Department;
use App\Models\LessonCompletion;
use App\Models\QuizAttempt;
use App\Models\Recommendation;
use App\Models\ScenarioAttempt;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Builds the aggregate report (used by the Reports page, the PDF export and the CSV export).
 * Filters: department_id, topic_id, from (Y-m-d), to (Y-m-d). Only learners are counted.
 */
class ReportService
{
    private array $filters;
    private Collection $learnerIds;
    private Collection $topics;

    public function build(array $filters): array
    {
        $this->filters = $filters;

        $this->learnerIds = User::learners()
            ->when($filters['department_id'] ?? null, fn ($q, $id) => $q->where('department_id', $id))
            ->pluck('id');

        $this->topics = Topic::with(['regularLessons:id,topic_id', 'quiz:id,topic_id', 'scenarios:id,topic_id'])
            ->when($filters['topic_id'] ?? null, fn ($q, $id) => $q->where('id', $id))
            ->orderBy('id')
            ->get();

        $quizAttempts = $this->quizAttempts($this->learnerIds, $this->topics);
        $scenarioAttempts = $this->scenarioAttempts($this->learnerIds, $this->topics);

        return [
            'summary' => [
                'total_learners' => $this->learnerIds->count(),
                'completion_rate' => $this->completionRate($this->learnerIds, $this->topics),
                'average_score' => round((float) $quizAttempts->avg('score'), 1),
                'quiz_attempts' => $quizAttempts->count(),
                'pass_rate' => $this->percent($quizAttempts->where('passed', true)->count(), $quizAttempts->count()),
                'scenario_attempts' => $scenarioAttempts->count(),
                'unsafe_rate' => $this->percent($scenarioAttempts->where('is_safe', false)->count(), $scenarioAttempts->count()),
                'pending_recommendations' => $this->recommendations('pending'),
                'completed_recommendations' => $this->recommendations('completed'),
            ],
            'by_topic' => $this->byTopic(),
            'by_department' => $this->byDepartment(),
            'most_missed' => $this->mostMissedQuestions(),
        ];
    }

    /** Human-readable description of the active filters (for PDF/CSV headers). */
    public function describeFilters(array $filters): string
    {
        $parts = [
            'Department: '.(isset($filters['department_id']) ? Department::find($filters['department_id'])?->name : 'All'),
            'Topic: '.(isset($filters['topic_id']) ? Topic::find($filters['topic_id'])?->name : 'All'),
            'Date range: '.($filters['from'] ?? 'start').' to '.($filters['to'] ?? 'today'),
        ];

        return implode(' | ', $parts);
    }

    // ------------------------------------------------------------------

    private function byTopic(): array
    {
        return $this->topics->map(function (Topic $topic) {
            $topicOnly = collect([$topic]);
            $attempts = $this->quizAttempts($this->learnerIds, $topicOnly);
            $scenarios = $this->scenarioAttempts($this->learnerIds, $topicOnly);

            return [
                'topic' => $topic->name,
                'completion_rate' => $this->completionRate($this->learnerIds, $topicOnly),
                'average_score' => round((float) $attempts->avg('score'), 1),
                'quiz_attempts' => $attempts->count(),
                'pass_rate' => $this->percent($attempts->where('passed', true)->count(), $attempts->count()),
                'unsafe_rate' => $this->percent($scenarios->where('is_safe', false)->count(), $scenarios->count()),
            ];
        })->all();
    }

    private function byDepartment(): array
    {
        return Department::orderBy('name')
            ->when($this->filters['department_id'] ?? null, fn ($q, $id) => $q->where('id', $id))
            ->get()
            ->map(function (Department $department) {
                $ids = User::learners()->where('department_id', $department->id)->pluck('id');
                $attempts = $this->quizAttempts($ids, $this->topics);

                return [
                    'department' => $department->name,
                    'learners' => $ids->count(),
                    'completion_rate' => $this->completionRate($ids, $this->topics),
                    'average_score' => round((float) $attempts->avg('score'), 1),
                ];
            })->all();
    }

    /** Top 10 questions answered wrong most often - shows where awareness is weakest. */
    private function mostMissedQuestions(): array
    {
        $query = DB::table('attempt_answers')
            ->join('quiz_attempts', 'quiz_attempts.id', '=', 'attempt_answers.quiz_attempt_id')
            ->join('questions', 'questions.id', '=', 'attempt_answers.question_id')
            ->join('quizzes', 'quizzes.id', '=', 'questions.quiz_id')
            ->join('topics', 'topics.id', '=', 'quizzes.topic_id')
            ->whereIn('quiz_attempts.user_id', $this->learnerIds)
            ->whereIn('quizzes.topic_id', $this->topics->pluck('id'))
            ->groupBy('questions.id', 'questions.question_text', 'topics.name')
            ->selectRaw('questions.question_text, topics.name as topic, COUNT(*) as answered, SUM(CASE WHEN attempt_answers.is_correct = 0 THEN 1 ELSE 0 END) as wrong')
            ->havingRaw('SUM(CASE WHEN attempt_answers.is_correct = 0 THEN 1 ELSE 0 END) > 0')
            ->orderByDesc('wrong')
            ->limit(10);

        $this->applyDates($query, 'quiz_attempts.created_at');

        return $query->get()->map(fn ($row) => [
            'question' => $row->question_text,
            'topic' => $row->topic,
            'wrong' => (int) $row->wrong,
            'answered' => (int) $row->answered,
            'miss_rate' => $this->percent((int) $row->wrong, (int) $row->answered),
        ])->all();
    }

    /** Completion rate = lessons completed / (learners x regular lessons) x 100. */
    private function completionRate(Collection $learnerIds, Collection $topics): float
    {
        $lessonIds = $topics->flatMap->regularLessons->pluck('id');
        $required = $learnerIds->count() * $lessonIds->count();

        if ($required === 0) {
            return 0;
        }

        $query = LessonCompletion::whereIn('user_id', $learnerIds)->whereIn('lesson_id', $lessonIds);
        $this->applyDates($query, 'completed_at');

        return $this->percent($query->count(), $required);
    }

    private function quizAttempts(Collection $learnerIds, Collection $topics): Collection
    {
        $query = QuizAttempt::whereIn('user_id', $learnerIds)
            ->whereIn('quiz_id', $topics->pluck('quiz.id')->filter());
        $this->applyDates($query, 'created_at');

        return $query->get(['score', 'passed']);
    }

    private function scenarioAttempts(Collection $learnerIds, Collection $topics): Collection
    {
        $query = ScenarioAttempt::whereIn('user_id', $learnerIds)
            ->whereIn('scenario_id', $topics->flatMap->scenarios->pluck('id'));
        $this->applyDates($query, 'created_at');

        return $query->get(['is_safe']);
    }

    private function recommendations(string $status): int
    {
        $query = Recommendation::where('status', $status)
            ->whereIn('user_id', $this->learnerIds)
            ->whereIn('topic_id', $this->topics->pluck('id'));
        $this->applyDates($query, 'created_at');

        return $query->count();
    }

    /** Apply the optional from/to date filter (inclusive) to a query. */
    private function applyDates($query, string $column): void
    {
        if (! empty($this->filters['from'])) {
            $query->where($column, '>=', Carbon::parse($this->filters['from'])->startOfDay());
        }
        if (! empty($this->filters['to'])) {
            $query->where($column, '<=', Carbon::parse($this->filters['to'])->endOfDay());
        }
    }

    private function percent(int|float $part, int|float $total): float
    {
        return $total > 0 ? round($part / $total * 100, 1) : 0;
    }
}
