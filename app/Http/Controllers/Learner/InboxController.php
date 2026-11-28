<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\InboxAttempt;
use App\Models\InboxEmail;
use App\Services\TrainingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Phishing inbox simulation: a mock mailbox with phishing and legitimate emails.
 * The learner opens each email, checks the sender, links (hover) and attachments,
 * then flags it as Phishing or Legitimate. Nothing in the mailbox can be clicked or downloaded.
 */
class InboxController extends Controller
{
    public function show(Request $request): View
    {
        return view('learn.inbox', [
            'emails' => InboxEmail::orderBy('order')->orderBy('id')->get(),
            'attempts' => $request->user()->inboxAttempts()->latest('id')->take(5)->get(),
            'passingScore' => TrainingService::INBOX_PASSING_SCORE,
        ]);
    }

    public function submit(Request $request, TrainingService $training): RedirectResponse
    {
        $emailIds = InboxEmail::orderBy('order')->orderBy('id')->pluck('id');
        abort_if($emailIds->isEmpty(), 404);

        $rules = [];
        $messages = [];
        foreach ($emailIds as $i => $id) {
            $rules["verdicts.{$id}"] = ['required', Rule::in(['phishing', 'legitimate'])];
            $messages["verdicts.{$id}.required"] = 'Flag email '.($i + 1).' as Phishing or Legitimate.';
        }

        $validated = $request->validate($rules, $messages);

        $attempt = $training->submitInbox($request->user(), $validated['verdicts']);

        return redirect()->route('learn.inbox.result', $attempt);
    }

    /** Result: every email with the learner's verdict, the correct answer and the red flags. */
    public function result(Request $request, InboxAttempt $attempt): View
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        $attempt->load(['answers.email.topic.followupLessons', 'answers.email.topic.quiz']);
        $topicIds = $attempt->answers->pluck('email.topic_id')->filter()->unique();

        return view('learn.inbox-result', [
            'attempt' => $attempt,
            'answers' => $attempt->answers->filter(fn ($a) => $a->email)->sortBy(fn ($a) => [$a->email->order, $a->email->id])->values(),
            'recommendations' => $request->user()->recommendations()->pending()->whereIn('topic_id', $topicIds)->with('topic.followupLessons', 'topic.quiz')->get(),
            'passingScore' => TrainingService::INBOX_PASSING_SCORE,
        ]);
    }
}
