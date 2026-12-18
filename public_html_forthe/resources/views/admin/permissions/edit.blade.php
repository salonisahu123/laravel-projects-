@extends('admin.layouts.app')

@section('title', 'Edit Permission')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/permission.css') }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Edit Permission',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Permissions', 'url' => route('permissions.index')],
        ['name' => 'Edit Permission']
    ]
])

@php
    $permissionsByCategory = $permissions->groupBy(function ($permission) {
        return $permission->roleCategory?->name ?? 'Global Permissions';
    });
@endphp

<div class="content-wrapper">

    <div class="card border-0 shadow-sm permission-card">
        <div class="card-body p-3">

            <form action="{{ route('permissions.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Select Role --}}
                <div class="row mb-4">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">
                            Select Role
                        </label>

                        <select name="role_id"
                                class="form-control role-select @error('role_id') is-invalid @enderror"
                                required>

                            @foreach($roles as $roleItem)
                                <option value="{{ $roleItem->id }}"
                                    {{ old('role_id', $role->id) == $roleItem->id ? 'selected' : '' }}>
                                    {{ $roleItem->name }}

                                    @if($roleItem->roleCategory)
                                        — {{ $roleItem->roleCategory->name }}
                                    @endif
                                </option>
                            @endforeach

                        </select>

                        @error('role_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Permission Sections --}}
                @forelse($permissionsByCategory as $categoryName => $categoryPermissions)

                    @php
                        $displayName = $categoryName === 'Global Permissions'
                            ? 'Dashboard'
                            : $categoryName;
                    @endphp

                    <div class="permission-module-row">

                        <div class="row align-items-start">

                            {{-- Left title --}}
                            <div class="col-lg-3 mb-4 mb-lg-0">
                                <div class="permission-module-title">
                                    {{ $displayName }}
                                </div>

                                <div class="permission-module-subtitle">
                                    Manage {{ strtolower($displayName) }} access
                                </div>
                            </div>

                            {{-- Permission switches --}}
                            <div class="col-lg-9">

                                <div class="permission-list">

                                    @foreach($categoryPermissions as $permission)

                                        <div class="permission-item">

                                            <span class="permission-name">
                                                {{ str_replace('-', ' ', str_replace('dashboard-', '', $permission->slug)) }}
                                            </span>

                                            <label class="permission-switch">
                                                <input type="checkbox"
                                                       name="permission_ids[]"
                                                       value="{{ $permission->id }}"
                                                       id="permission_{{ $permission->id }}"

                                                       {{ in_array(
                                                            $permission->id,
                                                            old('permission_ids', $assignedPermissionIds)
                                                        ) ? 'checked' : '' }}>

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
                        No active permissions found. Please add permission records first.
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
                        Update Permission
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection