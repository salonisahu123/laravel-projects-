@extends('admin.layouts.app')

@section('title', 'Property Enquiries')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Property Enquiries',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Property'],
        ['name' => 'Property Enquiries']
    ]
])

<style>
    .property-enquiry-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
    }

    .property-enquiry-card .card-header {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 20px;
    }

    .property-enquiry-card .card-body {
        padding: 20px;
    }

    #propertyEnquiryTable {
        width: 100% !important;
    }

    #propertyEnquiryTable th,
    #propertyEnquiryTable td {
        vertical-align: middle;
    }

    #propertyEnquiryTable th {
        white-space: nowrap;
    }

    .property-title {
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
    }

    .status-select {
        min-width: 135px;
    }

    .action-wrapper {
        display: flex;
        gap: 6px;
        align-items: center;
        white-space: nowrap;
    }
</style>


<div class="container-fluid">

    <div class="card property-enquiry-card">

        <div class="card-header">

            <h4 class="mb-1">
                Property Enquiries
            </h4>

            <small class="text-muted">
                Manage property access requests
            </small>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                       id="propertyEnquiryTable">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Property</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Budget</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach($requests as $requestItem)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>

                                    <div class="property-title"
                                         title="{{ $requestItem->propertyListing?->property_title ?? '-' }}">

                                        {{ $requestItem->propertyListing?->property_title ?? '-' }}

                                    </div>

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
                                    {{ $requestItem->email }}
                                </td>


                                <td>
                                    {{ $requestItem->budget_range }}
                                </td>


                                <td>

                                    <form method="POST"
                                          action="{{ route(
                                              'hotel-property.property-enquiries.status',
                                              $requestItem->id
                                          ) }}">

                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                class="form-select form-select-sm status-select"
                                                onchange="this.form.submit()">

                                            @foreach([
                                                'New',
                                                'Under Review',
                                                'Approved',
                                                'Rejected'
                                            ] as $status)

                                                <option value="{{ $status }}"
                                                    {{ $requestItem->status === $status ? 'selected' : '' }}>

                                                    {{ $status }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </form>

                                </td>


                                <td>

                                    <div class="action-wrapper">

                                        <a href="{{ route(
                                            'hotel-property.property-enquiries.show',
                                            $requestItem->id
                                        ) }}"
                                           class="btn btn-sm btn-primary"
                                           title="View">

                                            View

                                        </a>


                              <form action="{{ route(
                                    'hotel-property.property-enquiries.destroy',
                                    $requestItem->id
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
        !$.fn.DataTable.isDataTable("#propertyEnquiryTable")
    ) {

        $("#propertyEnquiryTable").DataTable({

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