@extends('layouts.app')

@section('title')
Company Profile
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/employee.css') }}">
@endsection

@section('content')

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
@endphp

<style>
.profile-card{
    background:#fff;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}
</style>

<div class="container-fluid">

    {{-- ❌ NO PERMISSION MESSAGE --}}
    @if(Auth::user()->is_admin != 'ADM' && (!($permission && $permission->company_show == 2)))
        <div class="alert alert-danger">
            You do not have permission to view company details.
        </div>

    @else

    <!-- COMPANY HEADER -->
    <div class="profile-card p-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">

        <div class="d-flex align-items-center gap-3">
            <img src="{{ $company->image ? asset('uploads/company/'.$company->image) : URL::asset('build/images/users/avatar-1.jpg') }}"
                 class="rounded-circle shadow-sm border" width="80" height="80" style="object-fit:cover;">

            <div>
                <div class="d-flex align-items-center gap-2">
                    <h4 class="mb-0 fw-bold text-dark">{{ $company->name }}</h4>
                    @if(!empty($company->company_code))
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">{{ $company->company_code }}</span>
                    @endif
                </div>
                <p class="text-muted mb-1 small">{{ $company->industry ?? 'Company' }}</p>
                <small class="text-muted">
                    📍 {{ $company->website ?? 'No Website' }}
                </small>
            </div>
        </div>

        <div>
            <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-1.5 rounded-pill d-flex align-items-center gap-1.5 fw-semibold shadow-sm bg-white">
                <i class="ri-arrow-left-line"></i> Back to My Companies
            </a>
        </div>

    </div>

    <div class="row">

        <!-- LEFT BOX -->
        <div class="col-md-6">
            <div class="profile-card p-4">

                <h5 class="mb-3">Company Details</h5>

                <p><strong>Email:</strong> {{ $company->email }}</p>
                <p><strong>Mobile:</strong> {{ $company->mobile_no }}</p>
                <p><strong>Company Code:</strong> {{ $company->company_code }}</p>
                <p><strong>Industry:</strong> {{ $company->industry ?? '-' }}</p>
                <p><strong>Website:</strong> {{ $company->website ?? '-' }}</p>
                <p><strong>Role:</strong> {{ $company->role_id ?? '-' }}</p>
                <p><strong>Created At:</strong> {{ $company->created_at->format('d M Y') }}</p>

            </div>
        </div>

        <!-- RIGHT BOX -->
        <div class="col-md-6">
            <div class="profile-card p-4">

                <h5 class="mb-3">Owner Info</h5>

                <p><strong>Name:</strong>
                    {{ $company->owner_fname }} {{ $company->owner_mname }} {{ $company->owner_lname }}
                </p>

                <p><strong>Company Type:</strong> {{ $company->is_admin }}</p>

                <p><strong>Slug:</strong> {{ $company->company_slug }}</p>

                <p><strong>Status:</strong>
                    <span class="badge bg-success">Active</span>
                </p>

            </div>
        </div>

    </div>

    @endif

</div>

@endsection