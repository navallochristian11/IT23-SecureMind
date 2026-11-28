@extends('layouts.app')
@section('title', $user->exists ? 'Edit user' : 'New user')

@section('content')
    <h1 class="h3 page-title mb-4">{{ $user->exists ? 'Edit user: '.$user->name : 'New user' }}</h1>

    @php($isSelf = $user->exists && $user->is(auth()->user()))

    <div class="row">
        <div class="col-lg-8 col-xl-6">
            <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card">
                @csrf
                @if ($user->exists) @method('PUT') @endif
                <div class="card-body row g-3">
                    <div class="col-12">
                        <label class="form-label" for="name">Full name</label>
                        <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="role">Role</label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" @disabled($isSelf)>
                            @foreach (\App\Models\User::ROLES as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @if ($isSelf)<input type="hidden" name="role" value="admin"><div class="form-text">You cannot change your own role.</div>@endif
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="department_id">Department</label>
                        <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                            <option value="">None</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('department_id', $user->department_id) == $department->id)>{{ $department->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password @if ($user->exists)<span class="text-muted small">(leave blank to keep)</span>@endif</label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"
                               data-password-meter data-personal-fields="name,email">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($user->exists)<div class="form-text">A new password signs this user out of every device.</div>@endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active)) @disabled($isSelf)>
                            <label class="form-check-label" for="is_active">Account active <span class="text-muted small">(deactivated users cannot log in and are signed out immediately)</span></label>
                        </div>
                        @if ($isSelf)<input type="hidden" name="is_active" value="1">@endif
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Save user</button>
                </div>
            </form>
        </div>
    </div>
@endsection
