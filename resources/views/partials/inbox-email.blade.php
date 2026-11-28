{{--
    One email of the phishing inbox simulation, shown like a real mail client.
    The body is sanitized HTML; links are hover-only (.sim-link[data-href]) and can never be opened.
--}}
<div class="d-flex justify-content-between align-items-start gap-2 mb-2">
    <div class="reader-subject">{{ $email->subject }}</div>
    <span class="small text-muted text-nowrap">{{ $email->received_label }}</span>
</div>
<div class="d-flex gap-2 align-items-center mb-3">
    <div class="inbox-item p-0 border-0 bg-transparent" style="width: auto;"><div class="avatar">{{ $email->initials() }}</div></div>
    <div class="small">
        <div><strong>{{ $email->sender_name }}</strong> <span class="text-muted">&lt;{{ $email->sender_email }}&gt;</span></div>
        <div class="text-muted">To: you@university.edu.ph</div>
        @if ($email->reply_to)
            <div class="text-muted">Reply-To: {{ $email->reply_to }}</div>
        @endif
    </div>
</div>
<div class="lesson-content" style="font-size: .98rem;">{!! $email->body !!}</div>
@if ($email->attachment_name)
    <div class="mt-3">
        <span class="sim-attachment"><i class="bi bi-paperclip"></i> {{ $email->attachment_name }}</span>
        <span class="small text-muted ms-1">(simulated attachment - cannot be opened)</span>
    </div>
@endif
