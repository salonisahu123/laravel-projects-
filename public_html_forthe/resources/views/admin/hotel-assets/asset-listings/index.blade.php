@extends('admin.layouts.app')

@section('title', 'Hotel Asset Listings')

@push('css')
<style>
    .asset-list-card {
        border: 1px solid #e7dfd2;
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
    }

    .asset-list-card .card-body {
        padding: 22px;
    }

    .asset-list-title {
        color: #173f38;
        font-size: 19px;
        font-weight: 700;
    }

    .asset-list-subtitle {
        color: #7a746b;
        font-size: 13px;
    }

    .asset-thumb {
        width: 72px;
        height: 56px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2dbcf;
    }

    .asset-no-image {
        width: 72px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px dashed #d6cec1;
        border-radius: 8px;
        background: #faf8f4;
        color: #8e887f;
        font-size: 11px;
        text-align: center;
    }

    .asset-name {
        color: #173f38;
        font-weight: 700;
    }

    .asset-small {
        color: #777168;
        font-size: 12px;
        line-height: 1.5;
    }

    .asset-label {
        display: inline-block;
        margin: 2px 3px 2px 0;
        padding: 4px 8px;
        border-radius: 14px;
        background: #eef4ef;
        color: #174a40;
        font-size: 11px;
        font-weight: 600;
    }

    .asset-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 14px;
        font-size: 11px;
        font-weight: 600;
    }

    .asset-status-active {
        background: #dcfce7;
        color: #166534;
    }

    .asset-status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .asset-action-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .asset-action-wrap .btn {
        font-size: 12px;
        padding: 5px 9px;
        border-radius: 5px;
    }

    #assetListingTable thead th {
        background: #676846;
        color: #fff;
        font-size: 12px;
        white-space: nowrap;
        vertical-align: middle;
    }

    #assetListingTable tbody td {
        font-size: 13px;
        vertical-align: middle;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #d8d0c4;
        border-radius: 6px;
        padding: 6px 9px;
        background: #fff;
    }

    .asset-action-wrap {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 6px !important;
        white-space: nowrap !important;
    }
    .asset-action-wrap .btn {
        white-space: nowrap !important;
    }
    .asset-action-wrap form {
        display: inline-block !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Listings',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Assets'],
        ['name' => 'Asset Listings']
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card asset-list-card shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div>

                            <h4 class="asset-list-title mb-1">
                                Asset Listing List
                            </h4>

                            <p class="asset-list-subtitle mb-0">
                                Manage asset listings, verification and status.
                            </p>

                        </div>

                        <a href="{{ route(
                                'hotel-assets.asset-listings.create'
                            ) }}"
                           class="btn btn-sm text-white px-3 py-2"
                           style="
                                background:#1a3d26;
                                border-radius:6px;
                                font-weight:700;
                           ">

                            <i class="fa fa-plus me-1"></i>

                            Add Asset

                        </a>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="assetListingTable">

                            <thead>

                                <tr>

                                    <th width="55">
                                        #
                                    </th>

                                    <th width="90">
                                        Image
                                    </th>

                                    <th>
                                        Asset Details
                                    </th>

                                    <th>
                                        Listing / Category
                                    </th>

                                    <th>
                                        Price
                                    </th>

                                    <th>
                                        Location
                                    </th>

                                    <th>
                                        Verification
                                    </th>

                                    <th width="130">
                                        Status
                                    </th>

                                    <th width="260" style="white-space: nowrap;">
                                        Action
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($assetListings as $key => $listing)

                                    <tr>

                                        {{-- Serial Number --}}
                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        {{-- Image --}}
                                        <td>

                                            @if($listing->image)

                                                <img src="{{ asset(
                                                        ltrim(
                                                            $listing->image,
                                                            '/'
                                                        )
                                                    ) }}"
                                                     alt="{{ $listing->asset_title }}"
                                                     class="asset-thumb">

                                            @else

                                                <div class="asset-no-image">
                                                    No Image
                                                </div>

                                            @endif

                                        </td>

                                        {{-- Asset Details --}}
                                        <td>
                                        <div class="asset-name"
                                             title="{{ $listing->asset_title }}">
                                            {{ \Illuminate\Support\Str::words(
                                                $listing->asset_title,
                                                6,
                                                '...'
                                            ) }}
                                        </div>
                                    </td>

                                        {{-- Listing Type and Category --}}
                                        <td>

                                            <strong>

                                                {{ $listing->listingType?->name
                                                    ?? 'N/A' }}

                                            </strong>

                                            <div class="asset-small">

                                                {{ $listing->category?->name
                                                    ?? 'No Category' }}

                                                @if($listing->subcategory)

                                                    <br>

                                                    {{ $listing->subcategory->name }}

                                                @endif

                                                @if($listing->assetType)

                                                    <br>

                                                    Type:
                                                    {{ $listing->assetType->name }}

                                                @endif

                                            </div>

                                        </td>

                                        {{-- Price --}}
                                        <td>

                                            <strong>
                                                {{ $listing->price_main_text }}
                                            </strong>

                                            <div class="asset-small">

                                                @if($listing->price_tag)

                                                    {{ $listing->price_tag }}

                                                @endif

                                                @if($listing->sale_unit_type)

                                                    {{ $listing->price_tag
                                                        ? ' · '
                                                        : '' }}

                                                    {{ $listing->sale_unit_type }}

                                                @endif

                                            </div>

                                        </td>

                                        {{-- Location --}}
                                        <td>

                                            <strong>

                                                {{ $listing->city
                                                    ?: (
                                                        $listing->district?->name
                                                        ?? 'N/A'
                                                    ) }}

                                            </strong>

                                            <div class="asset-small">

                                                @if(
                                                    $listing->district &&
                                                    $listing->city
                                                )

                                                    {{ $listing->district->name }}

                                                    <br>

                                                @endif

                                                {{ $listing->stateRelation?->name
                                                    ?? $listing->state
                                                    ?? 'N/A' }}

                                            </div>

                                        </td>

                                        {{-- Verification --}}
                                        <td>

                                            @if($listing->is_document_verified)

                                                <span class="asset-status asset-status-active">

                                                    <i class="fa fa-check-circle"></i>

                                                    Docs Verified

                                                </span>

                                            @else

                                                <span class="asset-status asset-status-inactive">

                                                    Docs Pending

                                                </span>

                                            @endif

                                            <br>

                                            <div class="mt-1">

                                                @if($listing->is_inspection_verified)

                                                    <span class="asset-status asset-status-active">

                                                        <i class="fa fa-check-circle"></i>

                                                        Inspection Verified

                                                    </span>

                                                @else

                                                    <span class="asset-status asset-status-inactive">

                                                        Inspection Pending

                                                    </span>

                                                @endif

                                            </div>

                                        </td>

                                        {{-- Status --}}
                                        <td>
                                            @if((int)$listing->status === 1)
                                                <span class="badge bg-success px-2 py-1">Approved</span>
                                            @elseif((int)$listing->status === 2)
                                                <span class="badge bg-danger px-2 py-1">Rejected</span>
                                            @else
                                                <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td style="white-space: nowrap;">
                                            <div class="asset-action-wrap">

                                                <a href="{{ route(
                                                        'hotel-assets.asset-listings.show',
                                                        $listing->id
                                                    ) }}"
                                                   class="btn btn-sm btn-secondary">

                                                    View

                                                </a>

                                                <a href="{{ route(
                                                        'hotel-assets.asset-listings.edit',
                                                        $listing->id
                                                    ) }}"
                                                   class="btn btn-sm btn-primary">

                                                    Edit

                                                </a>

                                                @if((int)$listing->status !== 1)
                                                    <form action="{{ route('hotel-assets.asset-listings.status', $listing->id) }}"
                                                          method="POST"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="1">
                                                        <button type="submit" class="btn btn-sm btn-success">
                                                            Approve
                                                        </button>
                                                    </form>
                                                @endif

                                                @if((int)$listing->status !== 2)
                                                    <form action="{{ route('hotel-assets.asset-listings.status', $listing->id) }}"
                                                          method="POST"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="2">
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            Reject
                                                        </button>
                                                    </form>
                                                @endif

                                                <form action="{{ route(
                                                        'hotel-assets.asset-listings.destroy',
                                                        $listing->id
                                                    ) }}"
                                                      method="POST"
                                                      class="d-inline delete-form">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger">

                                                        Delete

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    $('#assetListingTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
        columnDefs: [
            {
                orderable: false,
                targets: [1, 6, 7, 8]
            }
        ]
    });});
</script>
@endpush
