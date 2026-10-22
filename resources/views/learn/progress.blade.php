@extends('layouts.app')
@section('title', 'My Progress')

@section('content')
    <h1 class="h3 page-title mb-1">My Progress</h1>
    <p class="text-muted mb-4">Your full training history: quiz scores, scenario choices and completed lessons.</p>

    {{-- Line chart of quiz scores over time --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-graph-up me-1"></i> Quiz scores over time</div>
        <div class="card-body">
            @if (count($chart['scores']))
                <div style="height: 300px;"><canvas id="scoreChart"></canvas></div>
            @else
                <div class="empty-state"><i class="bi bi-graph-up"></i>Take a quiz to see your score chart.</div>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- Quiz attempts --}}
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-ui-checks me-1"></i> Quiz attempts</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Date</th><th>Topic</th><th class="text-end">Score</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($quizAttempts as $attempt)
                                <tr>
                                    <td class="small">{{ $attempt->created_at->format('M d, Y g:i A') }}</td>
                                    <td>{{ $attempt->quiz->topic->name }}</td>
                                    <td class="text-end"><span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->score }}%</span></td>
                                    <td class="text-end"><a href="{{ route('learn.quizzes.result', $attempt) }}" class="small">Review</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No quiz attempts yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Scenario attempts --}}
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-envelope-paper me-1"></i> Scenario choices</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Date</th><th>Scenario</th><th class="text-end">Result</th></tr></thead>
                        <tbody>
                            @forelse ($scenarioAttempts as $attempt)
                                <tr>
                                    <td class="small">{{ $attempt->created_at->format('M d, Y g:i A') }}</td>
                                    <td>
                                        <a href="{{ route('learn.scenarios.result', $attempt) }}">{{ $attempt->scenario->title }}</a>
                                        <div class="small text-muted">{{ $attempt->scenario->topic->name }}</div>
                                    </td>
                                    <td class="text-end"><span class="badge {{ $attempt->is_safe ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->is_safe ? 'Safe' : 'Unsafe' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No scenarios answered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Completed lessons --}}
        <div class="col-12">
            <div class="card">
                <div class="card-header"><i class="bi bi-journal-check me-1"></i> Completed lessons ({{ $lessonCompletions->count() }})</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light"><tr><th>Completed</th><th>Lesson</th><th>Topic</th></tr></thead>
                        <tbody>
                            @forelse ($lessonCompletions as $completion)
                                <tr>
                                    <td class="small">{{ $completion->completed_at->format('M d, Y g:i A') }}</td>
                                    <td>{{ $completion->lesson->title }} @if ($completion->lesson->is_followup)<span class="badge text-bg-warning">Review</span>@endif</td>
                                    <td>{{ $completion->lesson->topic->name }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No lessons completed yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('scoreChart');
    if (!canvas) return;

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: @json($chart['labels']),
            datasets: [
                { label: 'Quiz score (%)', data: @json($chart['scores']), borderColor: '#1e5bd8', backgroundColor: 'rgba(30,91,216,.12)', fill: true, tension: .3, pointRadius: 5 },
                { label: 'Passing score', data: @json($chart['passing']), borderColor: '#f0ad00', borderDash: [6, 6], pointRadius: 0, fill: false },
            ],
        },
        options: {
            maintainAspectRatio: false,
            scales: { y: { min: 0, max: 100, ticks: { callback: v => v + '%' } } },
        },
    });
});
</script>
@endpush
