<style>


/* ===== GLOBAL 4px RADIUS FIX ===== */

/* Bootstrap cards */
.card,
.card-body {
  border-radius: 8px !important;
}

/* Your custom boxes */
.elegant-box {
  border-radius: 8px !important;
}

/* Icon wrapper (optional – agar yeh bhi square chahiye) */
.icon-circle {
  border-radius: 4px !important;
}

/* Inner SVG container */
.elegant-box > .icon-circle > div {
  border-radius: 4px !important;
}

.fa {
  color: #fff;
}
.bg-soft-primary {
  background: #f0f4ff;
}
.bg-soft-success {
  background: #f3f9f4;
}
.bg-soft-info {
  background: #f3f8fc;
}
.bg-soft-warning {
  background: #fff8f0;
}

.hover-box {
  transition: all 0.3s ease;
  border: 1px solid transparent;
}
.hover-box:hover {
  transform: translateY(-4px);
  border-color: rgba(0, 0, 0, 0.05);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
}

.icon-circle {
  width: 60px;
  height: 60px;
  line-height: 60px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
}

</style>

   @php
   use App\Helpers\PermissionHelper;
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

$userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

/* =====================================================
 | Permissions
 ===================================================== */
$canViewAll  = PermissionHelper::check('audit_view_all')
                || strtolower($user->is_admin) === 'admin';

$canViewBank = PermissionHelper::check('audit_view_bank')
                || strtolower($user->role_id) === 'admin';

$canViewOwn  = PermissionHelper::check('audit_view_own');

/* =====================================================
 | Base Query
 ===================================================== */
$query = DB::table('audit_logs')
    ->select('id', 'user_name', 'blood_bank_name', 'action', 'created_at');

/* =====================================================
 | Apply Permissions
 ===================================================== */
if ($canViewAll) {

    // no filter

} elseif ($canViewBank) {

    $query->whereRaw(
        "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
        [$userBank]
    );

} elseif ($canViewOwn) {

    

} else {

    $logs = collect(); // no permission
}

$logs = $logs ?? $query->orderBy('created_at', 'desc')->take(50)->get();
@endphp

<body>

    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
      <x-header />
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
      <x-sidebar />
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
   
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->

  <!-- ============================================================== -->
  <!-- Start Page Content -->
  <!-- ============================================================== -->
<div class="row mt-4 g-4">
  <!-- Super Admin -->
  <div class="col-md-6 ">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-2">Super Admin</h4>
        <div class="row g-3">
  <!-- Blood Bank Management -->
    @if(
    PermissionHelper::check('blood_bank_m_view_own') ||
    PermissionHelper::check('blood_bank_m_view_bank') ||
    PermissionHelper::check('blood_bank_m_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' 
)
  <div class="col-md-6 mt-4">
    <a href="{{ route('blood-banks.index', ['company' => $company]) }}" class="text-decoration-none">
      <div class="elegant-box bg-soft-primary text-dark text-center p-4 rounded-3 hover-box">
        <div class="icon-circle  bg-opacity-10 text-primary mb-3">
<!--       <div style="-->
<!--  width:120px;-->
<!--  height:120px;-->
<!--  display:flex;-->
<!--  align-items:center;-->
<!--  justify-content:center;-->
 
<!--  border-radius:14px;-->
<!--">-->

<!--  <svg-->
<!--    viewBox="0 0 64 64"-->
<!--    width="100"-->
<!--    height="100"-->
<!--    style="display:block;"-->
<!--  >-->
    <!-- bag -->
<!--    <rect x="10" y="18" width="44" height="34" rx="6" fill="#c84e2f"/>-->
    <!-- handle -->
<!--    <rect x="24" y="10" width="16" height="10" rx="4" fill="#c84e2f"/>-->
    <!-- plus -->
<!--    <rect x="30" y="28" width="4" height="16" fill="#ffffff"/>-->
<!--    <rect x="24" y="34" width="16" height="4" fill="#ffffff"/>-->
<!--  </svg>-->

<!--</div>-->

<div style="
    width:140px;
    height:140px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
">
    <img
        src="{{ asset('images/hospital_bag.png') }}"
        alt="Role Management"
        style="
            max-width:150%;
            max-height:150%;
            object-fit:contain;
        "
    >
</div>

        </div>
        <h4 class="fw-semibold mb-0">Blood Bank<br>Management</h4>
      </div>
    </a>
  </div>
  @endif

  <!-- Blood Bank Staff -->
      @if(
    PermissionHelper::check('blood_bank_staff_view_own') ||
    PermissionHelper::check('blood_bank_staff_view_bank') ||
    PermissionHelper::check('blood_bank_staff_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
  <div class="col-md-6 mt-4">
    <a href="{{ route('staff.index', ['company' => $company]) }}" class="text-decoration-none">
      <div class="elegant-box bg-soft-success text-dark text-center p-4 rounded-3 hover-box">
        <div class="icon-circle  bg-opacity-10 text-success mb-3">
          <div style="
  width:120px;
  height:120px;
  display:flex;
  align-items:center;
  justify-content:center;
 
  border-radius:14px;
">

  <svg
    viewBox="0 0 64 64"
    width="100"
    height="100"
    style="display:block;"
  >
    <!-- BACK PERSON -->
    <circle cx="42" cy="20" r="8" fill="#2e7d32"/>
    <path d="M30 44c0-7 24-7 24 0v6H30z" fill="#2e7d32"/>

    <!-- FRONT PERSON -->
    <circle cx="24" cy="22" r="9" fill="#43a047"/>
    <path d="M10 46c0-8 28-8 28 0v6H10z" fill="#43a047"/>
  </svg>

</div>

        </div>
        <h4 class="fw-semibold mb-0">Blood Bank<br>Staff</h4>
      </div>
    </a>
  </div>
  
  @endif

  <!-- ✅ Component & Testing Price -->

     @if(
    PermissionHelper::check('component_view_own') ||
    PermissionHelper::check('component_view_bank') ||
    PermissionHelper::check('component_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-6 mt-4">
    <a href="{{ route('pricing.indexPricing', ['company' => $company]) }}" class="text-decoration-none">
      <div class="elegant-box bg-soft-warning text-dark text-center p-4 rounded-3 hover-box">
        <div class="icon-circle  bg-opacity-10 text-warning mb-3">
<!--        <div style="-->
<!--  width:120px;-->
<!--  height:120px;-->
<!--  display:flex;-->
<!--  align-items:center;-->
<!--  justify-content:center;-->

<!--  border-radius:14px;-->
<!--">-->

<!--  <svg-->
<!--    viewBox="0 0 64 64"-->
<!--    width="100"-->
<!--    height="100"-->
<!--    style="display:block;"-->
<!--  >-->
    <!-- SHIELD -->
<!--    <path-->
<!--      d="M32 5-->
<!--         L52 12-->
<!--         V30-->
<!--         C51 42 32 54 32 50-->
<!--         C32 54 11 42 11 30-->
<!--         V12-->
<!--         Z"-->
<!--      fill="#d39b3a"/>-->

    <!-- CHECK -->
<!--    <path-->
<!--      d="M22 32-->
<!--         L28 38-->
<!--         L42 24"-->
<!--      fill="none"-->
<!--      stroke="#ffffff"-->
<!--      stroke-width="5"-->
<!--      stroke-linecap="round"-->
<!--      stroke-linejoin="round"/>-->
<!--  </svg>-->

<!--</div>-->

<div style="
    width:140px;
    height:140px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
">
    <img
        src="{{ asset('images/yellow_banner.png') }}"
        alt="Role Management"
        style="
            max-width:160%;
            max-height:160%;
            object-fit:contain;
        "
    >
</div>

        </div>
        <h4 class="fw-semibold mb-0">Component &<br>Testing Price</h4>
      </div>
    </a>
  </div>
  @endif
  

   <!-- ✅ Blood Bank & Banners -->
 @if(
    PermissionHelper::check('banner_view_own') ||
    PermissionHelper::check('banner_view_bank') ||
    PermissionHelper::check('banner_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin'
)
<div class="col-md-6 mt-4">
  <a href="{{route('blood-bank-banners.index')}}" class="text-decoration-none">
    <div class="elegant-box bg-soft-info text-dark text-center p-4 rounded-3 hover-box">
      <div class="icon-circle  bg-opacity-10 text-info mb-3">
      <div style="
    width:140px;
    height:140px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
">
    <img
        src="{{ asset('images/blue_banner.png') }}"
        alt="Role Management"
        style="
            max-width:160%;
            max-height:160%;
            object-fit:contain;
        "
    >
</div>

      </div>
      <h4 class="fw-semibold mb-0">Blood Bank <br>Banners</h4>
    </div>
  </a>
</div>
@endif
</div>

      </div>
    </div>
  </div>
 @if(
    PermissionHelper::check('role_permission_view_own') ||
    PermissionHelper::check('role_permission_view_bank') ||
    PermissionHelper::check('role_permission_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
  <!-- Roles & Permissions -->
    <div class="col-md-6 ">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-2">Roles & Permissions</h4>
        <div class="row g-3">

            
          <div class="col-md-6 mt-4">
              <a href="{{route('roles.index', ['company' => $company])}}" class="text-decoration-none">
            <div class="elegant-box bg-soft-info text-dark text-center p-4 rounded-3 hover-box">
              <div class="icon-circle  bg-opacity-10 text-info mb-3">
<!--                 <div style="-->
<!--  width:120px;-->
<!--  height:120px;-->
<!--  display:flex;-->
<!--  align-items:center;-->
<!--  justify-content:center;-->

<!--  border-radius:14px;-->
<!--">-->
<!--<svg width="100" height="100" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">-->

  <!-- Background -->
<!--  <circle cx="60" cy="60" r="52" fill="#3B82F6"/>-->

  <!-- BACK USERS (drawn first) -->
  <!-- Left back user -->
<!--  <circle cx="40" cy="48" r="7" fill="#DBEAFE"/>-->
<!--  <path d="M28 76c0-8 24-8 24 0v4H28v-4z" fill="#DBEAFE"/>-->

  <!-- Right back user -->
<!--  <circle cx="80" cy="48" r="7" fill="#DBEAFE"/>-->
<!--  <path d="M68 76c0-8 24-8 24 0v4H68v-4z" fill="#DBEAFE"/>-->

  <!-- MAIN USER (front) -->
<!--  <circle cx="60" cy="42" r="10" fill="#FFFFFF"/>-->
<!--  <path d="M36 78c0-10 48-10 48 0v6H36v-6z" fill="#FFFFFF"/>-->

  <!-- Gear (front-right) -->
<!--  <g transform="translate(82 82) scale(0.8)">-->
<!--    <circle cx="0" cy="0" r="6" fill="#3B82F6"/>-->
<!--    <circle cx="0" cy="0" r="3" fill="#FFFFFF"/>-->

<!--    <path d="-->
<!--      M0-10 v4-->
<!--      M0 6 v4-->
<!--      M-10 0 h4-->
<!--      M6 0 h4-->
<!--      M-7 -7 l3 3-->
<!--      M4 4 l3 3-->
<!--      M-7 7 l3 -3-->
<!--      M4 -4 l3 -3"-->
<!--      stroke="#FFFFFF"-->
<!--      stroke-width="2"-->
<!--      stroke-linecap="round"-->
<!--    />-->
<!--  </g>-->

<!--</svg>-->



<!--</div>-->
<div style="
    width:140px;
    height:140px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
">
    <img
        src="{{ asset('images/role.png') }}"
        alt="Role Management"
        style="
            max-width:150%;
            max-height:150%;
            object-fit:contain;
        "
    >
</div>


              </div>
              <h4 class="fw-semibold mb-0">Role<br>Management</h4>
            </div>
            </a>
          </div>

     <div class="col-md-6 mt-4">
<a href="{{ route('permissions.index', ['company' => $company]) }}" class="text-decoration-none">

  <div class="elegant-box bg-soft-warning text-dark text-center p-4 rounded-3 hover-box
              d-flex flex-column align-items-center justify-content-center">

    <!-- ICON -->
    <div class="icon-circle bg-opacity-10 mb-3 d-flex align-items-center justify-content-center">

      <!--<div style="-->
      <!--  width:120px;-->
      <!--  height:120px;-->
      <!--  display:flex;-->
      <!--  align-items:center;-->
      <!--  justify-content:center;-->
      <!--  border-radius:14px;-->
      <!--">-->
      <!--  <svg viewBox="0 0 64 64" width="100" height="100">-->
      <!--    <g transform="translate(4,0)">-->
      <!--      <circle cx="20" cy="20" r="10" fill="#f2b84b"/>-->
      <!--      <rect x="28" y="18" width="24" height="6" rx="3" fill="#f2b84b"/>-->
      <!--      <rect x="42" y="24" width="6" height="6" rx="1" fill="#f2b84b"/>-->

      <!--      <rect x="14" y="36" width="26" height="4" rx="2" fill="#f2b84b"/>-->
      <!--      <rect x="14" y="44" width="26" height="4" rx="2" fill="#f2b84b"/>-->

      <!--      <path d="M44 38 L48 42 L54 34"-->
      <!--        fill="none"-->
      <!--        stroke="#f2b84b"-->
      <!--        stroke-width="4"-->
      <!--        stroke-linecap="round"-->
      <!--        stroke-linejoin="round"/>-->
      <!--    </g>-->
      <!--  </svg>-->
      <!--</div>-->
      <div style="
    width:140px;
    height:140px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:14px;
">
    <img
        src="{{ asset('images/yellow.png') }}"
        alt="Role Management"
        style="
            max-width:150%;
            max-height:150%;
            object-fit:contain;
        "
    >
</div>

    </div>

    <!-- TITLE -->
    <h4 class="fw-semibold mb-0 text-center">
      Permission<br>Management
    </h4>

  </div>

</a>

          </div>
            @if( strtolower(Auth::user()->is_admin) === 'admin' || Auth::user()->is_whatsapp_allowed )
           <div class="col-md-6  mt-4">
    <a href="{{route('whatsapp.form', ['company' => $company])}}"
       class="text-decoration-none">

       <div class="elegant-box bg-soft-success text-dark text-center p-4 rounded-3 hover-box
              d-flex flex-column align-items-center justify-content-center">

            <!-- ICON -->
            <div class="icon-circle bg-opacity-10 mb-3 d-flex align-items-center justify-content-center">
                <i class="fab fa-whatsapp"
                   style="font-size:70px; color:#25D366;"></i>
            </div>

            <!-- HEADING -->
            <h4 class="fw-semibold mb-0">
                WhatsApp<br>Messages
            </h4>

        </div>

    </a>
</div>
   @endif

   @if( strtolower(Auth::user()->is_admin) === 'admin' )
   <div class="col-md-6  mt-4">
    <a href="{{route('whatsapp.recharges', ['company' => $company])}}"
       class="text-decoration-none">

       <div class="elegant-box bg-soft-primary text-dark text-center p-4 rounded-3 hover-box
              d-flex flex-column align-items-center justify-content-center">

            <!-- ICON -->
            <div class="icon-circle bg-opacity-10 mb-3 d-flex align-items-center justify-content-center">
                <i class="fa fa-sync-alt"
                   style="font-size:70px; color:#0d6efd;"></i>
            </div>

            <!-- HEADING -->
            <h4 class="fw-semibold mb-0">
                WhatsApp<br>Recharges
            </h4>

        </div>

    </a>
</div>
   @endif     

    <!-- Manage Expenses -->
   <div class="col-md-6 mt-4">
    <a href="{{route('expenses.index', ['company' => $company])}}"
       class="text-decoration-none">

       <div class="elegant-box bg-soft-info text-dark text-center p-4 rounded-3 hover-box
              d-flex flex-column align-items-center justify-content-center">

            <!-- ICON -->
            <div class="icon-circle bg-opacity-10 mb-3 d-flex align-items-center justify-content-center">
                <i class="fa fa-money-bill-wave"
                   style="font-size:70px; color:#17a2b8;"></i>
            </div>

            <!-- HEADING -->
            <h4 class="fw-semibold mb-0">
                Manage<br>Expenses
            </h4>

        </div>

    </a>
</div>

        </div>
      </div>
    </div>
  </div>
    @endif
    
   

</div>




 @if(
    PermissionHelper::check('audit_view_own') ||
    PermissionHelper::check('audit_view_bank') ||
    PermissionHelper::check('audit_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="row mt-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title">Audit Logs</h4>
        <div class="table-responsive">
          <table id="zero_config" class="table table-striped table-bordered no-wrap">
            <thead>
              <tr>
                  <th scope="col">S.No</th>
                <th scope="col">Date</th>
                <th scope="col">User Name</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($logs as $key => $log)
                <tr>
                    <td>{{++$key}}</td>
                <td>
   {{ \Carbon\Carbon::parse($log->created_at)->format('d-m-Y h:i A') }}
    <br>
    <small>
        {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
    </small>
</td>
                  <td style="text-align:left;">{{ $log->user_name }}</td>
                <td style="text-align:left;">{{ $log->action }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">No audit logs found</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endif
            
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
<!--<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>-->
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>-->
                
<script>
 function addDutyPerson() {
  const container = document.createElement('div');
  container.classList.add('row', 'mb-3');
  container.innerHTML = `
    <div class="form-group col-md-6">
      <label>Person Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" name="duty_person_name[]" placeholder="Enter Person Name" required>
    </div>
    <div class="form-group col-md-6">
      <label>Mobile No <span class="text-danger">*</span></label>
      <input type="tel" class="form-control" 
             name="duty_mobile[]" 
             placeholder="Enter 10-digit Mobile Number" 
             inputmode="numeric" 
             pattern="^\\d{10}$" 
             maxlength="10" 
             required>
    </div>
  `;
  document.getElementById("dutyPersonContainer").appendChild(container);
}
</script>

           <x-footer />
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->

</body>
