<div class="tab-pane fade show active" id="overview">

    {{-- SUMMARY CARDS --}}
   <div class="row mb-4">

    {{-- Total Projects --}}
    <div class="col-md-3">
        <a href="{{ route('admin.projects.index', ['client_id' => $client->id]) }}"
            class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Total Projects</h6>
                    <h3>{{ $projects->count() }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Total Documents --}}
    <div class="col-md-3">
        <a href="{{ route('admin.documents.index', ['client_id' => $client->id]) }}"
          class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Total Documents</h6>
                    <h3>{{ $documentSummary['total'] }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Verified Documents --}}
    <div class="col-md-3">
        <a href="{{ route('admin.documents.index', [
    'client_id' => $client->id,
    'status' => 'verified'
      ]) }}" class="text-decoration-none text-dark">    
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Verified</h6>
                    <h3>{{ $documentSummary['verified'] }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Pending Documents --}}
    <div class="col-md-3">
        <a href="{{ route('admin.documents.index', [
    'client_id' => $client->id,
    'status' => 'not_uploaded'
]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Pending</h6>
                    <h3>{{ $documentSummary['pending'] }}</h3>
                </div>
            </div>
        </a>
    </div>

</div>

    <div class="row">

        {{-- BASIC INFORMATION --}}
        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">
                    <strong>Basic Information</strong>
                </div>

                <div class="card-body">

                    <div class="text-center mb-4">

                        @if($client->image)
                            <img src="{{ asset($client->image) }}"
                                 style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:2px solid #ddd;">
                        @else
                            <img src="{{ asset('admin/assets/images/samples/dummy-user.jpg') }}"
                                 style="width:120px;height:120px;border-radius:50%;">
                        @endif

                    </div>

                    <table class="table table-bordered">

                        <tr>
                            <th width="180">Name</th>
                            <td>{{ $client->name }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $client->email ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Mobile</th>
                            <td>{{ $client->mobile }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge badge-{{ $client->is_active ? 'success' : 'danger' }}">
                                    {{ $client->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Last Login</th>
                            <td>
                                {{ $client->last_login_at
                                    ? $client->last_login_at->format('d M Y h:i A')
                                    : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Created Date</th>
                            <td>
                                {{ $client->created_at->format('d M Y h:i A') }}
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

        {{-- COMPANY INFORMATION --}}
        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white">
                    <strong>Company Information</strong>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>
                            <th width="180">Company Name</th>
                            <td>{{ $client->company->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>GSTIN</th>
                            <td>{{ $client->company->gstin ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>CIN</th>
                            <td>{{ $client->company->cin ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Address</th>
                            <td>{{ $client->company->address ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>District</th>
                            <td>{{ $client->company->district ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>State</th>
                            <td>{{ $client->company->state ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Industry Type</th>
                            <td>{{ $client->company->industry_type ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Contact Person</th>
                            <td>{{ $client->company->contact_person ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Contact Mobile</th>
                            <td>{{ $client->company->contact_mobile ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Contact Email</th>
                            <td>{{ $client->company->contact_email ?? '-' }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
$(document).on('click', '.client-summary-card', function () {
    const targetTab = $(this).attr('href');

    $('.nav-tabs a[href="' + targetTab + '"]').tab('show');
});

$(document).on('click', '.document-card-filter', function () {
    const status = $(this).data('status');

    setTimeout(function () {
        if ($.fn.DataTable.isDataTable('#documentTable')) {
            const table = $('#documentTable').DataTable();

            // Status column is index 5
            table.column(5).search(status).draw();
        }
    }, 100);
});
</script>
@endpush