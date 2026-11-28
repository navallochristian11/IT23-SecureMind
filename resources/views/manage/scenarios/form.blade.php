@extends('layouts.app')
@section('title', $scenario->exists ? 'Edit scenario' : 'New scenario')

@section('content')
    <h1 class="h3 page-title mb-1">{{ $scenario->exists ? 'Edit scenario' : 'New scenario' }}</h1>
    <p class="text-muted mb-4">
        <i class="bi bi-shield-check"></i> Safety rule: scenarios are only displayed inside SecureMind. Write fake links as
        <code>&lt;span class="sim-link"&gt;...&lt;/span&gt;</code>. Never use real phishing pages or downloadable files.
    </p>

    <form method="POST" action="{{ $scenario->exists ? route('manage.scenarios.update', $scenario) : route('manage.scenarios.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($scenario->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-7">
                <div class="card">
                    <div class="card-header">Scenario</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="topic_id">Topic</label>
                                <select id="topic_id" name="topic_id" class="form-select @error('topic_id') is-invalid @enderror">
                                    <option value="">Select a topic...</option>
                                    @foreach ($topics as $topic)
                                        <option value="{{ $topic->id }}" @selected(old('topic_id', $scenario->topic_id) == $topic->id)>{{ $topic->name }}</option>
                                    @endforeach
                                </select>
                                @error('topic_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="scenario_type">Display as</label>
                                <select id="scenario_type" name="scenario_type" class="form-select @error('scenario_type') is-invalid @enderror">
                                    @foreach (\App\Models\Scenario::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('scenario_type', $scenario->scenario_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('scenario_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="title">Title</label>
                                <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $scenario->title) }}">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="setup_content">Setup content (HTML)</label>
                                <textarea id="setup_content" name="setup_content" rows="12" class="form-control font-monospace small @error('setup_content') is-invalid @enderror">{{ old('setup_content', $scenario->setup_content) }}</textarea>
                                @error('setup_content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <details class="form-text">
                                    <summary>HTML helpers</summary>
                                    Email header: <code>&lt;div class="mail-meta"&gt;&lt;strong&gt;From:&lt;/strong&gt; ...&lt;span class="mail-subject"&gt;Subject&lt;/span&gt;&lt;/div&gt;</code><br>
                                    Chat bubble: <code>&lt;div class="chat-bubble"&gt;&lt;small&gt;Sender · 9:41 AM&lt;/small&gt;Message&lt;/div&gt;</code><br>
                                    Phone call: <code>&lt;div class="call-header"&gt;&lt;div class="call-avatar"&gt;...&lt;/div&gt;&lt;div class="call-name"&gt;Caller&lt;/div&gt;&lt;/div&gt;&lt;div class="call-line"&gt;&lt;strong&gt;Caller&lt;/strong&gt;Text&lt;/div&gt;&lt;div class="call-line you"&gt;...&lt;/div&gt;</code><br>
                                    Browser: <code>&lt;div class="browser-bar"&gt;&lt;div class="browser-url"&gt;https://&lt;span class="url-host"&gt;fake-site.com&lt;/span&gt;/login&lt;/div&gt;&lt;/div&gt;&lt;div class="browser-page"&gt;...&lt;/div&gt;</code><br>
                                    Fake link (hover shows the real address): <code>&lt;span class="sim-link" data-href="http://real-destination.top"&gt;Click here&lt;/span&gt;</code> ·
                                    Attachment: <code>&lt;span class="sim-attachment"&gt;invoice.pdf.exe&lt;/span&gt;</code><br>
                                    <i class="bi bi-shield-check"></i> Scripts, forms, iframes, inline styles and event handlers are removed automatically when you save.
                                </details>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="image"><i class="bi bi-image"></i> Image <span class="text-muted small">(optional: shown above the scenario · JPG, PNG, WEBP or GIF, max 2 MB)</span></label>
                                @if ($scenario->imageUrl())
                                    <div class="d-flex gap-3 align-items-start mb-2">
                                        <img src="{{ $scenario->imageUrl() }}" alt="" class="border rounded zoomable" style="max-width: 220px; max-height: 140px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                            <label class="form-check-label small" for="remove_image">Remove this image</label>
                                        </div>
                                    </div>
                                @endif
                                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control @error('image') is-invalid @enderror">
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <input name="image_alt" class="form-control form-control-sm mt-2" maxlength="255" placeholder="Short description of the image (for screen readers)" value="{{ old('image_alt', $scenario->image_alt) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card">
                    <div class="card-header">Answer options <span class="text-muted small fw-normal">(2-{{ $maxOptions }}, at least one safe)</span></div>
                    <div class="card-body">
                        @error('options')<div class="alert alert-danger py-2 small">{{ $message }}</div>@enderror
                        @for ($i = 0; $i < $maxOptions; $i++)
                            @php($option = $options[$i] ?? null)
                            <div class="border rounded p-2 mb-3">
                                <input type="hidden" name="options[{{ $i }}][id]" value="{{ old("options.$i.id", $option['id'] ?? '') }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-semibold">Option {{ $i + 1 }}</span>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="safe{{ $i }}" name="options[{{ $i }}][is_safe]" value="1" @checked(old("options.$i.is_safe", $option['is_safe'] ?? false))>
                                        <label class="form-check-label small" for="safe{{ $i }}">Safe choice</label>
                                    </div>
                                </div>
                                <input name="options[{{ $i }}][option_text]" class="form-control form-control-sm mb-1 @error("options.$i.option_text") is-invalid @enderror" placeholder="e.g. Report the email to IT" value="{{ old("options.$i.option_text", $option['option_text'] ?? '') }}">
                                <textarea name="options[{{ $i }}][feedback]" rows="2" class="form-control form-control-sm @error("options.$i.feedback") is-invalid @enderror" placeholder="Feedback: why is this safe / unsafe?">{{ old("options.$i.feedback", $option['feedback'] ?? '') }}</textarea>
                                @error("options.$i.feedback")<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @endfor
                        <div class="form-text">Leave a row empty to skip it. Clearing an existing option deletes it.</div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="{{ route('manage.scenarios.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary"><i class="bi bi-save"></i> Save scenario</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
