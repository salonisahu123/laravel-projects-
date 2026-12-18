@extends('admin.layouts.app')

@section('title', 'Vendor Details')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/vendor.css') }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Vendor Details',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Vendors', 'url' => route('vendors.index')],
        ['name' => $vendor->company_name ?? 'Vendor Details']
    ]
])

@php
    $reviewStatus = $vendor->vendorReview?->review_status ?? 'draft';

    $reviewClass = match ($reviewStatus) {
        'approved' => 'bg-success',
        'rejected' => 'bg-danger',
        'under_review' => 'bg-info text-dark',
        'submitted' => 'bg-primary',
        default => 'bg-secondary',
    };
@endphp

<div class="vendor-show-page">

    <div class="card ib-detail-card">
        <div class="card-body">

            <div class="ib-detail-header">

                <div class="ib-detail-title-wrap">

                    @if($vendor->user && $vendor->user->profile_image && file_exists(public_path($vendor->user->profile_image)))
                        <div class="ib-vendor-detail-avatar" style="background: transparent; border: none;">
                            <img src="{{ asset($vendor->user->profile_image) }}" alt="Profile Image" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #103f35;">
                        </div>
                    @else
                        <div class="ib-vendor-detail-avatar">
                            {{ strtoupper(substr($vendor->company_name ?? 'V', 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <span class="ib-card-kicker">
                            Vendor Profile
                        </span>

                        <h4 class="card-title mb-1">
                            {{ $vendor->company_name ?? 'Vendor Details' }}
                        </h4>

                        <p class="text-muted mb-0">
                            {{ $vendor->user?->email ?? 'Email not available' }}
                        </p>
                    </div>

                </div>

                <div class="ib-detail-actions">

                    <span class="badge {{ $reviewClass }} px-3 py-2">
                        {{ ucwords(str_replace('_', ' ', $reviewStatus)) }}
                    </span>

                    <a href="{{ route('vendors.edit', $vendor) }}"
                       class="btn btn-warning">
                        <i class="fa-regular fa-pen-to-square me-1"></i>
                        Edit
                    </a>

                    <a href="{{ route('vendors.index') }}"
                       class="btn btn-light border">
                        <i class="fa-solid fa-arrow-left me-1"></i>
                        Back
                    </a>

                </div>

            </div>

            <div class="row mb-4">

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="ib-summary-box">

                        <div class="ib-summary-icon">
                            <i class="fa-solid fa-user-check"></i>
                        </div>

                        <div>
                            <span>Profile</span>

                            @if($vendor->profile_completed)
                                <strong class="text-success">
                                    Completed
                                </strong>
                            @else
                                <strong class="text-warning">
                                    Pending
                                </strong>
                            @endif
                        </div>

                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="ib-summary-box">

                        <div class="ib-summary-icon">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </div>

                        <div>
                            <span>Documents</span>

                            @if($vendor->vendorDocument?->documents_completed)
                                <strong class="text-success">
                                    Uploaded
                                </strong>
                            @else
                                <strong class="text-warning">
                                    Pending
                                </strong>
                            @endif
                        </div>

                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="ib-summary-box">

                        <div class="ib-summary-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>

                        <div>
                            <span>Category</span>

                            <strong>
                                {{ $vendor->category?->name ?? 'N/A' }}
                            </strong>
                        </div>

                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="ib-summary-box">

                        <div class="ib-summary-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div>
                            <span>State</span>

                            <strong>
                                {{ $vendor->state?->name ?? 'N/A' }}
                            </strong>
                        </div>

                    </div>
                </div>

            </div>

            <ul class="nav nav-tabs vendor-tabs ib-vendor-tabs"
                id="vendorTab"
                role="tablist">

                <li class="nav-item" role="presentation">

                    <button class="nav-link active"
                            id="profile-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#vendor-profile"
                            type="button"
                            role="tab"
                            aria-controls="vendor-profile"
                            aria-selected="true">

                        <i class="fa-regular fa-id-card me-1"></i>
                        Profile
                    </button>

                </li>

                <li class="nav-item" role="presentation">

                    <button class="nav-link"
                            id="documents-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#vendor-documents"
                            type="button"
                            role="tab"
                            aria-controls="vendor-documents"
                            aria-selected="false">

                        <i class="fa-regular fa-file-lines me-1"></i>
                        Documents
                    </button>

                </li>

                <li class="nav-item" role="presentation">

                    <button class="nav-link"
                            id="review-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#vendor-review"
                            type="button"
                            role="tab"
                            aria-controls="vendor-review"
                            aria-selected="false">

                        <i class="fa-regular fa-circle-check me-1"></i>
                        Review
                    </button>

                </li>

            </ul>

            <div class="tab-content ib-tab-content"
                 id="vendorTabContent">

                <div class="tab-pane fade show active"
                     id="vendor-profile"
                     role="tabpanel"
                     aria-labelledby="profile-tab">

                    @include('admin.vendors.tabs.profile')
                </div>

                <div class="tab-pane fade"
                     id="vendor-documents"
                     role="tabpanel"
                     aria-labelledby="documents-tab">

                    @include('admin.vendors.tabs.documents')
                </div>

                <div class="tab-pane fade"
                     id="vendor-review"
                     role="tabpanel"
                     aria-labelledby="review-tab">

                    @include('admin.vendors.tabs.review')
                </div>

            </div>

        </div>
    </div>

</div>

@endsection