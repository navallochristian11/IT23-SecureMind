@extends('layouts.app')
@section('title', 'Inbox Simulation')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Phishing Inbox Simulation</h1>
            <p class="text-muted mb-0">Emails learners must flag as phishing or legitimate. A missed phishing email recommends follow-up training for its topic.</p>
        </div>
        <a href="{{ route('manage.inbox.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New email</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>From / Subject</th><th>Type</th><th>Topic</th><th class="text-center">Answers</th><th class="text-center">Flagged correctly</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($emails as $email)
                        <tr>
                            <td class="small text-muted">{{ $email->order }}</td>
                            <td>
                                <a href="{{ route('manage.inbox.show', $email) }}" class="fw-semibold">{{ $email->subject }}</a>
                                <div class="small text-muted">{{ $email->sender_name }} &lt;{{ $email->sender_email }}&gt;</div>
                            </td>
                            <td><span class="badge {{ $email->is_phishing ? 'text-bg-danger' : 'text-bg-success' }}">{{ $email->is_phishing ? 'Phishing' : 'Legitimate' }}</span></td>
                            <td class="small"><i class="bi {{ $email->topic->icon }}"></i> {{ $email->topic->name }}</td>
                            <td class="text-center">{{ $email->answers_count }}</td>
                            <td class="text-center">
                                @if ($email->answers_count)
                                    @php($rate = round($email->correct_count / $email->answers_count * 100))
                                    <span class="{{ $rate < 70 ? 'text-danger fw-semibold' : '' }}">{{ $rate }}%</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('manage.inbox.show', $email) }}" class="btn btn-sm btn-outline-secondary" title="Preview"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('manage.inbox.edit', $email) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('manage.inbox.destroy', $email) }}" class="d-inline" onsubmit="return confirm('Delete this email and its answers?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-inbox"></i>No inbox emails yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
