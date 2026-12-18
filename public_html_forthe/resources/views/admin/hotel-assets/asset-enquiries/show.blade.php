@extends('admin.layouts.app')

@section('title', 'Asset Enquiry Details')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Enquiry Details',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Assets'],
        ['name' => 'Asset Enquiries', 'url' => route('hotel-assets.asset-enquiries.index')],
        ['name' => 'Enquiry Details']
    ]
])

<style>

    .enquiry-page-card {
        background: #fff;
        border: 1px solid #e7e1d5;
        border-radius: 14px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .enquiry-page-card .card-section-header {
        padding: 18px 22px;
        border-bottom: 1px solid #eee8dc;
        background: #faf8f3;
    }

    .enquiry-page-card .card-section-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
    }

    .enquiry-page-card .card-section-body {
        padding: 22px;
    }

    .enquiry-summary {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
    }

    .enquiry-summary-title {
        margin-bottom: 8px;
        font-size: 22px;
        font-weight: 700;
    }

    .enquiry-summary-title span {
        font-weight: 500;
    }

    .enquiry-meta {
        font-size: 14px;
        color: #6c757d;
    }

    .enquiry-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        border-radius: 30px;
        background: #f3f4f6;
        font-size: 13px;
        font-weight: 600;
    }

    .enquiry-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .enquiry-detail-item {
        border: 1px solid #ece7dd;
        border-radius: 10px;
        padding: 14px 16px;
        background: #fff;
    }

    .enquiry-detail-item .detail-label {
        display: block;
        margin-bottom: 5px;
        color: #777;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .enquiry-detail-item .detail-value {
        font-size: 14px;
        font-weight: 600;
        word-break: break-word;
    }

    .asset-highlight {
        background: #faf8f3;
        border: 1px solid #e7e1d5;
        border-radius: 12px;
        padding: 18px;
    }

    .asset-highlight h4 {
        margin-bottom: 8px;
        font-size: 19px;
        font-weight: 700;
    }

    .asset-highlight .asset-meta {
        color: #6c757d;
        font-size: 14px;
    }

    .notes-box {
        min-height: 90px;
        padding: 16px;
        border: 1px solid #ece7dd;
        border-radius: 10px;
        background: #fafafa;
        font-size: 14px;
        line-height: 1.7;
    }

    .status-update-row {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .status-update-row .status-field {
        width: 300px;
        max-width: 100%;
    }

    @media (max-width: 767px) {

        .enquiry-detail-grid {
            grid-template-columns: 1fr;
        }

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

</style>


<div class="container-fluid">

    {{-- ============================================================
         ENQUIRY SUMMARY
    ============================================================ --}}

    <div class="enquiry-page-card">

        <div class="card-section-body">

            <div class="enquiry-summary">

                <div>

                    <h3 class="enquiry-summary-title">

                        Enquiry by
                        <span>
                            {{ $assetEnquiry->name }}
                        </span>

                    </h3>

                    <div class="enquiry-meta">

                        For Asset:
                        <strong>
                            {{ $assetEnquiry->assetListing?->asset_title ?? '-' }}
                        </strong>

                    </div>

                    <div class="enquiry-meta mt-1">

                        Enquiry Date:
                        <strong>
                            {{ $assetEnquiry->created_at?->format('d M Y') ?? '-' }}
                        </strong>

                    </div>

                </div>


                <div>

                    <span class="enquiry-status-badge">
                        {{ $assetEnquiry->status }}
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================================
         WHO ENQUIRED
    ============================================================ --}}

    <div class="enquiry-page-card">

        <div class="card-section-header">

            <h5>
                Enquirer Details
            </h5>

        </div>

        <div class="card-section-body">

            <div class="enquiry-detail-grid">


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Name
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->name }}
                    </div>

                </div>


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Enquirer Type
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->enquirer_type }}
                    </div>

                </div>


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Mobile / WhatsApp
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->mobile }}
                    </div>

                </div>


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Email
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->email }}
                    </div>

                </div>


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Interest
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->interest }}
                    </div>

                </div>


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Quantity Wanted
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->quantity_wanted ?: '-' }}
                    </div>

                </div>


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Transport Support Needed
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->transport_support_needed ?: '-' }}
                    </div>

                </div>


                <div class="enquiry-detail-item">

                    <span class="detail-label">
                        Purchase Timeline
                    </span>

                    <div class="detail-value">
                        {{ $assetEnquiry->timeline ?: '-' }}
                    </div>

                </div>


            </div>

        </div>

    </div>


    {{-- ============================================================
         ENQUIRY FOR ASSET
    ============================================================ --}}

    <div class="enquiry-page-card">

        <div class="card-section-header">

            <h5>
                Enquiry For Asset
            </h5>

        </div>

        <div class="card-section-body">

            <div class="asset-highlight">

                <div class="row align-items-center">

                    <div class="col-md-9">

                        <h4>
                            {{ $assetEnquiry->assetListing?->asset_title ?? '-' }}
                        </h4>

                        <div class="asset-meta">

                            <strong>Listing Type:</strong>

                            {{ $assetEnquiry->assetListing?->listingType?->name ?? '-' }}

                        </div>

                        <div class="asset-meta mt-1">

                            <strong>Category:</strong>

                            {{ $assetEnquiry->assetListing?->category?->name ?? '-' }}

                        </div>

                        <div class="asset-meta mt-1">

                            <strong>Subcategory:</strong>

                            {{ $assetEnquiry->assetListing?->subcategory?->name ?? '-' }}

                        </div>

                        <div class="asset-meta mt-1">

                            <strong>Asset Type:</strong>

                            {{ $assetEnquiry->assetListing?->assetType?->name ?? '-' }}

                        </div>

                    </div>


                    <div class="col-md-3 text-md-end mt-3 mt-md-0">

                        @if($assetEnquiry->assetListing)

                            <a href="{{ route(
                                'hotel-assets.asset-listings.show',
                                $assetEnquiry->assetListing->id
                            ) }}"
                               class="btn btn-outline-primary">

                                <i class="fa-solid fa-eye me-1"></i>

                                View Asset

                            </a>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================================
         NOTES
    ============================================================ --}}

    <div class="enquiry-page-card">

        <div class="card-section-header">

            <h5>
                Offer / Notes
            </h5>

        </div>

        <div class="card-section-body">

            <div class="notes-box">

                {{ $assetEnquiry->notes ?: 'No offer or notes added.' }}

            </div>

        </div>

    </div>


    {{-- ============================================================
         STATUS
    ============================================================ --}}

    <div class="enquiry-page-card">

        <div class="card-section-header">

            <h5>
                Manage Enquiry
            </h5>

        </div>

        <div class="card-section-body">

            <form method="POST"
                  action="{{ route(
                      'hotel-assets.asset-enquiries.status',
                      $assetEnquiry->id
                  ) }}">

                @csrf
                @method('PATCH')


                <div class="status-update-row">

                    <div class="status-field">

                        <label class="form-label">
                            Enquiry Status
                        </label>

                        <select name="status"
                                class="form-select"
                                required>

                            @foreach([
                                'New',
                                'Contacted',
                                'In Progress',
                                'Closed'
                            ] as $status)

                                <option value="{{ $status }}"
                                    {{ $assetEnquiry->status === $status
                                        ? 'selected'
                                        : '' }}>

                                    {{ $status }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <button type="submit"
                                class="update-status-btn">

                            Update Status

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <div class="mb-4">

        <a href="{{ route('hotel-assets.asset-enquiries.index') }}"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left me-1"></i>

            Back to Enquiries

        </a>

    </div>

</div>

@endsection