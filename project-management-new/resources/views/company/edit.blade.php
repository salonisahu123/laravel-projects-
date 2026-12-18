@extends('layouts.app')

@section('title', 'Edit Company - ' . $company->name)

@section('css')
<style>
    .workspace-edit-card {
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
    .company-edit-logo-preview {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        object-fit: cover;
    }
</style>
@endsection

@section('content')

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
$canEditCompany = Auth::user()->is_admin == 'ADM' || ($permission && $permission->company_edit == 2);
@endphp

@if($canEditCompany)

<!-- HERO HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="p-2 rounded-3 bg-warning-subtle text-warning fs-3 d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                    <i class="ri-pencil-line"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="mb-0 fw-bold text-dark">Edit Company Workspace</h4>
                        <span class="badge bg-primary text-white font-monospace">{{ $company->company_code }}</span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Update workspace details, contact info, branding, or password for <strong>{{ $company->name }}</strong>.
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

<form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- 1. BRAND & IDENTITY --}}
            <div class="card workspace-edit-card mb-4">
                <div class="card-body p-4">
                    <div class="form-section-title">
                        <i class="ri-building-4-line text-primary fs-5"></i> 1. Company Brand &amp; Identity
                    </div>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark small mb-1">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control form-control-custom @error('company_name') is-invalid @enderror"
                                   value="{{ old('company_name', $company->name) }}" required>
                            @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">Tenant Code (Permanent)</label>
                            <input type="text" class="form-control form-control-custom bg-light font-monospace text-primary fw-bold"
                                   value="{{ $company->company_code }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Industry</label>
                            <input type="text" name="industry" class="form-control form-control-custom"
                                   value="{{ old('industry', $company->industry) }}" placeholder="e.g. IT Services, Digital Marketing">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Website</label>
                            <input type="text" name="website" class="form-control form-control-custom"
                                   value="{{ old('website', $company->website) }}" placeholder="https://example.com">
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. OWNER & ACCESS --}}
            <div class="card workspace-edit-card mb-4">
                <div class="card-body p-4">
                    <div class="form-section-title">
                        <i class="ri-user-star-line text-warning fs-5"></i> 2. Owner &amp; Contact Information
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">Owner First Name</label>
                            <input type="text" name="owner_fname" class="form-control form-control-custom"
                                   value="{{ old('owner_fname', $company->owner_fname) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">Middle Name</label>
                            <input type="text" name="owner_mname" class="form-control form-control-custom"
                                   value="{{ old('owner_mname', $company->owner_mname) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-1">Last Name</label>
                            <input type="text" name="owner_lname" class="form-control form-control-custom"
                                   value="{{ old('owner_lname', $company->owner_lname) }}">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Official Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror"
                                   value="{{ old('email', $company->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small mb-1">Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="mobile_no" class="form-control form-control-custom @error('mobile_no') is-invalid @enderror"
                                   value="{{ old('mobile_no', $company->mobile_no) }}" maxlength="10" required>
                            @error('mobile_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark small mb-1">New Password <small class="text-muted">(Leave empty to keep existing password)</small></label>
                            <div class="input-group">
                                <input type="password" name="password" id="editPasswordInput" class="form-control form-control-custom" placeholder="Enter new password to change">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleEditPwd()">
                                    <i class="ri-eye-line" id="editPwdIcon"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. ADDRESS & BIO --}}
            <div class="card workspace-edit-card mb-4">
                <div class="card-body p-4">
                    <div class="form-section-title">
                        <i class="ri-map-pin-line text-info fs-5"></i> 3. Address &amp; Description
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark small mb-1">Office Address</label>
                            <input type="text" name="address" class="form-control form-control-custom"
                                   value="{{ old('address', $company->address) }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark small mb-1">Company Bio / Description</label>
                            <textarea name="bio" rows="2" class="form-control form-control-custom">{{ old('bio', $company->bio) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-3 mb-5">
                <a href="{{ route('companies.index') }}" class="btn btn-light px-4 py-2 rounded-pill fw-semibold">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow d-flex align-items-center gap-2">
                    <i class="ri-check-line fs-5"></i> Update Company Workspace
                </button>
            </div>

        </div>

        <div class="col-lg-4">
            <div class="card workspace-edit-card mb-4">
                <div class="card-body p-4 text-center">
                    <label class="form-label fw-semibold text-dark small mb-3 d-block text-start">Company Logo</label>

                    <div class="mb-3">
                        @if($company->image && file_exists(public_path('uploads/company/' . $company->image)))
                            <img src="{{ asset('uploads/company/' . $company->image) }}" alt="Current Logo" class="company-edit-logo-preview" id="currentLogoPreview">
                        @else
                            <div class="company-edit-logo-preview d-flex align-items-center justify-content-center bg-primary-subtle text-primary fw-bold fs-3 mx-auto" id="placeholderPreview">
                                {{ strtoupper(substr($company->name, 0, 2)) }}
                            </div>
                        @endif
                        <img id="newLogoPreview" class="company-edit-logo-preview mt-2" style="display:none;">
                    </div>

                    <input type="file" name="image" id="editLogoInput" class="form-control form-control-sm" accept="image/*">
                    <small class="text-muted d-block mt-1">Upload to replace current logo (PNG, JPG, WEBP)</small>
                </div>
            </div>

            <div class="card workspace-edit-card">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark small mb-2 d-flex align-items-center gap-2">
                        <i class="ri-information-line text-primary"></i> Workspace Info
                    </h6>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li class="mb-2"><strong>ID:</strong> {{ $company->id }}</li>
                        <li class="mb-2"><strong>Created:</strong> {{ optional($company->created_at)->format('d M Y') }}</li>
                        <li class="mb-2"><strong>Role:</strong> {{ optional($company->role)->role_name ?? 'Company' }}</li>
                        <li><strong>Status:</strong> <span class="badge bg-success-subtle text-success">Active Workspace</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</form>

@else

<div class="container-fluid">
    <div class="alert alert-danger text-center mt-5 p-4 rounded-3 shadow-sm">
        <i class="ri-lock-line fs-1 d-block mb-2"></i>
        <h5 class="fw-bold">Access Denied</h5>
        <p class="mb-0">You do not have permission to edit this company workspace.</p>
    </div>
</div>

@endif

@endsection

@section('script')
<script>
document.getElementById('editLogoInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(evt) {
            const preview = document.getElementById('newLogoPreview');
            preview.src = evt.target.result;
            preview.style.display = 'inline-block';
            const curr = document.getElementById('currentLogoPreview');
            if (curr) curr.style.display = 'none';
            const ph = document.getElementById('placeholderPreview');
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

function toggleEditPwd() {
    const field = document.getElementById('editPasswordInput');
    const icon = document.getElementById('editPwdIcon');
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
</script>
@endsection
