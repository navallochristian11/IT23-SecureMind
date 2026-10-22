<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function index(Request $request): View
    {
        $lessons = Lesson::with('topic')
            ->withCount('completions')
            ->when($request->topic_id, fn ($q, $id) => $q->where('topic_id', $id))
            ->orderBy('topic_id')->orderBy('is_followup')->orderBy('order')
            ->paginate(15)->withQueryString();

        return view('manage.lessons.index', ['lessons' => $lessons, 'topics' => Topic::orderBy('id')->get()]);
    }

    public function create(Request $request): View
    {
        return view('manage.lessons.form', [
            'lesson' => new Lesson(['topic_id' => $request->topic_id, 'order' => 1]),
            'topics' => Topic::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $lesson = Lesson::create($this->validated($request));

        return redirect()->route('manage.lessons.index', ['topic_id' => $lesson->topic_id])
            ->with('success', 'Lesson created.');
    }

    /** Preview the lesson the same way a learner sees it. */
    public function show(Lesson $lesson): View
    {
        return view('manage.lessons.show', ['lesson' => $lesson->load('topic')]);
    }

    public function edit(Lesson $lesson): View
    {
        return view('manage.lessons.form', ['lesson' => $lesson, 'topics' => Topic::orderBy('id')->get()]);
    }

    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $lesson->update($this->validated($request));

        return redirect()->route('manage.lessons.index', ['topic_id' => $lesson->topic_id])
            ->with('success', 'Lesson updated.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        $lesson->delete();

        return back()->with('success', 'Lesson deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'order' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        $data['is_followup'] = $request->boolean('is_followup');

        return $data;
    }
}
