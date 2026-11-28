<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Concerns\StoresTrainingImages;
use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Every question has exactly 4 choices; the trainer marks one as correct.
 * A question can also show an image (e.g. a screenshot of a phishing email) that learners must analyze.
 */
class QuestionController extends Controller
{
    use StoresTrainingImages;

    public function create(Request $request): View
    {
        $quiz = Quiz::with('topic')->findOrFail($request->quiz_id);

        return view('manage.questions.form', ['question' => new Question(['quiz_id' => $quiz->id]), 'quiz' => $quiz]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $imagePath = $this->handleImageUpload($request, null);

        DB::transaction(function () use ($data, $imagePath) {
            $question = Question::create([
                'quiz_id' => $data['quiz_id'],
                'question_text' => $data['question_text'],
                'explanation' => $data['explanation'],
                'image_path' => $imagePath,
                'image_alt' => $imagePath ? ($data['image_alt'] ?? null) : null,
            ]);

            foreach ($data['choices'] as $i => $choice) {
                $question->choices()->create([
                    'choice_text' => $choice['text'],
                    'is_correct' => (int) $data['correct'] === $i,
                ]);
            }
        });

        return redirect()->route('manage.quizzes.show', $data['quiz_id'])->with('success', 'Question added.');
    }

    public function edit(Question $question): View
    {
        return view('manage.questions.form', [
            'question' => $question->load('choices'),
            'quiz' => $question->quiz->load('topic'),
        ]);
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $data = $this->validated($request);
        $imagePath = $this->handleImageUpload($request, $question->image_path);

        DB::transaction(function () use ($data, $question, $imagePath) {
            $question->update([
                'question_text' => $data['question_text'],
                'explanation' => $data['explanation'],
                'image_path' => $imagePath,
                'image_alt' => $imagePath ? ($data['image_alt'] ?? $question->image_alt) : null,
            ]);

            // Update the existing choices in place (keeps learners' answer history).
            $existing = $question->choices()->orderBy('id')->get();
            foreach ($data['choices'] as $i => $choice) {
                $question->choices()->updateOrCreate(
                    ['id' => $existing[$i]->id ?? null],
                    ['choice_text' => $choice['text'], 'is_correct' => (int) $data['correct'] === $i],
                );
            }
        });

        return redirect()->route('manage.quizzes.show', $question->quiz_id)->with('success', 'Question updated.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $quizId = $question->quiz_id;
        $this->deleteUploadedImage($question->image_path);
        $question->delete();

        return redirect()->route('manage.quizzes.show', $quizId)->with('success', 'Question deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'quiz_id' => ['required', 'exists:quizzes,id'],
            'question_text' => ['required', 'string', 'max:1000'],
            'explanation' => ['required', 'string', 'max:2000'],
            'choices' => ['required', 'array', 'size:4'],
            'choices.*.text' => ['required', 'string', 'max:255'],
            'correct' => ['required', 'integer', 'in:0,1,2,3'],
            ...$this->imageRules(),
        ], [
            'choices.*.text.required' => 'All 4 choices are required.',
            'correct.required' => 'Select which choice is correct.',
            'image.mimes' => 'Upload a JPG, PNG, WEBP or GIF image (SVG files are not allowed for security reasons).',
        ]);
    }
}
