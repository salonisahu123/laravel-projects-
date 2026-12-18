@extends('admin.layouts.app')

@section('title', 'Add Permission')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/permission.css') }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Add Permission',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Permissions', 'url' => route('permissions.index')],
        ['name' => 'Add Permission']
    ]
])

@php
    /*
    |--------------------------------------------------------------------------
    | Group by module_name
    |--------------------------------------------------------------------------
    | Dashboard → Dashboard permissions
    | Roles → Roles permissions
    | Permissions → Permissions permissions
    */
    $permissionsByModule = $permissions
        ->filter(fn ($permission) => !empty($permission->module_name))
        ->groupBy('module_name');
@endphp

<div class="content-wrapper">

    <div class="card border-0 shadow-sm permission-card">
        <div class="card-body p-4">

            <form action="{{ route('permissions.store') }}" method="POST">
                @csrf

                {{-- Select Role --}}
                <div class="row mb-4">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">
                            Select Role
                        </label>

                        <select name="role_id"
                                class="form-control role-select @error('role_id') is-invalid @enderror"
                                required>
                            <option value="">Select Role</option>

                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}

                                    @if($role->roleCategory)
                                        — {{ $role->roleCategory->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('role_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Permission Module Cards --}}
                @forelse($permissionsByModule as $moduleName => $modulePermissions)

                    <div class="permission-module-row">

                        <div class="row align-items-start">

                            {{-- Left Module Detail --}}
                            <div class="col-lg-3 mb-4 mb-lg-0">
                                <div class="permission-module-title">
                                    {{ $moduleName }}
                                </div>

                                <div class="permission-module-subtitle">
                                    Manage {{ strtolower($moduleName) }} access
                                </div>
                            </div>

                            {{-- Permission Toggles --}}
                            <div class="col-lg-9">
                                <div class="permission-list">

                                    @foreach($modulePermissions as $permission)

                                        @php
                                            /*
                                            | Example:
                                            | Dashboard View All → View All
                                            | Roles Add → Add
                                            */
                                            $permissionLabel = trim(
                                                preg_replace(
                                                    '/^' . preg_quote($moduleName, '/') . '\s*/i',
                                                    '',
                                                    $permission->name
                                                )
                                            );
                                        @endphp

                                        <div class="permission-item">

                                            <span class="permission-name">
                                                {{ $permissionLabel ?: $permission->name }}
                                            </span>

                                            <label class="permission-switch">
                                                <input type="checkbox"
                                                       name="permission_ids[]"
                                                       value="{{ $permission->id }}"
                                                       id="permission_{{ $permission->id }}"
                                                       {{ in_array($permission->id, old('permission_ids', [])) ? 'checked' : '' }}>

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
                        No module permissions found. Please add module_name for permission records.
                    </div>

                @endforelse

                <div class="text-end mt-4">

                    <a href="{{ route('permissions.index') }}"
                       class="btn btn-light border px-4">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn text-white px-4"
                            style="background:#1a3d26;">
                        Save Permission
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection