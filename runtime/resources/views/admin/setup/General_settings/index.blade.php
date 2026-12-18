@extends('layouts.master')

@section('title')
General Settings
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('/assets/admin/css/business.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<style>
.btn-primary-custom {
    background-color: #1A56DB;
    border-color: #1A56DB;
    color: white;
}
.btn-primary-custom:hover {
    background-color: #1e4baf;
    border-color: #1e4baf;
    color: white;
}
.form-label {
    font-weight: 500;
}
</style>
@endsection

@section('content')

<div class="helpdesk-header">
    <div class="breadcrumb-section">
        <span>Setup</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>Master Setup</span>
        <i class="ri-arrow-right-s-line"></i>
        <span>General Settings</span>
    </div>

    <div class="header-content mb-4">
        <div class="header-left">
            <h4>General Settings</h4>
            <p class="text-muted mb-0">General options and configuration settings</p>
        </div>
        <button class="btn btn-success d-flex align-items-center gap-1" style="background-color: #10B981; border-color: #10B981;">
            <i class="ri-question-line"></i> Read Help
        </button>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="general-settings-container mt-4">

    <!-- Business Bank Details -->
    <div class="row mb-5 pb-3 border-bottom">
        <div class="col-md-4 pe-4">
            <h6 class="fw-bold text-dark mb-2">Business Bank Details</h6>
            <p class="text-muted fs-13">These details are used when generating Bank Reports for Salary Transfer</p>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 8px;">
                <div class="card-body p-4">
                    <form action="{{ route('general-settings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="bank_details">
                        
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">Bank Name</label>
                            <div class="col-sm-9">
                                <input type="text" name="bank_name" class="form-control form-control-sm" value="{{ old('bank_name', $setting->bank_name ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">Bank Branch</label>
                            <div class="col-sm-9">
                                <input type="text" name="bank_branch" class="form-control form-control-sm" value="{{ old('bank_branch', $setting->bank_branch ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">Bank IFSC</label>
                            <div class="col-sm-9">
                                <input type="text" name="bank_ifsc" class="form-control form-control-sm" value="{{ old('bank_ifsc', $setting->bank_ifsc ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">Bank Account No.</label>
                            <div class="col-sm-9">
                                <input type="text" name="bank_account_no" class="form-control form-control-sm" value="{{ old('bank_account_no', $setting->bank_account_no ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-4 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">Corporate Id</label>
                            <div class="col-sm-9">
                                <input type="text" name="corporate_id" class="form-control form-control-sm" value="{{ old('corporate_id', $setting->corporate_id ?? '') }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom px-4 py-2 fw-medium rounded d-inline-flex align-items-center gap-1">
                            <i class="ri-save-3-line"></i> Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statutory Information -->
    <div class="row mb-5 pb-3 border-bottom">
        <div class="col-md-4 pe-4">
            <h6 class="fw-bold text-dark mb-2">Statutory Information</h6>
            <p class="text-muted fs-13">PAN and TAN values are used in Income Tax related reports like FORM-16. Rest of the details are for your record purpose only.</p>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 8px;">
                <div class="card-body p-4">
                    <form action="{{ route('general-settings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="statutory_info">
                        
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">PAN</label>
                            <div class="col-sm-9">
                                <input type="text" name="pan" class="form-control form-control-sm" value="{{ old('pan', $setting->pan ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">TAN</label>
                            <div class="col-sm-9">
                                <input type="text" name="tan" class="form-control form-control-sm" value="{{ old('tan', $setting->tan ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">GSTIN</label>
                            <div class="col-sm-9">
                                <input type="text" name="gstin" class="form-control form-control-sm" value="{{ old('gstin', $setting->gstin ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">ESI Registration</label>
                            <div class="col-sm-9">
                                <input type="text" name="esi_registration" class="form-control form-control-sm" value="{{ old('esi_registration', $setting->esi_registration ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">PF Registration</label>
                            <div class="col-sm-9">
                                <input type="text" name="pf_registration" class="form-control form-control-sm" value="{{ old('pf_registration', $setting->pf_registration ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">Shop Act Registration</label>
                            <div class="col-sm-9">
                                <input type="text" name="shop_act_registration" class="form-control form-control-sm" value="{{ old('shop_act_registration', $setting->shop_act_registration ?? '') }}">
                            </div>
                        </div>
                        <div class="row mb-4 align-items-center">
                            <label class="col-sm-3 col-form-label text-muted fs-13">Labour Act Registration</label>
                            <div class="col-sm-9">
                                <input type="text" name="labour_act_registration" class="form-control form-control-sm" value="{{ old('labour_act_registration', $setting->labour_act_registration ?? '') }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom px-4 py-2 fw-medium rounded d-inline-flex align-items-center gap-1">
                            <i class="ri-save-3-line"></i> Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Lifecycle Options -->
    <div class="row mb-5 pb-3 border-bottom">
        <div class="col-md-4 pe-4">
            <h6 class="fw-bold text-dark mb-2">Employee Lifecycle Options</h6>
            <p class="text-muted fs-13">These options are used to customize employee lifecycle events</p>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 8px;">
                <div class="card-body p-4">
                    <form action="{{ route('general-settings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="lifecycle_options">
                        
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label text-muted fs-13">Default Probation Period</label>
                            <div class="col-sm-4">
                                <div class="input-group input-group-sm">
                                    <input type="number" name="default_probation_period" class="form-control" value="{{ old('default_probation_period', $setting->default_probation_period ?? 90) }}">
                                    <span class="input-group-text bg-light text-muted">days</span>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-4 align-items-center">
                            <label class="col-sm-4 col-form-label text-muted fs-13">Default Notice Period</label>
                            <div class="col-sm-4">
                                <div class="input-group input-group-sm">
                                    <input type="number" name="default_notice_period" class="form-control" value="{{ old('default_notice_period', $setting->default_notice_period ?? 30) }}">
                                    <span class="input-group-text bg-light text-muted">days</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <label class="col-sm-4 col-form-label text-muted fs-13">Employee Confirmation</label>
                            <div class="col-sm-8 d-flex flex-column gap-2 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="auto_confirm" id="auto_confirm" value="1" {{ (old('auto_confirm') ?? ($setting->auto_confirm ?? false)) ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark fs-13" for="auto_confirm">Auto Confirm</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notify_employee" id="notify_employee" value="1" {{ (old('notify_employee') ?? ($setting->notify_employee ?? false)) ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark fs-13" for="notify_employee">Notify Employee <i class="ri-information-line text-muted"></i></label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notify_manager" id="notify_manager" value="1" {{ (old('notify_manager') ?? ($setting->notify_manager ?? false)) ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark fs-13" for="notify_manager">Notify Manager <i class="ri-information-line text-muted"></i></label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label class="col-sm-4 col-form-label text-muted fs-13">Confirmation Letter Template <i class="ri-information-line text-muted"></i></label>
                            <div class="col-sm-8">
                                <select name="confirmation_letter_template" class="form-select form-select-sm">
                                    <option value="">- Select -</option>
                                    @foreach($letterTemplates as $template)
                                        <option value="{{ $template->id }}" {{ ($setting->confirmation_letter_template ?? '') == $template->id ? 'selected' : '' }}>
                                            {{ $template->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom px-4 py-2 fw-medium rounded d-inline-flex align-items-center gap-1">
                            <i class="ri-save-3-line"></i> Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Additional Info -->
    <div class="row mb-5 pb-3">
        <div class="col-md-4 pe-4">
            <h6 class="fw-bold text-dark mb-2">Employee Additional Info</h6>
            <p class="text-muted fs-13">Use these fields to store custom employee information. Open employee record, and go to Additional Info tab to see/use these fields.</p>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 8px;">
                <div class="card-body p-4">
                    <form action="{{ route('general-settings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="additional_info">
                        
                        @php
                            $customFields = $setting->additional_info_fields ?? [];
                        @endphp

                        @for($i = 1; $i <= 10; $i++)
                            @php
                                $field = $customFields[$i-1] ?? null;
                                $name = $field['name'] ?? '';
                                $label = $field['label'] ?? '';
                            @endphp
                            <div class="row mb-3 align-items-center">
                                <label class="col-sm-2 col-form-label text-muted fs-13">Field {{ $i }}</label>
                                <div class="col-sm-5">
                                    <input type="text" name="custom_field_{{ $i }}_name" class="form-control form-control-sm" placeholder="Field Name" value="{{ old('custom_field_'.$i.'_name', $name) }}">
                                </div>
                                <div class="col-sm-5">
                                    <input type="text" name="custom_field_{{ $i }}_label" class="form-control form-control-sm" placeholder="Information Label" value="{{ old('custom_field_'.$i.'_label', $label) }}">
                                </div>
                            </div>
                        @endfor

                        <button type="submit" class="btn btn-primary-custom px-4 py-2 mt-2 fw-medium rounded d-inline-flex align-items-center gap-1">
                            <i class="ri-save-3-line"></i> Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection