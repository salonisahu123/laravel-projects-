<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle" id="documentTable">

        <thead class="table-light">

            <tr>
                <th>#</th>
                <th>Document Name</th>
                <th>Category</th>
                <th>Status</th>
                <th>File</th>
                <th>Uploaded By</th>
                <th>Verified By</th>
                <th>Version</th>
                <th width="200">Actions</th>
            </tr>

        </thead>

        <tbody>

          @foreach($documents as $category => $docs)

    {{-- CATEGORY HEADER --}}
    <tr class="table-secondary">
        <td colspan="9">
            📂 <b>{{ ucwords(str_replace('_', ' ', $category)) }}</b>
        </td>
    </tr>

    @foreach($docs as $index => $doc)

    {{-- MAIN ROW --}}
    <tr class="document-row"
        data-category="{{ $category }}"
        data-status="{{ $doc->status }}"
        data-mandatory="{{ $doc->is_mandatory ?? 0 }}"
        data-name="{{ strtolower($doc->document_name) }}"
        data-doc-id="{{ $doc->id }}"
        style="cursor:pointer;">

        <td>{{ $index + 1 }}</td>

        <td>
            <strong>{{ $doc->document_name }}</strong>

            @if($doc->rejection_reason)
                <br>
                <small class="text-danger">
                    ❌ {{ $doc->rejection_reason }}
                </small>
            @endif
        </td>

        <td>
            <span class="badge bg-dark">
                {{ ucwords(str_replace('_', ' ', $category)) }}
            </span>
        </td>

        <td>
            <span class="badge
                @if($doc->status == 'verified') bg-success
                @elseif($doc->status == 'uploaded') bg-warning
                @elseif($doc->status == 'rejected') bg-danger
                @else bg-secondary
                @endif">
                {{ ucfirst($doc->status) }}
            </span>
        </td>

        <td>
            @if($doc->file_url)
                <a href="{{ $doc->file_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    View
                </a>
            @else
                <span class="text-muted">No File</span>
            @endif
        </td>

        <td>{{ $doc->uploadedBy->name ?? 'Client' }}</td>

        <td>{{ $doc->verifiedBy->name ?? '-' }}</td>

        <td>
            <span class="badge bg-info">
                v{{ $doc->version ?? 1 }}
            </span>
        </td>

        {{-- ACTIONS --}}
        <td class="d-flex gap-1 flex-wrap">

            {{-- VIEW --}}
            @if($doc->file_url)
            <a href="{{ $doc->file_url }}" target="_blank" class="btn btn-sm btn-info" title="View">
                <i class="fa fa-eye"></i>
            </a>
            @endif

            {{-- VERIFY --}}
            @if(
            $doc->status == 'uploaded' &&
            \App\Helpers\PermissionHelper::hasPermission('Document Management', 'verify_document')
        )
            <form action="{{ route('admin.documents.verify', $doc->id) }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-success" title="Verify">
                    <i class="fa fa-check"></i>
                </button>
            </form>
            @endif

            {{-- REJECT --}}
            @if(
            $doc->status == 'uploaded' &&
            \App\Helpers\PermissionHelper::hasPermission('Document Management', 'reject_document')
        )
            <button class="btn btn-sm btn-warning reject-btn" data-id="{{ $doc->id }}" title="Reject">
                <i class="fa fa-times"></i>
            </button>
            @endif

            {{-- REUPLOAD --}}
            @if(\App\Helpers\PermissionHelper::hasPermission('Document Management', 'reupload_document'))
            <form action="{{ route('admin.documents.reupload', $doc->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="file" name="file" class="d-none reupload-input">

                <button type="button" class="btn btn-sm btn-secondary reupload-btn" title="Reupload">
                    <i class="fa fa-upload"></i>
                </button>
            </form>
            @endif

            {{-- DELETE --}}
            @if(\App\Helpers\PermissionHelper::hasPermission('Document Management', 'delete'))
            <form action="{{ route('admin.documents.delete', $doc->id) }}" method="POST" class="delete-form">
                @csrf
                @method('DELETE')

                <button type="button" class="btn btn-sm btn-danger delete-btn" title="Delete">
                    <i class="fa fa-trash"></i>
                </button>
            </form>
            @endif

        </td>

    </tr>

    {{-- EXPAND ROW (HIDDEN) --}}
    <tr id="expand-{{ $doc->id }}" class="expand-row" style="display:none; background:#f8f9fa;">

        <td colspan="9">

            <div class="p-3">

                <div class="row">

                    {{-- FILE INFO --}}
                    <div class="col-md-4">
                        <h6>📄 File Details</h6>

                        <p><b>Name:</b> {{ $doc->file_name ?? 'N/A' }}</p>
                        <p><b>Size:</b> {{ $doc->file_size ?? 'N/A' }} KB</p>
                        <p><b>Version:</b> v{{ $doc->version ?? 1 }}</p>
                    </div>

                    {{-- UPLOAD INFO --}}
                    <div class="col-md-4">
                        <h6>⬆ Upload Info</h6>

                        <p><b>Uploaded By:</b> {{ $doc->uploadedBy->name ?? 'Client' }}</p>
                        <p><b>Date:</b> {{ $doc->created_at->format('d M Y H:i') }}</p>
                    </div>

                    {{-- STATUS INFO --}}
                    <div class="col-md-4">
                        <h6>📊 Status</h6>

                        <p><b>Status:</b> {{ ucfirst($doc->status) }}</p>

                        @if($doc->rejection_reason)
                            <p class="text-danger">
                                ❌ {{ $doc->rejection_reason }}
                            </p>
                        @else
                            <p class="text-muted">No rejection reason</p>
                        @endif

                    </div>

                </div>

            </div>

        </td>

    </tr>

    @endforeach

@empty

<tr>
    <td colspan="9" class="text-center text-muted">
        No documents found
    </td>
</tr>

@endforelse

        </tbody>

    </table>

</div>

@push('scripts')
<script>

$(document).on('click', '.document-row', function (e) {

    // prevent button click conflict
    if ($(e.target).closest('button, a, form').length) return;

    let docId = $(this).data('doc-id');

    $('#expand-' + docId).toggle();

});

</script>
@endpush