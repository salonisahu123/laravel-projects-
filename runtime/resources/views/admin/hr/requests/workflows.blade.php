@extends('layouts.master')
@section('title') Workflow Requests @endsection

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
    .workflow-container {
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
    .btn-view-toggle {
        background-color: #ffffff;
        color: #475569;
        border: 1px solid #d1d5db;
        height: 38px;
        font-size: 13px;
        font-weight: 500;
        padding: 0 14px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-view-toggle.active {
        background-color: #475569;
        color: #ffffff;
        border-color: #475569;
    }
    .btn-view-toggle:hover:not(.active) {
        background-color: #f8fafc;
        color: #1e293b;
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
    .val-primary {
        font-size: 13px;
        color: #1e293b;
        font-weight: 600;
    }
    .val-secondary {
        font-size: 12px;
        color: #64748b;
    }
    .badge-open {
        background-color: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
    }
    .badge-approved {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
    }
    .badge-rejected {
        background-color: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
    }
    .btn-act-approve {
        background-color: #10b981;
        color: #ffffff;
        border: none;
        height: 30px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 5px;
        padding: 0 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background-color 0.2s;
    }
    .btn-act-approve:hover {
        background-color: #059669;
        color: #ffffff;
    }
    .btn-act-reject {
        background-color: #f59e0b;
        color: #ffffff;
        border: none;
        height: 30px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 5px;
        padding: 0 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background-color 0.2s;
    }
    .btn-act-reject:hover {
        background-color: #d97706;
        color: #ffffff;
    }
    .btn-act-delete {
        background-color: #ef4444;
        color: #ffffff;
        border: none;
        height: 30px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 5px;
        padding: 0 10px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: background-color 0.2s;
    }
    .btn-act-delete:hover {
        background-color: #dc2626;
        color: #ffffff;
    }
    .btn-act-details {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        height: 30px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 5px;
        padding: 0 10px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
    }
    .btn-act-details:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }
    .avatar-sm-sq {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
        border: 1px solid #e2e8f0;
    }
    .empty-state-text {
        font-style: italic;
        color: #64748b;
        font-size: 13px;
        padding: 30px 0;
    }
    .bulk-bar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .table-summary th {
        font-size: 11px;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 600;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 10px 14px;
    }
    .table-summary td {
        font-size: 13px;
        color: #1e293b;
        vertical-align: middle;
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="workflow-container">

    <!-- Top Header & Breadcrumbs matching Screenshot -->
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <ol class="breadcrumb m-0 mb-1 fs-12">
                <li class="breadcrumb-item text-muted">HR Management</li>
                <li class="breadcrumb-item"><a href="{{ route('hr.requests.index') }}" class="text-danger text-decoration-none">Requests</a></li>
                <li class="breadcrumb-item active text-muted">Workflow Requests</li>
            </ol>
            <h4 class="fw-bold mb-1" style="color: #0f172a; font-size: 20px;">Workflow Requests</h4>
            <p class="text-muted mb-0 fs-13">View and approve/reject Workflow requests</p>
        </div>
        
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center shadow-none" data-bs-toggle="modal" data-bs-target="#newWorkflowRequestModal">
                <i class="ri-add-line me-1"></i> New Request
            </button>
            <button type="button" class="btn-help-green shadow-none" data-bs-toggle="modal" data-bs-target="#helpModal">
                <i class="ri-question-line align-middle fs-15"></i> Read Help
            </button>
        </div>
    </div>

    <!-- Main Card Body -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            
            <!-- Filters Form -->
            <form method="GET" action="{{ route('hr.requests.workflows') }}" id="filterForm">
                <input type="hidden" name="view_type" id="viewTypeInput" value="{{ $viewType ?? 'summary' }}">
                
                <!-- Filters Row 1 -->
                <div class="row g-3 mb-3">
                    
                    <!-- Location Filter -->
                    <div class="col-lg-3 col-md-4 col-sm-6">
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

                    <!-- Workflow Filter -->
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="filter-label">Workflow</label>
                        <select name="workflow_id" class="form-select custom-select shadow-none" onchange="document.getElementById('filterForm').submit();">
                            <option value="">All Workflows</option>
                            @foreach($workflows as $wf)
                                <option value="{{ $wf->id }}" {{ (request('workflow_id') == $wf->id || request('workflowid') == $wf->id) ? 'selected' : '' }}>
                                    {{ $wf->workflow_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="filter-label">Status</label>
                        <select name="status" class="form-select custom-select shadow-none" onchange="document.getElementById('filterForm').submit();">
                            <option value="Open" {{ (request('status', 'Open') == 'Open' || request('status') == 'O') ? 'selected' : '' }}>Open ({{ $totalOpen ?? 0 }})</option>
                            <option value="Approved" {{ (request('status') == 'Approved' || request('status') == 'A') ? 'selected' : '' }}>Approved ({{ $totalApproved ?? 0 }})</option>
                            <option value="Rejected" {{ (request('status') == 'Rejected' || request('status') == 'R') ? 'selected' : '' }}>Rejected ({{ $totalRejected ?? 0 }})</option>
                            <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All Requests ({{ $totalAll ?? 0 }})</option>
                        </select>
                    </div>

                    <!-- Date Range Filter -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <label class="filter-label">Date Range <span class="text-danger">•</span></label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="date" name="start_date" class="form-control custom-input shadow-none" 
                                   value="{{ request('start_date', request('date_from')) }}" placeholder="dd-mm-yyyy"
                                   onchange="document.getElementById('filterForm').submit();">
                            <span class="text-muted fs-12">to</span>
                            <input type="date" name="end_date" class="form-control custom-input shadow-none" 
                                   value="{{ request('end_date', request('date_to')) }}" placeholder="dd-mm-yyyy"
                                   onchange="document.getElementById('filterForm').submit();">
                        </div>
                    </div>

                </div>

                <!-- Filters Row 2 (Search, Select All Switch, Summary/Detailed & Records) -->
                <div class="row g-3 align-items-center mb-4">
                    
                    <!-- Search Input & Button -->
                    <div class="col-lg-4 col-md-5 col-sm-12">
                        <div class="d-flex gap-2">
                            <div class="position-relative flex-grow-1">
                                <input type="text" name="search" list="employee_suggestions" 
                                       class="form-control custom-input shadow-none w-100" 
                                       placeholder="All Employees" 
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

                            @if(request()->anyFilled(['location_id', 'workflow_id', 'workflowid', 'start_date', 'end_date', 'date_from', 'date_to', 'search']) || (request('status') && request('status') != 'Open'))
                                <a href="{{ route('hr.requests.workflows') }}" class="btn btn-light border d-inline-flex align-items-center justify-content-center shadow-none" style="height: 38px; border-radius: 6px;" title="Reset Filters">
                                    <i class="ri-refresh-line text-muted"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Select All Switch Toggle matching Screenshot -->
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="form-check form-switch ps-0 d-flex align-items-center gap-2">
                            <input class="form-check-input ms-0 me-2" type="checkbox" id="selectAllSwitch" style="width: 2.2em; height: 1.2em; cursor: pointer;">
                            <label class="form-check-label fs-13 text-secondary fw-medium cursor-pointer" for="selectAllSwitch">Select All</label>
                        </div>
                    </div>

                    <!-- Right Controls: Summary / Detailed Toggle, Per Page, Download -->
                    <div class="col-lg-6 col-md-4 col-sm-12 d-flex justify-content-md-end justify-content-between align-items-center gap-2 flex-wrap">
                        
                        <!-- View Switch Toggle Buttons (Summary vs Detailed) -->
                        <div class="btn-group shadow-none" role="group">
                            <button type="button" class="btn-view-toggle {{ ($viewType ?? 'summary') == 'summary' ? 'active' : '' }}" onclick="switchViewType('summary')">
                                Summary
                            </button>
                            <button type="button" class="btn-view-toggle {{ ($viewType ?? 'summary') == 'detailed' ? 'active' : '' }}" onclick="switchViewType('detailed')">
                                Detailed
                            </button>
                        </div>

                        <!-- Per Page Dropdown -->
                        <select name="per_page" class="form-select custom-select shadow-none" style="width: 120px;" onchange="document.getElementById('filterForm').submit();">
                            <option value="5" {{ ($perPage ?? 5) == 5 ? 'selected' : '' }}>5 records</option>
                            <option value="10" {{ ($perPage ?? 5) == 10 ? 'selected' : '' }}>10 records</option>
                            <option value="25" {{ ($perPage ?? 5) == 25 ? 'selected' : '' }}>25 records</option>
                            <option value="50" {{ ($perPage ?? 5) == 50 ? 'selected' : '' }}>50 records</option>
                            <option value="100" {{ ($perPage ?? 5) == 100 ? 'selected' : '' }}>100 records</option>
                        </select>

                        <!-- Download Excel/CSV -->
                        <a href="{{ route('hr.requests.workflows.export', request()->all()) }}" class="btn-download-dark shadow-none" title="Download Excel/CSV Report">
                            <i class="ri-download-2-line"></i> Download
                        </a>

                    </div>

                </div>

            </form>

            <!-- Bulk Action Floating Bar (when items are checked) -->
            <div id="bulkActionBar" class="bulk-bar" style="display: none;">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-checkbox-circle-fill text-primary fs-18"></i>
                    <span class="fs-13 fw-semibold text-dark"><span id="selectedCount">0</span> workflow requests selected</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center" onclick="openBulkModal('approve')">
                        <i class="ri-check-line me-1"></i> Approve Selected
                    </button>
                    <button type="button" class="btn btn-sm btn-warning text-white d-inline-flex align-items-center" onclick="openBulkModal('reject')">
                        <i class="ri-close-line me-1"></i> Reject Selected
                    </button>
                    <button type="button" class="btn btn-sm btn-danger d-inline-flex align-items-center" onclick="openBulkModal('delete')">
                        <i class="ri-delete-bin-line me-1"></i> Delete Selected
                    </button>
                </div>
            </div>

            <!-- Content Area: Empty State vs Records -->
            @if($requests->isEmpty())
                <!-- Exact Screenshot Message when empty -->
                <div class="empty-state-text">
                    No results found matching your search criteria.
                </div>
            @else
                
                @if(($viewType ?? 'summary') == 'summary')
                    <!-- ================= SUMMARY VIEW ================= -->
                    <div class="table-responsive rounded-3 border">
                        <table class="table table-summary align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 38px;">
                                        <input type="checkbox" class="form-check-input" id="tableHeaderCheck">
                                    </th>
                                    <th>Request #</th>
                                    <th>Workflow</th>
                                    <th>Requested By</th>
                                    <th>Subject / Details</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="text-end" style="min-width: 140px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($requests as $req)
                                    @php
                                        $emp = $req->employeeRecord;
                                        $empName = $emp ? ($emp->first_name . ' ' . $emp->last_name) : ($req->user ? $req->user->name : 'N/A');
                                        $empCode = $emp ? $emp->employee_code : 'N/A';
                                        $initials = strtoupper(substr($empName, 0, 2));
                                        $statusClass = strtolower($req->status) == 'approved' ? 'badge-approved' : (strtolower($req->status) == 'rejected' ? 'badge-rejected' : 'badge-open');
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input row-checkbox" value="{{ $req->id }}">
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-primary fs-13">{{ $req->display_request_no }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2 py-1 fs-12 fw-medium">
                                                {{ $req->workflow ? $req->workflow->workflow_name : ($req->workflow_name ?? 'General Workflow') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-sm-sq flex-shrink-0">{{ $initials }}</div>
                                                <div>
                                                    <div class="val-primary">{{ $empName }}</div>
                                                    <div class="val-secondary">{{ $empCode }} @if($emp && $emp->department) &bull; {{ $emp->department }} @endif</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark fs-13">{{ $req->subject ?: 'Request Details' }}</div>
                                            <div class="text-muted fs-12 text-truncate" style="max-width: 250px;">{{ $req->description ?: '-' }}</div>
                                        </td>
                                        <td>
                                            <div class="fs-12 text-dark fw-medium">
                                                {{ $req->start_date ? $req->start_date->format('d M, Y') : ($req->created_at ? $req->created_at->format('d M, Y') : '-') }}
                                            </div>
                                            <div class="fs-11 text-muted">{{ $req->created_at ? $req->created_at->format('h:i A') : '' }}</div>
                                        </td>
                                        <td>
                                            <span class="fs-12 fw-semibold text-dark">
                                                {{ $req->amount ? '₹ ' . number_format($req->amount, 2) : '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="{{ $statusClass }}">
                                                {{ ucfirst($req->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            @if(in_array(strtolower($req->status), ['open', 'pending', 'o']))
                                                <div class="d-inline-flex gap-1">
                                                    <button type="button" class="btn-act-approve" data-bs-toggle="modal" data-bs-target="#approveModal{{ $req->id }}" title="Approve Request">
                                                        <i class="ri-check-line"></i> Approve
                                                    </button>
                                                    <button type="button" class="btn-act-reject" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}" title="Reject Request">
                                                        <i class="ri-close-line"></i> Reject
                                                    </button>
                                                    <button type="button" class="btn-act-delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}" title="Delete Request">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </div>
                                            @else
                                                <div class="d-inline-flex gap-1">
                                                    <button type="button" class="btn-act-details" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $req->id }}" title="View Details">
                                                        <i class="ri-eye-line"></i> Details
                                                    </button>
                                                    <button type="button" class="btn-act-delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}" title="Delete Request">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else
                    <!-- ================= DETAILED VIEW ================= -->
                    <div class="requests-wrapper">
                        @foreach($requests as $req)
                            @php
                                $emp = $req->employeeRecord;
                                $empName = $emp ? ($emp->first_name . ' ' . $emp->last_name) : ($req->user ? $req->user->name : 'N/A');
                                $empCode = $emp ? $emp->employee_code : 'N/A';
                                $initials = strtoupper(substr($empName, 0, 2));
                                $statusClass = strtolower($req->status) == 'approved' ? 'badge-approved' : (strtolower($req->status) == 'rejected' ? 'badge-rejected' : 'badge-open');
                            @endphp
                            <div class="request-item-card">
                                <div class="row align-items-center g-3">
                                    
                                    <!-- Row Checkbox & Request # -->
                                    <div class="col-lg-2 col-md-3 col-sm-6">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <input type="checkbox" class="form-check-input row-checkbox mt-0" value="{{ $req->id }}">
                                            <span class="fw-bold text-primary fs-14">{{ $req->display_request_no }}</span>
                                        </div>
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-12 fw-medium">
                                            {{ $req->workflow ? $req->workflow->workflow_name : ($req->workflow_name ?? 'General Workflow') }}
                                        </span>
                                    </div>

                                    <!-- Employee Info -->
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-sm-sq flex-shrink-0">{{ $initials }}</div>
                                            <div>
                                                <div class="val-primary">{{ $empName }}</div>
                                                <div class="val-secondary">Code: <strong>{{ $empCode }}</strong></div>
                                                <div class="val-secondary">{{ $emp ? ($emp->department ?: 'General') : '' }} @if($emp && $emp->designation) &bull; {{ $emp->designation }} @endif</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Subject & Details -->
                                    <div class="col-lg-3 col-md-5 col-sm-12">
                                        <div class="col-header-label">REQUEST DETAILS</div>
                                        <div class="val-primary">{{ $req->subject ?: 'Workflow Request' }}</div>
                                        <div class="val-secondary mb-1">{{ $req->description ?: 'No additional notes provided.' }}</div>
                                        @if($req->amount)
                                            <div class="fs-12 text-success fw-semibold"><i class="ri-money-dollar-circle-line"></i> Amount: ₹ {{ number_format($req->amount, 2) }}</div>
                                        @endif
                                        @if($req->attachment)
                                            <div class="mt-1">
                                                <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank" class="btn btn-sm btn-light border py-0 px-2 fs-11 text-decoration-none">
                                                    <i class="ri-attachment-line"></i> View Attachment
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Date & Status -->
                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <div class="col-header-label">REQUESTED ON</div>
                                        <div class="fs-13 text-dark fw-medium">
                                            {{ $req->created_at ? $req->created_at->format('d M, Y') : '-' }}
                                        </div>
                                        <div class="fs-11 text-muted mb-2">{{ $req->created_at ? $req->created_at->format('h:i A') : '' }}</div>
                                        <div>
                                            <span class="{{ $statusClass }}">
                                                {{ ucfirst($req->status) }}
                                            </span>
                                        </div>
                                        @if($req->approver)
                                            <div class="fs-11 text-muted mt-1">By: {{ $req->approver->name }}</div>
                                        @endif
                                    </div>

                                    <!-- Actions -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 text-lg-end text-start">
                                        @if(in_array(strtolower($req->status), ['open', 'pending', 'o']))
                                            <div class="d-flex flex-lg-column flex-row gap-1 justify-content-lg-end">
                                                <button type="button" class="btn-act-approve w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#approveModal{{ $req->id }}">
                                                    <i class="ri-check-line"></i> Approve
                                                </button>
                                                <button type="button" class="btn-act-reject w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}">
                                                    <i class="ri-close-line"></i> Reject
                                                </button>
                                                <button type="button" class="btn-act-delete w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}">
                                                    <i class="ri-delete-bin-line"></i> Delete
                                                </button>
                                            </div>
                                        @else
                                            <div class="d-flex flex-lg-column flex-row gap-1 justify-content-lg-end">
                                                <button type="button" class="btn-act-details w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $req->id }}">
                                                    <i class="ri-eye-line"></i> Details
                                                </button>
                                                <button type="button" class="btn-act-delete w-100 justify-content-center" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}">
                                                    <i class="ri-delete-bin-line"></i> Delete
                                                </button>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="fs-13 text-muted">
                        Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }} of {{ $requests->total() }} entries
                    </div>
                    <div>
                        {{ $requests->links() }}
                    </div>
                </div>

            @endif

        </div>
    </div>

</div>

<!-- ================= MODALS SECTION ================= -->

<!-- Read Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fs-15 fw-bold" id="helpModalLabel">
                    <i class="ri-book-open-line text-success me-1"></i> Workflow Requests Help Guide
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body fs-13 text-secondary p-4">
                <h6 class="fw-bold text-dark mb-2">What are Workflow Requests?</h6>
                <p>Workflow Requests allow employees to submit special business requests that require HR or managerial approval. These can include expense reimbursements, travel authorizations, equipment requisitions, transfer applications, and more.</p>

                <h6 class="fw-bold text-dark mt-3 mb-2">How to manage Workflows:</h6>
                <ul class="ps-3 mb-3">
                    <li><strong>Configure Workflows:</strong> Go to <em>Setup &gt; Master Setup &gt; Workflows</em> to create custom workflows with specific names and guidelines.</li>
                    <li><strong>Reviewing Requests:</strong> Filter by Location, Workflow, or Date Range. Search specific employees by name or employee code.</li>
                    <li><strong>Approving Requests:</strong> Click <em>Approve</em> to sanction the request. You can optionally attach admin remarks.</li>
                    <li><strong>Rejecting Requests:</strong> Click <em>Reject</em> to decline the request with an explanation.</li>
                    <li><strong>Bulk Actions:</strong> Use the <em>Select All</em> toggle switch or individual checkboxes to approve, reject, or delete multiple requests simultaneously.</li>
                </ul>

                <h6 class="fw-bold text-dark mt-3 mb-2">Summary vs Detailed View:</h6>
                <p class="mb-0">Toggle between <strong>Summary</strong> for a compact spreadsheet-style view, or <strong>Detailed</strong> for full employee information, financial figures, and attachment links.</p>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- New Workflow Request Modal (Bonus for fast HR entry / testing) -->
<div class="modal fade" id="newWorkflowRequestModal" tabindex="-1" aria-labelledby="newWorkflowRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('hr.requests.workflows.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fs-15 fw-bold" id="newWorkflowRequestModalLabel">
                        <i class="ri-git-branch-line text-primary me-1"></i> Raise New Workflow Request
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Workflow Type <span class="text-danger">*</span></label>
                        <select name="workflow_id" class="form-select custom-select" required>
                            <option value="">-- Select Workflow --</option>
                            @foreach($workflows as $wf)
                                <option value="{{ $wf->id }}">{{ $wf->workflow_name }}</option>
                            @endforeach
                            @if($workflows->isEmpty())
                                <option value="1">General Request</option>
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select custom-select" required>
                            <option value="">-- Select Employee --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control custom-input" placeholder="e.g. Travel to Mumbai for client demo" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark">Start Date</label>
                            <input type="date" name="start_date" class="form-control custom-input">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark">End Date</label>
                            <input type="date" name="end_date" class="form-control custom-input">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark">Amount (₹)</label>
                            <input type="number" step="0.01" name="amount" class="form-control custom-input" placeholder="0.00">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark">Attachment (Optional)</label>
                            <input type="file" name="attachment" class="form-control custom-input" accept=".pdf,.png,.jpg,.jpeg,.doc,.docx">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Description / Reason</label>
                        <textarea name="description" class="form-control fs-13" rows="3" placeholder="Provide complete details regarding the request..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Action Modal -->
<div class="modal fade" id="bulkConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('hr.requests.workflows.bulk') }}" method="POST" id="bulkActionForm">
                @csrf
                <input type="hidden" name="action" id="bulkActionType" value="">
                <div id="bulkSelectedInputs"></div>

                <div class="modal-body text-center p-4">
                    <div id="bulkIconContainer" class="mb-3">
                        <i class="ri-question-line fs-36 text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2 fs-16" id="bulkModalTitle">Confirm Bulk Action</h5>
                    <p class="text-muted fs-13 mb-3" id="bulkModalSubtitle">Are you sure you want to proceed?</p>

                    <div class="mb-3 text-start" id="bulkRemarkBox">
                        <label class="form-label fs-12 fw-semibold text-dark">Remarks (Optional)</label>
                        <input type="text" name="bulk_remark" class="form-control form-control-sm" placeholder="Enter remarks...">
                    </div>

                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-3" id="bulkSubmitBtn">Confirm</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dynamic Action Modals per item -->
@foreach($requests as $req)
    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('hr.requests.workflows.action', $req->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <div class="modal-body text-center p-4">
                        <div class="text-success mb-3">
                            <i class="ri-checkbox-circle-line" style="font-size: 48px;"></i>
                        </div>
                        <h5 class="fw-bold mb-1 fs-15">Approve Workflow Request?</h5>
                        <p class="text-muted fs-12 mb-3">Request <strong>{{ $req->display_request_no }}</strong> will be marked as Approved.</p>
                        <div class="mb-3 text-start">
                            <label class="form-label fs-11 fw-semibold text-secondary">Approval Remarks</label>
                            <textarea name="admin_remark" class="form-control fs-12" rows="2" placeholder="e.g. Approved as per company policy."></textarea>
                        </div>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success btn-sm px-3">Approve</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('hr.requests.workflows.action', $req->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <div class="modal-body text-center p-4">
                        <div class="text-warning mb-3">
                            <i class="ri-error-warning-line" style="font-size: 48px;"></i>
                        </div>
                        <h5 class="fw-bold mb-1 fs-15">Reject Workflow Request?</h5>
                        <p class="text-muted fs-12 mb-3">Please specify a reason for declining request <strong>{{ $req->display_request_no }}</strong>.</p>
                        <div class="mb-3 text-start">
                            <label class="form-label fs-11 fw-semibold text-secondary">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="admin_remark" class="form-control fs-12" rows="2" placeholder="e.g. Budget limit exceeded / Incomplete receipts." required></textarea>
                        </div>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning text-white btn-sm px-3">Reject</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('hr.requests.workflows.delete', $req->id) }}" method="POST">
                    @csrf
                    <div class="modal-body text-center p-4">
                        <div class="text-danger mb-3">
                            <i class="ri-delete-bin-line" style="font-size: 44px;"></i>
                        </div>
                        <h5 class="fw-bold mb-1 fs-15">Delete Request?</h5>
                        <p class="text-muted fs-12 mb-3">Are you sure you want to delete workflow request <strong>{{ $req->display_request_no }}</strong>? This action cannot be undone.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger btn-sm px-3">Delete</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fs-15 fw-bold">
                        <i class="ri-file-list-line text-primary me-1"></i> Request #{{ $req->display_request_no }}
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 fs-13">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Workflow</span>
                            <span class="fw-semibold text-dark">{{ $req->workflow ? $req->workflow->workflow_name : ($req->workflow_name ?? 'Workflow') }}</span>
                        </div>
                        <div class="col-6">
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Status</span>
                            <span class="{{ strtolower($req->status) == 'approved' ? 'badge-approved' : (strtolower($req->status) == 'rejected' ? 'badge-rejected' : 'badge-open') }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </div>
                        <div class="col-6">
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Requested By</span>
                            <span class="fw-medium text-dark">{{ $req->employeeRecord ? ($req->employeeRecord->first_name . ' ' . $req->employeeRecord->last_name) : ($req->user ? $req->user->name : 'N/A') }}</span>
                            <span class="text-muted fs-11 d-block">{{ $req->employeeRecord ? $req->employeeRecord->employee_code : '' }}</span>
                        </div>
                        <div class="col-6">
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Request Date</span>
                            <span class="fw-medium text-dark">{{ $req->created_at ? $req->created_at->format('d M, Y h:i A') : '-' }}</span>
                        </div>
                    </div>

                    <div class="border-top pt-3 mb-3">
                        <span class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Subject & Details</span>
                        <div class="fw-bold text-dark fs-14 mb-1">{{ $req->subject ?: 'Workflow Request' }}</div>
                        <p class="text-secondary bg-light p-3 rounded mb-2">{{ $req->description ?: 'No additional notes provided.' }}</p>
                        @if($req->amount)
                            <div class="fw-semibold text-success fs-13 mb-1"><i class="ri-money-dollar-circle-line"></i> Amount: ₹ {{ number_format($req->amount, 2) }}</div>
                        @endif
                        @if($req->attachment)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary fs-12">
                                    <i class="ri-download-line me-1"></i> Download Attached Document
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($req->approver || $req->admin_remark)
                        <div class="border-top pt-3">
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Action Audit Trail</span>
                            @if($req->approver)
                                <div class="fs-12 text-dark">Action By: <strong>{{ $req->approver->name }}</strong> on {{ $req->approved_at ? $req->approved_at->format('d M, Y h:i A') : '' }}</div>
                            @endif
                            @if($req->admin_remark)
                                <div class="fs-12 text-muted mt-1">Remark: <em>"{{ $req->admin_remark }}"</em></div>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    function switchViewType(type) {
        document.getElementById('viewTypeInput').value = type;
        document.getElementById('filterForm').submit();
    }

    // Checkbox and Select All logic
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllSwitch = document.getElementById('selectAllSwitch');
        const tableHeaderCheck = document.getElementById('tableHeaderCheck');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const bulkActionBar = document.getElementById('bulkActionBar');
        const selectedCount = document.getElementById('selectedCount');

        function updateSelectionState() {
            const checkedRows = document.querySelectorAll('.row-checkbox:checked');
            const totalRows = rowCheckboxes.length;
            const count = checkedRows.length;

            if (selectedCount) {
                selectedCount.textContent = count;
            }

            if (count > 0) {
                if (bulkActionBar) bulkActionBar.style.display = 'flex';
            } else {
                if (bulkActionBar) bulkActionBar.style.display = 'none';
            }

            const allChecked = totalRows > 0 && count === totalRows;
            if (selectAllSwitch) selectAllSwitch.checked = allChecked;
            if (tableHeaderCheck) tableHeaderCheck.checked = allChecked;
        }

        if (selectAllSwitch) {
            selectAllSwitch.addEventListener('change', function() {
                const isChecked = this.checked;
                rowCheckboxes.forEach(cb => cb.checked = isChecked);
                if (tableHeaderCheck) tableHeaderCheck.checked = isChecked;
                updateSelectionState();
            });
        }

        if (tableHeaderCheck) {
            tableHeaderCheck.addEventListener('change', function() {
                const isChecked = this.checked;
                rowCheckboxes.forEach(cb => cb.checked = isChecked);
                if (selectAllSwitch) selectAllSwitch.checked = isChecked;
                updateSelectionState();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateSelectionState);
        });
    });

    function openBulkModal(action) {
        const checkedRows = document.querySelectorAll('.row-checkbox:checked');
        if (checkedRows.length === 0) {
            alert('Please select at least one request.');
            return;
        }

        const bulkSelectedInputs = document.getElementById('bulkSelectedInputs');
        bulkSelectedInputs.innerHTML = '';
        checkedRows.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_ids[]';
            input.value = cb.value;
            bulkSelectedInputs.appendChild(input);
        });

        document.getElementById('bulkActionType').value = action;
        const modalTitle = document.getElementById('bulkModalTitle');
        const modalSub = document.getElementById('bulkModalSubtitle');
        const submitBtn = document.getElementById('bulkSubmitBtn');
        const remarkBox = document.getElementById('bulkRemarkBox');

        if (action === 'approve') {
            modalTitle.textContent = 'Approve Selected Requests?';
            modalSub.textContent = `You are about to approve ${checkedRows.length} workflow request(s).`;
            submitBtn.textContent = 'Approve All';
            submitBtn.className = 'btn btn-success btn-sm px-3';
            if (remarkBox) remarkBox.style.display = 'block';
        } else if (action === 'reject') {
            modalTitle.textContent = 'Reject Selected Requests?';
            modalSub.textContent = `You are about to reject ${checkedRows.length} workflow request(s).`;
            submitBtn.textContent = 'Reject All';
            submitBtn.className = 'btn btn-warning text-white btn-sm px-3';
            if (remarkBox) remarkBox.style.display = 'block';
        } else if (action === 'delete') {
            modalTitle.textContent = 'Delete Selected Requests?';
            modalSub.textContent = `Warning: You are about to permanently delete ${checkedRows.length} request(s).`;
            submitBtn.textContent = 'Delete All';
            submitBtn.className = 'btn btn-danger btn-sm px-3';
            if (remarkBox) remarkBox.style.display = 'none';
        }

        const modal = new bootstrap.Modal(document.getElementById('bulkConfirmModal'));
        modal.show();
    }
</script>

@endsection
