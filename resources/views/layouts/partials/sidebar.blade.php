{{-- Role-based sidebar menu. $sidebarTopics and $pendingCount come from AppServiceProvider (view composer). --}}
@php
    $user = auth()->user();
    $link = fn ($route, $pattern = null) => 'nav-link'.(request()->routeIs($pattern ?? $route) ? ' active' : '');
@endphp

<nav class="nav flex-column w-100 gap-1">
    @if ($user->isLearner())
        <a class="{{ $link('learn.dashboard') }}" href="{{ route('learn.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

        <div class="sidebar-heading">Topics</div>
        @foreach ($sidebarTopics as $topic)
            <a class="nav-link {{ request()->is('learn/topics/'.$topic->slug) ? 'active' : '' }}" href="{{ route('learn.topics.show', $topic) }}">
                <i class="bi {{ $topic->icon }}"></i> {{ $topic->name }}
            </a>
        @endforeach

        <div class="sidebar-heading">My Training</div>
        <a class="{{ $link('learn.progress') }}" href="{{ route('learn.progress') }}"><i class="bi bi-graph-up"></i> My Progress</a>
        <a class="{{ $link('learn.recommendations') }}" href="{{ route('learn.recommendations') }}">
            <i class="bi bi-lightbulb"></i> Recommendations
            @if ($pendingCount > 0)
                <span class="badge rounded-pill text-bg-warning ms-auto">{{ $pendingCount }}</span>
            @endif
        </a>
    @else
        @if ($user->isAdmin())
            <a class="{{ $link('admin.dashboard') }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Admin Dashboard</a>

            <div class="sidebar-heading">Administration</div>
            <a class="{{ $link('admin.users.index', 'admin.users.*') }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Users</a>
            <a class="{{ $link('admin.departments.index', 'admin.departments.*') }}" href="{{ route('admin.departments.index') }}"><i class="bi bi-building"></i> Departments</a>
            <a class="{{ $link('admin.reports.index', 'admin.reports.*') }}" href="{{ route('admin.reports.index') }}"><i class="bi bi-bar-chart-line"></i> Reports</a>
        @else
            <a class="{{ $link('manage.dashboard') }}" href="{{ route('manage.dashboard') }}"><i class="bi bi-speedometer2"></i> Trainer Dashboard</a>
        @endif

        <div class="sidebar-heading">Training Content</div>
        <a class="{{ $link('manage.lessons.index', 'manage.lessons.*') }}" href="{{ route('manage.lessons.index') }}"><i class="bi bi-journal-text"></i> Lessons</a>
        <a class="{{ $link('manage.quizzes.index', ['manage.quizzes.*', 'manage.questions.*']) }}" href="{{ route('manage.quizzes.index') }}"><i class="bi bi-ui-checks"></i> Quizzes</a>
        <a class="{{ $link('manage.scenarios.index', 'manage.scenarios.*') }}" href="{{ route('manage.scenarios.index') }}"><i class="bi bi-envelope-paper"></i> Scenarios</a>

        <div class="sidebar-heading">Training Delivery</div>
        <a class="{{ $link('manage.assignments.index', 'manage.assignments.*') }}" href="{{ route('manage.assignments.index') }}"><i class="bi bi-calendar-check"></i> Assignments</a>
        <a class="{{ $link('manage.monitoring') }}" href="{{ route('manage.monitoring') }}"><i class="bi bi-person-lines-fill"></i> Monitoring</a>
    @endif

    <div class="sidebar-heading">Account</div>
    <a class="{{ $link('profile.edit') }}" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Profile</a>
</nav>
