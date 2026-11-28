<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\CertificateService;
use App\Services\ExamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Final assessment exam. Unlocks after every topic is completed (all lessons + passed quiz).
 * Random questions from every topic, server-enforced timer, per-topic results, program certificate.
 */
class ExamController extends Controller
{
    public function __construct(private ExamService $exams) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $exam = Exam::current();

        return view('learn.exam.index', [
            'exam' => $exam,
            'readiness' => $user->examReadiness(),
            'canTake' => $user->canTakeFinalExam(),
            'inProgress' => $exam ? $this->exams->inProgressAttempt($user) : null,
            'attempts' => $user->examAttempts()->whereNotNull('submitted_at')->latest('id')->get(),
            'certificate' => $user->certificates()->where('type', 'program')->first(),
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $exam = Exam::current();
        abort_unless($exam, 404);

        if (! $request->user()->canTakeFinalExam()) {
            return redirect()->route('learn.exam.index')
                ->with('error', 'The final exam unlocks after you complete every topic (all lessons and a passed quiz).');
        }

        $attempt = $this->exams->start($request->user(), $exam);

        return redirect()->route('learn.exam.take', $attempt);
    }

    public function take(Request $request, ExamAttempt $attempt): View|RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $this->exams->closeExpiredAttempts($request->user());
        $attempt->refresh();

        if ($attempt->isSubmitted()) {
            return redirect()->route('learn.exam.result', $attempt);
        }

        $attempt->load(['exam', 'answers.question.choices', 'answers.question.quiz.topic']);

        return view('learn.exam.take', ['attempt' => $attempt]);
    }

    public function submit(Request $request, ExamAttempt $attempt): RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer'],
        ]);

        $this->exams->submit($attempt, $validated['answers'] ?? []);

        return redirect()->route('learn.exam.result', $attempt);
    }

    public function result(Request $request, ExamAttempt $attempt): View|RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if (! $attempt->isSubmitted()) {
            return redirect()->route('learn.exam.take', $attempt);
        }

        $attempt->load(['exam', 'answers.question.choices', 'answers.question.quiz.topic', 'answers.choice']);
        $weakTopicIds = collect($attempt->topic_scores)->where('score', '<', $attempt->exam->passing_score)->pluck('topic_id');

        return view('learn.exam.result', [
            'attempt' => $attempt,
            'recommendations' => $request->user()->recommendations()->pending()->whereIn('topic_id', $weakTopicIds)->with('topic')->get(),
            'certificate' => $attempt->passed ? $request->user()->certificates()->where('type', 'program')->first() : null,
        ]);
    }

    public function certificate(Request $request, CertificateService $certificates): Response
    {
        $certificate = $request->user()->certificates()->where('type', 'program')->first();

        if (! $certificate) {
            return redirect()->route('learn.exam.index')->with('error', 'Pass the final exam to unlock the program certificate.');
        }

        return $certificates->stream($certificate);
    }
}
