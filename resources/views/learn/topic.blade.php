@extends('layouts.app')
@section('title', $topic->name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">{{ $topic->name }}</li>
        </ol>
    </nav>

    {{-- Topic header --}}
    <div class="card mb-4">
        <div class="card-body row g-3 align-items-center">
            <div class="col-lg-8 d-flex gap-3">
                <div class="topic-icon"><i class="bi {{ $topic->icon }}"></i></div>
                <div>
                    <h1 class="h3 page-title mb-1">{{ $topic->name }}</h1>
                    <p class="text-muted mb-2">{{ $topic->description }}</p>
                    @if ($assignment)
                        <span class="badge text-bg-primary">
                            <i class="bi bi-calendar-check"></i> Assigned to you{{ $assignment->due_date ? ' · due '.$assignment->due_date->format('M d, Y') : '' }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="small text-muted mb-1">Lesson progress: <strong>{{ $progress }}%</strong></div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar {{ $progress === 100 ? 'bg-success' : '' }}" style="width: {{ $progress }}%"></div>
                </div>
                @if ($canGetCertificate)
                    <a href="{{ route('learn.certificates.show', $topic) }}" target="_blank" class="btn btn-success btn-sm mt-2"><i class="bi bi-award"></i> Download Certificate</a>
                @else
                    <button class="btn btn-outline-secondary btn-sm mt-2" disabled title="Complete all lessons and pass the quiz">
                        <i class="bi bi-lock"></i> Certificate locked
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if ($recommendation)
        @include('learn.partials.recommendation-box', ['recommendation' => $recommendation, 'topic' => $topic])
    @endif

    <div class="row g-4">
        {{-- Lessons --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-journal-text me-1"></i> Lessons</div>
                <div class="list-group list-group-flush">
                    @forelse ($topic->regularLessons as $lesson)
                        <a href="{{ route('learn.lessons.show', $lesson) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            @if (in_array($lesson->id, $completedIds))
                                <i class="bi bi-check-circle-fill text-success"></i>
                            @else
                                <i class="bi bi-circle text-muted"></i>
                            @endif
                            <span>{{ $lesson->order }}. {{ $lesson->title }}</span>
                        </a>
                    @empty
                        <div class="empty-state"><i class="bi bi-journal"></i>No lessons yet.</div>
                    @endforelse

                    @foreach ($topic->followupLessons as $lesson)
                        <a href="{{ route('learn.lessons.show', $lesson) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2 bg-warning-subtle">
                            @if (in_array($lesson->id, $completedIds))
                                <i class="bi bi-check-circle-fill text-success"></i>
                            @else
                                <i class="bi bi-arrow-repeat text-warning"></i>
                            @endif
                            <span>{{ $lesson->title }}</span>
                            <span class="badge text-bg-warning ms-auto">Review lesson</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-6 d-flex flex-column gap-4">
            {{-- Quiz --}}
            <div class="card">
                <div class="card-header"><i class="bi bi-ui-checks me-1"></i> Topic quiz</div>
                <div class="card-body">
                    @if ($topic->quiz && $topic->quiz->questions->count())
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold">{{ $topic->quiz->title }}</div>
                                <div class="small text-muted">{{ $topic->quiz->questions->count() }} questions · passing score {{ $topic->quiz->passing_score }}%</div>
                            </div>
                            <a href="{{ route('learn.quizzes.show', $topic->quiz) }}" class="btn btn-primary btn-sm">
                                {{ $quizAttempts->isEmpty() ? 'Take quiz' : 'Retake quiz' }}
                            </a>
                        </div>
                        @if ($quizAttempts->isNotEmpty())
                            <hr>
                            <div class="small text-muted mb-1">Your attempts</div>
                            @foreach ($quizAttempts->take(5) as $attempt)
                                <a href="{{ route('learn.quizzes.result', $attempt) }}" class="d-flex justify-content-between small text-decoration-none py-1">
                                    <span>{{ $attempt->created_at->format('M d, Y g:i A') }}</span>
                                    <span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->score }}% {{ $attempt->passed ? 'Passed' : 'Failed' }}</span>
                                </a>
                            @endforeach
                        @endif
                    @else
                        <div class="text-muted small">No quiz available for this topic yet.</div>
                    @endif
                </div>
            </div>

            {{-- Scenarios --}}
            <div class="card">
                <div class="card-header"><i class="bi bi-envelope-paper me-1"></i> Simulated scenarios <span class="badge sim-badge ms-1">TRAINING SIMULATION</span></div>
                <div class="list-group list-group-flush">
                    @forelse ($topic->scenarios as $scenario)
                        @php($answer = $scenarioAnswers->get($scenario->id))
                        <a href="{{ route('learn.scenarios.show', $scenario) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="bi {{ $scenario->icon() }} text-primary" title="{{ $scenario->typeLabel() }}"></i>
                            <span>{{ $scenario->title }}</span>
                            @if ($scenario->image_path)<i class="bi bi-image text-muted small" title="Includes an image"></i>@endif
                            @if ($answer)
                                <span class="badge ms-auto {{ $answer->is_safe ? 'text-bg-success' : 'text-bg-danger' }}">{{ $answer->is_safe ? 'Safe choice' : 'Unsafe choice' }}</span>
                            @else
                                <span class="badge text-bg-light ms-auto">Not answered</span>
                            @endif
                        </a>
                    @empty
                        <div class="empty-state"><i class="bi bi-envelope"></i>No scenarios yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Phishing inbox simulation (Phishing topic) --}}
    @if ($topic->slug === 'phishing')
        <div class="card mt-4 border-primary">
            <div class="card-body d-flex flex-wrap align-items-center gap-3">
                <div class="topic-icon"><i class="bi bi-inboxes"></i></div>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Phishing Inbox Simulation <span class="badge sim-badge ms-1">TRAINING SIMULATION</span></div>
                    <div class="small text-muted">A realistic mailbox with phishing and legitimate emails. Check senders, hover over links and flag each email.</div>
                </div>
                <a href="{{ route('learn.inbox.show') }}" class="btn btn-primary btn-sm"><i class="bi bi-envelope-open"></i> Open the inbox</a>
            </div>
        </div>
    @endif

    {{-- Password-strength exercise (Weak Authentication Practices topic only) --}}
    @if ($topic->slug === 'weak-authentication')
        <div class="mt-4">
            @include('learn.partials.password-checker')
        </div>
    @endif
@endsection
