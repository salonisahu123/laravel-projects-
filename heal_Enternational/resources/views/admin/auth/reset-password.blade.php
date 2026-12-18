@extends('admin.layouts.auth')

@section('title', 'Reset Password')

@section('content')

<div class="d-flex min-vh-100 w-100 auth-split-container">
    <!-- Visual Left Side (Desktop Only) -->
    <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-between p-5 text-white auth-visual-side">
        <div class="auth-visual-overlay"></div>

        <div class="auth-visual-header">
            <span class="auth-brand-badge">HEAL INTERNATIONAL</span>
        </div>

        <div class="auth-visual-body my-auto">
            <h1 class="display-4 fw-bold mb-3">
                Create a <span class="highlight">Secure</span> Password
            </h1>

            <p class="lead opacity-80 max-w-500">
                Your OTP has been verified. Set a new secure password to access the Heal International admin portal.
            </p>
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
                    alt="Heal International Logo"
                    style="max-width: 140px; height: auto;">
            </div>

            <h3>Reset Password</h3>

            <p class="subtitle">
                Create a new password for your account.
            </p>

            <form class="pt-2" method="POST" action="{{ route('admin.reset.password.check') }}">
                @csrf

                {{-- New Password --}}
                <div class="form-group mb-4">
                    <label class="mb-2">New Password</label>

                    <div class="position-relative">
                        <input type="password"
                            class="form-control form-control-lg pe-5"
                            id="new_password"
                            name="password"
                            placeholder="Enter new password"
                            required>

                        <button type="button"
                            onclick="togglePassword('new_password', this)"
                            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent pe-3 input-eye-btn">
                            <i class="fa fa-eye fs-5"></i>
                        </button>
                    </div>

                    @error('password')
                        <small class="text-danger mt-1 d-block">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="form-group mb-4">
                    <label class="mb-2">Confirm New Password</label>

                    <div class="position-relative">
                        <input type="password"
                            class="form-control form-control-lg pe-5"
                            id="confirm_password"
                            name="password_confirmation"
                            placeholder="Confirm new password"
                            required>

                        <button type="button"
                            onclick="togglePassword('confirm_password', this)"
                            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent pe-3 input-eye-btn">
                            <i class="fa fa-eye fs-5"></i>
                        </button>
                    </div>

                    @error('password_confirmation')
                        <small class="text-danger mt-1 d-block">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-premium btn-lg text-white">
                        RESET PASSWORD
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}"
                    class="auth-link text-decoration-none d-inline-flex align-items-center">
                    <i class="mdi mdi-arrow-left me-2"></i>
                    Back to Login
                </a>
            </div>

        </div>
    </div>
</div>

@endsection