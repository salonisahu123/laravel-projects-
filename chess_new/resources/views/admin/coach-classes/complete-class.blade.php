@php
  $isCoach = (Auth::user()->user_type ?? '') === 'coach';
@endphp
<body class="">
  <div class="wrapper">
    <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <style>
              .btn-attendance {
                background-color: #eff6ff !important;
                border: 1px solid #bfdbfe !important;
                color: #1d4ed8 !important;
                font-weight: 600 !important;
                font-size: 0.8rem !important;
                padding: 5px 14px !important;
                height: 32px !important;
                line-height: normal !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 6px !important;
                text-decoration: none !important;
                box-shadow: none !important;
                transform: none !important;
                transition: none !important;
                width: auto !important;
                white-space: nowrap !important;
              }
              .btn-attendance:hover,
              .btn-attendance:focus,
              .btn-attendance:active {
                background-color: #2563eb !important;
                border-color: #2563eb !important;
                color: #ffffff !important;
                box-shadow: none !important;
                transform: none !important;
                text-decoration: none !important;
              }
              .filter-container {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 14px 16px 8px 16px;
              }
              .filter-label {
                font-size: 0.72rem !important;
                font-weight: 700 !important;
                text-transform: uppercase !important;
                letter-spacing: 0.5px !important;
                color: #475569 !important;
                margin-bottom: 6px !important;
                display: block !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                height: 18px !important;
                line-height: 18px !important;
              }
              .filter-container .form-control {
                background-color: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 6px !important;
                font-size: 0.85rem !important;
                height: 38px !important;
                line-height: 38px !important;
                box-shadow: none !important;
                padding: 6px 10px !important;
                color: #1e293b !important;
                width: 100% !important;
              }
              .filter-container .form-control:focus {
                border-color: #3b82f6 !important;
                box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15) !important;
              }
              .search-wrapper {
                position: relative;
                width: 100%;
              }
              .search-wrapper .search-icon {
                position: absolute;
                left: 11px;
                top: 50%;
                transform: translateY(-50%);
                color: #64748b;
                font-size: 13px;
                pointer-events: none;
                z-index: 2;
              }
              .search-wrapper .form-control {
                padding-left: 32px !important;
              }
              .btn-filter-submit {
                background-color: #2563eb !important;
                border: 1px solid #2563eb !important;
                color: #ffffff !important;
                font-weight: 700 !important;
                font-size: 0.78rem !important;
                letter-spacing: 0.5px !important;
                text-transform: uppercase !important;
                height: 38px !important;
                padding: 0 12px !important;
                border-radius: 6px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                box-shadow: none !important;
                margin: 0 !important;
                white-space: nowrap !important;
                cursor: pointer !important;
              }
              .btn-filter-submit:hover {
                background-color: #1d4ed8 !important;
                border-color: #1d4ed8 !important;
                color: #ffffff !important;
              }
              .btn-filter-reset {
                background-color: #64748b !important;
                border: 1px solid #64748b !important;
                color: #ffffff !important;
                font-weight: 700 !important;
                font-size: 0.78rem !important;
                letter-spacing: 0.5px !important;
                text-transform: uppercase !important;
                height: 38px !important;
                padding: 0 12px !important;
                border-radius: 6px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                box-shadow: none !important;
                margin: 0 !important;
                text-decoration: none !important;
                white-space: nowrap !important;
                cursor: pointer !important;
              }
              .btn-filter-reset:hover {
                background-color: #475569 !important;
                border-color: #475569 !important;
                color: #ffffff !important;
                text-decoration: none !important;
              }
            </style>

            <div class="card main-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title mb-1">
                    <i class="fa fa-clipboard-check mr-2"></i>Completed Classes
                  </h4>
                  <p class="text-muted small mb-0">Record of finalized coaching sessions and attendance records</p>
                </div>
                <a href="{{ route('coach.scheduleClass') }}" class="btn btn-secondary btn-sm" style="border-radius: 20px; padding: 6px 14px; font-weight: 600;">
                  <i class="fa fa-arrow-left mr-1"></i> Back to Schedule
                </a>
              </div>

              <div class="card-body">

                @if(session('success'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
                @endif
                @if(session('error'))
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
                @endif

                <!-- Filter Box -->
                <div class="filter-container mb-4">
                  <form method="GET" action="{{ route('coach.completeClass') }}" id="completeClassFilterForm">
                    <div class="row align-items-end">

                      <!-- Search Input (Class, Batch or Keyword) -->
                      <div class="col-lg-3 col-md-6 col-12 mb-2">
                        <label class="filter-label">
                          <i class="fa fa-search text-primary mr-1"></i> Search Class / Batch
                        </label>
                        <div class="search-wrapper">
                          <i class="fa fa-search search-icon"></i>
                          <input type="text"
                                 name="search"
                                 id="liveSearchInput"
                                 class="form-control"
                                 placeholder="Search class or batch..."
                                 value="{{ request('search') }}">
                        </div>
                      </div>

                      <!-- Batch Filter -->
                      <div class="col-lg-2 col-md-6 col-12 mb-2">
                        <label class="filter-label">
                          <i class="fa fa-cube text-primary mr-1"></i> Batch
                        </label>
                        <select name="batch_id" id="batchSelect" class="form-control">
                          <option value="">All Batches</option>
                          @if(isset($batches))
                            @foreach($batches as $batch)
                              <option value="{{ $batch->id }}" data-name="{{ strtolower($batch->batch_name) }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->batch_name }}
                              </option>
                            @endforeach
                          @endif
                        </select>
                      </div>

                      <!-- From Date -->
                      <div class="col-lg-2 col-md-3 col-6 mb-2">
                        <label class="filter-label">
                          <i class="fa fa-calendar text-info mr-1"></i> From Date
                        </label>
                        <input type="date" name="from_date" class="form-control"
                               value="{{ request('from_date') }}">
                      </div>

                      <!-- To Date -->
                      <div class="col-lg-2 col-md-3 col-6 mb-2">
                        <label class="filter-label">
                          <i class="fa fa-calendar-check-o text-success mr-1"></i> To Date
                        </label>
                        <input type="date" name="to_date" class="form-control"
                               value="{{ request('to_date') }}">
                      </div>

                      <!-- Action Buttons -->
                      <div class="col-lg-3 col-md-12 col-12 mb-2">
                        <label class="filter-label d-none d-lg-block" style="visibility: hidden;">&nbsp;</label>
                        <div class="d-flex" style="gap: 8px;">
                          <button type="submit" class="btn btn-filter-submit flex-grow-1" title="Submit Filter">
                            <i class="fa fa-filter mr-1"></i> Filter
                          </button>
                          <a href="{{ route('coach.completeClass') }}" class="btn btn-filter-reset flex-grow-1 text-center" title="Reset All Filters">
                            <i class="fa fa-undo mr-1"></i> Reset
                          </a>
                        </div>
                      </div>

                    </div>
                  </form>
                </div>

                <!-- Active Filters & Dynamic Count Header -->
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 12px;">
                  <div>
                    @if(request('search') || request('batch_id') || request('from_date') || request('to_date'))
                      <span class="text-muted small mr-2 font-weight-bold">Active Filters:</span>
                      @if(request('search'))
                        <span class="badge badge-info mr-1 px-2 py-1"><i class="fa fa-search mr-1"></i> "{{ request('search') }}"</span>
                      @endif
                      @if(request('batch_id') && isset($batches))
                        @php
                          $activeBatchObj = $batches->firstWhere('id', request('batch_id'));
                        @endphp
                        @if($activeBatchObj)
                          <span class="badge badge-primary mr-1 px-2 py-1"><i class="fa fa-cube mr-1"></i> {{ $activeBatchObj->batch_name }}</span>
                        @endif
                      @endif
                      @if(request('from_date'))
                        <span class="badge badge-secondary mr-1 px-2 py-1">From: {{ request('from_date') }}</span>
                      @endif
                      @if(request('to_date'))
                        <span class="badge badge-secondary mr-1 px-2 py-1">To: {{ request('to_date') }}</span>
                      @endif
                      <a href="{{ route('coach.completeClass') }}" class="text-danger small ml-2 font-weight-bold"><i class="fa fa-times-circle mr-1"></i> Clear Filters</a>
                    @endif
                  </div>
                  <div>
                    <span class="badge badge-light text-muted border px-3 py-2" style="font-size: 0.82rem; font-weight: 600; border-radius: 6px;">
                      <i class="fa fa-check-circle text-success mr-1"></i> Total Completed: <strong class="text-dark" id="visibleRowCount">{{ $completedSchedules->count() }}</strong>
                    </span>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="table unified-table table-hover align-middle" id="completedClassTable">
                    <thead>
                      <tr>
                        <th style="width: 50px;">#</th>
                        <th>Class Name</th>
                        <th>Batch Name</th>
                        <th>Schedule Date</th>
                        <th>Schedule Time</th>
                        <th>Status</th>
                        <th>Completed At</th>
                        @if(!$isCoach)
                        <th style="text-align: center;">Recording</th>
                        @endif
                        <th style="width: 140px; text-align: center;">Attendance</th>
                      </tr>
                    </thead>

                    <tbody id="completedTableBody">
                      @forelse ($completedSchedules as $index => $schedule)
                        <tr class="class-row">
                          <td class="row-index text-muted">{{ $index + 1 }}</td>
                          <td class="cell-class-name"><strong class="text-dark">{{ $schedule->class_name ?? '—' }}</strong></td>
                          <td class="cell-batch-name"><span class="badge badge-info">{{ $schedule->batch_name ?? '—' }}</span></td>
                          <td class="cell-schedule-date">{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}</td>
                          <td class="cell-schedule-time">{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}</td>
                          <td class="cell-status">
                            <span class="badge badge-success">{{ ucfirst($schedule->status) }}</span>
                          </td>
                          <td class="cell-completed-at">{{ \Carbon\Carbon::parse($schedule->updated_at)->format('d M Y, h:i A') }}</td>
                          @if(!$isCoach)
                          <td style="text-align: center; white-space: nowrap;">
                            <div class="d-inline-flex flex-column align-items-center" style="gap: 4px;">
                              <div class="d-inline-flex align-items-center" style="gap: 4px;">
                                @if(!empty($schedule->zoom_recording_url))
                                  <a href="{{ route('recording.play', $schedule->id) }}" class="btn btn-sm btn-info" title="View Recording" style="border-radius: 6px;">
                                    <i class="fa fa-play-circle mr-1"></i> View
                                  </a>
                                @endif
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary btn-open-coach-upload"
                                        data-id="{{ $schedule->id }}"
                                        data-class-name="{{ $schedule->class_name ?? '—' }}"
                                        data-batch-name="{{ $schedule->batch_name ?? '—' }}"
                                        data-url="{{ str_starts_with($schedule->zoom_recording_url ?? '', 'http') ? $schedule->zoom_recording_url : '' }}"
                                        data-password="{{ $schedule->zoom_recording_password ?? '' }}"
                                        title="Upload Recording & Passcode (Personal Zoom ID)"
                                        style="border-radius: 6px;">
                                  <i class="fa fa-upload mr-1"></i> {{ !empty($schedule->zoom_recording_url) ? 'Update' : 'Upload' }}
                                </button>
                              </div>
                              @if(!empty($schedule->zoom_recording_password))
                                <span class="badge badge-warning text-dark" style="font-size: 10px;" title="Recording Passcode">
                                  <i class="fa fa-key mr-1"></i>{{ $schedule->zoom_recording_password }}
                                </span>
                              @endif
                            </div>
                          </td>
                          @endif
                          <td style="text-align: center;">
                            <a href="{{ route('schedule.attendance', $schedule->id) }}"
                               class="btn btn-attendance"
                               title="View Attendance">
                              <i class="fa fa-eye mr-1"></i> View Attendance
                            </a>
                          </td>
                        </tr>
                      @empty
                        <tr id="emptyInitialRow">
                          <td colspan="{{ $isCoach ? 8 : 9 }}" class="text-center text-muted py-4">
                            No completed classes recorded yet.
                          </td>
                        </tr>
                      @endforelse
                      <tr id="noSearchResultRow" style="display: none;">
                        <td colspan="{{ $isCoach ? 8 : 9 }}" class="text-center text-muted py-4">
                          <i class="fa fa-search mr-1 text-danger"></i> No matching completed classes found.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if(!$isCoach)
      <!-- Coach Recording Upload Modal (With Passcode for Personal Zoom ID) -->
      <div class="modal fade" id="coachUploadRecordingModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <form method="POST" id="coachUploadRecordingForm" enctype="multipart/form-data">
            @csrf
            <div class="modal-content" style="border-radius: 12px;">
              <div class="modal-header bg-primary text-white" style="border-radius: 12px 12px 0 0;">
                <h5 class="modal-title font-weight-bold mb-0 text-white">
                  <i class="fa fa-upload mr-2"></i>Upload Class Recording &amp; Passcode
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body p-4">
                <div class="p-2 mb-3 rounded border bg-light small">
                  <div><strong>Class:</strong> <span id="coach_rec_class_name" class="text-primary">—</span></div>
                  <div><strong>Batch:</strong> <span id="coach_rec_batch_name">—</span></div>
                </div>

                <div class="form-group mb-3">
                  <label class="font-weight-bold"><i class="fa fa-video-camera mr-1 text-success"></i> Option 1: Upload Video File (.mp4, .mkv, .webm)</label>
                  <input type="file" name="recording_file" id="coach_rec_file" class="form-control-file border p-2 rounded" accept="video/mp4,video/webm,video/mkv,video/quicktime,video/x-msvideo">
                </div>

                <div class="text-center my-2"><small class="text-muted font-weight-bold">— OR —</small></div>

                <div class="form-group mb-3">
                  <label class="font-weight-bold"><i class="fa fa-link mr-1 text-primary"></i> Option 2: Personal Zoom Cloud Recording Link</label>
                  <input type="url" name="zoom_recording_url" id="coach_rec_url" class="form-control" placeholder="https://us05web.zoom.us/rec/share/...">
                  <small class="form-text text-muted">Agar personal Zoom ID se class li hai, toh Zoom cloud recording share URL paste karein.</small>
                </div>

                <div class="form-group mb-0">
                  <label class="font-weight-bold"><i class="fa fa-key mr-1 text-warning"></i> Recording Passcode (Optional)</label>
                  <input type="text" name="zoom_recording_password" id="coach_rec_password" class="form-control" placeholder="e.g. Pass@123 (if required to watch recording)">
                </div>
              </div>
              <div class="modal-footer bg-light" style="border-radius: 0 0 12px 12px;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary font-weight-bold">
                  <i class="fa fa-save mr-1"></i> Save Recording
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
      @endif

      <x-admin-footer />
    </div>
  </div>

  <script>
    $(document).ready(function() {
      $(document).on('click', '.btn-open-coach-upload', function() {
        var id = $(this).data('id');
        var className = $(this).data('class-name') || '—';
        var batchName = $(this).data('batch-name') || '—';
        var recUrl = $(this).data('url') || '';
        var recPass = $(this).data('password') || '';

        $('#coach_rec_class_name').text(className);
        $('#coach_rec_batch_name').text(batchName);
        $('#coachUploadRecordingForm')[0].reset();
        $('#coach_rec_url').val(recUrl);
        $('#coach_rec_password').val(recPass);

        var actionUrl = "{{ route('admin.schedule.upload_recording', ['id' => ':id']) }}".replace(':id', id);
        $('#coachUploadRecordingForm').attr('action', actionUrl);
        $('#coachUploadRecordingModal').modal('show');
      });

      function applyLiveFilter() {
        var query = $('#liveSearchInput').val().toLowerCase().trim();
        var selectedBatchName = '';
        var selectedBatchVal = $('#batchSelect').val();

        if (selectedBatchVal !== '') {
          var opt = $('#batchSelect option:selected');
          selectedBatchName = (opt.data('name') || opt.text()).toLowerCase().trim();
        }

        var visibleCount = 0;

        $('#completedTableBody tr.class-row').each(function() {
          var className = $(this).find('.cell-class-name').text().toLowerCase();
          var batchName = $(this).find('.cell-batch-name').text().toLowerCase();
          var fullText  = $(this).text().toLowerCase();

          var matchesQuery = (query === '' || fullText.indexOf(query) > -1);
          var matchesBatch = (selectedBatchName === '' || batchName.indexOf(selectedBatchName) > -1);

          if (matchesQuery && matchesBatch) {
            $(this).show();
            visibleCount++;
            $(this).find('.row-index').text(visibleCount);
          } else {
            $(this).hide();
          }
        });

        $('#visibleRowCount').text(visibleCount);

        if (visibleCount === 0 && (query !== '' || selectedBatchName !== '')) {
          $('#noSearchResultRow').show();
        } else {
          $('#noSearchResultRow').hide();
        }
      }

      // Live search on typing or pasting
      $('#liveSearchInput').on('keyup input paste', function() {
        applyLiveFilter();
      });

      // Instant live filter if batch is selected
      $('#batchSelect').on('change', function() {
        applyLiveFilter();
      });

      // Initial filter pass if search input was already populated
      if ($('#liveSearchInput').val().trim() !== '') {
        applyLiveFilter();
      }
    });
  </script>
</body>
