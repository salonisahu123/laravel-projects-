<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="/" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?php echo e(URL::asset('build/images/pinghr.jpeg')); ?>" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="<?php echo e(URL::asset('build/images/pinghr-removebg-preview.png')); ?>" alt="" height="100">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="/" class="logo logo-light">
            <span class="logo-sm">
                <img src="<?php echo e(URL::asset('build/images/pinghr-removebg-preview.png')); ?>" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="<?php echo e(URL::asset('build/images/pinghr-removebg-preview.png')); ?>" alt="" height="100">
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
                    src="<?php if(Auth::user()->avatar != ''): ?><?php echo e(URL::asset('images/' . Auth::user()->avatar)); ?><?php else: ?><?php echo e(URL::asset('build/images/users/avatar-1.jpg')); ?><?php endif; ?>"
                    alt="Header Avatar">
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text"><?php echo e(Auth::user()->name); ?></span>
                    <?php if(isset($activeBusiness) && $activeBusiness): ?>
                    <span class="d-block fs-11 text-muted text-truncate" style="max-width: 140px;" title="<?php echo e($activeBusiness->business_name); ?>">
                        <i class="ri-building-line text-primary fs-11 align-middle"></i> <?php echo e($activeBusiness->business_name); ?>

                    </span>
                    <?php endif; ?>
                    <span class="d-block fs-14 sidebar-user-name-sub-text"><i
                            class="ri ri-circle-fill fs-10 text-success align-baseline"></i> <span
                            class="align-middle">Online</span></span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <!-- item-->
            <h6 class="dropdown-header">Welcome <?php echo e(Auth::user()->name); ?>!</h6>
            <a class="dropdown-item" href="/setup/preferences"><i
                    class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span
                    class="align-middle">Preferences</span></a>
            <a class="dropdown-item" href="<?php echo e(route('account.index')); ?>"><i
                    class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                    class="align-middle">My Account</span></a>

            <a class="dropdown-item " href="javascript:void();"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                    class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                    key="t-logout"><?php echo app('translator')->get('translation.logout'); ?></span></a>
            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
        </div>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">

    <!-- Dashboard -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view_dashboards_overview', 'view_dashboards_attendance', 'view_dashboards_flight_risk', 'view_dashboards_org_chart'])): ?>
    <li class="nav-item">
        <a class="nav-link menu-link <?php echo e(request()->routeIs('root') || request()->routeIs('dashboards.*') || request()->routeIs('org-chart') ? 'active' : ''); ?>" href="#sidebarDashboard"
            data-bs-toggle="collapse" role="button"
            aria-expanded="<?php echo e(request()->routeIs('root') || request()->routeIs('dashboards.*') || request()->routeIs('org-chart') ? 'true' : 'false'); ?>"
            aria-controls="sidebarDashboard">
            <i class="ri-dashboard-line"></i>
            <span>Dashboards</span>
        </a>

        <div class="collapse menu-dropdown <?php echo e(request()->routeIs('root') || request()->routeIs('dashboards.*') || request()->routeIs('org-chart') ? 'show' : ''); ?>" id="sidebarDashboard">
            <ul class="nav nav-sm flex-column">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_dashboards_overview')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('root')); ?>" class="nav-link <?php echo e(request()->routeIs('root') ? 'active' : ''); ?>">
                        Overview
                    </a>
                </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_dashboards_attendance')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboards.attendance')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboards.attendance') ? 'active' : ''); ?>">
                        Attendance
                    </a>
                </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_dashboards_flight_risk')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboards.flight-risk')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboards.flight-risk') ? 'active' : ''); ?>">
                        Flight Risk
                    </a>
                </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_dashboards_org_chart')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('org-chart')); ?>" class="nav-link <?php echo e(request()->routeIs('org-chart') ? 'active' : ''); ?>">
                        Org Chart
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </li>
    <?php endif; ?>



    <!-- Helpdesk Tickets -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_helpdesk_tickets', 'manage_helpdesk_access_requests'])): ?>
    <li class="nav-item">
        <a class="nav-link menu-link <?php echo e(request()->routeIs('tickets.*') ? 'active' : ''); ?>" href="#sidebarHelpdesk" data-bs-toggle="collapse" role="button" aria-expanded="<?php echo e(request()->routeIs('tickets.*') ? 'true' : 'false'); ?>" aria-controls="sidebarHelpdesk">
            <i class="ri-customer-service-2-line"></i> 
            <span>Helpdesk</span>
        </a>
        <div class="collapse menu-dropdown <?php echo e(request()->routeIs('tickets.*') ? 'show' : ''); ?>" id="sidebarHelpdesk">
            <ul class="nav nav-sm flex-column">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_helpdesk_tickets')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('tickets.index')); ?>" class="nav-link <?php echo e(request()->routeIs('tickets.index') || (request()->routeIs('tickets.*') && !request()->routeIs('tickets.access_requests*')) ? 'active' : ''); ?>"> Tickets </a>
                </li>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_helpdesk_access_requests')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('tickets.access_requests')); ?>" class="nav-link <?php echo e(request()->routeIs('tickets.access_requests*') ? 'active' : ''); ?>"> Access Requests </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </li>
    <?php endif; ?>

    <!-- Employees -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_employees_all')): ?>
    <li class="nav-item">
        <a href="<?php echo e(route('business.employee')); ?>" class="nav-link menu-link <?php echo e((request()->routeIs('business.employee*') || request()->routeIs('employee.profile.*') || request()->is('business/employee')) && !request()->is('business/employee/separation*') && !request()->is('business/employee/onboarding*') && !request()->is('business/employee/bulk*') ? 'active' : ''); ?>">
            <i class="ri-team-line"></i>
            <span>All Employees</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Onboarding -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_onboarding_all')): ?>
    <li class="nav-item">
        <a href="<?php echo e(route('onboarding.index')); ?>" class="nav-link menu-link <?php echo e(request()->routeIs('onboarding.*') || request()->routeIs('forms.*') || request()->is('onboarding*') || request()->is('business/employee/onboarding*') ? 'active' : ''); ?>">
            <i class="ri-user-add-line"></i>
            <span>Onboarding</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Separation -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_separation_all')): ?>
    <li class="nav-item">
        <a href="<?php echo e(route('separation.dashboard')); ?>" class="nav-link menu-link <?php echo e(request()->routeIs('separation.*') || request()->is('*separation*') ? 'active' : ''); ?>">
            <i class="ri-user-unfollow-line"></i>
            <span>Separation</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Attendance -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_attendance_dashboard', 'manage_attendance_daily_punches', 'manage_attendance_daily', 'manage_attendance_monthly', 'manage_attendance_manual', 'manage_attendance_leave_correction', 'manage_attendance_shift_roster'])): ?>
    <li class="nav-item">
        <a class="nav-link menu-link <?php echo e((request()->routeIs('attendance.*') && !request()->routeIs('attendance.correction*') && !request()->routeIs('attendance.encashment*')) || (request()->routeIs('dashboards.attendance') && !request()->routeIs('root')) ? 'active' : ''); ?>"
            href="#sidebarAttendance"
            data-bs-toggle="collapse" role="button"
            aria-expanded="<?php echo e((request()->routeIs('attendance.*') && !request()->routeIs('attendance.correction*') && !request()->routeIs('attendance.encashment*')) || (request()->routeIs('dashboards.attendance') && !request()->routeIs('root')) ? 'true' : 'false'); ?>"
            aria-controls="sidebarAttendance">

            <i class="ri-calendar-check-line"></i>
            <span>Attendance</span>
        </a>

        <div class="collapse menu-dropdown <?php echo e((request()->routeIs('attendance.*') && !request()->routeIs('attendance.correction*') && !request()->routeIs('attendance.encashment*')) || (request()->routeIs('dashboards.attendance') && !request()->routeIs('root')) ? 'show' : ''); ?>" id="sidebarAttendance">
            <ul class="nav nav-sm flex-column">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_attendance_dashboard')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboards.attendance')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboards.attendance') ? 'active' : ''); ?>">
                        Dashboard
                    </a>
                </li>
                <?php endif; ?>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_attendance_daily_punches')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('attendance.daily-punches')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.daily-punches*') ? 'active' : ''); ?>">
                        Daily Punches
                    </a>
                </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_attendance_daily')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('attendance.daily')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.daily*') && !request()->routeIs('attendance.daily-punches*') ? 'active' : ''); ?>">
                        Daily Attendance
                    </a>
                </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_attendance_monthly')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('attendance.monthly')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.monthly*') ? 'active' : ''); ?>">
                        Monthly Attendance
                    </a>
                </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_attendance_manual')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('attendance.manual')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.manual*') ? 'active' : ''); ?>">
                        Manual Attendance
                    </a>
                </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_attendance_shift_roster')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('attendance.shift-roster')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.shift-roster*') ? 'active' : ''); ?>">
                        Shift Roster
                    </a>
                </li>
                <?php endif; ?>
            </ul>

        </div>

    </li>
    <?php endif; ?>

<!-- DATA CAPTURE -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_datacapture_salary_variable', 'manage_datacapture_salary_units', 'manage_datacapture_deductions', 'manage_datacapture_extra_days', 'manage_datacapture_extra_hours', 'manage_datacapture_ot_hours', 'manage_datacapture_loans'])): ?>
<li class="nav-item">
    <a class="nav-link menu-link <?php echo e(request()->routeIs('capture.salary*') || request()->routeIs('capture.deduction*') || request()->routeIs('capture.extra*') || request()->routeIs('capture.ot*') || request()->routeIs('capture.loans*') ? 'active' : ''); ?>" href="#sidebarDataCapture" data-bs-toggle="collapse"
       aria-expanded="<?php echo e(request()->routeIs('capture.salary*') || request()->routeIs('capture.deduction*') || request()->routeIs('capture.extra*') || request()->routeIs('capture.ot*') || request()->routeIs('capture.loans*') ? 'true' : 'false'); ?>">
        <i class="ri-database-2-line"></i>
        <span>Data Capture</span>
    </a>

    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('capture.salary*') || request()->routeIs('capture.deduction*') || request()->routeIs('capture.extra*') || request()->routeIs('capture.ot*') || request()->routeIs('capture.loans*') ? 'show' : ''); ?>" id="sidebarDataCapture">
        <ul class="nav nav-sm flex-column">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_salary_variable')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.salaryvariable')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.salaryvariable*') ? 'active' : ''); ?>">Salary - Variable</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_salary_units')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.salaryunits')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.salaryunits*') ? 'active' : ''); ?>">Salary - Units</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_deductions')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.deductionvariable')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.deductionvariable*') ? 'active' : ''); ?>">Deductions</a></li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_extra_days')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.extradays')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.extradays*') ? 'active' : ''); ?>">Extra Days</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_extra_hours')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.extrahours')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.extrahours*') ? 'active' : ''); ?>">Extra Hours</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_ot_hours')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.othours')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.othours*') ? 'active' : ''); ?>">OT Hours</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_loans')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.loans')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.loans*') ? 'active' : ''); ?>">Loans</a></li>
            <?php endif; ?>
        </ul>
    </div>
</li>
<?php endif; ?>

<!-- INCOME TAX -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_datacapture_tds', 'manage_datacapture_it_declarations', 'manage_datacapture_it_exemptions', 'manage_datacapture_tds_challans', 'manage_datacapture_tds_returns'])): ?>
<li class="nav-item">
    <a class="nav-link menu-link <?php echo e(request()->routeIs('capture.tds*') || request()->routeIs('capture.it*') ? 'active' : ''); ?>" href="#sidebarIncomeTax" data-bs-toggle="collapse"
       aria-expanded="<?php echo e(request()->routeIs('capture.tds*') || request()->routeIs('capture.it*') ? 'true' : 'false'); ?>">
        <i class="ri-file-list-3-line"></i>
        <span>Income Tax</span>
    </a>
    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('capture.tds*') || request()->routeIs('capture.it*') ? 'show' : ''); ?>" id="sidebarIncomeTax">
        <ul class="nav nav-sm flex-column">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_tds')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.tds')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.tds') ? 'active' : ''); ?>">Income Tax (TDS)</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_it_declarations')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.itdeclarations')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.itdeclarations*') ? 'active' : ''); ?>">IT Declarations</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_it_exemptions')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.itexemptions')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.itexemptions*') ? 'active' : ''); ?>">IT Exemptions</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_tds_challans')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.tdschallans')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.tdschallans*') ? 'active' : ''); ?>">TDS Challans</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_datacapture_tds_returns')): ?>
            <li class="nav-item"><a href="<?php echo e(route('capture.tdsreturns')); ?>" class="nav-link <?php echo e(request()->routeIs('capture.tdsreturns*') ? 'active' : ''); ?>">TDS Returns</a></li>
            <?php endif; ?>
        </ul>
    </div>
</li>
<?php endif; ?>

<!-- LEAVE MANAGEMENT -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_attendance_leave_correction'])): ?>
<li class="nav-item">
    <a class="nav-link menu-link <?php echo e(request()->routeIs('attendance.correction*') || request()->routeIs('attendance.encashment*') || request()->routeIs('leave-types.*') || request()->is('leave-management*') || request()->is('attendance/correction*') ? 'active' : ''); ?>" href="#sidebarLeaveManagement" data-bs-toggle="collapse" role="button"
        aria-expanded="<?php echo e(request()->routeIs('attendance.correction*') || request()->routeIs('attendance.encashment*') || request()->routeIs('leave-types.*') || request()->is('leave-management*') || request()->is('attendance/correction*') ? 'true' : 'false'); ?>" aria-controls="sidebarLeaveManagement">
        <i class="ri-calendar-todo-line"></i> 
        <span>Leave Management</span>
    </a>
    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('attendance.correction*') || request()->routeIs('attendance.encashment*') || request()->routeIs('leave-types.*') || request()->is('leave-management*') || request()->is('attendance/correction*') ? 'show' : ''); ?>" id="sidebarLeaveManagement">
        <ul class="nav nav-sm flex-column">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_attendance_leave_correction')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('attendance.correction')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.correction*') ? 'active' : ''); ?>">
                    Leave Correction
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a href="<?php echo e(route('attendance.encashment')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.encashment*') ? 'active' : ''); ?>">
                    Leave Encashment
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('leave-types.index')); ?>" class="nav-link <?php echo e(request()->routeIs('leave-types.*') ? 'active' : ''); ?>">
                    Leave Types
                </a>
            </li>
        </ul>
    </div>
</li>
<?php endif; ?>

<!-- BULK UPDATES -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_bulkupdates_employee_import', 'manage_bulkupdates_employee_options', 'manage_bulkupdates_employee_address', 'manage_bulkupdates_bank_details', 'manage_bulkupdates_salary', 'manage_bulkupdates_deductions', 'manage_bulkupdates_work_profile', 'manage_bulkupdates_policies', 'manage_bulkupdates_biometric_codes'])): ?>
<li class="nav-item">
    <a class="nav-link menu-link <?php echo e(request()->routeIs('bulk*') || request()->routeIs('bulk-upload*') ? 'active' : ''); ?>" href="#sidebarBulkUpdates" data-bs-toggle="collapse"
       aria-expanded="<?php echo e(request()->routeIs('bulk*') || request()->routeIs('bulk-upload*') ? 'true' : 'false'); ?>">
        <i class="ri-upload-cloud-line"></i>
        <span>Bulk Updates</span>
    </a>

    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('bulk*') || request()->routeIs('bulk-upload*') ? 'show' : ''); ?>" id="sidebarBulkUpdates">
        <ul class="nav nav-sm flex-column">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_bulkupdates_employee_import')): ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk-upload')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk-upload') && !request()->routeIs('bulk-upload-*') ? 'active' : ''); ?>">Employee Import</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_bulkupdates_employee_options')): ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk.options')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk.options*') ? 'active' : ''); ?>">Employee Options</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_bulkupdates_salary')): ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk-upload-salary')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk-upload-salary*') ? 'active' : ''); ?>">Salary</a></li>
            <?php endif; ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk.deductions')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk.deductions*') || request()->routeIs('bulk-upload-deductions*') ? 'active' : ''); ?>">Deductions</a></li>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_bulkupdates_work_profile')): ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk.profile')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk-upload-work-profile*') || request()->routeIs('bulk.profile*') ? 'active' : ''); ?>">Work Profile</a></li>
            <?php endif; ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk.policies')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk.policies*') || request()->routeIs('bulk-upload-policies*') ? 'active' : ''); ?>">Policies</a></li>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_bulkupdates_employee_address')): ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk-upload-address')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk-upload-address*') ? 'active' : ''); ?>">Address</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_bulkupdates_bank_details')): ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk-upload-bank')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk-upload-bank*') ? 'active' : ''); ?>">Bank Details</a></li>
            <?php endif; ?>
            <li class="nav-item"><a href="<?php echo e(route('bulk.biometric')); ?>" class="nav-link <?php echo e(request()->routeIs('bulk.biometric*') ? 'active' : ''); ?>">Biometric Codes</a></li>
        </ul>
    </div>
</li>
<?php endif; ?>

<!-- HR MANAGEMENT -->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_hrmanagement_attendance_requests', 'manage_hrmanagement_leave_requests', 'manage_hrmanagement_helpdesk_requests', 'manage_hrmanagement_greetings', 'manage_hrmanagement_notifications', 'manage_hrmanagement_policies', 'manage_hrmanagement_letters', 'manage_hrmanagement_alerts', 'manage_hrmanagement_broadcast_alert', 'manage_hrmanagement_bg_checks', 'manage_hrmanagement_confirmations'])): ?>
<li class="nav-item">
    <a class="nav-link menu-link <?php echo e(request()->routeIs('wall.*') || request()->routeIs('hr.*') || request()->routeIs('alerts.*') ? 'active' : ''); ?>" href="#sidebarHRManagement" data-bs-toggle="collapse"
       aria-expanded="<?php echo e(request()->routeIs('wall.*') || request()->routeIs('hr.*') || request()->routeIs('alerts.*') ? 'true' : 'false'); ?>">
        <i class="ri-briefcase-line"></i>
        <span>HR Management</span>
    </a>

    <div class="collapse menu-dropdown <?php echo e(request()->routeIs('wall.*') || request()->routeIs('hr.*') || request()->routeIs('alerts.*') ? 'show' : ''); ?>" id="sidebarHRManagement">
        <ul class="nav nav-sm flex-column">
            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_hrmanagement_attendance_requests', 'manage_hrmanagement_leave_requests', 'manage_hrmanagement_helpdesk_requests'])): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('hr.requests.index')); ?>" class="nav-link <?php echo e((request()->routeIs('hr.requests.*') || request()->routeIs('requests.*')) ? 'active' : ''); ?>">
                    Requests
                </a>
            </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_hrmanagement_greetings')): ?>
            <li class="nav-item"><a href="<?php echo e(route('hr.greetings')); ?>" class="nav-link <?php echo e(request()->routeIs('hr.greetings*') ? 'active' : ''); ?>">Greetings</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_hrmanagement_notifications')): ?>
            <li class="nav-item"><a href="<?php echo e(route('hr.notifications')); ?>" class="nav-link <?php echo e(request()->routeIs('hr.notifications*') ? 'active' : ''); ?>">Notifications</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_hrmanagement_policies')): ?>
            <li class="nav-item"><a href="<?php echo e(route('hr.policies')); ?>" class="nav-link <?php echo e(request()->routeIs('hr.policies*') ? 'active' : ''); ?>">Policies</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_hrmanagement_letters')): ?>
            <li class="nav-item"><a href="<?php echo e(route('hr.letters.index')); ?>" class="nav-link <?php echo e(request()->routeIs('hr.letters.*') ? 'active' : ''); ?>">Letters</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_hrmanagement_alerts')): ?>
            <li class="nav-item"><a href="<?php echo e(route('hr.alerts.index')); ?>" class="nav-link <?php echo e((request()->routeIs('hr.alerts.*') || request()->routeIs('alerts.*')) && !request()->routeIs('hr.alerts.broadcast*') ? 'active' : ''); ?>">Alerts</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_hrmanagement_broadcast_alert')): ?>
            <li class="nav-item"><a href="<?php echo e(route('hr.alerts.broadcast')); ?>" class="nav-link <?php echo e(request()->routeIs('hr.alerts.broadcast*') ? 'active' : ''); ?>">Broadcast Alert</a></li>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_hrmanagement_confirmations')): ?>
            <li class="nav-item"><a href="<?php echo e(route('hr.confirmations.index')); ?>" class="nav-link <?php echo e(request()->routeIs('hr.confirmations.*') ? 'active' : ''); ?>">Confirmations</a></li>
            <?php endif; ?>

        </ul>
    </div>
</li>
<?php endif; ?>


  <!-- REPORTS -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_reports_all')): ?>
    <li class="nav-item">
        <a href="<?php echo e(route('report')); ?>" class="nav-link menu-link <?php echo e(request()->routeIs('report*') ? 'active' : ''); ?>">
            <i class="ri-bar-chart-line"></i>
            <span>Reports</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- SETUP -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_setup_all')): ?>
    <li class="nav-item">
        <a href="<?php echo e(route('setup')); ?>" class="nav-link menu-link <?php echo e(request()->routeIs('setup*') || request()->is('setup*') || request()->is('business/setup*') || request()->routeIs('leave-policies*') || request()->routeIs('holidays*') || request()->routeIs('shifts*') || request()->routeIs('salary.*') || request()->routeIs('overtime.*') ? 'active' : ''); ?>">
            <i class="ri-settings-3-line"></i>
            <span>Setup</span>
        </a>
    </li>
    <?php endif; ?>



    

</ul>
            <!-- <ul class="navbar-nav" id="navbar-nav"> -->
                <!-- <li class="menu-title"><span><?php echo app('translator')->get('translation.menu'); ?></span></li> -->
             

              
                <!-- <li class="nav-item">

                    <a class="nav-link menu-link" href="<?php echo e(route('root')); ?>">
                        <i class="ri-dashboard-2-line"></i>

                        <span>
                            Dashboard
                        </span>
                    </a>

                </li> -->
<!-- <li class="nav-item">
    <a class="nav-link menu-link" href="<?php echo e(route('setup')); ?>">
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
<div class="vertical-overlay"></div><?php /**PATH C:\laragon\www\runtime\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>