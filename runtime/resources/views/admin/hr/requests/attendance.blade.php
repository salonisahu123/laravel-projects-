@extends('layouts.master')
@section('title') Missed Punch Requests @endsection

@section('content')

<!-- Toast / Alerts -->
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
    .missed-punch-container {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .filter-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 4px;
        display: block;
    }
    .custom-input, .custom-select {
        height: 38px;
        font-size: 13px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        color: #1f2937;
        background-color: #ffffff;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .custom-input:focus, .custom-select:focus {
        border-color: #00a884;
        box-shadow: 0 0 0 2px rgba(0, 168, 132, 0.15);
        outline: none;
    }
    .btn-search-dark {
        background-color: #334155;
        color: #ffffff;
        border: none;
        height: 38px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-search-dark:hover {
        background-color: #1e293b;
        color: #ffffff;
    }
    .btn-download-dark {
        background-color: #475569;
        color: #ffffff;
        border: none;
        height: 38px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: background-color 0.2s;
    }
    .btn-download-dark:hover {
        background-color: #334155;
        color: #ffffff;
    }
    .btn-help-green {
        background-color: #00b074;
        color: #ffffff;
        border: none;
        height: 34px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s;
    }
    .btn-help-green:hover {
        background-color: #009663;
        color: #ffffff;
    }
    .request-item-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px 20px;
        margin-bottom: 12px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .request-item-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }
    .col-header-label {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 500;
        margin-bottom: 4px;
    }
    .req-number {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }
    .req-time {
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
    }
    .emp-name-text {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }
    .emp-bio-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 2px;
    }
    .emp-reason-text {
        font-size: 12px;
        color: #475569;
        margin-top: 3px;
    }
    .emp-date-text {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 2px;
    }
    .badge-open {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        font-weight: 500;
        font-size: 12px;
        padding: 4px 14px;
        border-radius: 9999px;
    }
    .badge-approved {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-weight: 500;
        font-size: 12px;
        padding: 4px 14px;
        border-radius: 9999px;
    }
    .badge-rejected {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-weight: 500;
        font-size: 12px;
        padding: 4px 14px;
        border-radius: 9999px;
    }
    .btn-act-approve {
        background-color: #00a884;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 16px;
        width: 100%;
        transition: background-color 0.2s;
    }
    .btn-act-approve:hover {
        background-color: #008f70;
        color: #ffffff;
    }
    .btn-act-reject {
        background-color: #d4a373;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        width: 100%;
        transition: background-color 0.2s;
    }
    .btn-act-reject:hover {
        background-color: #c28e5d;
        color: #ffffff;
    }
    .btn-act-delete {
        background-color: #e11d48;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        width: 100%;
        transition: background-color 0.2s;
    }
    .btn-act-delete:hover {
        background-color: #be123c;
        color: #ffffff;
    }
</style>

<div class="missed-punch-container">

    <!-- Top Header & Breadcrumbs -->
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <ol class="breadcrumb m-0 mb-1 fs-12">
                <li class="breadcrumb-item text-muted">HR Management</li>
                <li class="breadcrumb-item"><a href="{{ route('hr.requests.index') }}" class="text-danger text-decoration-none">Requests</a></li>
                <li class="breadcrumb-item active text-muted">Missed Punch Requests</li>
            </ol>
            <h4 class="fw-bold mb-1" style="color: #0f172a; font-size: 20px;">Missed Punch Requests</h4>
            <p class="text-muted mb-0 fs-13">View missed punch requests and take action</p>
        </div>
        
        <div>
            <button type="button" class="btn-help-green shadow-none" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-question-line align-middle fs-15"></i> Read Help
            </button>
        </div>
    </div>

    <!-- Main Card Body -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            
            <!-- Filters Form -->
            <form method="GET" action="{{ route('hr.requests.attendance') }}" id="filterForm">
                
                <!-- Filters Row 1 -->
                <div class="row g-3 mb-3">
                    
                    <!-- Location Filter -->
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <label class="filter-label">Location</label>
                        <select name="location_id" class="form-select custom-select shadow-none" onchange="document.getElementById('filterForm').submit();">
                            <option value="">All Locations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <label class="filter-label">Status</label>
                        <select name="status" class="form-select custom-select shadow-none" onchange="document.getElementById('filterForm').submit();">
                            <option value="Open" {{ request('status', 'Open') == 'Open' ? 'selected' : '' }}>Open ({{ $totalOpen ?? 0 }})</option>
                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved ({{ $totalApproved ?? 0 }})</option>
                            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected ({{ $totalRejected ?? 0 }})</option>
                            <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All Requests ({{ $totalAll ?? 0 }})</option>
                        </select>
                    </div>

                    <!-- Date Range Filter -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <label class="filter-label">Date Range <span class="text-danger">•</span></label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="date" name="start_date" class="form-control custom-input shadow-none" 
                                   value="{{ request('start_date') }}" placeholder="dd-mm-yyyy"
                                   onchange="document.getElementById('filterForm').submit();">
                            <span class="text-muted fs-12">to</span>
                            <input type="date" name="end_date" class="form-control custom-input shadow-none" 
                                   value="{{ request('end_date') }}" placeholder="dd-mm-yyyy"
                                   onchange="document.getElementById('filterForm').submit();">
                        </div>
                    </div>

                </div>

                <!-- Filters Row 2 (Search, Clear & Download) -->
                <div class="row g-3 align-items-center mb-4">
                    
                    <div class="col-lg-5 col-md-6 col-sm-12">
                        <div class="d-flex gap-2">
                            <div class="position-relative flex-grow-1">
                                <input type="text" name="search" list="employee_suggestions" 
                                       class="form-control custom-input shadow-none w-100" 
                                       placeholder="Search name or code" 
                                       value="{{ request('search') }}" autocomplete="off">
                                <datalist id="employee_suggestions">
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})">
                                    @endforeach
                                </datalist>
                            </div>

                            <button type="submit" class="btn-search-dark shadow-none flex-shrink-0">
                                <i class="ri-search-line"></i> Search
                            </button>

                            @if(request()->anyFilled(['location_id', 'start_date', 'end_date', 'search']) || (request('status') && request('status') != 'Open'))
                                <a href="{{ route('hr.requests.attendance') }}" class="btn btn-light border d-inline-flex align-items-center justify-content-center shadow-none" style="height: 38px; border-radius: 6px;" title="Reset Filters">
                                    <i class="ri-refresh-line text-muted"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-7 col-md-6 col-sm-12 d-flex justify-content-md-end justify-content-between align-items-center gap-2">
                        
                        <!-- Download Excel Button -->
                        <a href="{{ route('hr.requests.attendance.export', request()->all()) }}" class="btn-download-dark shadow-none">
                            <i class="ri-download-2-line"></i> Download
                        </a>

                        <!-- Per Page Records Dropdown -->
                        <select name="per_page" class="form-select custom-select shadow-none" style="width: 120px;" onchange="document.getElementById('filterForm').submit();">
                            <option value="5" {{ ($perPage ?? 5) == 5 ? 'selected' : '' }}>5 records</option>
                            <option value="10" {{ ($perPage ?? 5) == 10 ? 'selected' : '' }}>10 records</option>
                            <option value="25" {{ ($perPage ?? 5) == 25 ? 'selected' : '' }}>25 records</option>
                            <option value="50" {{ ($perPage ?? 5) == 50 ? 'selected' : '' }}>50 records</option>
                            <option value="100" {{ ($perPage ?? 5) == 100 ? 'selected' : '' }}>100 records</option>
                        </select>

                    </div>

                </div>

            </form>

            <!-- Requests List -->
            <div class="requests-wrapper">
                @forelse($requests as $req)
                    @php
                        $user = $req->employee;
                        $employee = $user ? $user->employee : null;
                        $empName = $employee ? trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')) : ($user->name ?? 'Unknown');
                        $empCode = $employee->employee_code ?? ($user->email ?? 'N/A');
                        $biometricCode = $employee && $employee->profile && $employee->profile->biometric_code 
                            ? $employee->profile->biometric_code 
                            : ($employee->employee_code ?? 'N/A');
                        
                        $isPending = in_array(strtolower($req->status), ['open', 'pending']);
                        $isApproved = strtolower($req->status) == 'approved';
                        
                        // Parse dates/times safely
                        $missedDate = $req->attendance_date ? \Carbon\Carbon::parse($req->attendance_date)->format('d-M-Y') : 'N/A';
                        $punchInStr = $req->requested_punch_in ? \Carbon\Carbon::parse($req->requested_punch_in)->format('H:i:s') : '00:00:00';
                        $punchInTimeOnly = $req->requested_punch_in ? \Carbon\Carbon::parse($req->requested_punch_in)->format('H:i') : '09:30';
                        $punchOutTimeOnly = $req->requested_punch_out ? \Carbon\Carbon::parse($req->requested_punch_out)->format('H:i') : '18:30';
                    @endphp

                    <div class="request-item-card">
                        <div class="row align-items-center g-3">
                            
                            <!-- Request # -->
                            <div class="col-xl-1 col-lg-1 col-md-2 col-4">
                                <div class="col-header-label">Request #</div>
                                <div class="req-number">{{ $req->id }}</div>
                            </div>

                            <!-- Missed Punch Time -->
                            <div class="col-xl-2 col-lg-3 col-md-3 col-8">
                                <div class="col-header-label">Missed Punch Time</div>
                                <div class="req-time">
                                    {{ $missedDate }} 
                                    <span class="d-inline-block">{{ $punchInStr }}</span>
                                </div>
                            </div>

                            <!-- Requested By -->
                            <div class="col-xl-5 col-lg-4 col-md-4 col-12">
                                <div class="col-header-label">Requested By</div>
                                <div class="emp-name-text">
                                    {{ strtoupper($empName) }} ({{ $empCode }})
                                </div>
                                <div class="emp-bio-text">
                                    Biometric Code: <span class="fw-semibold text-dark">{{ $biometricCode }}</span>
                                </div>
                                <div class="emp-reason-text">
                                    {{ $req->reason ?: 'Punching missing' }}
                                </div>
                                <div class="emp-date-text">
                                    - {{ \Carbon\Carbon::parse($req->created_at)->format('d-M-Y H:i:s') }}
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="col-xl-2 col-lg-2 col-md-1 col-6 text-md-center">
                                @if($isPending)
                                    <span class="badge-open">Open</span>
                                @elseif($isApproved)
                                    <span class="badge-approved">Approved</span>
                                @else
                                    <span class="badge-rejected">Rejected</span>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="col-xl-2 col-lg-2 col-md-2 col-6 text-end">
                                @if($isPending)
                                    <!-- Row 1: Approve Button -->
                                    <button type="button" class="btn-act-approve mb-2 shadow-none" 
                                            data-bs-toggle="modal" data-bs-target="#approveModal{{ $req->id }}">
                                        Approve
                                    </button>
                                    
                                    <!-- Row 2: Reject & Delete Side-by-Side -->
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn-act-reject shadow-none" 
                                                data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}">
                                            Reject
                                        </button>
                                        <button type="button" class="btn-act-delete shadow-none" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}">
                                            Delete
                                        </button>
                                    </div>
                                @else
                                    <div class="d-flex flex-column align-items-end gap-1">
                                        <span class="text-muted fs-11">
                                            {{ ucfirst($req->status) }}
                                            @if($req->approved_at)
                                                on {{ \Carbon\Carbon::parse($req->approved_at)->format('d-M-Y') }}
                                            @endif
                                        </span>
                                        <button type="button" class="btn-act-delete shadow-none" style="width: auto; padding: 2px 10px; font-size: 11px;"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}">
                                            <i class="ri-delete-bin-line align-middle me-1"></i> Delete
                                        </button>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>

                    <!-- Approve Modal -->
                    <div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('hr.requests.attendance.action', $req->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="approve">
                                    
                                    <div class="modal-header bg-light py-3 border-bottom">
                                        <h5 class="modal-title fs-15 fw-bold text-dark">
                                            <i class="ri-checkbox-circle-line text-success align-middle me-1"></i> Approve Missed Punch Request #{{ $req->id }}
                                        </h5>
                                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body p-4">
                                        
                                        <div class="bg-light p-3 rounded mb-3 border">
                                            <div class="fs-13 fw-semibold text-dark">{{ $empName }} ({{ $empCode }})</div>
                                            <div class="text-muted fs-12 mt-1">Biometric Code: <strong>{{ $biometricCode }}</strong></div>
                                            <div class="text-muted fs-12 mt-1">Attendance Date: <strong>{{ $missedDate }}</strong></div>
                                            @if($req->reason)
                                                <div class="text-muted fs-12 mt-1">Employee Note: <em>"{{ $req->reason }}"</em></div>
                                            @endif
                                        </div>

                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label fs-12 text-muted fw-semibold">Punch In Time</label>
                                                <input type="time" name="punch_in" class="form-control custom-input shadow-none" 
                                                       value="{{ $punchInTimeOnly }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label fs-12 text-muted fw-semibold">Punch Out Time</label>
                                                <input type="time" name="punch_out" class="form-control custom-input shadow-none" 
                                                       value="{{ $punchOutTimeOnly }}" required>
                                            </div>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label fs-12 text-muted fw-semibold">Admin Remark</label>
                                            <textarea name="admin_remark" class="form-control shadow-none fs-13" rows="2" 
                                                      placeholder="e.g. Approved and marked present"></textarea>
                                        </div>

                                    </div>

                                    <div class="modal-footer bg-light py-2 border-top">
                                        <button type="button" class="btn btn-light btn-sm px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-sm text-white px-4 shadow-none fw-semibold" style="background-color: #00a884;">
                                            Approve & Mark Present
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Reject Modal -->
                    <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('hr.requests.attendance.action', $req->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    
                                    <div class="modal-header bg-light py-3 border-bottom">
                                        <h5 class="modal-title fs-15 fw-bold text-dark">
                                            <i class="ri-close-circle-line text-warning align-middle me-1"></i> Reject Missed Punch Request #{{ $req->id }}
                                        </h5>
                                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body p-4">
                                        <p class="fs-13 text-muted mb-3">
                                            Are you sure you want to reject this request for <strong>{{ $empName }}</strong> on <strong>{{ $missedDate }}</strong>?
                                        </p>
                                        <div class="mb-2">
                                            <label class="form-label fs-12 text-muted fw-semibold">Reason for Rejection <span class="text-danger">*</span></label>
                                            <textarea name="admin_remark" class="form-control shadow-none fs-13" rows="3" 
                                                      placeholder="Provide reason for rejection" required></textarea>
                                        </div>
                                    </div>

                                    <div class="modal-footer bg-light py-2 border-top">
                                        <button type="button" class="btn btn-light btn-sm px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-sm text-white px-4 shadow-none fw-semibold" style="background-color: #d4a373;">
                                            Reject Request
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('hr.requests.attendance.delete', $req->id) }}" method="POST">
                                    @csrf
                                    
                                    <div class="modal-header bg-light py-3 border-bottom">
                                        <h5 class="modal-title fs-15 fw-bold text-danger">
                                            <i class="ri-delete-bin-line align-middle me-1"></i> Delete Request #{{ $req->id }}
                                        </h5>
                                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body p-4 text-center">
                                        <div class="avatar-sm bg-danger-subtle rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 48px; height: 48px;">
                                            <i class="ri-delete-bin-5-line fs-24 text-danger"></i>
                                        </div>
                                        <h6 class="fs-14 fw-bold mb-2">Delete this missed punch record?</h6>
                                        <p class="fs-13 text-muted mb-0">
                                            Are you sure you want to delete missed punch request <strong>#{{ $req->id }}</strong> for <strong>{{ $empName }}</strong> on <strong>{{ $missedDate }}</strong>? This action cannot be undone.
                                        </p>
                                    </div>

                                    <div class="modal-footer bg-light py-2 border-top justify-content-center">
                                        <button type="button" class="btn btn-light btn-sm px-4 shadow-none" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-sm text-white px-4 shadow-none fw-semibold" style="background-color: #e11d48;">
                                            Yes, Delete
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                @empty
                    <div class="text-center py-5 bg-white rounded border">
                        <div class="avatar-lg bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 54px; height: 54px;">
                            <i class="ri-inbox-line fs-26 text-muted"></i>
                        </div>
                        <h6 class="fs-14 fw-semibold text-dark">No Missed Punch Requests Found</h6>
                        <p class="text-muted fs-13 mb-3">There are no missed punch requests matching your current filter criteria.</p>
                        @if(request()->anyFilled(['location_id', 'start_date', 'end_date', 'search']) || (request('status') && request('status') != 'Open'))
                            <a href="{{ route('hr.requests.attendance') }}" class="btn btn-sm btn-outline-secondary px-3">
                                <i class="ri-refresh-line me-1"></i> Clear Filters
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if(method_exists($requests, 'links') && $requests->hasPages())
                <div class="d-flex align-items-center justify-content-between mt-4">
                    <div class="text-muted fs-12">
                        Showing {{ $requests->firstItem() }} to {{ $requests->lastItem() }} of {{ $requests->total() }} entries
                    </div>
                    <div>
                        {{ $requests->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light py-3 border-bottom">
                <h5 class="modal-title fs-15 fw-bold text-dark">
                    <i class="ri-information-line text-success align-middle me-1"></i> How Missed Punch Requests Work
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 fs-13 text-secondary">
                <h6 class="fw-bold text-dark mb-2">1. Employee Submission (Mobile App)</h6>
                <p class="mb-3">When an employee forgets to punch on the biometric machine or is on an outdoor visit, they submit a Missing Punch Request via their mobile application.</p>

                <h6 class="fw-bold text-dark mb-2">2. HR Review & Actions</h6>
                <ul class="mb-3 ps-3">
                    <li><strong class="text-success">Approve:</strong> Confirms the punch times and automatically marks the employee as <strong>Present</strong> in Daily Attendance.</li>
                    <li><strong class="text-warning">Reject:</strong> Rejects the request with an explanatory note sent to the employee.</li>
                    <li><strong class="text-danger">Delete:</strong> Permanently removes the request record.</li>
                </ul>

                <h6 class="fw-bold text-dark mb-2">3. Automatic App Notification</h6>
                <p class="mb-0">Whenever you approve or reject a request, the employee instantly receives an in-app notification on their mobile device.</p>
            </div>
            <div class="modal-footer bg-light py-2 border-top">
                <button type="button" class="btn btn-secondary btn-sm px-4 shadow-none" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection
