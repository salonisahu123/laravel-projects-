@extends('admin.layouts.app')

@section('title', 'Document Management')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/document.css') }}">
@endpush

@php
    use App\Helpers\PermissionHelper;
@endphp

@section('content')

@if(
    PermissionHelper::hasPermission('Document Management', 'view_all') ||
    PermissionHelper::hasPermission('Document Management', 'view_own')
)

@include('admin.partials.breadcrumb', [
    'title' => 'Document Management',
    'breadcrumb' => [
        ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['name' => 'Documents']
    ]
])

<div class="content-wrapper">

    {{-- HEADER --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-1">Document Management</h5>

                @if($project)
                    <small class="text-muted">
                        Project: {{ $project->project_name }}
                    </small>
                @else
                    <small class="text-muted">
                        All project documents
                    </small>
                @endif
            </div>

            <div class="d-flex gap-2">

                @if(PermissionHelper::hasPermission('Document Management', 'upload_on_behalf'))
                    <a href="{{ route('admin.documents.project.page') }}"
                       class="btn btn-success btn-sm">
                        Upload On Behalf
                    </a>
                @endif

                @if($projectId)
                    <a href="{{ route('admin.projects.show', $projectId) }}"
                       class="btn btn-dark btn-sm">
                        Back To Project
                    </a>
                @endif

            </div>

        </div>
    </div>

    {{-- FILTER --}}
    @include('admin.documents.partials.filter-bar')

    {{-- STATS --}}
    @include('admin.documents.partials.stats-cards')

    {{-- DOCUMENT TABLE --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Document Checklist</strong>

            <small class="text-muted">
                Verification Progress: {{ $percent ?? 0 }}%
            </small>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Document Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>File</th>
                            <th>Uploaded By</th>
                            <th>Verified By</th>
                            <th>Version</th>
                            <th>Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($documents as $groupProjectId => $projectDocs)

                        @php
                            $firstCategory = $projectDocs->first();
                            $firstDoc = $firstCategory ? $firstCategory->first() : null;
                            $projectRow = $firstDoc ? $firstDoc->project : null;
                        @endphp

                      {{-- PROJECT HEADER --}}
                                    <tr>
                                        <td colspan="10" class="p-0 border-0">
                                            <div style="background:#f5f7fa; border-left:5px solid #000; padding:12px 14px; border-top:1px solid #e5e7eb; border-bottom:1px solid #e5e7eb;">
                                                
                                                <i class="fa fa-folder-open text-warning mr-2"></i>

                                                <strong style="color:#1f2937;">
                                                    {{ $projectRow->project_name ?? 'Unknown Project' }}
                                                </strong>

                                                @if($projectRow && $projectRow->company)
                                                    <span class="text-muted ml-2">
                                                        | {{ $projectRow->company->name }}
                                                    </span>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>

                        @foreach($projectDocs as $category => $docs)

                            {{-- CATEGORY HEADER --}}
                            <tr>
                                <td colspan="10">
                                    <span class="badge badge-primary">
                                        Category
                                    </span>

                                    <strong class="ml-2">
                                        {{ ucwords(str_replace('_', ' ', $category)) }}
                                    </strong>
                                </td>
                            </tr>

                            @foreach($docs as $index => $doc)

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <strong>{{ $doc->document_name ?? '-' }}</strong>

                                        @if($doc->is_mandatory)
                                            <br>
                                            <small class="text-danger">Mandatory</small>
                                        @else
                                            <br>
                                            <small class="text-muted">Optional</small>
                                        @endif
                                    </td>

                                    <td>
                                        {{ ucwords(str_replace('_', ' ', $doc->category ?? '-')) }}
                                    </td>

                                    <td>
                                        @if($doc->status == 'verified')
                                            <span class="badge badge-success" style="display:inline-block;width:115px;text-align:center;">VERIFIED</span>
                                        @elseif($doc->status == 'uploaded')
                                            <span class="badge badge-warning" style="display:inline-block;width:115px;text-align:center;">UPLOADED</span>
                                        @elseif($doc->status == 'rejected')
                                            <span class="badge badge-danger" style="display:inline-block;width:115px;text-align:center;">REJECTED</span>
                                        @elseif($doc->status == 'not_required')
                                            <span class="badge badge-secondary" style="display:inline-block;width:115px;text-align:center;">NOT REQUIRED</span>
                                        @else
                                            <span class="badge badge-danger" style="display:inline-block;width:115px;text-align:center;">NOT UPLOADED</span>
                                        @endif

                                       
                                    </td>

                                  <td>
                                        @if($doc->file_url)
                                            <a href="{{ asset($doc->file_url) }}"
                                               target="_blank"
                                               class="badge badge-light-primary px-3 py-2">
                                                View
                                            </a>
                                    
                                            @if(PermissionHelper::hasPermission('Document Management', 'download_documents'))
                                                <a href="{{ asset($doc->file_url) }}"
                                                   download
                                                   class="badge badge-light-dark px-3 py-2 ml-1">
                                                    Download
                                                </a>
                                            @endif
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
                                        <span class="badge badge-info">
                                            v{{ $doc->version ?? 1 }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $doc->updated_at ? $doc->updated_at->format('d M Y h:i A') : '-' }}
                                    </td>

                                    <td class="text-nowrap">

                                        @php
                                            $isProjectLocked = in_array(
                                                $doc->project->status ?? null,
                                                ['completed', 'rejected']
                                            );
                                        @endphp

                                        @if(!$isProjectLocked)

                                        @if($doc->status === 'uploaded')

                                            @if(PermissionHelper::hasPermission('Document Management', 'verify_documents'))
                                                <button type="button"
                                                        class="btn btn-success btn-sm verify-btn"
                                                        data-id="{{ $doc->id }}">
                                                    Verify
                                                </button>
                                            @endif

                                            @if(PermissionHelper::hasPermission('Document Management', 'reject_documents'))
                                                <button type="button"
                                                        class="btn btn-warning btn-sm reject-btn"
                                                        data-id="{{ $doc->id }}">
                                                    Reject
                                                </button>
                                            @endif

                                        @endif

                                        @if($doc->status === 'rejected')

                                            @if(PermissionHelper::hasPermission('Document Management', 'reupload_documents'))
                                                <button type="button"
                                                        class="btn btn-secondary btn-sm reupload-btn"
                                                        data-id="{{ $doc->id }}">
                                                    Re-upload
                                                </button>
                                            @endif

                                        @endif
                                        

                                        @if(
                                            $doc->status === 'uploaded' &&
                                            PermissionHelper::hasPermission('Document Management', 'delete')
                                        )
                                            <form action="{{ route('admin.documents.delete', $doc->id) }}"
                                                  method="POST"
                                                  class="d-inline delete-form">

                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="btn btn-danger btn-sm delete-btn">
                                                    Reset
                                                </button>

                                            </form>
                                        @endif

                                        @else

                                        <span class="badge badge-secondary">
                                            <i class="fa fa-lock"></i> Project Locked
                                        </span>

                                    @endif

                                         @if(PermissionHelper::hasPermission('Document Management', 'view_history'))
                                        <button type="button"
                                        class="btn btn-info btn-sm history-btn"
                                        data-name="{{ $doc->document_name }}"
                                        data-version="v{{ $doc->version ?? 1 }}"
                                        data-status="{{ $doc->status }}"
                                        data-document-id="{{ $doc->id }}"
                                        data-uploaded-by="{{ $doc->uploadedBy->name ?? '-' }}"
                                        data-verified-by="{{ $doc->verifiedBy->name ?? '-' }}"
                                        data-updated="{{ $doc->updated_at ? $doc->updated_at->format('d M Y h:i A') : '-' }}"
                                        data-remarks="{{ $doc->rejection_reason ?? '-' }}">
                                    History
                                </button>
                                    @endif

                                    </td>

                                </tr>

                            @endforeach

                        @endforeach

                    @empty

                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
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

<!--////////////////////// Modal ////////////////////////////-->

@if(PermissionHelper::hasPermission('Document Management', 'view_history'))
<div class="modal fade"
     id="documentHistoryModal"
     tabindex="-1"
     aria-labelledby="documentHistoryModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h5 class="modal-title" id="documentHistoryModalLabel">
                        <i class="fa fa-history me-1"></i>
                        Document History
                    </h5>

                    <small class="text-muted" id="historyDocumentName"></small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">

                        <thead class="bg-light"> <tr> <th>Action</th> <th>Status</th> <th>Version</th> <th>Performed By</th> <th>Date & Time</th> <th>Reject reason</th> </tr> </thead>

                        <tbody id="historyRows">
                            <tr>
                                <td>
                                    <span class="badge badge-info" id="historyVersion"></span>
                                </td>

                                <td>
                                    <span id="historyStatus" class="badge"></span>
                                </td>
                                <td id="historyUploadedBy"></td>
                                <td id="historyVerifiedBy"></td>
                                <td id="historyUpdated"></td>
                                <td id="historyRemarks"></td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>

    </div>

</div>
@endif

@include('admin.documents.partials.reject-modal')
@include('admin.documents.partials.reupload-modal')

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to view documents.
    </div>
</div>

@endif

@endsection

@push('scripts')
<script>
    
    ////////////////// Modal ////////////////////////////

const documentHistories = @json($documentHistories);

function historyStatusBadge(status) {
    let badgeClass = 'badge-dark';
    let statusText = status ? status.replaceAll('_', ' ') : '-';

    statusText = statusText.replace(/\b\w/g, function (letter) {
        return letter.toUpperCase();
    });

    if (status === 'verified') {
        badgeClass = 'badge-success';
    } else if (status === 'uploaded') {
        badgeClass = 'badge-warning';
    } else if (status === 'rejected' || status === 'not_uploaded') {
        badgeClass = 'badge-danger';
    } else if (status === 'not_required') {
        badgeClass = 'badge-secondary';
    }

    return '<span class="badge ' + badgeClass + '">' + statusText + '</span>';
}

$(document).on('click', '.history-btn', function () {

    let documentId = String($(this).data('document-id'));
    let documentName = $(this).data('name');
    let histories = documentHistories[documentId] || '';

    $('#historyDocumentName').text(documentName);

    let rows = '';

    if (!histories || histories.length === 0) {
        rows = `
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No history found.
                </td>
            </tr>
        `;
    } else {
        histories.forEach(function (history) {
            rows += `
                <tr>
                    <td>${history.action ?? '-'}</td>
                    <td>${historyStatusBadge(history.status)}</td>
                    <td>${history.version !== '-' ? 'v' + history.version : '-'}</td>
                    <td>${history.performed_by ?? '-'}</td>
                    <td>${history.date ?? '-'}</td>
                    <td>${history.remarks ?? '-'}</td>
                </tr>
            `;
        });
    }

    $('#historyRows').html(rows);

    let modalElement = document.getElementById('documentHistoryModal');

    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    } else {
        $('#documentHistoryModal').modal('show');
    }
});


$(document).on('click', '.verify-btn', function () {

    let id = $(this).data('id');

    Swal.fire({
        title: 'Verify Document?',
        text: 'This document will be marked as verified.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Verify',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: '/admin/documents/' + id + '/verify',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (res) {
                    Swal.fire('Verified!', res.message ?? 'Document verified successfully.', 'success')
                        .then(() => location.reload());
                },
                error: function () {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                }
            });

        }

    });

});

$(document).on('click', '.reject-btn', function () {

    let id = $(this).data('id');

    $('#reject_id').val(id);
    $('#reject_reason').val('');

    $('#rejectModal').modal('show');

});

$('#submitReject').click(function () {

    let id = $('#reject_id').val();
    let reason = $('#reject_reason').val();

    if (!reason) {
        Swal.fire('Error', 'Rejection reason is required.', 'error');
        return;
    }

    $.ajax({
        url: '/admin/documents/' + id + '/reject',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            rejection_reason: reason
        },
        success: function (res) {
            $('#rejectModal').modal('hide');

            Swal.fire('Rejected!', res.message ?? 'Document rejected successfully.', 'success')
                .then(() => location.reload());
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong.', 'error');
        }
    });

});

$(document).on('click', '.reupload-btn', function () {

    let id = $(this).data('id');

    $('#reupload_id').val(id);
    $('#reupload_file').val('');

    $('#reuploadModal').modal('show');

});

$('#submitReupload').click(function () {

    let id = $('#reupload_id').val();
    let file = $('#reupload_file')[0].files[0];

    if (!file) {
        Swal.fire('Error', 'Please select a file.', 'error');
        return;
    }

    let formData = new FormData();

    formData.append('file', file);
    formData.append('_token', '{{ csrf_token() }}');

    $.ajax({
        url: '/admin/documents/' + id + '/reupload',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
            $('#reuploadModal').modal('hide');

            Swal.fire('Success', res.message ?? 'Document re-uploaded successfully.', 'success')
                .then(() => location.reload());
        },
        error: function () {
            Swal.fire('Error', 'Something went wrong.', 'error');
        }
    });

});

$(document).on('click', '.delete-btn', function () {

    let form = $(this).closest('form');
    let url = form.attr('action');
    let token = form.find('input[name="_token"]').val();

    Swal.fire({
        title: 'Reset Document?',
        text: 'This will reset the document status.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Reset',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: token,
                    _method: 'DELETE'
                },
                success: function (res) {
                    Swal.fire('Success!', res.message ?? 'Document reset successfully.', 'success')
                        .then(() => location.reload());
                },
                error: function () {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                }
            });

        }

    });

});
</script>
@endpush