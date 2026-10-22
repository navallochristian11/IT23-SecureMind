@extends('layouts.app')
@section('title', $quiz->exists ? 'Edit quiz' : 'New quiz')

@section('content')
    <h1 class="h3 page-title mb-4">{{ $quiz->exists ? 'Edit quiz' : 'New quiz' }}</h1>

    <div class="row">
        <div class="col-lg-7 col-xl-6">
            <form method="POST" action="{{ $quiz->exists ? route('manage.quizzes.update', $quiz) : route('manage.quizzes.store') }}" class="card">
                @csrf
                @if ($quiz->exists) @method('PUT') @endif
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="topic_id">Topic</label>
                        <select id="topic_id" name="topic_id" class="form-select @error('topic_id') is-invalid @enderror">
                            <option value="">Select a topic...</option>
                            @foreach ($topics as $topic)
                                <option value="{{ $topic->id }}" @selected(old('topic_id', $quiz->topic_id) == $topic->id)>{{ $topic->name }}</option>
                            @endforeach
                        </select>
                        @error('topic_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Only topics without a quiz are listed (one quiz per topic).</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="title">Title</label>
                        <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $quiz->title) }}" placeholder="e.g. Phishing Awareness Quiz">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="passing_score">Passing score (%)</label>
                        <input id="passing_score" type="number" min="1" max="100" name="passing_score" class="form-control @error('passing_score') is-invalid @enderror" value="{{ old('passing_score', $quiz->passing_score) }}">
                        @error('passing_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('manage.quizzes.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Save quiz</button>
                </div>
            </form>
        </div>
    </div>
@endsection
