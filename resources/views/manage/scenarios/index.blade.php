@extends('layouts.app')
@section('title', 'Scenarios')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Scenarios</h1>
            <p class="text-muted mb-0">Safe simulated attacks shown inside the portal only (mock emails, messages, phone calls, web pages and situations).</p>
        </div>
        <a href="{{ route('manage.scenarios.create', ['topic_id' => request('topic_id')]) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New scenario</a>
    </div>

    <form class="d-flex flex-wrap gap-2 mb-3" method="GET">
        <select name="topic_id" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">All topics</option>
            @foreach ($topics as $topic)
                <option value="{{ $topic->id }}" @selected(request('topic_id') == $topic->id)>{{ $topic->name }}</option>
            @endforeach
        </select>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Title</th><th>Topic</th><th>Type</th><th class="text-center">Options</th><th class="text-center">Answers</th><th class="text-center">Unsafe %</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($scenarios as $scenario)
                        <tr>
                            <td class="fw-semibold"><a href="{{ route('manage.scenarios.show', $scenario) }}">{{ $scenario->title }}</a></td>
                            <td><i class="bi {{ $scenario->topic->icon }} me-1"></i>{{ $scenario->topic->name }}</td>
                            <td><span class="badge text-bg-light border"><i class="bi {{ $scenario->icon() }}"></i> {{ $scenario->typeLabel() }}</span> @if ($scenario->image_path)<i class="bi bi-image text-muted" title="Has an image"></i>@endif</td>
                            <td class="text-center">{{ $scenario->options_count }}</td>
                            <td class="text-center">{{ $scenario->attempts_count }}</td>
                            <td class="text-center">{{ $scenario->attempts_count ? round($scenario->unsafe_count / $scenario->attempts_count * 100).'%' : '-' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('manage.scenarios.show', $scenario) }}" class="btn btn-sm btn-outline-secondary" title="Preview"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('manage.scenarios.edit', $scenario) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('manage.scenarios.destroy', $scenario) }}" class="d-inline" onsubmit="return confirm('Delete this scenario and its answers?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><i class="bi bi-envelope-paper"></i>No scenarios found.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $scenarios->links() }}</div>
@endsection
