<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>
   Admin Dashboard | Veerangna Chess Academy 
  </title>
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
  <!-- Fonts and icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- CSS Files -->
  <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/css/dashboard.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/css/unified-tables.css')}}?v={{ time() }}" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="{{asset('assets/demo/demo.css')}}" rel="stylesheet" />
  <style>
      /* Sidebar link default */
/*.nav li a {*/
  /*color: #ffffff; */
/*  display: flex;*/
/*  align-items: center;*/
/*  padding: 10px 15px;*/
/*  border-radius: 8px;*/
/*  transition: all 0.3s ease;*/
/*}*/

/* Active background color */
/*.nav li.active a {*/
  /*background-color: #b3976d; */
/*  color: #fff !important;*/
/*  box-shadow: 0 4px 10px rgba(29, 140, 248, 0.4);*/
/*}*/

/* Active icon + text color */
/*.nav li.active a i,*/
/*.nav li.active a p {*/
/*  color: #fff !important;*/
/*}*/

/* Hover effect (your requested color #b3976d) */
/*.nav li:not(.active) a:hover {*/
/*  background-color: #b3976d;*/
/*  color: #fff;*/
/*  box-shadow: 0 4px 10px rgba(179, 151, 109, 0.4);*/
/*}*/

/* Hover icons also white */
/*.nav li:not(.active) a:hover i,*/
/*.nav li:not(.active) a:hover p {*/
/*  color: #fff !important;*/
/*}*/


/**/
/* Sidebar Width & Layout Standard */
@media (min-width: 992px) {
  .sidebar,
  .off-canvas-sidebar,
  .sidebar .sidebar-wrapper,
  .off-canvas-sidebar .sidebar-wrapper {
    width: 290px !important;
  }
  .main-panel {
    width: calc(100% - 290px) !important;
  }
}

/* Sidebar Background Premium Dark */
.sidebar,
.sidebar .sidebar-wrapper {
  background: #1e1e2f !important; /* deep dark purple-grey */
}

/* Sidebar Navigation Items - Single Line Fit */
.sidebar .nav,
.nav {
  margin-top: 15px !important;
}

.sidebar .nav li,
.nav li {
  margin: 0 !important;
}

.sidebar .nav li a,
.nav li a {
  color: #ffffff !important;
  display: flex !important;
  align-items: center !important;
  padding: 9px 12px !important;
  margin: 3px 6px !important;
  border-radius: 8px !important;
  font-weight: 500 !important;
  transition: all 0.2s ease-in-out !important;
  font-size: 12.5px !important;
  white-space: nowrap !important;
  line-height: normal !important;
  opacity: 0.88 !important;
}

/* Sidebar Navigation Text - Single Line Always */
.sidebar .nav li a p,
.nav li a p,
.sidebar .nav p {
  color: #ffffff !important;
  margin: 0 !important;
  padding: 0 !important;
  white-space: nowrap !important;
  font-size: 12.5px !important;
  font-weight: 600 !important;
  text-transform: uppercase !important;
  letter-spacing: 0.2px !important;
  line-height: 1.2 !important;
  overflow: visible !important;
  text-overflow: clip !important;
  flex: 1 !important;
}

/* Icons Consistent Alignment */
.sidebar .nav li a i,
.nav li a i,
.sidebar .nav i {
  font-size: 16px !important;
  color: #ffffff !important;
  margin-right: 10px !important;
  width: 20px !important;
  text-align: center !important;
  flex-shrink: 0 !important;
  line-height: 1 !important;
  float: none !important;
}

/* Hover Effect – Premium Gold */
.sidebar .nav li:not(.active) a:hover,
.nav li:not(.active) a:hover {
  background: #b3976d !important;
  color: #ffffff !important;
  opacity: 1 !important;
  box-shadow: 0 4px 12px rgba(179, 151, 109, 0.35) !important;
}

.sidebar .nav li:not(.active) a:hover i,
.sidebar .nav li:not(.active) a:hover p,
.nav li:not(.active) a:hover i,
.nav li:not(.active) a:hover p {
  color: #ffffff !important;
}

/* Active State – Golden Highlight */
.sidebar .nav li.active a,
.nav li.active a {
  background: #b3976d !important;
  color: #ffffff !important;
  font-weight: 600 !important;
  opacity: 1 !important;
  box-shadow: 0 4px 12px rgba(179, 151, 109, 0.45) !important;
}

.sidebar .nav li.active a i,
.sidebar .nav li.active a p,
.nav li.active a i,
.nav li.active a p {
  color: #ffffff !important;
}

/* Logo Area - Exactly 64px Height matching Top Navbar */
.sidebar .logo,
.logo {
  background: #151522 !important;
  height: 64px !important;
  min-height: 64px !important;
  max-height: 64px !important;
  padding: 0 18px !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
  display: flex !important;
  align-items: center !important;
  gap: 12px !important;
  box-sizing: border-box !important;
}

.sidebar .logo a.logo-mini {
  margin: 0 !important;
  padding: 0 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  float: none !important;
}

.sidebar .logo .logo-image-small {
  width: 32px !important;
  height: 32px !important;
}

.sidebar .logo .logo-image-small img {
  width: 100% !important;
  height: 100% !important;
  object-fit: contain !important;
}

.sidebar .logo a.logo-normal,
.logo-normal {
  margin: 0 !important;
  padding: 0 !important;
  font-size: 15px !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  letter-spacing: 0.4px !important;
  white-space: nowrap !important;
  float: none !important;
  display: block !important;
}
  </style>
</head>
@php $user = Auth::user(); $permission = null; if($user->user_type == 'staff'){ $permission = \App\Models\Permission::where( 'role_id', $user->role_id )->first(); } @endphp
    <div class="sidebar" data-color="white" data-active-color="danger">
      <div class="logo">
        <a href="" class="simple-text logo-mini">
          <div class="logo-image-small">
            <img src="{{asset('frontend/images/new_header_logo.png')}}">
          </div>
          <!-- <p>CT</p> -->
        </a>
        <a href="#" class="simple-text logo-normal">
          Veerangna Chess
          <!-- <div class="logo-image-big">
            <img src="../assets/img/logo-big.png">
          </div> -->
        </a>
      </div>
      <div class="sidebar-wrapper"style="  background: #1e1e2f !important;">
   <ul class="nav">
 @if(Auth::user()->user_type == "admin")
   <li class="{{ Request::is('admin-dashboard') ? 'active' : '' }}">
    <a href="{{ url('admin-dashboard') }}">
      <i class="nc-icon nc-single-02"></i>
      <p>Dashboard</p>
    </a>
  </li>
    <li class="{{ Request::is('staff') ? 'active' : '' }}">
    <a href="{{ url('staff') }}">
      <i class="nc-icon nc-single-02"></i>
      <p>Staff</p>
    </a>
  </li>
  
  <li class="{{ Request::is('students') ? 'active' : '' }}">
    <a href="{{ url('students') }}">
      <i class="nc-icon nc-single-02"></i>
      <p>Student Registration</p>
    </a>
  </li>

  <li class="{{ Request::is('attendance') ? 'active' : '' }}">
    <a href="{{ route('attendance.index') }}">
        <i class="nc-icon nc-chart-bar-32"></i>
        <p>Student Attendance</p>
    </a>
</li>

  <li class="{{ Request::is('coach') ? 'active' : '' }}">
    <a href="{{ url('coach') }}">
      <i class="nc-icon nc-hat-3"></i>
      <p>Coach Registration</p>
    </a>
  </li>

  <li class="{{ Request::is('schedule-class') ? 'active' : '' }}">
    <a href="{{ url('schedule-class') }}">
      <i class="nc-icon nc-time-alarm"></i>
      <p>Class Schedule Lineup</p>
    </a>
  </li>

  <li class="{{ Request::is('admin/coach-schedule') ? 'active' : '' }}">
    <a href="{{ route('admin.coach-schedule') }}">
        <i class="nc-icon nc-calendar-60"></i>
        <p>Coach Schedule</p>
    </a>
</li>

<li class="{{ Request::is('admin/all-coach-availability') ? 'active' : '' }}">
    <a href="{{ route('admin.coach.availability') }}">
        <i class="fa fa-calendar"></i>
        <p>Coach Availability</p>
    </a>
</li>

  <li class="{{ Request::is('batch') ? 'active' : '' }}">
    <a href="{{ url('batch') }}">
      <i class="nc-icon nc-bullet-list-67"></i>
      <p>Batches</p>
    </a>
  </li>

  <li class="{{ Request::is('admin/monthly-class-logs') ? 'active' : '' }}">
    <a href="{{ url('admin/monthly-class-logs') }}">
        <i class="nc-icon nc-calendar-60"></i>
        <p>Monthly Class Logs</p>
    </a>
</li>

  <li class="{{ Request::is('admin/auto-recordings') ? 'active' : '' }}">
    <a href="{{ route('admin.auto.recordings') }}">
      <i class="nc-icon nc-button-play"></i>
      <p>Completed Class</p>
    </a>
  </li>

  <li class="{{ Request::is('admin/completed-classes') ? 'active' : '' }}">
    <a href="{{ url('/admin/completed-classes') }}">
      <i class="nc-icon nc-check-2"></i>
      <p>Completed Class by Coach</p>
    </a>
  </li>


  <li class="{{ Request::is('admin-back-enquiry') ? 'active' : '' }}">
    <a href="{{ url('admin-back-enquiry') }}">
      <i class="nc-icon nc-email-85"></i>
      <p>Student Enquiry</p>
    </a>
  </li>
<li class="{{ Request::is('fees') ? 'active' : '' }}">
    <a href="{{ url('fees') }}">
      <i class="nc-icon nc-hat-3"></i>
      <p>Manage Fees</p>
    </a>
  </li>
  <li class="{{ Request::is('admin-assignments') ? 'active' : '' }}">
    <a href="{{ url('admin-assignments') }}">
      <i class="nc-icon nc-paper"></i>
      <p>Assignment</p>
    </a>
  </li>
  
  <li class="{{ Request::is('admin-syllabus') ? 'active' : '' }}">
    <a href="{{ route('syllabus.index') }}">
        <i class="nc-icon nc-paper"></i>
        <p>Syllabus</p>
    </a>

</li>

<li class="{{ Request::is('admin-pgn-library') ? 'active' : '' }}">
    <a href="{{ url('admin-pgn-library') }}">
        <i class="nc-icon nc-cloud-download-93"></i>
        <p>PGN Library</p>
    </a>
</li>

<li class="{{ Request::is('admin-test-links') ? 'active' : '' }}">
    <a href="{{ url('admin-test-links') }}">
        <i class="nc-icon nc-paper"></i>
        <p>Test Links</p>
    </a>
</li>

<li class="{{ Request::is('admin-study-materials') ? 'active' : '' }}">
    <a href="{{ url('admin-study-materials') }}">
        <i class="nc-icon nc-book-bookmark"></i>
        <p>Study Materials</p>
    </a>
</li>



  <li class="{{ Request::is('roles') ? 'active' : '' }}">
    <a href="{{ url('roles') }}">
      <i class="nc-icon nc-paper"></i>
      <p>roles</p>
    </a>
  </li>
    

@elseif(Auth::user()->user_type == 'staff')

@php
    $permission = Auth::user()->staffDetail?->role?->permission;
@endphp

<li class="{{ Request::is('admin-dashboard') ? 'active' : '' }}">
    <a href="{{ url('admin-dashboard') }}">
        <i class="nc-icon nc-single-02"></i>
        <p>Dashboard</p>
    </a>
</li>

@if($permission?->staff_view == 1 || $permission?->staff_view_all == 1)
<li class="{{ Request::is('staff') ? 'active' : '' }}">
    <a href="{{ url('staff') }}">
        <i class="nc-icon nc-single-02"></i>
        <p>Staff</p>
    </a>
</li>
@endif

@if($permission?->student_view == 1 || $permission?->student_view_all == 1)
<li class="{{ Request::is('students') ? 'active' : '' }}">
    <a href="{{ url('students') }}">
        <i class="nc-icon nc-single-02"></i>
        <p>Student Registration</p>
    </a>
</li>
@endif

@if($permission?->attendance_view == 1 || $permission?->attendance_view_all == 1)
<li class="{{ Request::is('attendance') ? 'active' : '' }}">
    <a href="{{ route('attendance.index') }}">
        <i class="nc-icon nc-chart-bar-32"></i>
        <p>Student Attendance</p>
    </a>
</li>
@endif

@if($permission?->coach_view == 1 || $permission?->coach_view_all == 1)
<li class="{{ Request::is('coach') ? 'active' : '' }}">
    <a href="{{ url('coach') }}">
        <i class="nc-icon nc-hat-3"></i>
        <p>Coach Registration</p>
    </a>
</li>
@endif

@if($permission?->coach_schedule_view == 1 || $permission?->coach_schedule_view_all == 1)
<li class="{{ Request::is('schedule-class') ? 'active' : '' }}">
    <a href="{{ url('schedule-class') }}">
        <i class="nc-icon nc-time-alarm"></i>
        <p>Class Schedule Lineup</p>
    </a>
</li>
<li class="{{ Request::is('admin/coach-schedule') ? 'active' : '' }}">
    <a href="{{ route('admin.coach-schedule') }}">
        <i class="nc-icon nc-calendar-60"></i>
        <p>Coach Schedule</p>
    </a>
</li>
<li class="{{ Request::is('admin/all-coach-availability') ? 'active' : '' }}">
    <a href="{{ route('admin.coach.availability') }}">
        <i class="fa fa-calendar"></i>
        <p>Coach Availability</p>
    </a>
</li>
@endif


@if($permission?->batch_view == 1 || $permission?->batch_view_all == 1)
<li class="{{ Request::is('batch') ? 'active' : '' }}">
    <a href="{{ url('batch') }}">
        <i class="nc-icon nc-bullet-list-67"></i>
        <p>Batches</p>
    </a>
</li>
@endif

@if($permission?->monthly_class_logs_view == 1 || $permission?->monthly_class_logs_view_all == 1)
<li class="{{ Request::is('admin/monthly-class-logs') ? 'active' : '' }}">
    <a href="{{ url('admin/monthly-class-logs') }}">
        <i class="nc-icon nc-calendar-60"></i>
        <p>Monthly Class Logs</p>
    </a>
</li>
@endif

@if($permission?->auto_recordings_view == 1 || $permission?->auto_recordings_view_all == 1)
<li class="{{ Request::is('admin/auto-recordings') ? 'active' : '' }}">
    <a href="{{ route('admin.auto.recordings') }}">
        <i class="nc-icon nc-button-play"></i>
        <p>Recordings</p>
    </a>
</li>
@endif

@if($permission?->completed_class_view == 1 || $permission?->completed_class_view_all == 1)
<li class="{{ Request::is('admin/completed-classes') ? 'active' : '' }}">
    <a href="{{ url('admin/completed-classes') }}">
        <i class="nc-icon nc-check-2"></i>
        <p>Completed Class by Coach</p>
    </a>
</li>
@endif

@if($permission?->enquiry_view == 1 || $permission?->enquiry_view_all == 1)
<li class="{{ Request::is('admin-back-enquiry') ? 'active' : '' }}">
    <a href="{{ url('admin-back-enquiry') }}">
        <i class="nc-icon nc-email-85"></i>
        <p>Student Enquiry</p>
    </a>
</li>
@endif

@if($permission?->fee_view == 1 || $permission?->fee_view_all == 1)
<li class="{{ Request::is('fees') ? 'active' : '' }}">
    <a href="{{ url('fees') }}">
        <i class="nc-icon nc-money-coins"></i>
        <p>Manage Fees</p>
    </a>
</li>
@endif

@if($permission?->assignment_view == 1 || $permission?->assignment_view_all == 1)
<li class="{{ Request::is('admin-assignments') ? 'active' : '' }}">
    <a href="{{ url('admin-assignments') }}">
        <i class="nc-icon nc-paper"></i>
        <p>Assignment</p>
    </a>
</li>
@endif

@if($permission?->syllabus_view == 1 || $permission?->syllabus_view_all == 1)
<li class="{{ Request::is('admin-syllabus') ? 'active' : '' }}">
    <a href="{{ route('syllabus.index') }}">
        <i class="nc-icon nc-paper"></i>
        <p>Syllabus</p>
    </a>
</li>
@endif

@if($permission?->pgn_library_view == 1 || $permission?->pgn_library_view_all == 1)
<li class="{{ Request::is('admin-pgn-library') ? 'active' : '' }}">
    <a href="{{ url('admin-pgn-library') }}">
        <i class="nc-icon nc-cloud-download-93"></i>
        <p>PGN Library</p>
    </a>
</li>
@endif

@if($permission?->test_links_view == 1 || $permission?->test_links_view_all == 1)
<li class="{{ Request::is('admin-test-links') ? 'active' : '' }}">
    <a href="{{ url('admin-test-links') }}">
        <i class="nc-icon nc-paper"></i>
        <p>Test Links</p>
    </a>
</li>
@endif

@if($permission?->study_materials_view == 1 || $permission?->study_materials_view_all == 1)
<li class="{{ Request::is('admin-study-materials') ? 'active' : '' }}">
    <a href="{{ url('admin-study-materials') }}">
        <i class="nc-icon nc-book-bookmark"></i>
        <p>Study Materials</p>
    </a>
</li>
@endif




@if($permission?->role_view == 1 || $permission?->role_view_all == 1)
<li class="{{ Request::is('roles') ? 'active' : '' }}">
    <a href="{{ url('roles') }}">
        <i class="nc-icon nc-settings"></i>
        <p>Roles</p>
    </a>
</li>
@endif



  

@elseif(Auth::user()->user_type == "coach")

  {{-- 1: Dashboard --}}
  <li class="{{ Request::is('admin-dashboard') ? 'active' : '' }}">
    <a href="{{ url('admin-dashboard') }}">
      <i class="nc-icon nc-layout-11"></i>
      <p>Dashboard</p>
    </a>
  </li>

  {{-- 2: My Profile --}}
  <li class="{{ Request::is('admin/coach/profile') ? 'active' : '' }}">
    <a href="{{ url('admin/coach/profile') }}">
      <i class="nc-icon nc-badge"></i>
      <p>My Profile</p>
    </a>
  </li>

  {{-- 3: Batches --}}
  <li class="{{ Request::is('/admin/coach/assigned-batch') ? 'active' : '' }}">
    <a href="{{ url('admin/coach/assigned-batch') }}">
      <i class="nc-icon nc-tag-content"></i>
      <p>BATCHES</p>
    </a>
  </li>

  {{-- 4: Classroom (Schedule Class) --}}
  <li class="{{ Request::is('schedule-class') ? 'active' : '' }}">
    <a href="{{ url('schedule-class') }}">
      <i class="nc-icon nc-time-alarm"></i>
      <p>Classroom</p>
    </a>
  </li>

  {{-- 5: Completed Class --}}
  <li class="{{ Request::is('admin/coach/complete-class') ? 'active' : '' }}">
    <a href="{{ url('admin/coach/complete-class') }}">
      <i class="nc-icon nc-tap-01"></i>
      <p>Completed Class</p>
    </a>
  </li>

  {{-- 6: Student Attendance --}}
  <li class="{{ Request::is('attendance') ? 'active' : '' }}">
    <a href="{{ route('attendance.index') }}">
      <i class="nc-icon nc-single-02"></i>
      <p>Student Attendance</p>
    </a>
  </li>

  {{-- 7: Monthly Class Logs --}}
  <li class="{{ Request::is('admin/monthly-class-logs') ? 'active' : '' }}">
    <a href="{{ url('admin/monthly-class-logs') }}">
      <i class="nc-icon nc-calendar-60"></i>
      <p>Monthly Class Logs</p>
    </a>
  </li>

  {{-- 8: Syllabus --}}
  <li class="{{ Request::is('coach-syllabus') ? 'active' : '' }}">
    <a href="{{ url('coach-syllabus') }}">
      <i class="nc-icon nc-paper"></i>
      <p>Syllabus</p>
    </a>
  </li>

  {{-- 9: Assignments --}}
  <li class="{{ Request::is('admin-assignments') ? 'active' : '' }}">
    <a href="{{ url('admin-assignments') }}">
      <i class="nc-icon nc-paper"></i>
      <p>Assignments</p>
    </a>
  </li>

  {{-- 10: Demo Class --}}
  <li class="{{ Request::is('class') ? 'active' : '' }}">
    <a href="{{ url('class') }}">
      <i class="nc-icon nc-laptop"></i>
      <p>Demo Class</p>
    </a>
  </li>

  {{-- Remaining Items --}}
  <li class="{{ request()->routeIs('coach.cancelled.classes') ? 'active' : '' }}">
    <a href="{{ route('coach.cancelled.classes') }}">
      <i class="nc-icon nc-simple-remove"></i>
      <p>Cancelled Class</p>
    </a>
  </li>

  <li class="{{ Request::is('coach-test-links') ? 'active' : '' }}">
    <a href="{{ url('coach-test-links') }}">
      <i class="nc-icon nc-paper"></i>
      <p>Test Links</p>
    </a>
  </li>

  <li class="{{ Request::is('admin/coach/availability') ? 'active' : '' }}">
    <a href="{{ route('coach.availability') }}">
      <i class="fa fa-calendar"></i>
      <p>My Non Availability</p>
    </a>
  </li>

  <li class="{{ Request::is('coach-pgn-library') ? 'active' : '' }}">
    <a href="{{ route('coach.pgn.library') }}">
      <i class="nc-icon nc-cloud-download-93"></i>
      <p>PGN Library</p>
    </a>
  </li>


@else

  {{-- 1: My Profile --}}
  <li class="{{ Request::is('/admin/student/profile') ? 'active' : '' }}">
    <a href="{{ url('/admin/student/profile') }}">
      <i class="nc-icon nc-single-02"></i>
      <p>My Profile</p>
    </a>
  </li>

  {{-- 2: Classroom --}}
  <li class="{{ Request::is('student-schedule-class') ? 'active' : '' }}">
    <a href="{{ url('student-schedule-class') }}">
      <i class="nc-icon nc-calendar-60"></i>
      <p>Classroom</p>
    </a>
  </li>

  {{-- 3: Recording --}}
  <li class="{{ Request::is('student-complete-class') ? 'active' : '' }}">
    <a href="{{ url('student-complete-class') }}">
      <i class="nc-icon nc-check-2"></i>
      <p>Recording</p>
    </a>
  </li>

  {{-- 4: Assignments --}}
  <li class="{{ Request::is('student-assignments') ? 'active' : '' }}">
    <a href="{{ url('student-assignments') }}">
      <i class="nc-icon nc-book-bookmark"></i>
      <p>Assignments</p>
    </a>
  </li>

  {{-- 5: My Attendance --}}
  <li class="{{ Request::is('attendance') ? 'active' : '' }}">
    <a href="{{ route('attendance.index') }}">
      <i class="nc-icon nc-single-02"></i>
      <p>My Attendance</p>
    </a>
  </li>

  {{-- 6: Fees Details --}}
  <li class="{{ Request::is('student-fees-view') ? 'active' : '' }}">
    <a href="{{ url('student-fees-view') }}">
      <i class="nc-icon nc-cloud-upload-94"></i>
      <p>Fees Details</p>
    </a>
  </li>

  {{-- 7: Study Material --}}
  <li class="{{ Request::is('student-study-material') ? 'active' : '' }}">
    <a href="{{ route('student.study-material') }}">
      <i class="nc-icon nc-book-bookmark"></i>
      <p>Study Material</p>
    </a>
  </li>

  {{-- 8: PGN Library --}}
  <li class="{{ Request::is('coach-pgn-library') ? 'active' : '' }}">
    <a href="{{ url('coach-pgn-library') }}">
      <i class="nc-icon nc-cloud-download-93"></i>
      <p>PGN Library</p>
    </a>
  </li>

  {{-- 9: Cancelled Classes --}}
  <li class="{{ Request::is('student/cancelled-class') ? 'active' : '' }}">
    <a href="{{ url('student/cancelled-class') }}">
      <i class="nc-icon nc-simple-remove"></i>
      <p>Cancelled Classes</p>
    </a>
  </li>

@endif
  <li class="{{ Request::is('/admin/change-password') ? 'active' : '' }}">
    <a href="{{ url('/admin/change-password') }}">
      <i class="nc-icon nc-check-2"></i>
      <p>Change Password</p>
    </a>
  </li>
<li class="">
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
  </form>


<li class="">
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="nc-icon nc-spaceship"></i>
        <p>Log Out</p>
    </a>
</li>
</ul>
      </div>
    </div>




