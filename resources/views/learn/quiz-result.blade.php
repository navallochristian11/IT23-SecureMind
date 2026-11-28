@extends('layouts.app')
@section('title', 'Quiz result')

@section('content')
    @php($topic = $attempt->quiz->topic)
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('learn.topics.show', $topic) }}">{{ $topic->name }}</a></li>
            <li class="breadcrumb-item active">Quiz result</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-9">
            {{-- Score summary --}}
            <div class="card mb-4 {{ $attempt->passed ? 'border-success' : 'border-danger' }}">
                <div class="card-body d-flex flex-wrap align-items-center gap-4">
                    <div class="text-center">
                        <div class="display-4 fw-bold {{ $attempt->passed ? 'text-success' : 'text-danger' }}">{{ $attempt->score }}%</div>
                        <span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->passed ? 'PASSED' : 'NOT PASSED' }}</span>
                    </div>
                    <div class="flex-grow-1">
                        <h1 class="h4 page-title mb-1">{{ $attempt->quiz->title }}</h1>
                        <p class="text-muted mb-2">
                            {{ $attempt->answers->where('is_correct', true)->count() }} of {{ $attempt->answers->count() }} correct ·
                            passing score {{ $attempt->quiz->passing_score }}% · {{ $attempt->created_at->format('M d, Y g:i A') }}
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('learn.quizzes.show', $attempt->quiz) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-repeat"></i> Retake quiz</a>
                            <a href="{{ route('learn.topics.show', $topic) }}" class="btn btn-outline-secondary btn-sm">Back to topic</a>
                        </div>
                    </div>
                </div>
            </div>

            @if ($justCompleted)
                <div class="alert alert-success"><i class="bi bi-trophy-fill"></i> Great work! You finished your follow-up training for {{ $topic->name }}.</div>
            @endif

            @if ($recommendation)
                @include('learn.partials.recommendation-box', ['recommendation' => $recommendation, 'topic' => $topic])
            @endif

            {{-- Each question marked right / wrong with its explanation --}}
            <h2 class="h5 text-navy mb-3">Review your answers</h2>
            @foreach ($attempt->answers as $i => $answer)
                <div class="card mb-3 {{ $answer->is_correct ? 'border-success-subtle' : 'border-danger-subtle' }}">
                    <div class="card-body">
                        <div class="d-flex gap-2 mb-2">
                            <i class="bi {{ $answer->is_correct ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }} fs-5"></i>
                            <div class="fw-semibold">{{ $i + 1 }}. {{ $answer->question->question_text }}</div>
                        </div>
                        <div class="ms-4">@include('partials.question-image', ['question' => $answer->question])</div>
                        <ul class="list-unstyled ms-4 mb-2">
                            @foreach ($answer->question->choices as $choice)
                                <li class="small py-1
                                    @if ($choice->is_correct) text-success fw-semibold @elseif ($choice->id === $answer->choice_id) text-danger @endif">
                                    @if ($choice->is_correct)
                                        <i class="bi bi-check-lg"></i>
                                    @elseif ($choice->id === $answer->choice_id)
                                        <i class="bi bi-x-lg"></i>
                                    @else
                                        <i class="bi bi-dot"></i>
                                    @endif
                                    {{ $choice->choice_text }}
                                    @if ($choice->id === $answer->choice_id) <span class="badge text-bg-light border">your answer</span> @endif
                                </li>
                            @endforeach
                        </ul>
                        <div class="ms-4 small bg-light rounded p-2"><i class="bi bi-info-circle text-primary"></i> {{ $answer->question->explanation }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
