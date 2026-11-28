<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Learner monitoring table: completion %, latest scores and pending recommendations. */
class MonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $topics = Topic::with(['regularLessons:id,topic_id', 'quiz:id,topic_id'])->orderBy('id')->get();
        $selectedTopic = $request->topic_id ? $topics->firstWhere('id', (int) $request->topic_id) : null;
        $scopeTopics = $selectedTopic ? collect([$selectedTopic]) : $topics;

        $lessonIds = $scopeTopics->flatMap->regularLessons->pluck('id');
        $quizIds = $scopeTopics->pluck('quiz.id')->filter();

        $learners = User::learners()
            ->with([
                'department',
                'lessonCompletions' => fn ($q) => $q->whereIn('lesson_id', $lessonIds),
                'quizAttempts' => fn ($q) => $q->whereIn('quiz_id', $quizIds)->latest('id'),
                'recommendations' => fn ($q) => $q->pending()->whereIn('topic_id', $scopeTopics->pluck('id'))->with('topic'),
                'inboxAttempts' => fn ($q) => $q->latest('id'),
                'examAttempts' => fn ($q) => $q->whereNotNull('submitted_at'),
            ])
            ->when($request->department_id, fn ($q, $id) => $q->where('department_id', $id))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate(15)->withQueryString();

        $learners->getCollection()->transform(function (User $learner) use ($lessonIds) {
            // Latest attempt per quiz, then their average.
            $latestPerQuiz = $learner->quizAttempts->unique('quiz_id');

            $learner->completion = $lessonIds->count()
                ? (int) round($learner->lessonCompletions->count() / $lessonIds->count() * 100) : 0;
            $learner->latest_score = $latestPerQuiz->count() ? (int) round($latestPerQuiz->avg('score')) : null;
            $learner->quizzes_taken = $latestPerQuiz->count();
            $learner->latest_inbox = $learner->inboxAttempts->first();
            $learner->best_exam = $learner->examAttempts->max('score');
            $learner->exam_passed = $learner->examAttempts->contains('passed', true);

            return $learner;
        });

        return view('manage.monitoring', [
            'learners' => $learners,
            'topics' => $topics,
            'departments' => Department::orderBy('name')->get(),
            'selectedTopic' => $selectedTopic,
        ]);
    }
}
