<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function show(Request $request, Topic $topic): View
    {
        $user = $request->user();
        $topic->load(['regularLessons', 'followupLessons', 'quiz.questions', 'scenarios']);

        $quizAttempts = $topic->quiz
            ? $user->quizAttempts()->where('quiz_id', $topic->quiz->id)->latest('id')->get()
            : collect();

        return view('learn.topic', [
            'topic' => $topic,
            'completedIds' => $user->completedLessonIds(),
            'progress' => $user->topicProgress($topic),
            'quizAttempts' => $quizAttempts,
            'scenarioAnswers' => $user->scenarioAttempts()
                ->whereIn('scenario_id', $topic->scenarios->pluck('id'))
                ->latest('id')->get()->unique('scenario_id')->keyBy('scenario_id'),
            'recommendation' => $user->recommendations()->pending()->where('topic_id', $topic->id)->first(),
            'assignment' => Assignment::forUser($user)->where('topic_id', $topic->id)->orderBy('due_date')->first(),
            'canGetCertificate' => $user->hasCompletedTopic($topic),
        ]);
    }
}
