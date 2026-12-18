@extends('layouts.master')
@section('title') Edit Role @endsection
@section('content')
@component('components.breadcrumb')
    @slot('li_1') Roles Management @endslot
    @slot('title') Edit Role @endslot
@endcomponent

<style>
.etiop-card {
    background: #ffffff;
    border: 1px solid #edf2f7;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    overflow: hidden;
}
.etiop-card .card-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    padding: 16px 20px;
}
</style>

<!-- TOP BANNER -->
<div class="row mb-3 pb-1">
    <div class="col-12">
        <div class="d-flex align-items-lg-center flex-lg-row flex-column justify-content-between gap-3">
            <div class="flex-grow-1">
                <h4 class="fs-18 mb-1 fw-bold text-dark">
                    Edit System Role
                </h4>
                <p class="text-muted mb-0 fs-13">
                    Update role designation, title, and operational identity.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('roles.index') }}" class="btn btn-sm btn-light border px-3 py-2 fs-12 rounded-3">
                    <i class="ri-arrow-left-line me-1" style="color: #851425;"></i> Back to All Roles
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6 col-lg-8 col-12">
        <div class="card etiop-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="avatar-xs me-2">
                        <span class="avatar-title rounded-circle text-white fs-14" style="background: #851425;">
                            <i class="ri-pencil-fill"></i>
                        </span>
                    </div>
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">Update Role: {{ $role->role_name }}</h5>
                </div>
                <span class="badge px-3 py-1 rounded-pill" style="background: rgba(133, 20, 37, 0.08); color: #851425; font-weight: 600; font-size: 11px;">
                    Role #{{ $role->id }}
                </span>
            </div><!-- end card header -->
            
            <div class="card-body p-4">
                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="role_name" class="form-label fw-semibold text-dark fs-13">
                            Role Name / Title <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="ri-shield-user-line"></i>
                            </span>
                            <input 
                                type="text" 
                                class="form-control border-start-0 ps-0 @error('role_name') is-invalid @enderror" 
                                id="role_name" 
                                name="role_name" 
                                placeholder="Enter role name" 
                                value="{{ old('role_name', $role->role_name) }}" 
                                required
                                autofocus
                            >
                        </div>
                        @error('role_name')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p-3 mb-4 rounded-3" style="background: #f8fafc; border: 1px solid #edf2f7;">
                        <div class="d-flex align-items-start">
                            <i class="ri-information-line fs-18 me-2" style="color: #851425;"></i>
                            <p class="text-muted fs-12 mb-0">
                                Updating this role title will immediately reflect across all assigned users and staff members in the system.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <a href="{{ route('roles.index') }}" class="btn btn-light border px-3 py-2 rounded-3 text-secondary fs-13">
                            Cancel
                        </a>
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center" 
                                style="background: #851425; font-weight: 500; border: none;">
                            <i class="ri-check-line me-1 fs-16"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

@endsection

@section('script')
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
