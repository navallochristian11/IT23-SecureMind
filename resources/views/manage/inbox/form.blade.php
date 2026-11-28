@extends('layouts.app')
@section('title', $email->exists ? 'Edit inbox email' : 'New inbox email')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('manage.inbox.index') }}">Inbox Simulation</a></li>
            <li class="breadcrumb-item active">{{ $email->exists ? 'Edit email' : 'New email' }}</li>
        </ol>
    </nav>

    <h1 class="h3 page-title mb-1">{{ $email->exists ? 'Edit inbox email' : 'New inbox email' }}</h1>
    <p class="text-muted mb-4"><i class="bi bi-shield-check"></i> Safety rule: links must be <code>&lt;span class="sim-link" data-href="real address"&gt;</code> (hover only, never clickable). Never use real phishing pages or real files.</p>

    <form method="POST" action="{{ $email->exists ? route('manage.inbox.update', $email) : route('manage.inbox.store') }}">
        @csrf
        @if ($email->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-7">
                <div class="card">
                    <div class="card-header">Email</div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="sender_name">Sender name</label>
                            <input id="sender_name" name="sender_name" class="form-control @error('sender_name') is-invalid @enderror" value="{{ old('sender_name', $email->sender_name) }}" placeholder="IT Service Desk">
                            @error('sender_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="sender_email">Sender address</label>
                            <input id="sender_email" name="sender_email" class="form-control font-monospace @error('sender_email') is-invalid @enderror" value="{{ old('sender_email', $email->sender_email) }}" placeholder="it-servicedesk@univ3rsity-edu.com">
                            @error('sender_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="reply_to">Reply-To <span class="text-muted small">(optional)</span></label>
                            <input id="reply_to" name="reply_to" class="form-control font-monospace" value="{{ old('reply_to', $email->reply_to) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="received_label">Received</label>
                            <input id="received_label" name="received_label" class="form-control @error('received_label') is-invalid @enderror" value="{{ old('received_label', $email->received_label) }}" placeholder="8:12 AM / Yesterday">
                            @error('received_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="subject">Subject</label>
                            <input id="subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject', $email->subject) }}">
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="body">Body (HTML)</label>
                            <textarea id="body" name="body" rows="12" class="form-control font-monospace small @error('body') is-invalid @enderror">{{ old('body', $email->body) }}</textarea>
                            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Allowed: p, strong, em, ul/ol, span, div, img. Scripts, forms and event handlers are removed when saved.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="attachment_name">Attachment name <span class="text-muted small">(optional, shown as text only)</span></label>
                            <input id="attachment_name" name="attachment_name" class="form-control font-monospace" value="{{ old('attachment_name', $email->attachment_name) }}" placeholder="Invoice_2026.pdf.exe">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card">
                    <div class="card-header">Answer key</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label d-block">This email is...</label>
                            <div class="btn-group" role="group">
                                <input type="radio" class="btn-check" name="is_phishing" id="isp1" value="1" @checked((string) old('is_phishing', (int) $email->is_phishing) === '1')>
                                <label class="btn btn-outline-danger" for="isp1"><i class="bi bi-flag-fill"></i> Phishing</label>
                                <input type="radio" class="btn-check" name="is_phishing" id="isp0" value="0" @checked((string) old('is_phishing', (int) $email->is_phishing) === '0')>
                                <label class="btn btn-outline-success" for="isp0"><i class="bi bi-check2-circle"></i> Legitimate</label>
                            </div>
                            @error('is_phishing')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="explanation">Explanation <span class="text-muted small">(red flags, or why it is legitimate)</span></label>
                            <textarea id="explanation" name="explanation" rows="5" class="form-control @error('explanation') is-invalid @enderror">{{ old('explanation', $email->explanation) }}</textarea>
                            @error('explanation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-2">
                            <div class="col-8">
                                <label class="form-label" for="topic_id">Topic recommended if missed</label>
                                <select id="topic_id" name="topic_id" class="form-select @error('topic_id') is-invalid @enderror">
                                    @foreach ($topics as $topic)
                                        <option value="{{ $topic->id }}" @selected(old('topic_id', $email->topic_id) == $topic->id)>{{ $topic->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-4">
                                <label class="form-label" for="order">Order</label>
                                <input id="order" type="number" min="1" max="100" name="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', $email->order) }}">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="{{ route('manage.inbox.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary"><i class="bi bi-save"></i> Save email</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
