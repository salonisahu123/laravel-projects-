@extends('layouts.app')

@section('title') View Permission @endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') Permission @endslot
@slot('title') View Permission @endslot
@endcomponent

<div class="card">
    <div class="card-body">

        <form>

            <!-- ROLE -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Select Role</label>

                <select class="form-select select2" disabled>
                    <option value="">-- Select Role --</option>
                    @foreach(\App\Models\Role::all() as $role)
                        <option value="{{ $role->id }}"
                            {{ $permission->role_id == $role->id ? 'selected' : '' }}>
                            {{ $role->role_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @php
            $allPermissions = [

            'Dashboard' => [
                'dash_show' => 'Show',
            ],

            'Company' => [
                'all_company_view' => 'All Data View',
                'company_add' => 'Add',
                'company_edit' => 'Edit',
                'company_delete' => 'Delete',
                'company_show' => 'view Own',
            ],

            'Department' => [
                'all_department_view' => 'All Data View',
                'department_add' => 'Add',
                'department_edit' => 'Edit',
                'department_delete' => 'Delete',
                'department_show' => 'view Own',
            ],

            'Team' => [
                'all_team_view' => 'All Data View',
                'team_add' => 'Add',
                'team_edit' => 'Edit',
                'team_delete' => 'Delete',
                'team_show' => 'view Own',
            ],

            'Lead Status' => [
                'all_lead_status_view' => 'All Data View',
                'lead_status_add' => 'Add',
                'lead_status_edit' => 'Edit',
                'lead_status_delete' => 'Delete',
                'lead_status_show' => 'view Own',
            ],

            'Lead Source' => [
                'all_lead_source_view' => 'All Data View',
                'lead_source_add' => 'Add',
                'lead_source_edit' => 'Edit',
                'lead_source_delete' => 'Delete',
                'lead_source_show' => 'view Own',
            ],

            'Leads' => [
                'all_lead_view' => 'All Data View',
                'lead_add' => 'Add',
                'lead_edit' => 'Edit',
                'lead_delete' => 'Delete',
                'lead_show' => 'view Own',
                'lead_status_change' => 'Status Change',
            ],

            'Roles' => [
                'all_role_view' => 'All Data View',
                'role_add' => 'Add',
                'role_edit' => 'Edit',
                'role_delete' => 'Delete',
                'role_show' => 'view Own',
            ],

            'Permissions' => [
                'all_permission_view' => 'All Data View',
                'permission_add' => 'Add',
                'permission_edit' => 'Edit',
                'permission_delete' => 'Delete',
                'permission_show' => 'view Own',
            ],

            'Projects' => [
                'all_project_view' => 'All Data View',
                'project_add' => 'Add',
                'project_edit' => 'Edit',
                'project_delete' => 'Delete',
                'project_show' => 'view Own',
                'project_status_change' => 'Status Change',
                'project_full_info_view' => 'Full Information View (All More Info & Credentials)',
                'project_brand_edit' => 'Brand Kit / Logo / Colors Manage',
                'project_chat_access' => 'Project Team Chat Access',
                'project_client_chat_access' => 'Client Chat Access & Forward to Employee Group',
                'project_history_view' => 'Project & Assignment History View',
            ],

            'Client Portal Visibility' => [
                'client_view_deliverables' => 'Client Can View Deliverables & Plans',
                'client_view_modules' => 'Client Can View Modules & Mobile Screens',
                'client_view_testcases' => 'Client Can View QA Test Cases',
                'client_view_branding' => 'Client Can View Brand Kit & Logo',
                'client_view_performance' => 'Client Can View Performance & KPIs',
                'client_view_tasks' => 'Client Can View Synced Tasks',
                'client_view_meetings' => 'Client Can View Client Meeting Moments (MOM)',
                'client_view_git' => 'Client Can View Git Push Updates',
            ],

            'Project Credentials' => [
                'project_credential_view' => 'Credentials View',
                'project_credential_add' => 'Credentials Add',
                'project_credential_edit' => 'Credentials Edit / Password Change',
                'project_credential_delete' => 'Credentials Delete',
                'project_credential_history' => 'Password Change History View',
            ],

            'Performance' => [
                'performance_view_all' => 'All Projects & Employees Performance View',
            ],

            'Employees' => [
                'all_employee_view' => 'All Data View',
                'employee_add' => 'Add',
                'employee_edit' => 'Edit',
                'employee_delete' => 'Delete',
                'employee_view' => 'view Own',
            ],

            'Clients' => [
                'all_client_view' => 'All Data View',
                'client_add' => 'Add',
                'client_edit' => 'Edit',
                'client_delete' => 'Delete',
                'client_show' => 'view Own',
            ],

            'Quotation' => [
                'all_quotation_view' => 'All Data View',
                'quotation_add' => 'Add',
                'quotation_edit' => 'Edit',
                'quotation_delete' => 'Delete',
                'quotation_view' => 'view Own',
            ],

            'Tickets' => [
                'all_ticket_view' => 'All Data View',
                'ticket_add' => 'Add',
                'ticket_edit' => 'Edit',
                'ticket_delete' => 'Delete',
                'ticket_show' => 'view Own',
            ],

            'Tasks' => [
                'all_task_view' => 'All Data View',
                'task_add' => 'Add',
                'task_edit' => 'Edit',
                'task_delete' => 'Delete',
                'task_assign' => 'Task assign',
                'task_show' => 'view Own',
            ],

            'Meetings' => [
                'all_meeting_view' => 'All Data View',
                'meeting_add' => 'Add',
                'meeting_edit' => 'Edit',
                'meeting_delete' => 'Delete',
                'meeting_show' => 'view Own',
                'meeting_status_change' => 'Status Change',
                'meeting_calendar_manage' => 'Manage Own Calendar & Schedule Meetings',
                'meeting_minutes_view' => 'View Meeting Moments (MOM)',
                'meeting_minutes_manage' => 'Add / Edit Meeting Moments (MOM)',
            ],

            'Timesheets' => [
                'all_timesheet_view' => 'All Data View',
                'timesheet_add' => 'Add',
                'timesheet_edit' => 'Edit',
                'timesheet_delete' => 'Delete',
                'timesheet_show' => 'view Own',
            ],

            'Testing' => [
                'all_testing_view' => 'All Data View',
                'testing_add' => 'Add',
                'testing_edit' => 'Edit',
                'testing_delete' => 'Delete',
                'testing_show' => 'view Own',
            ],

            ];
            @endphp

            @php
                $assignedPermissions = $permission->toArray();
            @endphp

            <!-- TABLE -->
            <table class="table align-middle table-nowrap mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:220px;">Module</th>
                        <th colspan="9">Permissions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($allPermissions as $module => $permissions)
                    <tr>
                        <td><strong>{{ $module }}</strong></td>

                        <td colspan="9">
                            <div class="d-flex flex-wrap gap-5">

                                @foreach($permissions as $key => $label)
                                <div class="form-check form-switch permission-item">

                                    <label class="form-check-label me-2">
                                        {{ $label }}
                                    </label>

                                    <label class="toggle-switch">
                                        <input type="checkbox"
                                               disabled
                                               {{ (isset($assignedPermissions[$key]) && $assignedPermissions[$key] == 2) ? 'checked' : '' }}>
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

            <div class="text-end">
                <a href="{{ route('permissions.index') }}" class="btn btn-secondary mt-3">Back</a>
            </div>

        </form>

    </div>
</div>
@endsection