@extends('layouts.guest')
@section('title', 'Verify a certificate')

{{-- Public page: checks that a SecureMind certificate is genuine (QR code target). --}}
@section('content')
    <h1 class="h4 fw-bold text-navy mb-1"><i class="bi bi-qr-code-scan"></i> Verify a certificate</h1>
    <p class="text-muted small mb-3">Enter the code printed on a SecureMind certificate (for example SM-ABCD-EFGH-JKLM).</p>

    <form method="GET" action="{{ route('certificates.verify.form') }}" class="d-flex gap-2 mb-3">
        <input name="code" class="form-control cert-code text-uppercase" value="{{ $code }}" placeholder="SM-XXXX-XXXX-XXXX" maxlength="30" autocomplete="off" aria-label="Certificate code">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>

    @if ($code !== null)
        @if ($certificate && $certificate->isValid())
            <div class="alert alert-success mb-0">
                <div class="fw-bold mb-1"><i class="bi bi-patch-check-fill"></i> Valid certificate</div>
                <div class="small">
                    <strong>{{ $certificate->user->name }}</strong>
                    @if ($certificate->user->department)<br>{{ $certificate->user->department->name }}@endif
                    <br>{{ $certificate->isProgram() ? 'Certificate of Achievement: Security Awareness Program' : 'Certificate of Completion: '.$certificate->title() }}
                    <br>Issued {{ $certificate->issued_at->format('F d, Y') }} · code <span class="cert-code">{{ $certificate->code }}</span>
                </div>
            </div>
        @elseif ($certificate)
            <div class="alert alert-warning mb-0"><i class="bi bi-exclamation-triangle-fill"></i> This certificate was <strong>revoked</strong> and is no longer valid.</div>
        @else
            <div class="alert alert-danger mb-0">
                <i class="bi bi-x-octagon-fill"></i> <strong>No certificate found</strong> for this code.
                <div class="small mt-1">Check the code for typos. A certificate that cannot be verified here was not issued by SecureMind.</div>
            </div>
        @endif
    @endif

    <p class="text-center small text-muted mt-4 mb-0"><a href="{{ route('home') }}">SecureMind home</a></p>
@endsection
