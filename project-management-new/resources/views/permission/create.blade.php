@extends('layouts.app')

@section('title', 'Configure Role Permissions')

@section('css')
<style>
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 38px;
        height: 20px;
    }
    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #cbd5e1;
        transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 20px;
    }
    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 14px;
        width: 14px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    input:checked + .toggle-slider {
        background-color: #2563eb;
    }
    input:checked + .toggle-slider:before {
        transform: translateX(18px);
    }
    input:disabled + .toggle-slider {
        background-color: #e2e8f0;
        cursor: not-allowed;
    }
    .permission-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        min-width: 175px;
        margin: 3px;
        transition: all 0.2s ease;
    }
    .permission-item:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .permission-item.is-disabled {
        opacity: 0.55;
        background: #f1f5f9;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')

@php
$isAdmin = Auth::user()->is_admin === 'ADM';
$isCompany = Auth::user()->is_admin === 'COM';

$moduleToCompanyKey = [
    'Dashboard' => null,
    'Company' => null,
    'Department' => 'departments',
    'Team' => 'teams',
    'Lead Status' => 'leads',
    'Lead Source' => 'leads',
    'Leads' => 'leads',
    'Opportunity' => 'leads',
    'Roles' => 'roles_permissions',
    'Permissions' => 'roles_permissions',
    'Projects' => 'projects',
    'Client Portal Visibility' => 'projects',
    'Project Credentials' => 'projects',
    'Performance' => 'performance',
    'Employees' => 'employees',
    'Clients' => 'clients',
    'Quotation' => 'quotations',
    'Tickets' => 'tickets',
    'Tasks' => 'tasks',
    'Meetings' => 'meetings',
    'Timesheets' => 'timesheets',
    'Testing' => 'testings',
    'Activity Logs & Audit Space' => null,
];

$allPermissions = [
    'Dashboard' => [
        'dash_show' => 'Dashboard Access',
    ],
    'Company' => [
        'all_company_view' => 'All Data View',
        'company_add' => 'Add',
        'company_edit' => 'Edit',
        'company_delete' => 'Delete',
        'company_show' => 'View Own',
    ],
    'Department' => [
        'all_department_view' => 'All Data View',
        'department_add' => 'Add',
        'department_edit' => 'Edit',
        'department_delete' => 'Delete',
        'department_show' => 'View Own',
    ],
    'Team' => [
        'all_team_view' => 'All Data View',
        'team_add' => 'Add',
        'team_edit' => 'Edit',
        'team_delete' => 'Delete',
        'team_show' => 'View Own',
    ],
    'Leads' => [
        'all_lead_view' => 'All Leads View',
        'lead_add' => 'Add Lead',
        'lead_edit' => 'Edit Lead',
        'lead_delete' => 'Delete Lead',
        'lead_show' => 'View Own Leads',
        'lead_status_change' => 'Status Change',
    ],
    'Lead Status & Source' => [
        'all_lead_status_view' => 'All Status View',
        'lead_status_add' => 'Add Status',
        'lead_status_edit' => 'Edit Status',
        'lead_status_delete' => 'Delete Status',
        'all_lead_source_view' => 'All Source View',
        'lead_source_add' => 'Add Source',
        'lead_source_edit' => 'Edit Source',
        'lead_source_delete' => 'Delete Source',
    ],
    'Opportunity' => [
        'all_opportunity_view' => 'All Opportunity View',
        'opportunity_show' => 'View Own Opportunity',
    ],
    'Projects' => [
        'all_project_view' => 'All Projects View',
        'project_add' => 'Add Project',
        'project_edit' => 'Edit Project',
        'project_delete' => 'Delete Project',
        'project_show' => 'View Own Project',
        'project_status_change' => 'Status Change',
        'project_full_info_view' => 'Full Workspace Info View',
        'project_brand_edit' => 'Brand Kit Manage',
        'project_chat_access' => 'Team Chat Access',
        'project_client_chat_access' => 'Client Chat Access',
        'project_history_view' => 'Audit History View',
    ],
    'Project Credentials' => [
        'project_credential_view' => 'Credentials View',
        'project_credential_add' => 'Credentials Add',
        'project_credential_edit' => 'Credentials Edit',
        'project_credential_delete' => 'Credentials Delete',
        'project_credential_history' => 'Password Change History View',
    ],
    'Client Portal Visibility' => [
        'client_view_deliverables' => 'View Deliverables & Plans',
        'client_view_modules' => 'View Modules & Mobile Screens',
        'client_view_testcases' => 'View QA Test Cases',
        'client_view_branding' => 'View Brand Kit & Logo',
        'client_view_performance' => 'View Performance & KPIs',
        'client_view_tasks' => 'View Tasks',
        'client_view_meetings' => 'View Meeting Minutes (MOM)',
        'client_view_git' => 'View Git Logs',
    ],
    'Tasks' => [
        'all_task_view' => 'All Tasks View',
        'task_add' => 'Add Task',
        'task_edit' => 'Edit Task',
        'task_delete' => 'Delete Task',
        'task_assign' => 'Task Assign',
        'task_show' => 'View Own Task',
    ],
    'Testing' => [
        'all_testing_view' => 'All QA Cases View',
        'testing_add' => 'Add Test Case',
        'testing_edit' => 'Edit Test Case',
        'testing_delete' => 'Delete Test Case',
        'testing_show' => 'View Assigned Cases',
    ],
    'Performance' => [
        'performance_view_all' => 'All Projects Performance View',
    ],
    'Timesheets' => [
        'all_timesheet_view' => 'All Timesheets View',
        'timesheet_add' => 'Add Timesheet',
        'timesheet_edit' => 'Edit Timesheet',
        'timesheet_delete' => 'Delete Timesheet',
        'timesheet_show' => 'View Own Timesheet',
    ],
    'Meetings' => [
        'all_meeting_view' => 'All Meetings View',
        'meeting_add' => 'Add Meeting',
        'meeting_edit' => 'Edit Meeting',
        'meeting_delete' => 'Delete Meeting',
        'meeting_show' => 'View Own Meeting',
        'meeting_status_change' => 'Status Change',
        'meeting_calendar_manage' => 'Calendar Schedule',
        'meeting_minutes_view' => 'View MOM',
        'meeting_minutes_manage' => 'Manage MOM',
    ],
    'Tickets' => [
        'all_ticket_view' => 'All Tickets View',
        'ticket_add' => 'Add Ticket',
        'ticket_edit' => 'Edit Ticket',
        'ticket_delete' => 'Delete Ticket',
        'ticket_show' => 'View Assigned Ticket',
    ],
    'Employees' => [
        'all_employee_view' => 'All Employees View',
        'employee_add' => 'Add Employee',
        'employee_edit' => 'Edit Employee',
        'employee_delete' => 'Delete Employee',
        'employee_view' => 'View Own Employee',
    ],
    'Clients' => [
        'all_client_view' => 'All Clients View',
        'client_add' => 'Add Client',
        'client_edit' => 'Edit Client',
        'client_delete' => 'Delete Client',
        'client_show' => 'View Own Client',
    ],
    'Quotation' => [
        'all_quotation_view' => 'All Quotation View',
        'quotation_add' => 'Add Quotation',
        'quotation_edit' => 'Edit Quotation',
        'quotation_delete' => 'Delete Quotation',
        'quotation_view' => 'View Own Quotation',
    ],
    'Roles & Security' => [
        'all_role_view' => 'All Roles View',
        'role_add' => 'Add Role',
        'role_edit' => 'Edit Role',
        'role_delete' => 'Delete Role',
        'role_show' => 'View Own Role',
        'all_permission_view' => 'All Permissions View',
        'permission_add' => 'Add Permission',
        'permission_edit' => 'Edit Permission',
        'permission_delete' => 'Delete Permission',
        'permission_show' => 'View Own Permission',
    ],
    'Activity Logs & Audit Space' => [
        'activity_log_view' => 'View Activity Logs',
        'activity_log_delete' => 'Delete / Purge Logs (DB Space Manager)',
    ],
];
@endphp

<!-- HEADER & CONTROLS -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded-3 shadow-sm border">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary fs-3 d-flex align-items-center justify-content-center flex-shrink-0 border border-primary-subtle" style="width:50px; height:50px;">
                    <i class="ri-key-2-line"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Configure Role Permissions</h4>
                    <p class="text-muted small mb-0 mt-0.5">
                        Select a company role to assign granular capabilities. Disabled company modules cannot be granted.
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('permissions.index', ['company_id' => $targetCompanyId]) }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                    <i class="ri-arrow-left-line me-1"></i> Back to Matrix
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0" style="border-radius:14px;">
    <div class="card-body p-4">

        <form action="{{ route('permissions.store') }}" method="POST">
            @csrf

            <!-- ROLE & COMPANY SELECTOR -->
            <div class="row g-3 mb-4 p-3 bg-light rounded-3 border">
                @if($isAdmin && count($companies) > 0)
                    <div class="col-md-5">
                        <label class="form-label fw-bold text-dark small">Filter by Company Workspace</label>
                        <select id="companyScopeSelect" class="form-select form-select-sm" onchange="window.location.href='{{ route('permissions.create') }}?company_id=' + this.value">
                            <option value="">-- All / Global Scope --</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ $targetCompanyId == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }} ({{ $comp->company_code ?? 'COM' }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size:11px;">
                            Selecting a company limits module permissions strictly to what Super Admin enabled for that company.
                        </small>
                    </div>
                @endif

                <div class="col-md-{{ $isAdmin ? '7' : '12' }}">
                    <label for="role_id" class="form-label fw-bold text-dark small">Target Role <span class="text-danger">*</span></label>
                    <select name="role_id" id="role_id" class="form-select form-select-sm" required>
                        <option value="">-- Select Role to Configure --</option>
                        @php
                            $usedRoleIds = \App\Models\Permission::pluck('role_id')->toArray();
                        @endphp
                        @foreach($roles as $role)
                            @if((int)$role->id === 9 || in_array(strtolower(trim($role->role_name)), ['super admin', 'superadmin'], true))
                                @continue
                            @endif
                            @if(!in_array($role->id, $usedRoleIds) || ($selectedRoleId && $selectedRoleId == $role->id))
                                <option value="{{ $role->id }}" {{ ($selectedRoleId == $role->id) ? 'selected' : '' }}>
                                    {{ $role->role_name }} ({{ $role->company_id ? 'Company Role' : 'Global Scope' }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <small class="text-muted" style="font-size:11px;">
                        Roles that already have a permissions matrix are hidden (you can edit them from the matrix list).
                    </small>
                </div>
            </div>

            <!-- QUICK CONTROLS -->
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary px-3 rounded-pill" onclick="toggleAllPerms(true)">
                        <i class="ri-checkbox-multiple-line me-1"></i> Check All Enabled
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 rounded-pill" onclick="toggleAllPerms(false)">
                        <i class="ri-close-circle-line me-1"></i> Uncheck All
                    </button>
                </div>
                <div>
                    <span class="text-muted small">
                        <i class="ri-shield-check-line text-success me-1"></i> Switch right to grant capability
                    </span>
                </div>
            </div>

            <!-- PERMISSIONS TABLE -->
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light text-uppercase text-muted" style="font-size:11px; letter-spacing:0.5px;">
                        <tr>
                            <th style="width:230px;">Feature Module</th>
                            <th>Granular Role Permissions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allPermissions as $moduleName => $permissions)
                            @php
                                $compKey = $moduleToCompanyKey[$moduleName] ?? null;
                                $isModuleDisabled = false;
                                if ($companyModules && $compKey) {
                                    $isModuleDisabled = !((bool)($companyModules->{$compKey} ?? true));
                                }
                            @endphp
                            <tr class="{{ $isModuleDisabled ? 'table-light text-muted' : '' }}">
                                <td class="align-top py-3">
                                    <strong class="text-dark d-block">{{ $moduleName }}</strong>
                                    @if($isModuleDisabled)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle mt-1" style="font-size:10px;">
                                            <i class="ri-lock-line me-1"></i> Disabled by Admin
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle mt-1" style="font-size:10px;">
                                            <i class="ri-check-line me-1"></i> Active in Workspace
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3">
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($permissions as $key => $label)
                                            <div class="permission-item {{ $isModuleDisabled ? 'is-disabled' : '' }}">
                                                <label class="form-check-label small mb-0 {{ $isModuleDisabled ? 'text-muted' : 'text-dark' }}" for="{{ $key }}">
                                                    {{ $label }}
                                                </label>

                                                <label class="toggle-switch ms-2">
                                                    <input type="checkbox"
                                                           class="perm-checkbox"
                                                           name="{{ $key }}"
                                                           id="{{ $key }}"
                                                           value="1"
                                                           {{ $isModuleDisabled ? 'disabled' : '' }}>
                                                    <span class="toggle-slider"></span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- BUTTONS -->
            <div class="d-flex align-items-center justify-content-between pt-4 mt-3 border-top">
                <a href="{{ route('permissions.index', ['company_id' => $targetCompanyId]) }}" class="btn btn-light px-4 rounded-pill">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm d-flex align-items-center gap-2 fw-semibold">
                    <i class="ri-save-line fs-5"></i> Save Permission Matrix
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@section('script')
<script>
    function toggleAllPerms(check) {
        document.querySelectorAll('.perm-checkbox:not(:disabled)').forEach(cb => {
            cb.checked = check;
        });
    }
</script>
@endsection
