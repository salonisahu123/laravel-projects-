@extends('layouts.business_master')

@section('title', 'Edit Role')

@section('content')

@component('components.breadcrumb')
    @slot('li_1') User Management @endslot
    @slot('title') Edit Role @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Role</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Role Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Assign Permissions</label>
                        
                        @foreach($permissions as $group => $groupPermissions)
                        <div class="card mb-3 shadow-none border">
                            <div class="card-header bg-light py-2">
                                <h6 class="card-title mb-0">{{ $group }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($groupPermissions as $permission)
                                    <div class="col-md-3">
                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                @php
                                                    // Clean up the name for display
                                                    $displayName = str_replace(['view_', 'manage_'], '', $permission->name);
                                                    $displayName = str_ireplace($group.'_', '', $displayName);
                                                    $displayName = ucwords(str_replace('_', ' ', $displayName));
                                                    $displayName = trim($displayName);
                                                @endphp
                                                {{ $displayName === '' || strtolower($displayName) === strtolower($group) ? 'All' : $displayName }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Role</button>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
