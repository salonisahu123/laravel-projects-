@extends('admin.layouts.app')

@section('title', 'Hotel Asset Buyers')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Asset Buyers',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Assets'],
        ['name' => 'Asset Buyers']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Asset Buyer List</h4>

                        <span class="badge bg-primary px-3 py-2">
                            Total Buyers: {{ $assetBuyers->count() }}
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle"
                               id="assetBuyerTable">

                            <thead>
                                <tr>
                                    <th width="70">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Requirement Type</th>
                                    <th>Budget Range</th>
                                    <th>City / State</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($assetBuyers as $key => $buyer)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>
                                                {{ $buyer->first_name }}
                                                {{ $buyer->last_name }}
                                            </strong>
                                        </td>

                                        <td>{{ $buyer->email ?? 'N/A' }}</td>

                                        <td>{{ $buyer->mobile ?? 'N/A' }}</td>

                                        <td>{{ $buyer->requirement_type ?? 'N/A' }}</td>

                                        <td>{{ $buyer->budget_range ?? 'N/A' }}</td>

                                        <td>
                                            {{ $buyer->city ?? 'N/A' }}
                                            @if($buyer->state)
                                                / {{ $buyer->state }}
                                            @endif
                                        </td>

                                        <td>
                                            @if($buyer->status)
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
    $('#assetBuyerTable').DataTable({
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