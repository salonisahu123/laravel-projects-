@extends('layouts.master')

@section('title', 'Permissions - Employee Self Service')

@section('content')

<style>
.ess-permissions-page {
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
    padding: 22px 26px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

.setup-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 18px;
}

/* Custom styled switch matching the screenshot */
.toggle-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.toggle-row:last-child {
    margin-bottom: 0;
}

.custom-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 22px;
    margin: 0;
    flex-shrink: 0;
}
.custom-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.custom-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.25s;
    border-radius: 22px;
}
.custom-slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.25s;
    border-radius: 50%;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}
.custom-switch input:checked + .custom-slider {
    background-color: #162d50;
}
.custom-switch input:checked + .custom-slider:before {
    transform: translateX(22px);
}

.toggle-label {
    font-size: 13.5px;
    font-weight: 500;
    color: #334155;
    cursor: pointer;
    margin: 0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    user-select: none;
}

.info-callout {
    background-color: #e0f2fe;
    color: #0369a1;
    border-radius: 6px;
    padding: 10px 16px;
    font-size: 13px;
    margin-top: 14px;
    margin-bottom: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-tooltip-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background-color: #94a3b8;
    color: #ffffff;
    font-size: 10px;
    font-weight: bold;
    font-style: normal;
    cursor: help;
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

<div class="ess-permissions-page container-fluid px-4">

    <!-- Breadcrumb -->
    <div class="ess-breadcrumb">
        <a href="{{ route('setup') }}"><i class="ri-arrow-left-s-line"></i> Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#ess">Employee Self Service</a>
        <span>/</span>
        <span class="text-dark fw-semibold">Permissions</span>
    </div>

    <!-- Header Section -->
    <div class="ess-header">
        <div class="ess-title-box">
            <h3>Permissions</h3>
            <p>Configure options for Workman app</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('setup') }}#ess" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                <i class="ri-arrow-left-line me-1"></i> Back to Setup
            </a>
            <button type="submit" form="permissionsForm" class="btn-brand-primary btn-sm">
                <i class="ri-save-line"></i> Save Changes
            </button>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ri-checkbox-circle-line fs-18 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="permissionsForm" method="POST" action="{{ route('setup.ess.permissions.update') }}">
        @csrf

        <!-- 1. Geo Tagging/Geo-Fencing QR Punch -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">Geo Tagging/Geo-Fencing QR Punch</h5>
            <div class="toggle-row">
                <label class="custom-switch">
                    <input type="checkbox" name="geo_tagging_enabled" value="1" id="geoTagging" 
                        {{ $settings->geo_tagging_enabled ? 'checked' : '' }}>
                    <span class="custom-slider"></span>
                </label>
                <label class="toggle-label" for="geoTagging">
                    Enable
                </label>
            </div>
        </div>

        <!-- 2. Remote Punch -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">Remote Punch</h5>
            
            <div class="toggle-row">
                <label class="custom-switch">
                    <input type="checkbox" name="remote_punch_enabled" value="1" id="remotePunch" 
                        {{ $settings->remote_punch_enabled ? 'checked' : '' }}>
                    <span class="custom-slider"></span>
                </label>
                <label class="toggle-label" for="remotePunch">
                    Enable
                </label>
            </div>

            <div class="toggle-row">
                <label class="custom-switch">
                    <input type="checkbox" name="remote_punch_location_only" value="1" id="remotePunchLocationOnly" 
                        {{ $settings->remote_punch_location_only ? 'checked' : '' }}>
                    <span class="custom-slider"></span>
                </label>
                <label class="toggle-label" for="remotePunchLocationOnly">
                    Allow Punch from employee location only
                    <span class="info-tooltip-icon" title="Restricts punching only to the designated office or site location">i</span>
                </label>
            </div>

            <div class="info-callout">
                <i class="ri-information-fill fs-16"></i>
                <span>Remote Punch can be enabled/disabled individually for each employee using employee permissions page.</span>
            </div>
        </div>

        <!-- 3. Selfie Punch -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">Selfie Punch</h5>

            <div class="toggle-row">
                <label class="custom-switch">
                    <input type="checkbox" name="selfie_punch_enabled" value="1" id="selfiePunch" 
                        {{ $settings->selfie_punch_enabled ? 'checked' : '' }}>
                    <span class="custom-slider"></span>
                </label>
                <label class="toggle-label" for="selfiePunch">
                    Enable
                </label>
            </div>

            <div class="toggle-row">
                <label class="custom-switch">
                    <input type="checkbox" name="selfie_punch_location_only" value="1" id="selfiePunchLocationOnly" 
                        {{ $settings->selfie_punch_location_only ? 'checked' : '' }}>
                    <span class="custom-slider"></span>
                </label>
                <label class="toggle-label" for="selfiePunchLocationOnly">
                    Allow Punch from employee location only
                    <span class="info-tooltip-icon" title="Restricts selfie punches only to the registered location coordinates">i</span>
                </label>
            </div>

            <div class="info-callout">
                <i class="ri-information-fill fs-16"></i>
                <span>Selfie Punch can be enabled/disabled individually for each employee using employee permissions page.</span>
            </div>
        </div>

        <!-- 4. Other Permissions -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">Other Permissions</h5>

            <div class="toggle-row">
                <label class="custom-switch">
                    <input type="checkbox" name="allow_viewing_salary_revisions" value="1" id="allowSalaryRevisions" 
                        {{ $settings->allow_viewing_salary_revisions ? 'checked' : '' }}>
                    <span class="custom-slider"></span>
                </label>
                <label class="toggle-label" for="allowSalaryRevisions">
                    Allow viewing Salary Revisions
                </label>
            </div>
        </div>

        <!-- Bottom Save Bar -->
        <div class="d-flex justify-content-end gap-2 mt-3">
            <a href="{{ route('setup') }}#ess" class="btn btn-outline-secondary btn-sm px-4 rounded-pill">
                Cancel
            </a>
            <button type="submit" class="btn-brand-primary btn-sm px-4">
                <i class="ri-save-line"></i> Save Changes
            </button>
        </div>

    </form>

</div>

@endsection
