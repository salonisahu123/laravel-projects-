@extends('layouts.app')

@section('title')
Edit Lead — {{ $lead->name }}
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/lead.css') }}">
<style>
.lead-card {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid #eef2f6;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.2s ease;
}
.lead-hero-container {
    display: flex;
    align-items: center;
    gap: 20px;
}
.lead-hero-avatar {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: #ffffff;
    font-size: 24px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(30, 64, 175, 0.25);
    flex-shrink: 0;
}
.form-section-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.form-section-divider {
    border-top: 1px dashed #e2e8f0;
    margin: 26px 0 20px 0;
}
.form-label-custom {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 5px;
}
.form-control-custom,
.form-select-custom {
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    padding: 9px 13px;
    font-size: 13.5px;
    color: #1e293b;
    background-color: #ffffff;
    transition: all 0.15s ease-in-out;
}
.form-control-custom:focus,
.form-select-custom:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    outline: none;
}
.select2-container--default .select2-selection--single {
    height: 42px !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 8px !important;
    padding: 6px 12px !important;
    display: flex !important;
    align-items: center !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
    right: 10px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #1e293b !important;
    font-size: 13.5px !important;
    line-height: normal !important;
    padding-left: 0 !important;
}
.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
}
.note-editor.note-frame {
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px !important;
    overflow: hidden !important;
}
.note-toolbar {
    background-color: #f8fafc !important;
    border-bottom: 1px solid #e2e8f0 !important;
}
</style>
@endsection

@section('content')

@php
    $initials = strtoupper(mb_substr($lead->name, 0, 2));
@endphp

<div class="container-fluid px-2 px-md-3">

    {{-- ================= HERO HEADER CARD ================= --}}
    <div class="lead-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            
            {{-- Left: Avatar & Lead Info --}}
            <div class="lead-hero-container min-w-0">
                <div class="lead-hero-avatar">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h4 class="mb-0 fw-bold text-dark text-truncate">Edit Lead: {{ $lead->name }}</h4>
                        <span class="badge bg-light text-muted border font-monospace" style="font-size:11px;">#LEAD-{{ str_pad($lead->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <p class="text-muted mb-0 small">
                        <i class="ri-edit-line text-primary me-1"></i>
                        Update lead contact details, pipeline status, owner assignment, and notes.
                    </p>
                </div>
            </div>

            {{-- Right: Navigation Buttons --}}
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('admin-leads.show', $lead->id) }}" class="btn btn-outline-primary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-eye-line"></i> View Details
                </a>
                <a href="{{ route('admin-leads.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-pill shadow-sm bg-white d-inline-flex align-items-center gap-2 fw-semibold" style="font-size:13px;">
                    <i class="ri-arrow-left-line"></i> All Leads
                </a>
            </div>

        </div>
    </div>

    {{-- Error Banner --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-danger-subtle shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="ri-error-warning-fill fs-5 text-danger"></i>
                <strong class="text-danger">Please fix the following validation errors:</strong>
            </div>
            <ul class="mb-0 ps-4 small text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ================= MAIN EDIT FORM ================= --}}
    <div class="lead-card p-4 p-md-4 mb-4">
        <form action="{{ route('admin-leads.update', $lead->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- ================= SECTION 1: LEAD PROFILE & CONTACT ================= --}}
            <div class="form-section-title">
                <i class="ri-user-smile-line text-primary fs-5"></i> 1. Lead Profile &amp; Contact
            </div>

            <div class="row g-3">
                <!-- Lead Type -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-user-settings-line text-primary"></i> Lead Type <span class="text-danger">*</span>
                    </label>
                    <select class="form-select form-select-custom @error('lead_type') is-invalid @enderror" id="lead_type" name="lead_type" required>
                        <option value="">Select Type</option>
                        <option value="individual" {{ old('lead_type', $lead->lead_type) == 'individual' ? 'selected' : '' }}>Individual</option>
                        <option value="organizational" {{ old('lead_type', $lead->lead_type) == 'organizational' ? 'selected' : '' }}>Organizational</option>
                    </select>
                    @error('lead_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Company Name (Conditional) -->
                <div class="col-md-4" id="company_name_group" style="{{ old('lead_type', $lead->lead_type) == 'organizational' ? '' : 'display: none;' }}">
                    <label class="form-label-custom">
                        <i class="ri-building-line text-primary"></i> Company Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control form-control-custom @error('company_name') is-invalid @enderror" name="company_name" id="company_name" value="{{ old('company_name', $lead->company_name) }}" placeholder="e.g. Acme Corporation">
                    @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Lead Person Name -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-user-line text-primary"></i> Lead Person Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control form-control-custom @error('name') is-invalid @enderror" name="name" value="{{ old('name', $lead->name) }}" required placeholder="e.g. John Doe">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Phone -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-phone-line text-success"></i> Phone Number <span class="text-danger">*</span>
                    </label>
                    <input type="text" maxlength="10" class="form-control form-control-custom @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $lead->phone) }}" required placeholder="10-digit mobile number">
                    <div class="form-text text-muted" style="font-size:11px;">Enter a 10-digit phone/mobile number.</div>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Website -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-global-line text-primary"></i> Website URL
                    </label>
                    <input type="text" class="form-control form-control-custom @error('website') is-invalid @enderror" name="website" value="{{ old('website', $lead->website) }}" placeholder="https://example.com">
                    @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 2: PIPELINE & ASSIGNMENT ================= --}}
            <div class="form-section-title">
                <i class="ri-git-branch-line text-primary fs-5"></i> 2. Pipeline, Owner &amp; Classification
            </div>

            <div class="row g-3">
                <!-- Status -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-focus-3-line text-danger"></i> Lead Status <span class="text-danger">*</span>
                    </label>
                    <select class="form-select select2 @error('lead_status_id') is-invalid @enderror" name="lead_status_id" required>
                        <option value="">Select Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}" {{ old('lead_status_id', $lead->lead_status_id) == $status->id ? 'selected' : '' }}>
                                {{ $status->status_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('lead_status_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Owner -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-shield-user-line text-primary"></i> Assigned Owner <span class="text-danger">*</span>
                    </label>
                    <select class="form-select select2 @error('lead_owner_id') is-invalid @enderror" name="lead_owner_id" required>
                        <option value="">Select Owner</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('lead_owner_id', $lead->lead_owner_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('lead_owner_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Source -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-share-forward-line text-info"></i> Lead Source <span class="text-danger">*</span>
                    </label>
                    <select class="form-select select2 @error('lead_source_id') is-invalid @enderror" name="lead_source_id" required>
                        <option value="">Select Source</option>
                        @foreach($sources as $source)
                            <option value="{{ $source->id }}" {{ old('lead_source_id', $lead->lead_source_id) == $source->id ? 'selected' : '' }}>
                                {{ $source->source_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('lead_source_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Label / Priority -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label-custom">
                        <i class="ri-price-tag-3-line text-warning"></i> Label / Priority <span class="text-danger">*</span>
                    </label>
                    <select class="form-select select2 @error('label_id') is-invalid @enderror" name="label_id" required>
                        <option value="">Select Label</option>
                        @foreach($labels as $label)
                            <option value="{{ $label->id }}" {{ old('label_id', $lead->label_id) == $label->id ? 'selected' : '' }}>
                                {{ $label->label_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('label_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 3: LOCATION & ADDRESS ================= --}}
            <div class="form-section-title">
                <i class="ri-map-pin-2-line text-primary fs-5"></i> 3. Location &amp; Complete Address
            </div>

            <div class="row g-3">
                <!-- Address -->
                <div class="col-12">
                    <label class="form-label-custom">
                        <i class="ri-home-4-line text-secondary"></i> Street Address <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control form-control-custom @error('address') is-invalid @enderror" name="address" rows="2" required placeholder="Enter street, house/flat no., locality...">{{ old('address', $lead->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- State -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-map-2-line text-secondary"></i> State <span class="text-danger">*</span>
                    </label>
                    <select class="form-select select2 @error('state') is-invalid @enderror" id="state_select" name="state" required>
                        <option value="">Select State</option>
                        @if(isset($statesData['states']))
                            @foreach($statesData['states'] as $state)
                                <option value="{{ $state['state'] }}" {{ old('state', $lead->state) == $state['state'] ? 'selected' : '' }}>
                                    {{ $state['state'] }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- District -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-map-pin-line text-secondary"></i> District <span class="text-danger">*</span>
                    </label>
                    <select class="form-select select2 @error('district') is-invalid @enderror" id="district_select" name="district" required>
                        <option value="">Select District</option>
                        @if($lead->district)
                            <option value="{{ $lead->district }}" selected>{{ $lead->district }}</option>
                        @endif
                    </select>
                    @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Country -->
                <div class="col-md-4">
                    <label class="form-label-custom">
                        <i class="ri-flag-line text-secondary"></i> Country <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control form-control-custom bg-light" name="country" value="{{ old('country', $lead->country ?: 'India') }}" readonly required>
                    @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-section-divider"></div>

            {{-- ================= SECTION 4: DESCRIPTION & NOTES ================= --}}
            <div class="form-section-title">
                <i class="ri-file-text-line text-primary fs-5"></i> 4. Lead Description &amp; Detailed Notes
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label-custom">
                        <i class="ri-edit-2-line text-secondary"></i> Notes / Requirements / Client Background
                    </label>
                    <textarea id="description" class="form-control @error('description') is-invalid @enderror" name="description">{{ old('description', $lead->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- ================= FORM ACTIONS ================= --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-4 pt-3 border-top">
                <a href="{{ route('admin-leads.show', $lead->id) }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-semibold d-inline-flex align-items-center gap-2" style="font-size:13.5px;">
                    <i class="ri-close-line"></i> Cancel
                </a>
                <div class="d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-semibold d-inline-flex align-items-center gap-2" style="font-size:13.5px;">
                        <i class="ri-check-line"></i> Update Lead
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@endsection

@section('script')
<script>
    window.statesData = @json($statesData['states'] ?? []);
    window.oldState = "{{ old('state', $lead->state) }}";
    window.oldDistrict = "{{ old('district', $lead->district) }}";
</script>
<script src="{{ asset('assets/js/lead.js') }}"></script>
@endsection
