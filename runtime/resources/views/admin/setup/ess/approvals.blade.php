@extends('layouts.master')

@section('title', 'Approvals Setup - Employee Self Service')

@section('content')

<style>
.approvals-page {
    padding: 10px 0 30px;
}

.approvals-breadcrumb {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.approvals-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}
.approvals-breadcrumb a:hover {
    color: #162d50;
}

.approvals-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e2e8f0;
}

.approvals-title-box h3 {
    font-size: 20px;
    font-weight: 700;
    color: #162d50;
    margin: 0 0 4px 0;
}
.approvals-title-box p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.setup-card-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px 24px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

.setup-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.setup-card-subtitle {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 16px;
    line-height: 1.5;
}

.radio-group-vertical {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.form-check-custom {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    color: #334155;
    cursor: pointer;
    margin: 0;
}
.form-check-custom input[type="radio"],
.form-check-custom input[type="checkbox"] {
    cursor: pointer;
}

.inline-setting-row {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    color: #334155;
    margin-top: 14px;
}
.inline-setting-row input {
    width: 75px;
    text-align: center;
}

.info-banner-blue {
    background-color: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 13px;
    color: #0369a1;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 16px;
}

/* Approvals Table */
.approvals-table {
    width: 100%;
    margin-bottom: 0;
    font-size: 13px;
}
.approvals-table th {
    background-color: #f8fafc;
    color: #475569;
    font-weight: 600;
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e2e8f0;
    padding: 12px 14px;
    vertical-align: middle;
}
.approvals-table td {
    padding: 10px 14px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
}
.approvals-table tr:hover td {
    background-color: #fbfcfe;
}

.approvals-table .form-select-sm {
    font-size: 12.5px;
    border-color: #d1d5db;
    border-radius: 6px;
    padding: 5px 28px 5px 10px;
}

.approvals-table .form-control-sm {
    font-size: 12.5px;
    border-color: #d1d5db;
    border-radius: 6px;
    text-align: center;
}
</style>

<div class="approvals-page">

    <!-- Breadcrumb -->
    <div class="approvals-breadcrumb">
        <a href="{{ route('setup') }}">Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#ess">Employee Self Service</a>
        <span>/</span>
        <span class="text-dark fw-medium">Approvals</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ri-check-line fs-18 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Header Section -->
    <div class="approvals-header">
        <div class="approvals-title-box">
            <h3>Approvals</h3>
            <p>Configure approval authority and workflow for different type of requests</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('setup') }}#ess" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                <i class="ri-arrow-left-line me-1"></i> Back to Setup
            </a>
            <button type="submit" form="approvalsForm" class="btn btn-primary btn-sm px-4 rounded-pill fw-semibold">
                <i class="ri-save-line me-1"></i> Save Settings
            </button>
        </div>
    </div>

    <form id="approvalsForm" method="POST" action="{{ route('setup.ess.approvals.update') }}">
        @csrf

        <!-- 1. Leave Requests -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">
                <i class="ri-calendar-event-line text-primary"></i> Leave Requests
            </h5>
            <div class="radio-group-vertical">
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="leave_approval_type" value="send_to_manager" 
                        {{ $settings->leave_approval_type === 'send_to_manager' ? 'checked' : '' }}>
                    <span>Send only to Manager for approval</span>
                </label>
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="leave_approval_type" value="send_to_both_anyone" 
                        {{ $settings->leave_approval_type === 'send_to_both_anyone' ? 'checked' : '' }}>
                    <span>Send to both Manager and HR Manager (Anyone can approve)</span>
                </label>
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="leave_approval_type" value="send_to_manager_then_hr" 
                        {{ $settings->leave_approval_type === 'send_to_manager_then_hr' ? 'checked' : '' }}>
                    <span>First send to Manager and then to HR Manager (both approvals required)</span>
                </label>
            </div>
        </div>

        <!-- 2. Missed Punch Requests -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">
                <i class="ri-time-line text-primary"></i> Missed Punch Requests
            </h5>
            <div class="radio-group-vertical">
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="missed_punch_approver" value="disabled" 
                        {{ $settings->missed_punch_approver === 'disabled' ? 'checked' : '' }}>
                    <span>Disabled</span>
                </label>
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="missed_punch_approver" value="reporting_manager" 
                        {{ $settings->missed_punch_approver === 'reporting_manager' ? 'checked' : '' }}>
                    <span>Reporting Manager</span>
                </label>
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="missed_punch_approver" value="hr_manager" 
                        {{ $settings->missed_punch_approver === 'hr_manager' ? 'checked' : '' }}>
                    <span>HR Manager</span>
                </label>
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="missed_punch_approver" value="dept_heads" 
                        {{ $settings->missed_punch_approver === 'dept_heads' ? 'checked' : '' }}>
                    <span>Department Heads</span>
                </label>
                <label class="form-check-custom">
                    <input class="form-check-input" type="radio" name="missed_punch_approver" value="location_heads" 
                        {{ $settings->missed_punch_approver === 'location_heads' ? 'checked' : '' }}>
                    <span>Location Heads</span>
                </label>
            </div>

            <div class="inline-setting-row">
                <span>Allow missed punch for up to</span>
                <input type="number" name="missed_punch_past_days" class="form-control form-control-sm" 
                    value="{{ $settings->missed_punch_past_days ?? 30 }}" min="1" max="365">
                <span>day(s) in past</span>
            </div>
        </div>

        <!-- 3. Time Relaxation Monthly Limits -->
        <div class="setup-card-box">
            <h5 class="setup-card-title">
                <i class="ri-timer-flash-line text-primary"></i> Time Relaxation Monthly Limits
            </h5>
            <div class="row g-3">
                <div class="col-auto d-flex align-items-center gap-2">
                    <input type="number" name="time_relaxation_requests_limit" class="form-control form-control-sm text-center" 
                        style="width: 75px;" value="{{ $settings->time_relaxation_requests_limit ?? 3 }}" min="0">
                    <span class="fs-13 text-muted">requests per person</span>
                    <i class="ri-information-line text-muted fs-15" title="Maximum relaxation requests allowed per employee per month"></i>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-auto d-flex align-items-center gap-2">
                    <input type="number" name="time_relaxation_hours_limit" class="form-control form-control-sm text-center" 
                        style="width: 75px;" value="{{ $settings->time_relaxation_hours_limit ?? 10 }}" min="0">
                    <span class="fs-13 text-muted">hours per person</span>
                    <i class="ri-information-line text-muted fs-15" title="Maximum relaxation hours allowed per employee per month"></i>
                </div>
            </div>

            <div class="info-banner-blue">
                <i class="ri-information-fill fs-18 flex-shrink-0"></i>
                <span>Time relaxation punch can be enabled/disabled individually for each employee using employee permissions page.</span>
            </div>
        </div>

        <!-- 4. Request Approval Settings Table -->
        <div class="setup-card-box">
            <h5 class="setup-card-title mb-1">
                <i class="ri-list-check-2 text-primary"></i> Request Approval Settings
            </h5>
            <p class="setup-card-subtitle">
                Set approvers for different types of requests. If no approvers are selected, requests can still be submitted and can be approved or rejected from HR Portal (HR Management > Requests).
            </p>

            <div class="table-responsive border rounded-3">
                <table class="table approvals-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 80px;" class="text-center">Enabled</th>
                            <th>Request Type</th>
                            <th style="width: 220px;">Level 1 Approver</th>
                            <th style="width: 220px;">Level 2 Approver</th>
                            <th style="width: 220px;">Level 3 Approver</th>
                            <th style="width: 120px;" class="text-center">
                                Approvals <i class="ri-information-line text-muted" title="Number of approvals required"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($settings->request_approval_settings ?? [] as $index => $row)
                            <tr>
                                <td class="text-center">
                                    <input type="hidden" name="requests[{{ $index }}][request_type]" value="{{ $row['request_type'] }}">
                                    <div class="form-check form-switch d-inline-block m-0">
                                        <input class="form-check-input" type="checkbox" name="requests[{{ $index }}][enabled]" value="1" 
                                            {{ !empty($row['enabled']) ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="fw-semibold text-dark">
                                    {{ $row['request_type'] }}
                                </td>
                                <td>
                                    <select name="requests[{{ $index }}][level_1]" class="form-select form-select-sm">
                                        @foreach($approverOptions as $val => $label)
                                            <option value="{{ $val }}" {{ ($row['level_1'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="requests[{{ $index }}][level_2]" class="form-select form-select-sm">
                                        @foreach($approverOptions as $val => $label)
                                            <option value="{{ $val }}" {{ ($row['level_2'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="requests[{{ $index }}][level_3]" class="form-select form-select-sm">
                                        @foreach($approverOptions as $val => $label)
                                            <option value="{{ $val }}" {{ ($row['level_3'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="text-center">
                                    <input type="number" name="requests[{{ $index }}][approvals]" class="form-control form-control-sm mx-auto" 
                                        style="width: 65px;" value="{{ $row['approvals'] ?? 1 }}" min="1" max="3">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Submit Footer -->
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('setup') }}#ess" class="btn btn-outline-secondary btn-sm px-4 rounded-pill">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill fw-semibold">
                <i class="ri-save-line me-1"></i> Save Settings
            </button>
        </div>

    </form>

</div>

@endsection
