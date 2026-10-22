@extends('layouts.app')
@section('title', $lesson->exists ? 'Edit lesson' : 'New lesson')

@section('content')
    <h1 class="h3 page-title mb-4">{{ $lesson->exists ? 'Edit lesson' : 'New lesson' }}</h1>

    <form method="POST" action="{{ $lesson->exists ? route('manage.lessons.update', $lesson) : route('manage.lessons.store') }}">
        @csrf
        @if ($lesson->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label" for="topic_id">Topic</label>
                                <select id="topic_id" name="topic_id" class="form-select @error('topic_id') is-invalid @enderror">
                                    <option value="">Select a topic...</option>
                                    @foreach ($topics as $topic)
                                        <option value="{{ $topic->id }}" @selected(old('topic_id', $lesson->topic_id) == $topic->id)>{{ $topic->name }}</option>
                                    @endforeach
                                </select>
                                @error('topic_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="order">Order</label>
                                <input id="order" type="number" min="1" name="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', $lesson->order) }}">
                                @error('order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="title">Title</label>
                                <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $lesson->title) }}">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_followup" name="is_followup" value="1" @checked(old('is_followup', $lesson->is_followup))>
                                    <label class="form-check-label" for="is_followup">Follow-up review lesson <span class="text-muted small">(recommended after a missed quiz or unsafe scenario choice)</span></label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="content">Content (HTML)</label>
                                <textarea id="content" name="content" rows="16" class="form-control font-monospace small @error('content') is-invalid @enderror">{{ old('content', $lesson->content) }}</textarea>
                                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">
                                    Use simple HTML: &lt;h3&gt;, &lt;p&gt;, &lt;ul&gt;&lt;li&gt;, &lt;strong&gt;.
                                    Boxes: &lt;div class="tip"&gt;...&lt;/div&gt; and &lt;div class="warning"&gt;...&lt;/div&gt;.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="{{ route('manage.lessons.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary"><i class="bi bi-save"></i> Save lesson</button>
                    </div>
                </div>
            </div>

            {{-- Live preview of the HTML content --}}
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header"><i class="bi bi-eye me-1"></i> Live preview</div>
                    <div class="card-body lesson-content" id="preview"></div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const textarea = document.getElementById('content');
    const preview = document.getElementById('preview');
    // Preview only: render the trainer's own HTML without running any scripts.
    const render = () => {
        const doc = new DOMParser().parseFromString(textarea.value, 'text/html');
        doc.querySelectorAll('script, iframe, object, embed').forEach(el => el.remove());
        doc.querySelectorAll('*').forEach(el => [...el.attributes].forEach(a => a.name.startsWith('on') && el.removeAttribute(a.name)));
        preview.innerHTML = doc.body.innerHTML || '<p class="text-muted">Start typing to see the preview.</p>';
    };
    textarea.addEventListener('input', render);
    render();
});
</script>
@endpush
