@extends('layouts.app')
@section('title', 'Assign training')

@section('content')
    <h1 class="h3 page-title mb-4">Assign training</h1>

    <div class="row">
        <div class="col-lg-7 col-xl-6">
            <form method="POST" action="{{ route('manage.assignments.store') }}" class="card">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="topic_id">Topic</label>
                        <select id="topic_id" name="topic_id" class="form-select @error('topic_id') is-invalid @enderror">
                            <option value="">Select a topic...</option>
                            @foreach ($topics as $topic)
                                <option value="{{ $topic->id }}" @selected(old('topic_id') == $topic->id)>{{ $topic->name }}</option>
                            @endforeach
                        </select>
                        @error('topic_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <label class="form-label d-block">Assign to</label>
                    <div class="btn-group mb-3" role="group">
                        <input type="radio" class="btn-check" name="target" id="target-dept" value="department" @checked(old('target', 'department') === 'department')>
                        <label class="btn btn-outline-primary" for="target-dept"><i class="bi bi-building"></i> A department</label>
                        <input type="radio" class="btn-check" name="target" id="target-user" value="user" @checked(old('target') === 'user')>
                        <label class="btn btn-outline-primary" for="target-user"><i class="bi bi-person"></i> One learner</label>
                    </div>

                    <div class="mb-3" id="field-department">
                        <label class="form-label" for="department_id">Department</label>
                        <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                            <option value="">Select a department...</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3" id="field-user">
                        <label class="form-label" for="user_id">Learner</label>
                        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                            <option value="">Select a learner...</option>
                            @foreach ($learners as $learner)
                                <option value="{{ $learner->id }}" @selected(old('user_id') == $learner->id)>{{ $learner->name }} ({{ $learner->department?->name ?? 'no department' }})</option>
                            @endforeach
                        </select>
                        @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="due_date">Due date <span class="text-muted small">(optional)</span></label>
                        <input id="due_date" type="date" name="due_date" min="{{ now()->toDateString() }}" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}">
                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('manage.assignments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary"><i class="bi bi-check2"></i> Assign</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Show only the field that matches "Assign to".
document.addEventListener('DOMContentLoaded', () => {
    const toggle = () => {
        const target = document.querySelector('input[name="target"]:checked').value;
        document.getElementById('field-department').classList.toggle('d-none', target !== 'department');
        document.getElementById('field-user').classList.toggle('d-none', target !== 'user');
    };
    document.querySelectorAll('input[name="target"]').forEach(r => r.addEventListener('change', toggle));
    toggle();
});
</script>
@endpush
