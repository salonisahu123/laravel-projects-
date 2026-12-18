@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')
<div class="auth-card">
    <div class="brand-header">
        <div class="brand-logo-badge">
            <x-icon name="brand-bike" size="32" stroke-width="2" />
        </div>
        <h1 class="brand-title"><span>Rapido</span></h1>
        <p class="brand-subtitle">Ride-Sharing Admin & Operations Portal</p>
    </div>

    <div class="auth-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 py-2 px-3 small" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close small p-2" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 py-2 px-3 small" role="alert">
                <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-exclamation me-2"></i>Authentication Failed</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close small p-2" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small text-secondary">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><x-icon name="mail" size="16" class="text-muted" /></span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label fw-semibold small text-secondary mb-0">Password</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text"><x-icon name="lock" size="16" class="text-muted" /></span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-secondary" for="remember">
                        Remember me
                    </label>
                </div>
                <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small">
                    <i class="fa-solid fa-shield-halved me-1"></i>Secure
                </span>
            </div>

            <button type="submit" class="btn btn-rapido w-100 py-2 fs-6">
                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Sign In to Dashboard
            </button>
        </form>
    </div>
</div>
@endsection
