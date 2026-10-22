@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
    <div class="mb-4">
        <h1 class="h3 page-title mb-0">Hello, {{ auth()->user()->name }}!</h1>
        <p class="text-muted mb-0">Here is your security awareness training at a glance.</p>
    </div>

    {{-- Quick stats --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['bi-journal-check', $stats['lessons_done'], 'Lessons completed'],
            ['bi-patch-check', $stats['quizzes_passed'], 'Quizzes passed'],
            ['bi-award', $stats['certificates'], 'Certificates earned'],
            ['bi-lightbulb', $stats['pending'], 'Pending follow-ups'],
        ] as [$icon, $value, $label])
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
                        <div>
                            <div class="stat-value">{{ $value }}</div>
                            <div class="small text-muted">{{ $label }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Recommended for you --}}
    <div class="card mb-4 border-warning">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-lightbulb-fill text-warning me-1"></i> Recommended for you</span>
            <a href="{{ route('learn.recommendations') }}" class="small">View all</a>
        </div>
        <div class="card-body">
            @forelse ($pendingRecommendations as $recommendation)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 @if (! $loop->last) border-bottom @endif">
                    <div>
                        <div class="fw-semibold"><i class="bi {{ $recommendation->topic->icon }} me-1"></i> {{ $recommendation->topic->name }} follow-up training</div>
                        <div class="small text-muted">{{ $recommendation->reason }} · {{ $recommendation->created_at->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('learn.recommendations') }}" class="btn btn-sm btn-warning">Start follow-up</a>
                </div>
            @empty
                <div class="text-muted d-flex align-items-center gap-2">
                    <i class="bi bi-emoji-smile fs-4"></i> No follow-up training needed right now. Keep it up!
                </div>
            @endforelse
        </div>
    </div>

    {{-- Topic cards --}}
    <h2 class="h5 text-navy mb-3">Training topics</h2>
    <div class="row g-3">
        @foreach ($cards as $card)
            @php($topic = $card['topic'])
            <div class="col-md-6 col-xxl-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex gap-3 align-items-start mb-3">
                            <div class="topic-icon"><i class="bi {{ $topic->icon }}"></i></div>
                            <div class="flex-grow-1">
                                <h3 class="h6 fw-bold text-navy mb-1">{{ $topic->name }}</h3>
                                @if ($card['completed'])
                                    <span class="badge text-bg-success"><i class="bi bi-award"></i> Completed</span>
                                @endif
                                @if ($card['assignment'])
                                    <span class="badge text-bg-primary">
                                        Assigned{{ $card['assignment']->due_date ? ' · due '.$card['assignment']->due_date->format('M d') : '' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="small d-flex justify-content-between mb-1">
                            <span>Lessons</span><span class="fw-semibold">{{ $card['progress'] }}%</span>
                        </div>
                        <div class="progress mb-3" role="progressbar" aria-valuenow="{{ $card['progress'] }}" aria-valuemin="0" aria-valuemax="100" style="height: 8px;">
                            <div class="progress-bar {{ $card['progress'] === 100 ? 'bg-success' : '' }}" style="width: {{ $card['progress'] }}%"></div>
                        </div>

                        <ul class="list-unstyled small mb-3">
                            <li class="mb-1">
                                <i class="bi bi-ui-checks me-1 text-muted"></i> Latest quiz:
                                @if ($card['latest_attempt'])
                                    <span class="badge {{ $card['latest_attempt']->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $card['latest_attempt']->score }}%</span>
                                @else
                                    <span class="text-muted">not taken</span>
                                @endif
                            </li>
                            <li>
                                <i class="bi bi-envelope-paper me-1 text-muted"></i> Scenarios:
                                @if ($card['scenarios_answered'])
                                    {{ $card['scenarios_safe'] }} of {{ $card['scenarios_total'] }} answered safely
                                @else
                                    <span class="text-muted">0 of {{ $card['scenarios_total'] }} answered</span>
                                @endif
                            </li>
                        </ul>

                        <a href="{{ route('learn.topics.show', $topic) }}" class="btn btn-outline-primary btn-sm mt-auto">
                            {{ $card['progress'] > 0 ? 'Continue' : 'Start' }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
