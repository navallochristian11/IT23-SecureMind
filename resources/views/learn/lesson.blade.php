@extends('layouts.app')
@section('title', $lesson->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('learn.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('learn.topics.show', $lesson->topic) }}">{{ $lesson->topic->name }}</a></li>
            <li class="breadcrumb-item active">Lesson {{ $position }} of {{ $total }}</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            @if ($lesson->is_followup)
                                <span class="badge text-bg-warning mb-2"><i class="bi bi-arrow-repeat"></i> Follow-up review lesson</span>
                            @endif
                            <h1 class="h3 page-title mb-0">{{ $lesson->title }}</h1>
                        </div>
                        @if ($isCompleted)
                            <span class="badge text-bg-success fs-6"><i class="bi bi-check-circle"></i> Completed</span>
                        @endif
                    </div>

                    {{-- Trusted HTML written by an admin/trainer (management pages are role-protected). --}}
                    <div class="lesson-content">{!! $lesson->content !!}</div>

                    <hr class="my-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            @if ($previous)
                                <a href="{{ route('learn.lessons.show', $previous) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Previous</a>
                            @endif
                        </div>

                        @unless ($isCompleted)
                            <form method="POST" action="{{ route('learn.lessons.complete', $lesson) }}">
                                @csrf
                                <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Mark as complete</button>
                            </form>
                        @endunless

                        <div>
                            @if ($next)
                                <a href="{{ route('learn.lessons.show', $next) }}" class="btn btn-primary">Next <i class="bi bi-arrow-right"></i></a>
                            @elseif ($lesson->topic->quiz)
                                <a href="{{ route('learn.quizzes.show', $lesson->topic->quiz) }}" class="btn btn-primary">Take the quiz <i class="bi bi-ui-checks"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
