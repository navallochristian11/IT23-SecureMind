@extends('layouts.app')
@section('title', 'Profile')

@section('content')
    <h1 class="h3 page-title mb-4">My Profile</h1>

    <div class="row g-4">
        {{-- Profile information --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Profile information</div>
                <div class="card-body">
                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success py-2 small">Profile saved.</div>
                    @endif
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label" for="name">Name</label>
                            <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <p class="small text-muted">
                            Role: <strong>{{ $user->roleLabel() }}</strong> ·
                            Department: <strong>{{ $user->department?->name ?? 'None' }}</strong>
                            <br>Only an administrator can change your role or department.
                        </p>
                        <button class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Change password --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Change password</div>
                <div class="card-body">
                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success py-2 small">Password updated.</div>
                    @endif
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="current_password">Current password</label>
                            <input id="current_password" type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
                            @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">New password</label>
                            <input id="password" type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                            @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password_confirmation">Confirm new password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                        </div>
                        <button class="btn btn-primary">Update password</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Delete account --}}
        <div class="col-12">
            <div class="card border-danger-subtle">
                <div class="card-header text-danger">Delete account</div>
                <div class="card-body">
                    <p class="text-muted">Once your account is deleted, all of your training records are permanently removed.</p>
                    <form method="POST" action="{{ route('profile.destroy') }}" class="row g-2 align-items-start" onsubmit="return confirm('Delete your account permanently?');">
                        @csrf
                        @method('DELETE')
                        <div class="col-sm-6 col-lg-4">
                            <input type="password" name="password" placeholder="Enter your password to confirm" class="form-control @error('password', 'userDeletion') is-invalid @enderror">
                            @error('password', 'userDeletion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-outline-danger">Delete account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
