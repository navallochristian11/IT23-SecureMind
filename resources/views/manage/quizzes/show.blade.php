@extends('layouts.app')
@section('title', $quiz->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('manage.quizzes.index') }}">Quizzes</a></li>
            <li class="breadcrumb-item active">{{ $quiz->title }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">{{ $quiz->title }}</h1>
            <p class="text-muted mb-0"><i class="bi {{ $quiz->topic->icon }}"></i> {{ $quiz->topic->name }} · passing score {{ $quiz->passing_score }}% · {{ $quiz->questions->count() }} questions ({{ $quiz->questions->whereNotNull('image_path')->count() }} with images) · questions are also used in the final exam</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('manage.quizzes.edit', $quiz) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit quiz</a>
            <a href="{{ route('manage.questions.create', ['quiz_id' => $quiz->id]) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add question</a>
        </div>
    </div>

    @forelse ($quiz->questions as $i => $question)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between gap-2">
                    <div class="d-flex gap-3">
                        @if ($question->imageUrl())
                            <img src="{{ $question->imageUrl() }}" alt="{{ $question->image_alt }}" class="border rounded zoomable flex-shrink-0" style="width: 120px; height: 80px; object-fit: cover;">
                        @endif
                        <div class="fw-semibold">{{ $i + 1 }}. {{ $question->question_text }}</div>
                    </div>
                    <div class="text-nowrap">
                        <a href="{{ route('manage.questions.edit', $question) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('manage.questions.destroy', $question) }}" class="d-inline" onsubmit="return confirm('Delete this question?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                <ul class="list-unstyled my-2 ms-3">
                    @foreach ($question->choices as $choice)
                        <li class="small {{ $choice->is_correct ? 'text-success fw-semibold' : '' }}">
                            <i class="bi {{ $choice->is_correct ? 'bi-check-circle-fill' : 'bi-circle' }}"></i> {{ $choice->choice_text }}
                        </li>
                    @endforeach
                </ul>
                <div class="small text-muted ms-3"><i class="bi bi-info-circle"></i> {{ $question->explanation }}</div>
            </div>
        </div>
    @empty
        <div class="card"><div class="empty-state"><i class="bi bi-question-circle"></i>No questions yet. Click "Add question" to start.</div></div>
    @endforelse
@endsection
