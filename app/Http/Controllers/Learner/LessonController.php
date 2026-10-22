<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Services\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Request $request, Lesson $lesson): View
    {
        $lesson->load('topic');

        // Previous / next lesson inside the same topic (regular lessons first, then the review lesson).
        $siblings = $lesson->topic->lessons()->get()->values();
        $position = $siblings->search(fn ($l) => $l->id === $lesson->id);

        return view('learn.lesson', [
            'lesson' => $lesson,
            'previous' => $position > 0 ? $siblings[$position - 1] : null,
            'next' => $siblings[$position + 1] ?? null,
            'isCompleted' => $request->user()->lessonCompletions()->where('lesson_id', $lesson->id)->exists(),
            'position' => $position + 1,
            'total' => $siblings->count(),
        ]);
    }

    public function complete(Request $request, Lesson $lesson, TrainingService $training): RedirectResponse
    {
        $training->completeLesson($request->user(), $lesson);

        return back()->with('success', "Lesson \"{$lesson->title}\" marked as complete.");
    }
}
