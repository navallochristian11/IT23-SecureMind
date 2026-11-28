<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Final exam settings and results (trainers and admins). */
class ExamController extends Controller
{
    public function index(): View
    {
        $exam = Exam::firstOrCreate([], [
            'title' => 'SecureMind Final Assessment Exam',
            'questions_per_topic' => 5,
            'passing_score' => 75,
            'time_limit_minutes' => 30,
        ]);

        $attempts = ExamAttempt::with('user.department')->whereNotNull('submitted_at')->latest('submitted_at')->paginate(15);
        $submitted = ExamAttempt::whereNotNull('submitted_at');

        return view('manage.exam', [
            'exam' => $exam,
            'attempts' => $attempts,
            'topics' => Topic::has('quiz')->with(['quiz' => fn ($q) => $q->withCount('questions')])->orderBy('id')->get(),
            'stats' => [
                'attempts' => (clone $submitted)->count(),
                'average' => round((float) (clone $submitted)->avg('score'), 1),
                'passed' => (clone $submitted)->where('passed', true)->distinct('user_id')->count('user_id'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $exam = Exam::firstOrFail();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'questions_per_topic' => ['required', 'integer', 'min:1', 'max:50'],
            'passing_score' => ['required', 'integer', 'min:1', 'max:100'],
            'time_limit_minutes' => ['required', 'integer', 'min:5', 'max:180'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $exam->update($data);

        return redirect()->route('manage.exam.index')->with('success', 'Exam settings saved. New attempts use these settings.');
    }
}
