<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgressController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $quizAttempts = $user->quizAttempts()->with('quiz.topic')->orderBy('created_at')->get();
        $scenarioAttempts = $user->scenarioAttempts()->with(['scenario.topic', 'option'])->latest()->get();
        $lessonCompletions = $user->lessonCompletions()->with('lesson.topic')->latest('completed_at')->get();

        // Data for the Chart.js line chart (quiz scores over time).
        $chart = [
            'labels' => $quizAttempts->map(fn ($a) => $a->created_at->format('M d').' · '.$a->quiz->topic->name)->values(),
            'scores' => $quizAttempts->pluck('score')->values(),
            'passing' => $quizAttempts->map(fn ($a) => $a->quiz->passing_score)->values(),
        ];

        return view('learn.progress', [
            'quizAttempts' => $quizAttempts->sortByDesc('created_at'),
            'scenarioAttempts' => $scenarioAttempts,
            'lessonCompletions' => $lessonCompletions,
            'chart' => $chart,
        ]);
    }
}
