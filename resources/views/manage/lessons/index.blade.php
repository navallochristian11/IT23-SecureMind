@extends('layouts.app')
@section('title', 'Lessons')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Lessons</h1>
            <p class="text-muted mb-0">Lesson content for each topic. Review lessons are recommended after missed questions.</p>
        </div>
        <a href="{{ route('manage.lessons.create', ['topic_id' => request('topic_id')]) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New lesson</a>
    </div>

    {{-- Filter by topic --}}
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
                    <tr><th>#</th><th>Title</th><th>Topic</th><th>Type</th><th class="text-center">Completions</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($lessons as $lesson)
                        <tr>
                            <td>{{ $lesson->order }}</td>
                            <td class="fw-semibold">{{ $lesson->title }}</td>
                            <td><i class="bi {{ $lesson->topic->icon }} me-1"></i>{{ $lesson->topic->name }}</td>
                            <td>
                                @if ($lesson->is_followup)
                                    <span class="badge text-bg-warning">Follow-up review</span>
                                @else
                                    <span class="badge text-bg-light border">Regular</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $lesson->completions_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('manage.lessons.show', $lesson) }}" class="btn btn-sm btn-outline-secondary" title="Preview"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('manage.lessons.edit', $lesson) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('manage.lessons.destroy', $lesson) }}" class="d-inline" onsubmit="return confirm('Delete this lesson?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="bi bi-journal"></i>No lessons found.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $lessons->links() }}</div>
@endsection
