@extends('layouts.app')
@section('title', $quiz->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('learn.topics.show', $quiz->topic) }}">{{ $quiz->topic->name }}</a></li>
            <li class="breadcrumb-item active">Quiz</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="mb-4">
                <h1 class="h3 page-title mb-1">{{ $quiz->title }}</h1>
                <p class="text-muted mb-0">
                    {{ $quiz->questions->count() }} questions · passing score {{ $quiz->passing_score }}%
                    @if ($attemptCount) · this will be attempt #{{ $attemptCount + 1 }} @endif
                </p>
            </div>

            @if ($quiz->questions->isEmpty())
                <div class="card"><div class="empty-state"><i class="bi bi-ui-checks"></i>This quiz has no questions yet.</div></div>
            @else
                <form method="POST" action="{{ route('learn.quizzes.submit', $quiz) }}">
                    @csrf
                    @foreach ($quiz->questions as $i => $question)
                        @php($field = 'answers.'.$question->id)
                        <div class="card mb-3 @error($field) border-danger @enderror">
                            <div class="card-body">
                                <div class="fw-semibold mb-3">{{ $i + 1 }}. {{ $question->question_text }}</div>
                                @foreach ($question->choices as $choice)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" id="c{{ $choice->id }}" value="{{ $choice->id }}" @checked(old($field) == $choice->id)>
                                        <label class="form-check-label" for="c{{ $choice->id }}">{{ $choice->choice_text }}</label>
                                    </div>
                                @endforeach
                                @error($field)<div class="text-danger small mt-2"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('learn.topics.show', $quiz->topic) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary px-4"><i class="bi bi-send"></i> Submit answers</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
