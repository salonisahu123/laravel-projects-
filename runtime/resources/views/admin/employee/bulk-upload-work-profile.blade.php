@extends('layouts.master')
@section('title') Bulk Updates > Work Profile @endsection

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb & Header -->
    <div class="row mb-2">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fs-12 mb-1">
                        <span>Bulk Updates</span> / <span class="text-dark">Work Profile</span>
                    </div>
                    <h4 class="mb-1 text-dark fw-bold">Work Profile</h4>
                    <p class="text-muted fs-13 mb-0">Update work profile records of multiple employees on screen or using excel template.</p>
                </div>

                <div class="page-title-right d-flex align-items-center gap-2 mt-2 mt-sm-0">
                    <!-- Options Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-danger dropdown-toggle d-flex align-items-center px-3" type="button" id="optionsDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #c33838; border-color: #c33838;">
                            <span class="me-1">Options</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="optionsDropdown">
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#downloadModal">
                                    <i class="ri-download-2-line me-2 text-danger fs-16"></i> Download
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                    <i class="ri-upload-2-line me-2 text-danger fs-16"></i> Upload
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#bulkRevisionModal">
                                    <i class="ri-file-copy-2-line me-2 text-danger fs-16"></i> Bulk Revision
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Read Help Button -->
                    <button type="button" class="btn btn-success d-flex align-items-center px-3" data-bs-toggle="modal" data-bs-target="#helpModal" style="background-color: #198754; border-color: #198754;">
                        <i class="ri-book-read-line me-1"></i> Read Help
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-check-double-line me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ri-error-warning-line me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="ri-alert-line me-1"></i> {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('import_errors'))
    <div class="card border-warning mb-3">
        <div class="card-header bg-warning-subtle text-dark py-2">
            <h6 class="card-title mb-0 fs-13"><i class="ri-alert-line me-1 text-warning"></i> Import Warnings / Errors:</h6>
        </div>
        <div class="card-body p-2" style="max-height: 180px; overflow-y: auto;">
            <ul class="mb-0 ps-3 fs-12 text-muted">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bulk.profile') }}" id="filterForm">
                <!-- Top Filters Row -->
                <div class="row g-2 mb-2">
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Business Unit</label>
                        <select name="business_unit_id" class="form-select form-select-sm">
                            <option value="">All Business Units</option>
                            @foreach($businessUnits as $bu)
                                <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>
                                    {{ $bu->unit_name ?: $bu->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Location</label>
                        <select name="location_id" class="form-select form-select-sm">
                            <option value="">All Locations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Cost Center</label>
                        <select name="cost_center_id" class="form-select form-select-sm">
                            <option value="">All Cost Centers</option>
                            @foreach($costCenters as $cc)
                                <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>
                                    {{ $cc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fs-12 mb-1">Department</label>
                        <select name="department_id" class="form-select form-select-sm">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Bottom Filter Controls Row -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                    <div class="d-flex align-items-center gap-2">
                        <div style="min-width: 250px;">
                            <input type="text" name="search" class="form-control form-control-sm" 
                                   placeholder="All Employees" value="{{ request('search') }}">
                        </div>
                        <button type="submit" class="btn btn-sm text-white px-3 d-flex align-items-center" style="background-color: #566479; border-color: #566479;">
                            <i class="ri-search-line me-1"></i> View
                        </button>
                        @if(request()->anyFilled(['business_unit_id', 'location_id', 'cost_center_id', 'department_id', 'search', 'without_profile']))
                            <a href="{{ route('bulk.profile') }}" class="btn btn-sm btn-link text-muted text-decoration-none">Reset</a>
                        @endif
                    </div>

                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="without_profile" value="1" id="withoutProfileCheck" 
                               {{ request('without_profile') == '1' ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit();">
                        <label class="form-check-label text-dark fs-13" for="withoutProfileCheck">
                            Only records without an active profile
                        </label>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="min-height: 400px;">
                <table class="table table-hover align-middle mb-0" id="workProfileTable">
                    <thead style="background-color: #f1f4f8;">
                        <tr>
                            <th class="ps-3 text-muted fs-11 text-uppercase" style="width: 50px;">SN</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 200px;">EMPLOYEE NAME</th>
                            <th class="text-muted fs-11 text-uppercase text-center" style="min-width: 120px;">EFFECTIVE FROM</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 180px;">LOCATION</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 170px;">COST CENTER</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 160px;">DEPARTMENT</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 140px;">GRADE</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 180px;">DESIGNATION</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 170px;">SHIFT POLICY</th>
                            <th class="text-muted fs-11 text-uppercase" style="min-width: 170px;">WEEK-OFF POLICY</th>
                            <th class="text-center pe-3 text-muted fs-11 text-uppercase" style="width: 60px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $index => $emp)
                        @php
                            $workProfile = $emp->currentWorkProfile ?? $emp->workProfiles->first();
                            $policy = $emp->policy ?? $emp->policies->first();

                            $effDate = $workProfile?->effective_from 
                                ? \Carbon\Carbon::parse($workProfile->effective_from)->format('M-Y')
                                : '-';

                            // Initials for avatar
                            $initials = strtoupper(substr($emp->first_name ?? '', 0, 1) . substr($emp->last_name ?? '', 0, 1));
                            if (empty($initials)) {
                                $initials = 'EM';
                            }

                            // Cycle pastel avatar background colors
                            $colors = ['#e0f2fe', '#fef3c7', '#dcfce7', '#f3e8ff', '#ffe4e6', '#ccfbf1'];
                            $textColors = ['#0369a1', '#b45309', '#15803d', '#7e22ce', '#be123c', '#0f766e'];
                            $colorIndex = ($emp->id % count($colors));
                            $bgColor = $colors[$colorIndex];
                            $textColor = $textColors[$colorIndex];
                        @endphp
                        <tr id="emp_row_{{ $emp->id }}">
                            <td class="ps-3 text-muted fs-12">{{ $employees->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center fw-bold fs-12 flex-shrink-0" 
                                         style="width: 36px; height: 36px; background-color: {{ $bgColor }}; color: {{ $textColor }};">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-13 line-clamp-1">{{ strtoupper($emp->first_name . ' ' . $emp->last_name) }}</div>
                                        <div class="text-muted fs-11">{{ $emp->employee_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border fs-12 px-2 py-1" id="eff_badge_{{ $emp->id }}">
                                    {{ $effDate }}
                                </span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm row-select location-select" data-field="location_id">
                                    <option value="">- Select -</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}" {{ ($workProfile?->location_id == $loc->id) ? 'selected' : '' }}>
                                            {{ $loc->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm row-select cost-center-select" data-field="cost_center_id">
                                    <option value="">- Select -</option>
                                    @foreach($costCenters as $cc)
                                        <option value="{{ $cc->id }}" {{ ($workProfile?->cost_center_id == $cc->id) ? 'selected' : '' }}>
                                            {{ $cc->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm row-select department-select" data-field="department_id">
                                    <option value="">- Select -</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ ($workProfile?->department_id == $dept->id) ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm row-select grade-select" data-field="grade_id">
                                    <option value="">- Select -</option>
                                    @foreach($grades as $grade)
                                        <option value="{{ $grade->id }}" {{ ($workProfile?->grade_id == $grade->id) ? 'selected' : '' }}>
                                            {{ $grade->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm row-select designation-select" data-field="designation_id">
                                    <option value="">- Select -</option>
                                    @foreach($designations as $desig)
                                        <option value="{{ $desig->id }}" {{ ($workProfile?->designation_id == $desig->id) ? 'selected' : '' }}>
                                            {{ $desig->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm row-select shift-policy-select" data-field="shift_policy_id">
                                    <option value="">- Select -</option>
                                    @foreach($shiftPolicies as $sp)
                                        <option value="{{ $sp->id }}" {{ ($policy?->shift_policy_id == $sp->id) ? 'selected' : '' }}>
                                            {{ $sp->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm row-select weekoff-policy-select" data-field="week_off_policy_id">
                                    <option value="">- Select -</option>
                                    @foreach($weekOffPolicies as $wop)
                                        <option value="{{ $wop->id }}" {{ ($policy?->week_off_policy_id == $wop->id) ? 'selected' : '' }}>
                                            {{ $wop->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="text-center pe-3">
                                <button type="button" class="btn btn-sm btn-outline-danger btn-save-row rounded-circle" 
                                        data-emp-id="{{ $emp->id }}" 
                                        data-emp-name="{{ $emp->first_name }} {{ $emp->last_name }}" 
                                        title="Save Work Profile" style="width: 32px; height: 32px; padding: 0;">
                                    <i class="ri-save-3-line fs-15"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="ri-user-search-line fs-36 d-block mb-2 text-secondary"></i>
                                <span>No employees found matching the selected filter criteria.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Note Under Table -->
            <div class="px-3 py-2 border-top bg-light">
                <div class="text-muted fs-12 d-flex align-items-center">
                    <i class="ri-information-fill text-danger me-1 fs-15"></i>
                    <span>Updating from this page will update the latest work profile record of employees.</span>
                </div>
            </div>
        </div>

        @if($employees->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-center">
                {{ $employees->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal 1: Upload Data Modal (Screenshot 1) -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="uploadModalLabel">Upload Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bulk.profile.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body pt-3 pb-4">
                    <div class="row align-items-center">
                        <label class="col-sm-3 col-form-label text-muted fs-13">Select File <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted fs-11 mt-1 d-block">
                                Accepted formats: .xlsx, .xls, .csv. File structure must match template.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-link text-danger text-decoration-none px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn text-white px-3 d-flex align-items-center" style="background-color: #c33838; border-color: #c33838;">
                        <i class="ri-upload-2-line me-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Add Bulk Revision Modal (Screenshot 2) -->
<div class="modal fade" id="bulkRevisionModal" tabindex="-1" aria-labelledby="bulkRevisionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="bulkRevisionModalLabel">Add Bulk Revision</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bulk.profile.revision') }}" method="POST">
                @csrf
                <div class="modal-body pt-3">
                    <!-- Locations -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Locations</label>
                        <div class="col-sm-8">
                            <select name="location_id" class="form-select form-select-sm">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Departments -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Departments</label>
                        <div class="col-sm-8">
                            <select name="department_id" class="form-select form-select-sm">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Effective From -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Effective From</label>
                        <div class="col-sm-8">
                            <div class="row g-2">
                                <div class="col-6">
                                    <select name="effective_month" class="form-select form-select-sm" required>
                                        @foreach(['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $m)
                                            <option value="{{ $m }}" {{ strtoupper(date('M')) == $m ? 'selected' : '' }}>{{ $m }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select name="effective_year" class="form-select form-select-sm" required>
                                        @for($y = (int)date('Y') - 1; $y <= (int)date('Y') + 4; $y++)
                                            <option value="{{ $y }}" {{ (int)date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Callout Alert Box -->
                    <div class="p-3 rounded mb-2" style="background-color: #d8f3f8; border: 1px solid #bce6ef; color: #0c5460; font-size: 12px; line-height: 1.5;">
                        <p class="mb-1">Revision will not be added if it exist for the selected month & year.</p>
                        <p class="mb-0">Profile from latest revision will be copied to the newly created revision.</p>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-link text-danger text-decoration-none px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn text-white px-3" style="background-color: #c33838; border-color: #c33838;">
                        Add Revision
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 3: Download Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="downloadModalLabel">Download Work Profile Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bulk.profile.download') }}" method="GET">
                <div class="modal-body pt-3">
                    <!-- Data As On -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Data As On</label>
                        <div class="col-sm-8">
                            <div class="row g-2">
                                <div class="col-6">
                                    <select name="data_month" class="form-select form-select-sm">
                                        @foreach(['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $m)
                                            <option value="{{ $m }}" {{ strtoupper(date('M')) == $m ? 'selected' : '' }}>{{ $m }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select name="data_year" class="form-select form-select-sm">
                                        @for($y = (int)date('Y') - 1; $y <= (int)date('Y') + 4; $y++)
                                            <option value="{{ $y }}" {{ (int)date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Location</label>
                        <div class="col-sm-8">
                            <select name="location_id" class="form-select form-select-sm">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Cost Center -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Cost Center</label>
                        <div class="col-sm-8">
                            <select name="cost_center_id" class="form-select form-select-sm">
                                <option value="">All Cost Centers</option>
                                @foreach($costCenters as $cc)
                                    <option value="{{ $cc->id }}">{{ $cc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-sm-4 col-form-label text-muted fs-13">Department</label>
                        <div class="col-sm-8">
                            <select name="department_id" class="form-select form-select-sm">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('bulk.profile.download', ['type' => 'blank']) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="ri-file-excel-line me-1 text-success"></i> Download Blank Template
                        </a>
                        <small class="text-muted fs-11">Or export current data below</small>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-link text-danger text-decoration-none" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn text-white px-3 d-flex align-items-center" style="background-color: #c33838; border-color: #c33838;">
                        <i class="ri-download-2-line me-1"></i> Download Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 4: Read Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark" id="helpModalLabel">
                    <i class="ri-information-line text-success me-1"></i> Work Profile (Bulk Updates) Guide
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 fs-14 text-dark" style="line-height: 1.6;">
                <h6 class="fw-bold text-danger mb-2">Introduction</h6>
                <p>The Work Profile (Bulk Updates) page allows HR administrators and managers to efficiently update the work profile details of multiple employees from a single interface. This feature eliminates the need to access individual employee records and ensures consistency across organizational data such as location, department, designation, grade, shift policy, and week-off policy.</p>
                <p class="text-muted"><em>Updates can be performed directly on the screen or through an Excel-based process, making it suitable for both small and large-scale changes.</em></p>

                <hr class="my-3">

                <h6 class="fw-bold text-danger mb-2">Purpose of This Feature</h6>
                <p>The Work Profile section defines how an employee is structured within the organization. Using this page, you can manage and update work-related attributes in bulk, ensuring accurate reporting, payroll alignment, attendance rules, and organizational hierarchy.</p>
                <ul class="mb-3 ps-3">
                    <li>Maintain standardized employee work profiles</li>
                    <li>Apply structural changes efficiently across departments or locations</li>
                    <li>Reduce manual effort and data inconsistencies</li>
                    <li>Ensure real-time updates in employee records</li>
                </ul>

                <hr class="my-3">

                <h6 class="fw-bold text-danger mb-2">Filtering and Viewing Employees</h6>
                <p>At the top of the page, you can filter employees using the following parameters:</p>
                <ul class="mb-3 ps-3">
                    <li><strong>Business Unit</strong></li>
                    <li><strong>Location</strong></li>
                    <li><strong>Cost Center</strong></li>
                    <li><strong>Department</strong></li>
                </ul>
                <p>After applying the required filters, click <strong>View</strong> to display the list of employees. You can also enable the option <em>“Only records without an active profile”</em> to quickly identify employees whose work profiles are incomplete or inactive.</p>

                <hr class="my-3">

                <h6 class="fw-bold text-danger mb-2">Updating Work Profile Details On-Screen</h6>
                <p>Once the employee list is displayed, you can update the following fields directly for each employee:</p>
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <ul class="ps-3 mb-0">
                            <li>Location</li>
                            <li>Cost Center</li>
                            <li>Department</li>
                            <li>Grade</li>
                        </ul>
                    </div>
                    <div class="col-sm-6">
                        <ul class="ps-3 mb-0">
                            <li>Designation</li>
                            <li>Shift Policy</li>
                            <li>Week-Off Policy</li>
                        </ul>
                    </div>
                </div>
                <p>After making the required changes, click the <strong>Save</strong> icon corresponding to the employee row. Any update made from this page will immediately update the latest work profile record of the employee.</p>

                <hr class="my-3">

                <h6 class="fw-bold text-danger mb-2">Bulk Update Options (Excel-Based)</h6>
                <p>For large-scale updates, the system provides Excel-based bulk processing options from the <strong>Options</strong> menu at the top-right corner:</p>
                <ul class="mb-3 ps-3">
                    <li><strong>Download:</strong> Export the work profile template or current data.</li>
                    <li><strong>Upload:</strong> Upload an updated Excel file with revised work profile details.</li>
                    <li><strong>Bulk Revision:</strong> Apply mass revisions when organizational changes impact multiple employees at once.</li>
                </ul>

                <hr class="my-3">

                <div class="alert alert-warning mb-0">
                    <strong>Important Note:</strong> Any update performed on this page will override and update the most recent work profile of the employee. It is recommended to review changes carefully before saving or uploading bulk data.
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Save row via AJAX
    const saveButtons = document.querySelectorAll('.btn-save-row');

    saveButtons.forEach(button => {
        button.addEventListener('click', function () {
            const empId = this.getAttribute('data-emp-id');
            const empName = this.getAttribute('data-emp-name');
            const row = document.getElementById('emp_row_' + empId);

            if (!row) return;

            // Collect values from the row selects
            const locationId = row.querySelector('.location-select')?.value || null;
            const costCenterId = row.querySelector('.cost-center-select')?.value || null;
            const departmentId = row.querySelector('.department-select')?.value || null;
            const gradeId = row.querySelector('.grade-select')?.value || null;
            const designationId = row.querySelector('.designation-select')?.value || null;
            const shiftPolicyId = row.querySelector('.shift-policy-select')?.value || null;
            const weekOffPolicyId = row.querySelector('.weekoff-policy-select')?.value || null;

            const allSelects = row.querySelectorAll('.row-select');

            // Button loading state
            const originalIcon = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

            fetch("{{ route('bulk.profile.update') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    employee_id: empId,
                    location_id: locationId,
                    cost_center_id: costCenterId,
                    department_id: departmentId,
                    grade_id: gradeId,
                    designation_id: designationId,
                    shift_policy_id: shiftPolicyId,
                    week_off_policy_id: weekOffPolicyId
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                button.disabled = false;
                button.innerHTML = '<i class="ri-check-line text-success fs-15"></i>';

                setTimeout(() => {
                    button.innerHTML = originalIcon;
                }, 2000);

                if (data.success) {
                    // Update badge text if returned
                    const badge = document.getElementById('eff_badge_' + empId);
                    if (badge && data.data && data.data.effective_from) {
                        badge.textContent = data.data.effective_from;
                    }

                    // Green flash glow on row selects
                    allSelects.forEach(select => {
                        select.style.borderColor = '#12b76a';
                        select.style.boxShadow = '0 0 0 0.15rem rgba(18, 183, 106, 0.2)';
                        setTimeout(() => {
                            select.style.borderColor = '';
                            select.style.boxShadow = '';
                        }, 2000);
                    });

                    // Toast notification
                    if (typeof window.Swal !== 'undefined') {
                        window.Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message || 'Work profile updated successfully.',
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }
                } else {
                    throw new Error(data.message || 'Error saving work profile');
                }
            })
            .catch(error => {
                button.disabled = false;
                button.innerHTML = originalIcon;

                // Red highlight on selects
                allSelects.forEach(select => {
                    select.style.borderColor = '#d25359';
                });

                const errMsg = error.message || (error.errors ? Object.values(error.errors).flat().join(', ') : 'Unknown error');
                if (typeof window.Swal !== 'undefined') {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: errMsg,
                        showConfirmButton: false,
                        timer: 3500
                    });
                } else {
                    alert('Error: ' + errMsg);
                }
            });
        });
    });
});
</script>
@endsection
