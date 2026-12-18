@extends('layouts.app')

@section('title', 'Add New User')
@section('page-title', 'Create User Account')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('users.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Users List
        </a>
        <h4 class="fw-bold mb-1">Add New User</h4>
        <p class="text-muted small mb-0">Create a customer or administrator profile in Etiop Rapido.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Abebe Bikila" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="abebe@example.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+251 91 ...">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="role" class="form-label fw-semibold small">User Role <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>Customer (User)</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="status" class="form-label fw-semibold small">Account Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="At least 6 characters" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-type password" required>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('users.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-rapido">
                            <i class="fa-solid fa-check me-1"></i> Save User
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="card-custom p-4 bg-light">
                <h6 class="fw-bold mb-2 text-dark"><i class="fa-solid fa-circle-info text-danger me-2"></i>User Types & Roles</h6>
                <p class="text-muted small mb-3">
                    <strong>Customer:</strong> Standard passenger who books rides, rates captains, and views ride history.
                </p>
                <p class="text-muted small mb-3">
                    <strong>Administrator:</strong> Has full access to manage drivers, verify documents, view financial statistics, and alter system settings.
                </p>
                <div class="alert alert-warning mb-0 small">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Active users can sign into mobile or portal apps immediately.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

