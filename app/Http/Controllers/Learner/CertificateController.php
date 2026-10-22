<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    /** PDF certificate - only after all lessons are done AND the topic quiz is passed. */
    public function show(Request $request, Topic $topic): Response
    {
        $user = $request->user();

        if (! $user->hasCompletedTopic($topic)) {
            return redirect()->route('learn.topics.show', $topic)
                ->with('error', 'Complete all lessons and pass the quiz to unlock this certificate.');
        }

        // Completion date = when the learner finished the last requirement.
        $lastLesson = $user->lessonCompletions()->whereIn('lesson_id', $topic->regularLessons()->pluck('id'))->max('completed_at');
        $firstPass = $user->quizAttempts()->where('quiz_id', $topic->quiz->id)->where('passed', true)->min('created_at');
        $completedOn = Carbon::parse(max($lastLesson, $firstPass));

        $pdf = Pdf::loadView('certificates.certificate', [
            'user' => $user,
            'topic' => $topic,
            'completedOn' => $completedOn,
            'bestScore' => $user->quizAttempts()->where('quiz_id', $topic->quiz->id)->max('score'),
            'certificateNo' => sprintf('SM-%02d-%05d-%s', $topic->id, $user->id, $completedOn->format('Ymd')),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('SecureMind-Certificate-'.Str::slug($topic->name).'.pdf');
    }
}
