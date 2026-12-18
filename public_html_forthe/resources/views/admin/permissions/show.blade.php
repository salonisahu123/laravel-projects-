@extends('admin.layouts.app')

@section('title', 'View Permission')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/permission.css') }}">
 <style>
        .readonly-switch .permission-slider {
            cursor: not-allowed;
        }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Permission',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Permissions', 'url' => route('permissions.index')],
        ['name' => 'View Permission']
    ]
])

@php
    /*
    |--------------------------------------------------------------------------
    | Group permission cards by first slug part
    | dashboard-view-own  → Dashboard
    | roles-view-all      → Roles
    | permissions-add     → Permissions
    |--------------------------------------------------------------------------
    */
    $permissionsByModule = $permissions->groupBy(function ($permission) {
        return explode('-', $permission->slug)[0];
    });

    $moduleNames = [
        'dashboard' => 'Dashboard',
        'roles' => 'Roles',
        'permissions' => 'Permissions',
        'vendors' => 'Vendor Management',
    ];
@endphp

<div class="content-wrapper">

    <div class="card border-0 shadow-sm permission-card">
        <div class="card-body p-3">

            {{-- Selected Role --}}
            <div class="row mb-4">
                <div class="col-md-5">
                    <label class="form-label fw-bold">Role</label>

                    <input type="text"
                           class="form-control role-input"
                           value="{{ $role->name }}"
                           readonly>
                </div>
            </div>

            {{-- Permission Modules --}}
            @forelse($permissionsByModule as $moduleSlug => $modulePermissions)

                @php
                    $moduleName = $moduleNames[$moduleSlug]
                        ?? ucwords(str_replace('-', ' ', $moduleSlug));
                @endphp

                <div class="permission-module-row">

                    <div class="row align-items-start">

                        {{-- Module heading --}}
                        <div class="col-lg-3 mb-4 mb-lg-0">
                            <div class="permission-module-title">
                                {{ $moduleName }}
                            </div>

                            <div class="permission-module-subtitle">
                                Manage {{ strtolower($moduleName) }} access
                            </div>
                        </div>

                        {{-- Read-only switches --}}
                        <div class="col-lg-9">
                            <div class="permission-list">

                                @foreach($modulePermissions as $permission)

                                    @php
                                        $permissionName = str_replace(
                                            '-',
                                            ' ',
                                            preg_replace(
                                                '/^' . preg_quote($moduleSlug, '/') . '-/',
                                                '',
                                                $permission->slug
                                            )
                                        );
                                    @endphp

                                    <div class="permission-item">

                                        <span class="permission-name">
                                            {{ $permissionName }}
                                        </span>

                                        <label class="permission-switch readonly-switch">
                                            <input type="checkbox"
                                                disabled
                                                {{ in_array($permission->id, $assignedPermissionIds) ? 'checked' : '' }}>

                                            <span class="permission-slider"></span>
                                        </label>

                                    </div>

                                @endforeach

                            </div>
                        </div>

                    </div>

                </div>

            @empty

                <div class="alert alert-warning">
                    No active permissions found.
                </div>

            @endforelse

            <div class="text-end mt-4">
                <a href="{{ route('permissions.index') }}"
                   class="btn btn-dark px-4">
                    ← Back
                </a>
            </div>

        </div>
    </div>

</div>

@endsection