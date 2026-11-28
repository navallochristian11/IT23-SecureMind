<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\QuizAttempt;
use App\Models\Recommendation;
use App\Models\Topic;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\View\View;

/** Administrator dashboard: institution-wide overview, security alerts and quick links. */
class DashboardController extends Controller
{
    public function index(ReportService $reports): View
    {
        $report = $reports->build([]);
        $since = now()->subDay();

        return view('admin.dashboard', [
            'counts' => [
                'users' => User::count(),
                'learners' => User::learners()->count(),
                'trainers' => User::where('role', 'trainer')->count(),
                'departments' => Department::count(),
                'topics' => Topic::count(),
                'inactive' => User::where('is_active', false)->count(),
            ],
            'summary' => $report['summary'],
            'byTopic' => $report['by_topic'],
            'atRisk' => array_slice($report['at_risk'], 0, 5),
            'recentUsers' => User::with('department')->latest()->take(5)->get(),
            'recentAttempts' => QuizAttempt::with(['user', 'quiz.topic'])->latest()->take(5)->get(),
            'pendingByTopic' => Recommendation::pending()->with('topic')->get()->groupBy('topic.name')->map->count(),
            'security' => [
                'failed' => ActivityLog::where('event', 'login.failed')->where('created_at', '>=', $since)->count(),
                'lockouts' => ActivityLog::where('event', 'login.lockout')->where('created_at', '>=', $since)->count(),
                'denied' => ActivityLog::where('event', 'access.denied')->where('created_at', '>=', $since)->count(),
                'recent' => ActivityLog::with('user')->where('category', 'security')->whereIn('severity', ['warning', 'danger'])->latest('id')->take(6)->get(),
            ],
        ]);
    }
}
