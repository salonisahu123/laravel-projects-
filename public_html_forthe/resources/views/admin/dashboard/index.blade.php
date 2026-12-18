@extends('admin.layouts.app')

@section('title', 'Dashboard')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/permission.css') }}">
@endpush

@section('content')

@php
    $activeRoles = $user->roles
        ->filter(function ($role) {
            return $role->status && ($role->pivot->status ?? false);
        })
        ->values();

    $roleCategories = $activeRoles
        ->map(fn ($role) => $role->roleCategory)
        ->filter()
        ->unique('id')
        ->values();

    $isSuperAdmin = $activeRoles->contains('slug', 'super-admin');
@endphp

@include('admin.partials.breadcrumb', [
    'title' => 'Dashboard',
    'breadcrumb' => [
        ['name' => 'Dashboard']
    ]
])

<div class="dashboard-page">

    <div class="ib-welcome-card mb-4">
        <div>
            <span class="ib-welcome-kicker">Welcome Back</span>

            <h3>
                {{ $user->name ?? 'Admin' }}
            </h3>

            <p>
                Manage vendors, hospitality opportunities, roles, permissions and platform activity from one place.
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-danger">
                <i class="fa fa-sign-out-alt"></i>
                Logout
            </button>
        </form>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card ib-stat-card">
                <div class="card-body">
                    <div class="ib-stat-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                    <div>
                        <span>Active Roles</span>
                        <h3>{{ $activeRoles->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card ib-stat-card">
                <div class="card-body">
                    <div class="ib-stat-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    <div>
                        <span>Role Categories</span>
                        <h3>{{ $roleCategories->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card ib-stat-card">
                <div class="card-body">
                    <div class="ib-stat-icon">
                        <i class="fa-solid fa-crown"></i>
                    </div>

                    <div>
                        <span>Account Type</span>
                        <h3>{{ $isSuperAdmin ? 'Super' : 'User' }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card ib-stat-card">
                <div class="card-body">
                    <div class="ib-stat-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <div>
                        <span>Status</span>
                        <h3>{{ $user->status ? 'Active' : 'Inactive' }}</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-xl-8 mb-4">
            <div class="card ib-dashboard-card h-100">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="card-title mb-1">Quick Access</h4>
                            <p class="text-muted mb-0">Open the most used admin modules quickly.</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <a href="{{ route('vendors.index') }}" class="ib-quick-link">
                                <div class="ib-quick-icon">
                                    <i class="fa-solid fa-building"></i>
                                </div>

                                <div>
                                    <strong>Vendor Management</strong>
                                    <span>Review vendor profiles and documents</span>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6 mb-3">
                            <a href="{{ route('job-portal.job-seekers.index') }}" class="ib-quick-link">
                                <div class="ib-quick-icon">
                                    <i class="fa-solid fa-briefcase"></i>
                                </div>

                                <div>
                                    <strong>Job Portal</strong>
                                    <span>Manage seekers, recruiters and listings</span>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6 mb-3">
                            <a href="{{ route('hotel-property.consultants.index') }}" class="ib-quick-link">
                                <div class="ib-quick-icon">
                                    <i class="fa-solid fa-hotel"></i>
                                </div>

                                <div>
                                    <strong>Hotel Property</strong>
                                    <span>Consultants and property listings</span>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6 mb-3">
                            <a href="{{ route('hotel-assets.asset-sellers.index') }}" class="ib-quick-link">
                                <div class="ib-quick-icon">
                                    <i class="fa-solid fa-boxes-stacked"></i>
                                </div>

                                <div>
                                    <strong>Hotel Assets</strong>
                                    <span>Asset sellers, buyers and listings</span>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6 mb-3">
                            <a href="{{ route('roles.index') }}" class="ib-quick-link">
                                <div class="ib-quick-icon">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>

                                <div>
                                    <strong>Roles</strong>
                                    <span>Manage role access and status</span>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6 mb-3">
                            <a href="{{ route('permissions.index') }}" class="ib-quick-link">
                                <div class="ib-quick-icon">
                                    <i class="fa-solid fa-key"></i>
                                </div>

                                <div>
                                    <strong>Permissions</strong>
                                    <span>Configure module permissions</span>
                                </div>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-4 mb-4">
            <div class="card ib-dashboard-card h-100">
                <div class="card-body">

                    <h4 class="card-title mb-1">Your Access</h4>
                    <p class="text-muted mb-4">Active roles assigned to your account.</p>

                    @if($activeRoles->count())
                        <div class="ib-role-list">
                            @foreach($activeRoles as $role)
                                <div class="ib-role-item">
                                    <div>
                                        <strong>{{ $role->name }}</strong>
                                        <span>{{ $role->roleCategory?->name ?? 'General' }}</span>
                                    </div>

                                    <span class="badge bg-success">Active</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="ib-empty-state">
                            <i class="fa-regular fa-circle-question"></i>
                            <p>No active roles found.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

</div>

@endsection