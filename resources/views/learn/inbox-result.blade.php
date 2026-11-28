@extends('layouts.app')
@section('title', 'Inbox simulation result')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('learn.inbox.show') }}">Phishing Inbox</a></li>
            <li class="breadcrumb-item active">Result</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card mb-4 {{ $attempt->passed ? 'border-success' : 'border-danger' }}">
                <div class="card-body d-flex flex-wrap align-items-center gap-4">
                    <div class="text-center">
                        <div class="display-4 fw-bold {{ $attempt->passed ? 'text-success' : 'text-danger' }}">{{ $attempt->score }}%</div>
                        <span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->passed ? 'PASSED' : 'NOT PASSED' }}</span>
                    </div>
                    <div class="flex-grow-1">
                        <h1 class="h4 page-title mb-1">Phishing Inbox Simulation</h1>
                        <p class="text-muted mb-2">
                            {{ $attempt->correct_count }} of {{ $attempt->total }} emails flagged correctly ·
                            <span class="{{ $attempt->missed_phishing ? 'text-danger fw-semibold' : '' }}">{{ $attempt->missed_phishing }} phishing {{ Str::plural('email', $attempt->missed_phishing) }} missed</span> ·
                            passing score {{ $passingScore }}% · {{ $attempt->created_at->format('M d, Y g:i A') }}
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('learn.inbox.show') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-repeat"></i> Try again</a>
                            <a href="{{ route('learn.dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to dashboard</a>
                        </div>
                    </div>
                </div>
            </div>

            @foreach ($recommendations as $recommendation)
                @include('learn.partials.recommendation-box', ['recommendation' => $recommendation, 'topic' => $recommendation->topic])
            @endforeach

            <h2 class="h5 text-navy mb-3">Review every email</h2>
            @foreach ($answers as $i => $answer)
                @php($email = $answer->email)
                <div class="card mb-3 {{ $answer->is_correct ? 'border-success-subtle' : 'border-danger' }}">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span>
                            <i class="bi {{ $answer->is_correct ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }}"></i>
                            {{ $i + 1 }}. {{ $email->subject }}
                        </span>
                        <span class="d-flex gap-1">
                            <span class="badge {{ $email->is_phishing ? 'text-bg-danger' : 'text-bg-success' }}">{{ $email->is_phishing ? 'PHISHING' : 'LEGITIMATE' }}</span>
                            <span class="badge text-bg-light border">you said: {{ $answer->marked_phishing ? 'phishing' : 'legitimate' }}</span>
                        </span>
                    </div>
                    <div class="card-body">
                        @if (! $answer->is_correct && $email->is_phishing)
                            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle-fill"></i> <strong>Missed phishing.</strong> In real life, acting on this email could have exposed your account or device.</div>
                        @elseif (! $answer->is_correct)
                            <div class="alert alert-warning py-2 small"><i class="bi bi-info-circle"></i> This one was legitimate. Being careful is good, but learn the signs of a real message so you do not miss important notices.</div>
                        @endif
                        <div class="small mb-3 p-2 rounded {{ $email->is_phishing ? 'bg-danger-subtle' : 'bg-success-subtle' }}">
                            <strong>{{ $email->is_phishing ? 'Red flags:' : 'Why it is legitimate:' }}</strong> {{ $email->explanation }}
                        </div>
                        <details>
                            <summary class="small text-primary">Show the email again</summary>
                            <div class="sim-frame mt-2 p-3">@include('partials.inbox-email', ['email' => $email])</div>
                        </details>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
