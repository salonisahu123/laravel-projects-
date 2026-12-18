@extends('admin.layouts.app')

@section('title', 'My Profile')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">

<style>
    .profile-card {
        background: #fffdfa;
        border-radius: 18px;
        border: 1px solid rgba(26, 61, 38, 0.1);
        box-shadow: 0 18px 40px rgba(29, 52, 44, 0.08);
        overflow: hidden;
    }
    .profile-header-banner {
        background: linear-gradient(135deg, #103f35 0%, #082620 100%);
        padding: 28px 40px;
        color: #ffffff;
    }
    .profile-header-banner h2 {
        font-family: Georgia, "Times New Roman", serif;
        font-weight: 500;
        font-size: 32px;
        margin: 0;
        color: #ffffff;
    }
    .profile-avatar-circle {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #b8890f;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 700;
        border: 3px solid #ffffff;
    }
    .profile-section-title {
        margin: 24px 0 16px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e7dfd2;
        color: #103f35;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }
    .custom-form-label {
        display: block;
        width: 100%;
        margin: 0 0 7px;
        color: #103f35;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }
    .input-wrap {
        position: relative;
        width: 100%;
    }
    .input-wrap .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #7b8898;
        font-size: 14px;
        z-index: 5;
        pointer-events: none;
    }
    .input-eye-btn {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #7b8898;
        cursor: pointer;
        font-size: 14px;
        padding: 4px 8px;
        z-index: 10;
        transition: color 0.2s ease;
    }
    .input-eye-btn:hover {
        color: #103f35;
    }
    .input-eye-btn:focus {
        outline: none;
        box-shadow: none;
    }
    .custom-form-control {
        width: 100%;
        height: 48px;
        padding: 10px 40px 10px 44px !important;
        border: 1px solid #e3d9c6;
        border-radius: 12px;
        background: #fffdfa;
        color: #103f35;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
    }
    select.custom-form-control {
        padding-left: 44px !important;
        padding-right: 35px !important;
        appearance: auto;
    }
    textarea.custom-form-control {
        height: auto;
        padding-left: 14px !important;
    }
    .custom-form-control:focus {
        outline: none;
        border-color: #103f35;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(16, 63, 53, 0.12);
    }
    .disabled-input {
        background-color: #f5f1ea !important;
        color: #6c757d !important;
        border-color: #e3d9c6 !important;
        cursor: not-allowed !important;
        opacity: 0.85;
    }
    .profile-footer-action-wrap {
        margin-top: 35px;
        margin-bottom: 20px;
        padding-top: 25px;
        padding-bottom: 15px;
        border-top: 1px solid #e7dfd2;
    }
    .btn-save-profile {
        background-color: #103f35;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 14px 38px;
        border-radius: 12px;
        border: none;
        transition: all 0.2s ease;
    }
    .btn-save-profile:hover {
        background-color: #082620;
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(16, 63, 53, 0.3);
    }
    .badge-role-tag {
        background: rgba(184, 137, 15, 0.2);
        color: #f3c86b;
        border: 1px solid #b8890f;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
    }
    .field-error-text {
        color: #dc3545 !important;
        font-size: 12.5px;
        font-weight: 500;
        margin-top: 5px;
        display: block;
    }
    /* intl-tel-input styling overrides */
    .iti {
        width: 100%;
        display: block;
    }
    .iti__country-list {
        z-index: 100;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .iti--separate-dial-code .iti__selected-dial-code {
        color: #103f35;
        font-weight: 600;
        font-size: 14px;
    }
    .iti--separate-dial-code input[type="tel"] {
        padding-left: 90px !important;
    }
</style>

<div class="container-fluid px-4 py-4">

    <div class="profile-card mb-4">
        <div class="profile-header-banner d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                @php
                    $hasUserImg = $user->profile_image && file_exists(public_path($user->profile_image));
                @endphp
                @if($hasUserImg)
                    <div class="profile-avatar-circle" style="background: url('{{ asset($user->profile_image) }}') center/cover no-repeat; border: 3px solid #ffffff;">
                    </div>
                @else
                    <div class="profile-avatar-circle">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2>{{ $user->name }}</h2>
                    <p class="mb-0"><i class="fa fa-envelope me-1"></i> {{ $user->email }}</p>
                </div>
            </div>
            <div>
                <span class="badge-role-tag">
                    <i class="fa fa-user-shield me-1"></i>
                    @if($isSuperAdmin)
                        Super Admin
                    @elseif($isPropertyRole)
                        Hotel Property Account
                    @elseif($isAssetRole)
                        Hotel Assets Account
                    @elseif($isRecruiterRole)
                        Job Recruiter Account
                    @elseif($isVendorRole)
                        Vendor Account
                    @else
                        User Profile
                    @endif
                </span>
            </div>
        </div>

        <div class="p-4 p-md-5">
            <form action="{{ route('profile.update') }}" method="POST" class="profile-form" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                {{-- ============================================================
                     1. HOTEL PROPERTY ROLE PROFILE FORM
                ============================================================ --}}
                @if($isPropertyRole)

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="custom-form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-user input-icon"></i>
                                <input type="text" name="name" class="form-control custom-form-control @error('name') is-invalid @enderror" value="{{ old('name', $propertyRegistration->name ?? $user->name) }}" placeholder="Enter your full name">
                            </div>
                            @error('name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Company / Organisation</label>
                            <div class="input-wrap">
                                <i class="fa fa-building input-icon"></i>
                                <input type="text" name="company_name" class="form-control custom-form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $propertyRegistration->company_name ?? '') }}" placeholder="Enter company name">
                            </div>
                            @error('company_name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Email</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope input-icon"></i>
                                <input type="email" class="form-control custom-form-control disabled-input" value="{{ $user->email }}" disabled readonly placeholder="Email address">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Mobile Number <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <input type="tel" name="mobile" id="profileMobileInput" class="form-control custom-form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $propertyRegistration->mobile ?? '') }}" placeholder="Mobile number">
                            </div>
                            <span id="mobileValidationError" class="field-error-text" style="display:none;"></span>
                            @error('mobile')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- PASSWORD FIELDS CONDITION --}}
                        @if($hasPassword)
                            <div class="col-md-4">
                                <label class="custom-form-label">Current Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="current_password" id="prop_cur_pass" class="form-control custom-form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password">
                                    <button type="button" onclick="toggleProfilePassword('prop_cur_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('current_password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">New Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="prop_new_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                                    <button type="button" onclick="toggleProfilePassword('prop_new_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">Confirm Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="prop_conf_pass" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('prop_conf_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="custom-form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="prop_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Enter password">
                                    <button type="button" onclick="toggleProfilePassword('prop_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="custom-form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="prop_conf_pass_only" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('prop_conf_pass_only', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @endif

                        <div class="col-md-6">
                            <label class="custom-form-label">State <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marked-alt input-icon"></i>
                                <select name="state_id" id="state_id" class="form-select custom-form-control @error('state_id') is-invalid @enderror">
                                    <option value="">Select State</option>
                                    @foreach($states as $st)
                                        <option value="{{ $st->id }}" {{ old('state_id', $propertyRegistration->state_id ?? '') == $st->id ? 'selected' : '' }}>
                                            {{ $st->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('state_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">District <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marker-alt input-icon"></i>
                                <select name="district_id" id="district_id" class="form-select custom-form-control @error('district_id') is-invalid @enderror">
                                    <option value="">Select District</option>
                                    @foreach($districts as $dt)
                                        <option value="{{ $dt->id }}" {{ old('district_id', $propertyRegistration->district_id ?? '') == $dt->id ? 'selected' : '' }}>
                                            {{ $dt->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('district_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="custom-form-label">City / Locality</label>
                            <div class="input-wrap">
                                <i class="fa fa-city input-icon"></i>
                                <input type="text" name="city" class="form-control custom-form-control @error('city') is-invalid @enderror" value="{{ old('city', $propertyRegistration->city ?? '') }}" placeholder="Example: Indore">
                            </div>
                            @error('city')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                {{-- ============================================================
                     2. HOTEL ASSET ROLE PROFILE FORM
                ============================================================ --}}
                @elseif($isAssetRole)

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="custom-form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-user input-icon"></i>
                                <input type="text" name="name" class="form-control custom-form-control @error('name') is-invalid @enderror" value="{{ old('name', $assetRegistration->name ?? $user->name) }}" placeholder="Enter your full name">
                            </div>
                            @error('name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Company / Organisation</label>
                            <div class="input-wrap">
                                <i class="fa fa-building input-icon"></i>
                                <input type="text" name="company_name" class="form-control custom-form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $assetRegistration->company_name ?? '') }}" placeholder="Enter company name">
                            </div>
                            @error('company_name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Email</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope input-icon"></i>
                                <input type="email" class="form-control custom-form-control disabled-input" value="{{ $user->email }}" disabled readonly placeholder="Email address">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Mobile Number <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <input type="tel" name="mobile" id="profileMobileInput" class="form-control custom-form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $assetRegistration->mobile ?? '') }}" placeholder="Mobile number">
                            </div>
                            <span id="mobileValidationError" class="field-error-text" style="display:none;"></span>
                            @error('mobile')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- PASSWORD FIELDS CONDITION --}}
                        @if($hasPassword)
                            <div class="col-md-4">
                                <label class="custom-form-label">Current Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="current_password" id="asset_cur_pass" class="form-control custom-form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password">
                                    <button type="button" onclick="toggleProfilePassword('asset_cur_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('current_password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">New Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="asset_new_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                                    <button type="button" onclick="toggleProfilePassword('asset_new_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">Confirm Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="asset_conf_pass" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('asset_conf_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="custom-form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="asset_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Enter password">
                                    <button type="button" onclick="toggleProfilePassword('asset_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="custom-form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="asset_conf_pass_only" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('asset_conf_pass_only', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @endif

                        <div class="col-md-6">
                            <label class="custom-form-label">State <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marked-alt input-icon"></i>
                                <select name="state_id" id="state_id" class="form-select custom-form-control @error('state_id') is-invalid @enderror">
                                    <option value="">Select State</option>
                                    @foreach($states as $st)
                                        <option value="{{ $st->id }}" {{ old('state_id', $assetRegistration->state_id ?? '') == $st->id ? 'selected' : '' }}>
                                            {{ $st->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('state_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">District <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marker-alt input-icon"></i>
                                <select name="district_id" id="district_id" class="form-select custom-form-control @error('district_id') is-invalid @enderror">
                                    <option value="">Select District</option>
                                    @foreach($districts as $dt)
                                        <option value="{{ $dt->id }}" {{ old('district_id', $assetRegistration->district_id ?? '') == $dt->id ? 'selected' : '' }}>
                                            {{ $dt->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('district_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="custom-form-label">City / Locality</label>
                            <div class="input-wrap">
                                <i class="fa fa-city input-icon"></i>
                                <input type="text" name="city" class="form-control custom-form-control @error('city') is-invalid @enderror" value="{{ old('city', $assetRegistration->city ?? '') }}" placeholder="Example: Mumbai">
                            </div>
                            @error('city')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                {{-- ============================================================
                     3. JOB RECRUITER ROLE PROFILE FORM
                ============================================================ --}}
                @elseif($isRecruiterRole)

                    @php
                        $recruiterFullName = trim(($jobRecruiter->first_name ?? '') . ' ' . ($jobRecruiter->last_name ?? ''));
                        if (empty($recruiterFullName)) {
                            $recruiterFullName = $user->name;
                        }
                    @endphp

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="custom-form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-user input-icon"></i>
                                <input type="text" name="name" class="form-control custom-form-control @error('name') is-invalid @enderror" value="{{ old('name', $recruiterFullName) }}" placeholder="Enter your full name">
                            </div>
                            @error('name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Company / Organisation</label>
                            <div class="input-wrap">
                                <i class="fa fa-building input-icon"></i>
                                <input type="text" name="company_name" class="form-control custom-form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $jobRecruiter->company_name ?? '') }}" placeholder="Enter company name">
                            </div>
                            @error('company_name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Email</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope input-icon"></i>
                                <input type="email" class="form-control custom-form-control disabled-input" value="{{ $user->email }}" disabled readonly placeholder="Email address">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Mobile Number <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <input type="tel" name="mobile" id="profileMobileInput" class="form-control custom-form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $jobRecruiter->mobile ?? $jobRecruiter->phone ?? '') }}" placeholder="Mobile number">
                            </div>
                            <span id="mobileValidationError" class="field-error-text" style="display:none;"></span>
                            @error('mobile')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- PASSWORD FIELDS CONDITION --}}
                        @if($hasPassword)
                            <div class="col-md-4">
                                <label class="custom-form-label">Current Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="current_password" id="rec_cur_pass" class="form-control custom-form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password">
                                    <button type="button" onclick="toggleProfilePassword('rec_cur_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('current_password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">New Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="rec_new_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                                    <button type="button" onclick="toggleProfilePassword('rec_new_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">Confirm Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="rec_conf_pass" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('rec_conf_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="custom-form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="rec_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Enter password">
                                    <button type="button" onclick="toggleProfilePassword('rec_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="custom-form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="rec_conf_pass_only" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('rec_conf_pass_only', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @endif

                        <div class="col-md-6">
                            <label class="custom-form-label">State <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marked-alt input-icon"></i>
                                <select name="state_id" id="state_id" class="form-select custom-form-control @error('state_id') is-invalid @enderror">
                                    <option value="">Select State</option>
                                    @foreach($states as $st)
                                        <option value="{{ $st->id }}" {{ old('state_id', $jobRecruiter->state_id ?? '') == $st->id ? 'selected' : '' }}>
                                            {{ $st->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('state_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">District <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marker-alt input-icon"></i>
                                <select name="district_id" id="district_id" class="form-select custom-form-control @error('district_id') is-invalid @enderror">
                                    <option value="">Select District</option>
                                    @foreach($districts as $dt)
                                        <option value="{{ $dt->id }}" {{ old('district_id', $jobRecruiter->district_id ?? '') == $dt->id ? 'selected' : '' }}>
                                            {{ $dt->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('district_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="custom-form-label">City / Locality</label>
                            <div class="input-wrap">
                                <i class="fa fa-city input-icon"></i>
                                <input type="text" name="city" class="form-control custom-form-control @error('city') is-invalid @enderror" value="{{ old('city', $jobRecruiter->city ?? '') }}" placeholder="Example: Delhi">
                            </div>
                            @error('city')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                {{-- ============================================================
                     4. VENDOR ROLE PROFILE FORM
                ============================================================ --}}
                @elseif($isVendorRole)

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="custom-form-label">Business / Vendor Name <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-store input-icon"></i>
                                <input type="text" name="vendor_name" class="form-control custom-form-control @error('vendor_name') is-invalid @enderror" value="{{ old('vendor_name', $vendorDetail->vendor_name ?? $user->name) }}" placeholder="Vendor name">
                            </div>
                            @error('vendor_name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Contact Person Name</label>
                            <div class="input-wrap">
                                <i class="fa fa-user input-icon"></i>
                                <input type="text" name="contact_person" class="form-control custom-form-control @error('contact_person') is-invalid @enderror" value="{{ old('contact_person', $vendorDetail->contact_person ?? '') }}" placeholder="Contact person name">
                            </div>
                            @error('contact_person')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Email</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope input-icon"></i>
                                <input type="email" class="form-control custom-form-control disabled-input" value="{{ $user->email }}" disabled readonly placeholder="Email address">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Mobile Number <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <input type="tel" name="mobile_number" id="profileMobileInput" class="form-control custom-form-control @error('mobile_number') is-invalid @enderror" value="{{ old('mobile_number', $vendorDetail->mobile_number ?? '') }}" placeholder="Mobile number">
                            </div>
                            <span id="mobileValidationError" class="field-error-text" style="display:none;"></span>
                            @error('mobile_number')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- PASSWORD FIELDS CONDITION --}}
                        @if($hasPassword)
                            <div class="col-md-4">
                                <label class="custom-form-label">Current Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="current_password" id="ven_cur_pass" class="form-control custom-form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password">
                                    <button type="button" onclick="toggleProfilePassword('ven_cur_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('current_password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">New Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="ven_new_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                                    <button type="button" onclick="toggleProfilePassword('ven_new_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">Confirm Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="ven_conf_pass" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('ven_conf_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="custom-form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="ven_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Enter password">
                                    <button type="button" onclick="toggleProfilePassword('ven_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="custom-form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="ven_conf_pass_only" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('ven_conf_pass_only', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @endif

                        <div class="col-md-6">
                            <label class="custom-form-label">Vendor Category</label>
                            <div class="input-wrap">
                                <i class="fa fa-list input-icon"></i>
                                <select name="vendor_category_id" class="form-select custom-form-control @error('vendor_category_id') is-invalid @enderror">
                                    <option value="">Select Category</option>
                                    @foreach($vendorCategories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('vendor_category_id', $vendorDetail->vendor_category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('vendor_category_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">State <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marked-alt input-icon"></i>
                                <select name="state_id" id="state_id" class="form-select custom-form-control @error('state_id') is-invalid @enderror">
                                    <option value="">Select State</option>
                                    @foreach($states as $st)
                                        <option value="{{ $st->id }}" {{ old('state_id', $vendorDetail->state_id ?? '') == $st->id ? 'selected' : '' }}>
                                            {{ $st->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('state_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">District <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-map-marker-alt input-icon"></i>
                                <select name="district_id" id="district_id" class="form-select custom-form-control @error('district_id') is-invalid @enderror">
                                    <option value="">Select District</option>
                                    @foreach($districts as $dt)
                                        <option value="{{ $dt->id }}" {{ old('district_id', $vendorDetail->district_id ?? '') == $dt->id ? 'selected' : '' }}>
                                            {{ $dt->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('district_id')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">City / Locality</label>
                            <div class="input-wrap">
                                <i class="fa fa-city input-icon"></i>
                                <input type="text" name="city" class="form-control custom-form-control @error('city') is-invalid @enderror" value="{{ old('city', $vendorDetail->city ?? '') }}" placeholder="Example: Pune">
                            </div>
                            @error('city')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="custom-form-label">Office Address</label>
                            <div class="input-wrap">
                                <i class="fa fa-location-arrow input-icon"></i>
                                <input type="text" name="address" class="form-control custom-form-control @error('address') is-invalid @enderror" value="{{ old('address', $vendorDetail->address ?? '') }}" placeholder="Full street address">
                            </div>
                            @error('address')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="custom-form-label">Services Offered</label>
                            <div class="input-wrap">
                                <textarea name="services_offered" rows="3" class="form-control custom-form-control @error('services_offered') is-invalid @enderror" placeholder="Describe the products or services your company offers...">{{ old('services_offered', $vendorDetail->services_offered ?? '') }}</textarea>
                            </div>
                            @error('services_offered')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                {{-- ============================================================
                     5. SUPER ADMIN / DEFAULT PROFILE FORM
                ============================================================ --}}
                @else

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="custom-form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-user input-icon"></i>
                                <input type="text" name="name" class="form-control custom-form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" placeholder="Enter full name">
                            </div>
                            @error('name')
                                <span class="field-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="custom-form-label">Email</label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope input-icon"></i>
                                <input type="email" class="form-control custom-form-control disabled-input" value="{{ $user->email }}" disabled readonly placeholder="Email address">
                            </div>
                        </div>

                        {{-- PASSWORD FIELDS CONDITION --}}
                        @if($hasPassword)
                            <div class="col-md-4">
                                <label class="custom-form-label">Current Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="current_password" id="adm_cur_pass" class="form-control custom-form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password">
                                    <button type="button" onclick="toggleProfilePassword('adm_cur_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('current_password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">New Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="adm_new_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                                    <button type="button" onclick="toggleProfilePassword('adm_new_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="custom-form-label">Confirm Password</label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="adm_conf_pass" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('adm_conf_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="custom-form-label">Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password" id="adm_pass" class="form-control custom-form-control @error('password') is-invalid @enderror" placeholder="Enter password">
                                    <button type="button" onclick="toggleProfilePassword('adm_pass', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <span class="field-error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="custom-form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-wrap">
                                    <i class="fa fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" id="adm_conf_pass_only" class="form-control custom-form-control" placeholder="Confirm password">
                                    <button type="button" onclick="toggleProfilePassword('adm_conf_pass_only', this)" class="input-eye-btn"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        @endif
                    </div>

                @endif

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="custom-form-label">Profile Image</label>
                        <div class="input-wrap d-flex align-items-center gap-3">
                            <div class="flex-grow-1 position-relative">
                                <i class="fa fa-camera input-icon"></i>
                                <input type="file" name="profile_image" id="profile_image" class="form-control custom-form-control" accept="image/*" style="padding-top: 10px !important;" onchange="previewProfileImage(event)">
                            </div>
                            @php
                                $hasUserImgPreview = !empty($user->profile_image) && file_exists(public_path($user->profile_image));
                            @endphp
                            <div id="profile_image_preview_container" style="{{ !$hasUserImgPreview ? 'display: none;' : '' }}">
                                <img id="profile_image_preview" src="{{ $hasUserImgPreview ? asset($user->profile_image) : '#' }}" alt="Profile Image" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #e3d9c6; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                            </div>
                        </div>
                        @error('profile_image')
                            <span class="field-error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="profile-footer-action-wrap d-flex justify-content-end">
                    <button type="submit" class="btn btn-save-profile d-flex align-items-center gap-2">
                        <i class="fa fa-save"></i>
                        <span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
    function toggleProfilePassword(inputId, button) {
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

    document.addEventListener('DOMContentLoaded', function () {
        // District Dynamic Dependent Dropdown
        const stateSelect = document.getElementById('state_id');
        const districtSelect = document.getElementById('district_id');

        if (stateSelect && districtSelect) {
            stateSelect.addEventListener('change', function () {
                const stateId = this.value;
                districtSelect.innerHTML = '<option value="">Select District</option>';

                if (stateId) {
                    fetch(`{{ route('profile.get-districts') }}?state_id=${stateId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(district => {
                                const option = document.createElement('option');
                                option.value = district.id;
                                option.textContent = district.name;
                                districtSelect.appendChild(option);
                            });
                        })
                        .catch(error => console.error('Error fetching districts:', error));
                }
            });
        }

        // intl-tel-input integration
        const mobileInput = document.getElementById('profileMobileInput');
        if (mobileInput) {
            const iti = window.intlTelInput(mobileInput, {
                initialCountry: "in",
                separateDialCode: true,
                preferredCountries: ["in", "us", "ae", "gb", "ca", "au"],
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
            });

            const form = mobileInput.closest('form');
            if (form) {
                form.addEventListener('submit', function () {
                    if (iti && window.intlTelInputUtils && iti.isValidNumber()) {
                        mobileInput.value = iti.getNumber();
                    }
                });
            }
        }
        // Profile Image Preview
        window.previewProfileImage = function(event) {
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('profile_image_preview');
                output.src = reader.result;
                document.getElementById('profile_image_preview_container').style.display = 'block';
            };
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        };
    });
</script>
@endsection
