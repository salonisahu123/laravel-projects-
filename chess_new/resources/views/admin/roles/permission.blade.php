<body class="">
<div class="wrapper">

    <x-admin-sidebar />

    <div class="main-panel">

        <x-admin-header />

        <style>
 .permission-card{
    background: #fff;
    border: none;
    border-radius: var(--theme-border-radius, 12px);
    overflow: hidden;
    box-shadow: var(--theme-box-shadow, 0 4px 16px rgba(0, 0, 0, 0.05));
}

/* Header */
.permission-card .card-header{
    background: #fff;
    border-bottom: 1px solid var(--theme-border-color, #e2e8f0);
    padding: 20px 24px;
}

.permission-card .card-header h4{
    font-size: 20px;
    font-weight: 700;
    color: var(--theme-heading, #1e293b);
    margin: 0;
}

/* Table */

.permission-table{
    border-radius: 8px;
    overflow: hidden;
    background: white;
    margin-bottom: 0;
}

.permission-table thead{
    background: var(--theme-table-th-bg, #f8fafc) !important;
}

.permission-table thead th{
    color: var(--theme-table-th-text, #475569) !important;
    border: 1px solid var(--theme-border-color, #e2e8f0) !important;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    padding: 14px 10px;
    vertical-align: middle;
}

.permission-table tbody tr{
    transition: .2s ease;
}

.permission-table tbody tr:hover{
    background: rgba(37, 99, 235, 0.03);
}

.permission-table tbody td{
    padding: 14px 12px;
    border-color: var(--theme-border-color, #e2e8f0);
    vertical-align: middle;
}

.permission-table tbody td:first-child{
    font-weight: 600;
    color: var(--theme-heading, #1e293b);
}

/* Checkbox */

.permission-table input[type=checkbox]{
    width: 20px;
    height: 20px;
    accent-color: var(--theme-btn-apply, #2563eb);
    cursor: pointer;
}

.permission-table input[type=checkbox]:disabled{
    opacity: .35;
    cursor: not-allowed;
}

/* Alternate rows */

.permission-table tbody tr:nth-child(even){
    background: #fafafa;
}

/* Table wrapper */

.table-responsive{
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

/* Card body */

.permission-card .card-body{
    background: #fafafa;
    padding: 30px;
}

/* Save button */

.text-right{
    margin-top: 25px;
}

/* Module name */

.permission-table strong{
    font-size: 15px;
    color: #1c1b33;
}

/* Scrollbar */

.table-responsive::-webkit-scrollbar{
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track{
    background: #f3f3f3;
}

.table-responsive::-webkit-scrollbar-thumb{
    background: #55c6cc;
    border-radius: 20px;
}

/* Mobile */

@media(max-width:991px){

    .permission-card .card-header{
        flex-direction: column;
        gap: 15px;
    }

    .permission-card .card-header h4{
        font-size: 22px;
    }

    .permission-table{
        min-width: 950px;
    }
}
@media (max-width:768px) {

    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .permission-table {
        width: max-content;
        min-width: 950px;
        table-layout: auto;
    }

    .permission-table th,
    .permission-table td {
        white-space: nowrap;
        min-width: 90px;
    }

    .permission-table th:first-child,
    .permission-table td:first-child {
        min-width: 180px;
    }
}     </style>

        <div class="content">
@php
    $isAdmin = Auth::user()->user_type == 'admin';
    $permissions = Auth::user()->staffDetail?->role?->permission;

    function permissionAttr($name, $permission, $isAdmin, $permissions)
    {
        $checked = $permission?->$name ? 'checked' : '';

        if ($isAdmin) {
            return $checked;
        }

        return ($permissions && $permissions->$name)
            ? $checked
            : $checked . ' disabled';
    }
@endphp
            <div class="row">

                <div class="col-md-12">

                    <div class="card permission-card">

                        <div class="card-header d-flex justify-content-between">

                            <h4>
                                🔐 Permissions :
                                {{ $role->name }}
                            </h4>

                            <a href="{{ route('roles.index') }}"
                               class="btn btn-secondary">
                                <i class="fa fa-arrow-left mr-1"></i> Back to Roles
                            </a>

                        </div>

                        <div class="card-body">

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('roles.permissions.update',$role->id) }}"
                                  method="POST">

                                @csrf

                               
<div class="table-responsive">

<table class="table table-bordered table-striped permission-table">

    <thead class="thead-dark">

        <tr>
            <th width="250">Module</th>
            <th class="text-center">Add</th>
            <th class="text-center">Edit</th>
            <th class="text-center">Delete</th>
            <th class="text-center">View</th>
            <th class="text-center">View All</th>
            <th class="text-center">Status</th>
        </tr>

    </thead>

    <tbody>

<tr>
    <td><strong>Staff</strong></td>

    <td class="text-center">
        <input type="checkbox" name="staff_add"
               {!! permissionAttr('staff_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="staff_edit"
               {!! permissionAttr('staff_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="staff_delete"
               {!! permissionAttr('staff_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-checkbox" name="staff_view"
               {!! permissionAttr('staff_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-all-checkbox" name="staff_view_all"
               {!! permissionAttr('staff_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>

<tr>
    <td><strong>Student Attendance</strong></td>

    <td class="text-center">
        <input type="checkbox" name="attendance_add"
               {!! permissionAttr('attendance_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="attendance_edit"
               {!! permissionAttr('attendance_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="attendance_delete"
               {!! permissionAttr('attendance_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-checkbox" name="attendance_view"
               {!! permissionAttr('attendance_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-all-checkbox" name="attendance_view_all"
               {!! permissionAttr('attendance_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>

<tr>
    <td><strong>Student</strong></td>

    <td class="text-center">
        <input type="checkbox" name="student_add"
               {!! permissionAttr('student_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="student_edit"
               {!! permissionAttr('student_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="student_delete"
               {!! permissionAttr('student_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="student_view"
               {!! permissionAttr('student_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="student_view_all"
               {!! permissionAttr('student_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               name="student_change_status"
               {!! permissionAttr('student_change_status',$permission,$isAdmin,$permissions) !!}>
    </td>
</tr>


<tr>
    <td><strong>Coach</strong></td>

    <td class="text-center">
        <input type="checkbox" name="coach_add"
               {!! permissionAttr('coach_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="coach_edit"
               {!! permissionAttr('coach_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="coach_delete"
               {!! permissionAttr('coach_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="coach_view"
               {!! permissionAttr('coach_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="coach_view_all"
               {!! permissionAttr('coach_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center"><input type="checkbox"
       class="view-all-checkbox"
       name="coach_change_status"
       {!! permissionAttr('coach_change_status', $permission, $isAdmin, $permissions) !!}></td>
</tr>


<tr>
    <td><strong>Batch</strong></td>

    <td class="text-center">
        <input type="checkbox" name="batch_add"
               {!! permissionAttr('batch_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="batch_edit"
               {!! permissionAttr('batch_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="batch_delete"
               {!! permissionAttr('batch_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="batch_view"
               {!! permissionAttr('batch_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="batch_view_all"
               {!! permissionAttr('batch_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>

<tr>
    <td>Coach Schedule</td>

    <td class="text-center">-</td>

    <td class="text-center">-</td>

    <td class="text-center">-</td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="coach_schedule_view"
               {!! permissionAttr('coach_schedule_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="coach_schedule_view_all"
               {!! permissionAttr('coach_schedule_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>
<tr>
    <td><strong>Monthly Class Logs</strong></td>

    <td class="text-center">
        <input type="checkbox" name="monthly_class_logs_add"
               {!! permissionAttr('monthly_class_logs_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="monthly_class_logs_edit"
               {!! permissionAttr('monthly_class_logs_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="monthly_class_logs_delete"
               {!! permissionAttr('monthly_class_logs_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-checkbox" name="monthly_class_logs_view"
               {!! permissionAttr('monthly_class_logs_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-all-checkbox" name="monthly_class_logs_view_all"
               {!! permissionAttr('monthly_class_logs_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>


<tr>
    <td><strong>Auto Recordings</strong></td>

    <td class="text-center">
        <input type="checkbox" name="auto_recordings_add"
               {!! permissionAttr('auto_recordings_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="auto_recordings_edit"
               {!! permissionAttr('auto_recordings_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="auto_recordings_delete"
               {!! permissionAttr('auto_recordings_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-checkbox" name="auto_recordings_view"
               {!! permissionAttr('auto_recordings_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-all-checkbox" name="auto_recordings_view_all"
               {!! permissionAttr('auto_recordings_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>


<tr>
    <td><strong>Completed Class</strong></td>

    <td></td>
    <td></td>

    <td class="text-center">
        <input type="checkbox"
               name="completed_class_delete"
               {!! permissionAttr('completed_class_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="completed_class_view"
               {!! permissionAttr('completed_class_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="completed_class_view_all"
               {!! permissionAttr('completed_class_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td></td>
</tr>


<!--<tr>-->
<!--    <td><strong>Class Recordings</strong></td>-->

<!--    <td></td>-->
<!--    <td></td>-->

<!--    <td class="text-center">-->
<!--        <input type="checkbox"-->
<!--               name="class_delete"-->
<!--               {!! permissionAttr('class_delete',$permission,$isAdmin,$permissions) !!}>-->
<!--    </td>-->

<!--    <td class="text-center">-->
<!--        <input type="checkbox"-->
<!--               class="view-checkbox"-->
<!--               name="class_view"-->
<!--               {!! permissionAttr('class_view',$permission,$isAdmin,$permissions) !!}>-->
<!--    </td>-->

<!--    <td class="text-center">-->
<!--        <input type="checkbox"-->
<!--               class="view-all-checkbox"-->
<!--               name="class_view_all"-->
<!--               {!! permissionAttr('class_view_all',$permission,$isAdmin,$permissions) !!}>-->
<!--    </td>-->

<!--    <td></td>-->
<!--</tr>-->


<tr>
    <td><strong>Student Enquiry</strong></td>

    <td></td>
    <td></td>

    <td class="text-center">
        <input type="checkbox"
               name="enquiry_delete"
               {!! permissionAttr('enquiry_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="enquiry_view"
               {!! permissionAttr('enquiry_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="enquiry_view_all"
               {!! permissionAttr('enquiry_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td></td>
</tr>


<tr>
    <td><strong>Manage Fees</strong></td>

    <td class="text-center">
        <input type="checkbox"
               name="fee_add"
               {!! permissionAttr('fee_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               name="fee_edit"
               {!! permissionAttr('fee_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               name="fee_delete"
               {!! permissionAttr('fee_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="fee_view"
               {!! permissionAttr('fee_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="fee_view_all"
               {!! permissionAttr('fee_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td></td>
</tr>


<tr>
    <td><strong>Assignment</strong></td>

    <td class="text-center">
        <input type="checkbox"
               name="assignment_add"
               {!! permissionAttr('assignment_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td></td>

    <td class="text-center">
        <input type="checkbox"
               name="assignment_delete"
               {!! permissionAttr('assignment_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="assignment_view"
               {!! permissionAttr('assignment_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="assignment_view_all"
               {!! permissionAttr('assignment_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td></td>
</tr>


<tr>
    <td><strong>Syllabus</strong></td>

    <td class="text-center">
        <input type="checkbox" name="syllabus_add"
               {!! permissionAttr('syllabus_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="syllabus_edit"
               {!! permissionAttr('syllabus_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="syllabus_delete"
               {!! permissionAttr('syllabus_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-checkbox" name="syllabus_view"
               {!! permissionAttr('syllabus_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-all-checkbox" name="syllabus_view_all"
               {!! permissionAttr('syllabus_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>

<tr>
    <td><strong>PGN Library</strong></td>

    <td class="text-center">
        <input type="checkbox" name="pgn_library_add"
               {!! permissionAttr('pgn_library_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="pgn_library_edit"
               {!! permissionAttr('pgn_library_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" name="pgn_library_delete"
               {!! permissionAttr('pgn_library_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-checkbox" name="pgn_library_view"
               {!! permissionAttr('pgn_library_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox" class="view-all-checkbox" name="pgn_library_view_all"
               {!! permissionAttr('pgn_library_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">-</td>
</tr>

<tr>
    <td><strong>Roles</strong></td>

    <td class="text-center">
        <input type="checkbox"
               name="role_add"
               {!! permissionAttr('role_add',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               name="role_edit"
               {!! permissionAttr('role_edit',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               name="role_delete"
               {!! permissionAttr('role_delete',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-checkbox"
               name="role_view"
               {!! permissionAttr('role_view',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td class="text-center">
        <input type="checkbox"
               class="view-all-checkbox"
               name="role_view_all"
               {!! permissionAttr('role_view_all',$permission,$isAdmin,$permissions) !!}>
    </td>

    <td></td>
</tr>

@php
    $curriculumModules = [
        'syllabus' => 'Syllabus',
        'pgn_library' => 'PGN Library',
        'test_links' => 'Test Links',
        'study_materials' => 'Study Materials',
    ];
@endphp

@foreach($curriculumModules as $prefix => $label)
<tr>
    <td><strong>{{ $label }}</strong></td>
    <td class="text-center">
        <input type="checkbox" name="{{ $prefix }}_add" {!! permissionAttr($prefix.'_add', $permission, $isAdmin, $permissions) !!}>
    </td>
    <td class="text-center">
        <input type="checkbox" name="{{ $prefix }}_edit" {!! permissionAttr($prefix.'_edit', $permission, $isAdmin, $permissions) !!}>
    </td>
    <td class="text-center">
        <input type="checkbox" name="{{ $prefix }}_delete" {!! permissionAttr($prefix.'_delete', $permission, $isAdmin, $permissions) !!}>
    </td>
    <td class="text-center">
        <input type="checkbox" class="view-checkbox" name="{{ $prefix }}_view" {!! permissionAttr($prefix.'_view', $permission, $isAdmin, $permissions) !!}>
    </td>
    <td class="text-center">
        <input type="checkbox" class="view-all-checkbox" name="{{ $prefix }}_view_all" {!! permissionAttr($prefix.'_view_all', $permission, $isAdmin, $permissions) !!}>
    </td>
    <td></td>
</tr>
@endforeach


</tbody>



</table>

</div>



                          <div class="text-right">

    @if($isAdmin || $permissions?->role_edit == 1)
        <button class="btn btn-primary btn-lg px-4">
            <i class="fa fa-save mr-1"></i> Save Permissions
        </button>
    @endif

</div>
                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <x-admin-footer />

    </div>

</div>

</body>

<script>
document.querySelectorAll("tr").forEach(function(row){

    let view = row.querySelector(".view-checkbox");
    let viewAll = row.querySelector(".view-all-checkbox");

    if(view && viewAll){

        view.addEventListener("change", function () {
            if(this.checked){
                viewAll.checked = false;
            }
        });

        viewAll.addEventListener("change", function () {
            if(this.checked){
                view.checked = false;
            }
        });

    }

});
</script>


