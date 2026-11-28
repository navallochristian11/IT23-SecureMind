<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\InboxEmail;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Trainers/admins manage the emails of the phishing inbox simulation. */
class InboxEmailController extends Controller
{
    public function index(): View
    {
        $emails = InboxEmail::with('topic')
            ->withCount('answers')
            ->withCount(['answers as correct_count' => fn ($q) => $q->where('is_correct', true)])
            ->orderBy('order')->orderBy('id')
            ->get();

        return view('manage.inbox.index', ['emails' => $emails]);
    }

    public function create(): View
    {
        return view('manage.inbox.form', [
            'email' => new InboxEmail([
                'received_label' => now()->format('g:i A'),
                'is_phishing' => true,
                'order' => (int) InboxEmail::max('order') + 1,
                'topic_id' => Topic::where('slug', 'phishing')->value('id'),
            ]),
            'topics' => Topic::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $email = InboxEmail::create($this->validated($request));

        return redirect()->route('manage.inbox.show', $email)->with('success', 'Inbox email created.');
    }

    /** Preview the email exactly as learners see it, with the answer key. */
    public function show(InboxEmail $inbox): View
    {
        return view('manage.inbox.show', ['email' => $inbox->load('topic')]);
    }

    public function edit(InboxEmail $inbox): View
    {
        return view('manage.inbox.form', ['email' => $inbox, 'topics' => Topic::orderBy('id')->get()]);
    }

    public function update(Request $request, InboxEmail $inbox): RedirectResponse
    {
        $inbox->update($this->validated($request));

        return redirect()->route('manage.inbox.show', $inbox)->with('success', 'Inbox email updated.');
    }

    public function destroy(InboxEmail $inbox): RedirectResponse
    {
        $inbox->delete();

        return redirect()->route('manage.inbox.index')->with('success', 'Inbox email deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'topic_id' => ['required', 'exists:topics,id'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_email' => ['required', 'string', 'max:255'],
            'reply_to' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'received_label' => ['required', 'string', 'max:40'],
            'body' => ['required', 'string', 'max:20000'],
            'attachment_name' => ['nullable', 'string', 'max:255'],
            'is_phishing' => ['required', 'boolean'],
            'explanation' => ['required', 'string', 'max:2000'],
            'order' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        $data['is_phishing'] = $request->boolean('is_phishing');

        return $data;
    }
}
