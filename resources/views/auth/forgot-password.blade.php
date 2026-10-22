@extends('layouts.guest')
@section('title', 'Forgot password')

@section('content')
    <h1 class="h4 fw-bold text-navy mb-1">Forgot your password?</h1>
    <p class="text-muted mb-4">Enter your email and we will send you a password reset link.</p>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary w-100">Email password reset link</button>
    </form>

    <p class="text-center small mt-4 mb-0"><a href="{{ route('login') }}">Back to login</a></p>
@endsection
