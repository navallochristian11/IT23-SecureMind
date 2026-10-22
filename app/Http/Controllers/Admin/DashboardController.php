<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\QuizAttempt;
use App\Models\Recommendation;
use App\Models\Topic;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\View\View;

/** Administrator dashboard: institution-wide overview with quick links. */
class DashboardController extends Controller
{
    public function index(ReportService $reports): View
    {
        $report = $reports->build([]);

        return view('admin.dashboard', [
            'counts' => [
                'users' => User::count(),
                'learners' => User::learners()->count(),
                'trainers' => User::where('role', 'trainer')->count(),
                'departments' => Department::count(),
                'topics' => Topic::count(),
            ],
            'summary' => $report['summary'],
            'byTopic' => $report['by_topic'],
            'recentUsers' => User::with('department')->latest()->take(5)->get(),
            'recentAttempts' => QuizAttempt::with(['user', 'quiz.topic'])->latest()->take(5)->get(),
            'pendingByTopic' => Recommendation::pending()->with('topic')->get()->groupBy('topic.name')->map->count(),
        ]);
    }
}
