@extends('layouts.app')
@section('title', 'Phishing Inbox Simulation')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Phishing Inbox Simulation</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="h3 page-title mb-1"><i class="bi bi-inboxes"></i> Phishing Inbox Simulation</h1>
            <p class="text-muted mb-0">
                This is a copy of a real-looking school mailbox. Some emails are phishing, some are legitimate.
                Open each one and flag it. Passing score: {{ $passingScore }}%.
            </p>
        </div>
        <div class="alert alert-info small mb-0 py-2" style="max-width: 430px;">
            <strong><i class="bi bi-search"></i> Check like a pro:</strong>
            the real <strong>sender domain</strong>, any <strong>Reply-To</strong>, <strong>hover over links</strong>
            to see where they really go (shown at the bottom-left of the screen), and <strong>attachment names</strong>.
        </div>
    </div>

    @if ($emails->isEmpty())
        <div class="card"><div class="empty-state"><i class="bi bi-inbox"></i>The inbox simulation has no emails yet.</div></div>
    @else
        <form method="POST" action="{{ route('learn.inbox.submit') }}" id="inbox-form">
            @csrf
            <div class="sim-frame mb-3">
                <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-warning-subtle border-bottom">
                    <span class="small fw-semibold"><i class="bi bi-envelope"></i> you@university.edu.ph · Inbox ({{ $emails->count() }})</span>
                    <span class="badge sim-badge">TRAINING SIMULATION</span>
                </div>
                <div class="inbox-client">
                    {{-- Message list --}}
                    <div class="inbox-list" role="tablist" aria-label="Emails">
                        @foreach ($emails as $i => $email)
                            @php($old = old('verdicts.'.$email->id))
                            <button type="button" class="inbox-item {{ $i === 0 ? 'active' : '' }} @error('verdicts.'.$email->id) bg-danger-subtle @enderror" data-target="email-{{ $email->id }}" role="tab">
                                <div class="avatar">{{ $email->initials() }}</div>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="d-flex justify-content-between gap-2">
                                        <span class="sender text-truncate">{{ $email->sender_name }}</span>
                                        <span class="when">{{ $email->received_label }}</span>
                                    </div>
                                    <div class="subject text-truncate">{{ $email->subject }}</div>
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <span class="snippet text-truncate">{{ $email->preview(60) }}</span>
                                        <span class="badge verdict-pill {{ $old === 'phishing' ? 'text-bg-danger' : ($old === 'legitimate' ? 'text-bg-success' : 'text-bg-light border') }}" data-pill="{{ $email->id }}">
                                            {{ $old === 'phishing' ? 'Phishing' : ($old === 'legitimate' ? 'Legit' : 'Not flagged') }}
                                        </span>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    {{-- Reading pane: one per email --}}
                    <div>
                        @foreach ($emails as $i => $email)
                            <div class="inbox-reader {{ $i === 0 ? '' : 'd-none' }}" id="email-{{ $email->id }}" role="tabpanel">
                                <div class="mail-toolbar d-flex flex-wrap gap-3 mb-3 rounded">
                                    <span><i class="bi bi-reply"></i> Reply</span>
                                    <span><i class="bi bi-forward"></i> Forward</span>
                                    <span><i class="bi bi-trash"></i> Delete</span>
                                    <span class="ms-auto text-muted small">Email {{ $i + 1 }} of {{ $emails->count() }}</span>
                                </div>

                                @include('partials.inbox-email', ['email' => $email])

                                <div class="verdict-bar">
                                    <div class="fw-semibold mb-2">Is this email phishing or legitimate?</div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <input type="radio" class="btn-check verdict" name="verdicts[{{ $email->id }}]" id="p{{ $email->id }}" value="phishing" data-email="{{ $email->id }}" @checked(old('verdicts.'.$email->id) === 'phishing')>
                                        <label class="btn btn-outline-danger" for="p{{ $email->id }}"><i class="bi bi-flag-fill"></i> Report as phishing</label>
                                        <input type="radio" class="btn-check verdict" name="verdicts[{{ $email->id }}]" id="l{{ $email->id }}" value="legitimate" data-email="{{ $email->id }}" @checked(old('verdicts.'.$email->id) === 'legitimate')>
                                        <label class="btn btn-outline-success" for="l{{ $email->id }}"><i class="bi bi-check2-circle"></i> It's legitimate</label>
                                    </div>
                                    @error('verdicts.'.$email->id)<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body d-flex flex-wrap align-items-center gap-3">
                    <span>Flagged <strong id="flagged-count">0</strong> of {{ $emails->count() }} emails</span>
                    <div class="progress flex-grow-1" style="height: 8px; min-width: 120px;"><div id="flagged-bar" class="progress-bar" style="width: 0%"></div></div>
                    <button class="btn btn-primary"><i class="bi bi-send-check"></i> Submit my answers</button>
                </div>
            </div>
        </form>

        @if ($attempts->isNotEmpty())
            <div class="card mt-4">
                <div class="card-header"><i class="bi bi-clock-history me-1"></i> Your previous attempts</div>
                <div class="list-group list-group-flush">
                    @foreach ($attempts as $attempt)
                        <a href="{{ route('learn.inbox.result', $attempt) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                            <span class="small">{{ $attempt->created_at->format('M d, Y g:i A') }} · {{ $attempt->correct_count }}/{{ $attempt->total }} correct · {{ $attempt->missed_phishing }} phishing missed</span>
                            <span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->score }}%</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('inbox-form');
    if (!form) return;
    const items = [...form.querySelectorAll('.inbox-item')];
    const total = items.length;

    const open = id => {
        items.forEach(i => i.classList.toggle('active', i.dataset.target === id));
        form.querySelectorAll('.inbox-reader').forEach(p => p.classList.toggle('d-none', p.id !== id));
    };
    items.forEach(item => item.addEventListener('click', () => open(item.dataset.target)));

    const update = () => {
        const flagged = form.querySelectorAll('input.verdict:checked');
        document.getElementById('flagged-count').textContent = flagged.length;
        document.getElementById('flagged-bar').style.width = (flagged.length / total * 100) + '%';
    };

    form.querySelectorAll('input.verdict').forEach(radio => radio.addEventListener('change', () => {
        const pill = form.querySelector(`[data-pill="${radio.dataset.email}"]`);
        const phishing = radio.value === 'phishing';
        pill.className = 'badge verdict-pill ' + (phishing ? 'text-bg-danger' : 'text-bg-success');
        pill.textContent = phishing ? 'Phishing' : 'Legit';
        update();

        // Move on to the next email that is not flagged yet.
        const next = items.find(i => !form.querySelector(`#${i.dataset.target} input.verdict:checked`));
        if (next) setTimeout(() => open(next.dataset.target), 350);
    }));

    update();
});
</script>
@endpush
