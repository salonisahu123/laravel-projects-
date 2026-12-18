@extends('layouts.master')
@section('title') Monthly Attendance @endsection
@section('content')

@component('components.breadcrumb')
@slot('li_1') Attendance @endslot
@slot('title') Monthly Attendance @endslot
@endcomponent

<style>
    .cal-cell {
        height: 60px;
        padding: 5px;
        position: relative;
    }
    .cal-header {
        text-align: center;
        font-weight: 600;
        padding: 10px 0;
        border: 1px solid #e9ebec;
        background-color: #f3f6f9;
    }
    .cal-date {
        font-size: 11px;
        font-weight: 500;
        background-color: #fff;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 5px;
    }
    
    .status-P { background-color: #68d6c7; color: #fff; }
    .status-A { background-color: #ff7f7f; color: #fff; }
    .status-W { background-color: #a4a19b; color: #fff; }
    .status-L { background-color: #f7b84b; color: #fff; }
    .status-H { background-color: #6559cc; color: #fff; }
    .status-empty { background-color: #dbdbdb; }
    
    .legend-box {
        display: inline-block;
        padding: 4px 10px;
        color: #fff;
        font-size: 11px;
        font-weight: 500;
        border-radius: 3px;
        margin-right: 10px;
    }
    .legend-container {
        background-color: #1a2234;
        padding: 8px 15px;
        border-radius: 4px;
        color: #fff;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header border-0">
                <div class="d-flex align-items-center">
                    <h5 class="card-title mb-0 flex-grow-1">Monthly Attendance</h5>
                    <div class="flex-shrink-0">
                        <div class="dropdown">
                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Options
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('attendance.export-template') }}"><i class="ri-download-2-line align-bottom me-2 text-muted"></i> Export Template</a></li>
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#uploadAttendanceModal"><i class="ri-upload-2-line align-bottom me-2 text-muted"></i> Upload Excel</a></li>
                                <li><a class="dropdown-item" href="{{ route('attendance.download-data', request()->all()) }}"><i class="ri-file-download-line align-bottom me-2 text-muted"></i> Download Data</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <p class="text-muted mb-0 mt-1 fs-12">View monthly attendance at employee level in a calendar view.</p>
            </div>
            
            <div class="card-body bg-light border-bottom border-top border-light">
                <form action="{{ route('attendance.monthly') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-xxl-2 col-sm-6">
                            <label class="fs-12 mb-1">Business Unit</label>
                            <select name="business_unit_id" class="form-control form-control-sm" data-choices>
                                <option value="">All Units</option>
                                @foreach($businessUnits as $unit)
                                    <option value="{{ $unit->id }}" {{ request('business_unit_id') == $unit->id ? 'selected' : '' }}>{{ $unit->name ?? $unit->unit_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xxl-2 col-sm-6">
                            <label class="fs-12 mb-1">Location</label>
                            <select name="location_id" class="form-control form-control-sm" data-choices>
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xxl-2 col-sm-6">
                            <label class="fs-12 mb-1">Cost Center</label>
                            <select name="cost_center_id" class="form-control form-control-sm" data-choices>
                                <option value="">All Cost Centers</option>
                                @foreach($costCenters as $cc)
                                    <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>{{ $cc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xxl-2 col-sm-6">
                            <label class="fs-12 mb-1">Department</label>
                            <select name="department_id" class="form-control form-control-sm" data-choices>
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center flex-wrap gap-2 mt-3">
    <!-- Month block -->
    <div class="btn-group border border-secondary rounded overflow-hidden" role="group">
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeMonth(-1)"><i class="ri-arrow-left-line"></i></button>
        <div class="bg-white d-flex align-items-center justify-content-center px-4" style="min-width: 140px;">
            <span class="fw-medium text-uppercase fs-13" id="monthDisplay">{{ date('M-Y', strtotime($monthYear.'-01')) }}</span>
            <input type="month" name="month_year" class="d-none" value="{{ $monthYear }}" required>
        </div>
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeMonth(1)"><i class="ri-arrow-right-line"></i></button>
    </div>

    <!-- Employee block -->
    <div class="btn-group border border-secondary rounded overflow-hidden" role="group">
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeEmployee(-1)"><i class="ri-arrow-left-line"></i></button>
        <div class="bg-white" style="min-width: 250px;">
            <select name="employee_id" class="form-select border-0 rounded-0" style="box-shadow: none; height: 100%;">
                <option value="">Select Employee</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->user_id }}" {{ $employeeId == $emp->user_id ? 'selected' : '' }}>
                        {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeEmployee(1)"><i class="ri-arrow-right-line"></i></button>
    </div>

    <!-- View Button -->
    <button type="submit" class="btn btn-secondary py-1 px-3"><i class="ri-search-line me-1"></i> View</button>
</div>
</form>
            </div>
            
            <div class="card-body">
                @if($selectedEmployee)
                    @php
                        $workProfile = $selectedEmployee->workProfiles->first();
                        $policy = $selectedEmployee->policy;
                        $shiftPolicy = $policy ? ($shiftPolicies[$policy->shift_policy_id] ?? null) : null;
                        
                        $shiftName = 'Default Shift';
                        if ($shiftPolicy && $shiftPolicy->default_shift_id) {
                            $shift = $shifts[$shiftPolicy->default_shift_id] ?? null;
                            if ($shift) $shiftName = $shift->name;
                        }
                    @endphp
                    
                    <div class="row">
                        <!-- Left Panel: Employee Details -->
                        <div class="col-md-3 border-end pe-4">
                            <h6 class="text-uppercase fw-semibold mb-4 text-primary">{{ $selectedEmployee->first_name }} {{ $selectedEmployee->last_name }} ({{ $selectedEmployee->employee_code }})</h6>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <p class="text-muted fs-11 mb-0">Date of Joining</p>
                                    <p class="fs-12 text-dark">{{ $selectedEmployee->joining_date ? $selectedEmployee->joining_date->format('d M Y') : 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-muted fs-11 mb-0">Date of Exit</p>
                                    <p class="fs-12 text-dark">-</p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <p class="text-muted fs-11 mb-0">Location</p>
                                    <p class="fs-12 text-dark">{{ $workProfile->location->name ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-muted fs-11 mb-0">Department</p>
                                    <p class="fs-12 text-dark">{{ $workProfile->department->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-12">
                                    <p class="text-muted fs-11 mb-0">Designation</p>
                                    <p class="fs-12 text-dark">{{ $selectedEmployee->designationInfo->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-12">
                                    <p class="text-muted fs-11 mb-0">Default Shift</p>
                                    <p class="fs-12 text-dark">{{ $shiftName }}</p>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#quickReplaceModal"><i class="ri-flashlight-line align-bottom"></i> Replace</button>
                                <button type="button" class="btn btn-warning btn-sm">Recalculate</button>
                                <button type="button" class="btn btn-success btn-sm">Send Update</button>
                            </div>
                        </div>
                        
                        <!-- Right Panel: Calendar -->
                        <div class="col-md-9 ps-4">
                            @php
                                $year = substr($monthYear, 0, 4);
                                $month = substr($monthYear, 5, 2);
                                $daysInMonth = \Carbon\Carbon::parse($monthYear . '-01')->daysInMonth;
                                $firstDayOfMonth = \Carbon\Carbon::parse($monthYear . '-01')->dayOfWeek; // 0 (Sun) to 6 (Sat)
                                
                                $calendar = [];
                                $dayCounter = 1;
                                
                                for ($week = 0; $week < 6; $week++) {
                                    $calendar[$week] = [];
                                    for ($day = 0; $day < 7; $day++) {
                                        if ($week == 0 && $day < $firstDayOfMonth) {
                                            $calendar[$week][] = null; 
                                        } elseif ($dayCounter <= $daysInMonth) {
                                            $calendar[$week][] = $dayCounter;
                                            $dayCounter++;
                                        } else {
                                            $calendar[$week][] = null; 
                                        }
                                    }
                                    if ($dayCounter > $daysInMonth && array_filter($calendar[$week]) == []) {
                                        unset($calendar[$week]);
                                    }
                                }
                            @endphp
                            
                            <div class="table-responsive">
                                <table class="table table-borderless table-nowrap mb-0" style="table-layout: fixed; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="cal-header">SUN</th>
                                            <th class="cal-header">MON</th>
                                            <th class="cal-header">TUE</th>
                                            <th class="cal-header">WED</th>
                                            <th class="cal-header">THU</th>
                                            <th class="cal-header">FRI</th>
                                            <th class="cal-header">SAT</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($calendar as $week)
                                            <tr>
                                                @foreach($week as $dayNum)
                                                    @php
                                                        $cellClass = 'status-empty';
                                                        $displayText = '';
                                                        $cellStyle = '';
                                                        
                                                        if ($dayNum !== null) {
                                                            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $dayNum);
                                                            $att = $attendances->get($dateStr);
                                                            
                                                            if ($att) {
                                                                $statusLower = strtolower($att->status);
                                                                if ($statusLower == 'present') {
                                                                    $cellClass = 'status-P';
                                                                    $displayText = 'P';
                                                                } elseif ($statusLower == 'absent') {
                                                                    $cellClass = 'status-A';
                                                                    $displayText = 'A';
                                                                } elseif ($statusLower == 'week_off' || $statusLower == 'week-off') {
                                                                    $cellClass = 'status-W';
                                                                    $displayText = 'W';
                                                                } elseif ($statusLower == 'holiday') {
                                                                    $cellClass = 'status-H';
                                                                    $displayText = 'H';
                                                                } else {
                                                                    $matchedLeave = false;
                                                                    foreach($leaveTypes as $leaveType) {
                                                                        if ($statusLower == strtolower($leaveType->short_name) || $statusLower == strtolower($leaveType->name)) {
                                                                            $cellClass = '';
                                                                            $cellStyle = 'background-color: ' . ($leaveType->color ?? '#f7b84b') . '; color: #fff;';
                                                                            $displayText = $leaveType->short_name ?? strtoupper(substr($leaveType->name, 0, 2));
                                                                            $matchedLeave = true;
                                                                            break;
                                                                        }
                                                                    }
                                                                    
                                                                    if (!$matchedLeave) {
                                                                        if ($statusLower == 'leave') {
                                                                            $cellClass = 'status-L';
                                                                            $displayText = 'L';
                                                                        } elseif ($statusLower == 'comp off' || $statusLower == 'co') {
                                                                            $cellClass = 'status-H'; // Same color as holiday or similar
                                                                            $displayText = 'CO';
                                                                        } else {
                                                                            // Fallback for custom statuses like UL, T
                                                                            $cellClass = 'status-L';
                                                                            $displayText = strtoupper(substr($att->status, 0, 2));
                                                                        }
                                                                    }
                                                                }
                                                            } else {
                                                                // Empty date logic
                                                                $dateObj = \Carbon\Carbon::createFromFormat('Y-m-d', $dateStr);
                                                                
                                                                if ($dateObj->startOfDay()->lte(\Carbon\Carbon::now()->startOfDay())) {
                                                                    $dayOfWeek = strtolower($dateObj->format('l'));
                                                                    $weekOfMonth = (string) ceil($dateObj->day / 7);
                                                                    $weekColumn = $dayOfWeek . '_weeks';
                                                                    
                                                                    $weekOffPolicy = ($selectedEmployee && $selectedEmployee->policy && $selectedEmployee->policy->weekOffPolicy) 
                                                                        ? $selectedEmployee->policy->weekOffPolicy 
                                                                        : ($defaultWeekOffPolicy ?? null);
                                                                    
                                                                    $isWeekOff = false;
                                                                    if ($weekOffPolicy && is_array($weekOffPolicy->$weekColumn)) {
                                                                        if (in_array($weekOfMonth, $weekOffPolicy->$weekColumn)) {
                                                                            $isWeekOff = true;
                                                                        }
                                                                    } elseif ($dayOfWeek == 'sunday') {
                                                                        $isWeekOff = true;
                                                                    }

                                                                    if (isset($holidays[$dateStr])) {
                                                                        $cellClass = 'status-H';
                                                                        $displayText = 'H';
                                                                    } elseif ($isWeekOff) {
                                                                        $cellClass = 'status-W';
                                                                        $displayText = 'W';
                                                                    } else {
                                                                        $cellClass = 'status-A';
                                                                        $displayText = 'A';
                                                                    }
                                                                } else {
                                                                    $cellClass = 'status-empty';
                                                                }
                                                            }
                                                        }
                                                    @endphp
                                                    <td class="p-0 border" style="border-color: #fff !important;">
                                                        @if($dayNum !== null)
                                                            <div class="cal-cell {{ $cellClass }} cursor-pointer edit-attendance-cell" 
                                                                 style="{{ $cellStyle }}; cursor: pointer;"
                                                                 data-date="{{ $dateStr }}"
                                                                 data-status="{{ $att ? $att->status : 'Absent' }}"
                                                                 data-att-id="{{ $att ? $att->id : '' }}"
                                                                 data-punch-in="{{ ($att && $att->details->first()) ? \Carbon\Carbon::parse($att->details->first()->punch_in_time)->format('H:i') : '' }}"
                                                                 data-punch-out="{{ ($att && $att->details->last()) ? \Carbon\Carbon::parse($att->details->last()->punch_out_time)->format('H:i') : '' }}"
                                                                 >
                                                                <div class="d-flex align-items-center">
                                                                    <span class="cal-date text-dark fw-bold">{{ sprintf('%02d', $dayNum) }}</span>
                                                                    <span class="fw-bold">{{ $displayText }}</span>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="legend-container d-flex align-items-center flex-wrap px-3 py-2" style="background-color: #1a1c23; border-radius: 4px;">
                            <span class="fw-bold fs-12 me-3" style="color: #f7b84b;"><i class="ri-information-line me-1"></i>Icons & Legend:</span>
                            <span class="fs-12 text-white me-3 d-flex align-items-center"><i class="ri-time-line fs-14 text-info me-1"></i> Time punches exist</span>
                            
                            @php
                                $hasPresent = false;
                                $hasAbsent = false;
                                $hasWeekOff = false;
                                $hasHoliday = false;
                                foreach($leaveTypes as $lt) {
                                    if (stripos($lt->name, 'Present') !== false) $hasPresent = true;
                                    if (stripos($lt->name, 'Absent') !== false) $hasAbsent = true;
                                    if (stripos($lt->name, 'Week Off') !== false) $hasWeekOff = true;
                                    if (stripos($lt->name, 'Holiday') !== false) $hasHoliday = true;
                                }
                            @endphp

                            @if(!$hasPresent)<span class="fs-12 text-white me-3"><span style="color: #68d6c7; font-weight: bold;">P:</span> Present</span>@endif
                            @if(!$hasAbsent)<span class="fs-12 text-white me-3"><span style="color: #ff7f7f; font-weight: bold;">A:</span> Absent</span>@endif
                            @if(!$hasWeekOff)<span class="fs-12 text-white me-3"><span style="color: #a4a19b; font-weight: bold;">W:</span> Week Off</span>@endif
                            @if(!$hasHoliday)<span class="fs-12 text-white me-3"><span style="color: #6559cc; font-weight: bold;">H:</span> Holiday</span>@endif
                            
                            @foreach($leaveTypes as $leaveType)
                                <span class="fs-12 text-white me-3">
                                    <span style="color: {{ $leaveType->color ?? '#68d6c7' }}; font-weight: bold;">{{ $leaveType->short_name ?? strtoupper(substr($leaveType->name, 0, 1)) }}:</span> 
                                    {{ $leaveType->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center p-5 text-muted">
                        <i class="ri-calendar-line fs-24 mb-2"></i>
                        <p>Select an employee and click "View" to see their monthly attendance.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>



<!-- Upload Excel Modal -->
<div class="modal fade" id="uploadAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-light p-3">
                <h5 class="modal-title">Upload Monthly Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('attendance.upload-excel') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="excelFile" class="form-label">Select Excel File</label>
                        <input type="file" class="form-control" name="file" id="excelFile" accept=".xlsx, .xls" required>
                        <small class="text-muted mt-1 d-block">Please use the template downloaded from Export Template option.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Upload & Process</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
      function changeMonth(step) {
          let monthInput = document.querySelector('input[name="month_year"]');
          if (!monthInput.value) return;
          let parts = monthInput.value.split('-');
          let date = new Date(parts[0], parseInt(parts[1]) - 1 + step, 1);
          let y = date.getFullYear();
          let m = (date.getMonth() + 1).toString().padStart(2, '0');
          monthInput.value = `${y}-${m}`;
          monthInput.closest('form').submit();
      }

      function changeEmployee(step) {
          let select = document.querySelector('select[name="employee_id"]');
          if (!select) return;
          let currentIndex = select.selectedIndex;
          if (currentIndex === -1) return;
          
          let newIndex = currentIndex + step;
          while(newIndex >= 0 && newIndex < select.options.length) {
              if(select.options[newIndex].value !== "") {
                  select.selectedIndex = newIndex;
                  select.closest('form').submit();
                  return;
              }
              newIndex += step;
          }
      }
      </script>
<script>
      function changeMonth(step) {
          let monthInput = document.querySelector('input[name="month_year"]');
          if (!monthInput.value) return;
          let parts = monthInput.value.split('-');
          let date = new Date(parts[0], parseInt(parts[1]) - 1 + step, 1);
          let y = date.getFullYear();
          let m = (date.getMonth() + 1).toString().padStart(2, '0');
          monthInput.value = `${y}-${m}`;
          monthInput.closest('form').submit();
      }

      function changeEmployee(step) {
          let select = document.querySelector('select[name="employee_id"]');
          if (!select) return;
          let currentIndex = select.selectedIndex;
          if (currentIndex === -1) return;
          
          let newIndex = currentIndex + step;
          while(newIndex >= 0 && newIndex < select.options.length) {
              if(select.options[newIndex].value !== "") {
                  select.selectedIndex = newIndex;
                  select.closest('form').submit();
                  return;
              }
              newIndex += step;
          }
      }

      function loadModalData(employeeId, date, employeeName) {
          if (!employeeId || !date) return;
          
          $('#modalEmployeeId').val(employeeId);
          $('#modalDate').val(date);
          $('#modalDateDisplay').val(date);
          if (employeeId) {
              $('#modalEmployeeDisplay').val(employeeId);
          }
          
          var parts = date.split('-');
          var mNames = ['JAN','FEB','MAR','APR','MAY','JUN','JUL','AUG','SEP','OCT','NOV','DEC'];
          var lastDay = new Date(parts[0], parts[1], 0).getDate();
          $('#modalLeaveAsOn').text(lastDay + '-' + mNames[parseInt(parts[1])-1] + '-' + parts[0]);

          $('#modalSystemRemarks').text('Loading...');
          $('#modalInternalRemarks').val('');
          $('#modalPunchesList').empty();
          $('#modalNoPunches').show().text('Loading...');

          $.ajax({
              url: '{{ route("attendance.daily-details") }}',
              type: 'GET',
              data: { employee_id: employeeId, date: date },
              success: function(res) {
                  $('#modalShift').text(res.shift || 'Default Shift');
                  
                  var status = res.status || 'Absent';
                  if(status.toLowerCase() === 'present') status = 'Present';
                  if(status.toLowerCase().includes('half')) status = 'Half Day';
                  $('#modalStatus').val(status);
                  
                  if(res.half_day) {
                      $('#modalHalfDay').prop('checked', true);
                      $('#modalHalfDayStatus').show();
                  } else {
                      $('#modalHalfDay').prop('checked', false);
                      $('#modalHalfDayStatus').hide();
                  }
                  $('#modalSystemRemarks').html(res.system_remarks || 'No remarks.');
                  $('#modalInternalRemarks').val(res.internal_remarks || '');
                  
                  // Load Overtime
                  $('#modalOvertimeHours').val(res.overtime_hours || 0);
                  $('#modalOvertimeMinutes').val(res.overtime_minutes || 0);
                  
                  $('#modalPunchesList').empty();
                  if(res.punches && res.punches.length > 0) {
                      $('#modalNoPunches').hide();
                      res.punches.forEach(function(p) {
                          var lat = p.lat || '';
                          var lng = p.lng || '';
                          var locIcon = lat && lng ? `<i class="ri-map-pin-fill fs-15 text-primary ms-2 cursor-pointer btn-punch-location" data-lat="${lat}" data-lng="${lng}"></i>` : '';
                          
                          var badgeClass = p.type === 'IN' ? 'bg-success' : 'bg-danger';
                          var html = '<div class="d-flex justify-content-between align-items-center mb-2 bg-white border p-1 rounded" style="border-color: #e0e0e0 !important;">' +
                                     '<div class="d-flex align-items-center gap-2">' +
                                     '<span class="badge text-white px-2 py-1 rounded-pill ' + badgeClass + '">' + p.type + '</span>' +
                                     '<span class="fw-bold text-dark fs-13">' + p.time + '</span>' +
                                     locIcon +
                                     '</div>' +
                                     '<button class="btn btn-sm text-danger p-0" style="background:none;border:none;"><i class="ri-delete-bin-fill fs-15 text-danger"></i></button>' +
                                     '</div>';
                          $('#modalPunchesList').append(html);
                      });
                  } else {
                      $('#modalNoPunches').show().text('No punches found');
                  }
                  
                  // Also handle time strikes
                  var strikesHtml = '';
                  if(res.strikes && res.strikes.length > 0) {
                      res.strikes.forEach(function(s) {
                          strikesHtml += '<div class="d-flex justify-content-between align-items-center mb-1 text-danger fs-12">' +
                                         '<span><i class="ri-flashlight-line me-1"></i> ' + s.name + '</span>' +
                                         '<i class="ri-forbid-2-line fs-14 cursor-pointer text-danger btn-exempt-strike" data-id="' + s.id + '"></i>' +
                                         '</div>';
                      });
                      $('#modalTimeStrikes').html(strikesHtml).removeClass('text-success').addClass('text-danger');
                  } else {
                      $('#modalTimeStrikes').html('<i class="ri-checkbox-circle-line me-1 fs-15"></i> No strikes').removeClass('text-danger').addClass('text-success');
                  }
              },
              error: function() {
                  $('#modalSystemRemarks').text('Error loading details.');
                  $('#modalNoPunches').text('Error loading punches.');
              }
          });
      }

      function changeModalDate(step) {
          var currentDate = $('#modalDate').val();
          if (!currentDate) return;
          var dateObj = new Date(currentDate);
          dateObj.setDate(dateObj.getDate() + step);
          var newDate = dateObj.getFullYear() + '-' + String(dateObj.getMonth() + 1).padStart(2, '0') + '-' + String(dateObj.getDate()).padStart(2, '0');
          var empId = $('#modalEmployeeId').val();
          var empName = $('#modalEmployeeDisplay option:selected').text();
          loadModalData(empId, newDate, empName);
      }

      function changeModalEmployee(step) {
          let select = document.getElementById('modalEmployeeDisplay');
          if (!select) return;
          let currentEmpId = $('#modalEmployeeId').val();
          let currentIndex = -1;
          for(let i=0; i<select.options.length; i++) {
              if (select.options[i].value == currentEmpId) {
                  currentIndex = i; break;
              }
          }
          if (currentIndex === -1) return;
          
          let newIndex = currentIndex + step;
          while(newIndex >= 0 && newIndex < select.options.length) {
              if(select.options[newIndex].value !== "") {
                  var newEmpId = select.options[newIndex].value;
                  var newEmpName = select.options[newIndex].text;
                  var date = $('#modalDate').val();
                  loadModalData(newEmpId, date, newEmpName);
                  return;
              }
              newIndex += step;
          }
      }
      
      $(document).ready(function() {
          $('.edit-attendance-cell').off('click').on('click', function() {
                var date = $(this).data('date');
                var employeeId = "{{ $selectedEmployee ? $selectedEmployee->user_id : '' }}";
                var employeeName = "{{ $selectedEmployee ? addslashes($selectedEmployee->first_name.' '.$selectedEmployee->last_name.' ('.$selectedEmployee->employee_code.')') : '' }}";
                
                if (!employeeId) return;
                
                loadModalData(employeeId, date, employeeName);
                $('#editAttendanceModal').modal('show');
          });

          $('#btnSaveAttendance').off('click').on('click', function() {
              var btn = $(this);
              btn.prop('disabled', true).text('Saving...');
              $.ajax({
                  url: '{{ route("attendance.update-daily") }}',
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
          
          $('#modalHalfDay').change(function() {
              if($(this).is(':checked')) {
                  $('#modalHalfDayStatus').show();
              } else {
                  $('#modalHalfDayStatus').hide();
              }
          });
          
          $('#btnSaveOvertime').click(function() {
              // Trigger the main save function since they share the same form
              $('#btnSaveAttendance').click();
          });
          
          $('#btnClearOvertime').click(function() {
              $('#modalOvertimeHours').val(0);
              $('#modalOvertimeMinutes').val(0);
              $('#btnSaveAttendance').click();
          });

          // Add Punch and Modals logic
          $('#btnAddPunch').click(function() {
              var empId = $('#modalEmployeeId').val();
              var empName = $('#modalEmployeeDisplay option:selected').text();
              var date = $('#modalDate').val();
              
              if(!empId || !date) return;
              
              $('#addPunchEmpId').val(empId);
              $('#addPunchDateInput').val(date);
              $('#addPunchEmpName').text(empName);
              
              $('#addTimePunchModal').modal('show');
          });

          $('#btnInsertPunch').click(function() {
              var btn = $(this);
              btn.prop('disabled', true).text('...');
              $.ajax({
                  url: '{{ route("attendance.add-punch") }}',
                  type: 'POST',
                  data: $('#addPunchForm').serialize() + '&_token={{ csrf_token() }}',
                  success: function(res) {
                      $('#addTimePunchModal').modal('hide');
                      btn.prop('disabled', false).text('Insert');
                      // Reload the modal data
                      loadModalData($('#addPunchEmpId').val(), $('#modalDate').val(), $('#addPunchEmpName').text());
                  },
                  error: function(err) {
                      alert(err.responseJSON?.message || 'Error adding punch');
                      btn.prop('disabled', false).text('Insert');
                  }
              });
          });
          
          $(document).on('click', '.btn-punch-location', function() {
              var lat = $(this).data('lat');
              var lng = $(this).data('lng');
              var addressUrl = `https://maps.google.com/maps?q=${lat},${lng}&t=&z=15&ie=UTF8&iwloc=&output=embed`;
              $('#punchMapIframe').attr('src', addressUrl);
              $('#punchMapAddress').text(`Lat: ${lat}, Lng: ${lng}`);
              $('#punchLocationModal').modal('show');
          });

          var strikeIdToExempt = null;
          $(document).on('click', '.btn-exempt-strike', function() {
              strikeIdToExempt = $(this).data('id');
              $('#strikeExemptModal').modal('show');
          });

          $('#btnConfirmExempt').click(function() {
              if(!strikeIdToExempt) return;
              var btn = $(this);
              btn.prop('disabled', true).text('...');
              
              // Assuming there's a route for exempting strikes or we just mock it for now
              alert('Strike Exempt functionality ready on frontend. Needs backend API to process.');
              btn.prop('disabled', false).text('Exempt');
              $('#strikeExemptModal').modal('hide');
          });
      });
      </script>
<!-- Quick Replace Modal -->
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
                                <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeModalDate(-1)"><i class="ri-arrow-left-s-line"></i></button>
                                <input type="date" class="form-control form-control-sm border-0 fs-13 text-center fw-medium text-dark" id="modalDateDisplay" style="width: 140px; border-radius: 0;" onchange="loadModalData($('#modalEmployeeId').val(), this.value, $('#modalEmployeeDisplay option:selected').text())">
                                <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeModalDate(1)"><i class="ri-arrow-right-s-line"></i></button>
                            </div>
                            <div class="btn-group border border-secondary rounded overflow-hidden flex-grow-1">
                                <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeModalEmployee(-1)"><i class="ri-arrow-left-s-line"></i></button>
                                <select class="form-select form-select-sm border-0 fs-13 fw-medium text-dark text-uppercase" id="modalEmployeeDisplay" style="border-radius: 0;" onchange="loadModalData(this.value, $('#modalDateDisplay').val(), this.options[this.selectedIndex].text)">
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->user_id }}">{{ $emp->first_name }} {{ $emp->last_name }} [{{ $emp->employee_code }}]</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeModalEmployee(1)"><i class="ri-arrow-right-s-line"></i></button>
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
                                        @php
                                            $hasPresent = false;
                                            $hasAbsent = false;
                                            foreach($leaveTypes as $lt) {
                                                if (stripos($lt->name, 'Present') !== false) $hasPresent = true;
                                                if (stripos($lt->name, 'Absent') !== false) $hasAbsent = true;
                                            }
                                        @endphp
                                        @if(!$hasPresent)
                                            <option value="Present">Present</option>
                                        @endif
                                        @if(!$hasAbsent)
                                            <option value="Absent">Absent</option>
                                        @endif
                                        
                                        @foreach($leaveTypes as $lt)
                                            <option value="{{ $lt->name }}">{{ $lt->short_name ? $lt->short_name . ' - ' : '' }}{{ $lt->name }} ({{ $lt->is_paid ? 'Paid' : 'Unpaid' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3 align-items-center">
                                <div class="col-4">
                                    <div class="form-check d-flex align-items-center">
                                        <input class="form-check-input border-secondary mt-0" type="checkbox" name="half_day" id="modalHalfDay">
                                        <label class="form-check-label fs-13 text-dark ms-2 text-nowrap" for="modalHalfDay">Mark Half Day</label>
                                    </div>
                                </div>
                                <div class="col-8">
                                    <select class="form-select form-select-sm border-secondary text-dark fw-medium" name="half_day_status" id="modalHalfDayStatus" style="display: none;">
                                        @if(!$hasPresent)<option value="Present">Present</option>@endif
                                        @if(!$hasAbsent)<option value="Absent">Absent</option>@endif
                                        @foreach($leaveTypes as $lt)
                                            <option value="{{ $lt->name }}">{{ $lt->short_name ? $lt->short_name . ' - ' : '' }}{{ $lt->name }} ({{ $lt->is_paid ? 'Paid' : 'Unpaid' }})</option>
                                        @endforeach
                                    </select>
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
                                        <button type="button" id="btnAddPunch" class="btn btn-sm btn-soft-success rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; background-color: #e0f2f1; color: #009688;"><i class="ri-add-line fs-14"></i></button>
                                    </div>
                                    <div id="modalPunchesList" class="bg-light p-2 rounded border border-light" style="min-height: 50px;">
                                        <!-- Punches -->
                                        <div class="text-center text-muted fs-12 mt-2" id="modalNoPunches">Loading...</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="fs-13 fw-bold mb-2 text-dark">Time Strikes</label>
                                    <div id="modalTimeStrikes" class="bg-white border rounded p-2 text-success fs-13 fw-medium flex-column" style="border-color: #e0e0e0 !important; min-height: 50px;">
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
                                    <select class="form-select form-select-sm border-secondary text-dark" name="overtime_hours" id="modalOvertimeHours" style="width: 65px;">
                                        @for($i = 0; $i <= 24; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select> 
                                    <span class="fs-13 text-muted">hh</span>
                                    
                                    <select class="form-select form-select-sm border-secondary text-dark" name="overtime_minutes" id="modalOvertimeMinutes" style="width: 65px;">
                                        @for($i = 0; $i < 60; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select> 
                                    <span class="fs-13 text-muted">mm</span>
                                    <span class="fs-12 fw-bold text-dark flex-grow-1 text-center">System</span>
                                    <button type="button" id="btnSaveOvertime" class="btn btn-sm text-danger bg-soft-danger p-1 border-0" style="width:28px;height:28px;"><i class="ri-save-line fs-15"></i></button>
                                    <button type="button" id="btnClearOvertime" class="btn btn-sm text-danger bg-soft-danger p-1 border-0" style="width:28px;height:28px;"><i class="ri-delete-bin-line fs-15"></i></button>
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
<div class="modal fade" id="addTimePunchModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg" style="border: 2px solid #009688 !important; box-shadow: 0 10px 30px rgba(0,150,136,0.3) !important;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fs-15 fw-bold">Add Time Punch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <form id="addPunchForm">
                    <input type="hidden" name="employee_id" id="addPunchEmpId">
                    
                    <div class="row mb-3">
                        <div class="col-md-4"><label class="fs-13 text-muted">Employee Name</label></div>
                        <div class="col-md-8"><span class="fs-13 fw-bold" id="addPunchEmpName"></span></div>
                    </div>
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="fs-13 text-muted mb-0">Punch Date <span class="text-danger">*</span></label></div>
                        <div class="col-md-8">
                            <input type="date" class="form-control form-control-sm border-secondary" name="punch_date" id="addPunchDateInput" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="fs-13 text-muted mb-0">Punch Time <span class="text-danger">*</span><br><small>(24-Hour format)</small></label></div>
                        <div class="col-md-8 d-flex gap-2">
                            <select class="form-select form-select-sm border-secondary" name="punch_hour" required>
                                @for($i=0; $i<=23; $i++) <option value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}</option> @endfor
                            </select>
                            <span class="fs-15 fw-bold">:</span>
                            <select class="form-select form-select-sm border-secondary" name="punch_minute" required>
                                @for($i=0; $i<=59; $i++) <option value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}</option> @endfor
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-4 align-items-center">
                        <div class="col-md-4"><label class="fs-13 text-muted mb-0">Remarks</label></div>
                        <div class="col-md-8">
                            <input type="text" class="form-control form-control-sm border-secondary" name="punch_remarks">
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger btn-sm px-4 ms-2" id="btnInsertPunch" style="background-color: #d32f2f;">Insert</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="quickReplaceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header p-3 bg-light">
                <h5 class="modal-title">Quick Replace</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('attendance.monthly.quick-replace') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted fs-13 mb-4">Replace attendance for entire month with this action. Attendance will be marked as 'Manually Updated' and time data will be ignored on recalculation.</p>
                    
                    @if(isset($selectedEmployee))
                    <div class="row mb-3">
                        <div class="col-md-4"><label class="form-label text-muted">Period</label></div>
                        <div class="col-md-8">
                            <input type="text" class="form-control-plaintext py-0 fw-medium" readonly name="month_year" value="{{ date('M-Y', strtotime($monthYear.'-01')) }}">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4"><label class="form-label text-muted">Employee</label></div>
                        <div class="col-md-8">
                            <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id }}">
                            <input type="text" class="form-control-plaintext py-0 fw-medium text-uppercase" readonly value="{{ $selectedEmployee->first_name }} {{ $selectedEmployee->last_name }} [{{ $selectedEmployee->employee_code }}]">
                        </div>
                    </div>
                    @endif
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="form-label text-muted mb-0">Existing</label></div>
                        <div class="col-md-8">
                            <select name="existing_status" class="form-select" required>
                                <option value="">- Select -</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                                <option value="Holiday">Holiday</option>
                                <option value="Week Off">Week Off</option>
                                <option value="Half Day">Half Day</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="form-label text-muted mb-0">New</label></div>
                        <div class="col-md-8">
                            <select name="new_status" class="form-select" required>
                                <option value="">- Select -</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                                <option value="Holiday">Holiday</option>
                                <option value="Week Off">Week Off</option>
                                <option value="Half Day">Half Day</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</button>
                    <button type="submit" class="btn btn-warning"><i class="ri-flashlight-line align-middle me-1"></i> Replace</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Location Map Modal -->
<div class="modal fade" id="punchLocationModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fs-15 fw-bold">Punch Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <iframe id="punchMapIframe" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <p class="text-muted fs-12 mt-2 text-center" id="punchMapAddress"></p>
            </div>
        </div>
    </div>
</div>

<!-- Strike Exempt Modal -->
<div class="modal fade" id="strikeExemptModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header p-3 bg-warning-subtle text-warning">
                <h5 class="modal-title fs-14"><i class="ri-question-fill align-middle me-1"></i> Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-4 fw-medium text-dark">Are you sure you want to exempt this strike?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning btn-sm px-4" id="btnConfirmExempt">Exempt</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
