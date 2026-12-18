@extends('admin.layouts.app')

@section('title', 'Edit Permission')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/permission.css') }}">

<style>
.permission-card {
    border-radius: 14px;
}

.permission-module-row {
    border: 1px solid #eef0f3;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 16px;
    background: #fff;
}

.permission-module-title {
    font-size: 16px;
    font-weight: 700;
    color: #001b3f;
    margin-bottom: 4px;
}

.permission-module-subtitle {
    font-size: 12px;
    color: #7a7f8c;
}

.permission-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 14px;
}

.permission-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
    border: 1px solid #edf0f4;
    border-radius: 10px;
    padding: 10px 12px;
}

.permission-name {
    font-size: 13px;
    font-weight: 600;
    color: #111827;
    text-transform: capitalize;
}

.module-left {
    min-width: 220px;
}

@media(max-width: 768px) {
    .permission-module-row {
        padding: 14px;
    }

    .permission-list {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(PermissionHelper::hasPermission('Permissions', 'edit'))

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Edit Permission',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Permissions', 'url' => route('admin.permissions.index')],
        ['name' => 'Edit Permission']
    ]
])

@php
$modulePermissions = [

    'Dashboard' => [
        'view_own',
        'view_all'
    ],

    'Roles' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'delete'
    ],

    'Permissions' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'delete'
    ],

    'Client Management' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'delete',
        'change_status'
    ],

    'Staff Management' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'delete',
        'change_status'
    ],

    'Projects' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'delete',
        'assign_project',
        'change_stage',
        'reopen_project',
        'change_status'
    ],

    'Document Management' => [
        'view_own',
        'view_all',
        'reupload_documents',
        'upload_on_behalf',
        'verify_documents',
        'reject_documents',
        'download_documents',
        'view_history',
        'delete'
    ],

    'Forms' => [
        'view_own',
        'view_all',
        'generate_form',
        'edit_form',
        'download_form',
    ],

    'Portal Credentials' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'reveal_credentials',
        'delete'
    ],

    'Task Management' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'delete',
        'assign_tasks',
        'change_status'
    ],

    'Query Management' => [
        'view_own',
        'view_all',
        'add',
        'edit',
        'delete',
        'respond_query'
    ],
    
    'Notifications' => [
    'view_own',
    'view_all',
    ],

    'Audit Logs' => [
        'view_all'
    ],

    'Completion Reports' => [
        'view_own',
        'view_all',
        'generate_report',
        'download_report'
    ],
];
@endphp

<div class="content-wrapper">

    <div class="card shadow-sm border-0 permission-card">
        <div class="card-body">

            <form action="{{ route('admin.permissions.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ROLE --}}
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Select Role</label>

                        <select name="role_id" class="form-control custom-select-role">
                            @foreach($roles as $r)
                                <option value="{{ $r->id }}"
                                    {{ $r->id == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($r->role) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- PERMISSION MODULES --}}
                @foreach($modulePermissions as $module => $permissions)

                    @php
                        $existing = $rolePermissions[$module] ?? [];
                    @endphp

                    <div class="permission-module-row">

                        <div class="row align-items-start">

                            {{-- MODULE NAME --}}
                            <div class="col-md-3 mb-3 mb-md-0 module-left">
                                <div class="permission-module-title">
                                    {{ $module }}
                                </div>

                                <div class="permission-module-subtitle">
                                    Manage {{ strtolower($module) }} access
                                </div>

                                <input type="hidden"
                                       name="permissions[{{ $loop->index }}][module_name]"
                                       value="{{ $module }}">
                            </div>

                            {{-- PERMISSIONS --}}
                            <div class="col-md-9">
                                <div class="permission-list">

                                    @foreach($permissions as $perm)

                                        <div class="permission-item">

                                            <span class="permission-name">
                                                {{ str_replace('_',' ', $perm) }}
                                            </span>

                                            <label class="switch mb-0">
                                                <input type="checkbox"
                                                       name="permissions[{{ $loop->parent->index }}][permissions][]"
                                                       value="{{ $perm }}"
                                                       {{ in_array($perm, $existing) ? 'checked' : '' }}>

                                                <span class="slider round"></span>
                                            </label>

                                        </div>

                                    @endforeach

                                </div>
                            </div>

                        </div>

                    </div>

                @endforeach

                {{-- BUTTONS --}}
                <div class="mt-4 text-end">
                    <a href="{{ route('admin.permissions.index') }}"
                       class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-dark">
                        Update Permission
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to edit permissions.
    </div>
</div>

@endif

@endsection