@extends('layouts.master')
@section('title') Employee Confirmations @endsection

@section('content')

<!-- Toast Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #10b981 !important;">
        <i class="ri-checkbox-circle-line fs-18 me-2 text-success"></i>
        <div class="flex-grow-1 fs-13">{{ session('success') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-3" role="alert" style="border-left: 4px solid #ef4444 !important;">
        <i class="ri-error-warning-line fs-18 me-2 text-danger"></i>
        <div class="flex-grow-1 fs-13">{{ session('error') }}</div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<style>
    .confirmations-container {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    
    /* Top Read Help Button */
    .btn-help-read {
        background-color: #00b894;
        color: #ffffff;
        border: none;
        height: 32px;
        border-radius: 16px;
        font-size: 12px;
        font-weight: 500;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s, box-shadow 0.2s;
        box-shadow: 0 2px 4px rgba(0, 184, 148, 0.2);
    }
    .btn-help-read:hover {
        background-color: #00a382;
        color: #ffffff;
        box-shadow: 0 4px 8px rgba(0, 184, 148, 0.3);
    }

    /* Filter Card */
    .filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .filter-label {
        font-size: 11px;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 4px;
        text-transform: capitalize;
    }
    .filter-select, .filter-input {
        font-size: 12.5px;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 6px 12px;
        height: 36px;
        background-color: #ffffff;
        transition: border-color 0.15s ease-in-out;
    }
    .filter-select:focus, .filter-input:focus {
        border-color: #94a3b8;
        outline: none;
        box-shadow: 0 0 0 2px rgba(148, 163, 184, 0.2);
    }
    .btn-filter-search {
        background-color: #5c677d;
        color: #ffffff;
        border: none;
        height: 36px;
        width: 42px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s;
    }
    .btn-filter-search:hover {
        background-color: #475569;
        color: #ffffff;
    }

    /* Table Container & Rows */
    .table-container {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .confirm-table {
        margin-bottom: 0;
        vertical-align: middle;
    }
    .confirm-table thead th {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
        background-color: #f8fafc;
        padding: 12px 18px;
        white-space: nowrap;
    }
    .confirm-table tbody td {
        font-size: 12.5px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        padding: 14px 18px;
        vertical-align: middle;
    }
    .confirm-table tbody tr:hover {
        background-color: #fcfcfd;
    }

    /* Avatar Badge */
    .emp-avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #cbd5e1;
        color: #334155;
        font-weight: 600;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .emp-name-link {
        font-weight: 700;
        color: #b8332c;
        text-decoration: none;
        font-size: 13px;
        letter-spacing: 0.2px;
        transition: color 0.15s;
    }
    .emp-name-link:hover {
        color: #991b1b;
        text-decoration: underline;
    }
    .emp-sub-designation {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 1px;
    }

    /* Deputation Column */
    .deputation-loc {
        font-weight: 600;
        font-size: 12px;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .deputation-dept {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Date Columns */
    .date-main {
        font-weight: 600;
        color: #1e293b;
        font-size: 12.5px;
    }
    .date-overdue {
        font-size: 11px;
        color: #dc2626;
        font-weight: 500;
        margin-top: 2px;
    }
    .date-left {
        font-size: 11px;
        color: #64748b;
        font-weight: 500;
        margin-top: 2px;
    }
    .date-confirmed {
        font-size: 11px;
        color: #16a34a;
        font-weight: 600;
        margin-top: 2px;
    }

    /* Action Buttons */
    .btn-action-confirm {
        background-color: #b8332c;
        color: #ffffff;
        border: none;
        border-radius: 4px;
        font-size: 11.5px;
        font-weight: 500;
        padding: 5px 14px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background-color 0.15s;
    }
    .btn-action-confirm:hover {
        background-color: #991b1b;
        color: #ffffff;
    }
    .btn-action-extend {
        background-color: #ffffff;
        color: #b8332c;
        border: 1px solid #b8332c;
        border-radius: 4px;
        font-size: 11.5px;
        font-weight: 500;
        padding: 4px 14px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s;
    }
    .btn-action-extend:hover {
        background-color: #fef2f2;
        color: #991b1b;
        border-color: #991b1b;
    }

    /* Tab Filter Pills */
    .tab-pill {
        border-radius: 20px;
        padding: 4px 14px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        background: #f1f5f9;
        transition: all 0.2s;
    }
    .tab-pill.active {
        background: #b8332c;
        color: #ffffff;
    }
</style>

<div class="confirmations-container py-2">
    <!-- Header Row -->
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 text-muted" style="font-size: 12px;">
                    <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">HR Management</a></li>
                    <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Employee Confirmations</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-1 text-dark" style="font-size: 19px; letter-spacing: -0.2px;">Employee Confirmations</h4>
            <p class="text-muted mb-0" style="font-size: 12.5px;">View employees due for confirmation and take action to confirm or extend confirmation date.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($generalSetting && $generalSetting->auto_confirm)
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 11px;" title="Employees auto-confirm morning after confirmation date">
                    <i class="ri-flashlight-fill me-1"></i> Auto-Confirm: ON ({{ $generalSetting->default_probation_period ?? 90 }}d)
                </span>
            @else
                <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px;" title="Manual HR confirmation required">
                    <i class="ri-toggle-line me-1"></i> Auto-Confirm: OFF
                </span>
            @endif
            <button type="button" class="btn btn-help-read" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-book-open-line"></i> Read Help
            </button>
        </div>
    </div>

    <!-- Filter Card (2 Rows matching Runtime HRMS screenshot) -->
    <div class="filter-card">
        <form method="GET" action="{{ route('hr.confirmations.index') }}" id="filterForm">
            <!-- Row 1: 5 Filters -->
            <div class="row g-3 mb-3">
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="filter-label">Business Unit</div>
                    <select name="business_unit" class="form-select filter-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all" {{ request('business_unit') == 'all' || !request('business_unit') ? 'selected' : '' }}>All Units</option>
                        @foreach($businessUnits as $bu)
                            <option value="{{ $bu->id }}" {{ request('business_unit') == $bu->id ? 'selected' : '' }}>{{ $bu->unit_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg col-md-4 col-sm-6">
                    <div class="filter-label">Location</div>
                    <select name="location" class="form-select filter-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all" {{ request('location') == 'all' || !request('location') ? 'selected' : '' }}>All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg col-md-4 col-sm-6">
                    <div class="filter-label">Cost Center</div>
                    <select name="cost_center" class="form-select filter-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all" {{ request('cost_center') == 'all' || !request('cost_center') ? 'selected' : '' }}>All Cost Centers</option>
                        @foreach($costCenters as $cc)
                            <option value="{{ $cc->id }}" {{ request('cost_center') == $cc->id ? 'selected' : '' }}>{{ $cc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg col-md-4 col-sm-6">
                    <div class="filter-label">Department</div>
                    <select name="department" class="form-select filter-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all" {{ request('department') == 'all' || !request('department') ? 'selected' : '' }}>All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg col-md-4 col-sm-6">
                    <div class="filter-label">Designation</div>
                    <select name="designation" class="form-select filter-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all" {{ request('designation') == 'all' || !request('designation') ? 'selected' : '' }}>All Designations</option>
                        @foreach($designations as $desig)
                            <option value="{{ $desig->id }}" {{ request('designation') == $desig->id ? 'selected' : '' }}>{{ $desig->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Row 2: Date Range, Search & Buttons -->
            <div class="row g-3 align-items-end">
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="filter-label">From</div>
                    <input type="date" name="from_date" class="form-control filter-input" value="{{ request('from_date') }}">
                </div>

                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="filter-label">To</div>
                    <input type="date" name="to_date" class="form-control filter-input" value="{{ request('to_date') }}">
                </div>

                <div class="col-lg-4 col-md-4 col-sm-8">
                    <div class="filter-label">Filter Employees</div>
                    <input type="text" name="filter_employees" class="form-control filter-input" placeholder="Filter employees..." value="{{ request('filter_employees') }}">
                </div>

                <div class="col-lg-4 col-md-2 col-sm-4 d-flex align-items-center gap-2">
                    <button type="submit" class="btn-filter-search" title="Search">
                        <i class="ri-search-line fs-16"></i>
                    </button>
                    @if(request()->hasAny(['business_unit', 'location', 'cost_center', 'department', 'designation', 'from_date', 'to_date', 'filter_employees']))
                        <a href="{{ route('hr.confirmations.index') }}" class="btn btn-light btn-sm text-muted border px-2 py-1" style="height: 36px; display: inline-flex; align-items: center;" title="Clear Filters">
                            <i class="ri-close-line me-1"></i> Clear
                        </a>
                    @endif

                    <!-- Status Tabs Pill -->
                    <div class="ms-auto d-flex align-items-center gap-1">
                        <a href="{{ route('hr.confirmations.index', array_merge(request()->except('status'), ['status' => 'due'])) }}" 
                           class="tab-pill {{ $statusFilter === 'due' ? 'active' : '' }}">
                            Due ({{ $dueCount }})
                        </a>
                        <a href="{{ route('hr.confirmations.index', array_merge(request()->except('status'), ['status' => 'confirmed'])) }}" 
                           class="tab-pill {{ $statusFilter === 'confirmed' ? 'active' : '' }}">
                            Confirmed ({{ $confirmedCount }})
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table confirm-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>EMPLOYEE</th>
                        <th>DEPUTATION</th>
                        <th>JOINING DATE</th>
                        <th>CONFIRMATION DATE</th>
                        <th class="text-end" style="width: 180px;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $index => $emp)
                        @php
                            $initials = strtoupper(substr($emp->first_name ?? 'E', 0, 1) . substr($emp->last_name ?? 'M', 0, 1));
                            $currentWP = $emp->workProfiles ? $emp->workProfiles->firstWhere('is_current', 1) : null;
                            if (!$currentWP && $emp->workProfiles && $emp->workProfiles->isNotEmpty()) {
                                $currentWP = $emp->workProfiles->first();
                            }
                            $locName = $currentWP && $currentWP->location ? $currentWP->location->name : 'INDORE WORKSHOP JAWA';
                            $deptName = $currentWP && $currentWP->department ? $currentWP->department->name : ($emp->department ?: 'Service');
                            $desigName = $currentWP && $currentWP->designation ? $currentWP->designation->name : ($emp->designation ?: 'Staff');
                            $code = $emp->employee_code ?: 'EMP-' . $emp->id;

                            $joiningFormatted = $emp->joining_date ? \Carbon\Carbon::parse($emp->joining_date)->format('d-M-Y') : 'Not Set';
                            
                            $confDateObj = $emp->confirmation_date ? \Carbon\Carbon::parse($emp->confirmation_date) : null;
                            $confFormatted = $confDateObj ? $confDateObj->format('d-M-Y') : 'Not Set';

                            // Overdue / Days Left calculation
                            $isOverdue = false;
                            $diffDays = 0;
                            if ($confDateObj) {
                                $today = \Carbon\Carbon::today();
                                if ($confDateObj->isPast() && !$confDateObj->isToday()) {
                                    $isOverdue = true;
                                    $diffDays = $confDateObj->diffInDays($today);
                                } else {
                                    $isOverdue = false;
                                    $diffDays = $today->diffInDays($confDateObj, false);
                                    if ($diffDays < 0) $diffDays = 0;
                                }
                            }
                        @endphp
                        <tr>
                            <td class="text-muted fw-medium">{{ $employees->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="emp-avatar-circle">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <a href="{{ route('employee.profile.summary', ['id' => $emp->id]) }}" class="emp-name-link">
                                            {{ strtoupper($emp->first_name . ' ' . $emp->last_name) }}
                                        </a>
                                        <div class="emp-sub-designation">
                                            {{ $code }} - {{ strtoupper($desigName) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="deputation-loc">
                                    <span style="color: #ef4444; font-size: 13px;">📍</span> {{ strtoupper($locName) }}
                                </div>
                                <div class="deputation-dept">
                                    <i class="ri-building-line text-muted" style="font-size: 12px;"></i> {{ $deptName }}
                                </div>
                            </td>
                            <td>
                                <span class="date-main">{{ strtoupper($joiningFormatted) }}</span>
                            </td>
                            <td>
                                <div class="date-main">{{ strtoupper($confFormatted) }}</div>
                                @if($emp->is_confirmed)
                                    <div class="date-confirmed">
                                        <i class="ri-checkbox-circle-fill"></i> Confirmed
                                    </div>
                                @elseif($isOverdue)
                                    <div class="date-overdue">
                                        {{ $diffDays }} day(s) overdue
                                    </div>
                                @else
                                    <div class="date-left">
                                        {{ $diffDays }} day(s) left
                                    </div>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    @if(!$emp->is_confirmed)
                                        <button type="button" 
                                                class="btn-action-confirm" 
                                                onclick="openConfirmModal({{ $emp->id }}, '{{ addslashes($emp->first_name . ' ' . $emp->last_name) }}', '{{ $code }}', '{{ $confDateObj ? $confDateObj->format('Y-m-d') : date('Y-m-d') }}', '{{ strtoupper($desigName) }}', '{{ $locName }}')">
                                            Confirm
                                        </button>
                                        <button type="button" 
                                                class="btn-action-extend" 
                                                onclick="openExtendModal({{ $emp->id }}, '{{ addslashes($emp->first_name . ' ' . $emp->last_name) }}', '{{ $code }}', '{{ $confFormatted }}', '{{ $confDateObj ? $confDateObj->format('Y-m-d') : date('Y-m-d') }}')">
                                            Extend
                                        </button>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 11px;">
                                            <i class="ri-checkbox-circle-line me-1"></i> Confirmed
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="ri-user-follow-line text-muted" style="font-size: 42px;"></i>
                                    <h6 class="mt-2 text-dark fw-bold">No Employees Found</h6>
                                    <p class="text-muted fs-13 mb-0">No employees match the selected confirmation filters.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($employees->hasPages())
            <div class="p-3 border-top d-flex align-items-center justify-content-between">
                <div class="text-muted fs-12">
                    Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} entries
                </div>
                <div>
                    {{ $employees->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- ========================================== -->
<!-- 1. CONFIRM EMPLOYEE MODAL                   -->
<!-- ========================================== -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3" style="background-color: #fafbfc;">
                <h5 class="modal-title fw-bold text-dark fs-15" id="confirmModalLabel">
                    <i class="ri-checkbox-circle-line text-danger me-1"></i> Confirm Employee
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="confirmForm" method="POST" action="">
                @csrf
                <div class="modal-body p-4">
                    <!-- Employee Preview Box -->
                    <div class="p-3 mb-3 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emp-avatar-circle" id="confirmAvatar">EP</div>
                            <div>
                                <div class="fw-bold text-dark fs-14" id="confirmEmpName">Employee Name</div>
                                <div class="text-muted fs-12" id="confirmEmpMeta">Code • Designation</div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmation Date -->
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Confirmation Date <span class="text-danger">*</span></label>
                        <input type="date" name="confirmation_date" id="confirmDateInput" class="form-control filter-input" required>
                        <div class="form-text fs-11 text-muted">The employee status will be marked as confirmed effective from this date.</div>
                    </div>

                    <!-- Confirmation Letter Template -->
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">Confirmation Letter Template</label>
                        <select name="letter_template_id" class="form-select filter-select">
                            <option value="">-- No Letter (Status Only) --</option>
                            @foreach($letterTemplates as $tpl)
                                <option value="{{ $tpl->id }}" {{ str_contains(strtolower($tpl->title), 'confirmation') ? 'selected' : '' }}>
                                    {{ $tpl->title }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text fs-11 text-muted">Optionally issue an official confirmation letter configured in HR Letters.</div>
                    </div>

                    <!-- Options -->
                    <div class="d-flex flex-column gap-2 mb-3 pt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="save_to_documents" id="save_to_documents" value="1" checked>
                            <label class="form-check-label fs-13 text-dark" for="save_to_documents">
                                Save confirmation letter in employee's Document Repository
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="send_email" id="send_email" value="1">
                            <label class="form-check-label fs-13 text-dark" for="send_email">
                                Send confirmation email notification to employee
                            </label>
                        </div>
                    </div>

                    <!-- Notes / Remarks -->
                    <div class="mb-2">
                        <label class="form-label fs-13 fw-semibold text-dark">Notes / Remarks</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional comments regarding confirmation..." style="font-size: 13px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4 bg-light">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-action-confirm px-4 py-2">
                        <i class="ri-check-line me-1"></i> Confirm Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 2. EXTEND CONFIRMATION DATE MODAL           -->
<!-- ========================================== -->
<div class="modal fade" id="extendModal" tabindex="-1" aria-labelledby="extendModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3" style="background-color: #fafbfc;">
                <h5 class="modal-title fw-bold text-dark fs-15" id="extendModalLabel">
                    <i class="ri-time-line text-warning me-1"></i> Extend Confirmation Date
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="extendForm" method="POST" action="">
                @csrf
                <div class="modal-body p-4">
                    <!-- Employee Details -->
                    <div class="p-3 mb-3 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="emp-avatar-circle" id="extendAvatar">EP</div>
                            <div>
                                <div class="fw-bold text-dark fs-14" id="extendEmpName">Employee Name</div>
                                <div class="text-muted fs-12" id="extendEmpMeta">Code</div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Confirmation Date -->
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-muted">Current Confirmation Date</label>
                        <input type="text" id="extendCurrentDate" class="form-control filter-input bg-light" readonly>
                    </div>

                    <!-- New Confirmation Date -->
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold text-dark">New Extended Date <span class="text-danger">*</span></label>
                        <input type="date" name="new_confirmation_date" id="new_confirmation_date" class="form-control filter-input" required>
                        <div class="form-text fs-11 text-muted">Specify the new date for probation review and confirmation.</div>
                    </div>

                    <!-- Extension Reason -->
                    <div class="mb-2">
                        <label class="form-label fs-13 fw-semibold text-dark">Reason for Extension <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Enter reason (e.g., performance evaluation extended by 3 months, training under completion)..." required style="font-size: 13px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4 bg-light">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-action-confirm px-4 py-2" style="background-color: #d97706;">
                        <i class="ri-save-line me-1"></i> Save Extension
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 3. READ HELP MODAL                          -->
<!-- ========================================== -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3" style="background: linear-gradient(135deg, #00b894, #00cec9); color: white;">
                <h5 class="modal-title fw-bold text-white fs-16" id="helpModalLabel">
                    <i class="ri-book-open-fill me-2"></i> Employee Confirmation Module Guide
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="font-size: 13.5px; line-height: 1.6; color: #334155;">
                <!-- 1. Default Probation Period -->
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle p-2 bg-success-subtle text-success flex-shrink-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="ri-settings-4-fill fs-20"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">⚙️ Default Probation Period Configuration</h6>
                        <p class="text-muted mb-0">
                            Within <strong>Setup &gt; Master Setup &gt; General Settings</strong>, administrators can define the <em>Default Probation Days</em> for new employees. For example, if set to <strong>90 days</strong>, the system automatically calculates:
                            <br>
                            <code>Confirmation Date = Joining Date + 90 days</code>
                            <br>
                            unless a specific date is manually provided during onboarding. By default, this is configured to 90 days across all client accounts.
                        </p>
                    </div>
                </div>

                <!-- 2. Status Indicator -->
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle p-2 bg-primary-subtle text-primary flex-shrink-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="ri-shield-check-fill fs-20"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">🧾 Confirmation Status Indicator</h6>
                        <p class="text-muted mb-0">
                            A clear confirmation flag indicates whether an employee is confirmed or currently on probation. This flag is visible on both the <strong>Employee Summary page</strong> and the <strong>Basic Details page</strong>, adjacent to the confirmation date.
                        </p>
                    </div>
                </div>

                <!-- 3. Auto-Confirm Feature -->
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle p-2 bg-warning-subtle text-warning-emphasis flex-shrink-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="ri-refresh-line fs-20"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">🔄 Auto-Confirm Feature</h6>
                        <p class="text-muted mb-0">
                            Under <strong>Setup &gt; Master Setup &gt; General Settings</strong>, the <em>Auto-Confirm</em> toggle automates lifecycle transitions:
                        </p>
                        <ul class="text-muted mt-2 mb-0 ps-3">
                            <li><strong>If ON:</strong> Employees are automatically marked confirmed on the morning following their scheduled confirmation date.</li>
                            <li><strong>If OFF:</strong> HR professionals manually review and confirm employees through this screen.</li>
                        </ul>
                    </div>
                </div>

                <!-- 4. Managing Confirmations & Letter Archival -->
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle p-2 bg-danger-subtle text-danger flex-shrink-0" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="ri-file-text-fill fs-20"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">📋 Managing Confirmations &amp; Letters</h6>
                        <p class="text-muted mb-0">
                            HR professionals can perform two key actions directly from this list:
                        </p>
                        <ul class="text-muted mt-2 mb-0 ps-3">
                            <li><strong>Confirm Employee:</strong> Marks the employee as confirmed. Automatically generates a formal confirmation letter from HR Letters templates, saves it to the employee's document repository, and optionally emails a copy to the employee.</li>
                            <li><strong>Extend Confirmation Date:</strong> Allows setting a revised probation date and recording an audit trail note for performance tracking.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top py-2 px-4 bg-light">
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openConfirmModal(id, name, code, confDate, designation, location) {
        document.getElementById('confirmForm').action = "/hr-management/confirmations/" + id + "/confirm";
        document.getElementById('confirmEmpName').innerText = name;
        document.getElementById('confirmEmpMeta').innerText = code + " • " + designation + " (" + location + ")";
        document.getElementById('confirmDateInput').value = confDate;
        
        var initials = name.split(' ').map(function(s) { return s[0]; }).join('').substr(0, 2).toUpperCase();
        document.getElementById('confirmAvatar').innerText = initials || 'EP';

        var modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        modal.show();
    }

    function openExtendModal(id, name, code, confFormatted, confDateRaw) {
        document.getElementById('extendForm').action = "/hr-management/confirmations/" + id + "/extend";
        document.getElementById('extendEmpName').innerText = name;
        document.getElementById('extendEmpMeta').innerText = code;
        document.getElementById('extendCurrentDate').value = confFormatted;
        
        var initials = name.split(' ').map(function(s) { return s[0]; }).join('').substr(0, 2).toUpperCase();
        document.getElementById('extendAvatar').innerText = initials || 'EP';

        if (confDateRaw) {
            document.getElementById('new_confirmation_date').min = confDateRaw;
            document.getElementById('new_confirmation_date').value = confDateRaw;
        }

        var modal = new bootstrap.Modal(document.getElementById('extendModal'));
        modal.show();
    }
</script>
@endsection
