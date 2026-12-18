@extends('layouts.app')

@section('title', 'Change Password')
@section('page-title', 'Change Password')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Security & Password</h4>
        <p class="text-muted small mb-0">Ensure your administrative account is secured with a strong password.</p>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card-custom p-4">
                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold small">Current Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="Enter current password" required>
                        </div>
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-key text-muted"></i></span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimum 6 characters" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-check text-muted"></i></span>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter new password" required>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-rapido">
                            <i class="fa-solid fa-shield-halved me-1"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-6 mt-3 mt-lg-0">
            <div class="card-custom p-4 bg-light">
                <h6 class="fw-bold mb-2"><i class="fa-solid fa-shield-cat text-danger me-2"></i>Password Guidelines</h6>
                <p class="text-muted small mb-2">To keep your administrator account secure, follow these best practices:</p>
                <ul class="text-muted small ps-3 mb-3">
                    <li>Minimum 6 characters (8+ recommended)</li>
                    <li>Include a combination of letters, numbers, and symbols</li>
                    <li>Avoid reusing passwords across other portals or personal emails</li>
                    <li>Never share your admin credentials with anyone</li>
                </ul>
                <div class="p-3 bg-white rounded-3 border small">
                    <span class="fw-bold text-dark"><i class="fa-solid fa-circle-info text-primary me-1"></i>Need to reset?</span>
                    <p class="text-muted mb-0 mt-1">If you ever forget your password, you can run database seeders or reset it directly in database console.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

