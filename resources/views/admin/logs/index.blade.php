@extends('layouts.app')
@section('title', 'Security & Activity Logs')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title mb-0">Security &amp; Activity Logs</h1>
            <p class="text-muted mb-0">Sign-ins, blocked access, training alerts, learning activity and admin changes. Passwords are never logged.</p>
        </div>
        <a href="{{ route('admin.logs.csv', request()->query()) }}" class="btn btn-outline-success"><i class="bi bi-filetype-csv"></i> Export CSV</a>
    </div>

    {{-- Last 24 hours --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['bi-x-octagon', $last24h['failed'], 'Failed sign-ins (24h)', ['search' => 'login.failed']],
            ['bi-lock', $last24h['lockouts'], 'Lockouts (24h)', ['search' => 'login.lockout']],
            ['bi-sign-stop', $last24h['denied'], 'Blocked page access (24h)', ['search' => 'access.denied']],
            ['bi-lightbulb', $last24h['alerts'], 'New follow-up alerts (24h)', ['category' => 'alert']],
        ] as [$icon, $value, $label, $query])
            <div class="col-6 col-lg-3">
                <a href="{{ route('admin.logs.index', $query) }}" class="card stat-card h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
                        <div><div class="stat-value">{{ $value }}</div><div class="small text-muted">{{ $label }}</div></div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Category tabs --}}
    <ul class="nav nav-pills mb-3 flex-wrap gap-1">
        <li class="nav-item"><a class="nav-link {{ empty($filters['category']) ? 'active' : '' }}" href="{{ route('admin.logs.index', collect(request()->query())->except(['category', 'page'])->all()) }}">All <span class="badge text-bg-light">{{ $counts->sum() }}</span></a></li>
        @foreach (\App\Models\ActivityLog::CATEGORIES as $value => $label)
            <li class="nav-item">
                <a class="nav-link {{ ($filters['category'] ?? '') === $value ? 'active' : '' }}" href="{{ route('admin.logs.index', array_merge(collect(request()->query())->except('page')->all(), ['category' => $value])) }}">
                    {{ $label }} <span class="badge text-bg-light">{{ $counts[$value] ?? 0 }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    <form method="GET" class="card mb-3">
        @if (! empty($filters['category']))<input type="hidden" name="category" value="{{ $filters['category'] }}">@endif
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small" for="search">Search</label>
                <input id="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="User, email, event, IP or text">
            </div>
            <div class="col-md-2">
                <label class="form-label small" for="severity">Severity</label>
                <select id="severity" name="severity" class="form-select">
                    <option value="">Any</option>
                    @foreach (\App\Models\ActivityLog::SEVERITIES as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['severity'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small" for="from">From</label>
                <input id="from" type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small" for="to">To</label>
                <input id="to" type="date" name="to" class="form-control @error('to') is-invalid @enderror" value="{{ $filters['to'] ?? '' }}">
                @error('to')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('admin.logs.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>When</th><th>Category</th><th>Event</th><th>User</th><th>Description</th><th>IP / device</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr class="{{ $log->severity === 'danger' ? 'table-danger' : '' }}">
                            <td class="small text-nowrap">{{ $log->created_at->format('M d, Y') }}<div class="text-muted">{{ $log->created_at->format('g:i:s A') }}</div></td>
                            <td class="small text-nowrap"><i class="bi {{ $log->categoryIcon() }}"></i> {{ $log->categoryLabel() }}</td>
                            <td><span class="badge {{ $log->severityBadge() }}">{{ $log->event }}</span></td>
                            <td class="small">
                                @if ($log->user)
                                    {{ $log->user->name }}<div class="text-muted">{{ $log->user->roleLabel() }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="small">{{ $log->description }}</td>
                            <td class="small text-nowrap">{{ $log->ip_address ?? '-' }}<div class="text-muted">{{ $log->deviceLabel() }}</div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="bi bi-journal"></i>No log entries match these filters.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $logs->links() }}</div>
@endsection
