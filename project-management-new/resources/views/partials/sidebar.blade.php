@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
$sidebarActiveCompany = \App\Services\TenantManager::getActiveCompany();
$companyDisplayName = $sidebarActiveCompany ? $sidebarActiveCompany->name : (Auth::user()->is_admin === 'COM' ? Auth::user()->name : 'Act-T Connect');
$companyLogoUrl = null;
if ($sidebarActiveCompany && !empty($sidebarActiveCompany->company_logo) && file_exists(public_path('uploads/company/' . $sidebarActiveCompany->company_logo))) {
    $companyLogoUrl = asset('uploads/company/' . $sidebarActiveCompany->company_logo);
} elseif (Auth::user()->is_admin === 'COM' && !empty(Auth::user()->company_logo) && file_exists(public_path('uploads/company/' . Auth::user()->company_logo))) {
    $companyLogoUrl = asset('uploads/company/' . Auth::user()->company_logo);
}
@endphp

<div class="sidebar" id="sidebar">

    {{-- ============================================================== --}}
    {{-- 1. PINNED FIXED TOP SECTION (Logo, Scope Badge, Main : Dashboard) --}}
    {{-- ============================================================== --}}
    <div class="sidebar-header-fixed position-relative">
        <button type="button" class="btn-close sidebar-mobile-close d-lg-none position-absolute top-50 end-0 translate-middle-y me-2" onclick="window.toggleSidebar()" aria-label="Close" style="font-size:10px; z-index:10;"></button>
        <div class="logo">
            @if($companyLogoUrl)
                <img src="{{ $companyLogoUrl }}" class="logo-img" alt="{{ $companyDisplayName }}" style="max-height:38px; max-width:170px; width:auto; height:auto; object-fit:contain;">
                <img src="{{ $companyLogoUrl }}" alt="{{ $companyDisplayName }}" class="logo-icon logo-icon-img" style="width:36px; height:36px; max-width:36px; max-height:36px; object-fit:contain; border-radius:8px;">
            @elseif($sidebarActiveCompany || Auth::user()->is_admin === 'COM')
                <div class="logo-img align-items-center gap-2" style="font-weight:700; color:#1e293b; font-size:15px; padding: 4px 0;">
                    <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width:34px; height:34px; font-size:15px; font-weight:800; flex-shrink:0;">
                        {{ strtoupper(substr($companyDisplayName, 0, 1)) }}
                    </div>
                    <span class="text-truncate" style="max-width:145px;" title="{{ $companyDisplayName }}">{{ $companyDisplayName }}</span>
                </div>
                <div class="logo-icon logo-icon-img rounded-3 bg-primary text-white align-items-center justify-content-center shadow-sm" style="width:34px; height:34px; font-weight:800; font-size:15px;">
                    {{ strtoupper(substr($companyDisplayName, 0, 1)) }}
                </div>
            @else
                <div class="logo-img align-items-center gap-2" style="padding: 4px 0;">
                    <div class="rounded-3 text-white d-flex align-items-center justify-content-center shadow-sm" style="width:34px; height:34px; font-weight:800; font-size:16px; background:linear-gradient(135deg, #1e40af 0%, #2563eb 100%); flex-shrink:0;">
                        A
                    </div>
                    <div class="d-flex align-items-baseline" style="font-family:'Inter', system-ui, sans-serif; white-space:nowrap;">
                        <span style="font-size:17px; font-weight:800; color:#1e3a8a; letter-spacing:-0.4px;">Act-T</span>
                        <span style="font-size:17px; font-weight:700; color:#2563eb; letter-spacing:-0.4px; margin-left:4px;">Connect</span>
                        <sup style="font-size:9.5px; font-weight:700; color:#3b82f6; margin-left:2px; top:-6px; position:relative;">™</sup>
                    </div>
                </div>
                <div class="logo-icon logo-icon-img rounded-3 text-white align-items-center justify-content-center shadow-sm" style="width:34px; height:34px; font-weight:800; font-size:16px; background:linear-gradient(135deg, #1e40af 0%, #2563eb 100%);">
                    A
                </div>
            @endif
        </div>

        @if(Auth::user()->is_admin === 'ADM' && $sidebarActiveCompany)
            <div class="px-2 py-1 mx-2 mb-2 rounded bg-primary text-white text-center shadow-sm sidebar-active-scope-badge" style="font-size:11px;">
                <i class="ri-building-line me-1"></i> <strong class="d-block text-truncate">{{ $sidebarActiveCompany->name }}</strong>
                <span class="badge bg-white text-primary" style="font-size:9px;">Active Scope</span>
            </div>
        @elseif(Auth::user()->is_admin === 'COM')
            <div class="px-2 py-1 mx-2 mb-2 rounded bg-primary text-white text-center shadow-sm sidebar-active-scope-badge" style="font-size:11px;">
                <i class="ri-building-line me-1"></i> <strong class="d-block text-truncate">{{ Auth::user()->name }}</strong>
                <span class="badge bg-white text-primary" style="font-size:9px;">{{ Auth::user()->company_code }}</span>
            </div>
        @endif

        {{-- FIXED MAIN : DASHBOARD --}}
        <ul class="menu sidebar-pinned-menu mb-1">
            <li class="menu-title"><span>Main</span></li>

            @if(Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && $permission->dash_show == 2))
            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="ri-dashboard-3-line"></i>
                    <span>Dashboards</span>
                </a>
            </li>
            @endif
        </ul>
    </div>

    {{-- ============================================================== --}}
    {{-- 2. SCROLLABLE LOWER SECTION (Sections after Main : Dashboards) --}}
    {{-- ============================================================== --}}
    <div class="sidebar-menu-scrollable" id="sidebarMenuScrollable">
        <ul class="menu pb-4">

            {{-- MY COMPANIES --}}
            @if(Auth::user()->is_admin == 'ADM' || ($permission && ($permission->company_show == 2 || $permission->all_company_view == 2)))
            <li class="{{ request()->is('companies*') ? 'active' : '' }}">
                <a href="{{ route('companies.index') }}">
                    <i class="ri-building-line"></i>
                    <span>My Companies</span>
                </a>
            </li>
            @endif


        {{-- ============================================================== --}}
        {{-- 2. CRM & SALES                                                 --}}
        {{-- ============================================================== --}}
        @php
            $canSeeLeads = \App\Services\CompanyModuleService::hasModule('leads') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && (
                $permission->lead_show == 2 ||
                $permission->all_lead_view == 2 ||
                $permission->lead_status_show == 2 ||
                $permission->lead_source_show == 2 ||
                $permission->opportunity_show == 2
            )));
            $canSeeClients = \App\Services\CompanyModuleService::hasModule('clients') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_client_view == 2 || $permission->client_show == 2)));
            $canSeeQuotations = \App\Services\CompanyModuleService::hasModule('quotations') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && $permission->quotation_view == 2));
        @endphp

        @if($canSeeLeads || $canSeeClients || $canSeeQuotations)
        <li class="menu-title"><span>CRM &amp; Sales</span></li>
        @endif

        {{-- LEADS DROPDOWN --}}
        @if($canSeeLeads)
        <li class="nav-item dropdown {{ request()->is('*lead*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" role="button" aria-expanded="{{ request()->is('*lead*') ? 'true' : 'false' }}" aria-controls="leadsMenu" class="nav-link sidebar-dropdown-toggle {{ request()->is('*lead*') ? '' : 'collapsed' }}" data-target="#leadsMenu">
                <i class="ri-user-search-line"></i>
                <span>Leads</span>
                <i class="ri-arrow-down-s-line float-end transition-arrow arrow"></i>
            </a>

            <ul class="list-unstyled submenu {{ request()->is('*lead*') ? 'show' : '' }}" id="leadsMenu">
                <li class="{{ request()->routeIs('admin-leads.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin-leads.index') }}"><i class="ri-user-shared-line me-1"></i> Lead</a>
                </li>
                <li class="{{ request()->routeIs('lead_quotations.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('lead_quotations.index') }}"><i class="ri-medal-line me-1"></i> Opportunities</a>
                </li>
                <li class="{{ request()->routeIs('lead-sources.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('lead-sources.index') }}"><i class="ri-share-forward-line me-1"></i> Source</a>
                </li>
                <li class="{{ request()->routeIs('lead-statuses.index') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('lead-statuses.index') }}"><i class="ri-flag-line me-1"></i> Status</a>
                </li>
            </ul>
        </li>
        @endif

        {{-- CLIENTS --}}
        @if($canSeeClients)
        <li class="{{ request()->is('clients*') ? 'active' : '' }}">
            <a href="{{ route('clients.index') }}">
                <i class="ri-briefcase-4-line"></i>
                <span>Client</span>
            </a>
        </li>
        @endif

        {{-- QUOTATION --}}
        @if($canSeeQuotations)
        <li class="{{ request()->is('quotations*') ? 'active' : '' }}">
            <a href="{{ route('quotations.index') }}">
                <i class="ri-file-text-line"></i>
                <span>Quotation</span>
            </a>
        </li>
        @endif


        {{-- ============================================================== --}}
        {{-- 3. PROJECT WORKSPACE & EXECUTION                              --}}
        {{-- ============================================================== --}}
        @php
            $canSeeProjects = \App\Services\CompanyModuleService::hasModule('projects') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || Auth::user()->is_admin == 'CLI' || ($permission && ($permission->all_project_view == 2 || $permission->project_show == 2)));
            $canSeeTasks = \App\Services\CompanyModuleService::hasModule('tasks') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_task_view == 2 || $permission->task_show == 2)));
            $canSeePlans = \App\Services\CompanyModuleService::hasModule('planning') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || Auth::user()->is_admin == 'EMP');
            $canSeeTimesheet = \App\Services\CompanyModuleService::hasModule('timesheets') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_timesheet_view == 2 || $permission->timesheet_show == 2)));
            $canSeeTesting = \App\Services\CompanyModuleService::hasModule('testings') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_testing_view == 2 || $permission->testing_show == 2)));
            $canSeePerformance = \App\Services\CompanyModuleService::hasModule('performance') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || Auth::user()->is_admin == 'EMP');
        @endphp

        @if($canSeeProjects || $canSeeTasks || $canSeePlans || $canSeeTimesheet || $canSeeTesting || $canSeePerformance)
        <li class="menu-title"><span>Work &amp; Delivery</span></li>
        @endif

        {{-- PROJECTS --}}
        @if($canSeeProjects)
        <li class="{{ (request()->is('projects*') && !request()->routeIs('projects.planning.*')) ? 'active' : '' }}">
            <a href="{{ route('projects.index') }}">
                <i class="ri-folders-line"></i>
                <span>Projects</span>
            </a>
        </li>
        @endif

        {{-- TASKS --}}
        @if($canSeeTasks)
        <li class="{{ request()->is('tasks*') ? 'active' : '' }}">
            <a href="{{ route('tasks.index') }}">
                <i class="ri-checkbox-circle-line"></i>
                <span>Task</span>
            </a>
        </li>
        @endif

        {{-- WEEKLY / MONTHLY PLANNING HUB --}}
        @if($canSeePlans)
        <li class="{{ request()->routeIs('projects.planning.*') ? 'active' : '' }}">
            <a href="{{ route('projects.planning.index') }}">
                <i class="ri-calendar-todo-line"></i>
                <span>Weekly / Monthly Plans</span>
            </a>
        </li>
        @endif

        {{-- TIMESHEET --}}
        @if($canSeeTimesheet)
        <li class="{{ request()->is('*timesheet*') ? 'active' : '' }}">
            <a href="{{ url('timesheet') }}">
                <i class="ri-time-line"></i>
                <span>Timesheet</span>
            </a>
        </li>
        @endif

        {{-- TESTING / QA --}}
        @if($canSeeTesting)
        <li class="{{ request()->is('testings*') ? 'active' : '' }}">
            <a href="{{ route('testings.index') }}">
                <i class="ri-test-tube-line"></i>
                <span>Testing</span>
            </a>
        </li>
        @endif

        {{-- PERFORMANCE --}}
        @if($canSeePerformance)
        <li class="{{ request()->is('performance*') ? 'active' : '' }}">
            <a href="{{ route('performance.index') }}">
                <i class="ri-line-chart-line"></i>
                <span>Performance</span>
            </a>
        </li>
        @endif


        {{-- ============================================================== --}}
        {{-- 4. COLLABORATION & SUPPORT                                    --}}
        {{-- ============================================================== --}}
        @php
            $canSeeChats = \App\Services\CompanyModuleService::hasModule('chats') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || Auth::user()->is_admin == 'EMP' || (Auth::user()->is_admin == 'CLI' && $permission && $permission->project_client_chat_access == 2));
            $canSeeMeetings = \App\Services\CompanyModuleService::hasModule('meetings') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_meeting_view == 2 || $permission->meeting_show == 2 || $permission->meeting_calendar_manage == 2 || $permission->meeting_add == 2)));
            $canSeeTickets = \App\Services\CompanyModuleService::hasModule('tickets') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_ticket_view == 2 || $permission->ticket_show == 2)));
        @endphp

        @if($canSeeChats || $canSeeMeetings || $canSeeTickets)
        <li class="menu-title"><span>Collaboration</span></li>
        @endif

        {{-- UNIFIED CHATS (WHATSAPP-STYLE HUB) --}}
        @if($canSeeChats)
        @php
            $sidebarChatUnread = 0;
            try {
                $sidebarChatUnread = (int)(\App\Http\Controllers\ProjectChatHubController::getUnreadChatCount(Auth::user())['total_unread'] ?? 0);
            } catch (\Throwable $e) {
                $sidebarChatUnread = 0;
            }
        @endphp
        <li class="{{ request()->routeIs('project-chats.*') ? 'active' : '' }}" style="position:relative;">
            <a href="{{ route('project-chats.index') }}"
               id="sidebarChatsLink"
               class="{{ request()->routeIs('project-chats.*') ? 'active' : '' }}"
               title="{{ $sidebarChatUnread > 0 ? $sidebarChatUnread . ' unread chat message(s)' : 'Chats' }}"
               style="position:relative;">
                <i class="ri-message-3-line"></i>
                <span>Chats</span>
                <em id="sidebarChatUnreadBadge"
                    class="sidebar-chat-badge {{ $sidebarChatUnread > 0 ? '' : 'd-none' }}"
                    aria-label="{{ $sidebarChatUnread }} unread messages">{{ $sidebarChatUnread > 99 ? '99+' : $sidebarChatUnread }}</em>
            </a>
        </li>
        @endif

        {{-- EVENT & MEETINGS --}}
        @if($canSeeMeetings)
        <li class="{{ request()->is('meetings*') ? 'active' : '' }}">
            <a href="{{ route('meetings.index') }}">
                <i class="ri-calendar-event-line"></i>
                <span>Event &amp; Meetings</span>
            </a>
        </li>
        @endif

        {{-- TICKET / SUPPORT --}}
        @if($canSeeTickets)
        <li class="{{ request()->is('ticket*') ? 'active' : '' }}">
            <a href="{{ route('ticket.index') }}">
                <i class="ri-customer-service-2-line"></i>
                <span>Ticket</span>
            </a>
        </li>
        @endif


        {{-- ============================================================== --}}
        {{-- 5. HR & ORGANIZATION                                          --}}
        {{-- ============================================================== --}}
        @php
            $canSeeEmployees = \App\Services\CompanyModuleService::hasModule('employees') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_employee_view == 2 || $permission->employee_view == 2)));
            $canSeeDepartments = \App\Services\CompanyModuleService::hasModule('departments') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_department_view == 2 || $permission->department_show == 2 || $permission->department_add == 2 || $permission->department_edit == 2 || $permission->department_delete == 2)));
            $canSeeTeams = \App\Services\CompanyModuleService::hasModule('teams') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && $permission->team_show == 2));
        @endphp

        @if($canSeeEmployees || $canSeeDepartments || $canSeeTeams)
        <li class="menu-title"><span>Organization</span></li>
        @endif

        {{-- EMPLOYEES --}}
        @if($canSeeEmployees)
        <li class="{{ request()->is('employees*') ? 'active' : '' }}">
            <a href="{{ route('employees.index') }}">
                <i class="ri-user-settings-line"></i>
                <span>Employee</span>
            </a>
        </li>
        @endif

        {{-- DEPARTMENTS --}}
        @if($canSeeDepartments)
        <li class="{{ request()->is('departments*') ? 'active' : '' }}">
            <a href="{{ route('departments.index') }}">
                <i class="ri-node-tree"></i>
                <span>Department</span>
            </a>
        </li>
        @endif

        {{-- TEAMS --}}
        @if($canSeeTeams)
        <li class="{{ request()->is('teams*') ? 'active' : '' }}">
            <a href="{{ route('teams.index') }}">
                <i class="ri-group-line"></i>
                <span>Teams</span>
            </a>
        </li>
        @endif


        {{-- ============================================================== --}}
        {{-- 6. ACCESS & SETTINGS                                          --}}
        {{-- ============================================================== --}}
        @php
            $canSeeRoles = \App\Services\CompanyModuleService::hasModule('roles_permissions') && (Auth::user()->is_admin == 'ADM' || Auth::user()->is_admin == 'COM' || ($permission && ($permission->all_role_view == 2 || $permission->role_show == 2)));
            $canSeePermissions = \App\Services\CompanyModuleService::hasModule('roles_permissions') && (Auth::user()->is_admin == 'ADM' || ($permission && ($permission->all_permission_view == 2 || $permission->permission_show == 2)));
            $canSeeActivities = (Auth::user()->is_admin == 'ADM' || ($permission && ($permission->activity_log_view == 2 || $permission->activity_log_delete == 2)));
        @endphp

        @if($canSeeRoles || $canSeePermissions || $canSeeActivities)
        <li class="menu-title"><span>Access &amp; Security</span></li>
        @endif

        {{-- ROLES --}}
        @if($canSeeRoles)
        <li class="{{ request()->is('roles*') ? 'active' : '' }}">
            <a href="{{ route('roles.index') }}">
                <i class="ri-shield-user-line"></i>
                <span>Role</span>
            </a>
        </li>
        @endif

        {{-- PERMISSIONS --}}
        @if($canSeePermissions)
        <li class="{{ request()->is('permissions*') ? 'active' : '' }}">
            <a href="{{ route('permissions.index') }}">
                <i class="ri-key-2-line"></i>
                <span>Permission</span>
            </a>
        </li>
        @endif

        {{-- ACTIVITY LOGS & DB SPACE MANAGER --}}
        @if($canSeeActivities)
        <li class="{{ request()->is('activity-logs*') ? 'active' : '' }}">
            <a href="{{ route('activities.index') }}">
                <i class="ri-history-line"></i>
                <span>Activity Logs</span>
            </a>
        </li>
        @endif

        </ul>
    </div>
</div>
