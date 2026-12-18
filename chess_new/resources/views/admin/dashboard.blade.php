
<!DOCTYPE html>
<html lang="en">


<body class="">
  <div class="wrapper ">
<x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
      <div class="content">
       @php
    use App\Models\Student;
    use App\Models\Coach;
    use App\Models\Enquiry;
    use App\Models\Batch;
    use App\Models\DashboardSetting;
    $settings = DashboardSetting::first();

    // Only count active students and active coaches
    $studentCount = Student::where('status', 'active')->count();
    $coachCount   = Coach::where('is_active', 1)->count();
    $contactCount = Enquiry::count();
    $batchCount   = Batch::count();
 
@endphp
@php
    $isAdmin = Auth::user()->user_type == 'admin';
    $isCoach = Auth::user()->user_type == 'coach' || Auth::user()->user_type == 'Coach';
    $permission = Auth::user()->staffDetail?->role?->permission;
@endphp



<div class="row mb-4">
    <div class="col-md-8">
        <div class="today-schedule-wrapper" style="background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); border-radius: 12px; padding: 15px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid rgba(255,255,255,0.6); height: 100%;">
            
            <!-- Header -->
            <div class="d-flex align-items-center mb-3">
                <h6 class="mb-0" style="font-weight: 700; color: #2c3e50; font-family: 'Inter', sans-serif;">
                    <i class="fa fa-calendar-check-o text-primary mr-2"></i> Today's Schedule Overview
                </h6>
                <span class="badge badge-pill badge-success ml-auto" style="background: #28a745; box-shadow: 0 2px 5px rgba(40,167,69,0.3);">{{ count($todayClasses) }} Classes</span>
            </div>
            
            <!-- Responsive Grid Container with Vertical Scroll -->
            <div class="schedule-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; max-height: 320px; overflow-y: auto; overflow-x: hidden; padding-bottom: 8px; scrollbar-width: thin; padding-right: 10px;">
                @forelse($todayClasses as $class)
                    @php
                        $isCancelled = in_array($class->status, ['cancelled_by_coach', 'cancelled_by_student', 'admin_cancelled']);
                        $isUnassigned = is_null($class->user_id);
                        $borderColor = $isCancelled ? '#ff4d4f' : '#28a745';
                        $iconColor = $isCancelled ? '#ff4d4f' : '#28a745';
                        
                        if ($isUnassigned && !$isCancelled) {
                            $hoursLeft = \Carbon\Carbon::now()->diffInHours(\Carbon\Carbon::parse($class->schedule_date . ' ' . $class->schedule_time), false);
                            if ($hoursLeft <= 2) {
                                $borderColor = '#dc3545'; // Red
                                $iconColor = '#dc3545';
                            } else {
                                $borderColor = '#ffc107'; // Yellow
                                $iconColor = '#ffc107';
                            }
                        }
                        
                        $startTime = \Carbon\Carbon::parse($class->schedule_time)->format('h:i A');
                        $endTime = \Carbon\Carbon::parse($class->schedule_time)->addMinutes(60)->format('h:i A');
                    @endphp
                    
                    <div class="schedule-mini-card" style="background: #ffffff; border-radius: 8px; border-left: 4px solid {{ $borderColor }}; padding: 12px 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                        
                        <!-- Top Row: Time & Status -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span style="font-size: 0.75rem; font-weight: 700; color: #8c8c8c; letter-spacing: 0.5px;">
                                <i class="fa fa-clock-o mr-1"></i> {{ $startTime }} - {{ $endTime }}
                            </span>
                            @if($isCancelled)
                                <span class="badge badge-danger" style="font-size: 0.65rem; background: #ffe5e5; color: #ff4d4f; border: 1px solid #ff4d4f;">Cancelled</span>
                            @elseif($isUnassigned)
                                <span class="badge badge-warning" style="font-size: 0.65rem; background: #fff8e5; color: #ffc107; border: 1px solid #ffc107;">Unassigned</span>
                            @endif
                        </div>
                        
                        <!-- Middle Row: Class Name -->
                        <div style="font-size: 0.95rem; font-weight: 600; color: #333; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; {{ $isCancelled ? 'text-decoration: line-through; opacity: 0.7;' : '' }}" title="{{ $class->class_name }}">
                            {{ $class->class_name }}
                        </div>
                        
                        <!-- Bottom Row: Coach Name -->
                        <div style="font-size: 0.8rem; color: #666; font-weight: 500;" class="d-flex justify-content-between align-items-center">
                            <div>
                                @if($isUnassigned && !$isCancelled)
                                    <i class="fa fa-exclamation-triangle mr-1" style="color: {{ $iconColor }};"></i> Unassigned
                                @else
                                    <i class="fa fa-user-circle-o mr-1" style="color: {{ $iconColor }};"></i> {{ $class->coach->full_name ?? 'Coach' }}
                                @endif
                            </div>
                            @if(!$isCancelled && !empty($class->zoom_join_url) && !$isUnassigned)
                                <button type="button" class="btn btn-sm btn-outline-info" style="padding: 2px 6px; font-size: 0.7rem;" onclick="navigator.clipboard.writeText('{{ $class->zoom_join_url }}'); alert('Meeting link copied!');" title="Copy Meeting Link">
                                    <i class="fa fa-copy"></i> Copy
                                </button>
                            @elseif($isUnassigned && !$isCancelled && $isAdmin)
                                <button type="button" class="btn btn-sm text-white" style="background: {{ $iconColor }}; padding: 2px 8px; font-size: 0.7rem; border: none; border-radius: 4px;" data-toggle="modal" data-target="#assignCoachModal{{ $class->id }}">
                                    Assign
                                </button>
                            @endif
                        </div>
                    </div>

                    @if($isUnassigned && !$isCancelled && $isAdmin)
                    <div class="modal fade" id="assignCoachModal{{ $class->id }}" tabindex="-1" role="dialog">
                      <div class="modal-dialog" role="document">
                        <form action="{{ route('admin.schedule.assign_coach', $class->id) }}" method="POST">
                            @csrf
                            <div class="modal-content text-dark">
                              <div class="modal-header bg-light">
                                <h5 class="modal-title font-weight-bold"><i class="fa fa-user-plus text-primary"></i> Assign Coach</h5>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                              </div>
                              <div class="modal-body text-left">
                                <p>Select an available coach for <strong>{{ $class->class_name }}</strong> ({{ $startTime }}).</p>
                                <div class="form-group">
                                    <label>Available Coaches (For this slot)</label>
                                    <select class="form-control" name="user_id" required>
                                        <option value="">-- Select Available Coach --</option>
                                        @if(isset($availableCoachesMap[$class->id]))
                                            @foreach($availableCoachesMap[$class->id] as $coach)
                                                <option value="{{ $coach->user_id }}">{{ $coach->full_name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @if(isset($availableCoachesMap[$class->id]) && count($availableCoachesMap[$class->id]) == 0)
                                        <small class="text-danger mt-1 d-block"><i class="fa fa-warning"></i> No coaches are available for this time slot.</small>
                                    @endif
                                </div>
                                
                                <div class="mt-4 pt-3 border-top">
                                    <p class="small text-muted mb-2">If no coach is available, you can cancel this class entirely.</p>
                                    <button type="submit" name="action" value="cancel_class" class="btn btn-danger btn-sm" formnovalidate onclick="return confirm('Are you sure you want to cancel this class?');">Cancel Class</button>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                                <button type="submit" name="action" value="assign" class="btn btn-primary btn-sm">Assign & Save</button>
                              </div>
                            </div>
                        </form>
                      </div>
                    </div>
                    @endif

                @empty
                    <div class="text-muted small py-2 px-3" style="background: #fff; border-radius: 8px; width: 100%;">
                        <i class="fa fa-info-circle mr-1"></i> No classes scheduled for today.
                    </div>
                @endforelse
            </div>
            
            <style>
                .schedule-grid::-webkit-scrollbar {
                    width: 6px;
                }
                .schedule-grid::-webkit-scrollbar-track {
                    background: transparent;
                }
                .schedule-grid::-webkit-scrollbar-thumb {
                    background-color: rgba(0,0,0,0.1);
                    border-radius: 10px;
                }
                .schedule-mini-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
                }
                .schedule-mini-card {
                    transition: all 0.2s ease-in-out;
                }
            </style>
        </div>
    </div>

    <!-- Coach Availability Calendar -->
    <div class="col-md-4">
        <div class="availability-calendar-wrapper" style="background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); border-radius: 12px; padding: 15px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid rgba(255,255,255,0.6); height: 100%;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="mb-0" style="font-weight: 700; color: #2c3e50; font-family: 'Inter', sans-serif; font-size: 0.95rem;">
                    <i class="fa fa-users text-primary mr-1"></i> Coach Availability
                </h6>
                @if(!$isCoach)
                    <div style="min-width: 140px; max-width: 175px;">
                        <select id="coachCalendarSelect" class="form-control form-control-sm" style="font-size: 0.8rem; height: 30px; border-radius: 6px; border: 1px solid #ced4da; font-weight: 600; padding: 2px 8px; background-color: #fff; cursor: pointer;">
                            <option value="all">👥 All Coaches</option>
                            @if(isset($activeCoaches))
                                @foreach($activeCoaches as $c)
                                    <option value="{{ $c->id }}">{{ $c->full_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                @else
                    <span class="badge badge-light border px-2 py-1" style="font-size: 0.8rem; color: #1e293b; background: #fff; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <i class="fa fa-user-tie text-primary mr-1"></i> {{ $currentCoach->full_name ?? Auth::user()->name }}
                    </span>
                @endif
            </div>
            
            <div class="d-flex align-items-center justify-content-between" style="font-size: 0.82rem; color: #666; margin-bottom: 8px;">
                <div>
                    <span class="badge badge-success mr-1" style="background-color: #28a745; width: 10px; height: 10px; padding: 0; display: inline-block; vertical-align: middle; border-radius: 2px;"></span> 
                    <span id="calLegendAvailable">{{ $isCoach ? 'Available' : 'All Available' }}</span>
                    &nbsp;&nbsp;
                    <span class="badge badge-danger mr-1" style="background-color: #dc3545; width: 10px; height: 10px; padding: 0; display: inline-block; vertical-align: middle; border-radius: 2px;"></span> 
                    <span id="calLegendLeave">{{ $isCoach ? 'On Leave' : 'Someone on Leave' }}</span>
                </div>
                <div class="text-muted small font-weight-bold" style="font-size: 0.75rem;">
                    {{ \Carbon\Carbon::now()->format('M Y') }}
                </div>
            </div>
            
            <div class="calendar-mini mt-1" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px; text-align: center;">
                <div style="font-size: 0.7rem; font-weight: bold; color: #888;">Sun</div>
                <div style="font-size: 0.7rem; font-weight: bold; color: #888;">Mon</div>
                <div style="font-size: 0.7rem; font-weight: bold; color: #888;">Tue</div>
                <div style="font-size: 0.7rem; font-weight: bold; color: #888;">Wed</div>
                <div style="font-size: 0.7rem; font-weight: bold; color: #888;">Thu</div>
                <div style="font-size: 0.7rem; font-weight: bold; color: #888;">Fri</div>
                <div style="font-size: 0.7rem; font-weight: bold; color: #888;">Sat</div>
                
                @php
                    $startOfMonth = \Carbon\Carbon::now()->startOfMonth();
                    $daysInMonth = $startOfMonth->daysInMonth;
                    $startDayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)
                    
                    // empty spaces for first week
                    for($i=0; $i<$startDayOfWeek; $i++) {
                        echo '<div></div>';
                    }
                    
                    for($day=1; $day<=$daysInMonth; $day++) {
                        $dateStr = \Carbon\Carbon::now()->format('Y-m-') . str_pad($day, 2, '0', STR_PAD_LEFT);
                        $isToday = $dateStr == \Carbon\Carbon::today()->format('Y-m-d');
                        
                        if ($isCoach && $currentCoach) {
                            $coachLeaves = isset($allLeavesData[$dateStr]) ? array_filter($allLeavesData[$dateStr], function($l) use ($currentCoach) {
                                return $l['coach_id'] == $currentCoach->id;
                            }) : [];
                            $hasLeave = count($coachLeaves) > 0;
                            $bgColor = $hasLeave ? '#dc3545' : '#28a745';
                            if ($hasLeave) {
                                $firstL = reset($coachLeaves);
                                $tooltip = 'On Leave: ' . $firstL['time'] . (!empty($firstL['reason']) ? ' (' . $firstL['reason'] . ')' : '');
                            } else {
                                $tooltip = 'Available';
                            }
                        } else {
                            $hasLeave = isset($calendarLeaves[$dateStr]) && count($calendarLeaves[$dateStr]) > 0;
                            $bgColor = $hasLeave ? '#dc3545' : '#28a745';
                            $tooltip = $hasLeave ? implode(', ', $calendarLeaves[$dateStr]) : 'All Available';
                        }
                        
                        $border = $isToday ? 'border: 2px solid #000;' : '';
                        
                        echo '<div class="cal-day-cell" id="calDay-'.$dateStr.'" data-date="'.$dateStr.'" data-day="'.$day.'" title="'.$tooltip.'" style="background-color: '.$bgColor.'; color: white; border-radius: 4px; padding: 5px 0; font-size: 0.8rem; cursor: pointer; transition: all 0.2s ease; '.$border.'">'.$day.'</div>';
                    }
                @endphp
            </div>
            <div class="mt-3 text-center">
                <small class="text-muted" id="calHelpText">
                    <i class="fa fa-info-circle"></i> 
                    @if($isCoach)
                        Hover over a red date to see your leave details.
                    @else
                        Hover over a red date to see which coaches are on leave.
                    @endif
                </small>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const leavesData = @json($allLeavesData ?? []);
    const coachSelect = document.getElementById('coachCalendarSelect');
    const legendAvailable = document.getElementById('calLegendAvailable');
    const legendLeave = document.getElementById('calLegendLeave');
    const helpText = document.getElementById('calHelpText');

    if (coachSelect) {
        coachSelect.addEventListener('change', function() {
            const selectedVal = this.value;
            const selectedOption = this.options[this.selectedIndex];
            const selectedText = selectedOption ? selectedOption.text.replace(/^[^\w\s]+/, '').trim() : '';
            
            const cells = document.querySelectorAll('.cal-day-cell');
            cells.forEach(function(cell) {
                const dateStr = cell.getAttribute('data-date');
                const dayLeaves = leavesData[dateStr] || [];

                if (selectedVal === 'all') {
                    // All coaches mode (Original functionality)
                    if (dayLeaves.length > 0) {
                        cell.style.backgroundColor = '#dc3545';
                        const coachList = dayLeaves.map(function(item) {
                            return item.coach_name + ' (' + item.time + ')';
                        }).join(', ');
                        cell.setAttribute('title', coachList);
                    } else {
                        cell.style.backgroundColor = '#28a745';
                        cell.setAttribute('title', 'All Available');
                    }
                } else {
                    // Specific coach selected
                    const coachId = parseInt(selectedVal, 10);
                    const coachLeave = dayLeaves.find(function(item) {
                        return parseInt(item.coach_id, 10) === coachId;
                    });

                    if (coachLeave) {
                        cell.style.backgroundColor = '#dc3545';
                        let tip = selectedText + ' on Leave (' + coachLeave.time + ')';
                        if (coachLeave.reason) {
                            tip += ' - ' + coachLeave.reason;
                        }
                        cell.setAttribute('title', tip);
                    } else {
                        cell.style.backgroundColor = '#28a745';
                        cell.setAttribute('title', selectedText + ': Available');
                    }
                }
            });

            if (selectedVal === 'all') {
                if (legendAvailable) legendAvailable.innerText = 'All Available';
                if (legendLeave) legendLeave.innerText = 'Someone on Leave';
                if (helpText) helpText.innerHTML = '<i class="fa fa-info-circle"></i> Hover over a red date to see which coaches are on leave.';
            } else {
                if (legendAvailable) legendAvailable.innerText = selectedText + ' Available';
                if (legendLeave) legendLeave.innerText = selectedText + ' on Leave';
                if (helpText) helpText.innerHTML = '<i class="fa fa-info-circle"></i> Hover over a red date to see leave details for ' + selectedText + '.';
            }
        });
    }
});
</script>

<div class="row">
  <!-- Student -->
      @if($isAdmin )
  <div class="col-lg-3 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-body">
        <div class="row">
          <div class="col-5 col-md-4">
            <div class="icon-big text-center icon-warning">
              <i class="nc-icon nc-single-02 text-warning"></i>
            </div>
          </div>
          <div class="col-7 col-md-8">
            <div class="numbers">
              <p class="card-category">Active Students</p>
              <p class="card-title">{{ $studentCount }}</p>
            </div>
          </div>
        </div>
      </div>
  
    </div>
  </div>
      @endif

  <!-- Coach -->
      @if($isAdmin )
  <div class="col-lg-3 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-body">
        <div class="row">
          <div class="col-5 col-md-4">
            <div class="icon-big text-center icon-warning">
              <i class="nc-icon nc-badge text-success"></i>
            </div>
          </div>
          <div class="col-7 col-md-8">
            <div class="numbers">
              <p class="card-category">Active Coaches</p>
              <p class="card-title">{{ $coachCount }}</p>
            </div>
          </div>
        </div>
      </div>
     
    </div>
  </div>
@endif
  <!-- Contacts -->
   @if($isAdmin )
  <div class="col-lg-3 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-body">
        <div class="row">
          <div class="col-5 col-md-4">
            <div class="icon-big text-center icon-warning">
              <i class="nc-icon nc-email-85 text-danger"></i>
            </div>
          </div>
          <div class="col-7 col-md-8">
            <div class="numbers">
              <p class="card-category">Contacts</p>
              <p class="card-title">{{ $contactCount }}</p>
            </div>
          </div>
        </div>
      </div>
   
    </div>
  </div>
  @endif

  <!-- Batch -->
     @if($isAdmin )
  <div class="col-lg-3 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-body">
        <div class="row">
          <div class="col-5 col-md-4">
            <div class="icon-big text-center icon-warning">
              <i class="nc-icon nc-laptop text-primary"></i>
            </div>
          </div>
          <div class="col-7 col-md-8">
            <div class="numbers">
              <p class="card-category">Batch</p>
              <p class="card-title">{{ $batchCount }}</p>
            </div>
          </div>
        </div>
      </div>
     
    </div>
  </div>
  @endif
</div>
 

  <div class="row mt-4">

     @if(session('success'))
        <div class="col-md-12">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        </div>
    @endif

    <!-- Coach Coordinator -->
     @if($isAdmin )
    <div class="col-md-6 mb-4">

        <div class="card main-card">

            <div class="card-header">
                <h5 class="card-title mb-0 font-weight-bold text-dark">
                    <i class="fa fa-user-tie text-primary mr-2"></i>Coach Class Coordinator
                </h5>
            </div>

            <div class="card-body">

                <form action="{{ route('update.coordinator') }}" method="POST">
                    @csrf

                    <input type="hidden" name="type" value="coach">

                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">Coordinator Name <span class="text-danger">*</span></label>

                        <input type="text"
                               name="coordinator_name"
                               class="form-control"
                               value="{{ $coachCoordinator->coordinator_name ?? '' }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">Coordinator Mobile <span class="text-danger">*</span></label>

                        <input type="text"
                               name="coordinator_phone"
                               class="form-control"
                               value="{{ $coachCoordinator->coordinator_phone ?? '' }}" required>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save mr-1"></i> Update Coach Coordinator
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>
    @endif

    <!-- Student Coordinator -->
       @if($isAdmin)
    <div class="col-md-6 mb-4">

        <div class="card main-card">

            <div class="card-header">
                <h5 class="card-title mb-0 font-weight-bold text-dark">
                    <i class="fa fa-user-graduate text-primary mr-2"></i>Student Class Coordinator
                </h5>
            </div>

            <div class="card-body">

                <form action="{{ route('update.coordinator') }}" method="POST">
                    @csrf

                    <input type="hidden" name="type" value="student">

                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">Select Target (Global or Batch-wise)</label>
                        <select name="batch_id" class="form-control">
                            <option value="">-- Update for All Academy Students (Global) --</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}">Update for Batch: {{ $batch->batch_name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted mt-1 d-block"><i class="fa fa-info-circle"></i> Selecting a batch updates the number specifically for students currently in that batch.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">Coordinator Name <span class="text-danger">*</span></label>

                        <input type="text"
                               name="coordinator_name"
                               class="form-control"
                               value="{{ $studentCoordinator->coordinator_name ?? '' }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold small">Coordinator Mobile <span class="text-danger">*</span></label>

                        <input type="text"
                               name="coordinator_phone"
                               class="form-control"
                               value="{{ $studentCoordinator->coordinator_phone ?? '' }}" required>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save mr-1"></i> Update Student Coordinator
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>
    @endif

</div>
@if($isAdmin)

    {{-- Your current dashboard code --}}
    <div class="row">
        ....
    </div>

@elseif(isset($staff))

<div class="row">
    <div class="col-md-12">

        <div class="card">
            <div class="card-header">
                <h4>Staff Profile</h4>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $staff->first_name }}"
                                   readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $staff->last_name }}"
                                   readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $staff->mobile_no }}"
                                   readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Gender</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $staff->gender }}"
                                   readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $staff->city }}"
                                   readonly>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>State</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $staff->state }}"
                                   readonly>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Address</label>
                            <textarea class="form-control" readonly>{{ $staff->address }}</textarea>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endif


      </div>

    </div>
  </div>

