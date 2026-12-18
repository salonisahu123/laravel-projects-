<body class="">
  <div class="wrapper ">
    <x-admin-sidebar />
@php
$permission = Auth::user()->staffDetail?->role?->permission;
@endphp
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card main-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-1">
                    <i class="fa fa-video mr-2"></i>Request Class Recordings
                  </h4>
                  <p class="text-muted small mb-0">Manage and fulfill student requests for class session recordings</p>
                </div>
              </div>

              <div class="card-body">
                @if(session('success'))
                  <div class="alert alert-success">
                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                  </div>
                @endif

                @if(session('error'))
                  <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle mr-1"></i> {{ session('error') }}
                  </div>
                @endif 
                
                <div class="filter-container mb-4">
                  <div class="row">
                    <div class="col-md-4">
                      <label class="font-weight-bold small">Search Recordings</label>
                      <input type="text"
                             id="recordingSearch"
                             class="form-control"
                             placeholder="Search Student, Class, Status...">
                    </div>
                  </div>
                </div>

                <div class="table-responsive">
                 <table class="table unified-table table-hover">
                   <thead>
                      <tr>
                        <th style="width: 50px;">#</th>
                        <th>Student Name</th>
                        <th>Class / Schedule</th>
                        <th>Reason</th>
                        <th style="text-align: center;">Status</th>
                        <th>Requested At</th>
                        <th>Pass Code</th>
                        <th style="width: 140px; text-align: center;">Action</th>
                      </tr>
                    </thead>

                    <tbody class="text-center">
                      @forelse ($recordings as $index => $record)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $record->name }}</td>
                          <td>
                            <strong>{{ $record->class_name ?? '—' }}</strong><br>
                            <small class="text-muted">
                              {{ \Carbon\Carbon::parse($record->schedule_date)->format('d M Y') }}
                              {{ \Carbon\Carbon::parse($record->schedule_time)->format('h:i A') }}
                            </small>
                          </td>
                          <td>{{ $record->reason ?? '—' }}</td>
                          <td style="text-align: center;">
                            @if($record->status=='pending')
                              <span class="badge badge-pending">Pending</span>
                            @elseif($record->status=='approved')
                              <span class="badge badge-approved">Approved</span>
                            @elseif($record->status=='uploaded')
                              <span class="badge badge-active">Uploaded</span>
                            @else
                              <span class="badge badge-disapproved">Rejected</span>
                            @endif
                          </td>
                          <td>{{ \Carbon\Carbon::parse($record->created_at)->format('d M Y, h:i A') }}</td>
                          <td><span class="font-weight-bold text-dark">{{ $record->passcode ?? '—' }}</span></td>
                          <td style="text-align: center;">
                            <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px;">
                              @if($record->status === 'pending')
                                @if(Auth::user()->user_type == 'admin' || $permission?->request_class_update_status)
                                <form action="{{ route('admin.recording.updateStatus', $record->id) }}" method="POST" class="d-inline">
                                  @csrf
                                  @method('PUT')
                                  <input type="hidden" name="status" value="approved">
                                  <button type="submit" class="btn btn-action" style="background: var(--theme-btn-add); color: white;" title="Approve Request">
                                    <i class="fa fa-check"></i>
                                  </button>
                                </form>
                                <form action="{{ route('admin.recording.updateStatus', $record->id) }}" method="POST" class="d-inline">
                                  @csrf
                                  @method('PUT')
                                  <input type="hidden" name="status" value="rejected">
                                  <button type="submit" class="btn btn-action action-delete" title="Reject Request">
                                    <i class="fa fa-times"></i>
                                  </button>
                                </form>
                                @endif
                              @elseif($record->status === 'approved')
                                @if(Auth::user()->user_type == 'admin')
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal" data-id="{{ $record->id }}" data-class="{{ $record->class_name }}">
                                  <i class="fa fa-upload mr-1"></i> Upload
                                </button>
                                @else
                                <span class="badge badge-info">Waiting for Upload</span>
                                @endif
                              @elseif($record->status === 'uploaded')
                                <a href="{{ $record->recording_path }}" target="_blank" class="btn btn-action action-view" title="View Recording">
                                  <i class="fa fa-play"></i>
                                </a>
                              @endif

                              @if(Auth::user()->user_type == 'admin' || $permission?->request_class_delete)
                              <form action="{{ route('admin.recording.destroy', $record->id) }}" method="POST" class="d-inline deleteForm">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-action action-delete deleteBtn" title="Delete Request">
                                  <i class="fa fa-trash"></i>
                                </button>
                              </form>
                              @endif
                            </div>
                          </td>

                        </tr>
                      @empty
                        <tr>
                          <td colspan="6" class="text-muted text-center">No recording requests found.</td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <!-- ✅ Upload Modal -->
              <!-- ✅ Upload Recording Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <form id="uploadForm" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="uploadModalLabel">Add Recording Link</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <p class="mb-3 text-muted">
            Add recording link for:
            <strong id="className" class="text-dark"></strong>
          </p>

          <div class="form-group mb-3">
            <label for="recording_file" class="form-label">Recording Link (YouTube, Drive, etc.)</label>
            <input 
              type="url" 
              name="recording_file" 
              id="recording_file" 
              class="form-control" 
              placeholder="https://example.com/your-recording-link" 
              required
            >
          </div>
          <div class="form-group mb-3">
            <label for="recording_file" class="form-label">Pass Code (Optional)</label>
            <input 
              type="text" 
              name="passcode" 
              id="passcode" 
              class="form-control" 
              placeholder="Enter Passcode (if any)" 
            >
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-link-45deg"></i> Save Link
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

              </div>
            </div>
          </div>
        </div>
      </div>
      <x-admin-footer />
    </div>
  </div>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS (with Popper for modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  document.querySelectorAll('.deleteBtn').forEach(button => {
    button.addEventListener('click', function (e) {
      let form = this.closest('form');

      Swal.fire({
        title: "Are you sure?",
        text: "This recording request will be permanently deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, delete it!"
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });
</script>

  <!-- ✅ Script -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const uploadModal = document.getElementById('uploadModal');

    uploadModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget; // Button that triggered the modal
      const recordingId = button.getAttribute('data-id');
      const className = button.getAttribute('data-class');

      // ✅ Correct form action (matches your route)
      const form = uploadModal.querySelector('#uploadForm');
      form.action = `/admin/recording/${recordingId}/upload`;

      // ✅ Update modal title/class info
      uploadModal.querySelector('#className').textContent = className;
    });
  });
</script>
<script>

document.getElementById('recordingSearch')
.addEventListener('keyup', function(){

    let value=this.value.toLowerCase();

    document.querySelectorAll('tbody tr')
    .forEach(function(row){

        row.style.display=
            row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

</script>


</body>
