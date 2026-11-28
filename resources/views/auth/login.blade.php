@extends('layouts.guest')
@section('title', 'Log in')

@section('content')
    <h1 class="h4 fw-bold text-navy mb-1">Welcome back</h1>
    <p class="text-muted mb-4">Log in to continue your security training.</p>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            @if (Route::has('password.request'))
                <a class="small" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i> Log in</button>
    </form>

    <div class="small text-muted border rounded p-2 mt-3 bg-light">
        <i class="bi bi-shield-lock text-primary"></i> Check the address bar before typing your password: this page should be on the official SecureMind address.
        After 5 failed attempts, sign-in is locked for a short time.
    </div>

    <p class="text-center small text-muted mt-3 mb-0">
        No account yet? <a href="{{ route('register') }}">Register as a learner</a> ·
        <a href="{{ route('certificates.verify.form') }}">Verify a certificate</a>
    </p>
@endsection
