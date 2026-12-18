@extends('layouts.master')
@section('title') Face Registration Requests @endsection

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <a href="{{ route('hr.requests.index') }}" class="text-muted text-decoration-none fs-13"><i class="ri-arrow-left-line me-1"></i> Back</a>
            <span class="text-muted fs-13">|</span>
            <div class="input-group input-group-sm" style="width: 200px;">
                <span class="input-group-text bg-light border-0"><i class="ri-search-line text-muted"></i></span>
                <input type="text" class="form-control border-0 bg-light shadow-none" placeholder="Search...">
            </div>
        </div>
        <div class="d-flex gap-2 text-muted fs-11 text-uppercase mb-2">
            <span>HR Management</span>
            <i class="ri-arrow-right-s-line"></i>
            <span>Requests</span>
            <i class="ri-arrow-right-s-line"></i>
            <span class="text-primary fw-medium">Face Registration Requests</span>
        </div>
        <h5 class="mb-1 text-dark fw-bold">FACE REGISTRATION REQUESTS</h5>
        <p class="text-muted fs-13 mb-0">View face registration requests and take action</p>
    </div>
    <div>
        <button class="btn btn-primary btn-sm px-3 shadow-none"><i class="ri-question-line me-1"></i> Read Help</button>
    </div>
</div>

<!-- Main Card -->
<div class="card mt-3 border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        
        <!-- Filters Form -->
        <form method="GET" action="{{ route('hr.requests.face_registration') }}" id="filterForm">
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
                <label class="form-label fs-12 text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm shadow-none" onchange="document.getElementById('filterForm').submit();">
                    <option value="All" {{ request('status') == 'All' ? 'selected' : '' }}>All</option>
                    <option value="Pending" {{ request('status', 'Pending') == 'Pending' ? 'selected' : '' }}>Pending</option>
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
                    @if(request()->anyFilled(['location_id', 'status', 'start_date', 'end_date', 'search']))
                        <a href="{{ route('hr.requests.face_registration') }}" class="btn btn-light btn-sm px-3 flex-shrink-0" title="Clear Filters"><i class="ri-close-line"></i></a>
                    @endif
                </div>
            </div>
            <div class="col-md-8 d-flex justify-content-end gap-2">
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
                            <!-- Employee Code -->
                            <div style="width: 100px;">
                                <p class="text-muted fs-11 mb-1">Employee Code</p>
                                <h6 class="fs-13 mb-0">{{ $req->employee_code ?? 'N/A' }}</h6>
                            </div>
                            
                            <!-- Face Image -->
                            <div style="width: 120px;" class="text-center">
                                <p class="text-muted fs-11 mb-1">Face Image</p>
                                @if($req->face_image && Str::startsWith($req->face_image, 'data:image'))
                                    <img src="{{ $req->face_image }}" alt="Face Image" class="img-thumbnail" style="height: 50px; width: 50px; object-fit: cover;">
                                @elseif($req->face_image)
                                    <!-- Fallback if it's not base64 but a URL -->
                                    <img src="{{ asset($req->face_image) }}" alt="Face Image" class="img-thumbnail" style="height: 50px; width: 50px; object-fit: cover;">
                                @else
                                    <span class="fs-13 text-muted">No Image</span>
                                @endif
                            </div>
                            
                            <!-- Requested By -->
                            <div class="flex-grow-1">
                                <p class="text-muted fs-11 mb-1">Requested By</p>
                                <h6 class="fs-13 mb-0">{{ strtoupper($req->first_name ?? 'N/A') }} {{ strtoupper($req->last_name ?? '') }} ({{ $req->employee_code ?? '' }})</h6>
                                <p class="text-muted fs-12 mb-0 mt-1">Biometric Code: {{ $req->biometric_id ?? 'N/A' }}</p>
                                <p class="text-muted fs-12 mb-0 mt-1">Requested On: {{ \Carbon\Carbon::parse($req->updated_at)->format('d-M-Y H:i:s') }}</p>
                            </div>
                            
                            <!-- Status -->
                            <div class="text-center" style="width: 100px;">
                                @if($req->is_face_verified == 0)
                                    <span class="badge bg-warning-subtle text-warning px-3 py-1 fs-11 rounded-pill">Pending</span>
                                @elseif($req->is_face_verified == 1)
                                    <span class="badge bg-success-subtle text-success px-3 py-1 fs-11 rounded-pill">Approved</span>
                                @endif
                            </div>
                            
                            <!-- Actions -->
                            <div class="text-end" style="width: 120px;">
                                @if($req->is_face_verified == 0)
                                    <button type="button" class="btn btn-success btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#approveModal{{ $req->id }}">Verify & Approve</button>
                                    <button type="button" class="btn btn-warning btn-sm w-100 text-white" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}" style="background-color: #f59e0b; border-color: #f59e0b;">Reject</button>
                                @else
                                    <span class="text-muted fs-12 fw-medium">Verified By Admin</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Approve Modal -->
                @if($req->is_face_verified == 0)
                <div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('hr.requests.face_registration.action', $req->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <div class="modal-header border-bottom-0 pb-0">
                                    <h5 class="modal-title fs-15">Approve Face Registration</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center pt-2">
                                    <p class="fs-13 text-muted mb-3">Are you sure you want to verify and approve this face image for <strong>{{ strtoupper($req->first_name ?? 'N/A') }}</strong>?</p>
                                    @if($req->face_image && Str::startsWith($req->face_image, 'data:image'))
                                        <img src="{{ $req->face_image }}" alt="Face Image" class="img-fluid rounded mb-3" style="max-height: 200px;">
                                    @elseif($req->face_image)
                                        <img src="{{ asset($req->face_image) }}" alt="Face Image" class="img-fluid rounded mb-3" style="max-height: 200px;">
                                    @endif
                                </div>
                                <div class="modal-footer border-top-0 pt-0 justify-content-center">
                                    <button type="button" class="btn btn-light btn-sm px-4" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success btn-sm px-4">Approve</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('hr.requests.face_registration.action', $req->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <div class="modal-header border-bottom-0 pb-0">
                                    <h5 class="modal-title fs-15">Reject Face Registration</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center pt-2">
                                    <p class="fs-13 text-muted mb-3">Are you sure you want to reject and clear this face image for <strong>{{ strtoupper($req->first_name ?? 'N/A') }}</strong>?</p>
                                </div>
                                <div class="modal-footer border-top-0 pt-0 justify-content-center">
                                    <button type="button" class="btn btn-light btn-sm px-4" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-warning btn-sm px-4 text-white" style="background-color: #f59e0b; border-color: #f59e0b;">Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            @empty
                <div class="p-4 text-muted fst-italic fs-13 text-start">
                    No results found matching your search criteria
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
