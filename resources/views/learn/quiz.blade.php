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
            <div class="mb-3">
                <h1 class="h3 page-title mb-1">{{ $quiz->title }}</h1>
                <p class="text-muted mb-0">
                    {{ $quiz->questions->count() }} questions · passing score {{ $quiz->passing_score }}%
                    @if ($attemptCount) · this will be attempt #{{ $attemptCount + 1 }} @endif
                </p>
                @if ($quiz->questions->whereNotNull('image_path')->count())
                    <p class="small text-muted mb-0"><i class="bi bi-image"></i> Some questions show a screenshot of a realistic attack. Read every detail: sender, address bar, links and file names. Click an image to enlarge it.</p>
                @endif
            </div>

            @if ($quiz->questions->isEmpty())
                <div class="card"><div class="empty-state"><i class="bi bi-ui-checks"></i>This quiz has no questions yet.</div></div>
            @else
                <div class="card quiz-progress mb-3 shadow-sm">
                    <div class="card-body py-2 d-flex align-items-center gap-3">
                        <span class="small text-nowrap">Answered <strong id="answered-count">0</strong> of {{ $quiz->questions->count() }}</span>
                        <div class="progress flex-grow-1" style="height: 8px;"><div id="answered-bar" class="progress-bar" style="width: 0%"></div></div>
                    </div>
                </div>

                <form method="POST" action="{{ route('learn.quizzes.submit', $quiz) }}" id="quiz-form">
                    @csrf
                    @foreach ($quiz->questions as $i => $question)
                        @php($field = 'answers.'.$question->id)
                        <div class="card mb-3 @error($field) border-danger @enderror">
                            <div class="card-body">
                                <div class="fw-semibold mb-3">
                                    {{ $i + 1 }}. {{ $question->question_text }}
                                    @if ($question->image_path)<span class="badge text-bg-light border ms-1"><i class="bi bi-image"></i> Image</span>@endif
                                </div>
                                @include('partials.question-image', ['question' => $question])
                                {{-- Choices are shown in random order so the answer position cannot be memorized. --}}
                                @foreach ($question->choices->shuffle() as $choice)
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('quiz-form');
    if (!form) return;
    const total = {{ $quiz->questions->count() }};
    const update = () => {
        const answered = new Set([...form.querySelectorAll('input[type=radio]:checked')].map(i => i.name)).size;
        document.getElementById('answered-count').textContent = answered;
        document.getElementById('answered-bar').style.width = (answered / total * 100) + '%';
    };
    form.addEventListener('change', update);
    update();
});
</script>
@endpush
