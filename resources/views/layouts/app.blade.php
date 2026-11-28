<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · SecureMind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Top navbar: brand + signed-in user --}}
    <nav class="navbar navbar-dark app-navbar fixed-top shadow-sm">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-link text-white d-lg-none p-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Open menu">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                    <i class="bi bi-shield-lock-fill"></i> SecureMind
                </a>
            </div>

            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5"></i>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    <span class="badge rounded-pill text-bg-light text-navy">{{ auth()->user()->roleLabel() }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="px-3 py-2 small text-muted">
                        {{ auth()->user()->email }}<br>
                        {{ auth()->user()->department?->name ?? 'No department' }}
                        @if (! empty(session('previous_login.at')))
                            <br><i class="bi bi-clock-history"></i> Previous sign-in: {{ \Illuminate\Support\Carbon::parse(session('previous_login.at'))->format('M d, g:i A') }}
                        @endif
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="d-flex" style="padding-top: 56px;">
        {{-- Sidebar: fixed column on desktop, slide-out menu on phones --}}
        <aside class="app-sidebar">
            <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
                <div class="offcanvas-header bg-navy text-white">
                    <h5 class="offcanvas-title" id="sidebarLabel"><i class="bi bi-shield-lock-fill"></i> SecureMind</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-3">
                    @include('layouts.partials.sidebar')
                </div>
            </div>
        </aside>

        <main class="app-main flex-grow-1 p-3 p-md-4">
            @include('layouts.partials.flash')
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
