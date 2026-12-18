@php
use App\Helpers\PermissionHelper;
@endphp

<nav class="sidebar sidebar-offcanvas" id="sidebar">

<ul class="nav">

    {{-- ================= DASHBOARD ================= --}}
    @if(
        PermissionHelper::hasPermission('Dashboard', 'view_all') ||
        PermissionHelper::hasPermission('Dashboard', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-gauge-high menu-icon"></i>
            <span class="menu-title">Dashboard</span>
        </a>
    </li>
    @endif


    {{-- ================= ROLES ================= --}}
    @if(
        PermissionHelper::hasPermission('Roles', 'view_all') ||
        PermissionHelper::hasPermission('Roles', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link d-flex align-items-center" href="{{ route('admin.roles.index') }}">
            <i class="fa-solid fa-user-shield menu-icon me-2"></i>
            <span class="menu-title">Roles</span>
        </a>
    </li>
    @endif


  {{-- ================= PERMISSIONS ================= --}}
    @if(
        PermissionHelper::hasPermission('Permissions', 'view_all') ||
        PermissionHelper::hasPermission('Permissions', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#permissionManagement">
            <i class="fa-solid fa-key menu-icon"></i>
            <span class="menu-title">Permissions</span>
            <i class="menu-arrow"></i>
        </a>
    
        <div class="collapse" id="permissionManagement">
            <ul class="nav flex-column sub-menu">
    
                @if(PermissionHelper::hasPermission('Permissions', 'add'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.permissions.create') }}">
                        Add Permission
                    </a>
                </li>
                @endif
    
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.permissions.index') }}">
                        Permission List
                    </a>
                </li>
    
            </ul>
        </div>
    </li>
    @endif


   {{-- ================= STAFF MANAGEMENT ================= --}}
    @if(
        PermissionHelper::hasPermission('Staff Management', 'view_all') ||
        PermissionHelper::hasPermission('Staff Management', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#staffManagement">
            <i class="fa-solid fa-user-tie menu-icon"></i>
            <span class="menu-title">Staff</span>
            <i class="menu-arrow"></i>
        </a>
    
        <div class="collapse" id="staffManagement">
            <ul class="nav flex-column sub-menu">
    
                @if(PermissionHelper::hasPermission('Staff Management', 'add'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.staff.create') }}">
                        Add Staff
                    </a>
                </li>
                @endif
    
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.staff.index') }}">
                        Staff List
                    </a>
                </li>
    
            </ul>
        </div>
    </li>
    @endif


    {{-- ================= CLIENT MANAGEMENT ================= --}}
    @if(
        PermissionHelper::hasPermission('Client Management', 'view_all') ||
        PermissionHelper::hasPermission('Client Management', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#clientManagement">
            <i class="fa-solid fa-building-user menu-icon"></i>
            <span class="menu-title">Clients</span>
            <i class="menu-arrow"></i>
        </a>

        <div class="collapse" id="clientManagement">
            <ul class="nav flex-column sub-menu">
                
                @if(PermissionHelper::hasPermission('Client Management', 'add'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.clients.create') }}">
                        Add client
                    </a>
                </li>
                @endif
                
                 <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.clients.index') }}">
                        Clients list
                    </a>
                </li>

            </ul>
        </div>
    </li>
    @endif


    {{-- ================= PROJECTS ================= --}}
    @if(
        PermissionHelper::hasPermission('Projects', 'view_all') ||
        PermissionHelper::hasPermission('Projects', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#projectsMenu">
            <i class="fa-solid fa-diagram-project menu-icon"></i>
            <span class="menu-title">Projects</span>
            <i class="menu-arrow"></i>
        </a>

        <div class="collapse" id="projectsMenu">
            <ul class="nav flex-column sub-menu">

                @if(PermissionHelper::hasPermission('Projects', 'add'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.projects.create') }}">
                        Add Project
                    </a>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.projects.index') }}">
                        All Projects
                    </a>
                </li>

            </ul>
        </div>
    </li>
    @endif


    {{-- ================= DOCUMENT MANAGEMENT ================= --}}
    @if(
        PermissionHelper::hasPermission('Document Management', 'view_all') ||
        PermissionHelper::hasPermission('Document Management', 'view_own')
    )
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.documents.index') }}">
            <i class="fa-solid fa-folder-open menu-icon"></i>
            <span class="menu-title">Documents</span>
        </a>
    </li>
    @endif
 

   {{-- ================= TASK MANAGEMENT ================= --}}
@if(
    PermissionHelper::hasPermission('Task Management', 'view_all') ||
    PermissionHelper::hasPermission('Task Management', 'view_own')
)
<li class="nav-item">

    <a class="nav-link" data-bs-toggle="collapse" href="#taskManagement">

        <i class="fa-solid fa-list-check menu-icon"></i>

        <span class="menu-title">
            Tasks
        </span>

        <i class="menu-arrow"></i>

    </a>

    <div class="collapse" id="taskManagement">

        <ul class="nav flex-column sub-menu">

            @if(PermissionHelper::hasPermission('Task Management', 'add'))
            <li class="nav-item">

                <a class="nav-link"
                   href="{{ route('admin.tasks.create') }}">

                    Add Task

                </a>

            </li>
            @endif

            <li class="nav-item">

                <a class="nav-link"
                   href="{{ route('admin.tasks.index') }}">

                    Task List

                </a>

            </li>

        </ul>

    </div>

</li>
@endif

@if(
    PermissionHelper::hasPermission('Completion Reports', 'view_all') ||
    PermissionHelper::hasPermission('Completion Reports', 'view_own')
)
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.completion-reports.index') }}">
            <i class="typcn typcn-document-text menu-icon"></i>
            <span class="menu-title">Completion Reports</span>
        </a>
    </li>
@endif


   {{-- ================= AUDIT LOGS ================= --}}
    
    @if(PermissionHelper::hasPermission('Audit Logs', 'view_all'))
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.audit-logs.index') }}">
            <i class="fa-solid fa-clock-rotate-left menu-icon"></i>
            <span class="menu-title">Audit Logs</span>
        </a>
    </li>
    @endif


 

</ul>

</nav>