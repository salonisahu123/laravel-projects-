@extends('frontend.layouts.app')

@section('title', 'Recruiter Registration | INSIGHT by HARSH')

@push('css')
    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">

    <link rel="stylesheet"
          href="{{ asset('frontend/css/registration.css') }}?v={{ time() }}">
@endpush

@section('content')

    <main class="register-page">

        <section class="register-left">

            <div class="brand-mark">
                <span class="brand-icon">
                    <i class="fa-solid fa-hotel"></i>
                </span>
                <span>INSIGHT by HARSH</span>
            </div>

            <div class="left-content">
                <div class="pill-wrap">
                    <span class="pill">Post Hotel Jobs</span>
                    <span class="pill">Find Candidates</span>
                    <span class="pill">Recruiter Portal</span>
                </div>

                <h1 class="hero-title">
                    Build your hotel
                    <span class="gold">dream team</span>
                    <span class="last">faster.</span>
                </h1>

                <p class="hero-subtitle">
                    Register as a recruiter to post hospitality jobs, manage openings,
                    and connect with skilled job seekers from one professional dashboard.
                </p>

                <div class="feature-grid">
                    <div class="feature-card">
                        <i class="fa-solid fa-briefcase"></i>
                        <strong>Post Jobs</strong>
                        <span>Create and manage openings for your hotel or restaurant.</span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-users"></i>
                        <strong>Receive Applicants</strong>
                        <span>View applications from verified job seekers.</span>
                    </div>

                    <div class="feature-card">
                        <i class="fa-solid fa-chart-line"></i>
                        <strong>Track Hiring</strong>
                        <span>Keep your recruitment process organized.</span>
                    </div>
                </div>
            </div>

            <div class="footer-text">
                Hotels · Resorts · Restaurants
            </div>

        </section>

        <section class="register-right">

            <div class="register-box">

                <div class="register-top">
                    <div class="register-badge">
                        <i class="fa-solid fa-user-tie"></i>
                        Recruiter Access
                    </div>

                    <h2 class="register-title">Register</h2>

                    <p class="register-subtitle">
                        Create your recruiter account and start posting jobs.
                    </p>
                </div>

                @if(session('error'))
                    <div class="alert-custom error">
                        <button type="button"
                                class="alert-close"
                                onclick="this.parentElement.style.display='none'">
                            ×
                        </button>

                        <i class="fa-solid fa-circle-exclamation"></i>

                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('recruiter.register.store') }}"
                      class="recruiter-register-form"
                      novalidate>

                    @csrf

                    <div class="form-group">
                        <label>Recruiter Name <span class="text-danger">*</span></label>

                        <div class="field-icon-wrap">
                            <i class="fa-solid fa-user"></i>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Enter recruiter name">
                        </div>

                        @error('name')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Company Name <span class="text-danger">*</span></label>

                        <div class="field-icon-wrap">
                            <i class="fa-solid fa-building"></i>

                            <input type="text"
                                   name="company_name"
                                   value="{{ old('company_name') }}"
                                   class="form-control @error('company_name') is-invalid @enderror"
                                   placeholder="Enter company name">
                        </div>

                        @error('company_name')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>

                            <div class="field-icon-wrap">
                                <i class="fa-solid fa-envelope"></i>

                                <input type="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="Email address">
                            </div>

                            @error('email')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Mobile Number <span class="text-danger">*</span></label>

                            <div class="field-icon-wrap mobile-input-wrap">
                                <input type="tel"
                                       name="mobile"
                                       id="recruiterMobileInput"
                                       value="{{ old('mobile') }}"
                                       class="form-control @error('mobile') is-invalid @enderror"
                                       placeholder="Mobile number">
                            </div>

                            <small class="text-danger"
                                   id="recruiterMobileValidationError"
                                   style="display:none; margin-top:5px; font-weight:600;"></small>

                            @error('mobile')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label>Password <span class="text-danger">*</span></label>

                            <div class="field-icon-wrap password-wrap">
                                <i class="fa-solid fa-lock"></i>

                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Create password">

                                <span class="password-toggle"
                                      onclick="togglePassword('password', 'passwordIcon')">

                                    <i class="fa-solid fa-eye"
                                       id="passwordIcon"></i>

                                </span>
                            </div>

                            @error('password')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Confirm Password <span class="text-danger">*</span></label>

                            <div class="field-icon-wrap password-wrap">
                                <i class="fa-solid fa-shield-halved"></i>

                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="form-control @error('password_confirmation') is-invalid @enderror"
                                       placeholder="Confirm password">

                                <span class="password-toggle"
                                      onclick="togglePassword('password_confirmation', 'confirmPasswordIcon')">

                                    <i class="fa-solid fa-eye"
                                       id="confirmPasswordIcon"></i>

                                </span>
                            </div>

                            @error('password_confirmation')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>

                    <button type="submit"
                            class="register-btn">
                        Register Now →
                    </button>

                </form>

                <div class="login-text">
                    Already registered?

                    <a href="{{ route('login') }}">
                        Sign in
                    </a>
                </div>

                <div class="note-box">
                    <i class="fa-solid fa-shield-halved"></i>

                    Recruiter profile will be connected with job posting access after registration.
                </div>

            </div>

        </section>

    </main>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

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

document.addEventListener('DOMContentLoaded', function () {
    const mobileInput = document.getElementById('recruiterMobileInput');
    const mobileErr = document.getElementById('recruiterMobileValidationError');
    const form = document.querySelector('.recruiter-register-form');

    if (mobileInput) {
        const iti = window.intlTelInput(mobileInput, {
            initialCountry: "in",
            separateDialCode: true,
            preferredCountries: ["in", "us", "ae", "gb", "ca", "au"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
        });

        function validateMobileNumber(isSubmitEvent = false) {
            const rawValue = mobileInput.value.trim();
            const digitsOnly = rawValue.replace(/\D/g, '');

            if (!rawValue) {
                mobileInput.classList.remove('is-invalid');
                if (mobileErr) {
                    mobileErr.style.display = 'none';
                }
                return true;
            }

            const countryData = iti ? iti.getSelectedCountryData() : null;
            const countryName = countryData ? countryData.name : 'selected country';

            if (iti && window.intlTelInputUtils) {
                const isValid = iti.isValidNumber();
                if (!isValid) {
                    const errorCode = iti.getValidationError();
                    let msg = `Please enter a valid mobile number for ${countryName}.`;
                    if (errorCode === 1) {
                        msg = `Mobile number is too short for ${countryName}.`;
                    } else if (errorCode === 2) {
                        msg = `Mobile number is too long for ${countryName}.`;
                    }
                    mobileInput.classList.add('is-invalid');
                    if (mobileErr) {
                        mobileErr.style.display = 'block';
                        mobileErr.textContent = msg;
                    }
                    return false;
                }
            } else {
                if (digitsOnly.length < 7 || digitsOnly.length > 15) {
                    mobileInput.classList.add('is-invalid');
                    if (mobileErr) {
                        mobileErr.style.display = 'block';
                        mobileErr.textContent = 'Please enter a valid mobile number.';
                    }
                    return false;
                }
            }

            mobileInput.classList.remove('is-invalid');
            if (mobileErr) {
                mobileErr.style.display = 'none';
            }
            return true;
        }

        mobileInput.addEventListener('blur', function() {
            if (mobileInput.value.trim()) {
                validateMobileNumber(false);
            } else {
                mobileInput.classList.remove('is-invalid');
                if (mobileErr) {
                    mobileErr.style.display = 'none';
                }
            }
        });

        mobileInput.addEventListener('input', function () {
            if (mobileInput.value.trim()) {
                validateMobileNumber(false);
            } else {
                mobileInput.classList.remove('is-invalid');
                if (mobileErr) {
                    mobileErr.style.display = 'none';
                }
            }
        });

        mobileInput.addEventListener('countrychange', function () {
            if (mobileInput.value.trim()) {
                validateMobileNumber(false);
            }
        });

        if (form) {
            form.addEventListener('submit', function (e) {
                const rawValue = mobileInput.value.trim();
                if (rawValue) {
                    const isValid = validateMobileNumber(true);
                    if (!isValid) {
                        e.preventDefault();
                        e.stopPropagation();
                        mobileInput.focus();
                        mobileInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return false;
                    }
                    const fullNumber = iti ? iti.getNumber() : mobileInput.value;
                    mobileInput.value = fullNumber;
                }
            });
        }
    }

    /* Auto-clear field error messages when user types or selects a value */
    document.querySelectorAll('.register-box input, .register-box select, .register-box textarea').forEach(function(element) {
        const handleValueChange = function() {
            const formGroup = element.closest('.form-group');
            if (!formGroup) return;

            if (element.value && element.value.trim() !== '') {
                element.classList.remove('is-invalid');
                const errorSpans = formGroup.querySelectorAll('.text-danger');
                errorSpans.forEach(function(span) {
                    if (!span.closest('label')) {
                        span.style.display = 'none';
                    }
                });
            }
        };

        element.addEventListener('input', handleValueChange);
        element.addEventListener('change', handleValueChange);
        element.addEventListener('keyup', handleValueChange);
    });
});
</script>
@endpush