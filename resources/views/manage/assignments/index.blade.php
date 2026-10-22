@extends('layouts.app')
@section('title', 'Assignments')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Training Assignments</h1>
            <p class="text-muted mb-0">Topics assigned to departments or individual learners, with due dates and completion.</p>
        </div>
        <a href="{{ route('manage.assignments.create') }}" class="btn btn-primary"><i class="bi bi-calendar-plus"></i> Assign training</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Topic</th><th>Assigned to</th><th>Due date</th><th style="min-width: 160px;">Completed</th><th>Assigned by</th><th class="text-end"></th></tr>
                </thead>
                <tbody>
                    @forelse ($assignments as $assignment)
                        @php($pct = $assignment->learner_count ? round($assignment->completed_count / $assignment->learner_count * 100) : 0)
                        <tr>
                            <td><i class="bi {{ $assignment->topic->icon }} me-1"></i>{{ $assignment->topic->name }}</td>
                            <td>
                                <i class="bi {{ $assignment->user_id ? 'bi-person' : 'bi-building' }} me-1 text-muted"></i>{{ $assignment->targetLabel() }}
                            </td>
                            <td>
                                @if ($assignment->due_date)
                                    <span class="{{ $assignment->due_date->isPast() && $pct < 100 ? 'text-danger fw-semibold' : '' }}">{{ $assignment->due_date->format('M d, Y') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">{{ $assignment->completed_count }} / {{ $assignment->learner_count }} learners</div>
                                <div class="progress" style="height: 6px;"><div class="progress-bar {{ $pct === 100 ? 'bg-success' : '' }}" style="width: {{ $pct }}%"></div></div>
                            </td>
                            <td class="small">{{ $assignment->assigner?->name ?? '-' }}<div class="text-muted">{{ $assignment->created_at->format('M d, Y') }}</div></td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('manage.assignments.destroy', $assignment) }}" onsubmit="return confirm('Remove this assignment?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="bi bi-calendar"></i>No training assigned yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $assignments->links() }}</div>
@endsection
