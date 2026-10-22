@extends('layouts.app')
@section('title', 'Trainer Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Trainer Dashboard</h1>
            <p class="text-muted mb-0">Create training content, assign it, and monitor learners.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('manage.lessons.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> New lesson</a>
            <a href="{{ route('manage.scenarios.create') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-lg"></i> New scenario</a>
            <a href="{{ route('manage.assignments.create') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-calendar-plus"></i> Assign training</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            ['bi-people', $stats['learners'], 'Learners'],
            ['bi-journal-text', $stats['lessons'], 'Lessons'],
            ['bi-question-circle', $stats['questions'], 'Quiz questions'],
            ['bi-envelope-paper', $stats['scenarios'], 'Scenarios'],
            ['bi-percent', $stats['average_score'].'%', 'Average quiz score'],
            ['bi-lightbulb', $stats['pending'], 'Pending follow-ups'],
        ] as [$icon, $value, $label])
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="stat-icon mb-2"><i class="bi {{ $icon }}"></i></div>
                        <div class="stat-value">{{ $value }}</div>
                        <div class="small text-muted">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <span><i class="bi bi-ui-checks me-1"></i> Latest quiz attempts</span>
                    <a href="{{ route('manage.monitoring') }}" class="small">Monitoring</a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                            @forelse ($recentQuizzes as $attempt)
                                <tr>
                                    <td>{{ $attempt->user->name }}<div class="small text-muted">{{ $attempt->created_at->diffForHumans() }}</div></td>
                                    <td class="small">{{ $attempt->quiz->topic->name }}</td>
                                    <td class="text-end"><span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->score }}%</span></td>
                                </tr>
                            @empty
                                <tr><td class="text-center text-muted py-4">No attempts yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-shield-exclamation me-1 text-danger"></i> Latest unsafe scenario choices</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                            @forelse ($recentUnsafe as $attempt)
                                <tr>
                                    <td>{{ $attempt->user->name }}<div class="small text-muted">{{ $attempt->created_at->diffForHumans() }}</div></td>
                                    <td class="small">{{ $attempt->scenario->title }}<div class="text-muted">{{ $attempt->scenario->topic->name }}</div></td>
                                </tr>
                            @empty
                                <tr><td class="text-center text-muted py-4">No unsafe choices recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
