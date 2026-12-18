<style>
.main-card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    background: #ffffff;
    margin-bottom: 25px;
}
.create-student-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
    gap: 15px !important;
}
@media (max-width: 767px) {
    .create-student-header {
        flex-wrap: wrap !important;
    }
}
</style>
<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-md-10 mx-auto">
            <div class="card main-card">
              <div class="card-header bg-white py-3 border-bottom create-student-header">
                <div style="min-width: 0; flex: 1 1 auto;">
                  <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;"><i class="fa fa-user-plus mr-2 text-primary"></i>Add New Student</h4>
                  <p class="text-muted small mb-0">Fill in the student details to register a new account</p>
                </div>
                <div class="flex-shrink-0" style="margin-left: auto;">
                  <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm" style="border-radius: 20px; padding: 6px 14px; font-weight: 600; white-space: nowrap;">
                    <i class="fa fa-arrow-left mr-1"></i> Back to List
                  </a>
                </div>
              </div>

              <div class="card-body">
                @if (session('success'))
                  <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('students.store') }}">
                  @csrf

                  <div class="row">
                    <!-- Full Name -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Full Name <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter full name"
                               required
                               value="{{ old('name') }}">
                      </div>
                    </div>

                    <!-- Parent Name -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Parent Name <span class="text-danger">*</span></label>
                        <input type="text"
                               name="parent_name"
                               class="form-control"
                               placeholder="Enter parent name"
                               required
                               value="{{ old('parent_name') }}">
                      </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date"
                               name="dob"
                               class="form-control"
                               required
                               value="{{ old('dob') }}">
                      </div>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Phone Number <span class="text-danger">*</span></label>
                        <input type="text"
                               name="phone_no"
                               class="form-control"
                               placeholder="Enter phone number"
                               required
                               value="{{ old('phone_no') }}">
                      </div>
                    </div>

                    <!-- Batch -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Assign Batch <span class="text-muted font-weight-normal">(Optional)</span></label>
                        <select name="batch_id" id="batch_id_select" class="form-control">
                          <option value="">-- No Batch / Assign Later (Optional) --</option>
                          @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                              {{ $batch->batch_name }}
                            </option>
                          @endforeach
                        </select>
                        @error('batch_id')
                          <span class="text-danger small">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>

                    <!-- Old Recordings (Multi-Select Dropdown) -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Old Batch Recordings</label>
                        
                        <div class="dropdown" id="recordings_dropdown_wrapper">
                          <button class="form-control text-left d-flex justify-content-between align-items-center dropdown-toggle" 
                                  type="button" 
                                  id="recordingsDropdownBtn" 
                                  data-toggle="dropdown" 
                                  aria-haspopup="true" 
                                  aria-expanded="false" 
                                  disabled>
                            <span id="recordings_btn_text" class="text-truncate mr-2" style="color: #6c757d; font-weight: normal; text-transform: none;">-- Select Batch First --</span>
                          </button>
                          
                          <div class="dropdown-menu p-2 shadow-lg" id="recordings_dropdown_menu" aria-labelledby="recordingsDropdownBtn" style="min-width: 100%; max-width: 100%; width: 100%; z-index: 1050; border-radius: 4px;">
                            
                            <!-- Search & Action Toolbar -->
                            <div class="p-1 mb-2 border-bottom">
                              <input type="text" id="recordings_search_input" class="form-control form-control-sm mb-2" placeholder="Search recording date / name..." style="background: #ffffff !important; border: 1px solid #ced4da !important; font-size: 12px; height: 32px; border-radius: 4px; box-shadow: none !important;">
                              <div class="d-flex justify-content-between align-items-center">
                                <button type="button" class="btn btn-sm py-1 px-2" id="btn_select_all_rec" style="font-size: 11px; background: #eff6ff !important; color: #2563eb !important; border: 1px solid #bfdbfe !important; text-transform: none !important; font-weight: 600; box-shadow: none !important;">
                                  <i class="fa fa-check-square mr-1"></i> Select All
                                </button>
                                <button type="button" class="btn btn-sm py-1 px-2" id="btn_clear_all_rec" style="font-size: 11px; background: #fef2f2 !important; color: #dc2626 !important; border: 1px solid #fecaca !important; text-transform: none !important; font-weight: 600; box-shadow: none !important;">
                                  <i class="fa fa-times mr-1"></i> Clear
                                </button>
                              </div>
                            </div>
                            
                            <!-- Recordings List Container -->
                            <div id="recordings_list_container" style="max-height: 220px; overflow-y: auto;">
                              <div class="text-muted small text-center p-3" id="recordings_placeholder_text">
                                Please select a batch to view old recordings.
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Level -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Level <span class="text-danger">*</span></label>
                        <select name="level" class="form-control" required>
                          <option value="">-- Select Level --</option>
                          <option value="Novice"                {{ old('level') == 'Novice'                ? 'selected' : '' }}>Novice</option>
                          <option value="Beginner"              {{ old('level') == 'Beginner'              ? 'selected' : '' }}>Beginner</option>
                          <option value="Advanced Beginner"     {{ old('level') == 'Advanced Beginner'     ? 'selected' : '' }}>Advanced Beginner</option>
                          <option value="Intermediate"          {{ old('level') == 'Intermediate'          ? 'selected' : '' }}>Intermediate</option>
                          <option value="Advanced Intermediate" {{ old('level') == 'Advanced Intermediate' ? 'selected' : '' }}>Advanced Intermediate</option>
                          <option value="Advanced"              {{ old('level') == 'Advanced'              ? 'selected' : '' }}>Advanced</option>
                        </select>
                      </div>
                    </div>

                    <!-- Date of Joining -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Date of Joining</label>
                        <input type="date"
                               name="date_of_joining"
                               class="form-control"
                               value="{{ old('date_of_joining') }}">
                      </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Email Address <span class="text-danger">*</span></label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter email"
                               required
                               value="{{ old('email') }}">
                      </div>
                    </div>

                    <!-- Address -->
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Address <span class="text-danger">*</span></label>
                        <input type="text"
                               name="address"
                               class="form-control"
                               placeholder="Enter address"
                               required
                               value="{{ old('address') }}">
                      </div>
                    </div>
                  </div>

                  <!-- Coordinator Section -->
                  <div class="mt-3 mb-4 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <h6 class="font-weight-bold text-dark mb-3">
                      <i class="fa fa-id-badge text-primary mr-1"></i> Student Coordinator Details
                    </h6>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group mb-2">
                          <label class="font-weight-bold small">Coordinator Name</label>
                          <input type="text"
                                 name="stu_coordinator_name"
                                 class="form-control"
                                 value="{{ old('stu_coordinator_name', $studentCoordinator->coordinator_name ?? '') }}"
                                 placeholder="Enter coordinator name">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-2">
                          <label class="font-weight-bold small">Coordinator Number</label>
                          <input type="text"
                                 name="stu_coordinator_number"
                                 class="form-control"
                                 value="{{ old('stu_coordinator_number', $studentCoordinator->coordinator_phone ?? '') }}"
                                 placeholder="Enter coordinator number">
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Password Section -->
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group mb-3">
                        <label class="font-weight-bold small">Password <span class="text-danger">*</span></label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter password"
                               required>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group mb-4">
                        <label class="font-weight-bold small">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Confirm password"
                               required>
                      </div>
                    </div>
                  </div>

                  <!-- Submit -->
                  <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-success px-4 py-2" style="border-radius: 20px; font-weight: 600; font-size: 0.88rem; box-shadow: none;">
                      <i class="fa fa-save mr-1"></i> Save Student
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div> <!-- /col -->
        </div> <!-- /row -->
      </div> <!-- /content -->

      <x-admin-footer />

      <style>
        #recordingsDropdownBtn {
          background-color: #ffffff !important;
          border: 1px solid #ced4da !important;
          color: #495057 !important;
          font-size: 0.88rem !important;
          height: 40px !important;
          border-radius: 4px !important;
          box-shadow: none !important;
          text-transform: none !important;
          font-weight: 400 !important;
          cursor: pointer;
          padding: 8px 12px !important;
          letter-spacing: normal !important;
        }
        #recordingsDropdownBtn:focus,
        #recordingsDropdownBtn:active,
        #recordingsDropdownBtn:hover,
        #recordingsDropdownBtn.show,
        .show > #recordingsDropdownBtn {
          background-color: #ffffff !important;
          border-color: #2563eb !important;
          color: #212529 !important;
          box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
          outline: none !important;
        }
        #recordingsDropdownBtn:disabled {
          background-color: #f8fafc !important;
          color: #94a3b8 !important;
          border-color: #e2e8f0 !important;
          cursor: not-allowed !important;
        }
        #recordingsDropdownBtn::after {
          margin-left: auto;
          color: #64748b !important;
          vertical-align: middle;
        }
        .recording-item:hover {
          background-color: #f8fafc;
        }
        #recordings_dropdown_menu {
          box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
          border: 1px solid #cbd5e1 !important;
        }
      </style>

      <script>
      $(document).ready(function() {
          // Prevent dropdown from closing on internal clicks
          $('#recordings_dropdown_menu').on('click', function(e) {
              e.stopPropagation();
          });

          var preselectedIds = @json(old('allowed_recording_ids', []));
          var preselectedSet = new Set((preselectedIds || []).map(function(id) { return parseInt(id); }));

          function updateRecordingUI() {
              var checkedBoxes = $('#recordings_list_container input[type="checkbox"]:checked');
              var total = $('#recordings_list_container input[type="checkbox"]').length;
              
              if (checkedBoxes.length > 0) {
                  var selectedTitles = [];
                  checkedBoxes.each(function() {
                      selectedTitles.push($(this).closest('label').find('.recording-title').text().trim());
                  });
                  $('#recordings_btn_text').css('color', '#212529').css('font-weight', '500')
                      .text(selectedTitles.join(', '));
              } else if (total > 0) {
                  $('#recordings_btn_text').css('color', '#495057').css('font-weight', 'normal')
                      .text('-- Select Old Recordings --');
              } else {
                  $('#recordings_btn_text').css('color', '#6c757d').css('font-weight', 'normal')
                      .text('No old recordings for this batch');
              }
          }

          function loadBatchRecordings(batchId, retainSelection) {
              if (!batchId) {
                  $('#recordingsDropdownBtn').prop('disabled', true);
                  $('#recordings_btn_text').css('color', '#6c757d').css('font-weight', 'normal').text('-- Select Batch First --');
                  $('#recordings_list_container').html('<div class="text-muted small text-center p-3">Please select a batch to view old recordings.</div>');
                  return;
              }

              $('#recordingsDropdownBtn').prop('disabled', true);
              $('#recordings_btn_text').css('color', '#6c757d').css('font-weight', 'normal')
                  .html('<i class="fa fa-spinner fa-spin mr-1"></i> Loading recordings...');
              $('#recordings_list_container').html('<div class="text-center p-3 text-muted small"><i class="fa fa-spinner fa-spin mr-1"></i> Loading recordings...</div>');

              $.ajax({
                  url: '/admin/batch/' + batchId + '/recordings',
                  type: 'GET',
                  dataType: 'json',
                  success: function(recordings) {
                      if (!recordings || recordings.length === 0) {
                          $('#recordingsDropdownBtn').prop('disabled', false);
                          $('#recordings_btn_text').css('color', '#6c757d').css('font-weight', 'normal').text('No old recordings for this batch');
                          $('#recordings_list_container').html('<div class="text-muted small text-center p-3"><i class="fa fa-info-circle mr-1"></i> No past recordings available for this batch.</div>');
                          return;
                      }

                      $('#recordingsDropdownBtn').prop('disabled', false);
                      var html = '';
                      recordings.forEach(function(rec) {
                          var isChecked = retainSelection && preselectedSet.has(parseInt(rec.id));
                          html += '<div class="recording-item px-2 py-1 border-bottom">' +
                                  '  <label class="d-flex align-items-center mb-0 w-100" style="cursor: pointer; font-size: 0.88rem; padding: 4px 2px;">' +
                                  '    <input type="checkbox" name="allowed_recording_ids[]" value="' + rec.id + '" class="rec-checkbox mr-2" ' + (isChecked ? 'checked' : '') + ' style="cursor: pointer; width: 16px; height: 16px;">' +
                                  '    <span class="recording-title text-dark">' + rec.title + '</span>' +
                                  '  </label>' +
                                  '</div>';
                      });

                      $('#recordings_list_container').html(html);
                      updateRecordingUI();
                  },
                  error: function() {
                      $('#recordingsDropdownBtn').prop('disabled', false);
                      $('#recordings_btn_text').addClass('text-danger').text('Failed to load recordings');
                      $('#recordings_list_container').html('<div class="text-danger small text-center p-3"><i class="fa fa-exclamation-triangle mr-1"></i> Error loading recordings.</div>');
                  }
              });
          }

          // On batch change
          $('#batch_id_select').on('change', function() {
              var batchId = $(this).val();
              loadBatchRecordings(batchId, false);
          });

          // Checkbox change listener
          $(document).on('change', '.rec-checkbox', function() {
              updateRecordingUI();
          });

          // Select all
          $('#btn_select_all_rec').on('click', function(e) {
              e.preventDefault();
              $('#recordings_list_container .rec-checkbox:visible').prop('checked', true);
              updateRecordingUI();
          });

          // Clear all
          $('#btn_clear_all_rec').on('click', function(e) {
              e.preventDefault();
              $('#recordings_list_container .rec-checkbox:visible').prop('checked', false);
              updateRecordingUI();
          });

          // Search filter
          $('#recordings_search_input').on('keyup', function() {
              var query = $(this).val().toLowerCase().trim();
              $('#recordings_list_container .recording-item').each(function() {
                  var title = $(this).find('.recording-title').text().toLowerCase();
                  if (title.indexOf(query) > -1) {
                      $(this).show();
                  } else {
                      $(this).hide();
                  }
              });
          });

          // Initial load if batch already selected (e.g., validation redirect)
          var initialBatchId = $('#batch_id_select').val();
          if (initialBatchId) {
              loadBatchRecordings(initialBatchId, true);
          }
      });
      </script>
    </div>
  </div>
</body>
