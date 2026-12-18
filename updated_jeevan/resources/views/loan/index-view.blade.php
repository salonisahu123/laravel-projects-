<style>

/**/
/* ===== Banner Section ===== */
.banner-container {
  width: 100%;
  margin-top: 100px;
}

.banner-container .banner-img {
  width: 100%;
  /*height: 300px;*/
  object-fit: cover;
  display: block;
  border-radius: 12px;
}

/* Mobile Banner */
@media (max-width: 480px) {
  .banner-container {
    margin-top: 20px;
  }

  .banner-container .banner-img {
    height: 180px;
    border-radius: 8px;
  }
}
/**/
  .hidden {
    display: none;
  }
  /* Active link (already you have) */
#sidebarnav .sidebar-link.active,
#sidebarnav .sidebar-link.active i,
#sidebarnav .sidebar-link.active .hide-menu {
    color: #fff !important;
}

/* Hover effect */
#sidebarnav .sidebar-link:hover {
    border-left: 3px solid #e7211c;   /* Left border red */
    color: #e7211c !important;        /* Text color red (optional) */
}
.icon-box i {
  font-size: 100px; /* jitna bada chahiye utna */
}

/* ✅ Card Design */
.card-custom {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  text-align: center;
  padding: 25px 15px;
  width: 100%;
  max-width: 320px;
  transition: all 0.3s ease;
  margin: 10px auto;
}

.card-custom:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.card-custom .icon-box {
  margin: 0 auto 18px auto;
  display: flex;
  align-items: center;
  justify-content: center;
}

.card-custom h4 {
  font-weight: 700;
  font-size: 20px;
  color: #000;
  margin-bottom: 10px;
}

.card-custom p {
  font-size: 14px;
  color: #6c757d;
  margin-bottom: 20px;
  line-height: 1.5;
}

.card-custom .tag {
  display: inline-block;
  font-size: 13px;
  font-weight: 600;
  padding: 4px 10px;
  border-radius: 6px;
  margin-bottom: 15px;
}

.card-custom .btn-view {
  width: 60%;
  border-radius: 8px;
  font-weight: 600;
  padding: 10px;
  font-size: 15px;
  display: block;
  margin: 0 auto;
  text-align: center;
  color: #fff;
  transition: background 0.3s ease;
}

.card-custom .btn-view:hover {
  opacity: 0.9;
}

/* ✅ Banner Base */
.banner-container {
  text-align: center;
  margin-top: 110px;
  padding: 0;
}

.banner-container .banner-img {
  max-width: 100%;
        /* ✅ Desktop ke liye fix height */
  border-radius: 12px;
  object-fit: cover;
}

/* ✅ Mobile View */
@media (max-width: 480px) {
  .banner-container {
    margin-top: 20px;
    padding: 0 12px;
  }

  .banner-container .banner-img {
    height: auto;
    max-height: 220px;
    border-radius: 8px;
  }

  /* Cards */
  .card-custom {
    max-width: 100%;  /* full width */
    margin: 12px 0;
    padding: 20px 12px;
  }

  .card-custom h4 {
    font-size: 18px;
  }

  .card-custom p {
    font-size: 13px;
    line-height: 1.4;
  }

  .card-custom .btn-view {
    width: 90%;       /* Mobile me button bada */
    font-size: 14px;
    padding: 12px;
  }

  .icon-box i {
    font-size: 70px;  /* icons thode chhote mobile ke liye */
  }
}

/**/
.icon-img{
    width:120px;     /* fa-2x ke equal */
    height:110px;
    object-fit:contain;
}


</style>
 @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
    use App\Helpers\PermissionHelper;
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
                
                <div class="banner-container">
<img src="{{ asset('images/WhatsApp Image 2025-09-27 at 15.16.54_6661a522.jpg') }}" alt="Camp Banner" class="banner-img">

</div>
                <!-- basic table -->
        <div class="row g-5" style="margin-top: 38px;">

  <!-- Loan Send Request -->
  <!--<div class="col-md-4">-->
  <!--  <div class="card-custom">-->
  <!--    <div class="icon-box">-->
  <!--      <i class="fas fa-clipboard-list fa-2x" style="color:#3399ff;"></i>-->
  <!--    </div>-->
  <!--    <h4>Loan Master</h4>-->
  <!--    <p>Submit inward loan requests and manage approvals easily.</p>-->
  <!--    <a href="{{route('loan.loanDetailsIndex', ['company' => $company])}}" -->
  <!--       class="btn btn-view" -->
  <!--        style="background-color:#3399ff; border-color:#17a2b8; color:#fff;">-->
  <!--       View-->
  <!--    </a>-->
  <!--  </div>-->
  <!--</div>-->
  
  @if(
    PermissionHelper::check('loan_master_view_all') ||
    PermissionHelper::check('loan_master_view_bank') ||
    PermissionHelper::check('loan_master_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-4">
    <div class="card-custom">
        
      <div class="icon-box">
           <i class="fas fa-clipboard-list fa-2x" style="color:#3399ff;"></i>

      </div>
      <h4>Loan Master</h4>
      <p>Submit inward loan requests and manage approvals easily.</p>

      <a href="{{route('loan.loanDetailsIndex', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#3399ff;">
         View
      </a>
    </div>
</div>
@endif


  <!-- Bar Code Details -->
  <!--<div class="col-md-4">-->
  <!--  <div class="card-custom">-->
  <!--    <div class="icon-box">-->
  <!--      <i class="fas fa-tasks fa-2x" style="color:#28a745;"></i>-->
  <!--    </div>-->
  <!--    <h4>Allocate for Fractionation</h4>-->
  <!--    <p>Access and manage all Allocation details efficiently.</p>-->
  <!--    <a href="{{route('allocateForFractionation.allocateForFractionationIndex', ['company' => $company])}}" -->
  <!--       class="btn btn-view" -->
  <!--        style="background-color:#28a745; border-color:#17a2b8; color:#fff;">-->
  <!--       View-->
  <!--    </a>-->
  <!--  </div>-->
  <!--</div>-->
  
  @if(
    PermissionHelper::check('allocate_fraction_view_all') ||
    PermissionHelper::check('allocate_fraction_view_bank') ||
    PermissionHelper::check('allocate_fraction_view_own')||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-4">
    <div class="card-custom">
      <div class="icon-box">
        <i class="fas fa-tasks fa-2x" style="color:#28a745;"></i>
      </div>
      <h4>Allocate for Fractionation</h4>
      <p>Access and manage all Allocation details efficiently.</p>

      <a href="{{route('allocateForFractionation.allocateForFractionationIndex', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#28a745;">
         View
      </a>
    </div>
</div>
@endif


  <!-- Send for Fractionation -->
  <!--<div class="col-md-4">-->
  <!--  <div class="card-custom">-->
  <!--    <div class="icon-box">-->
  <!--      <i class="fas fa-users fa-2x" style="color:#17a2b8;"></i>-->
  <!--    </div>-->
  <!--    <h4>Send for Fractionation</h4>-->
  <!--    <p>Forward for further fractionation and processing.</p>-->
  <!--    <a href="{{route('sendForFractionation.sendForFractionationIndex', ['company' => $company])}}" -->
  <!--       class="btn btn-view" -->
  <!--       style="background-color:#17a2b8; border-color:#17a2b8; color:#fff;">-->
  <!--       View-->
  <!--    </a>-->
  <!--  </div>-->
  <!--</div>-->
  
  @if(
    PermissionHelper::check('send_fraction_view_all') ||
    PermissionHelper::check('send_fraction_view_bank') ||
    PermissionHelper::check('send_fraction_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-4">
    <div class="card-custom">
      <div class="icon-box">
        <i class="fas fa-users fa-2x" style="color:#17a2b8;"></i>
      </div>
      <h4>Send for Fractionation</h4>
      <p>Forward for further fractionation and processing.</p>

      <a href="{{route('sendForFractionation.sendForFractionationIndex', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#17a2b8;">
         View
      </a>
    </div>
</div>
@endif

  
    <!-- Send for Fractionation -->
  <!--<div class="col-md-4">-->
  <!--  <div class="card-custom">-->
  <!--    <div class="icon-box">-->
  <!--      <i class="fas fa-hands fa-2x" style="color:#b81732de;"></i>-->
  <!--    </div>-->
  <!--    <h4>Receive Request For Loan Outward</h4>-->
  <!--    <p>Receive for further fractionation.</p>-->
  <!--    <a href="{{route('receiveRequest.receiveRequestIndex', ['company' => $company])}}" -->
  <!--       class="btn btn-view" -->
  <!--       style="background-color:#b81732de; border-color:#17a2b8; color:#fff;">-->
  <!--       View-->
  <!--    </a>-->
  <!--  </div>-->
  <!--</div>-->
  @if(
    PermissionHelper::check('received_outward_view_all') ||
    PermissionHelper::check('received_outward_view_bank') ||
    PermissionHelper::check('received_outward_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-4">
    <div class="card-custom">
<div class="icon-box">
    <img src="{{ asset('assets/images/08.jpg') }}" class="icon-img" alt="Hands">
</div>

      <h4>Receive Request For Loan Outward</h4>
      <p>Receive for further fractionation.</p>

      <a href="{{route('receiveRequest.receiveRequestIndex', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#76CBB9;">
         View
      </a>
    </div>
</div>
@endif


  <!--<div class="col-md-4">-->
  <!--  <div class="card-custom">-->
  <!--    <div class="icon-box">-->
  <!--  <i class="fas fa-paper-plane fa-2x" style="color:#6817b8;"></i>-->
  <!--    </div>-->
  <!--    <h4>Loan Outward</h4>-->
  <!--    <p>Track blood components sent for processing or fractionation.</p>-->
  <!--    <a href="{{route('loan.loanOutwardIndex', ['company' => $company])}}" -->
  <!--       class="btn btn-view" -->
  <!--       style="background-color:#6817b8; border-color:#17a2b8; color:#fff;">-->
  <!--       View-->
  <!--    </a>-->
  <!--  </div>-->
  <!--</div>-->
  
  @if(
    PermissionHelper::check('loan_outward_view_all') ||
    PermissionHelper::check('loan_outward_view_bank') ||
    PermissionHelper::check('loan_outward_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-4">
    <div class="card-custom">
  <div class="icon-box">
    <img src="{{ asset('assets/images/loannewicon-removebg-preview.png') }}" class="icon-img" alt="Hands">
</div>
      <h4>Loan Outward</h4>
      <p>Track blood components sent for processing or fractionation.</p>

      <a href="{{route('loan.loanOutwardIndex', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#6377D8;">
         View
      </a>
    </div>
</div>
@endif

  
</div>



                <!-- ============================================================== -->
            </div>

            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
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
