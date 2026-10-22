@extends('layouts.app')
@section('title', $department->exists ? 'Edit department' : 'New department')

@section('content')
    <h1 class="h3 page-title mb-4">{{ $department->exists ? 'Edit department' : 'New department' }}</h1>

    <div class="row">
        <div class="col-lg-6">
            <form method="POST" action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}" class="card">
                @csrf
                @if ($department->exists) @method('PUT') @endif
                <div class="card-body">
                    <label class="form-label" for="name">Department name</label>
                    <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $department->name) }}" placeholder="e.g. College of Engineering">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection
