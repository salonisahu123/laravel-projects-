@extends('admin.layouts.auth')

@section('title', 'Admin Login')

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

            <h3>Admin Login</h3>
            <p class="subtitle">Welcome back! Please enter your credentials to receive an OTP.</p>

            <form class="pt-2" method="POST" action="{{ route('admin.login.check') }}">
                @csrf

                <div class="form-group mb-4">
                    <label class="mb-2">Email Address</label>
                    <input type="email"
                        class="form-control form-control-lg"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email">
                    @error('email')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>

             <div class="form-group mb-4">
            <label class="mb-2">Password</label>
        
            <div class="position-relative">
                <input type="password"
                    class="form-control form-control-lg pe-5"
                    name="password"
                    id="password"
                    placeholder="Enter password"
                    required>
        
                <button type="button"
                    onclick="togglePassword('password', this)"
                    class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent pe-3 input-eye-btn">
                    <i class="fa fa-eye fs-5"></i>
                </button>
            </div>
        
            @error('password')
                <small class="text-danger mt-1 d-block">{{ $message }}</small>
            @enderror
        </div>

                <div class="mb-4 d-flex justify-content-end align-items-center">
                    <a href="{{ route('admin.forgot.password') }}" class="auth-link text-decoration-none">
                        Forgot password?
                    </a>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-premium btn-lg text-white">
                        SEND OTP
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection