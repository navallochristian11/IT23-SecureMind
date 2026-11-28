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
                        <div class="alert alert-success py-2 small">
                            Password updated.
                            @if (session('sessions_ended'))
                                {{ session('sessions_ended') }} other {{ Str::plural('device', session('sessions_ended')) }} {{ session('sessions_ended') === 1 ? 'was' : 'were' }} signed out.
                            @else
                                Any other signed-in devices were signed out.
                            @endif
                        </div>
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
                            <input id="password" type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password"
                                   data-password-meter data-personal="{{ $user->name }} {{ Str::before($user->email, '@') }}">
                            @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Use a long passphrase you do not use anywhere else. Changing it signs out your other devices.</div>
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

        {{-- Recent sign-in activity (login protection) --}}
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-shield-lock me-1"></i> Recent sign-in and security activity</span>
                    @if ($user->last_login_at)
                        <span class="small text-muted fw-normal">Last sign-in {{ $user->last_login_at->format('M d, Y g:i A') }} from {{ $user->last_login_ip }}</span>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light"><tr><th>When</th><th>Event</th><th>IP address</th><th>Device</th></tr></thead>
                        <tbody>
                            @forelse ($securityEvents as $event)
                                <tr>
                                    <td class="small text-nowrap">{{ $event->created_at->format('M d, Y g:i A') }}</td>
                                    <td class="small"><span class="badge {{ $event->severityBadge() }}">{{ $event->event }}</span> {{ $event->description }}</td>
                                    <td class="small">{{ $event->ip_address ?? '-' }}</td>
                                    <td class="small">{{ $event->deviceLabel() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted small py-3">No security events yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white small text-muted">See a sign-in or failed attempt you do not recognize? Change your password now and report it to the IT Department.</div>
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
