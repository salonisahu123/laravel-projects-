@extends('layouts.app')

@section('title', 'Admin Profile')
@section('page-title', 'My Account Profile')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Account Settings</h4>
        <p class="text-muted small mb-0">Update your personal account details and communication preferences.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom p-4">
                <form action="{{ route('profile.update') }}" method="POST">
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
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+251 91 ...">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">System Role</label>
                            <input type="text" class="form-control bg-light text-capitalize" value="{{ $user->role }}" disabled>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-rapido">
                            <x-icon name="save" size="16" /> Save Changes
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
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 rounded-pill mb-3">
                    <i class="fa-solid fa-shield-halved me-1"></i> {{ ucfirst($user->role) }}
                </span>

                <div class="text-start border-top pt-3 small text-muted">
                    <div class="d-flex justify-content-between py-1">
                        <span>Account Status:</span>
                        <span class="badge-active py-0 px-2">Active</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Member Since:</span>
                        <span class="fw-bold text-dark">{{ $user->created_at ? $user->created_at->format('M Y') : '—' }}</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('password.change') }}" class="btn btn-outline-dark btn-sm w-100">
                        <i class="fa-solid fa-key me-1"></i> Change Security Password
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

