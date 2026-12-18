@extends('admin.layouts.app')

@section('title', 'Register Interests')

@push('css')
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
    'title' => 'Register Interests',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Hotel Property'
        ],
        [
            'name' => 'Register Interests'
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
                                Register Interest List
                            </h4>

                            <small class="text-muted">
                                Manage user registered property interest leads, contact details and evaluation status.
                            </small>
                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle property-interest-table" id="propertyInterestTable" style="width:100%; margin-top:22px !important;">

                            <thead>
                                <tr>
                                    <th width="40">#</th>
                                    <th>NAME</th>
                                    <th>MOBILE</th>
                                    <th>EMAIL</th>
                                    <th>ROLE / TYPE</th>
                                    <th>PREFERRED LOCATION</th>
                                    <th>DATE</th>
                                    <th width="130" class="text-center">ACTION</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($interests as $key => $item)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td class="fw-bold" style="color:#123d30;">{{ $item->name }}</td>

                                        <td>{{ $item->mobile }}</td>

                                        <td>{{ $item->email }}</td>

                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $item->role_type_name }}</span>
                                        </td>

                                        <td>
                                            @if($item->preferredDistrict && $item->preferredState)
                                                {{ $item->preferredDistrict->name }}, {{ $item->preferredState->name }}
                                            @elseif($item->preferredState)
                                                {{ $item->preferredState->name }}
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td>{{ $item->created_at ? $item->created_at->format('d M Y') : 'N/A' }}</td>

                                        <td class="text-center">
                                            <div class="listing-action-buttons justify-content-center">

                                                <a href="{{ route('property-interests.show', $item->id) }}" class="btn btn-sm btn-secondary">
                                                    View
                                                </a>

                                                <form action="{{ route('property-interests.destroy', $item->id) }}" method="POST" class="d-inline delete-form">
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
    $('#propertyInterestTable').DataTable({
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