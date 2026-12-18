@extends('admin.layouts.auth')

@section('title', 'Login')

@push('styles')
<link rel="stylesheet" href="{{ asset('admin/assets/css/login-page.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">
@endpush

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
                Hospitality <span class="highlight">Opportunities</span>
            </h1>

            <p class="lead opacity-80 max-w-500">
                Access hotel property opportunities, hospitality assets, human talent,
                vendors, and business services from one platform.
            </p>
        </div>

        <div class="auth-visual-footer opacity-50 small position-relative">
            &copy; {{ date('Y') }} INSIGHT by HARSH. All rights reserved.
        </div>
    </div>

    <!-- Right Side Login Form -->
    <div class="col-12 col-lg-5 d-flex align-items-center justify-content-center p-4 p-md-5 auth-form-side">

        <div class="auth-form-card w-100 max-w-400">

            <div style="font-size: 24px; font-weight: 800; color: rgb(26, 61, 38); font-family: 'Cormorant Garamond', serif;">
                INSIGHT <span style="color: rgb(184, 137, 15);">by HARSH</span>
            </div>

            <h3 class="mt-4">Login</h3>

            <p class="subtitle">
                Enter your registered email and password to continue.
            </p>

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" style="background: #e8f4fd; color: #0c5460; border-left: 4px solid #17a2b8 !important;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-info fs-5 text-info"></i>
                        <span style="font-weight: 600; font-size: 13.5px;">{{ session('info') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif


            <form id="mainLoginForm" class="pt-2" method="POST" action="{{ route('login.check') }}">
                @csrf
                
                <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                <input type="hidden" name="selected_user_id" id="mainSelectedUserId" value="">

                <!-- Email -->
                <div class="form-group mb-4">
                    <label class="mb-2">Email Address</label>

                    <input
                        type="email"
                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        autofocus
                    >

                    @error('email')
                        <small class="text-danger mt-1 d-block">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group mb-4">
                    <label class="mb-2">Password</label>

                    <div class="position-relative">
                        <input
                            type="password"
                            class="form-control form-control-lg pe-5 @error('password') is-invalid @enderror"
                            name="password"
                            id="password"
                            placeholder="Enter password"
                        >

                        <button
                            type="button"
                            onclick="togglePassword('password', this)"
                            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent pe-3 input-eye-btn"
                        >
                            <i class="fa-solid fa-eye fs-5"></i>
                        </button>
                    </div>

                    @error('password')
                        <small class="text-danger mt-1 d-block">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Forgot Password -->
                <div class="mb-4 d-flex justify-content-end">
                    <a href="{{ route('forgot.password') }}" class="auth-link text-decoration-none">
                        Forgot password?
                    </a>
                </div>

                <!-- Login Button -->
                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-premium btn-lg text-white">
                        LOGIN
                    </button>
                </div>

                <!-- OR Divider & Google Login Button -->
                <div class="d-flex align-items-center my-3">
                    <hr class="flex-grow-1 border-secondary opacity-25 m-0">
                    <span class="px-3 text-muted small fw-semibold">OR</span>
                    <hr class="flex-grow-1 border-secondary opacity-25 m-0">
                </div>

                <!-- 1-Click Instant Google Login for Returning Users -->
                <div class="d-grid gap-2 mb-3">
                    <a href="{{ route('job-seeker.google.redirect') }}" class="btn btn-outline-secondary btn-lg d-flex align-items-center justify-content-center gap-2 text-dark bg-white border fw-semibold shadow-sm rounded-3 py-2 text-decoration-none" style="height: 48px; border-color: #d1d5db !important;">
                        <svg width="20" height="20" viewBox="0 0 48 48">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.72 1.22 9.22 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.5 24.5c0-1.64-.15-3.22-.42-4.75H24v8.98h12.62c-.54 2.9-2.18 5.36-4.66 7.01l7.19 5.58C43.35 37.45 46.5 31.73 46.5 24.5z"/>
                            <path fill="#FBBC05" d="M10.54 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.93 16.48 0 20.12 0 24s.93 7.52 2.56 10.78l7.98-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.47 0 11.9-2.13 15.87-5.79l-7.19-5.58c-2 1.35-4.56 2.14-8.68 2.14-6.26 0-11.57-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>
                        <span style="font-size: 15px; font-weight: 600; color: #374151;">Login with Google</span>
                    </a>
                </div>

                <!-- Registration Option for New Users -->
                <div class="text-center mt-3 pt-2 border-top">
                    <p class="small text-muted mb-1">Don't have an account?</p>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#googleRoleModal" class="btn btn-link text-decoration-none p-0 fw-bold fs-6" style="color: #103f35;">
                        <i class="fa-solid fa-user-plus me-1"></i> Register New Account with Google
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- ============================================================
     GOOGLE ROLE & INFO SELECTION REGISTRATION MODAL POPUP
============================================================ -->
<div class="modal fade" id="googleRoleModal" tabindex="-1" aria-labelledby="googleRoleModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-icon-badge">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <h5 class="modal-title" id="googleRoleModalLabel">Register New Account</h5>
                        <p class="mb-0">Select role & fill details to register with Google</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="googleLoginForm" method="GET" action="{{ route('job-seeker.google.redirect') }}" class="needs-validation" novalidate>
                <div class="modal-body">
                    
                    <!-- 1. Select Role -->
                    <div class="mb-3">
                        <label class="form-label">
                            Select Your Role <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-user-tag"></i></span>
                            <select name="role" id="modalRoleSelect" class="form-select" required>
                                <option value="" disabled selected>-- Choose Role --</option>
                                <optgroup label="Hotel Property">
                                    <option value="property-owner">Property Owner</option>
                                    <option value="property-buyer">Property Buyer</option>
                                    <option value="property-broker">Property Broker</option>
                                    <option value="property-consultant">Property Consultant</option>
                                    <option value="hotel-operator-prop">Hotel Operator</option>
                                    <option value="hotel-developer">Hotel Developer</option>
                                    <option value="investor">Investor</option>
                                </optgroup>
                                <optgroup label="Hotel Assets">
                                    <option value="asset-seller">Asset Seller</option>
                                    <option value="asset-buyer">Asset Buyer</option>
                                    <option value="asset-dealer">Asset Dealer</option>
                                    <option value="asset-consultant">Asset Consultant</option>
                                    <option value="hotel-owner">Hotel Owner</option>
                                    <option value="manufacturer">Manufacturer</option>
                                    <option value="distributor">Distributor</option>
                                    <option value="procurement-consultant">Procurement Consultant</option>
                                </optgroup>
                                <optgroup label="Vendor Services">
                                    <option value="vendor">Vendor Service Provider</option>
                                </optgroup>
                                <optgroup label="Human Talent & Jobs">
                                    <option value="job-recruiter">Job Recruiter</option>
                                    <option value="employer">Employer</option>
                                    <option value="hr-manager">HR Manager</option>
                                    <option value="placement-agency">Placement Agency</option>
                                    <option value="job-seeker">Job Seeker</option>
                                </optgroup>
                            </select>
                        </div>
                        <span id="roleErr" class="text-danger small mt-1 d-none">Please select a role.</span>
                    </div>

                    <!-- 2. Company Name (Required for Business Roles, Optional for Job Seeker) -->
                    <div class="mb-3">
                        <label class="form-label" id="lblCompanyName">
                            Company Name <span class="text-danger" id="spanCompanyReq">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-building"></i></span>
                            <input type="text" name="company_name" id="modalCompanyName" class="form-control" placeholder="Enter company name" required>
                        </div>
                        <span id="companyErr" class="text-danger small mt-1 d-none">Company name is required.</span>
                    </div>

                    <!-- 3. Mobile Number with Country Code -->
                    <div class="mb-3">
                        <label class="form-label">
                            Mobile Number <span class="text-danger">*</span>
                        </label>
                        <div class="w-100">
                            <input type="tel" name="mobile" id="modalMobileInput" class="form-control" placeholder="Mobile number" required>
                        </div>
                        <span id="modalMobileErr" class="text-danger small mt-1 d-none">Please enter a valid mobile number.</span>
                    </div>

                    <!-- 4. Set Password for Account -->
                    <div class="mb-3">
                        <label class="form-label">
                            Set Account Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group position-relative">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" id="modalPasswordInput" class="form-control pe-5" placeholder="Create password (min 6 characters)" minlength="6" required>
                            <button type="button" onclick="togglePassword('modalPasswordInput', this)" class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent pe-3 input-eye-btn" style="z-index: 10;">
                                <i class="fa-solid fa-eye fs-5"></i>
                            </button>
                        </div>
                        <span id="modalPassErr" class="text-danger small mt-1 d-none">Password must be at least 6 characters.</span>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light px-4 rounded-3 fw-semibold" data-bs-dismiss="modal" style="height: 46px;">Cancel</button>
                    <button type="submit" id="btnGoogleSubmit" class="btn btn-continue-google d-flex align-items-center gap-2">
                        <span>Register with Google</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(session('multiple_roles_found') && session('available_user_roles'))
<!-- ============================================================
     EMAIL MULTI-ROLE ACCOUNT SELECTOR MODAL POPUP
============================================================ -->
<div class="modal fade" id="emailMultiRoleModal" tabindex="-1" aria-labelledby="emailMultiRoleModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-icon-badge">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <div>
                        <h5 class="modal-title" id="emailMultiRoleModalLabel">Select Account Role</h5>
                        <p class="mb-0">
                            Multiple accounts found for {{ session('google_user_email') ?: old('email') }}
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="multiRoleDirectLoginForm" method="POST" action="{{ route('login.check') }}">
                @csrf
                @if(session('login_source') === 'google')
                    <input type="hidden" name="is_google_multi_role" value="1">
                @else
                    <input type="hidden" name="email" value="{{ old('email') }}">
                    <input type="hidden" name="password" value="{{ session('saved_password') }}">
                @endif
                <input type="hidden" name="selected_user_id" id="modalSelectedUserId" value="">

                <div class="modal-body p-4" style="background: #ffffff;">
                    <p class="text-muted small mb-3 fw-semibold">Choose an active account role to log in:</p>
                    
                    <div class="d-flex flex-column gap-2">
                        @php
                            $firstActiveSelected = false;
                        @endphp
                        @foreach(session('available_user_roles') as $index => $rItem)
                            @php
                                $isPending = !$rItem['status'];
                                $isChecked = false;
                                if (!$isPending && !$firstActiveSelected) {
                                    $isChecked = true;
                                    $firstActiveSelected = true;
                                }
                            @endphp
                            <label class="d-flex align-items-center justify-content-between p-3 rounded-3 border bg-white {{ $isPending ? 'opacity-50' : 'cursor-pointer shadow-sm' }}" style="{{ $isPending ? 'cursor: not-allowed; background-color: #f9fafb !important; opacity: 0.55;' : 'cursor: pointer;' }}">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="radio" name="modal_role_radio" value="{{ $rItem['id'] }}" class="role-radio-input mt-0" {{ $isPending ? 'disabled' : '' }} {{ $isChecked ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-bold text-dark fs-6" style="font-size: 15px !important; {{ $isPending ? 'color: #6b7280 !important;' : '' }}">{{ $rItem['role_name'] }}</div>
                                        <small class="text-muted" style="font-size: 11px;">
                                            {{ $isPending ? 'Admin Approval Pending' : 'Registered Account' }}
                                        </small>
                                    </div>
                                </div>
                                <span class="badge {{ $isPending ? 'bg-secondary text-white' : 'bg-success text-white' }} rounded-pill px-3 py-1" style="font-size: 10.5px;">
                                    {{ $isPending ? 'Disabled (Pending)' : 'Active' }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light px-4 rounded-3 fw-semibold" data-bs-dismiss="modal" style="height: 46px;">Cancel</button>
                    <button type="button" id="btnConfirmModalRole" class="btn btn-continue-google d-flex align-items-center gap-2">
                        <span>Confirm</span>
                        <i class="fa-solid fa-check"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const mobileInput = document.getElementById('modalMobileInput');
        const mobileErr = document.getElementById('modalMobileErr');
        const roleSelect = document.getElementById('modalRoleSelect');
        const roleErr = document.getElementById('roleErr');
        const companyInput = document.getElementById('modalCompanyName');
        const companyErr = document.getElementById('companyErr');
        const lblCompany = document.getElementById('lblCompanyName');
        const spanReq = document.getElementById('spanCompanyReq');
        const passInput = document.getElementById('modalPasswordInput');
        const passErr = document.getElementById('modalPassErr');
        const googleForm = document.getElementById('googleLoginForm');

        // Toggle Company Name Requirement based on selected role
        if (roleSelect && companyInput) {
            roleSelect.addEventListener('change', function () {
                const val = roleSelect.value;
                if (val === 'job-seeker') {
                    // Make Company Name Optional for Job Seeker
                    companyInput.removeAttribute('required');
                    if (spanReq) spanReq.classList.add('d-none');
                    if (companyErr) companyErr.classList.add('d-none');
                    companyInput.placeholder = "Enter company name (Optional)";
                } else {
                    // Require Company Name for all Business Roles
                    companyInput.setAttribute('required', 'required');
                    if (spanReq) spanReq.classList.remove('d-none');
                    companyInput.placeholder = "Enter company name";
                }
            });
        }

        let iti = null;
        if (mobileInput) {
            iti = window.intlTelInput(mobileInput, {
                initialCountry: "in",
                separateDialCode: true,
                preferredCountries: ["in", "us", "ae", "gb", "ca", "au"],
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
            });
        }

        if (googleForm) {
            googleForm.addEventListener('submit', function (e) {
                let isValid = true;

                if (!roleSelect.value) {
                    isValid = false;
                    roleErr.classList.remove('d-none');
                    roleSelect.classList.add('is-invalid');
                } else {
                    roleErr.classList.add('d-none');
                    roleSelect.classList.remove('is-invalid');
                }

                const isJobSeeker = (roleSelect.value === 'job-seeker');

                if (!isJobSeeker && !companyInput.value.trim()) {
                    isValid = false;
                    companyErr.classList.remove('d-none');
                    companyInput.classList.add('is-invalid');
                } else {
                    companyErr.classList.add('d-none');
                    companyInput.classList.remove('is-invalid');
                }

                const rawMobile = mobileInput.value.trim();
                if (!rawMobile || (iti && window.intlTelInputUtils && !iti.isValidNumber())) {
                    isValid = false;
                    mobileErr.classList.remove('d-none');
                    mobileInput.classList.add('is-invalid');
                } else {
                    mobileErr.classList.add('d-none');
                    mobileInput.classList.remove('is-invalid');
                    if (iti) {
                        mobileInput.value = iti.getNumber();
                    }
                }

                if (passInput && passInput.value.length < 6) {
                    isValid = false;
                    passErr.classList.remove('d-none');
                    passInput.classList.add('is-invalid');
                } else if (passInput) {
                    passErr.classList.add('d-none');
                    passInput.classList.remove('is-invalid');
                }

                if (!isValid) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });
        }

        @if(session('multiple_roles_found'))
            const emailModalEl = document.getElementById('emailMultiRoleModal');
            if (emailModalEl) {
                const multiRoleModal = new bootstrap.Modal(emailModalEl);
                multiRoleModal.show();

                const btnConfirm = document.getElementById('btnConfirmModalRole');
                if (btnConfirm) {
                    btnConfirm.addEventListener('click', function () {
                        const selectedRadio = document.querySelector('input[name="modal_role_radio"]:checked');
                        if (selectedRadio) {
                            const modalHiddenInput = document.getElementById('modalSelectedUserId');
                            const multiForm = document.getElementById('multiRoleDirectLoginForm');
                            if (modalHiddenInput && multiForm) {
                                modalHiddenInput.value = selectedRadio.value;
                                multiRoleModal.hide();
                                multiForm.submit();
                            }
                        }
                    });
                }
            }
        @endif
    });
</script>
@endpush