@extends('layouts.guest')
@section('title', 'Register')

@section('content')
    <h1 class="h4 fw-bold text-navy mb-1">Create your account</h1>
    <p class="text-muted mb-4">For students, faculty and staff of the institution.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">School email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="department_id" class="form-label">College / Office</label>
            <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                <option value="">Select your department...</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
            @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group has-validation">
                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password"
                       data-password-meter data-personal-fields="name,email">
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-text">At least 8 characters with letters and numbers. Common passwords and your own name are not allowed. A long passphrase is best.</div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
        </div>

        <button class="btn btn-primary w-100 py-2"><i class="bi bi-person-plus me-1"></i> Register</button>
    </form>

    <p class="text-center small text-muted mt-4 mb-0">
        Already registered? <a href="{{ route('login') }}">Log in</a>
    </p>
@endsection
