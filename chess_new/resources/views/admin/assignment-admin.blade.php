<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
      @php
    $isAdmin = Auth::user()->user_type == 'admin';
    $iscoach = Auth::user()->user_type == 'coach';
    $permission = Auth::user()->staffDetail?->role?->permission;
@endphp

      <style>
        /* Modern PDF Upload Box Styling */
        .pdf-upload-wrapper {
          position: relative;
          width: 100%;
        }
        .pdf-upload-wrapper input[type="file"] {
          display: none !important;
        }
        .custom-pdf-upload-box {
          display: flex;
          align-items: center;
          background: #ffffff;
          border: 1px solid #cbd5e1;
          border-radius: 8px;
          padding: 6px 12px;
          cursor: pointer;
          transition: all 0.2s ease;
          min-height: 40px;
          width: 100%;
          user-select: none;
        }
        .custom-pdf-upload-box:hover {
          border-color: #3b82f6;
          background: #f8fafc;
          box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .pdf-btn-browse {
          background: #eff6ff;
          color: #2563eb;
          border: 1px solid #bfdbfe;
          border-radius: 6px;
          padding: 4px 12px;
          font-weight: 600;
          font-size: 0.82rem;
          white-space: nowrap;
          display: inline-flex;
          align-items: center;
          margin-right: 10px;
          flex-shrink: 0;
          transition: all 0.2s ease;
        }
        .custom-pdf-upload-box:hover .pdf-btn-browse {
          background: #2563eb;
          color: #ffffff;
          border-color: #2563eb;
        }
        .pdf-filename-display {
          font-size: 0.84rem;
          color: #64748b;
          white-space: nowrap;
          overflow: hidden;
          text-overflow: ellipsis;
          flex: 1;
        }
        .custom-pdf-upload-box.has-file {
          border-color: #10b981 !important;
          background: #f0fdf4 !important;
        }
        .custom-pdf-upload-box.has-file .pdf-btn-browse {
          background: #10b981 !important;
          color: #ffffff !important;
          border-color: #10b981 !important;
        }
        .custom-pdf-upload-box.has-file .pdf-filename-display {
          color: #065f46 !important;
          font-weight: 600 !important;
        }
      </style>

      <div class="content">
        <div class="row">
          <div class="col-md-12">

            <div class="card main-card">
              <div class="card-header">
                <h4 class="card-title mb-1">
                  <i class="fa fa-tasks mr-2"></i>Assignments Management
                </h4>
                <p class="text-muted small mb-0">Create, assign, and manage student homework and assignments</p>
              </div>
            
              <div class="card-body">
@if($isAdmin || $permission?->assignment_add == 1 || $iscoach)
  <!-- ✅ Assignment Form -->
  <div class="filter-container mb-4">
    <h5 class="font-weight-bold text-dark mb-3">
      <i class="fa fa-plus-circle text-success mr-1"></i> Add New Assignment
    </h5>
    <form action="{{ route('assignment.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row">

        <!-- Assignment Name -->
        <div class="form-group col-md-4 mb-2">
          <label for="assignment_name" class="font-weight-bold small">Assignment Name <span class="text-danger">*</span></label>
          <input type="text" name="assignment_name" id="assignment_name" class="form-control" placeholder="Enter assignment title" required>
        </div>

        <!-- Select Batch -->
        <div class="form-group col-md-4 mb-2">
          <label for="batch_id" class="font-weight-bold small">Select Batch <span class="text-danger">*</span></label>
          <select name="batch_id" id="batch_id" class="form-control" required>
            <option value="">-- Select Batch --</option>
            @foreach($batches as $batch)
              <option value="{{ $batch->id }}">{{ $batch->batch_name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Select Date -->
        <div class="form-group col-md-2 mb-2">
          <label for="assignment_date" class="font-weight-bold small">Date <span class="text-danger">*</span></label>
          <input type="date" name="assignment_date" id="assignment_date" class="form-control" required>
        </div>

        <!-- Select Time -->
        <div class="form-group col-md-2 mb-2">
          <label for="assignment_time" class="font-weight-bold small">Time <span class="text-danger">*</span></label>
          <input type="time" name="assignment_time" id="assignment_time" class="form-control" required>
        </div>

        <!-- Assignment Link -->
        <div class="form-group col-md-6 mb-2">
          <label for="assignment_link" class="font-weight-bold small">Assignment Link (Optional)</label>
          <input type="text" name="assignment_link" id="assignment_link" class="form-control" placeholder="https://...">
        </div>

        <!-- Assignment PDF Upload Box -->
        <div class="form-group col-md-6 mb-2">
          <label class="font-weight-bold small text-dark mb-1 d-block">
            Assignment PDF <span class="text-muted font-weight-normal">(Optional)</span>
          </label>
          <div class="pdf-upload-wrapper">
            <div class="custom-pdf-upload-box" id="pdf_upload_box" onclick="document.getElementById('assignment_pdf').click();" title="Click to browse and upload PDF">
              <span class="pdf-btn-browse">
                <i class="fa fa-folder-open mr-1"></i> Choose PDF
              </span>
              <span class="pdf-filename-display" id="pdf_file_label">
                <i class="fa fa-cloud-upload text-muted mr-1"></i> Click here to browse & upload PDF
              </span>
              <button type="button" class="btn btn-sm btn-link text-danger p-0 ml-2" id="pdf_clear_btn" style="display: none;" onclick="clearSelectedPdf(event);" title="Remove selected file">
                <i class="fa fa-times-circle" style="font-size: 1.15rem;"></i>
              </button>
            </div>
            <input type="file" name="assignment_pdf" id="assignment_pdf" accept="application/pdf" style="display: none !important;" onchange="handlePdfSelected(this);">
          </div>
        </div>

      </div>

      <div class="mt-2">
        <button type="submit" class="btn btn-unified-add">
          <i class="fa fa-save mr-1"></i> Submit Assignment
        </button>
      </div>
    </form>
  </div>
  @endif

  <!-- ✅ Assignment Table -->
  <div class="table-responsive mt-3">
    <table class="table unified-table table-hover align-middle">
      <thead>
        <tr>
          <th style="width: 50px;">#</th>
          <th>Assignment Name</th>
          <th>Batch</th>
          <th>Link</th>
          <th>PDF Document</th>
          <th>Date</th>
          <th>Time</th>
       @if(
    $isAdmin ||
    $iscoach ||
    $permission?->assignment_delete == 1
)
          <th style="width: 100px; text-align: center;">Action</th>
@endif
        </tr>
      </thead>

      <tbody>
        @forelse ($assignments as $index => $assignment)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong class="text-dark">{{ $assignment->assignment_name ?? '—' }}</strong></td>
            <td><span class="badge badge-info">{{ $assignment->batch_name ?? '—' }}</span></td>
            <td>
              @if($assignment->assignment_link)
                <a href="{{ $assignment->assignment_link }}" target="_blank" class="text-primary font-weight-bold text-decoration-none">
                  <i class="fa fa-external-link-alt mr-1"></i> Open Link
                </a>
              @else
                <span class="text-muted small">—</span>
              @endif
            </td>
            <td>
              @if($assignment->assignment_pdf)
                <a href="{{ asset('assets/assignments/' . $assignment->assignment_pdf) }}" 
                   target="_blank" class="text-danger font-weight-bold text-decoration-none">
                   <i class="fa fa-file-pdf mr-1"></i> View PDF
                </a>
              @else
                <span class="text-muted small">—</span>
              @endif
            </td>
            <td>{{ \Carbon\Carbon::parse($assignment->assignment_date)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($assignment->assignment_time)->format('h:i A') }}</td>
             @if(
    $isAdmin ||
    $iscoach ||
    $permission?->assignment_delete == 1
)
            <td style="text-align: center;">
    @if(
    $isAdmin ||
    ($permission?->assignment_delete == 1 || auth()->id() == $assignment->user_id)
)
              <form action="{{ route('assignment.destroy', $assignment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this Assignment?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-action action-delete" title="Delete Assignment">
                  <i class="fa fa-trash"></i>
                </button>
              </form>
              @endif
            </td>
            @endif
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center text-muted py-4">No assignments scheduled yet</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

            </div>

          </div>
        </div>
      </div>

      <x-admin-footer />
    </div>
  </div>

  <script>
    function handlePdfSelected(input) {
      const label = document.getElementById('pdf_file_label');
      const clearBtn = document.getElementById('pdf_clear_btn');
      const box = document.getElementById('pdf_upload_box');
      if (input.files && input.files[0]) {
        const file = input.files[0];
        const fileSize = (file.size / 1024 / 1024).toFixed(2);
        label.innerHTML = '<i class="fa fa-file-pdf text-danger mr-1"></i> ' + file.name + ' <span class="text-muted font-weight-normal small">(' + fileSize + ' MB)</span>';
        clearBtn.style.display = 'inline-block';
        box.classList.add('has-file');
      } else {
        clearSelectedPdf(null);
      }
    }

    function clearSelectedPdf(event) {
      if (event) {
        event.stopPropagation();
        event.preventDefault();
      }
      const input = document.getElementById('assignment_pdf');
      const label = document.getElementById('pdf_file_label');
      const clearBtn = document.getElementById('pdf_clear_btn');
      const box = document.getElementById('pdf_upload_box');
      input.value = '';
      label.innerHTML = '<i class="fa fa-cloud-upload text-muted mr-1"></i> Click here to browse & upload PDF';
      clearBtn.style.display = 'none';
      box.classList.remove('has-file');
    }
  </script>
</body>
