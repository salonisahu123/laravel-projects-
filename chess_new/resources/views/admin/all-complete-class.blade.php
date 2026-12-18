<body class="">
  <div class="wrapper">
    <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
@php
    $isAdmin = Auth::user()->user_type == 'admin';
    $isCoach = Auth::user()->user_type == 'coach';
    $permission = Auth::user()->staffDetail?->role?->permission;
@endphp
      <div class="content">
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
        <div class="row">
          <div class="col-md-12">
            <div class="card main-card">
              <div class="card-header">
                <h4 class="card-title mb-1">
                  <i class="fa fa-check-circle mr-2"></i>All Completed Classes
                </h4>
                <p class="text-muted small mb-0">Review past completed class sessions and recording links</p>
              </div>


              <div class="card-body">
                <div class="filter-container mb-4">
                  <form method="GET">
                    <div class="row align-items-end">

                      <div class="col-md-3 mb-2">
                        <label class="font-weight-bold small">Select Month</label>
                        <input type="month" name="month" class="form-control"
                               value="{{ request('month') }}">
                      </div>

                      @if($isAdmin)
                      <div class="col-md-3 mb-2">
                        <label class="font-weight-bold small">Select Batch</label>
                        <select name="batch_id" class="form-control">
                          <option value="">-- All Batches --</option>
                          @if(isset($allBatches))
                              @foreach($allBatches as $batch)
                                  <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->batch_name }}</option>
                              @endforeach
                          @endif
                        </select>
                      </div>

                      <div class="col-md-3 mb-2">
                        <label class="font-weight-bold small">Select Coach</label>
                        <select name="coach_id" class="form-control">
                          <option value="">-- All Coaches --</option>
                          @if(isset($allCoaches))
                              @foreach($allCoaches as $coach)
                                  <option value="{{ $coach->user_id }}" {{ request('coach_id') == $coach->user_id ? 'selected' : '' }}>{{ $coach->full_name ?? ($coach->user ? $coach->user->name : 'Coach') }}</option>
                              @endforeach
                          @endif
                        </select>
                      </div>
                      @endif

                      <div class="col-md-3 mb-2">
                        <label class="d-none d-md-block" style="visibility: hidden;">&nbsp;</label>
                        <div class="d-flex" style="gap: 10px;">
                          <button type="submit" class="btn btn-apply-filter flex-grow-1" style="margin: 0 !important;">
                            <i class="fa fa-filter mr-1"></i> Filter
                          </button>
                          <a href="{{ url('admin/completed-classes') }}" class="btn btn-reset-filter flex-grow-1 text-center" style="margin: 0 0 0 10px !important;">
                            <i class="fa fa-undo mr-1"></i> Reset
                          </a>
                        </div>
                      </div>

                    </div>
                  </form>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="font-weight-bold small">Quick Filter</label>
                        <input type="text"
                               id="classSearch"
                               class="form-control"
                               placeholder="Search coach, class, batch...">
                    </div>
                </div>

                <div class="table-responsive">

                <table class="table unified-table table-hover align-middle" id="completedClassTable">

                    <thead>

                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Coach Name</th>
                            <th>Class Name</th>
                            <th>Batch Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Recording</th>

                            @if($isAdmin || $isCoach ||$permission?->completed_class_delete == 1)
                                <th style="width: 100px; text-align: center;">Action</th>
                            @endif

                        </tr>

                    </thead>

    <tbody class="text-center">

    @forelse($completedSchedules as $index => $schedule)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                <strong>
                    {{ $schedule->name ?? '-' }}
                </strong>
            </td>

            <td>
                <span class="badge badge-info">
                    {{ $schedule->class_name ?? '-' }}
                </span>
            </td>

            <td>
                {{ $schedule->batch_name ?? '-' }}
            </td>

            <td>
                {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}
            </td>

            <td>
                {{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}
            </td>

            <td>
                <span class="badge badge-success">
                    ✓ Completed
                </span>
            </td>

            <td>
                @if(!$isCoach && !empty($schedule->zoom_recording_url))
                    <a href="{{ route('recording.play', $schedule->id) }}" class="btn btn-sm btn-info" title="View Recording">
                        <i class="fa fa-eye"></i> View
                    </a>
                    @if(!empty($schedule->zoom_recording_password) && (Auth::user()->user_type !== 'student' || !empty($schedule->is_manual_recording_password)))
                        <div class="mt-1">
                            <span class="badge badge-warning text-dark" style="font-size: 10px;" title="Recording Passcode">
                                <i class="fa fa-key mr-1"></i>{{ $schedule->zoom_recording_password }}
                            </span>
                        </div>
                    @endif
                @else
                    <span class="text-muted"><small>N/A</small></span>
                @endif
                
                @if($isAdmin)
                <button type="button" class="btn btn-sm btn-outline-primary ml-1"
                        data-toggle="modal"
                        data-target="#uploadRecModal{{ $schedule->id }}"
                        title="Upload Recording & Passcode">
                    <i class="fa fa-upload"></i>
                </button>

                <!-- Manual Upload Modal -->
                <div class="modal fade" id="uploadRecModal{{ $schedule->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <form action="{{ route('admin.schedule.upload_recording', $schedule->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-content text-dark text-left">
                          <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title"><i class="fa fa-upload mr-2"></i>Upload Recording &amp; Passcode</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <p class="mb-3">Class: <strong>{{ $schedule->class_name }}</strong><br>
                            Batch: <strong>{{ $schedule->batch_name ?? 'N/A' }}</strong></p>

                            <div class="form-group">
                                <label class="font-weight-bold"><i class="fa fa-video-camera mr-1 text-success"></i>Upload Video File <small class="text-muted">(Optional: .mp4, .webm, .mkv)</small></label>
                                <input type="file"
                                       name="recording_file"
                                       class="form-control-file border p-2 rounded"
                                       accept="video/mp4,video/webm,video/mkv,video/quicktime,video/x-msvideo">
                            </div>

                            <div class="text-center my-2"><small class="text-muted font-weight-bold">— OR —</small></div>

                            <div class="form-group">
                                <label class="font-weight-bold"><i class="fa fa-link mr-1 text-primary"></i>Recording URL <small class="text-muted">(Zoom Share Link, Drive, YouTube etc.)</small></label>
                                <input type="url"
                                       name="zoom_recording_url"
                                       class="form-control"
                                       value="{{ str_starts_with($schedule->zoom_recording_url ?? '', 'http') ? $schedule->zoom_recording_url : '' }}"
                                       placeholder="https://us05web.zoom.us/rec/share/...">
                                <small class="text-muted mt-1 d-block">Paste personal/cloud Zoom recording link here (leave blank if uploading file above).</small>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold"><i class="fa fa-key mr-1 text-warning"></i>Recording Passcode <small class="text-muted">(Optional)</small></label>
                                <input type="text"
                                       name="zoom_recording_password"
                                       class="form-control"
                                       value="{{ $schedule->zoom_recording_password ?? '' }}"
                                       placeholder="e.g. Pass@123 (if required by Zoom)">
                            </div>

                            @if($isAdmin)
                            <div class="form-check mt-3 p-2 border rounded" style="background:#fff8f0;">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="apply_to_batch"
                                       value="1"
                                       id="applyBatch{{ $schedule->id }}">
                                <label class="form-check-label font-weight-bold" for="applyBatch{{ $schedule->id }}">
                                    <i class="fa fa-users mr-1 text-warning"></i>Apply to ALL completed classes in this batch
                                </label>
                                <div><small class="text-muted">If checked, this recording &amp; passcode will be applied to <strong>all</strong> completed classes in "{{ $schedule->batch_name ?? 'this batch' }}".</small></div>
                            </div>
                            @endif
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save mr-1"></i>Save Recording</button>
                          </div>
                        </div>
                    </form>
                  </div>
                </div>
                @endif
            </td>         @if($isAdmin || $isCoach || $permission?->completed_class_delete == 1)

            <td style="text-align: center;">

                <form action="{{ route('admin.completed.class.delete',$schedule->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-action action-delete"
                            title="Delete Record">

                        <i class="fa fa-trash"></i>

                    </button>

                </form>

            </td>

            @endif

        </tr>

    @empty

        <tr>

            <td colspan="9" class="text-muted text-center py-4">
                No completed classes found.
            </td>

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
<script>

document.getElementById('classSearch').addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    document.querySelectorAll('#completedClassTable tbody tr').forEach(function(row){

        row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

</script>
      <x-admin-footer />
    </div>
  </div>
</body>
