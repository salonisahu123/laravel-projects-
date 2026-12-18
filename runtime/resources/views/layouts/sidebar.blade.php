<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="/" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ URL::asset('build/images/pinghr.jpeg') }}" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('build/images/pinghr-removebg-preview.png') }}" alt="" height="100">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="/" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ URL::asset('build/images/pinghr-removebg-preview.png') }}" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('build/images/pinghr-removebg-preview.png') }}" alt="" height="100">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div class="dropdown sidebar-user m-1 rounded">
        <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center gap-2">
                <img class="rounded header-profile-user"
                    src="@if (Auth::user()->avatar != ''){{ URL::asset('images/' . Auth::user()->avatar) }}@else{{ URL::asset('build/images/users/avatar-1.jpg') }}@endif"
                    alt="Header Avatar">
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text">{{Auth::user()->name}}</span>
                    @if(isset($activeBusiness) && $activeBusiness)
                    <span class="d-block fs-11 text-muted text-truncate" style="max-width: 140px;" title="{{ $activeBusiness->business_name }}">
                        <i class="ri-building-line text-primary fs-11 align-middle"></i> {{ $activeBusiness->business_name }}
                    </span>
                    @endif
                    <span class="d-block fs-14 sidebar-user-name-sub-text"><i
                            class="ri ri-circle-fill fs-10 text-success align-baseline"></i> <span
                            class="align-middle">Online</span></span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <!-- item-->
            <h6 class="dropdown-header">Welcome {{Auth::user()->name}}!</h6>
            <a class="dropdown-item" href="/setup/preferences"><i
                    class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span
                    class="align-middle">Preferences</span></a>
            <a class="dropdown-item" href="{{ route('account.index') }}"><i
                    class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                    class="align-middle">My Account</span></a>

            <a class="dropdown-item " href="javascript:void();"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                    class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                    key="t-logout">@lang('translation.logout')</span></a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">

    <!-- Dashboard -->
    @canany(['view_dashboards_overview', 'view_dashboards_attendance', 'view_dashboards_flight_risk', 'view_dashboards_org_chart'])
    <li class="nav-item">
        <a class="nav-link menu-link {{ request()->routeIs('root') || request()->routeIs('dashboards.*') || request()->routeIs('org-chart') ? 'active' : '' }}" href="#sidebarDashboard"
            data-bs-toggle="collapse" role="button"
            aria-expanded="{{ request()->routeIs('root') || request()->routeIs('dashboards.*') || request()->routeIs('org-chart') ? 'true' : 'false' }}"
            aria-controls="sidebarDashboard">
            <i class="ri-dashboard-line"></i>
            <span>Dashboards</span>
        </a>

        <div class="collapse menu-dropdown {{ request()->routeIs('root') || request()->routeIs('dashboards.*') || request()->routeIs('org-chart') ? 'show' : '' }}" id="sidebarDashboard">
            <ul class="nav nav-sm flex-column">
                @can('view_dashboards_overview')
                <li class="nav-item">
                    <a href="{{ route('root') }}" class="nav-link {{ request()->routeIs('root') ? 'active' : '' }}">
                        Overview
                    </a>
                </li>
                @endcan

                @can('view_dashboards_attendance')
                <li class="nav-item">
                    <a href="{{ route('dashboards.attendance') }}" class="nav-link {{ request()->routeIs('dashboards.attendance') ? 'active' : '' }}">
                        Attendance
                    </a>
                </li>
                @endcan

                @can('view_dashboards_flight_risk')
                <li class="nav-item">
                    <a href="{{ route('dashboards.flight-risk') }}" class="nav-link {{ request()->routeIs('dashboards.flight-risk') ? 'active' : '' }}">
                        Flight Risk
                    </a>
                </li>
                @endcan

                @can('view_dashboards_org_chart')
                <li class="nav-item">
                    <a href="{{ route('org-chart') }}" class="nav-link {{ request()->routeIs('org-chart') ? 'active' : '' }}">
                        Org Chart
                    </a>
                </li>
                @endcan
            </ul>
        </div>
    </li>
    @endcanany



    <!-- Helpdesk Tickets -->
    @canany(['manage_helpdesk_tickets', 'manage_helpdesk_access_requests'])
    <li class="nav-item">
        <a class="nav-link menu-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="#sidebarHelpdesk" data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->routeIs('tickets.*') ? 'true' : 'false' }}" aria-controls="sidebarHelpdesk">
            <i class="ri-customer-service-2-line"></i> 
            <span>Helpdesk</span>
        </a>
        <div class="collapse menu-dropdown {{ request()->routeIs('tickets.*') ? 'show' : '' }}" id="sidebarHelpdesk">
            <ul class="nav nav-sm flex-column">
                @can('manage_helpdesk_tickets')
                <li class="nav-item">
                    <a href="{{ route('tickets.index') }}" class="nav-link {{ request()->routeIs('tickets.index') || (request()->routeIs('tickets.*') && !request()->routeIs('tickets.access_requests*')) ? 'active' : '' }}"> Tickets </a>
                </li>
                @endcan
                @can('manage_helpdesk_access_requests')
                <li class="nav-item">
                    <a href="{{ route('tickets.access_requests') }}" class="nav-link {{ request()->routeIs('tickets.access_requests*') ? 'active' : '' }}"> Access Requests </a>
                </li>
                @endcan
            </ul>
        </div>
    </li>
    @endcanany

    <!-- Employees -->
    @can('manage_employees_all')
    <li class="nav-item">
        <a href="{{route('business.employee')}}" class="nav-link menu-link {{ (request()->routeIs('business.employee*') || request()->routeIs('employee.profile.*') || request()->is('business/employee')) && !request()->is('business/employee/separation*') && !request()->is('business/employee/onboarding*') && !request()->is('business/employee/bulk*') ? 'active' : '' }}">
            <i class="ri-team-line"></i>
            <span>All Employees</span>
        </a>
    </li>
    @endcan

    <!-- Onboarding -->
    @can('manage_onboarding_all')
    <li class="nav-item">
        <a href="{{ route('onboarding.index') }}" class="nav-link menu-link {{ request()->routeIs('onboarding.*') || request()->routeIs('forms.*') || request()->is('onboarding*') || request()->is('business/employee/onboarding*') ? 'active' : '' }}">
            <i class="ri-user-add-line"></i>
            <span>Onboarding</span>
        </a>
    </li>
    @endcan

    <!-- Separation -->
    @can('manage_separation_all')
    <li class="nav-item">
        <a href="{{ route('separation.dashboard') }}" class="nav-link menu-link {{ request()->routeIs('separation.*') || request()->is('*separation*') ? 'active' : '' }}">
            <i class="ri-user-unfollow-line"></i>
            <span>Separation</span>
        </a>
    </li>
    @endcan

    <!-- Attendance -->
    @canany(['manage_attendance_dashboard', 'manage_attendance_daily_punches', 'manage_attendance_daily', 'manage_attendance_monthly', 'manage_attendance_manual', 'manage_attendance_leave_correction', 'manage_attendance_shift_roster'])
    <li class="nav-item">
        <a class="nav-link menu-link {{ (request()->routeIs('attendance.*') && !request()->routeIs('attendance.correction*') && !request()->routeIs('attendance.encashment*')) || (request()->routeIs('dashboards.attendance') && !request()->routeIs('root')) ? 'active' : '' }}"
            href="#sidebarAttendance"
            data-bs-toggle="collapse" role="button"
            aria-expanded="{{ (request()->routeIs('attendance.*') && !request()->routeIs('attendance.correction*') && !request()->routeIs('attendance.encashment*')) || (request()->routeIs('dashboards.attendance') && !request()->routeIs('root')) ? 'true' : 'false' }}"
            aria-controls="sidebarAttendance">

            <i class="ri-calendar-check-line"></i>
            <span>Attendance</span>
        </a>

        <div class="collapse menu-dropdown {{ (request()->routeIs('attendance.*') && !request()->routeIs('attendance.correction*') && !request()->routeIs('attendance.encashment*')) || (request()->routeIs('dashboards.attendance') && !request()->routeIs('root')) ? 'show' : '' }}" id="sidebarAttendance">
            <ul class="nav nav-sm flex-column">
                @can('manage_attendance_dashboard')
                <li class="nav-item">
                    <a href="{{ route('dashboards.attendance') }}" class="nav-link {{ request()->routeIs('dashboards.attendance') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                @endcan
                
                @can('manage_attendance_daily_punches')
                <li class="nav-item">
                    <a href="{{ route('attendance.daily-punches') }}" class="nav-link {{ request()->routeIs('attendance.daily-punches*') ? 'active' : '' }}">
                        Daily Punches
                    </a>
                </li>
                @endcan

                @can('manage_attendance_daily')
                <li class="nav-item">
                    <a href="{{ route('attendance.daily') }}" class="nav-link {{ request()->routeIs('attendance.daily*') && !request()->routeIs('attendance.daily-punches*') ? 'active' : '' }}">
                        Daily Attendance
                    </a>
                </li>
                @endcan

                @can('manage_attendance_monthly')
                <li class="nav-item">
                    <a href="{{ route('attendance.monthly') }}" class="nav-link {{ request()->routeIs('attendance.monthly*') ? 'active' : '' }}">
                        Monthly Attendance
                    </a>
                </li>
                @endcan

                @can('manage_attendance_manual')
                <li class="nav-item">
                    <a href="{{ route('attendance.manual') }}" class="nav-link {{ request()->routeIs('attendance.manual*') ? 'active' : '' }}">
                        Manual Attendance
                    </a>
                </li>
                @endcan

                @can('manage_attendance_shift_roster')
                <li class="nav-item">
                    <a href="{{ route('attendance.shift-roster') }}" class="nav-link {{ request()->routeIs('attendance.shift-roster*') ? 'active' : '' }}">
                        Shift Roster
                    </a>
                </li>
                @endcan
            </ul>

        </div>

    </li>
    @endcanany

<!-- DATA CAPTURE -->
@canany(['manage_datacapture_salary_variable', 'manage_datacapture_salary_units', 'manage_datacapture_deductions', 'manage_datacapture_extra_days', 'manage_datacapture_extra_hours', 'manage_datacapture_ot_hours', 'manage_datacapture_loans'])
<li class="nav-item">
    <a class="nav-link menu-link {{ request()->routeIs('capture.salary*') || request()->routeIs('capture.deduction*') || request()->routeIs('capture.extra*') || request()->routeIs('capture.ot*') || request()->routeIs('capture.loans*') ? 'active' : '' }}" href="#sidebarDataCapture" data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs('capture.salary*') || request()->routeIs('capture.deduction*') || request()->routeIs('capture.extra*') || request()->routeIs('capture.ot*') || request()->routeIs('capture.loans*') ? 'true' : 'false' }}">
        <i class="ri-database-2-line"></i>
        <span>Data Capture</span>
    </a>

    <div class="collapse menu-dropdown {{ request()->routeIs('capture.salary*') || request()->routeIs('capture.deduction*') || request()->routeIs('capture.extra*') || request()->routeIs('capture.ot*') || request()->routeIs('capture.loans*') ? 'show' : '' }}" id="sidebarDataCapture">
        <ul class="nav nav-sm flex-column">
            @can('manage_datacapture_salary_variable')
            <li class="nav-item"><a href="{{ route('capture.salaryvariable') }}" class="nav-link {{ request()->routeIs('capture.salaryvariable*') ? 'active' : '' }}">Salary - Variable</a></li>
            @endcan
            @can('manage_datacapture_salary_units')
            <li class="nav-item"><a href="{{ route('capture.salaryunits') }}" class="nav-link {{ request()->routeIs('capture.salaryunits*') ? 'active' : '' }}">Salary - Units</a></li>
            @endcan
            @can('manage_datacapture_deductions')
            <li class="nav-item"><a href="{{ route('capture.deductionvariable') }}" class="nav-link {{ request()->routeIs('capture.deductionvariable*') ? 'active' : '' }}">Deductions</a></li>
            @endcan

            @can('manage_datacapture_extra_days')
            <li class="nav-item"><a href="{{ route('capture.extradays') }}" class="nav-link {{ request()->routeIs('capture.extradays*') ? 'active' : '' }}">Extra Days</a></li>
            @endcan
            @can('manage_datacapture_extra_hours')
            <li class="nav-item"><a href="{{ route('capture.extrahours') }}" class="nav-link {{ request()->routeIs('capture.extrahours*') ? 'active' : '' }}">Extra Hours</a></li>
            @endcan
            @can('manage_datacapture_ot_hours')
            <li class="nav-item"><a href="{{ route('capture.othours') }}" class="nav-link {{ request()->routeIs('capture.othours*') ? 'active' : '' }}">OT Hours</a></li>
            @endcan
            @can('manage_datacapture_loans')
            <li class="nav-item"><a href="{{ route('capture.loans') }}" class="nav-link {{ request()->routeIs('capture.loans*') ? 'active' : '' }}">Loans</a></li>
            @endcan
        </ul>
    </div>
</li>
@endcanany

<!-- INCOME TAX -->
@canany(['manage_datacapture_tds', 'manage_datacapture_it_declarations', 'manage_datacapture_it_exemptions', 'manage_datacapture_tds_challans', 'manage_datacapture_tds_returns'])
<li class="nav-item">
    <a class="nav-link menu-link {{ request()->routeIs('capture.tds*') || request()->routeIs('capture.it*') ? 'active' : '' }}" href="#sidebarIncomeTax" data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs('capture.tds*') || request()->routeIs('capture.it*') ? 'true' : 'false' }}">
        <i class="ri-file-list-3-line"></i>
        <span>Income Tax</span>
    </a>
    <div class="collapse menu-dropdown {{ request()->routeIs('capture.tds*') || request()->routeIs('capture.it*') ? 'show' : '' }}" id="sidebarIncomeTax">
        <ul class="nav nav-sm flex-column">
            @can('manage_datacapture_tds')
            <li class="nav-item"><a href="{{ route('capture.tds') }}" class="nav-link {{ request()->routeIs('capture.tds') ? 'active' : '' }}">Income Tax (TDS)</a></li>
            @endcan
            @can('manage_datacapture_it_declarations')
            <li class="nav-item"><a href="{{ route('capture.itdeclarations') }}" class="nav-link {{ request()->routeIs('capture.itdeclarations*') ? 'active' : '' }}">IT Declarations</a></li>
            @endcan
            @can('manage_datacapture_it_exemptions')
            <li class="nav-item"><a href="{{ route('capture.itexemptions') }}" class="nav-link {{ request()->routeIs('capture.itexemptions*') ? 'active' : '' }}">IT Exemptions</a></li>
            @endcan
            @can('manage_datacapture_tds_challans')
            <li class="nav-item"><a href="{{ route('capture.tdschallans') }}" class="nav-link {{ request()->routeIs('capture.tdschallans*') ? 'active' : '' }}">TDS Challans</a></li>
            @endcan
            @can('manage_datacapture_tds_returns')
            <li class="nav-item"><a href="{{ route('capture.tdsreturns') }}" class="nav-link {{ request()->routeIs('capture.tdsreturns*') ? 'active' : '' }}">TDS Returns</a></li>
            @endcan
        </ul>
    </div>
</li>
@endcanany

<!-- LEAVE MANAGEMENT -->
@canany(['manage_attendance_leave_correction'])
<li class="nav-item">
    <a class="nav-link menu-link {{ request()->routeIs('attendance.correction*') || request()->routeIs('attendance.encashment*') || request()->routeIs('leave-types.*') || request()->is('leave-management*') || request()->is('attendance/correction*') ? 'active' : '' }}" href="#sidebarLeaveManagement" data-bs-toggle="collapse" role="button"
        aria-expanded="{{ request()->routeIs('attendance.correction*') || request()->routeIs('attendance.encashment*') || request()->routeIs('leave-types.*') || request()->is('leave-management*') || request()->is('attendance/correction*') ? 'true' : 'false' }}" aria-controls="sidebarLeaveManagement">
        <i class="ri-calendar-todo-line"></i> 
        <span>Leave Management</span>
    </a>
    <div class="collapse menu-dropdown {{ request()->routeIs('attendance.correction*') || request()->routeIs('attendance.encashment*') || request()->routeIs('leave-types.*') || request()->is('leave-management*') || request()->is('attendance/correction*') ? 'show' : '' }}" id="sidebarLeaveManagement">
        <ul class="nav nav-sm flex-column">
            @can('manage_attendance_leave_correction')
            <li class="nav-item">
                <a href="{{ route('attendance.correction') }}" class="nav-link {{ request()->routeIs('attendance.correction*') ? 'active' : '' }}">
                    Leave Correction
                </a>
            </li>
            @endcan
            <li class="nav-item">
                <a href="{{ route('attendance.encashment') }}" class="nav-link {{ request()->routeIs('attendance.encashment*') ? 'active' : '' }}">
                    Leave Encashment
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('leave-types.index') }}" class="nav-link {{ request()->routeIs('leave-types.*') ? 'active' : '' }}">
                    Leave Types
                </a>
            </li>
        </ul>
    </div>
</li>
@endcanany

<!-- BULK UPDATES -->
@canany(['manage_bulkupdates_employee_import', 'manage_bulkupdates_employee_options', 'manage_bulkupdates_employee_address', 'manage_bulkupdates_bank_details', 'manage_bulkupdates_salary', 'manage_bulkupdates_deductions', 'manage_bulkupdates_work_profile', 'manage_bulkupdates_policies', 'manage_bulkupdates_biometric_codes'])
<li class="nav-item">
    <a class="nav-link menu-link {{ request()->routeIs('bulk*') || request()->routeIs('bulk-upload*') ? 'active' : '' }}" href="#sidebarBulkUpdates" data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs('bulk*') || request()->routeIs('bulk-upload*') ? 'true' : 'false' }}">
        <i class="ri-upload-cloud-line"></i>
        <span>Bulk Updates</span>
    </a>

    <div class="collapse menu-dropdown {{ request()->routeIs('bulk*') || request()->routeIs('bulk-upload*') ? 'show' : '' }}" id="sidebarBulkUpdates">
        <ul class="nav nav-sm flex-column">
            @can('manage_bulkupdates_employee_import')
            <li class="nav-item"><a href="{{ route('bulk-upload') }}" class="nav-link {{ request()->routeIs('bulk-upload') && !request()->routeIs('bulk-upload-*') ? 'active' : '' }}">Employee Import</a></li>
            @endcan
            @can('manage_bulkupdates_employee_options')
            <li class="nav-item"><a href="{{ route('bulk.options') }}" class="nav-link {{ request()->routeIs('bulk.options*') ? 'active' : '' }}">Employee Options</a></li>
            @endcan
            @can('manage_bulkupdates_salary')
            <li class="nav-item"><a href="{{ route('bulk-upload-salary') }}" class="nav-link {{ request()->routeIs('bulk-upload-salary*') ? 'active' : '' }}">Salary</a></li>
            @endcan
            <li class="nav-item"><a href="{{ route('bulk.deductions') }}" class="nav-link {{ request()->routeIs('bulk.deductions*') || request()->routeIs('bulk-upload-deductions*') ? 'active' : '' }}">Deductions</a></li>
            @can('manage_bulkupdates_work_profile')
            <li class="nav-item"><a href="{{ route('bulk.profile') }}" class="nav-link {{ request()->routeIs('bulk-upload-work-profile*') || request()->routeIs('bulk.profile*') ? 'active' : '' }}">Work Profile</a></li>
            @endcan
            <li class="nav-item"><a href="{{ route('bulk.policies') }}" class="nav-link {{ request()->routeIs('bulk.policies*') || request()->routeIs('bulk-upload-policies*') ? 'active' : '' }}">Policies</a></li>
            @can('manage_bulkupdates_employee_address')
            <li class="nav-item"><a href="{{ route('bulk-upload-address') }}" class="nav-link {{ request()->routeIs('bulk-upload-address*') ? 'active' : '' }}">Address</a></li>
            @endcan
            @can('manage_bulkupdates_bank_details')
            <li class="nav-item"><a href="{{ route('bulk-upload-bank') }}" class="nav-link {{ request()->routeIs('bulk-upload-bank*') ? 'active' : '' }}">Bank Details</a></li>
            @endcan
            <li class="nav-item"><a href="{{ route('bulk.biometric') }}" class="nav-link {{ request()->routeIs('bulk.biometric*') ? 'active' : '' }}">Biometric Codes</a></li>
        </ul>
    </div>
</li>
@endcanany

<!-- HR MANAGEMENT -->
@canany(['manage_hrmanagement_attendance_requests', 'manage_hrmanagement_leave_requests', 'manage_hrmanagement_helpdesk_requests', 'manage_hrmanagement_greetings', 'manage_hrmanagement_notifications', 'manage_hrmanagement_policies', 'manage_hrmanagement_letters', 'manage_hrmanagement_alerts', 'manage_hrmanagement_broadcast_alert', 'manage_hrmanagement_bg_checks', 'manage_hrmanagement_confirmations'])
<li class="nav-item">
    <a class="nav-link menu-link {{ request()->routeIs('wall.*') || request()->routeIs('hr.*') || request()->routeIs('alerts.*') ? 'active' : '' }}" href="#sidebarHRManagement" data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs('wall.*') || request()->routeIs('hr.*') || request()->routeIs('alerts.*') ? 'true' : 'false' }}">
        <i class="ri-briefcase-line"></i>
        <span>HR Management</span>
    </a>

    <div class="collapse menu-dropdown {{ request()->routeIs('wall.*') || request()->routeIs('hr.*') || request()->routeIs('alerts.*') ? 'show' : '' }}" id="sidebarHRManagement">
        <ul class="nav nav-sm flex-column">
            
            @canany(['manage_hrmanagement_attendance_requests', 'manage_hrmanagement_leave_requests', 'manage_hrmanagement_helpdesk_requests'])
            <li class="nav-item">
                <a href="{{ route('hr.requests.index') }}" class="nav-link {{ (request()->routeIs('hr.requests.*') || request()->routeIs('requests.*')) ? 'active' : '' }}">
                    Requests
                </a>
            </li>
            @endcanany

            @can('manage_hrmanagement_greetings')
            <li class="nav-item"><a href="{{ route('hr.greetings') }}" class="nav-link {{ request()->routeIs('hr.greetings*') ? 'active' : '' }}">Greetings</a></li>
            @endcan
            @can('manage_hrmanagement_notifications')
            <li class="nav-item"><a href="{{ route('hr.notifications') }}" class="nav-link {{ request()->routeIs('hr.notifications*') ? 'active' : '' }}">Notifications</a></li>
            @endcan
            @can('manage_hrmanagement_policies')
            <li class="nav-item"><a href="{{ route('hr.policies') }}" class="nav-link {{ request()->routeIs('hr.policies*') ? 'active' : '' }}">Policies</a></li>
            @endcan
            @can('manage_hrmanagement_letters')
            <li class="nav-item"><a href="{{ route('hr.letters.index') }}" class="nav-link {{ request()->routeIs('hr.letters.*') ? 'active' : '' }}">Letters</a></li>
            @endcan
            @can('manage_hrmanagement_alerts')
            <li class="nav-item"><a href="{{ route('hr.alerts.index') }}" class="nav-link {{ (request()->routeIs('hr.alerts.*') || request()->routeIs('alerts.*')) && !request()->routeIs('hr.alerts.broadcast*') ? 'active' : '' }}">Alerts</a></li>
            @endcan
            @can('manage_hrmanagement_broadcast_alert')
            <li class="nav-item"><a href="{{ route('hr.alerts.broadcast') }}" class="nav-link {{ request()->routeIs('hr.alerts.broadcast*') ? 'active' : '' }}">Broadcast Alert</a></li>
            @endcan
            @can('manage_hrmanagement_confirmations')
            <li class="nav-item"><a href="{{ route('hr.confirmations.index') }}" class="nav-link {{ request()->routeIs('hr.confirmations.*') ? 'active' : '' }}">Confirmations</a></li>
            @endcan

        </ul>
    </div>
</li>
@endcanany


  <!-- REPORTS -->
    @can('view_reports_all')
    <li class="nav-item">
        <a href="{{ route('report') }}" class="nav-link menu-link {{ request()->routeIs('report*') ? 'active' : '' }}">
            <i class="ri-bar-chart-line"></i>
            <span>Reports</span>
        </a>
    </li>
    @endcan

    <!-- SETUP -->
    @can('manage_setup_all')
    <li class="nav-item">
        <a href="{{ route('setup') }}" class="nav-link menu-link {{ request()->routeIs('setup*') || request()->is('setup*') || request()->is('business/setup*') || request()->routeIs('leave-policies*') || request()->routeIs('holidays*') || request()->routeIs('shifts*') || request()->routeIs('salary.*') || request()->routeIs('overtime.*') ? 'active' : '' }}">
            <i class="ri-settings-3-line"></i>
            <span>Setup</span>
        </a>
    </li>
    @endcan



    

</ul>
            <!-- <ul class="navbar-nav" id="navbar-nav"> -->
                <!-- <li class="menu-title"><span>@lang('translation.menu')</span></li> -->
             

              
                <!-- <li class="nav-item">

                    <a class="nav-link menu-link" href="{{ route('root') }}">
                        <i class="ri-dashboard-2-line"></i>

                        <span>
                            Dashboard
                        </span>
                    </a>

                </li> -->
<!-- <li class="nav-item">
    <a class="nav-link menu-link" href="{{ route('setup') }}">
        <i class="ri-settings-3-line"></i>
        <span>Setup</span>
    </a>
</li> -->
            <!-- </ul> -->
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>