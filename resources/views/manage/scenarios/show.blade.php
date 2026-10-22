@extends('layouts.app')
@section('title', 'Preview: '.$scenario->title)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="badge text-bg-secondary mb-1"><i class="bi bi-eye"></i> Preview: this is how learners see the scenario</span>
            <h1 class="h3 page-title mb-0">{{ $scenario->title }}</h1>
            <div class="small text-muted"><i class="bi {{ $scenario->topic->icon }}"></i> {{ $scenario->topic->name }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('manage.scenarios.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
            <a href="{{ route('manage.scenarios.edit', $scenario) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-9">
            @include('partials.scenario-display', ['scenario' => $scenario])

            <h2 class="h5 text-navy mb-3">Options and feedback</h2>
            <div class="list-group">
                @foreach ($scenario->options as $option)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="fw-semibold">{{ $option->option_text }}</span>
                            <span class="badge align-self-start {{ $option->is_safe ? 'text-bg-success' : 'text-bg-danger' }}">{{ $option->is_safe ? 'Safe' : 'Unsafe' }}</span>
                        </div>
                        <div class="small text-muted">{{ $option->feedback }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
