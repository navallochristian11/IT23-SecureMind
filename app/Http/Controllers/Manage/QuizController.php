<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::with('topic')
            ->withCount(['questions', 'attempts'])
            ->withAvg('attempts', 'score')
            ->orderBy('topic_id')
            ->get();

        return view('manage.quizzes.index', [
            'quizzes' => $quizzes,
            'topicsWithoutQuiz' => Topic::doesntHave('quiz')->count(),
        ]);
    }

    public function create(): View
    {
        return view('manage.quizzes.form', [
            'quiz' => new Quiz(['passing_score' => 70]),
            'topics' => Topic::doesntHave('quiz')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $quiz = Quiz::create($request->validate($this->rules()));

        return redirect()->route('manage.quizzes.show', $quiz)->with('success', 'Quiz created. Now add its questions.');
    }

    /** Quiz details with all its questions and choices. */
    public function show(Quiz $quiz): View
    {
        return view('manage.quizzes.show', ['quiz' => $quiz->load(['topic', 'questions.choices'])]);
    }

    public function edit(Quiz $quiz): View
    {
        return view('manage.quizzes.form', [
            'quiz' => $quiz,
            'topics' => Topic::whereDoesntHave('quiz')->orWhere('id', $quiz->topic_id)->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        $quiz->update($request->validate($this->rules($quiz)));

        return redirect()->route('manage.quizzes.show', $quiz)->with('success', 'Quiz updated.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()->route('manage.quizzes.index')->with('success', 'Quiz deleted.');
    }

    private function rules(?Quiz $quiz = null): array
    {
        return [
            // Each topic has only one quiz.
            'topic_id' => ['required', 'exists:topics,id', Rule::unique('quizzes', 'topic_id')->ignore($quiz?->id)],
            'title' => ['required', 'string', 'max:255'],
            'passing_score' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }
}
