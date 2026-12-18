@extends('admin.layouts.app')

@section('title', 'View Property Registration')

@push('css')
<style>
    .property-registration-view-card {
        border: 1px solid #e7dfd2;
        border-radius: 15px;
        overflow: hidden;
        background: #ffffff;
    }

    .property-registration-view-card > .card-header {
        padding: 22px 25px;
        border-bottom: 1px solid #e9e2d7;
        background: #fffdf9;
    }

    .property-registration-view-card > .card-header h4 {
        margin: 0 0 5px;
        color: #173f38;
        font-size: 20px;
        font-weight: 700;
    }

    .property-registration-view-card > .card-header p {
        margin: 0;
        color: #777168;
        font-size: 13px;
    }

    .property-registration-view-card > .card-body {
        padding: 25px;
    }

    .property-view-section {
        padding: 23px;
        margin-bottom: 24px;
        border: 1px solid #e6dfd4;
        border-radius: 14px;
        background: #fffefa;
    }

    .property-view-section:last-child {
        margin-bottom: 0;
    }

    .property-view-heading {
        padding-bottom: 13px;
        margin-bottom: 20px;
        border-bottom: 1px solid #ebe4da;
    }

    .property-view-heading h5 {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 18px;
        font-weight: 700;
    }

    .property-view-heading p {
        margin: 0;
        color: #7a746b;
        font-size: 13px;
    }

    .property-detail-item {
        margin-bottom: 21px;
    }

    .property-detail-label {
        display: block;
        margin-bottom: 7px;
        color: #817b72;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .property-detail-value {
        color: #263c36;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.6;
        word-break: break-word;
    }

    .property-status-badge,
    .property-type-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 16px;
        font-size: 11px;
        font-weight: 700;
    }

    .property-type-badge {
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

    .property-message-box {
        padding: 17px;
        border: 1px solid #e3dcd1;
        border-radius: 10px;
        background: #ffffff;
        color: #374b45;
        font-size: 14px;
        line-height: 1.75;
        white-space: pre-line;
    }

    .property-contact-link {
        color: #174a40;
        font-weight: 600;
        text-decoration: none;
    }

    .property-contact-link:hover {
        text-decoration: underline;
    }

    .property-status-form {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 4px;
    }

    .property-status-form select {
        min-width: 150px;
        height: 38px;
        padding: 6px 10px;
        border: 1px solid #d8d0c4;
        border-radius: 7px;
        background: #ffffff;
        font-size: 13px;
    }

    .property-action-btn {
        padding: 8px 14px;
        border-radius: 7px;
        font-size: 13px;
    }

    @media (max-width: 767px) {
        .property-registration-view-card > .card-header {
            padding: 18px;
            flex-direction: column;
            align-items: flex-start !important;
            gap: 13px;
        }

        .property-registration-view-card > .card-body {
            padding: 15px;
        }

        .property-view-section {
            padding: 17px;
        }

        .property-status-form {
            align-items: stretch;
            flex-direction: column;
        }

        .property-status-form select {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'View Property Registration',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Property Registrations',
            'url' => route('property-registrations.index')
        ],
        [
            'name' => 'View Registration'
        ]
    ]
])

@php
    $registrationType = match(
        $propertyRegistration->registration_type
    ) {
        'property_owner' => 'Property Owner',
        'property_buyer' => 'Property Buyer',
        'property_broker' => 'Property Broker',
        'property_consultant' => 'Property Consultant',
        'hotel_operator' => 'Hotel Operator',
        'hotel_developer' => 'Hotel Developer',
        'investor' => 'Investor',
        default => ucfirst(
            str_replace(
                '_',
                ' ',
                $propertyRegistration->registration_type
            )
        ),
    };
@endphp

<div class="content-wrapper">

    <div class="card property-registration-view-card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">

            <div>
                <h4>
                    Property Registration Details
                </h4>

                <p>
                    Complete contact, property and registration information.
                </p>
            </div>

            <a href="{{ route('property-registrations.index') }}"
               class="btn btn-light border property-action-btn">

                <i class="fa fa-arrow-left me-1"></i>
                Back

            </a>

        </div>

        <div class="card-body">

            <div class="property-view-section">

                <div class="property-view-heading">
                    <h5>Registration Summary</h5>

                    <p>
                        Registration type, current status and submitted date.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            Registering As
                        </span>

                        <span class="property-type-badge">
                            {{ $registrationType }}
                        </span>

                    </div>

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            Review Status
                        </span>

                        <span class="property-status-badge status-{{ $propertyRegistration->review_status }}">
                            {{ ucfirst($propertyRegistration->review_status) }}
                        </span>

                    </div>
                    
                    

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            Submitted At
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                        </div>

                    </div>

                   

                </div>

            </div>

            <div class="property-view-section">

                <div class="property-view-heading">
                    <h5>Contact Information</h5>

                    <p>
                        Primary person and organisation details.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-3 property-detail-item">

                        <span class="property-detail-label">
                            Profile Image
                        </span>

                        <div class="property-detail-value mt-2">
                            @if($propertyRegistration->user && $propertyRegistration->user->profile_image && file_exists(public_path($propertyRegistration->user->profile_image)))
                                <img src="{{ asset($propertyRegistration->user->profile_image) }}" alt="Profile Image" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 1px solid #d2ddd9;">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: #103f35; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 20px; border: 1px solid #103f35; text-align: center;">
                                    {{ strtoupper(substr($propertyRegistration->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="col-md-3 property-detail-item">

                        <span class="property-detail-label">
                            Full Name
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->name }}
                        </div>

                    </div>

                    <div class="col-md-3 property-detail-item">

                        <span class="property-detail-label">
                            Company
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->company_name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 property-detail-item">

                        <span class="property-detail-label">
                            Email
                        </span>

                        <div class="property-detail-value">

                            <a href="mailto:{{ $propertyRegistration->email }}"
                               class="property-contact-link">

                                {{ $propertyRegistration->email }}

                            </a>

                        </div>

                    </div>

                    <div class="col-md-3 property-detail-item">

                        <span class="property-detail-label">
                            Mobile / WhatsApp
                        </span>

                        <div class="property-detail-value">

                            <a href="tel:{{ $propertyRegistration->mobile }}"
                               class="property-contact-link">

                                {{ $propertyRegistration->mobile }}

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <div class="property-view-section">

                <div class="property-view-heading">
                    <h5>Property Information</h5>

                    <p>
                        Property name, category and location information.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            Property / Project Name
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->property_name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            Property Category
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->propertyCategory?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            City / Locality
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->city ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            State
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->state?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            District
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->district?->name ?? 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-4 property-detail-item">

                        <span class="property-detail-label">
                            Active Status
                        </span>

                        <div class="property-detail-value">
                            {{ $propertyRegistration->status ? 'Active' : 'Inactive' }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="property-view-section">

                <div class="property-view-heading">
                    <h5>Requirement / Message</h5>

                    <p>
                        Message submitted by the public registrant.
                    </p>
                </div>

                <div class="property-message-box">

                    {{ $propertyRegistration->message
                        ?: 'No message submitted.' }}

                </div>

            </div>

        </div>

    </div>

</div>

@endsection