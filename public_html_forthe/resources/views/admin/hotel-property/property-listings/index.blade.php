@extends('admin.layouts.app')

@section('title', 'Property Listings')

@push('css')

<link rel="stylesheet"
      href="{{ asset('admin/assets/css/property-form.css') }}?v={{ time() }}">

<style>
.listing-action-buttons {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    gap: 6px !important;
    white-space: nowrap !important;
}
.listing-action-buttons .btn {
    white-space: nowrap;
}
.listing-action-buttons form {
    display: inline-block;
    margin: 0;
}
</style>

@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Property Listings',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Hotel Property'
        ],
        [
            'name' => 'Property Listings'
        ]
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <!-- Header -->
                    <div class="d-flex flex-wrap
                                justify-content-between
                                align-items-center
                                gap-2 mb-4">

                        <div>
                            <h4 class="card-title mb-1">
                                Property Listing List
                            </h4>

                            <small class="text-muted">
                                Manage hospitality opportunities,
                                visibility and verification status.
                            </small>
                        </div>

                        <a href="{{ route(
                                'hotel-property.property-listings.create'
                            ) }}"
                           class="btn btn-sm text-white px-3 py-2"
                           style="background:#1a3d26;">

                            <i class="fa-solid fa-plus me-1"></i>
                            Add Property

                        </a>

                    </div>

                    <div class="table-responsive">

                        <table
    class="table table-bordered table-striped align-middle property-listing-table"
    id="propertyListingTable"
    style="width:100%; margin-top:22px !important;">

    <thead>
        <tr>
            <th width="55">#</th>
            <th width="90">Image</th>
            <th>Property</th>
            <th>Category</th>
            <th>Location</th>
            <th>Deal Model</th>
            <th>Status</th>
            <th width="210">Action</th>
        </tr>
    </thead>

    <tbody>

        @foreach($propertyListings as $key => $listing)

            <tr>

                <td>
                    {{ $key + 1 }}
                </td>

                <td>
                    @if($listing->image)

                        <img
                            src="{{ asset($listing->image) }}"
                            alt="{{ $listing->property_title }}"
                            class="property-image">

                    @else

                        <div class="property-image-empty">
                            No Image
                        </div>

                    @endif
                </td>

                <td>
                    <span class="property-title">
                        {{ $listing->property_title }}
                    </span>
                </td>

                <td>
                    {{ $listing->category?->name ?? 'N/A' }}
                </td>

                <td>
                    {{ $listing->city ?? 'N/A' }}
                </td>

                <td>
                    {{ $listing->deal_model ?? 'N/A' }}
                </td>

                <td>
                    @if((int)$listing->status === 1)
                        <span class="badge bg-success px-2 py-1">Approved</span>
                    @elseif((int)$listing->status === 2)
                        <span class="badge bg-danger px-2 py-1">Rejected</span>
                    @else
                        <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                    @endif
                </td>

                <td>
                    <div class="listing-action-buttons">

                        <a href="{{ route(
                                'hotel-property.property-listings.show',
                                $listing
                            ) }}"
                           class="btn btn-sm btn-secondary">
                            View
                        </a>

                        <a href="{{ route(
                                'hotel-property.property-listings.edit',
                                $listing
                            ) }}"
                           class="btn btn-sm btn-primary">
                            Edit
                        </a>

                        @if((int)$listing->status !== 1)
                            <form action="{{ route('hotel-property.property-listings.status', $listing) }}"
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
                            <form action="{{ route('hotel-property.property-listings.status', $listing) }}"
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

                        <form
                            action="{{ route(
                                'hotel-property.property-listings.destroy',
                                $listing
                            ) }}"
                            method="POST"
                            class="d-inline delete-form">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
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

    $('#propertyListingTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
        order: []
    });});
</script>


@endpush