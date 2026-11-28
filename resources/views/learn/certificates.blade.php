@extends('layouts.app')
@section('title', 'My Certificates')

@section('content')
    <h1 class="h3 page-title mb-1">My Certificates</h1>
    <p class="text-muted mb-4">
        A topic certificate is issued automatically when you finish all its lessons and pass its quiz.
        Pass the final exam to earn the program certificate. Every certificate has a QR code and a code that anyone can check at
        <a href="{{ route('certificates.verify.form') }}" target="_blank">{{ route('certificates.verify.form') }}</a>.
    </p>

    <div class="row g-3 mb-4">
        @forelse ($certificates as $certificate)
            <div class="col-md-6 col-xxl-4">
                <div class="card cert-card h-100 {{ $certificate->isProgram() ? 'program' : '' }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex gap-3 align-items-start mb-2">
                            <i class="bi {{ $certificate->isProgram() ? 'bi-award-fill text-warning' : 'bi-patch-check-fill text-success' }} fs-2"></i>
                            <div>
                                <div class="fw-bold text-navy">{{ $certificate->title() }}</div>
                                <div class="small text-muted">{{ $certificate->isProgram() ? 'Final exam passed' : 'Topic completed' }} · {{ $certificate->issued_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                        <div class="small mb-3">Code: <span class="cert-code fw-semibold">{{ $certificate->code }}</span> · score {{ $certificate->score }}%</div>
                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <a href="{{ $certificate->isProgram() ? route('learn.exam.certificate') : route('learn.certificates.show', $certificate->topic) }}" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-download"></i> Download PDF</a>
                            <a href="{{ $certificate->verifyUrl() }}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-qr-code"></i> Verification page</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="card"><div class="empty-state"><i class="bi bi-award"></i>No certificates yet. Finish a topic to earn your first one.</div></div></div>
        @endforelse
    </div>

    @if ($lockedTopics->isNotEmpty() || ! $hasProgram)
        <h2 class="h5 text-navy mb-3">Still locked</h2>
        <div class="card">
            <ul class="list-group list-group-flush">
                @foreach ($lockedTopics as $row)
                    <li class="list-group-item d-flex flex-wrap align-items-center gap-3">
                        <i class="bi bi-lock text-muted"></i>
                        <span class="fw-semibold">{{ $row['topic']->name }}</span>
                        <span class="small text-muted">Lessons {{ $row['progress'] }}% · quiz {{ $row['passed'] ? 'passed' : 'not passed yet' }}</span>
                        <a href="{{ route('learn.topics.show', $row['topic']) }}" class="btn btn-sm btn-outline-primary ms-auto">Continue</a>
                    </li>
                @endforeach
                @unless ($hasProgram)
                    <li class="list-group-item d-flex flex-wrap align-items-center gap-3">
                        <i class="bi bi-lock text-muted"></i>
                        <span class="fw-semibold">Security Awareness Program</span>
                        <span class="small text-muted">Pass the final exam (unlocks after every topic is completed)</span>
                        <a href="{{ route('learn.exam.index') }}" class="btn btn-sm btn-outline-primary ms-auto">Final exam</a>
                    </li>
                @endunless
            </ul>
        </div>
    @endif
@endsection
