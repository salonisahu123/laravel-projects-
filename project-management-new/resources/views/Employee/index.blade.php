@extends('layouts.app')

@section('title', 'Employee Data & Workforce Management')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/employee.css') }}">
<style>
    .emp-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #e2e8f0;
    }
    .emp-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    .emp-code-badge {
        font-family: monospace;
        letter-spacing: 0.5px;
        font-size: 11px;
        padding: 3px 8px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
    }

    /* ===== Filter Toolbar Section Styling ===== */
    .filter-toolbar-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .filter-toolbar-box .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
    }

    /* Select2 Alignment & Visibility Inside Filter */
    .filter-toolbar-box .select2-container--default .select2-selection--single {
        height: 40px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background-color: #ffffff !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single:hover {
        border-color: #94a3b8 !important;
    }
    .filter-toolbar-box .select2-container--default.select2-container--focus .select2-selection--single,
    .filter-toolbar-box .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        color: #0f172a !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        padding-left: 12px !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #64748b !important;
        font-weight: 400 !important;
    }
    .filter-toolbar-box .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
        right: 8px !important;
    }

    /* Filter Action Buttons - Perfect Alignment, Sharp Visibility & Rich Hover Effects */
    .btn-filter-apply {
        background: #2563eb !important;
        color: #ffffff !important;
        border: 1.5px solid #2563eb !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        height: 40px !important;
        padding: 0 14px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        text-decoration: none !important;
    }
    .btn-filter-apply:hover {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35) !important;
        transform: translateY(-1.5px) !important;
    }
    .btn-filter-apply:active {
        transform: translateY(0) !important;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2) !important;
    }

    .btn-filter-reset {
        background: #ffffff !important;
        color: #dc2626 !important;
        border: 1.5px solid #fca5a5 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        height: 40px !important;
        padding: 0 14px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        text-decoration: none !important;
    }
    .btn-filter-reset i {
        color: #dc2626 !important;
        font-size: 15px !important;
        transition: transform 0.4s ease, color 0.2s ease !important;
    }
    .btn-filter-reset:hover {
        background: #dc2626 !important;
        color: #ffffff !important;
        border-color: #dc2626 !important;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25) !important;
        transform: translateY(-1.5px) !important;
    }
    .btn-filter-reset:hover i {
        color: #ffffff !important;
        transform: rotate(180deg) !important;
    }
    .btn-filter-reset:active {
        transform: translateY(0) !important;
        box-shadow: 0 1px 3px rgba(220, 38, 38, 0.2) !important;
    }

    /* Top Action Header Buttons Hover Enhancements */
    .card-header .btn {
        transition: all 0.2s ease !important;
    }
    .card-header .btn:hover {
        transform: translateY(-1.5px) !important;
    }
</style>
@endsection

@section('content')

@component('components.breadcrumb')
@slot('li_1') Employees @endslot
@slot('title') Employee Data &amp; Workforce Directory @endslot
@endcomponent

{{-- ================= FEEDBACK ALERTS ================= --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="ri-checkbox-circle-fill me-2 fs-5 align-middle"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="ri-error-warning-fill me-2 fs-5 align-middle"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ================= KPI SUMMARY CARDS ================= --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card emp-stat-card shadow-sm h-100 mb-0">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Total Employees</div>
                    <h3 class="mb-0 fw-bold text-dark mt-1">{{ $totalEmployees ?? count($employees) }}</h3>
                    <small class="text-muted" style="font-size:11px;">Active Team Members</small>
                </div>
                <div class="rounded-3 p-2 bg-primary-subtle text-primary fs-3">
                    <i class="ri-team-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card emp-stat-card shadow-sm h-100 mb-0">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Departments</div>
                    <h3 class="mb-0 fw-bold text-dark mt-1">{{ $totalDepartments ?? count($departments) }}</h3>
                    <small class="text-muted" style="font-size:11px;">Functional Units</small>
                </div>
                <div class="rounded-3 p-2 bg-info-subtle text-info fs-3">
                    <i class="ri-building-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card emp-stat-card shadow-sm h-100 mb-0">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-warning-emphasis small fw-bold text-uppercase" style="font-size:11px;">Open Active Tasks</div>
                    <h3 class="mb-0 fw-bold text-warning-emphasis mt-1">{{ $totalActiveTasks ?? 0 }}</h3>
                    <small class="text-muted" style="font-size:11px;">Assigned across team</small>
                </div>
                <div class="rounded-3 p-2 bg-warning-subtle text-warning fs-3">
                    <i class="ri-task-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card emp-stat-card shadow-sm h-100 mb-0">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size:11px;">Total Work Logged</div>
                    <h3 class="mb-0 fw-bold text-success mt-1">{{ $totalLoggedHours ?? 0 }} <span class="fs-6 fw-normal">hrs</span></h3>
                    <small class="text-muted" style="font-size:11px;">Timesheets tracked</small>
                </div>
                <div class="rounded-3 p-2 bg-success-subtle text-success fs-3">
                    <i class="ri-time-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
<div class="col-xl-12">
<div class="card shadow-sm border-0" style="border-radius:14px;">

<!-- CARD HEADER -->
<div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
    <div>
        <h5 class="card-title mb-0 fw-bold text-dark"><i class="ri-user-settings-line text-primary me-2"></i>Employee Directory &amp; Performance Center</h5>
        <small class="text-muted">Manage employee records, bulk import team members, and track assigned projects &amp; workloads.</small>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        {{-- 📥 BULK IMPORT BUTTON --}}
        @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->employee_add  == 2))
        <button type="button" class="btn btn-outline-primary btn-sm px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#bulkImportModal">
            <i class="ri-upload-cloud-2-line me-1"></i> Bulk Import (CSV)
        </button>
        @endif

        {{-- 📤 EXPORT EXCEL / CSV BUTTON --}}
        <div class="btn-group">
            <a href="{{ route('employees.export') }}" class="btn btn-success btn-sm px-3 fw-semibold shadow-sm" id="btnExportAll" title="Download all employees in Excel/CSV">
                <i class="ri-file-excel-2-line me-1"></i> Export Excel (CSV)
            </a>
            <button type="button" class="btn btn-success btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="visually-hidden">Toggle Dropdown</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><a class="dropdown-item" href="{{ route('employees.export') }}"><i class="ri-file-list-3-line me-2 text-primary"></i> Export All Employees</a></li>
                @if(count($departments) > 0)
                    <li><hr class="dropdown-divider"></li>
                    <li class="dropdown-header text-uppercase fs-11 text-muted">Export By Department</li>
                    @foreach($departments as $dept)
                        <li><a class="dropdown-item" href="{{ route('employees.export', ['department_id' => $dept->id]) }}"><i class="ri-building-line me-2 text-info"></i> {{ $dept->dept_name }}</a></li>
                    @endforeach
                @endif
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('employees.sample-import') }}"><i class="ri-download-2-line me-2 text-secondary"></i> Download Import Sample Template</a></li>
            </ul>
        </div>

        {{-- ➕ ADD EMPLOYEE BUTTON --}}
        @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->employee_add  == 2))
        <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm px-3 fw-semibold shadow-sm">
            <i class="ri-user-add-line me-1"></i> Add Employee
        </a>
        @endif
    </div>
</div>

<div class="card-body">

<!-- FILTER TOOLBAR -->
<div class="filter-toolbar-box mb-4 p-3 row g-3 align-items-end">
    <div class="col-xl-4 col-lg-3 col-md-6 col-12">
        <label class="form-label">
            <i class="ri-user-search-line text-primary me-1"></i> Search Employee:
        </label>
        <select id="employeeFilter" class="form-select select2">
            <option value="">All Employees</option>
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->employee_code ? '('.$employee->employee_code.')' : '' }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-6 col-12">
        <label class="form-label">
            <i class="ri-building-line text-info me-1"></i> Department:
        </label>
        <select id="departmentFilter" class="form-select select2">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->dept_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-xl-3 col-lg-3 col-md-6 col-12">
        <label class="form-label">
            <i class="ri-shield-user-line text-warning me-1"></i> Role:
        </label>
        <select id="roleFilter" class="form-select select2">
            <option value="">All Roles</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}">{{ $role->role_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-xl-2 col-lg-3 col-md-6 col-12">
        <label class="form-label d-none d-md-flex">
            <i class="ri-equalizer-line text-secondary me-1"></i> Actions:
        </label>
        <div class="d-flex align-items-center gap-2 w-100">
            <button type="button" class="btn-filter-apply flex-fill" id="btnApplyFilter" title="Apply selected filters">
                <i class="ri-filter-3-line"></i> Filter
            </button>
            <button type="button" class="btn-filter-reset flex-fill" id="btnResetFilters" title="Clear all active filters">
                <i class="ri-refresh-line"></i> Reset
            </button>
        </div>
    </div>
</div>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered table-hover align-middle dt-responsive nowrap" id="employee-table" style="width:100%">

<thead class="table-light">
<tr>
    <th style="width: 40px;">#</th>
    <th style="width: 100px;">Action</th>
    <th>Employee / Code</th>
    <th>Contact</th>
    <th>Role &amp; Department</th>
    <th class="text-center">Projects</th>
    <th class="text-center">Tasks (Open/Total)</th>
    <th class="text-center">Tickets</th>
    <th class="text-center">Timesheet</th>
    <th>Joining Date</th>
</tr>
</thead>

<tbody>

@if(Auth::user()->is_admin == 'ADM' || ($permission && ($permission->employee_view == 2 || $permission->all_employee_view == 2)))

@forelse($employees as $index => $employee)

<tr data-employee-id="{{ $employee->id }}"
    data-role-id="{{ $employee->role_id }}"
    data-department-id="{{ $employee->department_id }}">

<td class="text-center">{{ $index + 1 }}</td>

<!-- ACTION -->
<td>
    <div class="d-flex align-items-center gap-1">
        <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-sm btn-info text-white" title="View Full Employee Profile & Work Details">
            <i class="ri-eye-line"></i>
        </a>

        @if(hasPermission('employee_edit'))
        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning text-dark" title="Edit Employee">
            <i class="ri-pencil-line"></i>
        </a>
        @endif

        @if(hasPermission('employee_delete'))
        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" id="delete-form-{{ $employee->id }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-sm btn-danger sa-warning" data-id="{{ $employee->id }}" title="Delete Employee">
                <i class="ri-delete-bin-line"></i>
            </button>
        </form>
        @endif
    </div>
</td>

<!-- EMPLOYEE / CODE -->
<td>
    <div class="d-flex align-items-center gap-2">
        @if($employee->image)
            <img src="{{ asset('uploads/employees/' . $employee->image) }}"
                 width="42" height="42"
                 class="rounded-circle border" style="object-fit:cover;">
        @else
            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold border" style="width:42px; height:42px; font-size:16px;">
                {{ strtoupper(substr($employee->name, 0, 1)) }}
            </div>
        @endif

        <div>
            <a href="{{ route('employees.show', $employee->id) }}" class="fw-semibold text-dark text-decoration-none">
                {{ $employee->name }}
            </a>
            <div>
                <span class="emp-code-badge">{{ $employee->employee_code ?: ('EMP-'.str_pad($employee->id, 5, '0', STR_PAD_LEFT)) }}</span>
            </div>
        </div>
    </div>
</td>

<!-- CONTACT -->
<td>
    <div class="small">
        <div><i class="ri-mail-line text-muted me-1"></i>{{ $employee->email }}</div>
        @if($employee->mobile_no)
        <div class="text-muted"><i class="ri-phone-line text-muted me-1"></i>{{ $employee->mobile_no }}</div>
        @endif
    </div>
</td>

<!-- ROLE & DEPT -->
<td>
    <span class="badge bg-secondary-subtle text-dark border mb-1">
        {{ optional($employee->role)->role_name ?? 'Employee' }}
    </span>
    <div class="small text-muted">
        <i class="ri-building-line me-1"></i>{{ optional($employee->department)->dept_name ?? 'General' }}
    </div>
</td>

<!-- PROJECTS -->
<td class="text-center">
    <a href="{{ route('employees.show', $employee->id) }}#project" class="badge bg-primary-subtle text-primary border text-decoration-none px-2 py-1">
        <i class="ri-folder-shared-line me-1"></i>{{ $employee->projects_count ?? 0 }}
    </a>
</td>

<!-- TASKS (OPEN/TOTAL) -->
<td class="text-center">
    <a href="{{ route('employees.show', $employee->id) }}#task" class="text-decoration-none">
        @if(($employee->open_tasks_count ?? 0) > 0)
            <span class="badge bg-warning text-dark">{{ $employee->open_tasks_count }} Open</span>
        @else
            <span class="badge bg-success-subtle text-success">0 Open</span>
        @endif
        <span class="text-muted small">/ {{ $employee->tasks_count ?? 0 }}</span>
    </a>
</td>

<!-- TICKETS -->
<td class="text-center">
    <a href="{{ route('employees.show', $employee->id) }}#ticket" class="badge bg-info-subtle text-info border text-decoration-none px-2 py-1">
        <i class="ri-customer-service-2-line me-1"></i>{{ $employee->tickets_count ?? 0 }}
    </a>
</td>

<!-- TIMESHEET -->
<td class="text-center">
    <span class="badge bg-light text-dark border">
        <i class="ri-time-line text-muted me-1"></i>{{ $employee->timesheet_hours ?? 0 }}h
    </span>
</td>

<!-- JOINING DATE -->
<td>
    <div class="small">
        {{ $employee->joining_date 
            ? \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') 
            : '-' 
        }}
    </div>
</td>

</tr>

@empty
<tr>
    <td colspan="10" class="text-center text-muted py-4">
        <i class="ri-user-unfollow-line fs-1 d-block mb-2 text-muted"></i>
        No Employees Found
    </td>
</tr>
@endforelse

@endif

</tbody>

</table>
</div>

</div>
</div>
</div>
</div>

{{-- ================= BULK IMPORT MODAL ================= --}}
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-labelledby="bulkImportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="bulkImportModalLabel">
                    <i class="ri-upload-cloud-2-line me-2"></i> Bulk Import Employees (CSV)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('employees.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-3 mb-3 small">
                        <strong><i class="ri-information-line me-1"></i> How Bulk Import Works:</strong>
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Upload a <code>.csv</code> spreadsheet with employee records.</li>
                            <li>Columns: <code>Name</code>, <code>Email</code>, <code>Mobile No</code>, <code>Role</code>, <code>Department</code>, <code>Joining Date</code>, <code>Gender</code>, <code>Address</code>, <code>Password</code>, <code>Bio</code>.</li>
                            <li>Employee codes are automatically generated according to company &amp; role prefix.</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded-3 border">
                        <span class="small text-muted fw-semibold">Need standard format?</span>
                        <a href="{{ route('employees.sample-import') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                            <i class="ri-download-2-line me-1"></i> Download Sample CSV
                        </a>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select CSV File <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" accept=".csv,text/csv" required>
                        <small class="text-muted">Maximum file size: 5MB (.csv format)</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Duplicate Email Handling</label>
                        <select name="duplicate_action" class="form-select">
                            <option value="skip" selected>Skip (Keep existing employee data unchanged)</option>
                            <option value="update">Update (Overwrite existing profile details with CSV data)</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">Default Password (If blank in CSV)</label>
                        <input type="text" name="default_password" class="form-control" value="Emp@12345" placeholder="Default login password">
                        <small class="text-muted">Applied when the row password column is empty.</small>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">
                        <i class="ri-upload-2-line me-1"></i> Start Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    $(function () {

    // ==============================
    // Select2
    // ==============================
    $('#employeeFilter').select2({
        placeholder: "All Employees",
        allowClear: true,
        width: '100%'
    });

    $('#departmentFilter').select2({
        placeholder: "All Departments",
        allowClear: true,
        width: '100%'
    });

    $('#roleFilter').select2({
        placeholder: "All Roles",
        allowClear: true,
        width: '100%'
    });

    let table;

    // ==============================
    // DataTable Init
    // ==============================
    function initDataTable() {
        if ($.fn.DataTable.isDataTable('#employee-table')) {
            $('#employee-table').DataTable().destroy();
        }

        table = $('#employee-table').DataTable({
            dom:
                "<'row mb-3'<'col-md-6 d-flex align-items-center'B><'col-md-6'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row mt-2'<'col-md-5'i><'col-md-7'p>>",

            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-primary' },
                { extend: 'csv', className: 'btn btn-sm btn-success' },
                { extend: 'excel', className: 'btn btn-sm btn-info' },
                { extend: 'pdf', className: 'btn btn-sm btn-danger' },
                { extend: 'print', className: 'btn btn-sm btn-dark' }
            ],

            responsive: true,
            pageLength: 25,
            order: [[0, 'asc']]
        });
    }

    // ==============================
    // FILTER (SAFE + MULTI-CRITERIA)
    // ==============================
    $.fn.dataTable.ext.search = $.fn.dataTable.ext.search || [];

    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (!table || settings.nTable.id !== 'employee-table') return true;

        let selectedEmp = $('#employeeFilter').val();
        let selectedDept = $('#departmentFilter').val();
        let selectedRole = $('#roleFilter').val();

        let row = table.row(dataIndex).node();
        if (!row) return true;

        let empId = String($(row).data('employee-id') || '');
        let deptId = String($(row).data('department-id') || '');
        let roleId = String($(row).data('role-id') || '');

        if (selectedEmp && empId !== selectedEmp) {
            return false;
        }

        if (selectedDept && deptId !== selectedDept) {
            return false;
        }

        if (selectedRole && roleId !== selectedRole) {
            return false;
        }

        return true;
    });

    // ==============================
    // Trigger Filter
    // ==============================
    $(document).on('change', '#employeeFilter, #departmentFilter, #roleFilter', function () {
        if (table) {
            table.draw();
        }
    });

    // Apply Button Click
    $('#btnApplyFilter').on('click', function () {
        if (table) {
            table.draw();
        }
    });

    // ==============================
    // Reset Filters
    // ==============================
    $('#btnResetFilters').on('click', function () {
        $('#employeeFilter').val('').trigger('change');
        $('#departmentFilter').val('').trigger('change');
        $('#roleFilter').val('').trigger('change');
        if (table) {
            table.search('').draw();
        }
    });

    // ==============================
    // Delete Confirmation
    // ==============================
    $(document).on('click', '.sa-warning', function () {
        let id = $(this).data('id');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Are you sure?',
                text: "This employee record will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + id).submit();
                }
            });
        } else {
            if (confirm('Are you sure you want to delete this employee?')) {
                $('#delete-form-' + id).submit();
            }
        }
    });

    // ==============================
    // INIT
    // ==============================
    initDataTable();
});
</script>
@endsection
