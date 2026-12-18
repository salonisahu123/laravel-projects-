@extends('admin.layouts.app')

@section('title', 'Property Consultants')

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Property Consultants',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('dashboard')],
        ['name' => 'Hotel Property'],
        ['name' => 'Consultants']
    ]
])

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Property Consultant List</h4>

                        <span class="badge bg-primary px-3 py-2">
                            Total Consultants: {{ $propertyConsultants->count() }}
                        </span>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped align-middle"
                               id="propertyConsultantTable">

                            <thead>
                                <tr>
                                    <th width="70">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Company</th>
                                    <th>Specialization</th>
                                    <th>City / State</th>
                                    <th>Listings</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($propertyConsultants as $key => $consultant)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            <strong>
                                                {{ $consultant->first_name }}
                                                {{ $consultant->last_name }}
                                            </strong>
                                        </td>

                                        <td>{{ $consultant->email ?? 'N/A' }}</td>

                                        <td>{{ $consultant->mobile ?? 'N/A' }}</td>

                                        <td>{{ $consultant->company_name ?? 'N/A' }}</td>

                                        <td>{{ $consultant->specialization ?? 'N/A' }}</td>

                                        <td>
                                            {{ $consultant->city ?? 'N/A' }}
                                            @if($consultant->state)
                                                / {{ $consultant->state }}
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $consultant->property_listings_count }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($consultant->status)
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
    $('#propertyConsultantTable').DataTable({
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