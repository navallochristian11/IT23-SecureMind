<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Welcome') · SecureMind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-wrapper d-flex align-items-center justify-content-center p-3">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="d-flex align-items-center justify-content-center gap-2 text-white text-decoration-none mb-3">
                <i class="bi bi-shield-lock-fill fs-1"></i>
                <span class="fs-3 fw-bold">SecureMind</span>
            </a>
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    @yield('content')
                </div>
            </div>
            <p class="text-center text-white-50 small mt-3 mb-0">Security Awareness and Training Portal</p>
        </div>
    </div>
</body>
</html>
