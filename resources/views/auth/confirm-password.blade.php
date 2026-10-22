@extends('layouts.guest')
@section('title', 'Confirm password')

@section('content')
    <h1 class="h4 fw-bold text-navy mb-1">Confirm your password</h1>
    <p class="text-muted mb-4">This is a secure area. Please confirm your password to continue.</p>

    <form method="POST" action="{{ route('password.confirm') }}" novalidate>
        @csrf
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary w-100">Confirm</button>
    </form>
@endsection
