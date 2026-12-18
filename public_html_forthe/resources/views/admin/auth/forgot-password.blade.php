@extends('admin.layouts.auth')

@section('title', 'Forgot Password')

@section('content')

<div class="d-flex min-vh-100 w-100 auth-split-container">

    <!-- Left Side -->
    <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-between p-5 text-white auth-visual-side">
        <div class="auth-visual-overlay"></div>

        <div class="auth-visual-header position-relative">
            <span class="auth-brand-badge">INSIGHT by HARSH</span>
        </div>

        <div class="auth-visual-body my-auto position-relative">
            <h1 class="display-4 fw-bold mb-3">
                Reset Your <span class="highlight">Password</span>
            </h1>

            <p class="lead opacity-80 max-w-500">
                Enter your registered email and choose a new password to access
                your Insight by Harsh account again.
            </p>
        </div>

        <div class="auth-visual-footer opacity-50 small position-relative">
            &copy; {{ date('Y') }} INSIGHT by HARSH. All rights reserved.
        </div>
    </div>

    <!-- Right Side Form -->
    <div class="col-12 col-lg-5 d-flex align-items-center justify-content-center p-4 p-md-5 auth-form-side">
        <div class="auth-form-card w-100 max-w-400">

            <div style="font-size: 24px; font-weight: 800; color: rgb(26, 61, 38); font-family: 'Cormorant Garamond', serif;">
                INSIGHT <span style="color: rgb(184, 137, 15);">by HARSH</span>
            </div>

            <h3 class="mt-4">Forgot Password</h3>

            <p class="subtitle">
                Enter your registered email and set a new password.
            </p>

            @if(session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif

            <form class="pt-2" method="POST" action="{{ route('forgot.password.check') }}">
                @csrf

                <!-- Email -->
                <div class="form-group mb-4">
                    <label class="mb-2">Email Address</label>

                    <input
                        type="email"
                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your registered email"
                        
                    >

                    @error('email')
                        <small class="text-danger mt-1 d-block">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="form-group mb-4">
                    <label class="mb-2">New Password</label>

                    <div class="position-relative">
                        <input
                            type="password"
                            class="form-control form-control-lg pe-5 @error('password') is-invalid @enderror"
                            name="password"
                            id="password"
                            placeholder="Enter new password"
                            
                        >

                        <button
                            type="button"
                            onclick="togglePassword('password', this)"
                            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent pe-3 input-eye-btn"
                        >
                            <i class="fa fa-eye fs-5"></i>
                        </button>
                    </div>

                    @error('password')
                        <small class="text-danger mt-1 d-block">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group mb-4">
                    <label class="mb-2">Confirm New Password</label>

                    <div class="position-relative">
                        <input
                            type="password"
                            class="form-control form-control-lg pe-5"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="Confirm new password"
                            
                        >

                        <button
                            type="button"
                            onclick="togglePassword('password_confirmation', this)"
                            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent pe-3 input-eye-btn"
                        >
                            <i class="fa fa-eye fs-5"></i>
                        </button>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-premium btn-lg text-white">
                        RESET PASSWORD
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="auth-link text-decoration-none d-inline-flex align-items-center">
                    <i class="mdi mdi-arrow-left me-2"></i>
                    Back to Login
                </a>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush