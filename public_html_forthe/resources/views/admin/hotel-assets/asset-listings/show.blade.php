@extends('admin.layouts.app')

@section('title', 'View Asset Listing')

@push('css')

<link rel="stylesheet"
      href="{{ asset('admin/assets/css/assets.css') }}?v={{ time() }}">

@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Asset Listing',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Asset Listings',
            'url' => route(
                'hotel-assets.asset-listings.index'
            )
        ],
        [
            'name' => 'View Asset Listing'
        ]
    ]
])

@php
    $detail = $assetListing->detail;

    $stateName = $assetListing->stateRelation?->name
        ?? $assetListing->state
        ?? 'N/A';

    $priceValue = $assetListing->price_main_text;
@endphp

<div class="content-wrapper">

    <div class="card asset-view-card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">

            <div>

                <h4 class="mb-1">
                    Asset Listing Details
                </h4>

                <p class="mb-0 text-muted">
                    Complete asset, pricing, verification and contact information.
                </p>

            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route(
                        'hotel-assets.asset-listings.edit',
                        $assetListing->id
                    ) }}"
                   class="btn btn-primary action-btn">

                    <i class="fa fa-edit me-1"></i>
                    Edit

                </a>

                <a href="{{ route(
                        'hotel-assets.asset-listings.index'
                    ) }}"
                   class="btn btn-light border action-btn">

                    <i class="fa fa-arrow-left me-1"></i>
                    Back

                </a>

            </div>

        </div>

        <div class="card-body">

            {{-- Main Summary --}}
            <div class="asset-section">

                <div class="row align-items-start">

                    <div class="col-lg-4 mb-4 mb-lg-0">

                        @if($assetListing->image)

                            <img src="{{ asset(
                                    ltrim(
                                        $assetListing->image,
                                        '/'
                                    )
                                ) }}"
                                 class="asset-main-image"
                                 alt="{{ $assetListing->asset_title }}">

                        @else

                            <div class="asset-image-placeholder">
                                No Asset Image Available
                            </div>

                        @endif

                    </div>

                    <div class="col-lg-8">

                        <h2 class="summary-title">
                            {{ $assetListing->asset_title }}
                        </h2>

                        <div class="summary-subtitle">

                            {{ $assetListing->listingType?->name
                                ?? 'Asset Opportunity' }}

                            @if($assetListing->category)
                                · {{ $assetListing->category->name }}
                            @endif

                            @if($assetListing->subcategory)
                                · {{ $assetListing->subcategory->name }}
                            @endif

                        </div>

                        <div class="row">

                            <div class="col-md-6 detail-item">

                                <span class="detail-label">
                                    Status
                                </span>

                                @if($assetListing->status)

                                    <span class="status-badge status-active">
                                        <i class="fa fa-check-circle"></i>
                                        Active
                                    </span>

                                @else

                                    <span class="status-badge status-inactive">
                                        Inactive
                                    </span>

                                @endif

                            </div>

                            <div class="col-md-6 detail-item">

                                <span class="detail-label">
                                    Expected Value
                                </span>

                                <div class="price-value">
                                    {{ $priceValue ?? 'On Request' }}
                                </div>

                                @if($assetListing->price_tag)

                                    <span class="price-tag">
                                        {{ $assetListing->price_tag }}
                                    </span>

                                @endif

                                @if($assetListing->sale_unit_type)

                                    <span class="price-tag">
                                        {{ $assetListing->sale_unit_type }}
                                    </span>

                                @endif

                            </div>

                            <div class="col-md-6 detail-item">

                                <span class="detail-label">
                                    Listing Type
                                </span>

                                <div class="detail-value">
                                    {{ $assetListing->listingType?->name
                                        ?? 'N/A' }}
                                </div>

                            </div>

                            <div class="col-md-6 detail-item">

                                <span class="detail-label">
                                    Asset Type
                                </span>

                                <div class="detail-value">
                                    {{ $assetListing->assetType?->name
                                        ?? 'N/A' }}
                                </div>

                            </div>

                            <div class="col-md-6 detail-item">

                                <span class="detail-label">
                                    Category
                                </span>

                                <div class="detail-value">
                                    {{ $assetListing->category?->name
                                        ?? 'N/A' }}
                                </div>

                            </div>

                            <div class="col-md-6 detail-item">

                                <span class="detail-label">
                                    Subcategory
                                </span>

                                <div class="detail-value">
                                    {{ $assetListing->subcategory?->name
                                        ?? 'N/A' }}
                                </div>

                            </div>

                            <div class="col-md-12 detail-item mb-0">

                                <span class="detail-label">
                                    Labels
                                </span>

                                <div>

                                    @forelse($assetListing->labels as $label)

                                        <span class="label-badge">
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

                    </div>

                </div>

            </div>

            {{-- Core Details --}}
            <div class="asset-section">

                <div class="section-heading">

                    <h5>Core Asset Details</h5>

                    <p>
                        Main specification, condition and quantity information.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Brand
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->brand ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Model
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->model ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Year Purchased
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->year_purchased ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Asset Level
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->asset_level ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Condition
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->condition ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Quantity Available
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->quantity_available
                                ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Under AMC
                        </span>

                        <span class="boolean-badge {{ $assetListing->under_amc
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            {{ $assetListing->under_amc
                                ? 'Yes'
                                : 'No' }}

                        </span>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Warranty Available
                        </span>

                        <span class="boolean-badge {{ $assetListing->warranty_available
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            {{ $assetListing->warranty_available
                                ? 'Yes'
                                : 'No' }}

                        </span>

                    </div>

                </div>

            </div>

            {{-- Verification --}}
            <div class="asset-section">

                <div class="section-heading">

                    <h5>Verification Status</h5>

                    <p>
                        Document and inspection verification managed by admin.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-6 detail-item mb-md-0">

                        <span class="detail-label">
                            Documents
                        </span>

                        <span class="boolean-badge {{ $assetListing->is_document_verified
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            @if($assetListing->is_document_verified)
                                <i class="fa fa-check-circle"></i>
                                Docs Verified
                            @else
                                Docs Pending
                            @endif

                        </span>

                    </div>

                    <div class="col-md-6 detail-item mb-0">

                        <span class="detail-label">
                            Inspection
                        </span>

                        <span class="boolean-badge {{ $assetListing->is_inspection_verified
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            @if($assetListing->is_inspection_verified)
                                <i class="fa fa-check-circle"></i>
                                Inspection Verified
                            @else
                                Inspection Pending
                            @endif

                        </span>

                    </div>

                </div>

            </div>

            {{-- Location --}}
            <div class="asset-section">

                <div class="section-heading">

                    <h5>Asset Location</h5>

                    <p>
                        State, district and city details.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-4 detail-item mb-md-0">

                        <span class="detail-label">
                            State
                        </span>

                        <div class="detail-value">
                            {{ $stateName }}
                        </div>

                    </div>

                    <div class="col-md-4 detail-item mb-md-0">

                        <span class="detail-label">
                            District
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->district?->name
                                ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 detail-item mb-0">

                        <span class="detail-label">
                            City
                        </span>

                        <div class="detail-value">
                            {{ $assetListing->city ?? 'N/A' }}
                        </div>

                    </div>

                </div>

            </div>

            {{-- Inspection and Logistics --}}
            <div class="asset-section">

                <div class="section-heading">

                    <h5>Inspection, Logistics & Availability</h5>

                    <p>
                        Buyer-facing asset inspection and transport information.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-4 detail-item">

                        <span class="detail-label">
                            Inspection Allowed
                        </span>

                        <div class="detail-value">
                            {{ $detail?->inspection_allowed
                                ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 detail-item">

                        <span class="detail-label">
                            Photos Available
                        </span>

                        <span class="boolean-badge {{ $detail?->photos_available
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            {{ $detail?->photos_available
                                ? 'Yes'
                                : 'No' }}

                        </span>

                    </div>

                    <div class="col-md-4 detail-item">

                        <span class="detail-label">
                            Video Available
                        </span>

                        <span class="boolean-badge {{ $detail?->video_available
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            {{ $detail?->video_available
                                ? 'Yes'
                                : 'No' }}

                        </span>

                    </div>

                    <div class="col-md-4 detail-item">

                        <span class="detail-label">
                            Packing Available
                        </span>

                        <span class="boolean-badge {{ $detail?->packing_available
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            {{ $detail?->packing_available
                                ? 'Yes'
                                : 'No' }}

                        </span>

                    </div>

                    <div class="col-md-4 detail-item">

                        <span class="detail-label">
                            Transport Support
                        </span>

                        <div class="detail-value">
                            {{ $detail?->transport_support
                                ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 detail-item">

                        <span class="detail-label">
                            Immediate Availability
                        </span>

                        <span class="boolean-badge {{ $detail?->immediate_availability
                            ? 'boolean-yes'
                            : 'boolean-no' }}">

                            {{ $detail?->immediate_availability
                                ? 'Yes'
                                : 'No' }}

                        </span>

                    </div>

                    <div class="col-md-6 detail-item">

                        <span class="detail-label">
                            Reason for Sale
                        </span>

                        <div class="detail-value">
                            {{ $detail?->reason_for_sale
                                ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-6 detail-item">

                        <span class="detail-label">
                            Ideal Buyer
                        </span>

                        <div class="detail-value">
                            {{ $detail?->ideal_buyer
                                ?? 'N/A' }}
                        </div>

                    </div>

                </div>

            </div>

            {{-- Contact --}}
            <div class="asset-section">

                <div class="section-heading">

                    <h5>Contact Information</h5>

                    <p>
                        Seller contact information used for buyer enquiries.
                    </p>

                </div>

                <div class="row">

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Contact Name
                        </span>

                        <div class="detail-value">
                            {{ $detail?->contact_name
                                ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Company / Entity
                        </span>

                        <div class="detail-value">
                            {{ $detail?->contact_company
                                ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Mobile / WhatsApp
                        </span>

                        <div class="detail-value">

                            @if($detail?->contact_mobile)

                                <a href="tel:{{ $detail->contact_mobile }}"
                                   class="contact-link">

                                    {{ $detail->contact_mobile }}

                                </a>

                            @else

                                N/A

                            @endif

                        </div>

                    </div>

                    <div class="col-md-3 detail-item">

                        <span class="detail-label">
                            Email
                        </span>

                        <div class="detail-value">

                            @if($detail?->contact_email)

                                <a href="mailto:{{ $detail->contact_email }}"
                                   class="contact-link">

                                    {{ $detail->contact_email }}

                                </a>

                            @else

                                N/A

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            {{-- Notes --}}
            <div class="asset-section">

                <div class="section-heading">

                    <h5>Seller Notes</h5>

                    <p>
                        Additional information entered for this asset listing.
                    </p>

                </div>

                <div class="description-content">

                    @if($detail?->seller_notes)

                        {{ $detail->seller_notes }}

                    @elseif($assetListing->description)

                        {!! $assetListing->description !!}

                    @else

                        <span class="text-muted">
                            No seller notes available.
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
                Related Enquiries
            </h5>

            <a href="{{ route('hotel-assets.asset-enquiries.index') }}"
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
                        <th>Type</th>
                        <th>Interest</th>
                        <th>Quantity</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($assetListing->enquiries as $enquiry)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $enquiry->name }}
                            </td>

                            <td>
                                {{ $enquiry->enquirer_type }}
                            </td>

                            <td>
                                {{ $enquiry->interest }}
                            </td>

                            <td>
                                {{ $enquiry->quantity_wanted ?: '-' }}
                            </td>

                            <td>
                                {{ $enquiry->mobile }}
                            </td>

                            <td>
                                {{ $enquiry->status }}
                            </td>

                            <td>
                                {{ $enquiry->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>

                                <a href="{{ route(
                                    'hotel-assets.asset-enquiries.show',
                                    $enquiry->id
                                ) }}"
                                   class="btn btn-sm btn-primary">

                                    View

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