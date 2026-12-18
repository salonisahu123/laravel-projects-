@extends('admin.layouts.app')

@section('title', 'Asset Enquiries')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Enquiries',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Assets'],
        ['name' => 'Asset Enquiries']
    ]
])

<style>
    .asset-enquiry-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
    }

    .asset-enquiry-card .card-header {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 20px;
    }

    .asset-enquiry-card .card-body {
        padding: 20px;
    }

    #assetEnquiryTable {
        width: 100% !important;
    }

    #assetEnquiryTable th {
        white-space: nowrap;
        vertical-align: middle;
    }

    #assetEnquiryTable td {
        vertical-align: middle;
    }

    #assetEnquiryTable .asset-title {
        width: 260px;
        min-width: 260px;
        max-width: 260px;

        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;

        overflow: hidden;

        line-height: 20px;
        min-height: 40px;
        max-height: 40px;

        word-break: break-word;
    }

    #assetEnquiryTable .enquiry-email {
        max-width: 220px;
        word-break: break-word;
    }

    #assetEnquiryTable .status-select {
        min-width: 130px;
    }

    #assetEnquiryTable .action-wrapper {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .dataTables_wrapper .dataTables_filter input {
        margin-left: 8px;
    }
</style>


<div class="container-fluid">

    <div class="card asset-enquiry-card">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h4 class="mb-1">
                        Asset Enquiries
                    </h4>

                    <small class="text-muted">
                        Manage all asset enquiries
                    </small>
                </div>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                       id="assetEnquiryTable">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Asset</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Interest</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($enquiries as $enquiry)

                            <tr>

                                {{-- Number --}}
                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- Asset --}}
                                <td>

                                    <div class="asset-title"
                                         title="{{ $enquiry->assetListing?->asset_title ?? '-' }}">

                                        {{ $enquiry->assetListing?->asset_title ?? '-' }}

                                    </div>

                                </td>


                                {{-- Name --}}
                                <td>
                                    {{ $enquiry->name }}
                                </td>


                                {{-- Type --}}
                                <td>
                                    {{ $enquiry->enquirer_type }}
                                </td>


                                {{-- Interest --}}
                                <td>
                                    {{ $enquiry->interest }}
                                </td>


                                {{-- Mobile --}}
                                <td>
                                    {{ $enquiry->mobile }}
                                </td>


                                {{-- Email --}}
                                <td class="enquiry-email">
                                    {{ $enquiry->email }}
                                </td>


                                {{-- Status --}}
                                <td>

                                    <form method="POST"
                                          action="{{ route(
                                              'hotel-assets.asset-enquiries.status',
                                              $enquiry->id
                                          ) }}">

                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                class="form-select form-select-sm status-select"
                                                onchange="this.form.submit()">

                                            @foreach([
                                                'New',
                                                'Contacted',
                                                'In Progress',
                                                'Closed'
                                            ] as $status)

                                                <option value="{{ $status }}"
                                                    {{ $enquiry->status === $status
                                                        ? 'selected'
                                                        : '' }}>

                                                    {{ $status }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </form>

                                </td>


                                {{-- Action --}}
                                <td>

                                    <div class="action-wrapper">

                                        <a href="{{ route(
                                            'hotel-assets.asset-enquiries.show',
                                            $enquiry->id
                                        ) }}"
                                           class="btn btn-sm btn-primary"
                                           title="View">

                                            View

                                        </a>


                                        <form action="{{ route(
                                            'hotel-assets.asset-enquiries.destroy',
                                            $enquiry->id
                                        ) }}"
                                          method="POST"
                                          class="d-inline delete-form">
                                    
                                        @csrf
                                        @method('DELETE')
                                    
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Delete">
                                    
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

@endsection


@push('scripts')

<script>
document.addEventListener("DOMContentLoaded", function () {

    if (
        typeof $ !== "undefined" &&
        $.fn.DataTable &&
        !$.fn.DataTable.isDataTable("#assetEnquiryTable")
    ) {

        $("#assetEnquiryTable").DataTable({

            pageLength: 10,

            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],

            order: [
                [0, "desc"]
            ],

            columnDefs: [
                {
                    targets: [7, 8],
                    orderable: false
                }
            ],

            responsive: true,

            autoWidth: false
        });

    }

});
</script>

@endpush