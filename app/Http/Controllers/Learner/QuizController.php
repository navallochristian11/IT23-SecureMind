<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Request $request, Quiz $quiz): View
    {
        $quiz->load(['topic', 'questions.choices']);

        return view('learn.quiz', [
            'quiz' => $quiz,
            'attemptCount' => $request->user()->quizAttempts()->where('quiz_id', $quiz->id)->count(),
        ]);
    }

    public function submit(Request $request, Quiz $quiz, TrainingService $training): RedirectResponse
    {
        $questions = $quiz->questions()->with('choices')->get();
        abort_if($questions->isEmpty(), 404);

        // Every question must be answered with one of ITS OWN choices.
        $rules = [];
        $messages = [];
        foreach ($questions as $i => $question) {
            $rules["answers.{$question->id}"] = ['required', Rule::in($question->choices->pluck('id')->all())];
            $messages["answers.{$question->id}.required"] = 'Please choose an answer for question '.($i + 1).'.';
        }

        $validated = $request->validate($rules, $messages);

        $attempt = $training->submitQuiz($request->user(), $quiz, $validated['answers']);

        return redirect()->route('learn.quizzes.result', $attempt);
    }

    /** Result page: score + every question marked right/wrong with its explanation. */
    public function result(Request $request, QuizAttempt $attempt): View
    {
        // Learners may only see their own attempts.
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $attempt->load(['quiz.topic.followupLessons', 'answers.question.choices', 'answers.choice']);
        $user = $request->user();

        return view('learn.quiz-result', [
            'attempt' => $attempt,
            'recommendation' => $user->recommendations()->pending()->where('topic_id', $attempt->quiz->topic_id)->first(),
            // A recommendation finished by this very attempt (passed retake).
            'justCompleted' => $user->recommendations()->where('topic_id', $attempt->quiz->topic_id)
                ->where('status', 'completed')->where('completed_at', '>=', $attempt->created_at)->exists(),
        ]);
    }
}
