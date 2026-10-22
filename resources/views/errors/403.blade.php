@extends('layouts.guest')
@section('title', 'Access denied')

{{-- Shown when RoleMiddleware (or an ownership check) blocks a page. --}}
@section('content')
    <div class="text-center">
        <i class="bi bi-shield-x text-danger" style="font-size: 3.5rem;"></i>
        <h1 class="h4 fw-bold text-navy mt-2">403 · Access denied</h1>
        <p class="text-muted">{{ $exception->getMessage() ?: 'You do not have permission to open this page.' }}</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="btn btn-primary">
            <i class="bi bi-house"></i> Back to my dashboard
        </a>
    </div>
@endsection
