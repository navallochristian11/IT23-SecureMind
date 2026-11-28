@extends('layouts.app')
@section('title', 'Reports')

@section('content')
    @php($s = $report['summary'])
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Security Awareness Reports</h1>
            <p class="text-muted mb-0">Aggregate results of learners by department, topic and date range.</p>
        </div>
        <div class="d-flex gap-2">
            {{-- Exports keep the current filters --}}
            <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
            <a href="{{ route('admin.reports.csv', request()->query()) }}" class="btn btn-outline-success"><i class="bi bi-filetype-csv"></i> Export CSV</a>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="card mb-4">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small" for="department_id">Department</label>
                <select id="department_id" name="department_id" class="form-select">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(($filters['department_id'] ?? '') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="topic_id">Topic</label>
                <select id="topic_id" name="topic_id" class="form-select">
                    <option value="">All topics</option>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic->id }}" @selected(($filters['topic_id'] ?? '') == $topic->id)>{{ $topic->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small" for="from">From</label>
                <input id="from" type="date" name="from" class="form-control @error('from') is-invalid @enderror" value="{{ $filters['from'] ?? '' }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small" for="to">To</label>
                <input id="to" type="date" name="to" class="form-control @error('to') is-invalid @enderror" value="{{ $filters['to'] ?? '' }}">
                @error('to')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Apply</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['bi-people', $s['total_learners'], 'Total learners'],
            ['bi-check2-all', $s['completion_rate'].'%', 'Completion rate'],
            ['bi-percent', $s['average_score'].'%', 'Average quiz score'],
            ['bi-shield-exclamation', $s['unsafe_rate'].'%', 'Unsafe scenario choices'],
        ] as [$icon, $value, $label])
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
                        <div><div class="stat-value">{{ $value }}</div><div class="small text-muted">{{ $label }}</div></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="row g-3 mb-3">
        @foreach ([
            ['bi-inboxes', $s['phishing_detection_rate'].'%', 'Phishing emails detected', $s['inbox_attempts'].' inbox simulation attempts'],
            ['bi-mortarboard', $s['exam_pass_rate'].'%', 'Final exam pass rate', $s['exam_attempts'].' attempts · avg '.$s['exam_average_score'].'%'],
            ['bi-lightbulb', $s['pending_recommendations'], 'Pending follow-ups', $s['completed_recommendations'].' completed'],
            ['bi-ui-checks', $s['pass_rate'].'%', 'Quiz pass rate', $s['quiz_attempts'].' quiz attempts'],
        ] as [$icon, $value, $label, $note])
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
                        <div><div class="stat-value">{{ $value }}</div><div class="small text-muted">{{ $label }}</div><div class="small text-muted">{{ $note }}</div></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <p class="small text-muted mb-4">
        {{ $s['scenario_attempts'] }} scenario answers.
        Completion rate = lessons completed ÷ (learners × lessons). Phishing detection = phishing emails flagged ÷ phishing emails seen in the inbox simulation.
        The final exam covers every topic, so the topic filter does not apply to exam numbers.
    </p>

    {{-- Charts --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header">Average quiz score per topic</div>
                <div class="card-body"><div style="height: 280px;"><canvas id="scoreByTopic"></canvas></div></div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header">Completion rate per department</div>
                <div class="card-body"><div style="height: 280px;"><canvas id="completionByDept"></canvas></div></div>
            </div>
        </div>
    </div>

    {{-- Topic table --}}
    <div class="card mb-4">
        <div class="card-header">Results by topic</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Topic</th><th class="text-center">Completion</th><th class="text-center">Avg score</th><th class="text-center">Attempts</th><th class="text-center">Pass rate</th><th class="text-center">Unsafe choices</th></tr></thead>
                <tbody>
                    @foreach ($report['by_topic'] as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row['topic'] }}</td>
                            <td class="text-center">{{ $row['completion_rate'] }}%</td>
                            <td class="text-center">{{ $row['average_score'] }}%</td>
                            <td class="text-center">{{ $row['quiz_attempts'] }}</td>
                            <td class="text-center">{{ $row['pass_rate'] }}%</td>
                            <td class="text-center {{ $row['unsafe_rate'] >= 30 ? 'text-danger fw-semibold' : '' }}">{{ $row['unsafe_rate'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- At-risk learners (overall risky behavior) --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-exclamation text-danger me-1"></i> Learners at risk (need attention now)</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Learner</th><th>Department</th><th>Pending follow-ups</th><th class="text-center">Avg quiz score</th><th>Why</th></tr></thead>
                <tbody>
                    @forelse ($report['at_risk'] as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row['name'] }}</td>
                            <td class="small">{{ $row['department'] }}</td>
                            <td class="small">{{ $row['pending_topics'] ?: '-' }}</td>
                            <td class="text-center">{{ $row['average_score'] !== null ? $row['average_score'].'%' : '-' }}</td>
                            <td class="small text-danger">{{ $row['reasons'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state"><i class="bi bi-emoji-smile"></i>No learners at risk for these filters.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white small text-muted">At risk = 2+ pending follow-ups, an average latest quiz score below 70%, or phishing emails missed in the latest inbox simulation.</div>
    </div>

    {{-- Most-missed questions --}}
    <div class="card">
        <div class="card-header"><i class="bi bi-exclamation-triangle text-warning me-1"></i> Most-missed questions (where awareness is weakest)</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>#</th><th>Question</th><th>Topic</th><th class="text-center">Wrong</th><th class="text-center">Answered</th><th class="text-center">Miss rate</th></tr></thead>
                <tbody>
                    @forelse ($report['most_missed'] as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row['question'] }}</td>
                            <td class="small text-nowrap">{{ $row['topic'] }}</td>
                            <td class="text-center text-danger fw-semibold">{{ $row['wrong'] }}</td>
                            <td class="text-center">{{ $row['answered'] }}</td>
                            <td class="text-center">{{ $row['miss_rate'] }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="bi bi-emoji-smile"></i>No missed questions for these filters.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const byTopic = @json($report['by_topic']);
    const byDept = @json($report['by_department']);
    const percentAxis = { y: { min: 0, max: 100, ticks: { callback: v => v + '%' } } };

    new Chart(document.getElementById('scoreByTopic'), {
        type: 'bar',
        data: { labels: byTopic.map(r => r.topic), datasets: [{ label: 'Average score (%)', data: byTopic.map(r => r.average_score), backgroundColor: '#1e5bd8', borderRadius: 6 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: percentAxis },
    });

    new Chart(document.getElementById('completionByDept'), {
        type: 'bar',
        data: { labels: byDept.map(r => r.department), datasets: [{ label: 'Completion rate (%)', data: byDept.map(r => r.completion_rate), backgroundColor: '#0b2a6b', borderRadius: 6 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: percentAxis },
    });
});
</script>
@endpush
