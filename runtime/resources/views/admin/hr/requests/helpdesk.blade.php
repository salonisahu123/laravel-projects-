@extends('layouts.master')
@section('title') Helpdesk Requests @endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <ol class="breadcrumb m-0 mb-1 fs-11">
                    <li class="breadcrumb-item text-muted">HR Management</li>
                    <li class="breadcrumb-item"><a href="{{ route('hr.requests.index') }}" class="text-danger text-decoration-none">Requests</a></li>
                    <li class="breadcrumb-item active">Helpdesk Requests</li>
                </ol>
                <h4 class="mb-sm-0">Helpdesk Requests</h4>
                <p class="text-muted mb-0 fs-13 mt-1">View Helpdesk requests and take action</p>
            </div>
            
            <div class="page-title-right">
                <button class="btn btn-success btn-sm"><i class="ri-question-line align-middle me-1"></i> Read Help</button>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body p-4">
        
        <!-- Filters Row 1 -->
        <!-- Filters Form -->
        <form method="GET" action="{{ route('hr.requests.helpdesk') }}" id="filterForm">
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
                    <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fs-12 text-muted mb-1">Date Range</label>
                <div class="d-flex gap-2">
                    <input type="date" name="start_date" class="form-control form-control-sm shadow-none" value="{{ request('start_date') }}" onchange="document.getElementById('filterForm').submit();">
                    <input type="date" name="end_date" class="form-control form-control-sm shadow-none" value="{{ request('end_date') }}" onchange="document.getElementById('filterForm').submit();">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fs-12 text-muted mb-1">&nbsp;</label>
                <div class="d-flex gap-2">
                    <input type="text" name="search" list="employee_suggestions" class="form-control form-control-sm shadow-none w-100" placeholder="Search name or code" value="{{ request('search') }}" autocomplete="off">
                    <datalist id="employee_suggestions">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})">
                        @endforeach
                    </datalist>
                    <button type="submit" class="btn btn-secondary btn-sm px-3 flex-shrink-0"><i class="ri-search-line me-1"></i> Search</button>
                    @if(request()->anyFilled(['location_id', 'status', 'start_date', 'end_date', 'search']))
                        <a href="{{ route('hr.requests.helpdesk') }}" class="btn btn-light btn-sm px-3 flex-shrink-0" title="Clear Filters"><i class="ri-close-line"></i></a>
                    @endif
                </div>
            </div>
        </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-borderless table-nowrap align-middle mb-0">
                <thead class="text-muted" style="border-bottom: 1px solid #e9ebec;">
                    <tr>
                        <th scope="col" class="fs-12 fw-medium">TICKET ID</th>
                        <th scope="col" class="fs-12 fw-medium">EMPLOYEE</th>
                        <th scope="col" class="fs-12 fw-medium">SUBJECT / CATEGORY</th>
                        <th scope="col" class="fs-12 fw-medium">PRIORITY</th>
                        <th scope="col" class="fs-12 fw-medium">STATUS</th>
                        <th scope="col" class="fs-12 fw-medium">CREATED AT</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr style="border-bottom: 1px solid #e9ebec;">
                        <td class="fs-13">#{{ $ticket->id }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-2">
                                    <div class="avatar-xs">
                                        <span class="avatar-title rounded-circle bg-primary-subtle text-primary fs-12">
                                            {{ substr($ticket->creator->first_name ?? 'U', 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-0 fw-medium">{{ $ticket->creator->first_name ?? 'Unknown' }} {{ $ticket->creator->last_name ?? '' }}</h5>
                                </div>
                            </div>
                        </td>
                        <td>
                            <h5 class="fs-13 mb-1 fw-medium">{{ $ticket->subject }}</h5>
                            <p class="text-muted mb-0 fs-12">{{ $ticket->department->name ?? 'N/A' }}</p>
                        </td>
                        <td>
                            @php
                                $prioColor = 'info';
                                if (strtolower($ticket->priority) == 'high' || strtolower($ticket->priority) == 'urgent') $prioColor = 'danger';
                                elseif (strtolower($ticket->priority) == 'medium') $prioColor = 'warning';
                            @endphp
                            <span class="badge bg-{{ $prioColor }} fs-11 px-2 py-1">{{ ucfirst($ticket->priority) }}</span>
                        </td>
                        <td>
                            @php
                                $statusColor = 'primary';
                                if (strtolower($ticket->status) == 'open') $statusColor = 'warning';
                                elseif (strtolower($ticket->status) == 'closed' || strtolower($ticket->status) == 'resolved') $statusColor = 'success';
                            @endphp
                            <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }} px-2 py-1 fs-11">{{ ucfirst($ticket->status) }}</span>
                        </td>
                        <td class="fs-13">{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-4 text-muted fst-italic fs-13">
                            No results found matching your search criteria
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
