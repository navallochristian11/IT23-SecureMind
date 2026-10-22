@extends('layouts.app')
@section('title', 'Preview: '.$lesson->title)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <span class="badge text-bg-secondary"><i class="bi bi-eye"></i> Preview: this is how learners see the lesson</span>
        <div class="d-flex gap-2">
            <a href="{{ route('manage.lessons.index', ['topic_id' => $lesson->topic_id]) }}" class="btn btn-outline-secondary btn-sm">Back</a>
            <a href="{{ route('manage.lessons.edit', $lesson) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4 p-md-5">
            <div class="small text-muted mb-1"><i class="bi {{ $lesson->topic->icon }}"></i> {{ $lesson->topic->name }} · Lesson {{ $lesson->order }}</div>
            @if ($lesson->is_followup)
                <span class="badge text-bg-warning mb-2">Follow-up review lesson</span>
            @endif
            <h1 class="h3 page-title">{{ $lesson->title }}</h1>
            <div class="lesson-content">{!! $lesson->content !!}</div>
        </div>
    </div>
@endsection
