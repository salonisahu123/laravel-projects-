@extends('layouts.master')

@section('title', 'Travel Setup - Employee Self Service')

@section('content')

<style>
.ess-travel-page {
    padding: 10px 0 40px;
}

.ess-breadcrumb {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.ess-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}
.ess-breadcrumb a:hover {
    color: #162d50;
}

.ess-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e2e8f0;
}

.ess-title-box h3 {
    font-size: 20px;
    font-weight: 700;
    color: #162d50;
    margin: 0 0 4px 0;
}
.ess-title-box p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.setup-card-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 24px 28px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

.setup-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 18px;
}

.setting-subheading {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 12px;
}

.radio-group-vertical {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.form-check-custom {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    color: #334155;
    cursor: pointer;
    margin: 0;
    user-select: none;
}
.form-check-custom input[type="radio"] {
    cursor: pointer;
    width: 17px;
    height: 17px;
    margin: 0;
}
.form-check-custom input[type="radio"]:checked {
    background-color: #162d50;
    border-color: #162d50;
}

.btn-brand-primary {
    background-color: #162d50;
    border-color: #162d50;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    padding: 7px 22px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}
.btn-brand-primary:hover {
    background-color: #0e1e36;
    border-color: #0e1e36;
    color: #ffffff;
}
</style>

<div class="ess-travel-page container-fluid px-4">

    <!-- Breadcrumb -->
    <div class="ess-breadcrumb">
        <a href="{{ route('setup') }}"><i class="ri-arrow-left-s-line"></i> Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#ess">Employee Self Service</a>
        <span>/</span>
        <span class="text-dark fw-semibold">Travel</span>
    </div>

    <!-- Header Section -->
    <div class="ess-header">
        <div class="ess-title-box">
            <h3>Travel</h3>
            <p>Configure travel settings for calculation of travel reimbursements</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('setup') }}#ess" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                <i class="ri-arrow-left-line me-1"></i> Back to Setup
            </a>
            <button type="submit" form="travelForm" class="btn-brand-primary btn-sm">
                <i class="ri-save-line"></i> Save Settings
            </button>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ri-checkbox-circle-line fs-18 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="travelForm" method="POST" action="{{ route('setup.ess.travel.update') }}">
        @csrf

        <!-- Travel Calculations Card -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">Travel Calculations</h5>
            
            <div class="setting-subheading">
                Reimbursement Calculation
            </div>

            <div class="radio-group-vertical">
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="reimbursement_calculation" value="calculated_distance" 
                        {{ ($settings->reimbursement_calculation ?? 'calculated_distance') === 'calculated_distance' ? 'checked' : '' }}>
                    <span>Calculated Distance</span>
                </label>

                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="reimbursement_calculation" value="approved_distance" 
                        {{ ($settings->reimbursement_calculation ?? '') === 'approved_distance' ? 'checked' : '' }}>
                    <span>Approved Distance</span>
                </label>
            </div>
        </div>

        <!-- Submit Footer -->
        <div class="d-flex justify-content-end gap-2 mt-3">
            <a href="{{ route('setup') }}#ess" class="btn btn-outline-secondary btn-sm px-4 rounded-pill">
                Cancel
            </a>
            <button type="submit" class="btn-brand-primary btn-sm px-4">
                <i class="ri-save-line"></i> Save Settings
            </button>
        </div>

    </form>

</div>

@endsection
