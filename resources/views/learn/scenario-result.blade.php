@extends('layouts.app')
@section('title', 'Scenario feedback')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('learn.topics.show', $scenario->topic) }}">{{ $scenario->topic->name }}</a></li>
            <li class="breadcrumb-item active">Scenario feedback</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-9">
            {{-- Feedback on the learner's choice --}}
            <div class="card mb-4 {{ $attempt->is_safe ? 'border-success' : 'border-danger' }}">
                <div class="card-body d-flex gap-3">
                    <i class="bi {{ $attempt->is_safe ? 'bi-shield-check text-success' : 'bi-shield-exclamation text-danger' }}" style="font-size: 3rem;"></i>
                    <div>
                        <h1 class="h4 mb-1 {{ $attempt->is_safe ? 'text-success' : 'text-danger' }}">
                            {{ $attempt->is_safe ? 'Safe choice!' : 'Unsafe choice' }}
                        </h1>
                        <p class="mb-1"><strong>You chose:</strong> {{ $attempt->option->option_text }}</p>
                        <p class="mb-0">{{ $attempt->option->feedback }}</p>
                    </div>
                </div>
            </div>

            @if ($recommendation)
                @include('learn.partials.recommendation-box', ['recommendation' => $recommendation, 'topic' => $scenario->topic])
            @endif

            <h2 class="h5 text-navy mb-3">The scenario: {{ $scenario->title }}</h2>
            @include('partials.scenario-display', ['scenario' => $scenario])

            {{-- Explain every option so the learner learns from all of them --}}
            <h2 class="h5 text-navy mb-3">Why each option is safe or unsafe</h2>
            <div class="list-group mb-4">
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

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('learn.scenarios.show', $scenario) }}" class="btn btn-outline-primary"><i class="bi bi-arrow-repeat"></i> Try again</a>
                <a href="{{ route('learn.topics.show', $scenario->topic) }}" class="btn btn-primary">Back to {{ $scenario->topic->name }}</a>
            </div>
        </div>
    </div>
@endsection
