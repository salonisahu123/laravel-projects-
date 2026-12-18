@extends('admin.layouts.app')

@section('title', 'Looking To Buy Requests')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/asset-buy-interests.css') }}?v={{ time() }}">
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Looking To Buy Requests',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Hotel Assets'
        ],
        [
            'name' => 'Looking To Buy'
        ]
    ]
])

<div class="content-wrapper">

    <div class="row">

        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <!-- Header -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                        <div>
                            <h4 class="card-title mb-1">
                                Looking To Buy List
                            </h4>

                            <small class="text-muted">
                                Manage asset buying interest leads, preferred category families, location and contact details.
                            </small>
                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle asset-buy-table" id="assetBuyTable" style="width:100%; margin-top:22px !important;">

                            <thead>
                                <tr>
                                    <th width="40">#</th>
                                    <th>NAME</th>
                                    <th>MOBILE</th>
                                    <th>EMAIL</th>
                                    <th>CATEGORY / ITEM</th>
                                    <th>LOCATION</th>
                                    <th>DATE</th>
                                    <th width="130" class="text-center">ACTION</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($interests as $key => $item)

                                    @php
                                        $catIds = array_filter(array_map('trim', explode(',', $item->category_family ?? '')));
                                        $catNames = [];
                                        foreach ($catIds as $cid) {
                                            if (isset($categoryFamiliesMap[$cid])) {
                                                $catNames[] = $categoryFamiliesMap[$cid];
                                            }
                                        }

                                        // Single category/item main info value
                                        if (count($catNames) > 0) {
                                            $categoryDisplay = implode(', ', $catNames);
                                        } elseif ($item->specific_item) {
                                            $categoryDisplay = $item->specific_item;
                                        } else {
                                            $categoryDisplay = 'Any';
                                        }

                                        // Single location main info value
                                        if ($item->city && $item->state) {
                                            $locationDisplay = $item->city . ', ' . $item->state->name;
                                        } elseif ($item->district && $item->state) {
                                            $locationDisplay = $item->district->name . ', ' . $item->state->name;
                                        } elseif ($item->state) {
                                            $locationDisplay = $item->state->name;
                                        } else {
                                            $locationDisplay = 'N/A';
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td class="fw-bold" style="color:#123d30;">{{ $item->name }}</td>

                                        <td>{{ $item->mobile }}</td>

                                        <td>{{ $item->email }}</td>

                                        <td>{{ $categoryDisplay }}</td>

                                        <td>{{ $locationDisplay }}</td>

                                        <td>{{ $item->created_at ? $item->created_at->format('d M Y') : 'N/A' }}</td>

                                        <td class="text-center">
                                            <div class="listing-action-buttons justify-content-center">

                                                <a href="{{ route('asset-buy-interests.show', $item->id) }}" class="btn btn-sm btn-secondary">
                                                    View
                                                </a>

                                                <form action="{{ route('asset-buy-interests.destroy', $item->id) }}" method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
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

    // DataTables Initialization
    $('#assetBuyTable').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        searching: true,
        lengthChange: true,
        autoWidth: false,
        order: []
    });
});
</script>
@endpush
