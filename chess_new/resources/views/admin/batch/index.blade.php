<style>
  .day-selector {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .day-chip {
    position: relative;
    cursor: pointer;
    margin: 0;
  }

  .day-chip input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
  }

  .day-chip span {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    border: 1px solid #cbd5e0;
    background: #f8fafc;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    transition: all 0.15s ease-in-out;
    user-select: none;
  }

  .day-chip input:checked+span {
    background: var(--theme-btn-apply, #2563eb);
    border-color: var(--theme-btn-apply, #2563eb);
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
  }

  .day-chip:hover span {
    border-color: var(--theme-btn-apply, #2563eb);
    color: var(--theme-btn-apply, #2563eb);
  }

  .batch-sub-card {
    border: 1px solid #e2e8f0 !important;
    border-radius: 12px !important;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03) !important;
    overflow: hidden !important;
    background: #ffffff !important;
    margin-bottom: 0 !important;
  }

  .batch-sub-card .card-header {
    background: #ffffff !important;
    border-bottom: 1px solid #e2e8f0 !important;
    padding: 16px 20px !important;
  }

  .batch-sub-card .card-header h5 {
    color: #1e293b !important;
    font-size: 1.05rem !important;
    font-weight: 700 !important;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
  }

  .batch-table-scroll {
    max-height: 460px !important;
    overflow-y: auto !important;
    overflow-x: auto !important;
    scrollbar-width: thin !important;
    scrollbar-color: #94a3b8 #f1f5f9 !important;
    -ms-overflow-style: auto !important;
  }

  .batch-table-scroll::-webkit-scrollbar {
    width: 6px !important;
    height: 6px !important;
    display: block !important;
  }

  .batch-table-scroll::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 4px !important;
  }

  .batch-table-scroll::-webkit-scrollbar-thumb {
    background: #94a3b8 !important;
    border-radius: 4px !important;
  }

  .batch-table-scroll::-webkit-scrollbar-thumb:hover {
    background: #64748b !important;
  }

  .batch-table-scroll table thead th {
    position: sticky !important;
    top: 0 !important;
    z-index: 5 !important;
    background: #f8fafc !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
    vertical-align: middle !important;
    padding: 12px 14px !important;
  }

  .batch-table-scroll table tbody td {
    vertical-align: middle !important;
    padding: 12px 14px !important;
  }

  .badge-batch-pill {
    background-color: #e0f2fe !important;
    color: #0369a1 !important;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 5px 12px;
    border-radius: 6px;
    white-space: nowrap !important;
    display: inline-flex;
    align-items: center;
    border: 1px solid #bae6fd;
    line-height: 1.35;
  }
</style>

<body class="">
  <div class="wrapper ">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
      @php
      $isAdmin = Auth::user()->user_type == 'admin';
      $permission = Auth::user()->staffDetail?->role?->permission;
      @endphp
      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="main-card">
              <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom">
                <div>
                  <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;">
                    📦 Batches Management
                  </h4>
                  <p class="card-category text-muted mb-0" style="font-size: 0.85rem;">
                    Configure student cohorts, schedule days, timings and class automation
                  </p>
                </div>
              </div>
              <div class="card-body p-4">

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
                @endif

                <div class="row align-items-stretch" style="margin-left: -12px; margin-right: -12px;">
                  <!-- Left Side: Table with clean card border and scrollbar -->
                  <div class="col-lg-8 col-12 mb-4 mb-lg-0 d-flex flex-column" style="padding-left: 12px; padding-right: 12px;">
                    <div class="card batch-sub-card d-flex flex-column h-100">
                      <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>
                          <i class="fa fa-list text-primary mr-2"></i> All Batches
                        </h5>
                        <span class="badge badge-light border text-muted px-2 py-1 font-weight-bold" style="border-radius: 6px; font-size: 0.80rem;">
                          {{ count($batches) }} Batches
                        </span>
                      </div>
                      <div class="card-body p-0 d-flex flex-column flex-grow-1" style="min-height: 0;">
                        <div class="table-responsive batch-table-scroll m-0 flex-grow-1">
                          <table class="table unified-table align-middle m-0" style="width: 100%;">
                            <thead>
                              <tr>
                                <th style="width: 50px; text-align: center;">S.No</th>
                                <th style="min-width: 110px;">Batch Name</th>
                                <th style="white-space: nowrap;">Days</th>
                                <th style="white-space: nowrap; min-width: 160px;">Time</th>
                                <th class="text-center" style="width: 100px; white-space: nowrap;">Actions</th>
                              </tr>
                            </thead>
                            <tbody>
                              @if($isAdmin || $permission?->batch_view == 1 || $permission?->batch_view_all == 1)
                              @foreach($batches as $key => $batch)
                              @php
                                $dayOrder = ['Mon'=>1, 'Tue'=>2, 'Wed'=>3, 'Thu'=>4, 'Fri'=>5, 'Sat'=>6, 'Sun'=>7];
                                $daysList = $batch->schedules->pluck('day')->unique()->sortBy(function($day) use ($dayOrder) {
                                  return $dayOrder[$day] ?? 99;
                                })->implode(', ');
                              @endphp
                              <tr>
                                <td class="font-weight-bold text-muted text-center">{{ ++$key }}</td>
                                <td><strong class="text-dark">{{ $batch->batch_name }}</strong></td>
                                <td style="white-space: nowrap;">
                                  <span class="badge-batch-pill">
                                    {{ $daysList ?: 'No days set' }}
                                  </span>
                                </td>
                                <td style="white-space: nowrap;">
                                  @if($batch->schedules->first())
                                  <span class="badge badge-light border text-dark font-weight-bold px-2 py-1" style="border-radius: 6px; font-size: 0.8rem;">
                                    {{ \Carbon\Carbon::parse($batch->schedules->first()->start_time)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($batch->schedules->first()->end_time)->format('h:i A') }}
                                  </span>
                                  @else
                                  <span class="text-muted small">N/A</span>
                                  @endif
                                </td>
                                <td class="text-center" style="white-space: nowrap;">
                                  <div class="action-buttons-wrapper justify-content-center">
                                    @if($isAdmin || $permission?->batch_edit == 1)
                                    <button type="button" class="btn-action btn-action-edit editBatchBtn" data-id="{{ $batch->id }}" title="Edit Batch">
                                      <i class="fa fa-pencil"></i>
                                    </button>
                                    @endif
                                    @if($isAdmin || $permission?->batch_delete == 1)
                                    <form action="{{ route('batch.destroy', $batch->id) }}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Are you sure you want to delete this batch?')">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="btn-action btn-action-delete" title="Delete Batch">
                                        <i class="fa fa-trash"></i>
                                      </button>
                                    </form>
                                    @endif
                                  </div>
                                </td>
                              </tr>
                              @endforeach
                              @endif
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Right Side: Create Batch Form with matching aligned card -->
                  @if($isAdmin || $permission?->batch_add == 1)
                  <div class="col-lg-4 col-12 d-flex flex-column" style="padding-left: 12px; padding-right: 12px;">
                    <div class="card batch-sub-card d-flex flex-column h-100">
                      <div class="card-header">
                        <h5>
                          <i class="fa fa-plus-circle text-primary mr-2"></i> Create Batch
                        </h5>
                      </div>
                      <div class="card-body p-4 d-flex flex-column justify-content-between flex-grow-1">
                        <form action="{{ route('batch.store') }}" method="POST" class="d-flex flex-column h-100 justify-content-between m-0">
                          @csrf
                          <div>
                            <div class="mb-3">
                              <label for="batch_name" class="form-label font-weight-bold text-dark" style="font-size: 0.85rem;">Batch Name</label>
                              <input type="text" name="batch_name" id="batch_name" class="form-control" placeholder="e.g. Batch A" style="height: 40px; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 0.88rem;" required>
                            </div>

                            <div class="mb-3">
                              <label class="form-label d-block font-weight-bold text-dark" style="font-size: 0.85rem;">Days</label>
                              <div class="day-selector">
                                @foreach(['Mon'=>'Mon','Tue'=>'Tue','Wed'=>'Wed','Thu'=>'Thu','Fri'=>'Fri','Sat'=>'Sat','Sun'=>'Sun'] as $val => $label)
                                <label class="day-chip">
                                  <input type="checkbox" name="days[]" value="{{ $val }}">
                                  <span>{{ $label }}</span>
                                </label>
                                @endforeach
                              </div>
                            </div>

                            <div class="row">
                              <div class="col-6 mb-3">
                                <label for="start_time" class="form-label font-weight-bold text-dark" style="font-size: 0.85rem;">From</label>
                                <input type="time" name="start_time" id="start_time" class="form-control" style="height: 40px; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 0.88rem;" required>
                              </div>
                              <div class="col-6 mb-3">
                                <label for="end_time" class="form-label font-weight-bold text-dark" style="font-size: 0.85rem;">To</label>
                                <input type="time" name="end_time" id="end_time" class="form-control" style="height: 40px; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 0.88rem;" required>
                              </div>
                            </div>
                          </div>

                          <button type="submit" class="btn btn-primary w-100 mt-3" style="height: 42px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; background-color: var(--theme-btn-apply, #2563eb) !important; border: none; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);">
                            <i class="fa fa-plus mr-1"></i> Create Batch
                          </button>
                        </form>
                      </div>
                    </div>
                  </div>
                  @endif
                </div> <!-- /row -->

              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Batch Modal -->
      <!-- Edit Batch Modal -->
      <div class="modal fade" id="editBatchModal" tabindex="-1" aria-labelledby="editBatchModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editBatchModalLabel">Edit Batch</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editBatchForm" method="POST">
              @csrf
              <div class="modal-body">
                <div class="mb-3">
                  <label for="edit_batch_name" class="form-label font-weight-bold text-dark" style="font-size: 0.85rem;">Batch Name</label>
                  <input type="text" name="batch_name" id="edit_batch_name" class="form-control" style="height: 40px; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 0.88rem;" required>
                </div>

                <div class="mb-3">
                  <label class="form-label d-block font-weight-bold text-dark" style="font-size: 0.85rem;">Days</label>
                  <div class="day-selector" id="edit_days_wrapper">
                    @foreach(['Mon'=>'Mon','Tue'=>'Tue','Wed'=>'Wed','Thu'=>'Thu','Fri'=>'Fri','Sat'=>'Sat','Sun'=>'Sun'] as $val => $label)
                    <label class="day-chip">
                      <input type="checkbox" name="days[]" value="{{ $val }}" class="edit-day-checkbox">
                      <span>{{ $label }}</span>
                    </label>
                    @endforeach
                  </div>
                </div>

                <div class="row">
                  <div class="col-6 mb-3">
                    <label for="edit_start_time" class="form-label font-weight-bold text-dark" style="font-size: 0.85rem;">From</label>
                    <input type="time" name="start_time" id="edit_start_time" class="form-control" style="height: 40px; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 0.88rem;" required step="60">
                  </div>
                  <div class="col-6 mb-3">
                    <label for="edit_end_time" class="form-label font-weight-bold text-dark" style="font-size: 0.85rem;">To</label>
                    <input type="time" name="end_time" id="edit_end_time" class="form-control" style="height: 40px; border-radius: 8px; border: 1px solid #cbd5e0; font-size: 0.88rem;" required step="60">
                  </div>
                </div>
              </div>
              <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 12px 20px;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="height: 38px; border-radius: 8px; padding: 0 16px; font-weight: 600;">Close</button>
                <button type="submit" id="btnUpdateBatch" class="btn btn-primary" style="height: 38px; border-radius: 8px; padding: 0 18px; font-weight: 600; background-color: var(--theme-btn-apply, #2563eb) !important; border: none; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);">
                  <i class="fa fa-save mr-1"></i> Update Batch
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <x-admin-footer />
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(document).ready(function() {
      $(document).on('click', '.editBatchBtn', function() {
        var id = $(this).data('id');

        var editUrl = "{{ url('/admin/batch/edit') }}/" + id;
        var updateUrl = "{{ url('/admin/batch/update') }}/" + id;

        // Reset submit button state
        $('#btnUpdateBatch').prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Update Batch');

        $.ajax({
          url: editUrl,
          method: 'GET',
          success: function(data) {
            $('#edit_batch_name').val(data.batch_name);

            // pehle sab checkbox uncheck karo
            $('.edit-day-checkbox').prop('checked', false);

            // jo days already hain unko check karo
            var days = (data.schedules || []).map(function(s) {
              return s.day;
            });
            $('.edit-day-checkbox').each(function() {
              if (days.includes($(this).val())) {
                $(this).prop('checked', true);
              }
            });

            if (data.schedules && data.schedules.length > 0) {
              var sTime = data.schedules[0].start_time ? data.schedules[0].start_time.substring(0, 5) : '';
              var eTime = data.schedules[0].end_time ? data.schedules[0].end_time.substring(0, 5) : '';
              $('#edit_start_time').val(sTime);
              $('#edit_end_time').val(eTime);
            }

            $('#editBatchForm').attr('action', updateUrl);

            var editModalElement = document.getElementById('editBatchModal');
            var editModal = bootstrap.Modal.getOrCreateInstance(editModalElement);
            editModal.show();
          },
          error: function(xhr) {
            console.error("Error fetching batch data:", xhr);
            alert("Failed to fetch batch data for ID #" + id);
          }
        });
      });

      // Handle submit validation & visual feedback
      $('#editBatchForm').on('submit', function(e) {
        var checkedDays = $('.edit-day-checkbox:checked').length;
        if (checkedDays === 0) {
          e.preventDefault();
          alert('Please select at least one day for this batch.');
          return false;
        }

        var start = $('#edit_start_time').val();
        var end = $('#edit_end_time').val();
        if (start && end && start >= end) {
          e.preventDefault();
          alert('End time ("To") must be after Start time ("From").');
          return false;
        }

        $('#btnUpdateBatch').prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Updating & Rescheduling...');
      });
    });
  </script>
</body>