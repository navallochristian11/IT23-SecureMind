@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Administrator Dashboard</h1>
            <p class="text-muted mb-0">Institution-wide security awareness at a glance.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-plus"></i> Add user</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-sm"><i class="bi bi-bar-chart-line"></i> Open reports</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            ['bi-people', $counts['learners'], 'Learners', route('admin.users.index', ['role' => 'learner'])],
            ['bi-person-workspace', $counts['trainers'], 'Trainers', route('admin.users.index', ['role' => 'trainer'])],
            ['bi-building', $counts['departments'], 'Departments', route('admin.departments.index')],
            ['bi-check2-all', $summary['completion_rate'].'%', 'Lesson completion rate', route('admin.reports.index')],
            ['bi-percent', $summary['average_score'].'%', 'Average quiz score', route('admin.reports.index')],
            ['bi-shield-exclamation', $summary['unsafe_rate'].'%', 'Unsafe scenario choices', route('admin.reports.index')],
            ['bi-inboxes', $summary['phishing_detection_rate'].'%', 'Phishing emails detected', route('admin.reports.index')],
            ['bi-mortarboard', $summary['exam_pass_rate'].'%', 'Final exam pass rate', route('manage.exam.index')],
        ] as [$icon, $value, $label, $url])
            <div class="col-6 col-md-3 col-xxl-3">
                <a href="{{ $url }}" class="card stat-card h-100 text-decoration-none">
                    <div class="card-body">
                        <div class="stat-icon mb-2"><i class="bi {{ $icon }}"></i></div>
                        <div class="stat-value">{{ $value }}</div>
                        <div class="small text-muted">{{ $label }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Security alerts (login protection + RBAC monitoring) --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <div class="card h-100 {{ $security['lockouts'] ? 'border-danger' : '' }}">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-shield-exclamation text-danger me-1"></i> Security alerts</span>
                    <a href="{{ route('admin.logs.index', ['category' => 'security']) }}" class="small">Open security log</a>
                </div>
                <div class="card-body pb-0">
                    <div class="row g-2 text-center mb-3">
                        @foreach ([
                            [$security['failed'], 'Failed sign-ins (24h)', 'warning'],
                            [$security['lockouts'], 'Account lockouts (24h)', 'danger'],
                            [$security['denied'], 'Blocked page access (24h)', 'warning'],
                            [$counts['inactive'], 'Deactivated accounts', 'secondary'],
                        ] as [$value, $label, $color])
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-2 h-100">
                                    <div class="fs-4 fw-bold {{ $value ? 'text-'.$color : 'text-muted' }}">{{ $value }}</div>
                                    <div class="small text-muted">{{ $label }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($security['recent'] as $log)
                        <li class="list-group-item small d-flex gap-2">
                            <span class="badge {{ $log->severityBadge() }} align-self-start">{{ $log->event }}</span>
                            <span class="flex-grow-1">{{ $log->description }}<div class="text-muted">{{ $log->user?->name ?? 'Unknown user' }} · {{ $log->ip_address ?? '-' }}</div></span>
                            <span class="text-muted text-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="list-group-item small text-muted">No security warnings.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-exclamation text-warning me-1"></i> Learners at risk</span>
                    <a href="{{ route('admin.reports.index') }}" class="small">Full report</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($atRisk as $row)
                        <li class="list-group-item">
                            <div class="fw-semibold small">{{ $row['name'] }} <span class="text-muted fw-normal">· {{ $row['department'] }}</span></div>
                            <div class="small text-danger">{{ $row['reasons'] }}</div>
                        </li>
                    @empty
                        <li class="list-group-item small text-muted">No learners at risk right now.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-bar-chart me-1"></i> Average quiz score per topic</div>
                <div class="card-body"><div style="height: 280px;"><canvas id="topicChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-lightbulb me-1"></i> Pending follow-up training by topic</div>
                <ul class="list-group list-group-flush">
                    @forelse ($pendingByTopic as $topicName => $count)
                        <li class="list-group-item d-flex justify-content-between">{{ $topicName }} <span class="badge text-bg-warning">{{ $count }}</span></li>
                    @empty
                        <li class="list-group-item text-muted">No pending recommendations.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><span><i class="bi bi-person-plus me-1"></i> Newest users</span><a href="{{ route('admin.users.index') }}" class="small">All users</a></div>
                <ul class="list-group list-group-flush">
                    @foreach ($recentUsers as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $user->name }}<div class="small text-muted">{{ $user->department?->name ?? 'No department' }}</div></span>
                            <span class="badge text-bg-light border">{{ $user->roleLabel() }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-ui-checks me-1"></i> Latest quiz attempts</div>
                <ul class="list-group list-group-flush">
                    @forelse ($recentAttempts as $attempt)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $attempt->user->name }}<div class="small text-muted">{{ $attempt->quiz->topic->name }} · {{ $attempt->created_at->diffForHumans() }}</div></span>
                            <span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->score }}%</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No attempts yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const rows = @json($byTopic);
    new Chart(document.getElementById('topicChart'), {
        type: 'bar',
        data: {
            labels: rows.map(r => r.topic),
            datasets: [{ label: 'Average score (%)', data: rows.map(r => r.average_score), backgroundColor: '#1e5bd8', borderRadius: 6 }],
        },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 100 } } },
    });
});
</script>
@endpush
