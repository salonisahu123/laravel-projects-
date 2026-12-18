@extends('admin.layouts.app')

@section('title', 'Asset Registrations')

@push('css')
<style>
    .asset-registration-list-card {
        border: 1px solid #e7dfd2;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .asset-registration-list-card .card-body {
        padding: 22px;
    }

    .asset-registration-list-title {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 19px;
        font-weight: 700;
    }

    .asset-registration-list-subtitle {
        margin: 0;
        color: #7a746b;
        font-size: 13px;
    }

    #assetRegistrationTable thead th {
        background: #676846;
        color: #ffffff;
        font-size: 12px;
        white-space: nowrap;
        vertical-align: middle;
    }

    #assetRegistrationTable tbody td {
        font-size: 13px;
        vertical-align: middle;
    }

    .asset-registration-name {
        color: #173f38;
        font-weight: 700;
    }

    .asset-registration-small {
        color: #777168;
        font-size: 12px;
        line-height: 1.5;
    }

    .asset-registration-type {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 14px;
        background: #edf4ef;
        color: #174a40;
        font-size: 11px;
        font-weight: 600;
    }

    .asset-registration-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 14px;
        font-size: 11px;
        font-weight: 700;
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

    .asset-registration-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .asset-registration-actions .btn {
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 12px;
    }

    .asset-status-form {
        display: flex;
        gap: 6px;
        margin-top: 8px;
    }

    .asset-status-form select {
        min-width: 115px;
        height: 31px;
        padding: 3px 8px;
        border: 1px solid #d7d0c4;
        border-radius: 5px;
        font-size: 12px;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        padding: 6px 9px;
        border: 1px solid #d8d0c4;
        border-radius: 6px;
        background: #ffffff;
    }
</style>
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Registrations',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Hotel Assets'
        ],
        [
            'name' => 'Asset Registrations'
        ]
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card asset-registration-list-card shadow-sm">

                <div class="card-body">

                    <div class="mb-4">

                        <h4 class="asset-registration-list-title">
                            Asset Registration List
                        </h4>

                        <p class="asset-registration-list-subtitle">
                            View and manage all public hotel asset registrations.
                        </p>

                    </div>

                    <!-- Filter Form -->
                    <form method="GET"
                          action="{{ route('asset-registrations.index') }}"
                          class="mb-3 d-flex align-items-center gap-2">

                        <select name="review_status"
                                class="form-select"
                                style="max-width: 180px;">

                            <option value="">All Status</option>

                            <option value="new"
                                {{ request('review_status') === 'new' ? 'selected' : '' }}>
                                New
                            </option>

                            <option value="approved"
                                {{ request('review_status') === 'approved' ? 'selected' : '' }}>
                                Approved
                            </option>

                            <option value="rejected"
                                {{ request('review_status') === 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>

                        </select>

                        <button type="submit"
                                class="btn btn-sm text-white px-3 py-2"
                                style="background:#1a3d26;">
                            Filter
                        </button>

                        @if(request()->filled('review_status'))
                            <a href="{{ route('asset-registrations.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        @endif

                    </form>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="assetRegistrationTable">

                            <thead>
                                <tr>
                                    <th width="55">#</th>
                                    <th>Contact</th>
                                    <th>Registering As</th>
                                    <th>Category / Type</th>
                                    <th>Location</th>
                                    <th width="110">Status</th>
                                    <th width="230">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($registrations as $key => $registration)

                                    @php
                                        $registrationType = match(
                                            $registration->registration_type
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
                                                    $registration->registration_type
                                                )
                                            ),
                                        };
                                    @endphp

                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($registration->user && $registration->user->profile_image && file_exists(public_path($registration->user->profile_image)))
                                                    <img src="{{ asset($registration->user->profile_image) }}" alt="Profile Image" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 1px solid #d2ddd9; flex-shrink: 0;">
                                                @else
                                                    <div style="width: 45px; height: 45px; border-radius: 50%; background: #103f35; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px; border: 1px solid #103f35; flex-shrink: 0;">
                                                        {{ strtoupper(substr($registration->name ?? 'U', 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="asset-registration-name">
                                                        {{ $registration->name }}
                                                    </div>

                                                    <div class="asset-registration-small">
                                                        {{ $registration->email }}
                                                    </div>

                                                    <div class="asset-registration-small">
                                                        {{ $registration->mobile }}
                                                    </div>

                                                    @if($registration->company_name)
                                                        <div class="asset-registration-small">
                                                            {{ $registration->company_name }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="asset-registration-type">
                                                {{ $registrationType }}
                                            </span>
                                        </td>


                                        <td>

                                            <strong>
                                                {{ $registration->assetCategory?->name ?? 'N/A' }}
                                            </strong>

                                            <div class="asset-registration-small">
                                                {{ $registration->assetSubcategory?->name ?? 'No Subcategory' }}
                                            </div>

                                            @if($registration->assetType)
                                                <div class="asset-registration-small">
                                                    Type: {{ $registration->assetType->name }}
                                                </div>
                                            @endif

                                        </td>

                                        <td>

                                            <strong>
                                                {{ $registration->district?->name ?? 'N/A' }}
                                            </strong>

                                            <div class="asset-registration-small">

                                                @if($registration->city)
                                                    {{ $registration->city }}<br>
                                                @endif

                                                {{ $registration->state?->name ?? 'N/A' }}

                                            </div>

                                        </td>

                                        <td>

                                            <span class="asset-registration-status status-{{ $registration->review_status }}">
                                                {{ ucfirst($registration->review_status) }}
                                            </span>

                                        </td>

                                        <td>

                                             <div class="asset-registration-actions">

                                                 <a href="{{ route(
                                                     'asset-registrations.show',
                                                     $registration->id
                                                 ) }}"
                                                    class="btn btn-sm btn-secondary">
                                                     View
                                                 </a>

                                                 @if($registration->review_status === 'approved')

                                                     <form action="{{ route(
                                                             'asset-registrations.status.update',
                                                             $registration->id
                                                         ) }}"
                                                           method="POST"
                                                           class="d-inline">

                                                         @csrf
                                                         @method('PUT')

                                                         <input type="hidden"
                                                                name="review_status"
                                                                value="rejected">

                                                         <button type="submit"
                                                                 class="btn btn-sm btn-warning">
                                                             Reject
                                                         </button>

                                                     </form>

                                                 @elseif($registration->review_status === 'rejected')

                                                     <form action="{{ route(
                                                             'asset-registrations.status.update',
                                                             $registration->id
                                                         ) }}"
                                                           method="POST"
                                                           class="d-inline">

                                                         @csrf
                                                         @method('PUT')

                                                         <input type="hidden"
                                                                name="review_status"
                                                                value="approved">

                                                         <button type="submit"
                                                                 class="btn btn-sm btn-success">
                                                             Approve
                                                         </button>

                                                     </form>

                                                 @else

                                                     <form action="{{ route(
                                                             'asset-registrations.status.update',
                                                             $registration->id
                                                         ) }}"
                                                           method="POST"
                                                           class="d-inline">

                                                         @csrf
                                                         @method('PUT')

                                                         <input type="hidden"
                                                                name="review_status"
                                                                value="approved">

                                                         <button type="submit"
                                                                 class="btn btn-sm btn-success">
                                                             Approve
                                                         </button>

                                                     </form>

                                                     <form action="{{ route(
                                                             'asset-registrations.status.update',
                                                             $registration->id
                                                         ) }}"
                                                           method="POST"
                                                           class="d-inline">

                                                         @csrf
                                                         @method('PUT')

                                                         <input type="hidden"
                                                                name="review_status"
                                                                value="rejected">

                                                         <button type="submit"
                                                                 class="btn btn-sm btn-warning">
                                                             Reject
                                                         </button>

                                                     </form>

                                                 @endif

                                                 <form action="{{ route(
                                                           'asset-registrations.destroy',
                                                           $registration->id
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
    $('#assetRegistrationTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
        columnDefs: [
            {
                orderable: false,
                targets: [5]
            }
        ]
    });

});
</script>
@endpush