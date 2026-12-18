@extends('admin.layouts.app')

@section('title', 'Property Registrations')

@push('css')
<style>
    .property-registration-list-card {
        border: 1px solid #e7dfd2;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .property-registration-list-card .card-body {
        padding: 22px;
    }

    .property-registration-list-title {
        margin: 0 0 4px;
        color: #173f38;
        font-size: 19px;
        font-weight: 700;
    }

    .property-registration-list-subtitle {
        margin: 0;
        color: #7a746b;
        font-size: 13px;
    }

    #propertyRegistrationTable thead th {
        background: #676846;
        color: #ffffff;
        font-size: 12px;
        white-space: nowrap;
        vertical-align: middle;
    }

    #propertyRegistrationTable tbody td {
        font-size: 13px;
        vertical-align: middle;
    }

    .registration-name {
        color: #173f38;
        font-weight: 700;
    }

    .registration-small {
        color: #777168;
        font-size: 12px;
        line-height: 1.5;
    }

    .registration-type-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 14px;
        background: #edf4ef;
        color: #174a40;
        font-size: 11px;
        font-weight: 600;
    }

    .registration-status {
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

    .registration-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .registration-actions .btn {
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 12px;
    }

    .registration-status-form {
        display: flex;
        gap: 6px;
        margin-top: 8px;
    }

    .registration-status-form select {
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
    'title' => 'Property Registrations',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Hotel Property'
        ],
        [
            'name' => 'Property Registrations'
        ]
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card property-registration-list-card shadow-sm">

                <div class="card-body">

                    <div class="mb-4">

                        <h4 class="property-registration-list-title">
                            Property Registration List
                        </h4>

                        <p class="property-registration-list-subtitle">
                            View and manage all public hotel property registrations.
                        </p>

                    </div>
                    
                    <!--////////////////////// FILTER //////////////////-->
                    <form method="GET"
                      action="{{ route('property-registrations.index') }}"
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
                        <a href="{{ route('property-registrations.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                
                </form>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="propertyRegistrationTable">

                            <thead>
                                <tr>
                                    <th width="55">#</th>
                                    <th>Contact</th>
                                    <th>Registering As</th>
                                    <th>Category</th>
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
                                                    <div class="registration-name">
                                                        {{ $registration->name }}
                                                    </div>

                                                    <div class="registration-small">
                                                        {{ $registration->email }}
                                                    </div>

                                                    <div class="registration-small">
                                                        {{ $registration->mobile }}
                                                    </div>

                                                    @if($registration->company_name)
                                                        <div class="registration-small">
                                                            {{ $registration->company_name }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="registration-type-badge">
                                                {{ $registrationType }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $registration->propertyCategory?->name ?? 'N/A' }}
                                        </td>

                                        <td>

                                            <strong>
                                                {{ $registration->district?->name ?? 'N/A' }}
                                            </strong>

                                            <div class="registration-small">

                                                @if($registration->city)
                                                    {{ $registration->city }}<br>
                                                @endif

                                                {{ $registration->state?->name ?? 'N/A' }}

                                            </div>

                                        </td>

                                        <td>

                                            <span class="registration-status status-{{ $registration->review_status }}">
                                                {{ ucfirst($registration->review_status) }}
                                            </span>

                                        </td>

                                        <td>

                                            <div class="registration-actions">

                                            <a href="{{ route(
                                                'property-registrations.show',
                                                $registration->id
                                            ) }}"
                                               class="btn btn-sm btn-secondary">
                                                View
                                            </a>
                                        
                                            @if($registration->review_status === 'approved')
                                        
                                            <form action="{{ route(
                                                    'property-registrations.status.update',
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
                                                    'property-registrations.status.update',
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
                                                    'property-registrations.status.update',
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
                                                    'property-registrations.status.update',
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
                                                    'property-registrations.destroy',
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
    $('#propertyRegistrationTable').DataTable({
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