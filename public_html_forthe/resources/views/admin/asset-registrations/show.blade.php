@extends('admin.layouts.app')

@section('title', 'View Asset Registration')

@push('css')
<style>
    .asset-registration-view-card {
        border: 1px solid #e7dfd2;
        border-radius: 15px;
        overflow: hidden;
        background: #ffffff;
    }

    .asset-registration-view-card > .card-header {
        padding: 22px 25px;
        border-bottom: 1px solid #e9e2d7;
        background: #fffdf9;
    }

    .asset-registration-view-card > .card-header h4 {
        margin: 0 0 5px;
        color: #173f38;
        font-size: 20px;
        font-weight: 700;
    }

    .asset-registration-view-card > .card-header p {
        margin: 0;
        color: #777168;
        font-size: 13px;
    }

    .asset-registration-view-card > .card-body {
        padding: 25px;
    }

    .asset-registration-section {
        padding: 23px;
        margin-bottom: 24px;
        border: 1px solid #e6dfd4;
        border-radius: 14px;
        background: #fffefa;
    }

    .asset-registration-section:last-child {
        margin-bottom: 0;
    }

    .asset-registration-heading {
        padding-bottom: 13px;
        margin-bottom: 20px;
        border-bottom: 1px solid #ebe4da;
    }

    .asset-registration-heading h5 {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 18px;
        font-weight: 700;
    }

    .asset-registration-heading p {
        margin: 0;
        color: #7a746b;
        font-size: 13px;
    }

    .asset-registration-detail-item {
        margin-bottom: 21px;
    }

    .asset-registration-detail-label {
        display: block;
        margin-bottom: 7px;
        color: #817b72;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .asset-registration-detail-value {
        color: #263c36;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.6;
        word-break: break-word;
    }

    .asset-registration-status,
    .asset-registration-type {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 16px;
        font-size: 11px;
        font-weight: 700;
    }

    .asset-registration-type {
        background: #edf4ef;
        color: #174a40;
    }

    .status-new {
        background: #e0f2fe;
        color: #075985;
    }

    .status-contacted {
        background: #fef3c7;
        color: #92400e;
    }

    .status-approved {
        background: #dcfce7;
        color: #166534;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .asset-registration-message {
        padding: 17px;
        border: 1px solid #e3dcd1;
        border-radius: 10px;
        background: #ffffff;
        color: #374b45;
        font-size: 14px;
        line-height: 1.75;
        white-space: pre-line;
    }

    .asset-registration-contact-link {
        color: #174a40;
        font-weight: 600;
        text-decoration: none;
    }

    .asset-registration-contact-link:hover {
        text-decoration: underline;
    }

    .asset-registration-status-form {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 4px;
    }

    .asset-registration-status-form select {
        min-width: 150px;
        height: 38px;
        padding: 6px 10px;
        border: 1px solid #d8d0c4;
        border-radius: 7px;
        background: #ffffff;
        font-size: 13px;
    }

    .asset-registration-action-btn {
        padding: 8px 14px;
        border-radius: 7px;
        font-size: 13px;
    }

    @media (max-width: 767px) {
        .asset-registration-view-card > .card-header {
            padding: 18px;
            flex-direction: column;
            align-items: flex-start !important;
            gap: 13px;
        }

        .asset-registration-view-card > .card-body {
            padding: 15px;
        }

        .asset-registration-section {
            padding: 17px;
        }

        .asset-registration-status-form {
            align-items: stretch;
            flex-direction: column;
        }

        .asset-registration-status-form select {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Asset Registration',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Asset Registrations',
            'url' => route('asset-registrations.index')
        ],
        [
            'name' => 'View Registration'
        ]
    ]
])

@php
    $registrationType = match(
        $assetRegistration->registration_type
    ) {
        'asset_seller' => 'Asset Seller',
        'asset_buyer' => 'Asset Buyer',
        'asset_dealer' => 'Asset Dealer',
        'asset_consultant' => 'Asset Consultant',
        'hotel_owner' => 'Hotel Owner',
        'hotel_operator' => 'Hotel Operator',
        default => ucfirst(
            str_replace(
                '_',
                ' ',
                $assetRegistration->registration_type
            )
        ),
    };
@endphp

<div class="content-wrapper">

    <div class="card asset-registration-view-card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">

            <div>
                <h4>
                    Asset Registration Details
                </h4>

                <p>
                    Complete contact, asset requirement and location information.
                </p>
            </div>

            <a href="{{ route('asset-registrations.index') }}"
               class="btn btn-light border asset-registration-action-btn">

                <i class="fa fa-arrow-left me-1"></i>
                Back

            </a>

        </div>

        <div class="card-body">

            <div class="asset-registration-section">

                <div class="asset-registration-heading">
                    <h5>Registration Summary</h5>

                    <p>
                        Registration type, current review status and submission date.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Registering As
                        </span>

                        <span class="asset-registration-type">
                            {{ $registrationType }}
                        </span>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Review Status
                        </span>

                        <span class="asset-registration-status status-{{ $assetRegistration->review_status }}">
                            {{ ucfirst($assetRegistration->review_status) }}
                        </span>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Submitted At
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="asset-registration-section">

                <div class="asset-registration-heading">
                    <h5>Contact Information</h5>

                    <p>
                        Primary person and organisation details.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-3 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Profile Image
                        </span>

                        <div class="asset-registration-detail-value mt-2">
                            @if($assetRegistration->user && $assetRegistration->user->profile_image && file_exists(public_path($assetRegistration->user->profile_image)))
                                <img src="{{ asset($assetRegistration->user->profile_image) }}" alt="Profile Image" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 1px solid #d2ddd9;">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: #103f35; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px; border: 1px solid #103f35; text-align: center;">
                                    {{ strtoupper(substr($assetRegistration->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="col-md-3 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Full Name
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->name }}
                        </div>

                    </div>

                    <div class="col-md-3 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Company
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->company_name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Email
                        </span>

                        <div class="asset-registration-detail-value">

                            <a href="mailto:{{ $assetRegistration->email }}"
                               class="asset-registration-contact-link">

                                {{ $assetRegistration->email }}

                            </a>

                        </div>

                    </div>

                    <div class="col-md-3 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Mobile / WhatsApp
                        </span>

                        <div class="asset-registration-detail-value">

                            <a href="tel:{{ $assetRegistration->mobile }}"
                               class="asset-registration-contact-link">

                                {{ $assetRegistration->mobile }}

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <div class="asset-registration-section">

                <div class="asset-registration-heading">
                    <h5>Asset Information</h5>

                    <p>
                        Asset category, type, quantity and requirement details.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Asset Name
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->asset_name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Asset Category
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->assetCategory?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Asset Subcategory
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->assetSubcategory?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Asset Type
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->assetType?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Quantity / Requirement
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->quantity_requirement ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            Active Status
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->status ? 'Active' : 'Inactive' }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="asset-registration-section">

                <div class="asset-registration-heading">
                    <h5>Location</h5>

                    <p>
                        State, district and city details.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            State
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->state?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            District
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->district?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 asset-registration-detail-item">

                        <span class="asset-registration-detail-label">
                            City
                        </span>

                        <div class="asset-registration-detail-value">
                            {{ $assetRegistration->city ?? 'N/A' }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="asset-registration-section">

                <div class="asset-registration-heading">
                    <h5>Message</h5>

                    <p>
                        Additional information submitted by the registrant.
                    </p>
                </div>

                <div class="asset-registration-message">

                    {{ $assetRegistration->message
                        ?: 'No message submitted.' }}

                </div>

            </div>

        </div>

    </div>

</div>

@endsection