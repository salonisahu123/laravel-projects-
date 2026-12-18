@extends('layouts.master')

@section('title', 'User Management - Employee Self Service')

@section('content')

<style>
.ess-users-page {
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
    padding: 24px 28px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

.setup-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 22px;
}

.filter-row {
    display: flex;
    align-items: center;
    margin-bottom: 18px;
}
.filter-label {
    width: 220px;
    font-size: 13.5px;
    font-weight: 500;
    color: #334155;
    margin: 0;
}
.filter-control {
    width: 380px;
    max-width: 100%;
}
.filter-control .form-select {
    border-radius: 6px;
    border-color: #cbd5e1;
    font-size: 13.5px;
    color: #1e293b;
    padding: 7px 12px;
}
.filter-control .form-select:focus {
    border-color: #162d50;
    box-shadow: 0 0 0 2px rgba(22, 45, 80, 0.15);
}

.divider-line {
    border-top: 1px solid #edf2f7;
    margin: 24px 0;
}

.btn-brand-primary {
    background-color: #162d50;
    border-color: #162d50;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    padding: 8px 22px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}
.btn-brand-primary:hover {
    background-color: #0e1e36;
    border-color: #0e1e36;
    color: #ffffff;
}

.btn-brand-secondary {
    background-color: #3b82f6;
    border-color: #3b82f6;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    padding: 8px 22px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}
.btn-brand-secondary:hover {
    background-color: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

.stats-callout {
    background-color: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 8px;
    padding: 12px 18px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
    font-size: 13px;
    color: #475569;
}
.stats-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    color: #162d50;
}
</style>

<div class="ess-users-page container-fluid px-4">

    <!-- Breadcrumbs -->
    <div class="ess-breadcrumb">
        <a href="{{ route('setup') }}"><i class="ri-arrow-left-s-line"></i> Setup</a>
        <span>/</span>
        <a href="{{ route('setup') }}#ess">Employee Self Service</a>
        <span>/</span>
        <span class="text-dark fw-semibold">User Management</span>
    </div>

    <!-- Header -->
    <div class="ess-header">
        <div class="ess-title-box">
            <h3>User Management</h3>
            <p>Manage access to Workman Mobile App and ESS Web Portal portal</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('setup') }}#ess" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                <i class="ri-arrow-left-line me-1"></i> Back to Setup
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ri-checkbox-circle-line fs-18 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ri-error-warning-line fs-18 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Card -->
    <div class="setup-card-box">
        <h5 class="setup-card-title">Send login details to selected employees</h5>

        <!-- Filter Form -->
        <form id="userFilterForm" method="GET" action="{{ route('setup.ess.users') }}">
            <div class="filter-row">
                <label class="filter-label">Location</label>
                <div class="filter-control">
                    <select name="location_id" class="form-select" onchange="document.getElementById('userFilterForm').submit()">
                        <option value="all">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-row">
                <label class="filter-label">Cost Centers</label>
                <div class="filter-control">
                    <select name="cost_center_id" class="form-select" onchange="document.getElementById('userFilterForm').submit()">
                        <option value="all">All Cost Centers</option>
                        @foreach($costCenters as $cc)
                            <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>
                                {{ $cc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-row">
                <label class="filter-label">Departments</label>
                <div class="filter-control">
                    <select name="department_id" class="form-select" onchange="document.getElementById('userFilterForm').submit()">
                        <option value="all">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        <!-- Dynamic Matching Employee Info -->
        <div class="stats-callout">
            <div>
                <i class="ri-group-line text-primary me-1"></i>
                Matching Employees: <span class="stats-badge">{{ $totalEmployees }}</span>
            </div>
            <div>
                <i class="ri-smartphone-line text-success me-1"></i>
                With Mobile Number: <span class="stats-badge">{{ $withPhoneCount }}</span>
            </div>
            <div>
                <i class="ri-mail-line text-info me-1"></i>
                With Official Email: <span class="stats-badge">{{ $withEmailCount }}</span>
            </div>
        </div>

        <div class="divider-line"></div>

        <!-- Dispatch Actions Form -->
        <form id="sendLoginForm" method="POST" action="{{ route('setup.ess.users.send') }}" onsubmit="return confirmAction(event)">
            @csrf
            <input type="hidden" name="location_id" value="{{ request('location_id') }}">
            <input type="hidden" name="cost_center_id" value="{{ request('cost_center_id') }}">
            <input type="hidden" name="department_id" value="{{ request('department_id') }}">

            <div class="d-flex align-items-center gap-3">
                <button type="submit" name="action" value="mobile" class="btn btn-brand-primary" id="btnSendMobile">
                    <i class="ri-smartphone-line"></i> Send Mobile Login
                </button>
                <button type="submit" name="action" value="web" class="btn btn-brand-secondary" id="btnSendWeb">
                    <i class="ri-mail-line"></i> Send Web Login
                </button>
            </div>
        </form>

    </div>

    @if($previewEmployees->isNotEmpty())
        <!-- Preview Table of Selected Audience -->
        <div class="setup-card-box mt-3">
            <h6 class="fs-14 fw-bold text-dark mb-3">
                <i class="ri-user-search-line text-primary me-1"></i> Filtered Audience Preview (showing up to {{ $previewEmployees->count() }} of {{ $totalEmployees }})
            </h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0" style="font-size: 13px;">
                    <thead class="bg-light text-muted fs-11 text-uppercase">
                        <tr>
                            <th class="ps-3">Employee</th>
                            <th>Code</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Location</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($previewEmployees as $emp)
                            <tr>
                                <td class="ps-3 fw-semibold text-dark">
                                    {{ $emp->first_name }} {{ $emp->last_name }}
                                </td>
                                <td><span class="badge bg-light text-dark border">#{{ $emp->employee_code ?? $emp->id }}</span></td>
                                <td>
                                    @if($emp->phone)
                                        <span class="text-success"><i class="ri-checkbox-circle-fill fs-12 me-1"></i>{{ $emp->phone }}</span>
                                    @else
                                        <span class="text-muted"><i class="ri-close-circle-line fs-12 me-1"></i>Not Set</span>
                                    @endif
                                </td>
                                <td>
                                    @if($emp->email)
                                        <span class="text-primary"><i class="ri-checkbox-circle-fill fs-12 me-1"></i>{{ $emp->email }}</span>
                                    @else
                                        <span class="text-muted"><i class="ri-close-circle-line fs-12 me-1"></i>Not Set</span>
                                    @endif
                                </td>
                                <td>{{ $emp->currentWorkProfile->location->name ?? 'Default' }}</td>
                                <td>{{ $emp->currentWorkProfile->department->name ?? ($emp->department ?? 'General') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>

<script>
function confirmAction(e) {
    const action = e.submitter ? e.submitter.value : 'mobile';
    const total = {{ $totalEmployees }};
    const actionLabel = action === 'mobile' ? 'Mobile Login Details (PIN & App Link)' : 'Web Portal Credentials';
    
    if (total === 0) {
        alert('No active employees match the selected filters.');
        return false;
    }

    return confirm(`Are you sure you want to send ${actionLabel} to all ${total} matching employees?`);
}
</script>

@endsection
