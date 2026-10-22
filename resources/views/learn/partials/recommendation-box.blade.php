{{-- Shown when the learner has a pending follow-up recommendation for this topic. --}}
<div class="alert alert-warning">
    <div class="d-flex gap-3 align-items-start">
        <i class="bi bi-lightbulb-fill fs-3"></i>
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Follow-up training recommended: {{ $topic->name }}</h2>
            <p class="small mb-2">Reason: {{ $recommendation->reason }}. To finish it, complete the review lesson and pass the quiz again.</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($topic->followupLessons as $lesson)
                    <a href="{{ route('learn.lessons.show', $lesson) }}" class="btn btn-sm btn-warning"><i class="bi bi-journal-text"></i> {{ $lesson->title }}</a>
                @endforeach
                @if ($topic->quiz)
                    <a href="{{ route('learn.quizzes.show', $topic->quiz) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-arrow-repeat"></i> Retake quiz</a>
                @endif
            </div>
        </div>
    </div>
</div>
