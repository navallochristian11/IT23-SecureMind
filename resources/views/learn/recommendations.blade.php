@extends('layouts.app')
@section('title', 'Recommendations')

@section('content')
    <h1 class="h3 page-title mb-1">Follow-up Training</h1>
    <p class="text-muted mb-4">
        When you miss a quiz question, score below the passing mark, or pick an unsafe option in a scenario,
        SecureMind recommends a short review. Finish the review lesson and pass the quiz again to complete it.
    </p>

    <h2 class="h5 text-navy mb-3">Pending ({{ $pending->count() }})</h2>
    @forelse ($pending as $item)
        @php([$recommendation, $progress] = [$item['recommendation'], $item['progress']])
        <div class="card mb-3 border-warning">
            <div class="card-body">
                <div class="d-flex gap-3 align-items-start">
                    <div class="topic-icon"><i class="bi {{ $recommendation->topic->icon }}"></i></div>
                    <div class="flex-grow-1">
                        <h3 class="h6 fw-bold mb-1">{{ $recommendation->topic->name }}</h3>
                        <div class="small text-muted mb-3">{{ $recommendation->reason }} · recommended {{ $recommendation->created_at->format('M d, Y g:i A') }}</div>

                        {{-- Step-by-step checklist --}}
                        <ol class="list-unstyled mb-0">
                            @foreach ($progress['followup_lessons'] as $lesson)
                                @php($done = in_array($lesson->id, $progress['completed_ids']))
                                <li class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <i class="bi {{ $done ? 'bi-check-circle-fill text-success' : 'bi-1-circle text-muted' }} fs-5"></i>
                                    <span>Complete the review lesson: <strong>{{ $lesson->title }}</strong></span>
                                    @unless ($done)
                                        <a href="{{ route('learn.lessons.show', $lesson) }}" class="btn btn-sm btn-warning ms-auto">Open lesson</a>
                                    @endunless
                                </li>
                            @endforeach
                            @if ($recommendation->topic->quiz)
                                <li class="d-flex flex-wrap align-items-center gap-2">
                                    <i class="bi {{ $progress['quiz_passed'] ? 'bi-check-circle-fill text-success' : 'bi-2-circle text-muted' }} fs-5"></i>
                                    <span>Retake and pass the <strong>{{ $recommendation->topic->quiz->title }}</strong> ({{ $recommendation->topic->quiz->passing_score }}% or higher)</span>
                                    @unless ($progress['quiz_passed'])
                                        <a href="{{ route('learn.quizzes.show', $recommendation->topic->quiz) }}" class="btn btn-sm btn-outline-dark ms-auto">Retake quiz</a>
                                    @endunless
                                </li>
                            @endif
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card mb-3"><div class="empty-state"><i class="bi bi-emoji-smile"></i>No pending follow-up training. Great job!</div></div>
    @endforelse

    <h2 class="h5 text-navy mt-4 mb-3">Completed ({{ $completed->count() }})</h2>
    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Topic</th><th>Reason</th><th>Recommended</th><th>Completed</th></tr></thead>
                <tbody>
                    @forelse ($completed as $recommendation)
                        <tr>
                            <td><i class="bi {{ $recommendation->topic->icon }} me-1"></i>{{ $recommendation->topic->name }}</td>
                            <td class="small">{{ $recommendation->reason }}</td>
                            <td class="small">{{ $recommendation->created_at->format('M d, Y') }}</td>
                            <td class="small"><span class="badge text-bg-success">{{ $recommendation->completed_at?->format('M d, Y') }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">None yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
