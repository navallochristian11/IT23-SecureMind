@extends('layouts.app')
@section('title', $scenario->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('learn.topics.show', $scenario->topic) }}">{{ $scenario->topic->name }}</a></li>
            <li class="breadcrumb-item active">Scenario</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-9">
            <h1 class="h3 page-title mb-1">{{ $scenario->title }}</h1>
            <p class="text-muted">Read the situation carefully, then choose what you would do.
                @if ($previousAttempts) You have answered this scenario {{ $previousAttempts }} time(s) before. @endif
            </p>

            @include('partials.scenario-display', ['scenario' => $scenario])

            <form method="POST" action="{{ route('learn.scenarios.answer', $scenario) }}">
                @csrf
                <h2 class="h5 text-navy mb-3">What would you do?</h2>
                <div class="d-grid gap-2 mb-3">
                    @foreach ($scenario->options as $option)
                        <input type="radio" class="btn-check" name="option_id" id="opt{{ $option->id }}" value="{{ $option->id }}" @checked(old('option_id') == $option->id)>
                        <label class="card option-card p-3" for="opt{{ $option->id }}">
                            <span><i class="bi bi-circle me-2"></i>{{ $option->option_text }}</span>
                        </label>
                    @endforeach
                </div>
                @error('option_id')<div class="text-danger small mb-3"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                <button class="btn btn-primary px-4"><i class="bi bi-check2-square"></i> Submit my choice</button>
            </form>
        </div>
    </div>
@endsection
