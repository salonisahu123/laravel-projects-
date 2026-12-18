<div class="tab-pane fade" id="documents">

    {{-- DOCUMENT SUMMARY --}}
   <div class="row mb-4">

    {{-- Total Documents --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.index', [
            'client_id' => $client->id
        ]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Total</h6>
                    <h3>{{ $documentSummary['total'] }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Uploaded --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.index', [
            'client_id' => $client->id,
            'status' => 'uploaded'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Uploaded</h6>
                    <h3>{{ $documentSummary['uploaded'] }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Verified --}}
    <div class="col-md-2">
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

    {{-- Rejected --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.index', [
            'client_id' => $client->id,
            'status' => 'rejected'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Rejected</h6>
                    <h3>{{ $documentSummary['rejected'] }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Pending --}}
    <div class="col-md-2">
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

    {{-- DOCUMENT TABLE --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Client Documents</strong>

            <small class="text-muted">
                Document checklist and status
            </small>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0"
                       id="documentTable">

                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Document Name</th>
                            <th>Project</th>
                            <th>Category</th>
                            <th>Mandatory</th>
                            <th>Status</th>
                            <th>File</th>
                            <th>Uploaded By</th>
                            <th>Verified By</th>
                            <th>Reason</th>
                            <th>Version</th>
                            <th>Updated</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($documents as $key => $doc)

                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>
                                <strong>{{ $doc->document_name }}</strong>
                            </td>

                            <td>
                                {{ $doc->project->project_name ?? '-' }}
                            </td>

                            <td>
                                <span class="badge badge-primary">
                                    {{ $doc->category ?? '-' }}
                                </span>
                            </td>

                            <td>
                                @if($doc->is_mandatory)
                                    <span class="badge badge-danger">Yes</span>
                                @else
                                    <span class="badge badge-secondary">No</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge
                                    @if($doc->status == 'verified') badge-success
                                    @elseif($doc->status == 'uploaded') badge-info
                                    @elseif($doc->status == 'rejected') badge-danger
                                    @elseif($doc->status == 'not_uploaded') badge-secondary
                                    @elseif($doc->status == 'not_required') badge-dark
                                    @else badge-light
                                    @endif
                                ">
                                    {{ strtoupper(str_replace('_', ' ', $doc->status)) }}
                                </span>
                            </td>

                            <td>
                                @if($doc->file_url)
                                    <a href="{{ asset($doc->file_url) }}"
                                       target="_blank"
                                       class="btn btn-outline-primary btn-sm">
                                        View
                                    </a>
                                @else
                                    <span class="text-muted">No File</span>
                                @endif
                            </td>

                            <td>
                                {{ $doc->uploadedBy->name ?? '-' }}
                            </td>

                            <td>
                                {{ $doc->verifiedBy->name ?? '-' }}
                            </td>

                            <td>
                                {{ $doc->rejection_reason ?? '-' }}
                            </td>

                            <td>
                                {{ $doc->version ?? 1 }}
                            </td>
                            

                            <td>
                                {{ $doc->updated_at ? $doc->updated_at->format('d M Y h:i A') : '-' }}
                            </td>

                            <td>
                                @if(
                                    \App\Helpers\PermissionHelper::hasPermission('Document Management', 'view_all') ||
                                    \App\Helpers\PermissionHelper::hasPermission('Document Management', 'view_own')
                                )
                                <a href="{{ route('admin.documents.project', $doc->project_id) }}"
                                   class="btn btn-secondary btn-sm">
                                    Manage
                                </a>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="13" class="text-center text-muted py-4">
                                No documents found
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
$(document).ready(function () {

    if (!$.fn.DataTable.isDataTable('#documentTable')) {
        $('#documentTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: true,
            pageLength: 10,
            autoWidth: false
        });
    }

});
</script>
@endpush