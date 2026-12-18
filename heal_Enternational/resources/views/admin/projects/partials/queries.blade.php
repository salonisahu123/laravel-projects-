@php
    $isProjectLocked = in_array($project->status, ['completed', 'rejected']);
@endphp

<div class="tab-pane fade" id="queries">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Project Queries
            </h5>

            @if(
                    \App\Helpers\PermissionHelper::hasPermission('Query Management', 'add') &&
                    !$isProjectLocked
                )
                <button type="button"
                        class="btn btn-dark btn-sm"
                        id="raise-query-btn">
                    <i class="fa fa-plus"></i>
                    Raise Query
                </button>
            @endif

        </div>

        <div class="card-body">

            @if($queries->count())

                <div class="table-responsive">

                    <table class="table table-bordered mb-0">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Raised Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($queries as $key => $query)

                                <tr>

                                    <td>{{ $key + 1 }}</td>

                                    <td>
                                        {{ $query->query_title }}
                                    </td>

                                    <td>

                                        @if($query->status === 'open')

                                            <span class="badge badge-danger">
                                                Open
                                            </span>

                                        @elseif($query->status === 'client_response_received')

                                            <span class="badge badge-info">
                                                Client Response Received
                                            </span>

                                        @elseif($query->status === 'response_in_progress')

                                            <span class="badge badge-warning">
                                                Response In Progress
                                            </span>

                                        @elseif($query->status === 'submitted')

                                            <span class="badge badge-success">
                                                Submitted to Portal
                                            </span>

                                        @elseif($query->status === 'closed')

                                            <span class="badge badge-dark">
                                                Closed
                                            </span>

                                        @else

                                            <span class="badge badge-secondary">
                                                {{ ucwords(str_replace('_', ' ', $query->status)) }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        {{ $query->raised_at
                                            ? \Carbon\Carbon::parse($query->raised_at)->format('d M Y h:i A')
                                            : '-' }}
                                    </td>

                                    <td>

                                        @if(
                                            \App\Helpers\PermissionHelper::hasPermission('Query Management', 'view_all') ||
                                            \App\Helpers\PermissionHelper::hasPermission('Query Management', 'view_own')
                                        )
                                            <a href="{{ route('admin.projects.queries.view', $query->id) }}"
                                               class="btn btn-info btn-sm">
                                                View
                                            </a>
                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5 text-muted">
                    <i class="fa fa-question-circle fa-2x mb-2"></i>
                    <br>
                    No Queries Raised
                </div>

            @endif

        </div>

    </div>

</div>

{{-- RAISE QUERY MODAL --}}
@if(
    \App\Helpers\PermissionHelper::hasPermission('Query Management', 'add') &&
    !$isProjectLocked
)

<div class="modal fade" id="queryModal" tabindex="-1">

    <div class="modal-dialog">

        <form action="{{ route('admin.projects.queries.store', $project->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="modal-content">

                <div class="modal-header d-flex justify-content-between align-items-center">

                    <h5 class="modal-title mb-0">
                        Raise Authority Query
                    </h5>

                    <button type="button"
                            class="close"
                            id="closeQueryModal"
                            style="outline:none;border:none;background:none;font-size:30px;">
                        <span>&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label class="fw-bold">
                            Query Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="query_title"
                               class="form-control"
                               placeholder="Enter authority query title"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="fw-bold">
                            Query Details <span class="text-danger">*</span>
                        </label>

                        <textarea name="query_text"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Enter complete query raised by authority"
                                  required></textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label class="fw-bold">
                            Authority Query Attachment
                        </label>

                        <input type="file"
                               name="query_attachment"
                               class="form-control">

                        <small class="text-muted">
                            Upload authority query letter, PDF, drawing, or supporting document.
                        </small>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-light border"
                            id="cancelQueryModal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-dark">
                        <i class="fa fa-paper-plane"></i>
                        Submit Query
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endif

@push('scripts')
<script>
$(document).on('click', '#raise-query-btn', function () {
    $('#queryModal').modal('show');
});

$(document).on('click', '#closeQueryModal, #cancelQueryModal', function () {
    $('#queryModal').modal('hide');
});
</script>
@endpush