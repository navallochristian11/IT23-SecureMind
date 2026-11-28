@extends('layouts.app')
@section('title', $question->exists ? 'Edit question' : 'New question')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('manage.quizzes.index') }}">Quizzes</a></li>
            <li class="breadcrumb-item"><a href="{{ route('manage.quizzes.show', $quiz) }}">{{ $quiz->title }}</a></li>
            <li class="breadcrumb-item active">{{ $question->exists ? 'Edit question' : 'New question' }}</li>
        </ol>
    </nav>

    <h1 class="h3 page-title mb-4">{{ $question->exists ? 'Edit question' : 'New question' }}</h1>

    @php
        // 4 choice rows: existing choices when editing, or empty rows when creating.
        $choices = $question->exists ? $question->choices->sortBy('id')->values() : collect();
        $correctIndex = old('correct', $choices->search(fn ($c) => $c->is_correct));
    @endphp

    <div class="row">
        <div class="col-xl-8">
            <form method="POST" action="{{ $question->exists ? route('manage.questions.update', $question) : route('manage.questions.store') }}" class="card" enctype="multipart/form-data">
                @csrf
                @if ($question->exists) @method('PUT') @endif
                <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="question_text">Question</label>
                        <textarea id="question_text" name="question_text" rows="2" class="form-control @error('question_text') is-invalid @enderror">{{ old('question_text', $question->question_text) }}</textarea>
                        @error('question_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Optional image: a screenshot learners must analyze (phishing email, fake login page, pop-up...) --}}
                    <div class="mb-3 border rounded p-3 bg-light">
                        <label class="form-label" for="image"><i class="bi bi-image"></i> Image <span class="text-muted small">(optional: JPG, PNG, WEBP or GIF, max 2 MB)</span></label>
                        @if ($question->imageUrl())
                            <div class="d-flex gap-3 align-items-start mb-2">
                                <img src="{{ $question->imageUrl() }}" alt="" class="border rounded zoomable" style="max-width: 220px; max-height: 140px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                    <label class="form-check-label small" for="remove_image">Remove this image</label>
                                </div>
                            </div>
                        @endif
                        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control @error('image') is-invalid @enderror">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <input name="image_alt" class="form-control form-control-sm mt-2 @error('image_alt') is-invalid @enderror" maxlength="255" placeholder="Short description of the image (for screen readers)" value="{{ old('image_alt', $question->image_alt) }}">
                        <div class="form-text">
                            Use screenshots of <strong>simulated</strong> attacks only, with personal data removed. Images are cleaned of hidden metadata when uploaded.
                            SVG files are refused because they can contain scripts.
                        </div>
                    </div>

                    <label class="form-label">Choices <span class="text-muted small">(select the correct one)</span></label>
                    @for ($i = 0; $i < 4; $i++)
                        <div class="input-group mb-2">
                            <div class="input-group-text">
                                <input class="form-check-input mt-0" type="radio" name="correct" value="{{ $i }}" @checked((string) $correctIndex === (string) $i) aria-label="Correct answer">
                            </div>
                            <span class="input-group-text">{{ chr(65 + $i) }}</span>
                            <input name="choices[{{ $i }}][text]" class="form-control @error('choices.'.$i.'.text') is-invalid @enderror" value="{{ old('choices.'.$i.'.text', $choices[$i]->choice_text ?? '') }}">
                            @error('choices.'.$i.'.text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endfor
                    @error('correct')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                    <div class="mt-3">
                        <label class="form-label" for="explanation">Explanation <span class="text-muted small">(shown to learners after they submit)</span></label>
                        <textarea id="explanation" name="explanation" rows="3" class="form-control @error('explanation') is-invalid @enderror">{{ old('explanation', $question->explanation) }}</textarea>
                        @error('explanation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('manage.quizzes.show', $quiz) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Save question</button>
                </div>
            </form>
        </div>
    </div>
@endsection
