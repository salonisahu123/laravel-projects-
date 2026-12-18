@extends('admin.layouts.app')

@section('title', 'Hotel Asset Sellers')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Sellers',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Assets'],
        ['name' => 'Asset Sellers']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Asset Seller List</h4>

                        <span class="badge bg-primary px-3 py-2">
                            Total Sellers: {{ $assetSellers->count() }}
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle"
                               id="assetSellerTable">

                            <thead>
                                <tr>
                                    <th width="70">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Company</th>
                                    <th>Asset Category</th>
                                    <th>City / State</th>
                                    <th>Listings</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($assetSellers as $key => $seller)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>
                                                {{ $seller->first_name }}
                                                {{ $seller->last_name }}
                                            </strong>
                                        </td>

                                        <td>{{ $seller->email ?? 'N/A' }}</td>

                                        <td>{{ $seller->mobile ?? 'N/A' }}</td>

                                        <td>{{ $seller->company_name ?? 'N/A' }}</td>

                                        <td>{{ $seller->asset_category ?? 'N/A' }}</td>

                                        <td>
                                            {{ $seller->city ?? 'N/A' }}
                                            @if($seller->state)
                                                / {{ $seller->state }}
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $seller->asset_listings_count }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($seller->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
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
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#assetSellerTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
    });
});
</script>
@endpush