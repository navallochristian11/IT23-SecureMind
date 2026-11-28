@extends('layouts.app')
@section('title', 'Preview: '.$email->subject)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="badge text-bg-secondary mb-1"><i class="bi bi-eye"></i> Preview: this is how learners see the email</span>
            <h1 class="h3 page-title mb-0">{{ $email->subject }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('manage.inbox.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
            <a href="{{ route('manage.inbox.edit', $email) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="sim-frame">
                <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-warning-subtle border-bottom">
                    <span class="small fw-semibold"><i class="bi bi-envelope"></i> Inbox</span>
                    <span class="badge sim-badge">TRAINING SIMULATION</span>
                </div>
                <div class="inbox-reader">@include('partials.inbox-email', ['email' => $email])</div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card {{ $email->is_phishing ? 'border-danger' : 'border-success' }}">
                <div class="card-header">Answer key</div>
                <div class="card-body">
                    <span class="badge {{ $email->is_phishing ? 'text-bg-danger' : 'text-bg-success' }} mb-2">{{ $email->is_phishing ? 'PHISHING' : 'LEGITIMATE' }}</span>
                    <p class="small mb-2">{{ $email->explanation }}</p>
                    <div class="small text-muted">If missed: follow-up for <strong>{{ $email->topic->name }}</strong></div>
                </div>
            </div>
        </div>
    </div>
@endsection
