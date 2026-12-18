@extends('admin.layouts.app')

@section('title', 'Property Enquiry Details')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Property Enquiry Details',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Property'],
        ['name' => 'Property Enquiries', 'url' => route('hotel-property.property-enquiries.index')],
        ['name' => 'Enquiry Details']
    ]
])

<style>

    .property-enquiry-card {
        background: #ffffff;
        border: 1px solid #e7e1d5;
        border-radius: 14px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .property-enquiry-header {
        padding: 18px 22px;
        background: #faf8f3;
        border-bottom: 1px solid #eee8dc;
    }

    .property-enquiry-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
    }

    .property-enquiry-body {
        padding: 22px;
    }

    .enquiry-summary {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .enquiry-number {
        color: #777;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .enquiry-main-title {
        margin: 0 0 8px;
        font-size: 22px;
        font-weight: 700;
    }

    .enquiry-main-title span {
        font-weight: 500;
    }

    .enquiry-meta {
        color: #6c757d;
        font-size: 14px;
        margin-top: 4px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 90px;
        padding: 7px 14px;
        border-radius: 30px;
        background: #eef1ef;
        color: #14382f;
        font-size: 13px;
        font-weight: 700;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .detail-item {
        padding: 14px 16px;
        background: #ffffff;
        border: 1px solid #ece7dd;
        border-radius: 10px;
    }

    .detail-label {
        display: block;
        margin-bottom: 5px;
        color: #777;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    .detail-value {
        color: #252525;
        font-size: 14px;
        font-weight: 600;
        word-break: break-word;
    }

    .property-highlight {
        padding: 18px;
        background: #faf8f3;
        border: 1px solid #e7e1d5;
        border-radius: 12px;
    }

    .property-highlight h4 {
        margin: 0 0 10px;
        font-size: 19px;
        font-weight: 700;
    }

    .property-meta {
        margin-top: 5px;
        color: #6c757d;
        font-size: 14px;
    }

    .purpose-box {
        min-height: 90px;
        padding: 16px;
        background: #fafafa;
        border: 1px solid #ece7dd;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.7;
    }

    .nda-box {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 14px 16px;
        border: 1px solid #ece7dd;
        border-radius: 10px;
        background: #fafafa;
    }

    .nda-box i {
        font-size: 17px;
    }

    .nda-approved {
        color: #0f5132;
    }

    .nda-pending {
        color: #842029;
    }

    .status-row {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .status-field {
        width: 300px;
        max-width: 100%;
    }

    .status-field .form-select {
        height: 44px;
    }

    .update-status-btn {
        height: 44px;
        min-width: 150px;
        padding: 0 22px;
        border: 1px solid #0f5132;
        border-radius: 8px;
        background: #0f5132;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .update-status-btn:hover {
        background: #0b3d26;
        border-color: #0b3d26;
        color: #fff;
    }

    @media(max-width: 767px) {

        .detail-grid {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="container-fluid">

    {{-- ============================================================
         SUMMARY
    ============================================================ --}}

    <div class="property-enquiry-card">

        <div class="property-enquiry-body">

            <div class="enquiry-summary">

                <div>

                    <h3 class="enquiry-main-title">

                        Enquiry by

                        <span>
                            {{ $propertyAccessRequest->full_name }}
                        </span>

                    </h3>

                    <div class="enquiry-meta">

                        For Property:

                        <strong>
                            {{ $propertyAccessRequest->propertyListing?->property_title ?? '-' }}
                        </strong>

                    </div>

                    <div class="enquiry-meta">

                        Enquiry Date:

                        <strong>
                            {{ $propertyAccessRequest->created_at?->format('d M Y') ?? '-' }}
                        </strong>

                    </div>

                </div>


                <span class="status-badge">
                    {{ $propertyAccessRequest->status }}
                </span>

            </div>

        </div>

    </div>


    {{-- ============================================================
         ENQUIRER DETAILS
    ============================================================ --}}

    <div class="property-enquiry-card">

        <div class="property-enquiry-header">

            <h5>
                Enquirer Details
            </h5>

        </div>


        <div class="property-enquiry-body">

            <div class="detail-grid">


                <div class="detail-item">

                    <span class="detail-label">
                        Full Name
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->full_name }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Company
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->company ?: '-' }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Role
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->role }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Mobile / WhatsApp
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->mobile }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Email
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->email }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Budget Range
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->budget_range }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Timeline
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->timeline }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Funding Readiness
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->funding_readiness }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        Hospitality Experience
                    </span>

                    <div class="detail-value">
                        {{ $propertyAccessRequest->hospitality_experience }}
                    </div>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        NDA Declaration
                    </span>

                    <div class="detail-value">

                        @if($propertyAccessRequest->nda_agreed)

                            <span class="nda-approved">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                Agreed
                            </span>

                        @else

                            <span class="nda-pending">
                                <i class="fa-solid fa-circle-xmark me-1"></i>
                                Not Agreed
                            </span>

                        @endif

                    </div>

                </div>


            </div>

        </div>

    </div>


    {{-- ============================================================
         PROPERTY
    ============================================================ --}}

    <div class="property-enquiry-card">

        <div class="property-enquiry-header">

            <h5>
                Enquiry For Property
            </h5>

        </div>


        <div class="property-enquiry-body">

            <div class="property-highlight">

                <div class="row align-items-center">

                    <div class="col-md-9">

                        <h4>
                            {{ $propertyAccessRequest->propertyListing?->property_title ?? '-' }}
                        </h4>


                        <div class="property-meta">

                            <strong>Category:</strong>

                            {{ $propertyAccessRequest->propertyListing?->category?->name ?? '-' }}

                        </div>


                        <div class="property-meta">

                            <strong>Theme:</strong>

                            {{ $propertyAccessRequest->propertyListing?->theme?->name ?? '-' }}

                        </div>


                        <div class="property-meta">

                            <strong>Deal Model:</strong>

                            {{ $propertyAccessRequest->propertyListing?->deal_model ?? '-' }}

                        </div>


                        <div class="property-meta">

                            <strong>Location:</strong>

                            {{ $propertyAccessRequest->propertyListing?->city ?: '-' }}

                        </div>

                    </div>


                    <div class="col-md-3 text-md-end mt-3 mt-md-0">

                        @if($propertyAccessRequest->propertyListing)

                            <a href="{{ route(
                                'hotel-property.property-listings.show',
                                $propertyAccessRequest->propertyListing->id
                            ) }}"
                               class="btn btn-outline-primary">

                                <i class="fa-solid fa-eye me-1"></i>

                                View Property

                            </a>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================================
         PURPOSE
    ============================================================ --}}

    <div class="property-enquiry-card">

        <div class="property-enquiry-header">

            <h5>
                Purpose
            </h5>

        </div>

        <div class="property-enquiry-body">

            <div class="purpose-box">

                {{ $propertyAccessRequest->purpose ?: 'No purpose provided.' }}

            </div>

        </div>

    </div>


    {{-- ============================================================
         STATUS
    ============================================================ --}}

    <div class="property-enquiry-card">

        <div class="property-enquiry-header">

            <h5>
                Manage Enquiry
            </h5>

        </div>


        <div class="property-enquiry-body">

            <form method="POST"
                  action="{{ route(
                      'hotel-property.property-enquiries.status',
                      $propertyAccessRequest->id
                  ) }}">

                @csrf
                @method('PATCH')


                <div class="status-row">

                    <div class="status-field">

                        <label class="form-label">
                            Enquiry Status
                        </label>

                        <select name="status"
                                class="form-select"
                                required>

                            @foreach([
                                'New',
                                'Under Review',
                                'Approved',
                                'Rejected'
                            ] as $status)

                                <option value="{{ $status }}"
                                    {{ $propertyAccessRequest->status === $status
                                        ? 'selected'
                                        : '' }}>

                                    {{ $status }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <button type="submit"
                            class="update-status-btn">

                        Update Status

                    </button>

                </div>

            </form>

        </div>

    </div>


    <div class="mb-4">

        <a href="{{ route('hotel-property.property-enquiries.index') }}"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left me-1"></i>

            Back to Enquiries

        </a>

    </div>

</div>

@endsection