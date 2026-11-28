@extends('layouts.app')
@section('title', 'Exam result')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('learn.exam.index') }}">Final Exam</a></li>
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
                        <h1 class="h4 page-title mb-1">{{ $attempt->exam->title }}</h1>
                        <p class="text-muted mb-2">
                            {{ $attempt->answers->where('is_correct', true)->count() }} of {{ $attempt->answers->count() }} correct ·
                            passing score {{ $attempt->exam->passing_score }}% · time used {{ $attempt->durationLabel() }} ·
                            {{ $attempt->submitted_at->format('M d, Y g:i A') }}
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($certificate)
                                <a href="{{ route('learn.exam.certificate') }}" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-award"></i> Download program certificate</a>
                            @endif
                            <a href="{{ route('learn.exam.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-repeat"></i> Back to exam page</a>
                        </div>
                    </div>
                </div>
            </div>

            @if ($attempt->timed_out)
                <div class="alert alert-warning"><i class="bi bi-stopwatch"></i> Time expired before the exam was submitted, so the answers sent after the time limit were not accepted.</div>
            @endif

            {{-- Per-topic analysis: "Analyze Missed Topics" step of the system flow --}}
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-search me-1"></i> Results by topic</div>
                <div class="card-body">
                    @foreach ($attempt->topic_scores ?? [] as $row)
                        @php($ok = $row['score'] >= $attempt->exam->passing_score)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold">{{ $row['topic'] }}</span>
                                <span>{{ $row['correct'] }}/{{ $row['total'] }} · <strong class="{{ $ok ? 'text-success' : 'text-danger' }}">{{ $row['score'] }}%</strong>
                                    @unless ($ok)<span class="badge text-bg-warning ms-1">follow-up assigned</span>@endunless</span>
                            </div>
                            <div class="progress" style="height: 10px;"><div class="progress-bar {{ $ok ? 'bg-success' : 'bg-danger' }}" style="width: {{ $row['score'] }}%"></div></div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($recommendations->isNotEmpty())
                <div class="alert alert-warning">
                    <i class="bi bi-lightbulb-fill"></i> <strong>Follow-up training recommended:</strong>
                    {{ $recommendations->pluck('topic.name')->implode(', ') }}.
                    <a href="{{ route('learn.recommendations') }}" class="alert-link">Open my recommendations</a>
                </div>
            @endif

            <h2 class="h5 text-navy mb-3">Review your answers</h2>
            @foreach ($attempt->answers as $i => $answer)
                @php($question = $answer->question)
                <div class="card mb-3 {{ $answer->is_correct ? 'border-success-subtle' : 'border-danger-subtle' }}">
                    <div class="card-body">
                        <div class="d-flex gap-2 mb-2">
                            <i class="bi {{ $answer->is_correct ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }} fs-5"></i>
                            <div class="fw-semibold flex-grow-1">{{ $i + 1 }}. {{ $question->question_text }}</div>
                            <span class="badge text-bg-light border align-self-start">{{ $question->quiz->topic->name }}</span>
                        </div>
                        <div class="ms-4">@include('partials.question-image', ['question' => $question])</div>
                        <ul class="list-unstyled ms-4 mb-2">
                            @foreach ($question->choices as $choice)
                                <li class="small py-1 @if ($choice->is_correct) text-success fw-semibold @elseif ($choice->id === $answer->choice_id) text-danger @endif">
                                    <i class="bi {{ $choice->is_correct ? 'bi-check-lg' : ($choice->id === $answer->choice_id ? 'bi-x-lg' : 'bi-dot') }}"></i>
                                    {{ $choice->choice_text }}
                                    @if ($choice->id === $answer->choice_id) <span class="badge text-bg-light border">your answer</span> @endif
                                </li>
                            @endforeach
                            @if (! $answer->choice_id)
                                <li class="small text-danger"><i class="bi bi-dash-circle"></i> Not answered</li>
                            @endif
                        </ul>
                        <div class="ms-4 small bg-light rounded p-2"><i class="bi bi-info-circle text-primary"></i> {{ $question->explanation }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
