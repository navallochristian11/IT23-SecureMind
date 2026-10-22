@extends('layouts.app')
@section('title', 'Quizzes')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Quizzes</h1>
            <p class="text-muted mb-0">One assessment quiz per topic. Open a quiz to manage its questions and choices.</p>
        </div>
        @if ($topicsWithoutQuiz > 0)
            <a href="{{ route('manage.quizzes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New quiz</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Quiz</th><th>Topic</th><th class="text-center">Questions</th><th class="text-center">Passing</th><th class="text-center">Attempts</th><th class="text-center">Avg score</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($quizzes as $quiz)
                        <tr>
                            <td class="fw-semibold"><a href="{{ route('manage.quizzes.show', $quiz) }}">{{ $quiz->title }}</a></td>
                            <td><i class="bi {{ $quiz->topic->icon }} me-1"></i>{{ $quiz->topic->name }}</td>
                            <td class="text-center">{{ $quiz->questions_count }}</td>
                            <td class="text-center">{{ $quiz->passing_score }}%</td>
                            <td class="text-center">{{ $quiz->attempts_count }}</td>
                            <td class="text-center">{{ $quiz->attempts_avg_score !== null ? round($quiz->attempts_avg_score, 1).'%' : '-' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('manage.quizzes.show', $quiz) }}" class="btn btn-sm btn-outline-secondary" title="Questions"><i class="bi bi-list-check"></i></a>
                                <a href="{{ route('manage.quizzes.edit', $quiz) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('manage.quizzes.destroy', $quiz) }}" class="d-inline" onsubmit="return confirm('Delete this quiz, its questions and all attempts?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-ui-checks"></i>No quizzes yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
