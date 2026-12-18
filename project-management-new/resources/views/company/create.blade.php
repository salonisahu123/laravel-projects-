@extends('layouts.app')

@section('title', 'Register New Company Workspace')

@section('css')
<style>
    .workspace-create-card {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        background: #ffffff;
    }
    .form-section-title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 1px dashed #e2e8f0;
    }
    .form-control-custom, .form-select-custom {
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        padding: 9px 13px;
        font-size: 13.5px;
        transition: all 0.2s ease;
    }
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .live-preview-card {
        border-radius: 16px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        overflow: hidden;
        position: relative;
    }
    .live-preview-card::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.35) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .logo-upload-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 22px 14px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .logo-upload-dropzone:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    .company-avatar-box {
        width: 72px;
        height: 72px;
        border-radius: 16px;
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 28px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        overflow: hidden;
    }
    .company-avatar-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .badge-code-preview {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
        border: 1px solid rgba(147, 197, 253, 0.3);
        font-size: 11px;
        font-family: monospace;
        letter-spacing: 0.5px;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .benefit-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
        color: #cbd5e1;
        margin-bottom: 8px;
    }
    .benefit-item i {
        color: #10b981;
        font-size: 15px;
        margin-top: 1px;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
$canAddCompany = Auth::user()->is_admin == 'ADM' || ($permission && $permission->company_add == 2);
@endphp

@if($canAddCompany)

<!-- PAGE HERO HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="p-2 rounded-3 bg-primary-subtle text-primary fs-3 d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                    <i class="ri-building-line"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="mb-0 fw-bold text-dark">Register New Company</h4>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1" style="font-size:11px;">
                            <i class="ri-shield-star-line me-1"></i> Multi-Tenant Workspace
                        </span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Create an independent company workspace with its own dedicated projects, staff, roles, tasks, tickets, and team chats.
                    </p>
                </div>
            </div>
            <div>
                <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-1 rounded-pill d-flex align-items-center gap-2 fw-semibold shadow-sm">
                    <i class="ri-arrow-left-line"></i> Back to My Companies
                </a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data" id="companyRegisterForm">
    @csrf

    <div class="row g-4">

        <!-- ================= LEFT COLUMN: FORM DETAILS ================= -->
        <div class="col-lg-8">

            {{-- 1. COMPANY BRANDING & IDENTITY --}}
            <div class="card workspace-create-card mb-4">
                <div class="card-body p-4">
                    <div class="form-section-title">
                        <i class="ri-building-4-line text-primary fs-5"></i> 1. Company Brand &amp; Identity
                    </div>

                    <div class="row g-3">
                        <!-- COMPANY NAME -->
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark small mb-1">Company Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-building-line"></i></span>
                                <input type="text" name="company_name" id="companyNameInput"
                                       class="form-control form-control-custom border-start-0 @error('company_name') is-invalid @enderror"
                                       value="{{ old('company_name') }}"
                                       placeholder="e.g. Acme Technologies Pvt Ltd" required autofocus>
                            </div>
                            @error('company_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="small text-muted mt-1 d-flex align-items-center gap-1">
                                <i class="ri-link-m"></i> Workspace Slug:
                                <code id="slugPreview" class="text-primary fw-semibold">acme-technologies</code>
                            </div>
                        </div>

                        <!-- AUTO-GENERATED COMPANY CODE (READ ONLY) -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">
                                Tenant Code
                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Auto-Generated</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-fingerprint-line"></i></span>
                                <input type="text" class="form-control form-control-custom border-start-0 bg-light fw-bold text-primary font-monospace"
                                       value="{{ $nextCompanyCode ?? 'COM0007' }}" readonly title="Sequential unique identifier assigned by system">
                            </div>
                            <span class="text-muted" style="font-size:11px;">Unique ID for workspace login &amp; filtering</span>
                        </div>

                        <!-- INDUSTRY -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Industry / Domain</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-briefcase-4-line"></i></span>
                                <select name="industry" id="industrySelect" class="form-select form-select-custom border-start-0">
                                    <option value="IT Services" {{ old('industry') == 'IT Services' ? 'selected' : '' }}>IT Services &amp; Software Development</option>
                                    <option value="Digital Marketing" {{ old('industry') == 'Digital Marketing' ? 'selected' : '' }}>Digital Marketing &amp; Media Agency</option>
                                    <option value="E-Commerce" {{ old('industry') == 'E-Commerce' ? 'selected' : '' }}>E-Commerce &amp; Retail</option>
                                    <option value="Fintech & Banking" {{ old('industry') == 'Fintech & Banking' ? 'selected' : '' }}>Fintech &amp; Financial Services</option>
                                    <option value="Healthcare" {{ old('industry') == 'Healthcare' ? 'selected' : '' }}>Healthcare &amp; Pharmaceuticals</option>
                                    <option value="Real Estate" {{ old('industry') == 'Real Estate' ? 'selected' : '' }}>Real Estate &amp; Construction</option>
                                    <option value="Education" {{ old('industry') == 'Education' ? 'selected' : '' }}>Education &amp; EdTech</option>
                                    <option value="Consulting" {{ old('industry') == 'Consulting' ? 'selected' : '' }}>Consulting &amp; Professional Services</option>
                                    <option value="Other" {{ old('industry') == 'Other' ? 'selected' : '' }}>Other / Custom Domain</option>
                                </select>
                            </div>
                        </div>

                        <!-- WEBSITE -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Company Website</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-global-line"></i></span>
                                <input type="text" name="website" id="websiteInput"
                                       class="form-control form-control-custom border-start-0"
                                       value="{{ old('website') }}"
                                       placeholder="https://example.com">
                            </div>
                        </div>

                        <!-- DEFAULT ROLE -->
                        <div class="col-md-12">
                            <input type="hidden" name="role_id" value="{{ optional($roles->first())->id ?? 10 }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. PRIMARY ADMIN & LOGIN CREDENTIALS --}}
            <div class="card workspace-create-card mb-4">
                <div class="card-body p-4">
                    <div class="form-section-title">
                        <i class="ri-shield-keyhole-line text-warning fs-5"></i> 2. Workspace Admin &amp; Login Credentials
                    </div>

                    <div class="alert alert-light border border-secondary-subtle p-2.5 rounded-3 mb-3 d-flex align-items-center gap-2" style="font-size:12.5px;">
                        <i class="ri-information-line text-primary fs-5"></i>
                        <span>These credentials will be used by the Company Administrator to sign in and manage this tenant workspace.</span>
                    </div>

                    <!-- OWNER FULL NAME -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">Owner First Name</label>
                            <input type="text" name="owner_fname" id="ownerFnameInput" class="form-control form-control-custom"
                                   value="{{ old('owner_fname') }}" placeholder="First Name">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">Middle Name</label>
                            <input type="text" name="owner_mname" class="form-control form-control-custom"
                                   value="{{ old('owner_mname') }}" placeholder="Middle Name (Optional)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">Last Name</label>
                            <input type="text" name="owner_lname" id="ownerLnameInput" class="form-control form-control-custom"
                                   value="{{ old('owner_lname') }}" placeholder="Last Name">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <!-- EMAIL -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Official Company Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-mail-line"></i></span>
                                <input type="email" name="email" id="emailInput"
                                       class="form-control form-control-custom border-start-0 @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="admin@company.com" required>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- MOBILE NUMBER -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Contact Mobile Number <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-phone-line"></i></span>
                                <input type="text" name="mobile_no" id="mobileInput"
                                       class="form-control form-control-custom border-start-0 @error('mobile_no') is-invalid @enderror"
                                       value="{{ old('mobile_no') }}"
                                       placeholder="10-digit mobile number" maxlength="10" required>
                            </div>
                            @error('mobile_no')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-semibold text-dark small mb-0">Initial Password <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-link p-0 text-primary small text-decoration-none fw-semibold" onclick="generateStrongPassword()">
                                    <i class="ri-magic-line"></i> Generate Strong Password
                                </button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-lock-line"></i></span>
                                <input type="password" name="password" id="passwordInput"
                                       class="form-control form-control-custom border-start-0 border-end-0 @error('password') is-invalid @enderror"
                                       placeholder="Min 6 characters" required>
                                <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePasswordVisibility('passwordInput', 'pwdToggleIcon')">
                                    <i class="ri-eye-line" id="pwdToggleIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="small text-muted mt-1">Company admin can change this password after their first login.</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. LOCATION & ABOUT (OPTIONAL) --}}
            <div class="card workspace-create-card mb-4">
                <div class="card-body p-4">
                    <div class="form-section-title">
                        <i class="ri-map-pin-line text-info fs-5"></i> 3. Address &amp; Workspace Profile (Optional)
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark small mb-1">Registered Office Address</label>
                            <input type="text" name="address" class="form-control form-control-custom"
                                   value="{{ old('address') }}" placeholder="Street address, City, State, Country">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark small mb-1">About Company / Bio</label>
                            <textarea name="bio" rows="2" class="form-control form-control-custom"
                                      placeholder="Brief overview of company business and operations...">{{ old('bio') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTONS -->
            <div class="d-flex align-items-center justify-content-end gap-3 mb-5">
                <a href="{{ route('companies.index') }}" class="btn btn-light px-4 py-2 rounded-pill fw-semibold">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold d-flex align-items-center gap-2 shadow" id="submitBtn">
                    <i class="ri-check-line fs-5"></i> Create Company Workspace
                </button>
            </div>

        </div>

        <!-- ================= RIGHT COLUMN: LIVE WORKSPACE PREVIEW ================= -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 85px;">

                <!-- LIVE PREVIEW CARD -->
                <div class="live-preview-card p-4 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-primary text-white text-uppercase px-3 py-1" style="font-size:10px; letter-spacing:0.5px;">
                            Workspace Preview
                        </span>
                        <span class="badge-code-preview" id="cardCodePreview">
                            {{ $nextCompanyCode ?? 'COM0007' }}
                        </span>
                    </div>

                    <!-- LOGO & NAME -->
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="company-avatar-box" id="companyAvatarBox">
                            <span id="avatarInitials">AC</span>
                            <img id="avatarImg" src="" alt="Logo" style="display:none;">
                        </div>
                        <div class="text-truncate">
                            <h5 class="fw-bold mb-0 text-white text-truncate" id="cardNamePreview">Acme Technologies</h5>
                            <span class="badge bg-secondary-subtle text-light mt-1" id="cardIndustryPreview" style="font-size:11px; background:rgba(255,255,255,0.15) !important;">
                                IT Services
                            </span>
                        </div>
                    </div>

                    <!-- META INFO -->
                    <div class="border-top border-secondary pt-3 mt-3" style="border-color: rgba(255,255,255,0.1) !important;">
                        <div class="d-flex align-items-center gap-2 mb-2 text-white-50" style="font-size:12.5px;">
                            <i class="ri-mail-line text-primary"></i>
                            <span class="text-truncate text-light" id="cardEmailPreview">admin@company.com</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2 text-white-50" style="font-size:12.5px;">
                            <i class="ri-phone-line text-success"></i>
                            <span class="text-light" id="cardMobilePreview">+91 00000 00000</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-white-50" style="font-size:12.5px;">
                            <i class="ri-global-line text-info"></i>
                            <span class="text-truncate text-light" id="cardWebsitePreview">https://example.com</span>
                        </div>
                    </div>

                    <!-- OWNER PREVIEW -->
                    <div class="mt-3 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
                        <div class="d-flex align-items-center justify-content-between" style="font-size:12px;">
                            <span class="text-white-50">Workspace Owner:</span>
                            <span class="fw-semibold text-white" id="cardOwnerPreview">Admin Owner</span>
                        </div>
                    </div>
                </div>

                <!-- LOGO UPLOAD CARD -->
                <div class="card workspace-create-card mb-4">
                    <div class="card-body p-3">
                        <label class="form-label fw-semibold text-dark small mb-2 d-flex align-items-center gap-2">
                            <i class="ri-image-add-line text-primary"></i> Company Logo Upload
                        </label>

                        <div class="logo-upload-dropzone" onclick="document.getElementById('companyLogoInput').click()">
                            <i class="ri-upload-cloud-2-line fs-2 text-primary d-block mb-1"></i>
                            <span class="fw-semibold text-dark small d-block">Click to upload company logo</span>
                            <span class="text-muted" style="font-size:11px;">PNG, JPG, WEBP, SVG (Max 5MB)</span>
                        </div>

                        <input type="file" name="image" id="companyLogoInput" class="d-none" accept="image/*">

                        <div id="fileSelectedBox" class="mt-2 d-none align-items-center justify-content-between p-2 rounded bg-light border">
                            <div class="d-flex align-items-center gap-2 text-truncate" style="font-size:12px;">
                                <i class="ri-image-line text-success"></i>
                                <span class="text-truncate fw-medium" id="selectedFileName">logo.png</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" onclick="removeSelectedLogo()">
                                <i class="ri-close-circle-line fs-5"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TENANT FEATURES CHECKLIST -->
                <div class="card workspace-create-card">
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-dark small mb-3 d-flex align-items-center gap-2">
                            <i class="ri-checkbox-multiple-line text-success"></i> Included in Tenant Workspace
                        </h6>
                        <div class="benefit-item">
                            <i class="ri-check-line"></i>
                            <span class="text-muted">Strict Data Isolation (Projects, Tasks, Employees)</span>
                        </div>
                        <div class="benefit-item">
                            <i class="ri-check-line"></i>
                            <span class="text-muted">Dedicated Roles &amp; Granular Permissions</span>
                        </div>
                        <div class="benefit-item">
                            <i class="ri-check-line"></i>
                            <span class="text-muted">Unified Team &amp; Ticket WhatsApp-style Chat Hub</span>
                        </div>
                        <div class="benefit-item">
                            <i class="ri-check-line"></i>
                            <span class="text-muted">Real-Time Performance Leaderboards &amp; Analytics</span>
                        </div>
                        <div class="benefit-item">
                            <i class="ri-check-line"></i>
                            <span class="text-muted">Instant Tenant Switcher for Super Admin</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</form>

@else

{{-- ❌ NO PERMISSION --}}
<div class="container-fluid">
    <div class="alert alert-danger text-center mt-5 p-4 rounded-3 shadow-sm">
        <i class="ri-lock-line fs-1 d-block mb-2"></i>
        <h5 class="fw-bold">Access Denied</h5>
        <p class="mb-0">You do not have permission to register a new company workspace.</p>
    </div>
</div>

@endif

@endsection

@section('script')
<script>
// ==================== LIVE PREVIEW SYNCHRONIZATION ====================
const nameInput       = document.getElementById('companyNameInput');
const emailInput      = document.getElementById('emailInput');
const mobileInput     = document.getElementById('mobileInput');
const websiteInput    = document.getElementById('websiteInput');
const industrySelect  = document.getElementById('industrySelect');
const ownerFnameInput = document.getElementById('ownerFnameInput');
const ownerLnameInput = document.getElementById('ownerLnameInput');
const logoInput       = document.getElementById('companyLogoInput');

// Preview Elements
const cardName        = document.getElementById('cardNamePreview');
const cardEmail       = document.getElementById('cardEmailPreview');
const cardMobile      = document.getElementById('cardMobilePreview');
const cardWebsite     = document.getElementById('cardWebsitePreview');
const cardIndustry    = document.getElementById('cardIndustryPreview');
const cardOwner       = document.getElementById('cardOwnerPreview');
const slugPreview     = document.getElementById('slugPreview');
const avatarInitials  = document.getElementById('avatarInitials');
const avatarImg       = document.getElementById('avatarImg');

function slugify(text) {
    return text.toString().toLowerCase().trim()
        .replace(/\s+/g, '-')           // Replace spaces with -
        .replace(/[^\w\-]+/g, '')       // Remove all non-word chars
        .replace(/\-\-+/g, '-');        // Replace multiple - with single -
}

function updateInitials(name) {
    if (!name) return 'CO';
    const words = name.trim().split(/\s+/);
    if (words.length >= 2) {
        return (words[0][0] + words[1][0]).toUpperCase();
    }
    return name.substring(0, 2).toUpperCase();
}

nameInput?.addEventListener('input', function() {
    const val = this.value.trim();
    cardName.textContent = val || 'Company Name';
    slugPreview.textContent = val ? slugify(val) : 'company-slug';
    avatarInitials.textContent = updateInitials(val);
});

emailInput?.addEventListener('input', function() {
    cardEmail.textContent = this.value.trim() || 'admin@company.com';
});

mobileInput?.addEventListener('input', function() {
    cardMobile.textContent = this.value.trim() ? ('+91 ' + this.value.trim()) : '+91 00000 00000';
});

websiteInput?.addEventListener('input', function() {
    cardWebsite.textContent = this.value.trim() || 'https://example.com';
});

industrySelect?.addEventListener('change', function() {
    cardIndustry.textContent = this.options[this.selectedIndex].text;
});

function updateOwnerPreview() {
    const f = ownerFnameInput?.value.trim() || '';
    const l = ownerLnameInput?.value.trim() || '';
    const full = (f + ' ' + l).trim();
    cardOwner.textContent = full || 'Admin Owner';
}
ownerFnameInput?.addEventListener('input', updateOwnerPreview);
ownerLnameInput?.addEventListener('input', updateOwnerPreview);

// ==================== LOGO PREVIEW & REMOVAL ====================
logoInput?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        document.getElementById('selectedFileName').textContent = file.name;
        document.getElementById('fileSelectedBox').classList.remove('d-none');
        document.getElementById('fileSelectedBox').classList.add('d-flex');

        const reader = new FileReader();
        reader.onload = function(evt) {
            avatarImg.src = evt.target.result;
            avatarImg.style.display = 'block';
            avatarInitials.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

function removeSelectedLogo() {
    logoInput.value = '';
    avatarImg.src = '';
    avatarImg.style.display = 'none';
    avatarInitials.style.display = 'block';
    document.getElementById('fileSelectedBox').classList.add('d-none');
    document.getElementById('fileSelectedBox').classList.remove('d-flex');
}

// ==================== PASSWORD GENERATOR & TOGGLE ====================
function togglePasswordVisibility(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if (!field || !icon) return;

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('ri-eye-line');
        icon.classList.add('ri-eye-off-line');
    } else {
        field.type = 'password';
        icon.classList.remove('ri-eye-off-line');
        icon.classList.add('ri-eye-line');
    }
}

function generateStrongPassword() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$%&*';
    let pwd = '';
    for (let i = 0; i < 10; i++) {
        pwd += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    const pwdInput = document.getElementById('passwordInput');
    pwdInput.value = pwd;
    pwdInput.type = 'text';
    const icon = document.getElementById('pwdToggleIcon');
    if (icon) {
        icon.classList.remove('ri-eye-line');
        icon.classList.add('ri-eye-off-line');
    }

    navigator.clipboard?.writeText(pwd);
    alert('Generated Password: ' + pwd + '\n(Password has also been copied to your clipboard)');
}

// ==================== FORM SUBMIT STATE ====================
document.getElementById('companyRegisterForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Creating Workspace...';
});
</script>
@endsection
