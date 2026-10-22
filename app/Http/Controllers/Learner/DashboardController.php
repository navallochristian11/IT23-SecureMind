<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Topics assigned to this learner (directly or through their department), keyed by topic.
        $assignments = Assignment::forUser($user)->orderBy('due_date')->get()->keyBy('topic_id');

        // Latest answer per scenario (to show "1 of 2 scenarios answered safely").
        $latestScenarioAnswers = $user->scenarioAttempts()->latest('id')->get()->unique('scenario_id')->keyBy('scenario_id');

        $cards = Topic::with(['quiz', 'scenarios:id,topic_id'])->orderBy('id')->get()->map(function (Topic $topic) use ($user, $assignments, $latestScenarioAnswers) {
            $answered = $topic->scenarios->filter(fn ($s) => $latestScenarioAnswers->has($s->id));

            return [
                'topic' => $topic,
                'progress' => $user->topicProgress($topic),
                'latest_attempt' => $user->latestQuizAttempt($topic),
                'scenarios_total' => $topic->scenarios->count(),
                'scenarios_answered' => $answered->count(),
                'scenarios_safe' => $answered->filter(fn ($s) => $latestScenarioAnswers[$s->id]->is_safe)->count(),
                'assignment' => $assignments->get($topic->id),
                'completed' => $user->hasCompletedTopic($topic),
            ];
        });

        $pendingRecommendations = $user->recommendations()->pending()->with('topic')->latest()->get();

        return view('learn.dashboard', [
            'cards' => $cards,
            'pendingRecommendations' => $pendingRecommendations,
            'stats' => [
                'lessons_done' => $user->lessonCompletions()->count(),
                'quizzes_passed' => $user->quizAttempts()->where('passed', true)->distinct('quiz_id')->count('quiz_id'),
                'certificates' => $cards->where('completed', true)->count(),
                'pending' => $pendingRecommendations->count(),
            ],
        ]);
    }
}
