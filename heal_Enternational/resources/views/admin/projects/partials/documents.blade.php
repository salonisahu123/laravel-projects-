<div class="tab-pane fade" id="documents">

    {{-- DOCUMENT SUMMARY --}}
    <div class="row mb-4">

    {{-- Total Documents --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.project', $project->id) }}"
           class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Total</h6>
                    <h3>{{ $documentSummary['total'] ?? 0 }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Uploaded --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.project', [
            'projectId' => $project->id,
            'status' => 'uploaded'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Uploaded</h6>
                    <h3>{{ $documentSummary['uploaded'] ?? 0 }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Verified --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.project', [
            'projectId' => $project->id,
            'status' => 'verified'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Verified</h6>
                    <h3>{{ $documentSummary['verified'] ?? 0 }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Rejected --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.project', [
            'projectId' => $project->id,
            'status' => 'rejected'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Rejected</h6>
                    <h3>{{ $documentSummary['rejected'] ?? 0 }}</h3>
                </div>
            </div>
        </a>
    </div>

    {{-- Pending --}}
    <div class="col-md-2">
        <a href="{{ route('admin.documents.project', [
            'projectId' => $project->id,
            'status' => 'not_uploaded'
        ]) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6>Pending</h6>
                    <h3>{{ $documentSummary['pending'] ?? 0 }}</h3>
                </div>
            </div>
        </a>
    </div>

</div>

    {{-- DOCUMENT TABLE --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Project Documents</strong>
          @if(
            \App\Helpers\PermissionHelper::hasPermission('Document Management', 'view_all') ||
            \App\Helpers\PermissionHelper::hasPermission('Document Management', 'view_own')
        )

            @if(in_array($project->status, ['completed', 'rejected']))

                <a href="{{ route('admin.documents.project', $project->id) }}"
                class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-eye"></i>
                    View Documents
                </a>

            @else

                <a href="{{ route('admin.documents.project', $project->id) }}"
                class="btn btn-secondary btn-sm">
                    Manage Documents
                </a>

            @endif

        @endif
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0" id="projectDocumentTable">

                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Document Name</th>
                            <th>Mandatory</th>
                            <th>Status</th>
                            <th>File</th>
                            <th>Rejection Reason</th>
                            <th>Version</th>
                            <th>Updated</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($documents as $key => $doc)

                        <tr>
                            <td>{{ $key + 1 }}</td>

                            <td>
                                <span class="badge badge-primary">
                                    {{ $doc->category ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $doc->document_name ?? '-' }}</strong>
                            </td>

                            <td>
                                @if($doc->is_mandatory)
                                    <span class="badge badge-danger">Yes</span>
                                @else
                                    <span class="badge badge-secondary">No</span>
                                @endif
                            </td>

                            <td>
                                @if($doc->status == 'verified')
                                    <span class="badge badge-success">VERIFIED</span>
                                @elseif($doc->status == 'uploaded')
                                    <span class="badge badge-info">UPLOADED</span>
                                @elseif($doc->status == 'rejected')
                                    <span class="badge badge-danger">REJECTED</span>
                                @elseif($doc->status == 'not_uploaded')
                                    <span class="badge badge-secondary">NOT UPLOADED</span>
                                @else
                                    <span class="badge badge-dark">
                                        {{ strtoupper(str_replace('_',' ', $doc->status ?? '-')) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if(!empty($doc->file_url))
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
                                {{ $doc->rejection_reason ?? '-' }}
                            </td>

                           
                            <td>
                                        <span class="badge badge-info">
                                            v{{ $doc->version ?? 1 }}
                                        </span>
                            </td>

                            <td>
                                {{ $doc->updated_at ? $doc->updated_at->format('d M Y h:i A') : '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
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

    if (!$.fn.DataTable.isDataTable('#projectDocumentTable')) {
        $('#projectDocumentTable').DataTable({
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