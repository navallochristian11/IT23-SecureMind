<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\Learner;
use App\Http\Controllers\Manage;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Models\Topic;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------
// Public pages
// ---------------------------------------------------------------
Route::get('/', function () {
    return view('welcome', ['topics' => Topic::orderBy('id')->get()]);
})->name('home');

// Certificate verification (public, rate limited so codes cannot be brute-forced).
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/verify', [CertificateVerificationController::class, 'form'])->name('certificates.verify.form');
    Route::get('/verify/{code}', [CertificateVerificationController::class, 'show'])->name('certificates.verify');
});

Route::middleware('auth')->group(function () {

    // After login every user goes to /dashboard, which sends them to their own dashboard.
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'trainer' => redirect()->route('manage.dashboard'),
            default => redirect()->route('learn.dashboard'),
        };
    })->name('dashboard');

    // Breeze profile pages (all roles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Images uploaded by trainers (stored privately, only for logged-in users).
    Route::get('/media/training/{filename}', [MediaController::class, 'training'])->name('media.training');

    // ---------------------------------------------------------------
    // Learner module
    // ---------------------------------------------------------------
    Route::middleware('role:learner')->prefix('learn')->name('learn.')->group(function () {
        Route::get('/', [Learner\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/topics/{topic}', [Learner\TopicController::class, 'show'])->name('topics.show');

        Route::get('/lessons/{lesson}', [Learner\LessonController::class, 'show'])->name('lessons.show');
        Route::post('/lessons/{lesson}/complete', [Learner\LessonController::class, 'complete'])->name('lessons.complete');

        Route::get('/quizzes/{quiz}', [Learner\QuizController::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/submit', [Learner\QuizController::class, 'submit'])->name('quizzes.submit');
        Route::get('/quiz-attempts/{attempt}', [Learner\QuizController::class, 'result'])->name('quizzes.result');

        Route::get('/scenarios/{scenario}', [Learner\ScenarioController::class, 'show'])->name('scenarios.show');
        Route::post('/scenarios/{scenario}/answer', [Learner\ScenarioController::class, 'answer'])->name('scenarios.answer');
        Route::get('/scenario-attempts/{attempt}', [Learner\ScenarioController::class, 'result'])->name('scenarios.result');

        // Phishing inbox simulation
        Route::get('/inbox', [Learner\InboxController::class, 'show'])->name('inbox.show');
        Route::post('/inbox', [Learner\InboxController::class, 'submit'])->name('inbox.submit');
        Route::get('/inbox-attempts/{attempt}', [Learner\InboxController::class, 'result'])->name('inbox.result');

        // Final assessment exam
        Route::get('/exam', [Learner\ExamController::class, 'index'])->name('exam.index');
        Route::post('/exam/start', [Learner\ExamController::class, 'start'])->name('exam.start');
        Route::get('/exam/certificate', [Learner\ExamController::class, 'certificate'])->name('exam.certificate');
        Route::get('/exam/attempts/{attempt}', [Learner\ExamController::class, 'take'])->name('exam.take');
        Route::post('/exam/attempts/{attempt}', [Learner\ExamController::class, 'submit'])->name('exam.submit');
        Route::get('/exam/attempts/{attempt}/result', [Learner\ExamController::class, 'result'])->name('exam.result');

        Route::get('/progress', [Learner\ProgressController::class, 'index'])->name('progress');
        Route::get('/recommendations', [Learner\RecommendationController::class, 'index'])->name('recommendations');
        Route::get('/certificates', [Learner\CertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/{topic}', [Learner\CertificateController::class, 'show'])->name('certificates.show');
    });

    // ---------------------------------------------------------------
    // Trainer + Admin: training content, assignments, monitoring
    // ---------------------------------------------------------------
    Route::middleware('role:admin,trainer')->prefix('manage')->name('manage.')->group(function () {
        Route::get('/', [Manage\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('lessons', Manage\LessonController::class);
        Route::resource('quizzes', Manage\QuizController::class);
        Route::resource('questions', Manage\QuestionController::class)->except(['index', 'show']);
        Route::resource('scenarios', Manage\ScenarioController::class);
        Route::resource('inbox', Manage\InboxEmailController::class);
        Route::resource('assignments', Manage\AssignmentController::class)->except(['show', 'edit', 'update']);

        Route::get('/exam', [Manage\ExamController::class, 'index'])->name('exam.index');
        Route::put('/exam', [Manage\ExamController::class, 'update'])->name('exam.update');

        Route::get('/monitoring', [Manage\MonitoringController::class, 'index'])->name('monitoring');
    });

    // ---------------------------------------------------------------
    // Admin only: users, departments, reports, logs, system configuration
    // ---------------------------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', Admin\UserController::class)->except(['show']);
        Route::resource('departments', Admin\DepartmentController::class)->except(['show']);

        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [Admin\ReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/csv', [Admin\ReportController::class, 'csv'])->name('reports.csv');

        Route::get('/logs', [Admin\ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('/logs/csv', [Admin\ActivityLogController::class, 'csv'])->name('logs.csv');

        Route::get('/system', [Admin\SystemController::class, 'index'])->name('system');
    });
});

require __DIR__.'/auth.php';
