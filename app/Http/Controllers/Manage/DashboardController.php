<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Recommendation;
use App\Models\Scenario;
use App\Models\ScenarioAttempt;
use App\Models\User;
use Illuminate\View\View;

/** Trainer dashboard: content counts and the latest learner activity. */
class DashboardController extends Controller
{
    public function index(): View
    {
        return view('manage.dashboard', [
            'stats' => [
                'learners' => User::learners()->count(),
                'lessons' => Lesson::count(),
                'questions' => Question::count(),
                'scenarios' => Scenario::count(),
                'average_score' => round((float) QuizAttempt::avg('score'), 1),
                'pending' => Recommendation::pending()->count(),
            ],
            'recentQuizzes' => QuizAttempt::with(['user', 'quiz.topic'])->latest()->take(8)->get(),
            'recentUnsafe' => ScenarioAttempt::with(['user', 'scenario.topic'])->where('is_safe', false)->latest()->take(8)->get(),
        ]);
    }
}
