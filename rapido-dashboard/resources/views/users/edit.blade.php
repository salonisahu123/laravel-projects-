@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User: ' . $user->name)

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="{{ route('users.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Users List
        </a>
        <h4 class="fw-bold mb-1">Edit User Profile</h4>
        <p class="text-muted small mb-0">Modify information, roles, and status for <strong>{{ $user->name }}</strong>.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="role" class="form-label fw-semibold small">Role <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>Customer (User)</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="status" class="form-label fw-semibold small">Account Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-4 pt-3 border-top">
                            <h6 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-lock text-danger me-1"></i>Reset Password (Optional)</h6>
                            <p class="text-muted small mb-3">Leave blank if you do not want to alter this user's password.</p>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Leave empty to keep current">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-type new password">
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4 pt-3 border-top">
                        <a href="{{ route('users.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-rapido">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="card-custom p-4 text-center">
                <div class="avatar-circle avatar-circle-lg mx-auto mb-3" style="background: #fee2e2; color: #dc2626;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold text-dark mb-0">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                
                <div class="mb-3">
                    @if($user->status === 'active')
                        <span class="badge-active"><span class="badge-dot"></span> Active Account</span>
                    @else
                        <span class="badge-inactive"><span class="badge-dot"></span> Inactive Account</span>
                    @endif
                </div>

                <div class="text-start border-top pt-3 small text-muted">
                    <div class="d-flex justify-content-between py-1">
                        <span>User ID:</span>
                        <span class="fw-bold text-dark">#{{ $user->id }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Joined Date:</span>
                        <span class="fw-bold text-dark">{{ $user->created_at ? $user->created_at->format('M d, Y') : '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Last Updated:</span>
                        <span class="fw-bold text-dark">{{ $user->updated_at ? $user->updated_at->diffForHumans() : '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

