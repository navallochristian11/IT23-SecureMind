@extends('layouts.app')
@section('title', $attempt->exam->title)

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="mb-3">
                <h1 class="h3 page-title mb-1">{{ $attempt->exam->title }}</h1>
                <p class="text-muted mb-0">{{ $attempt->answers->count() }} questions · passing score {{ $attempt->exam->passing_score }}% · started {{ $attempt->started_at->format('g:i A') }}</p>
            </div>

            {{-- Sticky timer: the real deadline is checked on the server. --}}
            <div class="card exam-timer mb-3 shadow-sm" id="exam-timer">
                <div class="card-body py-2 d-flex flex-wrap align-items-center gap-3">
                    <i class="bi bi-stopwatch fs-4 text-primary"></i>
                    <div><div class="small text-muted">Time left</div><div class="time" id="time-left">--:--</div></div>
                    <div class="flex-grow-1">
                        <div class="small">Answered <strong id="answered-count">0</strong> of {{ $attempt->answers->count() }}</div>
                        <div class="progress" style="height: 8px;"><div id="answered-bar" class="progress-bar" style="width: 0%"></div></div>
                    </div>
                    <button form="exam-form" class="btn btn-primary"><i class="bi bi-send-check"></i> Submit exam</button>
                </div>
            </div>

            <form method="POST" action="{{ route('learn.exam.submit', $attempt) }}" id="exam-form">
                @csrf
                @foreach ($attempt->answers as $i => $row)
                    @php($question = $row->question)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between gap-2 mb-3">
                                <div class="fw-semibold">{{ $i + 1 }}. {{ $question->question_text }}</div>
                                <span class="badge text-bg-light border align-self-start text-nowrap"><i class="bi {{ $question->quiz->topic->icon }}"></i> {{ $question->quiz->topic->name }}</span>
                            </div>
                            @include('partials.question-image', ['question' => $question])
                            @foreach ($question->choices->shuffle() as $choice)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" id="e{{ $row->id }}c{{ $choice->id }}" value="{{ $choice->id }}">
                                    <label class="form-check-label" for="e{{ $row->id }}c{{ $choice->id }}">{{ $choice->choice_text }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-end">
                    <button class="btn btn-primary btn-lg px-4"><i class="bi bi-send-check"></i> Submit exam</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('exam-form');
    const timer = document.getElementById('exam-timer');
    const timeLeft = document.getElementById('time-left');
    const total = {{ $attempt->answers->count() }};
    const storageKey = 'sm-exam-{{ $attempt->id }}';
    let submitting = false;

    // Deadline from the SERVER (seconds remaining when the page was generated).
    const deadline = Date.now() + {{ $attempt->secondsRemaining() }} * 1000;

    // Keep answers if the page is reloaded (stored only in this browser, cleared on submit).
    const saved = JSON.parse(sessionStorage.getItem(storageKey) || '{}');
    Object.entries(saved).forEach(([name, value]) => {
        const input = form.querySelector(`input[name="${name}"][value="${value}"]`);
        if (input) input.checked = true;
    });

    const countAnswered = () => new Set([...form.querySelectorAll('input[type=radio]:checked')].map(i => i.name)).size;
    const updateProgress = () => {
        const answered = countAnswered();
        document.getElementById('answered-count').textContent = answered;
        document.getElementById('answered-bar').style.width = (answered / total * 100) + '%';
    };

    form.addEventListener('change', e => {
        saved[e.target.name] = e.target.value;
        sessionStorage.setItem(storageKey, JSON.stringify(saved));
        updateProgress();
    });

    form.addEventListener('submit', e => {
        if (submitting) return;
        const unanswered = total - countAnswered();
        if (unanswered > 0 && Date.now() < deadline && !confirm(`You have ${unanswered} unanswered question(s). They will count as wrong. Submit anyway?`)) {
            e.preventDefault();
            return;
        }
        submitting = true;
        sessionStorage.removeItem(storageKey);
        window.onbeforeunload = null;
    });

    window.onbeforeunload = () => submitting ? undefined : 'Your exam is still running.';

    const tick = () => {
        const seconds = Math.max(0, Math.round((deadline - Date.now()) / 1000));
        timeLeft.textContent = String(Math.floor(seconds / 60)).padStart(2, '0') + ':' + String(seconds % 60).padStart(2, '0');
        timer.classList.toggle('warning', seconds <= 300 && seconds > 60);
        timer.classList.toggle('danger', seconds <= 60);

        if (seconds === 0 && !submitting) {
            submitting = true;
            sessionStorage.removeItem(storageKey);
            window.onbeforeunload = null;
            timeLeft.textContent = 'Time is up - submitting...';
            form.submit(); // auto-submit when time runs out
            return;
        }
        setTimeout(tick, 1000);
    };

    updateProgress();
    tick();
});
</script>
@endpush
