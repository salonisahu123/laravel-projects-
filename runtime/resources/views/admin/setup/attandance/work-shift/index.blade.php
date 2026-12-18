@extends('layouts.master')

@section('title')
Work Shifts
@endsection

@section('css')

<link rel="stylesheet" href="{{ asset('/assets/admin/css/business.css') }}">

<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet">

{{-- jQuery loaded in head so it is available when @section('script') runs --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection


@section('content')

<style>
/* Work Shift Page Styling matching Runtime HRMS */
.shift-page {
    padding: 10px 0 40px;
}
.shift-breadcrumb {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.shift-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}
.shift-breadcrumb a:hover {
    color: #162d50;
}
.shift-breadcrumb .current {
    color: #1e293b;
    font-weight: 600;
}

.shift-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
}
.shift-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #162d50;
    margin: 0 0 4px 0;
}
.shift-header p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.btn-top-add-shift {
    background-color: #162d50;
    border: none;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 18px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: background-color 0.15s;
}
.btn-top-add-shift:hover {
    background-color: #0e1e36;
    color: #ffffff;
}

.btn-top-read-help {
    background-color: #00b894;
    border: none;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 18px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: background-color 0.15s;
}
.btn-top-read-help:hover {
    background-color: #00a383;
    color: #ffffff;
}

/* Shift Table */
.shift-card-wrapper {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    overflow: hidden;
}
.table-shift-list {
    margin-bottom: 0;
}
.table-shift-list thead th {
    background-color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: #475569;
    padding: 14px 20px;
    border-bottom: 1px solid #e2e8f0;
}
.table-shift-list tbody td {
    padding: 14px 20px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
}
.table-shift-list tbody tr:last-child td {
    border-bottom: none;
}
.shift-code-badge {
    font-size: 13.5px;
    font-weight: 600;
    color: #1e293b;
}
.shift-name-text {
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
}
.badge-default-pill {
    background-color: #00b894;
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 12px;
    text-transform: capitalize;
}
.shift-timings-text {
    font-size: 12px;
    color: #64748b;
}
.payable-hrs-text {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}

.btn-shift-action-edit {
    background-color: #162d50;
    color: #ffffff;
    border: none;
    border-radius: 20px;
    padding: 4px 14px;
    font-size: 11.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    cursor: pointer;
    transition: background-color 0.15s;
}
.btn-shift-action-edit:hover {
    background-color: #0e1e36;
    color: #ffffff;
}

.btn-shift-action-timerules {
    background-color: #162d50;
    color: #ffffff;
    text-decoration: none;
    border-radius: 20px;
    padding: 4px 14px;
    font-size: 11.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: background-color 0.15s;
}
.btn-shift-action-timerules:hover {
    background-color: #0e1e36;
    color: #ffffff;
}

.btn-shift-action-delete {
    background-color: #f1f5f9;
    color: #dc2626;
    border: 1px solid #fee2e2;
    border-radius: 50%;
    width: 26px;
    height: 26px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.15s;
}
.btn-shift-action-delete:hover {
    background-color: #fee2e2;
    color: #b91c1c;
}

/* FAQ Card */
.faq-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    margin-top: 24px;
}
.faq-header {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 8px;
}
.faq-item {
    border-bottom: 1px solid #f1f5f9;
}
.faq-item:last-child {
    border-bottom: none;
}
.faq-question {
    padding: 12px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    font-weight: 500;
    color: #334155;
    cursor: pointer;
    user-select: none;
    transition: color 0.15s;
}
.faq-question:hover {
    color: #162d50;
}
.faq-icon {
    font-size: 15px;
    color: #64748b;
    transition: transform 0.2s ease;
}
.faq-question:not(.collapsed) .faq-icon {
    transform: rotate(45deg);
    color: #162d50;
}
.faq-answer {
    padding: 0 0 12px;
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.5;
}

.modal-footer .btn-primary {
    background-color: #162d50 !important;
    border-color: #162d50 !important;
    color: #ffffff !important;
}
.modal-footer .btn-primary:hover {
    background-color: #0e1e36 !important;
    border-color: #0e1e36 !important;
}
</style>

<div class="shift-page container-fluid px-4">

    <!-- Breadcrumb -->
    <div class="shift-breadcrumb">
        <a href="{{ route('setup') }}"><i class="ri-arrow-left-s-line"></i> Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#attendance">Attendance &amp; Leaves</a>
        <span>/</span>
        <span class="current">Work Shifts</span>
    </div>

    <!-- Header -->
    <div class="shift-header">
        <div>
            <h3>Work Shifts</h3>
            <p>Add or edit working shifts in your organization</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn-top-add-shift" data-bs-toggle="modal" data-bs-target="#addShiftModal">
                <i class="ri-add-line"></i> Add Shift
            </button>
            <button type="button" class="btn-top-read-help" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-book-open-line"></i> Read Help
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ri-checkbox-circle-line fs-18 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ri-error-warning-line fs-18 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Shifts Table Card -->
    <div class="shift-card-wrapper mb-4">
        <div class="table-responsive">
            <table class="table table-shift-list align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 14%;">CODE</th>
                        <th style="width: 46%;">NAME</th>
                        <th style="width: 18%;">PAYABLE HRS</th>
                        <th style="width: 22%;" class="text-end pe-4">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shifts as $shift)
                    <tr>
                        <td>
                            <span class="shift-code-badge">{{ $shift->code }}</span>
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="shift-name-text">{{ $shift->name }}</span>
                                    @if($shift->is_default)
                                        <span class="badge-default-pill">Default</span>
                                    @endif
                                </div>
                                <div class="shift-timings-text">
                                    {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} to {{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }} [{{ $shift->duration_hours }} hrs.]
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="payable-hrs-text">{{ $shift->payable_hours }}:{{ $shift->payable_minutes ?? 0 }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-end gap-2 pe-3">
                                <button type="button" class="btn-shift-action-edit editShiftBtn"
                                    data-id="{{ $shift->id }}"
                                    data-code="{{ $shift->code }}"
                                    data-name="{{ $shift->name }}"
                                    data-start_time="{{ $shift->start_time }}"
                                    data-duration_hours="{{ $shift->duration_hours }}"
                                    data-duration_minutes="{{ $shift->duration_minutes }}"
                                    data-payable_hours="{{ $shift->payable_hours }}"
                                    data-payable_minutes="{{ $shift->payable_minutes }}"
                                    data-shift_type="{{ $shift->shift_type }}"
                                    data-break_time_minutes="{{ $shift->break_time_minutes }}"
                                    data-grace_time_minutes="{{ $shift->grace_time_minutes }}"
                                    data-min_working_hours="{{ $shift->min_working_hours }}"
                                    data-max_working_hours="{{ $shift->max_working_hours }}"
                                    data-color="{{ $shift->color }}"
                                    data-status="{{ $shift->status }}"
                                    data-is_default="{{ $shift->is_default ? 1 : 0 }}">
                                    <i class="ri-pencil-line"></i> Edit
                                </button>

                                <a href="{{ route('time-rules.index') }}?shift_id={{ $shift->id }}" class="btn-shift-action-timerules">
                                    <i class="ri-equalizer-line"></i> Time Rules
                                </a>

                                <form action="{{ route('shifts.destroy', $shift->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this shift?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-shift-action-delete" title="Delete Shift">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="ri-time-line text-muted" style="font-size: 2.5rem;"></i>
                            <div class="mt-2 fw-semibold">No Work Shifts Found</div>
                            <div class="text-muted fs-12 mt-1">Click "+ Add Shift" above to create your organization's first work shift.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Frequently Asked Questions (FAQ) Card Matching Screenshot -->
    <div class="faq-card">
        <div class="faq-header">
            <span style="font-size: 18px;">💡</span>
            <span>Frequently Asked Questions</span>
        </div>
        <div class="faq-accordion" id="workShiftFaqAccordion">
            
            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns1" aria-expanded="false">
                    <span>How do I create a new workshift?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns1" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        To create a new work shift, click on the <strong>+ Add Shift</strong> button at the top right of this page. Enter the shift code, name, start time, duration, and payable hours. Mark it as default if this will be the primary shift for your organization, then click Save.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns2" aria-expanded="false">
                    <span>Is it possible to set different workshifts for different departments or teams?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns2" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        Yes, you can create multiple shifts and assign them to specific employees, departments, or teams using Shift Policies under Attendance Setup.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns3" aria-expanded="false">
                    <span>Can workshifts be customized with flexible start and end times?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns3" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        Yes, you can configure grace periods, flexible punch windows, and half-day rules in the Time Rules section associated with each shift.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns4" aria-expanded="false">
                    <span>Is it possible to set break times within a workshift?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns4" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        Yes, break times (paid or unpaid) can be defined in shift settings or configured within Attendance Time Rules to automatically deduct break durations.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns5" aria-expanded="false">
                    <span>How can I assign workshifts to employees in bulk?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns5" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        You can assign workshifts in bulk via Bulk Updates &gt; Employee Policies, or by importing the shift roster template Excel file.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns6" aria-expanded="false">
                    <span>Is there an option to automate shift rotations or schedules?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns6" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        Yes, shift rotations can be configured through Shift Policies where weekly patterns (Monday to Sunday) or cyclical rosters can be scheduled.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns7" aria-expanded="false">
                    <span>What is the purpose of the Start Buffer and End Buffer in a workshift?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns7" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        Start Buffer and End Buffer define the earliest and latest allowable punch-in/out times for a shift without triggering early departure or late arrival penalties.
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAns8" aria-expanded="false">
                    <span>Can we create specific workshift rules for a particular shift?</span>
                    <i class="ri-add-line faq-icon"></i>
                </div>
                <div id="faqAns8" class="collapse" data-bs-parent="#workShiftFaqAccordion">
                    <div class="faq-answer">
                        Yes! Click the <strong>Time Rules</strong> button next to any shift to configure shift-specific attendance policies such as late mark cutoffs, half-day minimum hours, and overtime thresholds.
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- Read Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <h5 class="modal-title fs-15 fw-bold text-dark">
                    <i class="ri-book-open-line text-success me-1"></i> Work Shifts - Help &amp; Guidelines
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body fs-13 text-secondary p-4">
                <h6 class="fw-bold text-dark mb-2">About Work Shifts</h6>
                <p>Work shifts define the standard daily operating hours and duration expected of employees. Each employee is assigned a shift directly or via a Shift Policy.</p>
                
                <h6 class="fw-bold text-dark mb-2 mt-3">Key Concepts</h6>
                <ul class="ps-3 mb-3">
                    <li><strong>Start Time:</strong> The exact time employees are scheduled to begin work.</li>
                    <li><strong>Duration:</strong> Total work span (in hours &amp; minutes) which determines shift end time.</li>
                    <li><strong>Payable Hours:</strong> The billable/payable work hours credit assigned for a complete shift.</li>
                    <li><strong>Default Shift:</strong> Automatically applied to new staff unless explicitly overridden by a custom policy.</li>
                    <li><strong>Time Rules:</strong> Attached to shifts for automated late mark count, short hours penalty, and overtime.</li>
                </ul>
            </div>
            <div class="modal-footer border-0 p-3 bg-light">
                <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


{{-- =========================================================
     Add Shift Modal
     ========================================================= --}}
<div class="modal fade" id="addShiftModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="{{ route('shifts.store') }}" method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        <i class="ri-time-line me-1"></i> Add Work Shift
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        {{-- Code --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Shift Code <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control @error('code') is-invalid @enderror"
                                name="code"
                                placeholder="e.g. GS-9"
                                value="{{ old('code') }}"
                                required>

                            @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- Name --}}
                        <div class="col-md-8 mb-3">

                            <label class="form-label">
                                Shift Name <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                name="name"
                                placeholder="e.g. General Shift"
                                value="{{ old('name') }}"
                                required>

                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    <div class="row">

                        {{-- Start Time --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Start Time <span class="text-danger">*</span>
                            </label>

                            <input
                                type="time"
                                class="form-control @error('start_time') is-invalid @enderror"
                                name="start_time"
                                value="{{ old('start_time', '09:00') }}"
                                required>

                            @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- Duration --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">Duration</label>

                            <div class="d-flex gap-2">

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        name="duration_hours"
                                        placeholder="Hrs"
                                        min="0" max="23"
                                        value="{{ old('duration_hours', 9) }}">
                                    <span class="input-group-text">h</span>
                                </div>

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        name="duration_minutes"
                                        placeholder="Min"
                                        min="0" max="59"
                                        value="{{ old('duration_minutes', 0) }}">
                                    <span class="input-group-text">m</span>
                                </div>

                            </div>

                        </div>

                        {{-- Payable Hours --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">Payable Hours</label>

                            <div class="d-flex gap-2">

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        name="payable_hours"
                                        placeholder="Hrs"
                                        min="0" max="23"
                                        value="{{ old('payable_hours', 9) }}">
                                    <span class="input-group-text">h</span>
                                </div>

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        name="payable_minutes"
                                        placeholder="Min"
                                        min="0" max="59"
                                        value="{{ old('payable_minutes', 0) }}">
                                    <span class="input-group-text">m</span>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- End Time Display Row --}}
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label fw-medium text-muted">
                                End Time: <strong class="text-dark fs-14 ms-2 end-time-display">--:--</strong>
                            </label>
                        </div>
                    </div>

                    {{-- New Enterprise Fields --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Shift Type</label>
                            <select class="form-select" name="shift_type">
                                <option value="General">General</option>
                                <option value="Rotational">Rotational</option>
                                <option value="Flexible">Flexible</option>
                                <option value="Night">Night</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Break Time (Mins)</label>
                            <input type="number" class="form-control" name="break_time_minutes" value="0" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Grace Time (Mins)</label>
                            <input type="number" class="form-control" name="grace_time_minutes" value="0" min="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min Working Hrs</label>
                            <input type="number" class="form-control" name="min_working_hours" value="0" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Max Working Hrs</label>
                            <input type="number" class="form-control" name="max_working_hours" value="0" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Shift Color</label>
                            <input type="color" class="form-control form-control-color w-100" name="color" value="#556ee6" title="Choose your color">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    {{-- Default Toggle --}}
                    <div class="form-check form-switch mt-1">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_default"
                            id="add_is_default"
                            value="1"
                            {{ old('is_default') ? 'checked' : '' }}>

                        <label class="form-check-label" for="add_is_default">
                            Set as Default Shift
                        </label>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i> Save
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =========================================================
     Edit Shift Modal
     ========================================================= --}}
<div class="modal fade" id="editShiftModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="editShiftForm" method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">
                        <i class="ri-edit-line me-1"></i> Edit Work Shift
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        {{-- Code --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Shift Code <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="edit_code"
                                name="code"
                                required>

                        </div>

                        {{-- Name --}}
                        <div class="col-md-8 mb-3">

                            <label class="form-label">
                                Shift Name <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="edit_name"
                                name="name"
                                required>

                        </div>

                    </div>

                    <div class="row">

                        {{-- Start Time --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Start Time <span class="text-danger">*</span>
                            </label>

                            <input
                                type="time"
                                class="form-control"
                                id="edit_start_time"
                                name="start_time"
                                required>

                        </div>

                        {{-- Duration --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">Duration</label>

                            <div class="d-flex gap-2">

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="edit_duration_hours"
                                        name="duration_hours"
                                        min="0" max="23">
                                    <span class="input-group-text">h</span>
                                </div>

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="edit_duration_minutes"
                                        name="duration_minutes"
                                        min="0" max="59">
                                    <span class="input-group-text">m</span>
                                </div>

                            </div>

                        </div>

                        {{-- Payable Hours --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">Payable Hours</label>

                            <div class="d-flex gap-2">

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="edit_payable_hours"
                                        name="payable_hours"
                                        min="0" max="23">
                                    <span class="input-group-text">h</span>
                                </div>

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="edit_payable_minutes"
                                        name="payable_minutes"
                                        min="0" max="59">
                                    <span class="input-group-text">m</span>
                                </div>

                            </div>

                    {{-- End Time Display Row --}}
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label fw-medium text-muted">
                                End Time: <strong class="text-dark fs-14 ms-2 end-time-display">--:--</strong>
                            </label>
                        </div>
                    </div>

                    {{-- New Enterprise Fields --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Shift Type</label>
                            <select class="form-select" id="edit_shift_type" name="shift_type">
                                <option value="General">General</option>
                                <option value="Rotational">Rotational</option>
                                <option value="Flexible">Flexible</option>
                                <option value="Night">Night</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Break Time (Mins)</label>
                            <input type="number" class="form-control" id="edit_break_time_minutes" name="break_time_minutes" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Grace Time (Mins)</label>
                            <input type="number" class="form-control" id="edit_grace_time_minutes" name="grace_time_minutes" min="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min Working Hrs</label>
                            <input type="number" class="form-control" id="edit_min_working_hours" name="min_working_hours" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Max Working Hrs</label>
                            <input type="number" class="form-control" id="edit_max_working_hours" name="max_working_hours" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Shift Color</label>
                            <input type="color" class="form-control form-control-color w-100" id="edit_color" name="color" title="Choose your color">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="edit_status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                        </div>

                    </div>

                    {{-- Default Toggle --}}
                    <div class="form-check form-switch mt-1">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="edit_is_default"
                            name="is_default"
                            value="1">

                        <label class="form-check-label" for="edit_is_default">
                            Set as Default Shift
                        </label>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i> Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


@endsection


@section('script')

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function () {
    if ($('#shifts-table').length) {
        $('#shifts-table').DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'asc']]
        });
    }
});


/*
|----------------------------------------------------------
| Edit Shift — populate modal from data attributes
|----------------------------------------------------------
*/
$(document).on('click', '.editShiftBtn', function () {

    var id             = $(this).data('id');
    var code           = $(this).data('code');
    var name           = $(this).data('name');
    var startTime      = $(this).data('start_time');
    var durationHours  = $(this).data('duration_hours');
    var durationMins   = $(this).data('duration_minutes');
    var payableHours   = $(this).data('payable_hours');
    var payableMins    = $(this).data('payable_minutes');
    var shiftType      = $(this).data('shift_type');
    var breakMins      = $(this).data('break_time_minutes');
    var graceMins      = $(this).data('grace_time_minutes');
    var minHrs         = $(this).data('min_working_hours');
    var maxHrs         = $(this).data('max_working_hours');
    var color          = $(this).data('color');
    var status         = $(this).data('status');
    var isDefault      = $(this).data('is_default');

    $('#edit_code').val(code);
    $('#edit_name').val(name);

    // Time input needs HH:MM format (strip seconds if present)
    if (startTime && startTime.length > 5) {
        startTime = startTime.substring(0, 5);
    }
    $('#edit_start_time').val(startTime);

    $('#edit_duration_hours').val(durationHours);
    $('#edit_duration_minutes').val(durationMins);
    $('#edit_payable_hours').val(payableHours);
    $('#edit_payable_minutes').val(payableMins);
    $('#edit_shift_type').val(shiftType);
    $('#edit_break_time_minutes').val(breakMins);
    $('#edit_grace_time_minutes').val(graceMins);
    $('#edit_min_working_hours').val(minHrs);
    $('#edit_max_working_hours').val(maxHrs);
    $('#edit_color').val(color);
    $('#edit_status').val(status);
    $('#edit_is_default').prop('checked', isDefault == 1);

    // Set form action dynamically
    $('#editShiftForm').attr(
        'action',
        '{{ route("shifts.update", ":id") }}'.replace(':id', id)
    );

    calculateEndTime($('#editShiftForm'));

    $('#editShiftModal').modal('show');

});

/*
|----------------------------------------------------------
| Auto Calculate End Time
|----------------------------------------------------------
*/
function calculateEndTime(form) {
    let startVal = form.find('[name="start_time"]').val();
    let hours = parseInt(form.find('[name="duration_hours"]').val()) || 0;
    let mins = parseInt(form.find('[name="duration_minutes"]').val()) || 0;

    let displayEl = form.find('.end-time-display');

    if(!startVal) {
        displayEl.text('--:--');
        return;
    }

    let parts = startVal.split(':');
    let date = new Date();
    date.setHours(parseInt(parts[0]));
    date.setMinutes(parseInt(parts[1]));

    date.setHours(date.getHours() + hours);
    date.setMinutes(date.getMinutes() + mins);

    let endH = date.getHours();
    let endM = date.getMinutes();
    let ampm = endH >= 12 ? 'PM' : 'AM';
    endH = endH % 12;
    endH = endH ? endH : 12;

    let formattedM = endM < 10 ? '0'+endM : endM;
    let formattedH = endH < 10 ? '0'+endH : endH;

    displayEl.text(`${formattedH}:${formattedM} ${ampm}`);
}

$(document).on('change input', '[name="start_time"], [name="duration_hours"], [name="duration_minutes"]', function() {
    calculateEndTime($(this).closest('form'));
});

// Run calculation initially for the Add modal (which has default values)
$(document).ready(function() {
    calculateEndTime($('#addShiftModal form'));
});

</script>

@endsection
