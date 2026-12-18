@extends('admin.layouts.auth')

@section('title', 'Verify OTP')

@section('content')

<div class="d-flex min-vh-100 w-100 auth-split-container">
    <!-- Visual Left Side (Desktop Only) -->
    <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-between p-5 text-white auth-visual-side">
        <div class="auth-visual-overlay"></div>
        <div class="auth-visual-header">
            <span class="auth-brand-badge">HEAL INTERNATIONAL</span>
        </div>
        <div class="auth-visual-body my-auto">
            <h1 class="display-4 fw-bold mb-3"><span class="highlight">Empowering</span> Global Wellness</h1>
            <p class="lead opacity-80 max-w-500">Access the admin portal to manage health programs, secure documentation, track compliance, and view real-time data insights.</p>
        </div>
        <div class="auth-visual-footer opacity-50 small">
            &copy; {{ date('Y') }} Heal International. All rights reserved.
        </div>
    </div>
    
    <!-- Form Right Side -->
    <div class="col-12 col-lg-5 d-flex align-items-center justify-content-center p-4 p-md-5 auth-form-side">
        <div class="auth-form-card w-100 max-w-400">
            <div class="brand-logo text-center text-lg-start">
                <img src="{{ asset('admin/assets/images/heal-international-logo.png') }}"
                    alt="logo"
                    style="max-width: 140px; height: auto;">
            </div>

            <h3>Verify OTP</h3>
            <p class="subtitle">An OTP has been sent to your registered account. Please enter it below to securely log in.</p>

            <form class="pt-2" method="POST" action="{{ route('admin.verify.otp.check') }}">
                @csrf

                <div class="form-group mb-4">
                    <label class="mb-2">Enter OTP</label>
                    <input type="text"
                           name="otp"
                           maxlength="6"
                           class="form-control form-control-lg text-center fw-bold fs-4"
                           placeholder="------"
                           style="letter-spacing: 6px;">
                    
                    @error('otp')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-premium btn-lg text-white">
                        VERIFY OTP
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="auth-link text-decoration-none d-inline-flex align-items-center">
                    <i class="mdi mdi-arrow-left me-2"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</div>

@endsection