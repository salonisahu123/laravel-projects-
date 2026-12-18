@extends('layouts.app')

@section('title', 'User Details')
@section('page-title', 'User Details: ' . $user->name)

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('users.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Users
            </a>
            <h4 class="fw-bold mb-1">User Details</h4>
            <p class="text-muted small mb-0">Overview and profile info of user #{{ $user->id }}</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('users.toggle-status', $user) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-dark" @disabled($user->id === auth()->id())>
                    @if($user->status === 'active')
                        <i class="fa-solid fa-ban text-danger me-1"></i> Deactivate User
                    @else
                        <i class="fa-solid fa-check text-success me-1"></i> Activate User
                    @endif
                </button>
            </form>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-rapido">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profile
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-custom p-4 text-center">
                <div class="avatar-circle avatar-circle-lg mx-auto mb-3" style="background: {{ $user->role === 'admin' ? '#fee2e2' : '#f1f5f9' }}; color: {{ $user->role === 'admin' ? '#dc2626' : '#475569' }};">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <div class="mb-3">
                    @if($user->status === 'active')
                        <span class="badge-active"><span class="badge-dot"></span> Active Account</span>
                    @else
                        <span class="badge-inactive"><span class="badge-dot"></span> Inactive Account</span>
                    @endif
                </div>

                <div class="border-top pt-3 text-start small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Account Role:</span>
                        <span class="fw-bold text-capitalize">{{ $user->role }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Phone Number:</span>
                        <span class="fw-bold">{{ $user->phone ?? 'Not provided' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">User ID:</span>
                        <span class="fw-bold font-monospace">#{{ $user->id }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Registered On:</span>
                        <span class="fw-bold">{{ $user->created_at ? $user->created_at->format('M d, Y h:i A') : '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-custom p-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-clock-rotate-left text-danger me-2"></i>Activity & Ride Summary</h5>
                
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small">Total Bookings</span>
                            <h4 class="fw-bold text-dark mt-1 mb-0">12</h4>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small">Completed Rides</span>
                            <h4 class="fw-bold text-success mt-1 mb-0">11</h4>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3 text-center border">
                            <span class="text-muted small">Cancelled Rides</span>
                            <h4 class="fw-bold text-danger mt-1 mb-0">1</h4>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2">Account Actions & Safety</h6>
                <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold text-dark">Remove this user</div>
                        <div class="text-muted small">Permanently delete user record and history from system database.</div>
                    </div>
                    @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user completely?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fa-regular fa-trash-can me-1"></i> Delete User
                            </button>
                        </form>
                    @else
                        <span class="badge bg-secondary">Current Admin</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

