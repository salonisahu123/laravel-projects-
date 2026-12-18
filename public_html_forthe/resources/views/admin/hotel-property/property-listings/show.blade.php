@extends('admin.layouts.app')

@section('title', 'View Property Listing')

@push('css')
<link rel="stylesheet"
      href="{{ asset('admin/assets/css/property-listing-show.css') }}?v={{ time() }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Property Listing',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Property Listings',
            'url' => route(
                'hotel-property.property-listings.index'
            )
        ],
        [
            'name' => 'View Property Listing'
        ]
    ]
])

@php
    $stateName = $propertyListing->state?->name
        ?? $propertyListing->state_name
        ?? 'N/A';

    $districtName = $propertyListing->district?->name
        ?? 'N/A';

    $consultantName = null;

    if ($propertyListing->consultant) {
        $consultantName = trim(
            ($propertyListing->consultant->first_name ?? '')
            . ' '
            . ($propertyListing->consultant->last_name ?? '')
        );

        $consultantName = $consultantName
            ?: (
                $propertyListing->consultant->company_name
                ?? $propertyListing->consultant->email
                ?? 'Consultant #' . $propertyListing->consultant->id
            );
    }

    $ownerName = $propertyListing->user?->name
        ?? $propertyListing->user?->email
        ?? 'N/A';

    $priceDisplay = null;

    if (
        !empty($propertyListing->price) &&
        (float) $propertyListing->price > 0
    ) {
        $priceDisplay = '₹' . number_format(
            (float) $propertyListing->price,
            0
        );
    }

    $documentCount = $propertyListing->documents?->count() ?? 0;
    $enquiryCount = $propertyListing->enquiries?->count() ?? 0;
@endphp

<div class="content-wrapper property-show-wrapper">

    <div class="card property-show-card">

        {{-- Page Header --}}
        <div class="property-show-header">

            <div>

                <h4 class="property-show-header-title">
                    Property Listing Details
                </h4>

                <p class="property-show-header-text">
                    Complete property, verification, access and document information.
                </p>

            </div>

            <div class="property-show-actions">

                <a href="{{ route(
                        'hotel-property.property-listings.edit',
                        $propertyListing->id
                    ) }}"
                   class="btn btn-primary property-action-btn">

                    <i class="fa fa-edit me-1"></i>
                    Edit

                </a>

                <a href="{{ route(
                        'hotel-property.property-listings.index'
                    ) }}"
                   class="btn btn-light border property-action-btn">

                    <i class="fa fa-arrow-left me-1"></i>
                    Back

                </a>

            </div>

        </div>

        <div class="property-show-body">

            {{-- Main Summary --}}
            <div class="property-section">

                <div class="row align-items-start">

                    <div class="col-lg-4 mb-4 mb-lg-0">

                        @if($propertyListing->image)

                            <img src="{{ asset(
                                    ltrim(
                                        $propertyListing->image,
                                        '/'
                                    )
                                ) }}"
                                 alt="{{ $propertyListing->property_title }}"
                                 class="property-main-image">

                        @else

                            <div class="property-image-placeholder">
                                No Property Image Available
                            </div>

                        @endif

                    </div>

                    <div class="col-lg-8">

                        <h2 class="property-summary-title">
                            {{ $propertyListing->property_title }}
                        </h2>

                        <div class="property-summary-subtitle">

                            {{ $propertyListing->category?->name
                                ?? 'Property' }}

                            @if($propertyListing->theme)
                                · {{ $propertyListing->theme->name }}
                            @endif

                            @if($propertyListing->listing_type)
                                · {{ $propertyListing->listing_type }}
                            @endif

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Status
                                    </span>

                                    @if($propertyListing->status)

                                        <span class="property-badge badge-success">

                                            <i class="fa fa-check-circle"></i>

                                            Active

                                        </span>

                                    @else

                                        <span class="property-badge badge-danger">
                                            Inactive
                                        </span>

                                    @endif

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Property Value
                                    </span>

                                    <div class="property-price-value">
                                        {{ $priceDisplay ?? 'On Request' }}
                                    </div>

                                    @if($propertyListing->price_range)

                                        <span class="property-badge badge-neutral">
                                            {{ $propertyListing->price_range }}
                                        </span>

                                    @endif

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Property Category
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $propertyListing->category?->name
                                            ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Property Theme
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $propertyListing->theme?->name
                                            ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Listing Type
                                    </span>

                                    <div class="property-detail-value">
                                        {{ $propertyListing->listing_type
                                            ?? 'N/A' }}
                                    </div>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="property-detail-box">

                                    <span class="property-detail-label">
                                        Property ID
                                    </span>

                                    <div class="property-detail-value">
                                        #{{ $propertyListing->id }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Ownership and Management --}}
            <div class="property-section">

                <div class="property-section-heading">

                    <h5>
                        Ownership & Management
                    </h5>

                    <p>
                        Property owner, consultant and listing information.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Property Owner
                            </span>

                            <div class="property-detail-value">
                                {{ $ownerName }}
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Consultant
                            </span>

                            <div class="property-detail-value">
                                {{ $consultantName ?? 'N/A' }}
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Added On
                            </span>

                            <div class="property-detail-value">

                                {{ optional(
                                    $propertyListing->created_at
                                )->format('d M Y, h:i A') ?? 'N/A' }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Location --}}
            <div class="property-section">

                <div class="property-section-heading">

                    <h5>
                        Property Location
                    </h5>

                    <p>
                        State, district, city and postal information.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-3">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                State
                            </span>

                            <div class="property-detail-value">
                                {{ $stateName }}
                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                District
                            </span>

                            <div class="property-detail-value">
                                {{ $districtName }}
                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                City
                            </span>

                            <div class="property-detail-value">
                                {{ $propertyListing->city ?? 'N/A' }}
                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Pincode
                            </span>

                            <div class="property-detail-value">
                                {{ $propertyListing->pincode ?? 'N/A' }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Verification --}}
            <div class="property-section">

                <div class="property-section-heading">

                    <h5>
                        Verification Status
                    </h5>

                    <p>
                        Property, owner and Insight verification status.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Documents
                            </span>

                            @if($propertyListing->is_document_verified)

                                <span class="property-badge badge-success">

                                    <i class="fa fa-check-circle"></i>

                                    Documents Verified

                                </span>

                            @else

                                <span class="property-badge badge-warning">
                                    Documents Pending
                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Property Owner
                            </span>

                            @if($propertyListing->is_owner_verified)

                                <span class="property-badge badge-success">

                                    <i class="fa fa-check-circle"></i>

                                    Owner Verified

                                </span>

                            @else

                                <span class="property-badge badge-warning">
                                    Owner Pending
                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Insight Verification
                            </span>

                            @if($propertyListing->is_insight_verified)

                                <span class="property-badge badge-success">

                                    <i class="fa fa-check-circle"></i>

                                    Insight Verified

                                </span>

                            @else

                                <span class="property-badge badge-warning">
                                    Insight Pending
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            {{-- Labels and Features --}}
            <div class="property-section">

                <div class="property-section-heading">

                    <h5>
                        Labels & Features
                    </h5>

                    <p>
                        Property highlights, classifications and facilities.
                    </p>

                </div>

                <div class="row">

                    <div class="col-lg-6 mb-4 mb-lg-0">

                        <div class="property-detail-box property-tag-box">

                            <span class="property-detail-label">
                                Property Labels
                            </span>

                            <div>

                                @forelse($propertyListing->labels as $label)

                                    <span class="property-badge badge-neutral">
                                        {{ $label->name }}
                                    </span>

                                @empty

                                    <span class="text-muted">
                                        No labels assigned.
                                    </span>

                                @endforelse

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="property-detail-box property-tag-box">

                            <span class="property-detail-label">
                                Property Features
                            </span>

                            <div>

                                @forelse($propertyListing->features as $feature)

                                    <span class="property-badge badge-feature">
                                        {{ $feature->feature_name }}
                                    </span>

                                @empty

                                    <span class="text-muted">
                                        No property features added.
                                    </span>

                                @endforelse

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Documents --}}
            <div class="property-section">

                <div class="property-section-heading property-heading-flex">

                    <div>

                        <h5>
                            Property Documents
                        </h5>

                        <p>
                            Uploaded documents and their verification status.
                        </p>

                    </div>

                    <span class="property-count-badge">

                        {{ $documentCount }}

                        {{ $documentCount === 1
                            ? 'Document'
                            : 'Documents' }}

                    </span>

                </div>

                @forelse($propertyListing->documents as $document)

                    <div class="property-document-card">

                        <div class="row align-items-center">

                            <div class="col-md-4 mb-3 mb-md-0">

                                <div class="property-document-name">
                                    {{ $document->document_name }}
                                </div>

                                <div class="property-document-meta">

                                    Type:
                                    {{ $document->document_type
                                        ?? 'Not specified' }}

                                </div>

                                @if(
                                    $document->verifiedBy &&
                                    $document->verified_at
                                )

                                    <div class="property-document-meta">

                                        Verified by:

                                        {{ $document->verifiedBy->name
                                            ?? $document->verifiedBy->email
                                            ?? 'Admin' }}

                                        on

                                        {{ $document->verified_at
                                            ->format('d M Y, h:i A') }}

                                    </div>

                                @endif

                            </div>

                            <div class="col-md-2 mb-3 mb-md-0">

                                @if(
                                    $document->verification_status ===
                                    'verified'
                                )

                                    <span class="property-badge badge-success">
                                        Verified
                                    </span>

                                @elseif(
                                    $document->verification_status ===
                                    'rejected'
                                )

                                    <span class="property-badge badge-danger">
                                        Rejected
                                    </span>

                                @else

                                    <span class="property-badge badge-warning">
                                        Pending
                                    </span>

                                @endif

                            </div>

                            <div class="col-md-4 mb-3 mb-md-0">

                                <span class="property-detail-label">
                                    Remark
                                </span>

                                <div class="property-detail-value">
                                    {{ $document->remark
                                        ?? 'No verification remark' }}
                                </div>

                            </div>

                            <div class="col-md-2 text-md-end">

                                @if($document->file)

                                    <a href="{{ asset(
                                            ltrim(
                                                $document->file,
                                                '/'
                                            )
                                        ) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">

                                        View Document

                                    </a>

                                @else

                                    <span class="text-muted">
                                        File unavailable
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="property-empty-state">
                        No property documents uploaded.
                    </div>

                @endforelse

            </div>

            {{-- Access Settings --}}
            <div class="property-section">

                <div class="property-section-heading">

                    <h5>
                        Property Access Settings
                    </h5>

                    <p>
                        NDA, approval and enquiry access settings.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                NDA Required
                            </span>

                            <span class="property-badge {{ $propertyListing->is_nda_required
                                ? 'badge-warning'
                                : 'badge-neutral' }}">

                                {{ $propertyListing->is_nda_required
                                    ? 'Yes'
                                    : 'No' }}

                            </span>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Access Type
                            </span>

                            <div class="property-detail-value">

                                @switch($propertyListing->access_type)

                                    @case('nda_required')
                                        NDA Required
                                        @break

                                    @case('advisor_approval')
                                        Advisor Approval
                                        @break

                                    @default
                                        Public

                                @endswitch

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="property-detail-box">

                            <span class="property-detail-label">
                                Enquiries
                            </span>

                            <div class="property-detail-value">
                                {{ $enquiryCount }}
                            </div>

                        </div>

                    </div>

                    @if($propertyListing->access_note)

                        <div class="col-md-12">

                            <div class="property-access-note">

                                <span class="property-detail-label">
                                    Access Note
                                </span>

                                <div class="property-detail-value">
                                    {{ $propertyListing->access_note }}
                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

            {{-- Description --}}
            <div class="property-section">

                <div class="property-section-heading">

                    <h5>
                        Property Description
                    </h5>

                    <p>
                        Additional information about this property.
                    </p>

                </div>

                <div class="property-description">

                    @if($propertyListing->description)

                        {!! nl2br(
                            e($propertyListing->description)
                        ) !!}

                    @else

                        <span class="text-muted">
                            No property description added.
                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

<div class="card mt-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="mb-0">
                Related Property Enquiries
            </h5>

            <a href="{{ route('hotel-property.property-enquiries.index') }}"
               class="btn btn-sm btn-outline-primary">

                View All Enquiries

            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Mobile</th>
                        <th>Budget</th>
                        <th>Timeline</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($propertyListing->accessRequests as $requestItem)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $requestItem->full_name }}
                            </td>

                            <td>
                                {{ $requestItem->role }}
                            </td>

                            <td>
                                {{ $requestItem->mobile }}
                            </td>

                            <td>
                                {{ $requestItem->budget_range }}
                            </td>

                            <td>
                                {{ $requestItem->timeline }}
                            </td>

                            <td>
                                {{ $requestItem->status }}
                            </td>

                            <td>
                                {{ $requestItem->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>

                                <a href="{{ route(
                                    'hotel-property.property-enquiries.show',
                                    $requestItem->id
                                ) }}"
                                   class="btn btn-sm btn-primary">

                                    <i class="fa-solid fa-eye"></i>

                                </a>

                            </td>

                        </tr>

                    @empty


                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection