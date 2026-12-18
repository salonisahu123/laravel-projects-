@extends('admin.layouts.app')

@section('title', 'Vendors')

@php
    $isVendor = $isVendor ?? false;
@endphp

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/vendor.css') }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Vendors',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Vendors']
    ]
])

<div class="vendor-index-page">

    <div class="card ib-list-card">
        <div class="card-body">

            <div class="ib-card-header">
                <div>
                    <span class="ib-card-kicker">Vendor Management</span>
                    <h4 class="card-title mb-1">Vendor List</h4>
                    <p class="text-muted mb-0">
                        Manage vendor profiles and review status.
                    </p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if(!$isVendor)
                    <a href="{{ route('vendors.create') }}"
                           class="btn btn-sm text-white px-3 py-2"
                           style="background:#1a3d26;">

                            + Add Vendor

                        </a>
                    @endif

                </div>
            </div>

            <div class="table-responsive ib-table-wrap">

                <table class="table table-bordered table-striped align-middle ib-data-table"
                       id="vendorTable">

                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>Vendor</th>
                            <th>Category</th>
                            <th>State</th>
                            <th>Status</th>
                            <th width="160">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($vendors as $key => $vendor)

                            @php
                                $reviewStatus =
                                    $vendor->vendorReview?->review_status
                                    ?? 'draft';

                                $reviewClass = match ($reviewStatus) {
                                    'approved' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                    'under_review' => 'bg-info text-dark',
                                    'submitted' => 'bg-primary',
                                    default => 'bg-secondary',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <span class="ib-table-index">
                                        {{ $key + 1 }}
                                    </span>
                                </td>

                                <td>
                                    <div class="ib-vendor-cell">
                                        @if($vendor->user && $vendor->user->profile_image && file_exists(public_path($vendor->user->profile_image)))
                                            <div class="ib-vendor-avatar flex-shrink-0" style="background: transparent; border: none;">
                                                <img src="{{ asset($vendor->user->profile_image) }}" alt="Profile Image" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 1px solid #103f35;">
                                            </div>
                                        @else
                                            <div class="ib-vendor-avatar">
                                                {{ strtoupper(
                                                    substr(
                                                        $vendor->company_name ?? 'V',
                                                        0,
                                                        1
                                                    )
                                                ) }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="ib-vendor-name">
                                                {{ $vendor->company_name ?? 'N/A' }}
                                            </div>

                                            <div class="ib-vendor-sub">
                                                {{ $vendor->user?->email ?? 'No email' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $vendor->category?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $vendor->state?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    @if($vendor->status || $reviewStatus === 'approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>
                                    @elseif($reviewStatus === 'rejected')
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1 align-items-center">

                                        <a href="{{ route('vendors.show', $vendor) }}"
                                           class="btn btn-sm btn-primary"
                                           title="View">
                                            View
                                        </a>

                                        <a href="{{ route('vendors.edit', $vendor) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            Edit
                                        </a>

                                        @if(!$isVendor)
                                            @if($vendor->status || $reviewStatus === 'approved')
                                                <form action="{{ route('vendors.status.update', $vendor) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="review_status" value="rejected">
                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Reject this vendor registration?');">
                                                        Reject
                                                    </button>
                                                </form>
                                            @elseif($reviewStatus === 'rejected')
                                                <form action="{{ route('vendors.status.update', $vendor) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="review_status" value="approved">
                                                    <button type="submit"
                                                            class="btn btn-sm btn-success"
                                                            onclick="return confirm('Approve this vendor registration?');">
                                                        Approve
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('vendors.status.update', $vendor) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="review_status" value="approved">
                                                    <button type="submit"
                                                            class="btn btn-sm btn-success"
                                                            onclick="return confirm('Approve this vendor registration?');">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form action="{{ route('vendors.status.update', $vendor) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="review_status" value="rejected">
                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Reject this vendor registration?');">
                                                        Reject
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('vendors.destroy', $vendor) }}"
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
                                        @endif
                                    </div>
                                </td>
                            </tr>

                        @empty
                            
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#vendorTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
        language: {
            search: 'Search vendors:',
            lengthMenu: 'Show _MENU_ vendors',
            emptyTable: 'No vendors found',
            info: 'Showing _START_ to _END_ of _TOTAL_ vendors'
        }
    });
});
</script>
@endpush