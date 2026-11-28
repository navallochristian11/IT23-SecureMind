<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SecureMind · Security Awareness and Training Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-dark app-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}"><i class="bi bi-shield-lock-fill"></i> SecureMind</a>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Go to dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <header class="hero py-5">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge text-bg-light text-navy mb-3">For students, faculty and staff</span>
                    <h1 class="display-5 fw-bold">Learn to spot cyberattacks before they spot you.</h1>
                    <p class="lead my-4">
                        SecureMind is a web-based security awareness portal with short lessons, quizzes and
                        safe simulated scenarios. It also gives you follow-up training on the topics you miss.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg"><i class="bi bi-person-plus me-1"></i> Get started</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Log in</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <i class="bi bi-shield-check" style="font-size: 11rem; opacity: .9;"></i>
                </div>
            </div>
        </div>
    </header>

    {{-- Topics --}}
    <section class="py-5">
        <div class="container">
            <h2 class="h3 page-title text-center mb-1">Four threats you will learn to recognize</h2>
            <p class="text-center text-muted mb-4">Each topic has lessons, a quiz and hands-on simulations.</p>
            <div class="row g-3">
                @foreach ($topics as $topic)
                    <div class="col-sm-6 col-lg-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="topic-icon mb-3"><i class="bi {{ $topic->icon }}"></i></div>
                                <h3 class="h5 text-navy">{{ $topic->name }}</h3>
                                <p class="text-muted small mb-0">{{ $topic->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it works (system flow from the proposal) --}}
    <section class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <h2 class="h3 page-title text-center mb-4">How SecureMind works</h2>
            <div class="row g-3 row-cols-2 row-cols-md-4">
                @foreach ([
                    ['bi-lock', 'Login & role verification', 'Learners, trainers and admins sign in; the system checks their role and department.'],
                    ['bi-window-stack', 'View assigned modules', 'The dashboard lists phishing, social engineering, unsafe downloads and password modules.'],
                    ['bi-journal-text', 'Study lessons', 'Short lessons explain each attack, its warning signs and safe practices.'],
                    ['bi-ui-checks', 'Quizzes & safe scenarios', 'Image-based quizzes, a phishing inbox and simulated attacks.'],
                    ['bi-database-check', 'Record scores', 'Lesson completion, quiz, inbox, scenario and exam results per user and topic.'],
                    ['bi-search', 'Analyze missed topics', 'Find topics answered wrong or scored below the passing mark.'],
                    ['bi-arrow-repeat', 'Recommend follow-up', 'Review lessons and quiz retakes are assigned automatically.'],
                    ['bi-bar-chart-line', 'Aggregate reports', 'Completion and scores by department and topic, exported as PDF/CSV.'],
                ] as $i => [$icon, $title, $text])
                    <div class="col">
                        <div class="flow-step">
                            <i class="bi {{ $icon }}"></i>
                            <div class="fw-semibold mt-2">{{ $i + 1 }}. {{ $title }}</div>
                            <div class="small text-muted">{{ $text }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Safety note --}}
    <section class="py-5">
        <div class="container">
            <div class="alert alert-warning d-flex gap-3 align-items-start mb-0">
                <i class="bi bi-cone-striped fs-3"></i>
                <div>
                    <strong>All simulations are safe.</strong> Scenarios are shown only inside this portal.
                    SecureMind never sends real phishing emails, never collects passwords from fake pages, and never offers real downloads.
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 text-center text-muted small border-top bg-white">
        SecureMind: A Web-Based Security Awareness and Training Portal · IT23 System Administration and Maintenance
        · <a href="{{ route('certificates.verify.form') }}"><i class="bi bi-qr-code-scan"></i> Verify a certificate</a>
    </footer>
</body>
</html>
