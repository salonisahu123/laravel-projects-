<?php
$file = 'resources/views/admin/employee/attendance/monthly.blade.php';
$lines = file($file);

$start = -1;
$end = -1;

for ($i = 0; $i < count($lines); $i++) {
    if (strpos($lines[$i], "$('.edit-attendance-cell').on('click', function()") !== false || strpos($lines[$i], "$('.edit-attendance-cell').off('click').on('click', function()") !== false) {
        $start = $i;
    }
    // find the closing of this click handler
    if ($start !== -1 && $i > $start && strpos($lines[$i], "});") !== false) {
        // wait, we need to find the `});` for the `edit-attendance-cell` click handler
        // but there might be multiple `});` in the file.
    }
}

// Better approach using regex strictly on the targeted block
$content = file_get_contents($file);

$oldBlock = "/\$\('\.edit-attendance-cell'\)\.on\('click', function\(\) \{.*?\$\('#editAttendanceModal'\)\.modal\('show'\);\s*}\);/is";

$newBlock = <<<JS
$('.edit-attendance-cell').off('click').on('click', function() {
              var date = $(this).data('date');
              var employeeId = "{{ \$selectedEmployee ? \$selectedEmployee->user_id : '' }}";
              var employeeName = "{{ \$selectedEmployee ? addslashes(\$selectedEmployee->first_name.' '.\$selectedEmployee->last_name.' ('.\$selectedEmployee->employee_code.')') : '' }}";
              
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

$newContent = preg_replace($oldBlock, $newBlock, $content);
if ($newContent !== $content) {
    file_put_contents($file, $newContent);
    echo "Successfully replaced JS!";
} else {
    echo "Regex failed to match. Using direct string replacement...";
    // Manual fallback
}
?>
