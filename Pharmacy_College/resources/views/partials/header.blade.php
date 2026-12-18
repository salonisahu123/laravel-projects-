  @php
    $cmsHeaderSettings = $siteSettings ?? \App\Services\PublicSiteDataService::getSiteSettings();
    $topHelpline = $cmsHeaderSettings['contact_helpline'] ?? '+91 9889032645';
    $topHelplineHref = 'tel:' . preg_replace('/[^+\d]/', '', $topHelpline);
    $topEmail = $cmsHeaderSettings['contact_email'] ?? 'srgi.directorph@gmail.com';
  @endphp
  <!-- ==========================================================================
       TOP UTILITY HEADER BAR
       ========================================================================== -->
  <div class="top-bar">
    <div class="top-bar-container">
      <div class="top-bar-left">
        <span><i class="fa-solid fa-phone"></i> Helpline:
          <a href="{{ $topHelplineHref }}" style="color: #ffffff; font-weight: 700;">
            {{ $topHelpline }}
          </a>
        </span>

        <span><i class="fa-solid fa-envelope"></i>
          <a href="mailto:{{ $topEmail }}" style="color: #ffffff;">
            {{ $topEmail }}
          </a>
        </span>

        <a href="{{ route('page.contact') }}"><i class="fa-solid fa-location-dot"></i> Address</a>
      </div>

      <div class="top-bar-right">
        <a class="top-bar-link" href="{{ route('page.nirf') }}">NIRF</a>
        <a class="top-bar-link" href="{{ route('page.iqac') }}">IQAC</a>
        <a class="top-bar-link" href="{{ route('page.career') }}">Careers</a>
        <a class="top-bar-link" href="{{ route('page.alumni') }}">Alumni</a>
        <a class="top-bar-link" href="{{ route('page.downloads') }}">Downloads</a>
        <a class="top-btn" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
          <i class="fa-solid fa-lock" style="font-size: 0.75rem;"></i>
          {{ auth()->check() ? 'Dashboard' : 'ERP Login' }}
        </a>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       MAIN NAVIGATION NAVBAR HEADER
       ========================================================================== -->
  <header class="main-header">
    <div class="header-container">
      <a class="logo-container" href="{{ route('home') }}" id="brand-logo-link"
        title="SR Group of Institutions - College of Pharmacy Jhansi">
        <img src="{{ asset('assets/pharmacy_logo.png') }}" alt="SR Group of Institutions - College of Pharmacy Jhansi"
          class="brand-logo-img">
      </a>

      <nav>
        <ul class="nav-menu">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('page.about') ? 'active' : '' }}" href="{{ route('page.about') }}">About Us</a></li>

          <li class="nav-item nav-has-dropdown">
            <a class="nav-link {{ request()->routeIs('page.academics','page.courses','page.departments','page.faculty','page.faculty.detail') ? 'active' : '' }}" href="{{ route('page.academics') }}">
              Academics <i class="fa-solid fa-chevron-down"></i>
            </a>
            <ul class="nav-dropdown-menu">
              <li class="nav-dropdown-item has-submenu">
                <a class="nav-dropdown-link" href="{{ route('page.courses') }}">
                  <span class="dropdown-link-content">
                    <i class="fa-solid fa-graduation-cap dropdown-icon"></i>
                    <span>Courses Offered</span>
                  </span>
                  <i class="fa-solid fa-chevron-right sub-arrow"></i>
                </a>
                <ul class="nav-sub-dropdown">
                  @forelse($globalCourses ?? [] as $gCourse)
                    <li><a href="{{ route('page.courses') }}#{{ \Illuminate\Support\Str::slug($gCourse->short_name ?: $gCourse->code) }}"><i class="fa-solid fa-pills"></i> {{ $gCourse->name }} ({{ $gCourse->short_name }}) - {{ $gCourse->duration_years }} Yrs</a></li>
                  @empty
                    <li><a href="{{ route('page.courses') }}#dpharm"><i class="fa-solid fa-pills"></i> Diploma in Pharmacy (D.Pharm) - 2 Yrs</a></li>
                    <li><a href="{{ route('page.courses') }}#bpharm"><i class="fa-solid fa-capsules"></i> Bachelor of Pharmacy (B.Pharm) - 4 Yrs</a></li>
                  @endforelse
                </ul>
              </li>

              <li class="nav-dropdown-item has-submenu">
                <a class="nav-dropdown-link" href="{{ route('page.departments') }}">
                  <span class="dropdown-link-content">
                    <i class="fa-solid fa-building-columns dropdown-icon"></i>
                    <span>Departments</span>
                  </span>
                  <i class="fa-solid fa-chevron-right sub-arrow"></i>
                </a>
                <ul class="nav-sub-dropdown">
                  @forelse($globalDepartments ?? [] as $gDept)
                    <li><a href="{{ route('page.departments') }}#{{ \Illuminate\Support\Str::slug($gDept->dept_name) }}"><i class="fa-solid fa-flask-vial"></i> {{ $gDept->dept_name }}</a></li>
                  @empty
                    <li><a href="{{ route('page.departments') }}#pharmaceutics"><i class="fa-solid fa-flask-vial"></i> Dept. of Pharmaceutics</a></li>
                  @endforelse
                </ul>
              </li>

              <li class="nav-dropdown-item">
                <a class="nav-dropdown-link" href="{{ route('page.faculty') }}">
                  <span class="dropdown-link-content">
                    <i class="fa-solid fa-users dropdown-icon"></i>
                    <span>Faculty &amp; Staff</span>
                  </span>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link {{ request()->routeIs('page.admissions') ? 'active' : '' }}" href="{{ route('page.admissions') }}">Admissions</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('page.research') ? 'active' : '' }}" href="{{ route('page.research') }}">R&amp;D</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('page.placement') ? 'active' : '' }}" href="{{ route('page.placement') }}">Placement</a></li>

          <li class="nav-item nav-has-dropdown">
            <a class="nav-link {{ request()->routeIs('page.life','page.clubs*') ? 'active' : '' }}" href="{{ route('page.life') }}">
              Life at SRGI <i class="fa-solid fa-chevron-down"></i>
            </a>
            <ul class="nav-dropdown-menu">
              <li class="nav-dropdown-item">
                <a class="nav-dropdown-link" href="{{ route('page.life') }}">LIFE AT SRGI</a>
              </li>
              <li class="nav-dropdown-item">
                <a class="nav-dropdown-link" href="{{ route('page.clubs') }}">SRGI CLUBS</a>
              </li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link {{ request()->routeIs('page.achievements') ? 'active' : '' }}" href="{{ route('page.achievements') }}">Achievements</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('page.contact') ? 'active' : '' }}" href="{{ route('page.contact') }}">Contact</a></li>
          <li class="nav-item"><a class="nav-apply-btn" href="{{ route('page.admissions') }}">Apply Now</a></li>
        </ul>
      </nav>

      <button class="mobile-toggle" id="mobile-hamburger" aria-label="Open Navigation Menu">☰</button>
    </div>
  </header>

  <!-- Mobile Drawer Menu Overlay -->
  <div class="mobile-nav-overlay" id="mobile-nav-overlay"></div>
  <div class="mobile-nav-drawer" id="mobile-nav-drawer">
    <div class="logo-area">
      <img src="{{ asset('assets/pharmacy_logo.png') }}" alt="SRGI Pharmacy Logo"
        style="height: 44px; background: white; border-radius: 4px; padding: 2px;">
      <span style="font-size: 1.05rem; font-weight: 800; color: var(--accent-yellow);">SRGI PHARMACY</span>
      <button style="background:none; border:none; color:white; font-size:1.5rem; cursor:pointer;"
        onclick="closeMobileDrawer()">×</button>
    </div>
    <ul>
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('page.about') }}">About Us</a></li>
      <li><a href="{{ route('page.academics') }}">Academics</a></li>
      <li style="padding-left: 15px;"><a href="{{ route('page.courses') }}" style="font-size: 0.9rem; color: #cbd5e1;">↳ Courses Offered</a></li>
      <li style="padding-left: 15px;"><a href="{{ route('page.departments') }}" style="font-size: 0.9rem; color: #cbd5e1;">↳ Departments</a></li>
      <li style="padding-left: 15px;"><a href="{{ route('page.faculty') }}" style="font-size: 0.9rem; color: #cbd5e1;">↳ Faculty &amp; Staff</a></li>
      <li><a href="{{ route('page.admissions') }}">Admissions</a></li>
      <li><a href="{{ route('page.research') }}">R&amp;D Cell</a></li>
      <li><a href="{{ route('page.placement') }}">Placements</a></li>
      <li><a href="{{ route('page.life') }}">Life at SRGI</a></li>
      <li><a href="{{ route('page.achievements') }}">Achievements</a></li>
      <li><a href="{{ route('page.nirf') }}">NIRF</a></li>
      <li><a href="{{ route('page.iqac') }}">IQAC</a></li>
      <li><a href="{{ route('page.career') }}">Careers</a></li>
      <li><a href="{{ route('page.alumni') }}">Alumni</a></li>
      <li><a href="{{ route('page.downloads') }}">Downloads</a></li>
      <li><a href="{{ route('page.contact') }}">Contact Us</a></li>
      <li><a href="{{ auth()->check() ? route('dashboard') : route('login') }}" style="color: var(--accent-yellow); font-weight: 700;">ERP Portal Login</a></li>
    </ul>
  </div>
