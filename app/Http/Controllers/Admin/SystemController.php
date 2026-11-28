<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\InboxEmail;
use App\Models\Quiz;
use App\Models\Topic;
use App\Services\TrainingService;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Read-only "System Configuration" page (item 5 of the proposal's Required Data):
 * application, framework, database, training topics, passing scores and the active security settings.
 */
class SystemController extends Controller
{
    public function index(): View
    {
        $exam = Exam::current();

        return view('admin.system', [
            'application' => [
                'Application' => config('app.name'),
                'Environment' => app()->environment(),
                'Debug mode' => config('app.debug') ? 'ON (turn off in production)' : 'Off',
                'Framework' => 'Laravel '.Application::VERSION,
                'PHP' => PHP_VERSION,
                'Database' => ucfirst(DB::connection()->getDriverName()).' ('.config('database.connections.'.config('database.default').'.database').')',
                'Timezone' => config('app.timezone'),
            ],
            'training' => [
                'Training topics' => Topic::orderBy('id')->pluck('name')->implode(', '),
                'Quiz passing score' => Quiz::query()->pluck('passing_score')->unique()->map(fn ($s) => $s.'%')->implode(', ') ?: '70%',
                'Questions in topic quizzes' => (string) DB::table('questions')->count(),
                'Phishing inbox emails' => InboxEmail::count().' (passing score '.TrainingService::INBOX_PASSING_SCORE.'%)',
                'Final exam' => $exam
                    ? "{$exam->questions_per_topic} questions per topic · {$exam->time_limit_minutes} min · passing {$exam->passing_score}%"
                    : 'Not active',
            ],
            'security' => [
                'Password policy' => 'At least 8 characters with letters and numbers; common passwords, keyboard patterns and the user\'s own name/email are refused',
                'Password storage' => 'Bcrypt hash ('.config('hashing.bcrypt.rounds', 12).' rounds); passwords are never stored or logged in plain text',
                'Login protection' => '5 failed attempts per email + IP → temporary lockout; deactivated accounts are blocked and signed out',
                'Session' => config('session.driver').' driver · expires after '.config('session.lifetime').' min of inactivity · '.(config('session.encrypt') ? 'encrypted' : 'not encrypted'),
                'Role-based access' => 'Administrator, Trainer, Learner (RoleMiddleware on every management route; blocked attempts are logged)',
                'Other protections' => 'CSRF tokens, HTML sanitizer for trainer content, security headers, rate-limited auth forms, certificate verification codes',
            ],
        ]);
    }
}
