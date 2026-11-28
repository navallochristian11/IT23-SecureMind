@extends('layouts.app')
@section('title', 'Monitoring')

@section('content')
    <h1 class="h3 page-title mb-1">Learner Monitoring</h1>
    <p class="text-muted mb-4">
        Completion and latest scores {{ $selectedTopic ? 'for '.$selectedTopic->name : 'across all topics' }}.
    </p>

    {{-- Filters --}}
    <form method="GET" class="card mb-3">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small" for="search">Search learner</label>
                <input id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name">
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="department_id">Department</label>
                <select id="department_id" name="department_id" class="form-select">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="topic_id">Topic</label>
                <select id="topic_id" name="topic_id" class="form-select">
                    <option value="">All topics</option>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic->id }}" @selected(request('topic_id') == $topic->id)>{{ $topic->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('manage.monitoring') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Learner</th>
                        <th>Department</th>
                        <th style="min-width: 160px;">Lesson completion</th>
                        <th class="text-center">{{ $selectedTopic ? 'Latest quiz score' : 'Avg. latest quiz score' }}</th>
                        <th class="text-center">Phishing inbox</th>
                        <th class="text-center">Final exam</th>
                        <th>Pending recommendations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($learners as $learner)
                        <tr>
                            <td>{{ $learner->name }}<div class="small text-muted">{{ $learner->email }}</div></td>
                            <td class="small">{{ $learner->department?->name ?? '-' }}</td>
                            <td>
                                <div class="small">{{ $learner->completion }}%</div>
                                <div class="progress" style="height: 6px;"><div class="progress-bar {{ $learner->completion === 100 ? 'bg-success' : '' }}" style="width: {{ $learner->completion }}%"></div></div>
                            </td>
                            <td class="text-center">
                                @if ($learner->latest_score !== null)
                                    <span class="badge {{ $learner->latest_score >= 70 ? 'text-bg-success' : 'text-bg-danger' }}">{{ $learner->latest_score }}%</span>
                                    @unless ($selectedTopic)<div class="small text-muted">{{ $learner->quizzes_taken }} quiz(zes)</div>@endunless
                                @else
                                    <span class="text-muted small">not taken</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($learner->latest_inbox)
                                    <span class="badge {{ $learner->latest_inbox->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $learner->latest_inbox->score }}%</span>
                                    @if ($learner->latest_inbox->missed_phishing)<div class="small text-danger">{{ $learner->latest_inbox->missed_phishing }} missed</div>@endif
                                @else
                                    <span class="text-muted small">not taken</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($learner->best_exam !== null)
                                    <span class="badge {{ $learner->exam_passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $learner->best_exam }}%</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @forelse ($learner->recommendations as $recommendation)
                                    <span class="badge text-bg-warning" title="{{ $recommendation->reason }}">{{ $recommendation->topic->name }}</span>
                                @empty
                                    <span class="text-muted small">None</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-people"></i>No learners match the filters.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $learners->links() }}</div>
@endsection
