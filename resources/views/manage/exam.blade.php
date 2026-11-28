@extends('layouts.app')
@section('title', 'Final Exam')

@section('content')
    <h1 class="h3 page-title mb-1">Final Assessment Exam</h1>
    <p class="text-muted mb-4">
        Learners unlock the exam after completing every topic. Each attempt draws random questions from the topic quizzes,
        so adding questions to a quiz also grows the exam question bank.
    </p>

    <div class="row g-4 mb-4">
        <div class="col-xl-5">
            <form method="POST" action="{{ route('manage.exam.update') }}" class="card h-100">
                @csrf @method('PUT')
                <div class="card-header">Exam settings</div>
                <div class="card-body row g-3">
                    <div class="col-12">
                        <label class="form-label" for="title">Title</label>
                        <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $exam->title) }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" rows="2" class="form-control">{{ old('description', $exam->description) }}</textarea>
                    </div>
                    <div class="col-4">
                        <label class="form-label" for="questions_per_topic">Questions / topic</label>
                        <input id="questions_per_topic" type="number" min="1" max="50" name="questions_per_topic" class="form-control @error('questions_per_topic') is-invalid @enderror" value="{{ old('questions_per_topic', $exam->questions_per_topic) }}">
                    </div>
                    <div class="col-4">
                        <label class="form-label" for="time_limit_minutes">Time limit (min)</label>
                        <input id="time_limit_minutes" type="number" min="5" max="180" name="time_limit_minutes" class="form-control @error('time_limit_minutes') is-invalid @enderror" value="{{ old('time_limit_minutes', $exam->time_limit_minutes) }}">
                    </div>
                    <div class="col-4">
                        <label class="form-label" for="passing_score">Passing (%)</label>
                        <input id="passing_score" type="number" min="1" max="100" name="passing_score" class="form-control @error('passing_score') is-invalid @enderror" value="{{ old('passing_score', $exam->passing_score) }}">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $exam->is_active))>
                            <label class="form-check-label" for="is_active">Exam available to learners</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-end"><button class="btn btn-primary"><i class="bi bi-save"></i> Save settings</button></div>
            </form>
        </div>
        <div class="col-xl-7">
            <div class="row g-3 mb-3">
                @foreach ([['bi-pencil-square', $stats['attempts'], 'Submitted attempts'], ['bi-percent', $stats['average'].'%', 'Average score'], ['bi-award', $stats['passed'], 'Learners passed']] as [$icon, $value, $label])
                    <div class="col-4">
                        <div class="card stat-card h-100"><div class="card-body"><div class="stat-icon mb-2"><i class="bi {{ $icon }}"></i></div><div class="stat-value">{{ $value }}</div><div class="small text-muted">{{ $label }}</div></div></div>
                    </div>
                @endforeach
            </div>
            <div class="card">
                <div class="card-header">Question bank per topic</div>
                <ul class="list-group list-group-flush">
                    @foreach ($topics as $topic)
                        @php($available = $topic->quiz->questions_count)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="bi {{ $topic->icon }}"></i> {{ $topic->name }}</span>
                            <span class="small {{ $available < $exam->questions_per_topic ? 'text-danger' : 'text-muted' }}">
                                {{ min($available, $exam->questions_per_topic) }} drawn from {{ $available }} questions
                                @if ($available < $exam->questions_per_topic)<i class="bi bi-exclamation-triangle" title="Fewer questions than requested"></i>@endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Latest results</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>Submitted</th><th>Learner</th><th>Department</th><th class="text-center">Score</th><th>Weak topics</th><th class="text-center">Time used</th></tr></thead>
                <tbody>
                    @forelse ($attempts as $attempt)
                        <tr>
                            <td class="small">{{ $attempt->submitted_at->format('M d, Y g:i A') }}</td>
                            <td>{{ $attempt->user->name }}</td>
                            <td class="small">{{ $attempt->user->department?->name ?? '-' }}</td>
                            <td class="text-center"><span class="badge {{ $attempt->passed ? 'text-bg-success' : 'text-bg-danger' }}">{{ $attempt->score }}%</span></td>
                            <td class="small">{{ collect($attempt->topic_scores)->where('score', '<', $exam->passing_score)->pluck('topic')->implode(', ') ?: '-' }}</td>
                            <td class="text-center small">{{ $attempt->durationLabel() }} @if ($attempt->timed_out)<span class="badge text-bg-warning">expired</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="bi bi-mortarboard"></i>No exam attempts yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $attempts->links() }}</div>
@endsection
