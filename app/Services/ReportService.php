<?php

namespace App\Services;

use App\Models\Department;
use App\Models\ExamAttempt;
use App\Models\InboxAttempt;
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
        $inbox = $this->inboxStats();
        $exam = $this->examStats();

        return [
            'summary' => [
                'total_learners' => $this->learnerIds->count(),
                'completion_rate' => $this->completionRate($this->learnerIds, $this->topics),
                'average_score' => round((float) $quizAttempts->avg('score'), 1),
                'quiz_attempts' => $quizAttempts->count(),
                'pass_rate' => $this->percent($quizAttempts->where('passed', true)->count(), $quizAttempts->count()),
                'scenario_attempts' => $scenarioAttempts->count(),
                'unsafe_rate' => $this->percent($scenarioAttempts->where('is_safe', false)->count(), $scenarioAttempts->count()),
                'inbox_attempts' => $inbox['attempts'],
                'phishing_detection_rate' => $inbox['detection_rate'],
                'exam_attempts' => $exam['attempts'],
                'exam_average_score' => $exam['average_score'],
                'exam_pass_rate' => $exam['pass_rate'],
                'pending_recommendations' => $this->recommendations('pending'),
                'completed_recommendations' => $this->recommendations('completed'),
            ],
            'by_topic' => $this->byTopic(),
            'by_department' => $this->byDepartment(),
            'most_missed' => $this->mostMissedQuestions(),
            'at_risk' => $this->atRiskLearners(),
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

    /**
     * Phishing inbox simulation: detection rate = phishing emails correctly flagged / phishing emails seen.
     * Uses the emails of the selected topic(s).
     */
    private function inboxStats(): array
    {
        $phishingAnswers = DB::table('inbox_attempt_answers')
            ->join('inbox_attempts', 'inbox_attempts.id', '=', 'inbox_attempt_answers.inbox_attempt_id')
            ->join('inbox_emails', 'inbox_emails.id', '=', 'inbox_attempt_answers.inbox_email_id')
            ->whereIn('inbox_attempts.user_id', $this->learnerIds)
            ->whereIn('inbox_emails.topic_id', $this->topics->pluck('id'))
            ->where('inbox_emails.is_phishing', true);
        $this->applyDates($phishingAnswers, 'inbox_attempts.created_at');

        $attempts = InboxAttempt::whereIn('user_id', $this->learnerIds);
        $this->applyDates($attempts, 'created_at');

        $seen = (clone $phishingAnswers)->count();
        $caught = (clone $phishingAnswers)->where('inbox_attempt_answers.marked_phishing', true)->count();

        return ['attempts' => $attempts->count(), 'detection_rate' => $this->percent($caught, $seen)];
    }

    /** Final exam results (the exam covers every topic, so the topic filter does not apply). */
    private function examStats(): array
    {
        $query = ExamAttempt::whereIn('user_id', $this->learnerIds)->whereNotNull('submitted_at');
        $this->applyDates($query, 'submitted_at');
        $attempts = $query->get(['score', 'passed']);

        return [
            'attempts' => $attempts->count(),
            'average_score' => round((float) $attempts->avg('score'), 1),
            'pass_rate' => $this->percent($attempts->where('passed', true)->count(), $attempts->count()),
        ];
    }

    /**
     * "Overall risky behavior" from the proposal: learners who need attention now.
     * A learner is at risk when they have 2+ pending follow-ups, an average latest quiz score below 70%,
     * or missed phishing emails in their latest inbox simulation.
     */
    private function atRiskLearners(): array
    {
        $topicIds = $this->topics->pluck('id');
        $quizIds = $this->topics->pluck('quiz.id')->filter();

        return User::learners()
            ->whereIn('id', $this->learnerIds)
            ->with([
                'department',
                'recommendations' => fn ($q) => $q->pending()->whereIn('topic_id', $topicIds)->with('topic:id,name'),
                'quizAttempts' => fn ($q) => $q->whereIn('quiz_id', $quizIds)->latest('id'),
                'inboxAttempts' => fn ($q) => $q->latest('id'),
            ])
            ->get()
            ->map(function (User $learner) {
                $latestScores = $learner->quizAttempts->unique('quiz_id')->pluck('score');
                $average = $latestScores->isNotEmpty() ? (int) round($latestScores->avg()) : null;
                $missed = (int) ($learner->inboxAttempts->first()?->missed_phishing ?? 0);
                $pending = $learner->recommendations;

                $reasons = [];
                if ($pending->count() >= 2) {
                    $reasons[] = $pending->count().' pending follow-ups';
                }
                if ($average !== null && $average < 70) {
                    $reasons[] = "average quiz score {$average}%";
                }
                if ($missed > 0) {
                    $reasons[] = "missed {$missed} phishing email(s)";
                }

                return [
                    'name' => $learner->name,
                    'department' => $learner->department?->name ?? '-',
                    'pending_topics' => $pending->pluck('topic.name')->implode(', '),
                    'average_score' => $average,
                    'reasons' => implode('; ', $reasons),
                    'risk' => $pending->count() * 2 + ($average !== null && $average < 70 ? 2 : 0) + ($missed > 0 ? 1 : 0),
                ];
            })
            ->filter(fn ($row) => $row['reasons'] !== '')
            ->sortByDesc('risk')
            ->take(10)
            ->values()
            ->map(fn ($row) => collect($row)->except('risk')->all())
            ->all();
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
