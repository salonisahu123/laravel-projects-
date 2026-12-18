<style>
/* -------------------------------------------------------------
   STANDARDIZED PREMIUM ADMIN HEADER NAVBAR (DEEP DARK THEME)
------------------------------------------------------------- */
.navbar {
    position: sticky !important;
    top: 0 !important;
    z-index: 1030 !important;
    background-color: #1e1e2f !important;
    padding: 0 28px !important;
    height: 64px !important;
    min-height: 64px !important;
    max-height: 64px !important;
    margin: 0 !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15) !important;
    display: flex !important;
    align-items: center !important;
    box-sizing: border-box !important;
}

.navbar .container-fluid {
    padding-left: 0 !important;
    padding-right: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
}

.navbar .navbar-wrapper {
    display: inline-flex !important;
    align-items: center !important;
    margin: 0 !important;
    padding: 0 !important;
    gap: 12px !important;
}

/* Hide toggle completely on desktop */
@media (min-width: 992px) {
    .navbar .navbar-toggle {
        display: none !important;
        width: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }
}

/* Navbar Brand Title */
.navbar-brand {
    color: #ffffff !important;
    font-size: 1.18rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.3px !important;
    line-height: normal !important;
    margin: 0 !important;
    padding: 0 !important;
    display: inline-block !important;
    white-space: nowrap !important;
}

/* Navbar User Info */
.nav-item span.fw-bold {
    color: #ffffff !important;
    font-size: 0.98rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.2px !important;
    text-transform: uppercase !important;
    line-height: 1.2 !important;
}

.nav-item span.text-muted {
    color: #b3976d !important;
    font-size: 0.78rem !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    line-height: 1.2 !important;
}

/* Toggle Button Bars for Mobile */
.navbar-toggler .navbar-toggler-bar {
    background-color: #b3976d !important;
    height: 2.5px;
    width: 22px;
    margin: 4px 0;
    transition: 0.25s ease;
    border-radius: 2px;
}

/* Notification Bell Icon - Always Visible & Veerangna Gold Color */
.navbar #alertsDropdown,
.navbar .nav-link#alertsDropdown {
    color: #b3976d !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: relative !important;
    opacity: 1 !important;
    visibility: visible !important;
    padding: 6px 8px !important;
}

.navbar #alertsDropdown i,
.navbar #alertsDropdown .nc-bell-55,
.navbar #alertsDropdown i.nc-icon {
    color: #b3976d !important;
    font-size: 1.35rem !important;
    display: inline-block !important;
    opacity: 1 !important;
    visibility: visible !important;
}

.navbar #alertsDropdown:hover i,
.navbar #alertsDropdown:focus i {
    color: #d8be97 !important;
}

@media (max-width: 991px) {
    .navbar {
        padding: 12px 18px !important;
    }
    .navbar .navbar-toggle {
        display: block !important;
        margin-right: 10px !important;
    }
    .navbar .navbar-toggle .navbar-toggler {
        padding: 6px !important;
        margin: 0 !important;
        border: none !important;
    }
    .navbar-brand {
        font-size: 1rem !important;
    }
}

@media (max-width: 576px) {
    .navbar-brand {
        font-size: 0.92rem !important;
        white-space: normal !important;
    }
}
</style>
<nav class="navbar navbar-expand-lg" style="background-color:#1e1e2f !important;" >
  <div class="container-fluid">
    <div class="navbar-wrapper">
      <div class="navbar-toggle">
        <button type="button" class="navbar-toggler">
          <span class="navbar-toggler-bar bar1"></span>
          <span class="navbar-toggler-bar bar2"></span>
          <span class="navbar-toggler-bar bar3"></span>
        </button>
      </div>
      <a class="navbar-brand" href="javascript:;">Veerangna Chess Academy Dashboard</a>
    </div>

    <div class="collapse navbar-collapse justify-content-end" id="navigation">
      <ul class="navbar-nav d-flex align-items-center">
        @if(Auth::user()->user_type == "admin")
        @php 
          $unreadAlertsCount = \DB::table('attendance_alerts')->where('is_read', false)->count(); 
          $alertsList = \DB::table('attendance_alerts')
              ->where('is_read', false)
              ->join('users', 'attendance_alerts.student_id', '=', 'users.id')
              ->select('attendance_alerts.*', 'users.name as student_name')
              ->orderBy('updated_at', 'desc')
              ->take(5)
              ->get();
        @endphp
        <li class="nav-item dropdown mr-3">
          <a class="nav-link" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="position:relative; color:#b3976d !important;">
            <i class="nc-icon nc-bell-55" style="font-size: 1.35rem; color:#b3976d !important; display:inline-block !important;"></i>
            @if($unreadAlertsCount > 0)
              <span class="badge badge-danger" style="position:absolute; top: 0px; right: 0px; font-size: 0.6rem; padding: 2px 4px; border-radius: 50%;">{{ $unreadAlertsCount }}</span>
            @endif
          </a>
          <div class="dropdown-menu dropdown-menu-right shadow-sm" aria-labelledby="alertsDropdown" style="min-width: 280px; border:none; border-radius:8px;">
            <h6 class="dropdown-header text-uppercase font-weight-bold" style="letter-spacing: 0.5px;">Attendance Alerts (2+ Days Absent)</h6>
            @forelse($alertsList as $alert)
              <a class="dropdown-item" href="#" style="white-space: normal; padding: 8px 15px; border-bottom:1px solid #eee;">
                <i class="fa fa-exclamation-circle text-danger mr-2"></i> 
                <strong>{{ $alert->student_name }}</strong> is absent for {{ $alert->absent_count }} consecutive classes.
              </a>
            @empty
              <span class="dropdown-item text-muted text-center py-2" style="font-size:0.85rem;">No new alerts</span>
            @endforelse
          </div>
        </li>
        @endif

        <li class="nav-item d-flex flex-column text-right">
          <span class="fw-bold" style="font-size: 1.1rem; line-height: 1;">
            {{ Auth::user()->name }}
          </span>
          <span class="text-muted" style="font-size: 0.85rem; line-height: 1;">
            {{ Auth::user()->user_type }}
          </span>
        </li>
      </ul>
    </div>
  </div>
</nav>

<script>
    document.querySelector(".navbar-toggler").addEventListener("click", function () {
    // Body par class add/remove hogi
    document.body.classList.toggle("nav-open");

    // Sidebar toggle animation (agar burger bars animated hain)
    let html = document.getElementsByTagName("html")[0];
    if (html.classList.contains("nav-open")) {
        html.classList.remove("nav-open");
    } else {
        html.classList.add("nav-open");
    }
});

</script>