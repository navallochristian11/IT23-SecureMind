@extends('layouts.app')
@section('title', 'Final Exam')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Final Exam</li>
        </ol>
    </nav>

    @if (! $exam)
        <div class="card"><div class="empty-state"><i class="bi bi-mortarboard"></i>The final exam is not available right now.</div></div>
    @else
        <div class="row g-4">
            <div class="col-xl-7">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex gap-3 align-items-start mb-3">
                            <div class="topic-icon"><i class="bi bi-mortarboard"></i></div>
                            <div>
                                <h1 class="h3 page-title mb-1">{{ $exam->title }}</h1>
                                <p class="text-muted mb-0">{{ $exam->description }}</p>
                            </div>
                        </div>

                        <div class="row g-2 text-center mb-4">
                            @foreach ([
                                ['bi-list-ol', $exam->questions_per_topic * max(1, $readiness->count()), 'questions'],
                                ['bi-stopwatch', $exam->time_limit_minutes.' min', 'time limit'],
                                ['bi-bullseye', $exam->passing_score.'%', 'to pass'],
                                ['bi-shuffle', 'Random', 'each attempt'],
                            ] as [$icon, $value, $label])
                                <div class="col-6 col-md-3">
                                    <div class="border rounded p-2 h-100">
                                        <i class="bi {{ $icon }} text-primary fs-4"></i>
                                        <div class="fw-bold text-navy">{{ $value }}</div>
                                        <div class="small text-muted">{{ $label }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <h2 class="h6 fw-bold">Exam rules</h2>
                        <ul class="small mb-4">
                            <li>{{ $exam->questions_per_topic }} random questions from <strong>each</strong> topic, many with screenshots of real-looking attacks.</li>
                            <li>The timer runs on the server. When time is up the exam is submitted automatically, and late answers are not accepted.</li>
                            <li>Unanswered questions count as wrong. You may leave the page and come back while the timer is still running.</li>
                            <li>Topics where you score below {{ $exam->passing_score }}% get <strong>follow-up training</strong> automatically.</li>
                            <li>Pass to earn the <strong>Security Awareness Program certificate</strong>. You can retake the exam (new random questions).</li>
                        </ul>

                        @if ($inProgress)
                            <a href="{{ route('learn.exam.take', $inProgress) }}" class="btn btn-warning btn-lg"><i class="bi bi-play-circle"></i> Resume exam ({{ gmdate('i:s', $inProgress->secondsRemaining()) }} left)</a>
                        @elseif ($canTake)
                            <form method="POST" action="{{ route('learn.exam.start') }}" onsubmit="return confirm('Start the exam now? The {{ $exam->time_limit_minutes }}-minute timer starts immediately.');">
                                @csrf
                                <button class="btn btn-primary btn-lg"><i class="bi bi-play-fill"></i> {{ $attempts->isEmpty() ? 'Start the final exam' : 'Retake the final exam' }}</button>
                            </form>
                        @else
                            <button class="btn btn-outline-secondary btn-lg" disabled><i class="bi bi-lock"></i> Locked: complete every topic first</button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-5 d-flex flex-column gap-4">
                <div class="card">
                    <div class="card-header"><i class="bi bi-list-check me-1"></i> Requirements to unlock</div>
                    <ul class="list-group list-group-flush">
                        @foreach ($readiness as $row)
                            <li class="list-group-item d-flex align-items-center gap-2">
                                <i class="bi {{ $row['completed'] ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }}"></i>
                                <span>{{ $row['topic']->name }}</span>
                                @unless ($row['completed'])
                                    <a href="{{ route('learn.topics.show', $row['topic']) }}" class="btn btn-sm btn-outline-primary ms-auto">Continue</a>
                                @else
                                    <span class="badge text-bg-success ms-auto">Completed</span>
                                @endunless
                            </li>
                        @endforeach
                    </ul>
                    <div class="card-footer bg-white small text-muted">A topic is completed when all its lessons are done and its quiz is passed.</div>
                </div>

                @if ($certificate)
                    <div class="card cert-card program">
                        <div class="card-body">
                            <div class="fw-semibold"><i class="bi bi-award-fill text-warning"></i> Security Awareness Program certificate</div>
                            <div class="small text-muted mb-2">Code <span class="cert-code">{{ $certificate->code }}</span> · best score {{ $certificate->score }}%</div>
                            <a href="{{ route('learn.exam.certificate') }}" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-download"></i> Download certificate</a>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header"><i class="bi bi-clock-history me-1"></i> Your exam attempts</div>
                    <div class="list-group list-group-flush">
                        @forelse ($attempts as $attempt)
                            <a href="{{ route('learn.exam.result', $attempt) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span class="small">{{ $attempt->submitted_at->format('M d, Y g:i A') }} · {{ $attempt->durationLabel() }} @if ($attempt->timed_out)<span class="badge text-bg-warning">time expired</span>@endif</span>
                                <span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->score }}%</span>
                            </a>
                        @empty
                            <div class="list-group-item text-muted small">No attempts yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
