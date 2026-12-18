@php
    $user = Auth::user();
    $words = preg_split('/\s+/', trim(preg_replace('/^(Dr\.|Mr\.|Mrs\.|Ms\.|Prof\.)\s+/i', '', $user->name)));
    $initials = strtoupper(substr($words[0] ?? 'P', 0, 1) . substr($words[1] ?? '', 0, 1));
@endphp

<nav id="sidebar">
   <div class="sidebar_blog_1">
      <div class="sidebar-header">
         <div class="logo_section">
            <a href="{{ route('dashboard') }}">
               <img class="logo_icon img-responsive" src="{{ asset('assets/pharmacy_logo.png') }}" alt="SRGI College of Pharmacy" />
            </a>
         </div>
      </div>

      <div class="sidebar_user_info">
         <div class="user_profle_side">
            <div class="avatar-circle">{{ $initials }}</div>
            <div class="user_info">
               <h6>{{ $user->name }}</h6>
               <p><span class="online_animation"></span> {{ $user->role->name ?? 'Principal & Admin' }}</p>
            </div>
         </div>
      </div>
   </div>

   <div class="sidebar_blog_2">
      <h4>Academic &amp; Operations</h4>

      <ul class="list-unstyled components">
         <li class="has-submenu {{ request()->routeIs('dashboard','admin.pending-tasks') ? 'active' : '' }}">
            <a href="javascript:void(0)" class="menu-toggle" onclick="var sub=this.nextElementSibling; sub.style.display = sub.style.display==='none' ? 'block' : 'none';">
               <span class="nav-icon-badge"><i class="fa-solid fa-gauge-high"></i></span>
               <span>Dashboard</span>
               <i class="fa-solid fa-chevron-down submenu-arrow"></i>
            </a>
            <ul class="submenu" style="display:{{ request()->routeIs('dashboard','admin.pending-tasks') ? 'block' : 'none' }};">
               <li>
                  <a href="{{ route('admin.pending-tasks') }}">
                     <span class="nav-icon-badge"><i class="fa-solid fa-list-check"></i></span>
                     <span>Pending Tasks Board</span>
                  </a>
               </li>
               <li>
                  <a href="{{ route('dashboard') }}">
                     <span class="nav-icon-badge"><i class="fa-solid fa-chart-pie"></i></span>
                     <span>Overview Dashboard</span>
                  </a>
               </li>
            </ul>
         </li>

         <li class="{{ request()->routeIs('admin.locations.*') ? 'active' : '' }}">
            <a href="{{ route('admin.locations.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-map-location-dot"></i></span>
               <span>Labs &amp; Locations</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
            <a href="{{ route('admin.departments.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-building-columns"></i></span>
               <span>Department Module</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
            <a href="{{ route('admin.courses.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-graduation-cap"></i></span>
               <span>Courses &amp; Subjects</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
            <a href="{{ route('admin.enquiries.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-phone-volume"></i></span>
               <span>Admission Enquiries</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
            <a href="{{ route('admin.students.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-user-graduate"></i></span>
               <span>Students &amp; Barcode ID</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.faculty.*') ? 'active' : '' }}">
            <a href="{{ route('admin.faculty.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-chalkboard-user"></i></span>
               <span>Faculty &amp; Staff</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.lab-inventory.*') ? 'active' : '' }}">
            <a href="{{ route('admin.lab-inventory.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-flask-vial"></i></span>
               <span>Lab Inventory &amp; Expiry</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.library.*') ? 'active' : '' }}">
            <a href="{{ route('admin.library.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-book-open-reader"></i></span>
               <span>Digital Library</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.tasks.*') ? 'active' : '' }}">
            <a href="{{ route('admin.tasks.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-clipboard-check"></i></span>
               <span>Task Module</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
            <a href="{{ route('admin.tickets.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-headset"></i></span>
               <span>Grievances &amp; Tickets</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.notices.*') ? 'active' : '' }}">
            <a href="{{ route('admin.notices.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-bullhorn"></i></span>
               <span>Notices &amp; Seminars</span>
            </a>
         </li>

         <li class="{{ request()->routeIs('admin.cms.*') ? 'active' : '' }}">
            <a href="{{ route('admin.cms.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-globe"></i></span>
               <span>Website CMS</span>
            </a>
         </li>

         @if ($user->role?->slug === 'super-admin')
            <li class="{{ request()->routeIs('admin.clubs.*') ? 'active' : '' }}">
               <a href="{{ route('admin.clubs.index') }}">
                  <span class="nav-icon-badge"><i class="fa-solid fa-people-group"></i></span>
                  <span>Student Clubs</span>
               </a>
            </li>
         @endif

         <li class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <a href="{{ route('admin.roles.index') }}">
               <span class="nav-icon-badge"><i class="fa-solid fa-user-shield"></i></span>
               <span>Roles &amp; Permissions</span>
            </a>
         </li>

         <li>
            <a href="javascript:void(0)" onclick="document.getElementById('sidebarLogoutForm').submit();">
               <span class="nav-icon-badge"><i class="fa-solid fa-right-from-bracket"></i></span>
               <span>Logout</span>
            </a>
            <form id="sidebarLogoutForm" action="{{ route('logout') }}" method="POST" class="d-none">
               @csrf
            </form>
         </li>
      </ul>
   </div>
</nav>
