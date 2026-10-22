@extends('layouts.guest')
@section('title', 'Verify email')

@section('content')
    <h1 class="h4 fw-bold text-navy mb-1">Verify your email</h1>
    <p class="text-muted mb-4">Please click the link we emailed you. Did not get it? We can send another.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">A new verification link has been sent to your email address.</div>
    @endif

    <div class="d-flex justify-content-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary">Resend verification email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-link">Log out</button>
        </form>
    </div>
@endsection
