@extends('layouts.master')
@section('title') Leave Requests @endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<style>
    .breadcrumb-text { font-size: 11px; color: #6c757d; margin-bottom: 5px; display: block; }
    .breadcrumb-text a { color: #d63384; text-decoration: none; }
    .page-title { font-size: 16px; font-weight: 600; color: #343a40; margin-bottom: 2px; }
    .page-subtitle { font-size: 12px; color: #6c757d; }
    
    .filter-label { font-size: 11px; color: #6c757d; font-weight: 500; margin-bottom: 4px; }
    .custom-input { font-size: 12px; border-color: #dee2e6; color: #495057; border-radius: 4px; padding: 4px 8px; height: 28px; }
    .custom-btn { height: 28px; padding: 0 12px; font-size: 12px; border-radius: 4px; display: inline-flex; align-items: center; }
    .btn-search { background-color: #6c757d; color: white; border: none; }
    .btn-search:hover { background-color: #5a6268; color: white; }
    .btn-read-help { background-color: #20c997; color: white; border: none; font-size: 11px; padding: 4px 10px; border-radius: 4px; }
    
    .request-card {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .badge-open { background-color: #ffedd5; color: #c2410c; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .badge-approved { background-color: #dcfce7; color: #15803d; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .badge-rejected { background-color: #fee2e2; color: #b91c1c; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; }

    .btn-approve-sm { background-color: #10b981; color: white; border: none; font-size: 11px; padding: 4px 12px; border-radius: 4px; margin-bottom: 4px; width: 70px; display: block;}
    .btn-approve-sm:hover { background-color: #059669; color: white; }
    .btn-reject-sm { background-color: #f59e0b; color: white; border: none; font-size: 11px; padding: 4px 12px; border-radius: 4px; margin-bottom: 4px; width: 70px; display: block;}
    .btn-reject-sm:hover { background-color: #d97706; color: white; }
    .btn-delete-sm { background-color: #ef4444; color: white; border: none; font-size: 11px; padding: 4px 12px; border-radius: 4px; width: 70px; display: block;}
    .btn-delete-sm:hover { background-color: #dc2626; color: white; }
    
    .attachment-btn { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; background-color: #6c757d; color: white; border-radius: 4px; text-decoration: none; margin-top: 5px; }
    .attachment-btn:hover { background-color: #5a6268; color: white; }
</style>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1 fs-11">
                    <li class="breadcrumb-item text-muted">HR Management</li>
                    <li class="breadcrumb-item"><a href="{{ route('hr.requests.index') }}" class="text-danger text-decoration-none">Requests</a></li>
                    <li class="breadcrumb-item active">Leave Requests</li>
                </ol>
                <h4 class="mb-sm-0">Leave Requests</h4>
                <p class="text-muted mb-0 fs-13 mt-1">View leave requests and take action</p>
            </div>
            
            <div class="page-title-right">
                <button class="btn btn-success btn-sm"><i class="ri-question-line align-middle me-1"></i> Read Help</button>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body p-4">
        
        <!-- Filters Form -->
        <form method="GET" action="{{ route('hr.requests.leave') }}" id="filterForm">
            <!-- Filters Row 1 -->
            <div class="row g-3 mb-3">
                <div class="col-md-2">
                    <label class="form-label fs-12 text-muted mb-1">Location</label>
                    <select name="location_id" class="form-select form-select-sm shadow-none" onchange="document.getElementById('filterForm').submit();">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fs-12 text-muted mb-1">Leave Type</label>
                    <select name="leave_type_id" class="form-select form-select-sm shadow-none" onchange="document.getElementById('filterForm').submit();">
                        <option value="">All Leaves</option>
                        @foreach($leaveTypes as $type)
                            <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fs-12 text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm shadow-none" onchange="document.getElementById('filterForm').submit();">
                        <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                        <option value="Open" {{ request('status', 'Open') == 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fs-12 text-muted mb-1">Date Range</label>
                    <div class="d-flex gap-2">
                        <input type="date" name="start_date" class="form-control form-control-sm shadow-none" value="{{ request('start_date') }}" onchange="document.getElementById('filterForm').submit();">
                        <input type="date" name="end_date" class="form-control form-control-sm shadow-none" value="{{ request('end_date') }}" onchange="document.getElementById('filterForm').submit();">
                    </div>
                </div>
            </div>

        <!-- Filters Row 2 -->
        <div class="row g-3 align-items-end mb-4">
            <div class="col-md-4">
                <div class="d-flex gap-2">
                    <input type="text" name="search" list="employee_suggestions" class="form-control form-control-sm shadow-none w-100" placeholder="Search name or code" value="{{ request('search') }}" autocomplete="off">
                    <datalist id="employee_suggestions">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})">
                        @endforeach
                    </datalist>
                    <button type="submit" class="btn btn-secondary btn-sm px-3 flex-shrink-0"><i class="ri-search-line me-1"></i> Search</button>
                    @if(request()->anyFilled(['location_id', 'leave_type_id', 'status', 'start_date', 'end_date', 'search']))
                        <a href="{{ route('hr.requests.leave') }}" class="btn btn-light btn-sm px-3 flex-shrink-0" title="Clear Filters"><i class="ri-close-line"></i></a>
                    @endif
                </div>
            </div>
            <div class="col-md-8 d-flex justify-content-end gap-2">
                <a href="{{ route('hr.requests.leave.export', request()->all()) }}" class="btn btn-outline-secondary btn-sm px-3 d-inline-flex align-items-center text-decoration-none"><i class="ri-download-2-line me-1"></i> Download</a>
                <select class="form-select form-select-sm shadow-none" style="width: auto;">
                    <option>5 records</option>
                    <option>10 records</option>
                    <option>50 records</option>
                </select>
            </div>
        </div>
        </form>

        <!-- Request List -->
        <div class="request-list">
            @forelse($requests as $req)
                <div class="card border mb-3 shadow-none">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center flex-wrap gap-4">
                            <!-- Request # -->
                            <div style="width: 80px;" class="text-center">
                                <p class="text-muted fs-11 mb-1">Request #</p>
                                <h6 class="fs-13 mb-1">{{ $req->id }}</h6>
                                @if($req->attachment)
                                    <a href="{{ asset('storage/'.$req->attachment) }}" target="_blank" class="attachment-btn" title="Download Attachment">
                                        <i class="ri-download-line"></i>
                                    </a>
                                @endif
                            </div>
                            
                            <!-- Date Range & Leave Type -->
                            <div style="width: 200px;">
                                <p class="text-muted fs-11 mb-1">Date Range</p>
                                <h6 class="fs-13 mb-0">
                                    @if($req->from_date == $req->to_date)
                                        {{ \Carbon\Carbon::parse($req->from_date)->format('d-M-Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($req->from_date)->format('d-M-Y') }} - {{ \Carbon\Carbon::parse($req->to_date)->format('d-M-Y') }}
                                    @endif
                                </h6>
                                <p class="text-dark fw-medium fs-12 mb-0 mt-1">{{ $req->leaveType->name ?? 'N/A' }}</p>
                            </div>
                            
                            <!-- Requested By & Details -->
                            <div class="flex-grow-1">
                                <p class="text-muted fs-11 mb-1">Requested By</p>
                                <h6 class="fs-13 mb-0">{{ strtoupper($req->employee->employee->first_name ?? ($req->employee->name ?? 'N/A')) }} {{ strtoupper($req->employee->employee->last_name ?? '') }} ({{ $req->employee->employee->employee_code ?? '' }})</h6>
                                <p class="text-dark fw-medium fs-12 mb-0 mt-1">{{ $req->reason ?? 'N/A' }}</p>
                                <p class="text-muted fs-11 mb-1">- {{ \Carbon\Carbon::parse($req->created_at)->format('d-M-Y H:i:s') }}</p>
                                <p class="text-muted fs-11 mb-0 mt-2">Manager: {{ $req->employee->employee->manager->first_name ?? 'N/A' }} {{ $req->employee->employee->manager->last_name ?? '' }}</p>
                                <p class="text-muted fs-11 mb-0">HR Manager: N/A</p>
                            </div>
                            
                            <!-- Status -->
                            <div class="text-center" style="width: 100px;">
                                @if(strtolower($req->status) == 'pending' || strtolower($req->status) == 'open')
                                    <span class="badge bg-warning-subtle text-warning px-3 py-1 fs-11 rounded-pill">Open</span>
                                @elseif(strtolower($req->status) == 'approved')
                                    <span class="badge bg-success-subtle text-success px-3 py-1 fs-11 rounded-pill">Approved</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger px-3 py-1 fs-11 rounded-pill">Rejected</span>
                                @endif
                            </div>
                            
                            <!-- Actions -->
                            <div class="text-end" style="width: 90px;">
                                @if(strtolower($req->status) == 'pending' || strtolower($req->status) == 'open')
                                    <button type="button" class="btn btn-success btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#approveModal{{ $req->id }}">Approve</button>
                                    <button type="button" class="btn btn-warning btn-sm w-100 text-white mb-2" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}" style="background-color: #f59e0b; border-color: #f59e0b;">Reject</button>
                                    <button type="button" class="btn btn-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}">Delete</button>
                                @else
                                    <button type="button" class="btn btn-danger btn-sm w-100 mt-2" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $req->id }}">Delete</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Approve Modal -->
                @if(strtolower($req->status) == 'pending' || strtolower($req->status) == 'open')
                <div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('hr.requests.leave.action', $req->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <div class="modal-header">
                                    <h5 class="modal-title fs-15">Approve Leave Request</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="fs-13">Are you sure you want to approve this leave request for <strong>{{ $req->total_days }}</strong> days?</p>
                                    <p class="text-muted fs-12 mb-3">This will automatically deduct {{ $req->total_days }} days from their leave balance.</p>
                                    <div class="mb-3">
                                        <label class="fs-13">Admin Remark <span class="text-danger">*</span></label>
                                        <textarea name="admin_remark" class="form-control form-control-sm" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success btn-sm">Approve & Deduct</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('hr.requests.leave.action', $req->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <div class="modal-header">
                                    <h5 class="modal-title fs-15">Reject Leave Request</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="fs-13">Admin Remark <span class="text-danger">*</span></label>
                                        <textarea name="admin_remark" class="form-control form-control-sm" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-warning text-white btn-sm" style="background-color: #f59e0b; border-color: #f59e0b;">Reject Request</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('hr.requests.leave.delete', $req->id) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title fs-15">Delete Leave Request</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="fs-13 text-danger">Are you sure you want to permanently delete this leave request?</p>
                                    <p class="text-muted fs-12 mb-0">This action cannot be undone.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-4 text-muted fst-italic fs-13 text-start">
                    No results found matching your search criteria
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
