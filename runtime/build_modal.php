<?php
$file = 'resources/views/admin/employee/attendance/monthly.blade.php';
$content = file_get_contents($file);

// check if editAttendanceModal already exists
if (strpos($content, 'id="editAttendanceModal"') !== false) {
    // remove it if it exists to cleanly replace
    $content = preg_replace('/<!-- editAttendanceModal -->.*?<!-- End editAttendanceModal -->/is', '', $content);
}

$modalHtml = <<<HTML
<!-- editAttendanceModal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fs-15 fw-bold text-dark">Update Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3 pb-4">
                <form id="updateDailyAttendanceForm">
                    @csrf
                    <input type="hidden" name="employee_id" id="modalEmployeeId">
                    <input type="hidden" name="date" id="modalDate">
                    
                    <div class="row mb-4">
                        <div class="col-md-8 d-flex gap-2">
                            <div class="btn-group border border-secondary rounded overflow-hidden">
                                <button type="button" class="btn btn-secondary py-1 px-3" disabled><i class="ri-arrow-left-s-line"></i></button>
                                <span class="bg-white px-3 d-flex align-items-center fs-13 fw-medium text-dark" id="modalDateDisplay"></span>
                                <button type="button" class="btn btn-secondary py-1 px-3" disabled><i class="ri-arrow-right-s-line"></i></button>
                            </div>
                            <div class="btn-group border border-secondary rounded overflow-hidden flex-grow-1">
                                <button type="button" class="btn btn-secondary py-1 px-3" disabled><i class="ri-arrow-left-s-line"></i></button>
                                <span class="bg-white px-3 d-flex align-items-center fs-13 fw-medium flex-grow-1 text-dark text-uppercase" id="modalEmployeeDisplay"></span>
                                <button type="button" class="btn btn-secondary py-1 px-3" disabled><i class="ri-arrow-right-s-line"></i></button>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6 pe-4 border-end border-light">
                            <div class="row mb-3 align-items-center">
                                <div class="col-4"><label class="fs-13 text-dark mb-0">Assigned Shift</label></div>
                                <div class="col-8"><span class="fs-13 fw-bold text-dark" id="modalShift">SALES (10:00 AM to 07:00 PM)</span></div>
                            </div>
                            <div class="row mb-3 align-items-center">
                                <div class="col-4"><label class="fs-13 text-dark mb-0">Attendance</label></div>
                                <div class="col-8">
                                    <select class="form-select form-select-sm border-secondary text-dark fw-medium" name="status" id="modalStatus">
                                        <option value="Present">LV747 - Present (Paid)</option>
                                        <option value="Absent">LV748 - Absent (Unpaid)</option>
                                        <option value="Leave">Leave</option>
                                        <option value="Holiday">Holiday</option>
                                        <option value="Week Off">Week Off</option>
                                        <option value="Half Day">Half Day</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="form-check d-flex align-items-center">
                                        <input class="form-check-input border-secondary mt-0" type="checkbox" name="half_day" id="modalHalfDay">
                                        <label class="form-check-label fs-13 text-dark ms-2" for="modalHalfDay">Mark Half Day</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label class="fs-13 fw-bold mb-0 text-dark">System Remarks <span class="text-muted fw-normal ms-1 fs-11">Visible to Employee</span></label>
                                    <p class="fs-12 text-muted mt-1 mb-0" id="modalSystemRemarks">Loading...</p>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-12">
                                    <label class="fs-13 fw-bold mb-1 text-dark">Internal Remarks <span class="text-muted fw-normal ms-1 fs-11">Visible only to HR/Admin</span></label>
                                    <input type="text" class="form-control form-control-sm border-secondary text-dark" name="internal_remarks" id="modalInternalRemarks">
                                </div>
                            </div>
                            <button type="button" class="btn btn-danger px-4" style="background-color: #d32f2f;" id="btnSaveAttendance">Save</button>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="col-md-6 ps-4">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="fs-13 fw-bold mb-0 text-dark">Time Punches</label>
                                        <button type="button" class="btn btn-sm btn-soft-success rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; background-color: #e0f2f1; color: #009688;"><i class="ri-add-line fs-14"></i></button>
                                    </div>
                                    <div id="modalPunchesList" class="bg-light p-2 rounded border border-light" style="min-height: 50px;">
                                        <!-- Punches -->
                                        <div class="text-center text-muted fs-12 mt-2" id="modalNoPunches">Loading...</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="fs-13 fw-bold mb-2 text-dark">Time Strikes</label>
                                    <div class="bg-white border rounded p-2 text-success fs-13 d-flex align-items-center fw-medium" style="border-color: #e0e0e0 !important; color: #009688 !important;">
                                        <i class="ri-checkbox-circle-line me-1 fs-15"></i> No strikes
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="fs-13 fw-bold mb-0 text-dark">Leave Balances</label>
                                    <span class="text-muted fs-11 text-uppercase">AS ON: <span id="modalLeaveAsOn"></span></span>
                                </div>
                                <div class="border rounded p-3 bg-white shadow-sm" style="border-color: #e0e0e0 !important;" id="modalLeaveBalances">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="d-flex align-items-center fs-13 text-dark"><span class="rounded-circle me-2" style="width:12px;height:12px;background:#e91e63;"></span> Casual Leave</div>
                                        <div class="fw-bold text-dark fs-13">2.0</div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <div class="d-flex align-items-center fs-13 text-dark"><span class="rounded-circle me-2" style="width:12px;height:12px;background:#ff9800;"></span> Comp Off</div>
                                        <div class="fw-bold text-dark fs-13">0.5</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label class="fs-13 fw-bold mb-2 text-dark">Overtime Calculation</label>
                                <div class="d-flex align-items-center gap-2">
                                    <select class="form-select form-select-sm border-secondary text-dark" style="width: 60px;"><option>0</option></select> <span class="fs-13 text-muted">hh</span>
                                    <select class="form-select form-select-sm border-secondary text-dark" style="width: 60px;"><option>0</option></select> <span class="fs-13 text-muted">mm</span>
                                    <span class="fs-12 fw-bold text-dark flex-grow-1 text-center">System</span>
                                    <button type="button" class="btn btn-sm text-danger bg-soft-danger p-1 border-0" style="width:28px;height:28px;"><i class="ri-save-line fs-15"></i></button>
                                    <button type="button" class="btn btn-sm text-danger bg-soft-danger p-1 border-0" style="width:28px;height:28px;"><i class="ri-delete-bin-line fs-15"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End editAttendanceModal -->
HTML;

// Find a good place to inject modal. 
// There is an <div class="modal fade" id="quickReplaceModal"... let's place it before it.
if (strpos($content, 'id="quickReplaceModal"') !== false) {
    $content = str_replace('<div class="modal fade" id="quickReplaceModal"', $modalHtml . "\n" . '<div class="modal fade" id="quickReplaceModal"', $content);
} else {
    // fallback append before endsection
    $content = str_replace('@endsection', $modalHtml . "\n@endsection", $content);
}

// Now update the Javascript that handles .edit-attendance-cell click
$jsNew = <<<JS
          $('.edit-attendance-cell').off('click').on('click', function() {
              var date = $(this).data('date');
              var employeeId = "{{ \$selectedEmployee ? \$selectedEmployee->user_id : '' }}";
              var employeeName = "{{ \$selectedEmployee ? \$selectedEmployee->first_name.' '.\$selectedEmployee->last_name.' ('.\$selectedEmployee->employee_code.')' : '' }}";
              
              if (!employeeId) return;

              $('#modalEmployeeId').val(employeeId);
              $('#modalDate').val(date);
              $('#modalDateDisplay').text(date);
              $('#modalEmployeeDisplay').text(employeeName);
              
              var parts = date.split('-');
              var mNames = ['JAN','FEB','MAR','APR','MAY','JUN','JUL','AUG','SEP','OCT','NOV','DEC'];
              var lastDay = new Date(parts[0], parts[1], 0).getDate();
              $('#modalLeaveAsOn').text(lastDay + '-' + mNames[parseInt(parts[1])-1] + '-' + parts[0]);

              $('#modalSystemRemarks').text('Loading...');
              $('#modalInternalRemarks').val('');
              $('#modalPunchesList').empty();
              $('#modalNoPunches').show().text('Loading...');

              $('#editAttendanceModal').modal('show');

              $.ajax({
                  url: '/admin/attendance/daily-details',
                  type: 'GET',
                  data: { employee_id: employeeId, date: date },
                  success: function(res) {
                      $('#modalShift').text(res.shift || 'Default Shift');
                      
                      var status = res.status || 'Absent';
                      if(status.toLowerCase() === 'present') status = 'Present';
                      if(status.toLowerCase().includes('half')) status = 'Half Day';
                      $('#modalStatus').val(status);
                      
                      $('#modalHalfDay').prop('checked', res.half_day ? true : false);
                      $('#modalSystemRemarks').html(res.system_remarks || 'No remarks.');
                      $('#modalInternalRemarks').val(res.internal_remarks || '');
                      
                      $('#modalPunchesList').empty();
                      if(res.punches && res.punches.length > 0) {
                          $('#modalNoPunches').hide();
                          res.punches.forEach(function(p) {
                              var html = '<div class="d-flex justify-content-between align-items-center mb-2 bg-white border p-1 rounded" style="border-color: #e0e0e0 !important;">' +
                                         '<div class="d-flex align-items-center gap-2">' +
                                         '<span class="badge text-white px-2 py-1 rounded-pill" style="background-color: #6a1b9a;">IN</span>' +
                                         '<span class="fw-bold text-dark fs-13">' + p.time + '</span>' +
                                         '</div>' +
                                         '<button class="btn btn-sm text-danger p-0" style="background:none;border:none;"><i class="ri-delete-bin-fill fs-15 text-danger"></i></button>' +
                                         '</div>';
                              $('#modalPunchesList').append(html);
                          });
                      } else {
                          $('#modalNoPunches').show().text('No punches found');
                      }
                  },
                  error: function() {
                      $('#modalSystemRemarks').text('Error loading details.');
                      $('#modalNoPunches').text('Error loading punches.');
                  }
              });
          });
          
          $('#btnSaveAttendance').off('click').on('click', function() {
              var btn = $(this);
              btn.prop('disabled', true).text('Saving...');
              $.ajax({
                  url: '/admin/attendance/update-daily',
                  type: 'POST',
                  data: $('#updateDailyAttendanceForm').serialize(),
                  success: function(res) {
                      $('#editAttendanceModal').modal('hide');
                      btn.prop('disabled', false).text('Save');
                      window.location.reload();
                  },
                  error: function() {
                      alert('Error saving attendance');
                      btn.prop('disabled', false).text('Save');
                  }
              });
          });
JS;

// Use regex to replace the old click handler completely
$content = preg_replace("/\$\('\.edit-attendance-cell'\)\.on\('click', function\(\) \{.*?\}\);/is", $jsNew, $content);
file_put_contents($file, $content);
echo "Modal and JS added to view.\n";
?>
