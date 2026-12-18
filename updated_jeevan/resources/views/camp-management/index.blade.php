<style>
.row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -15px;
    margin-left: -25px !important;
    /* margin-top: 20px; */
}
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

  /* Active link */
  #sidebarnav .sidebar-link.active,
  #sidebarnav .sidebar-link.active i,
  #sidebarnav .sidebar-link.active .hide-menu {
      color: #fff !important;
  }

  /* Hover effect */
  #sidebarnav .sidebar-link:hover {
      border-left: 3px solid #e7211c;
      color: #e7211c !important;
  }

  /** Base Cards **/
  
  .icon-box i {
  font-size: 100px; /* jitna bada chahiye utna */
}
.cards-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 15px; 
  padding: 10px;
  align-items: stretch; /* ✅ sabhi card same height */
}

.card-custom {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  text-align: center;
  padding: 14px 15px;
  width: 100%;
  max-width: 320px;
  transition: all 0.3s ease;
  margin-left: 10px;

  display: flex;              /* ✅ Flex banaya */
  flex-direction: column;     /* ✅ upar se niche */
  justify-content: space-between; /* ✅ button neeche rahe */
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
  background: none; /* ✅ koi bg nahi */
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
    background: #f0f0f0;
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
    background: #007bff;
    color: #fff;
    transition: background 0.3s ease;
  }

  .card-custom .btn-view:hover {
    background: #0056b3;
  }

  /** ✅ Mobile Responsive **/
  @media (max-width: 480px) {
    .row.g-4 {
      margin: 0; /* row ka extra gutter hatado */
    }

    .col-md-4 {
      padding: 10px; /* columns ka padding reset */
    }

    .card-custom {
      width: 100%;
      max-width: 90%;    
      margin: 10px auto 20px auto; /* ✅ Har card ke neeche gap */
      padding: 15px 12px;
    }

    .card-custom:last-child {
      margin-bottom: 0; /* ✅ last card ke neeche extra gap na ho */
    }

    .card-custom h4 {
      font-size: 16px;       
      margin-bottom: 8px;
    }

    .card-custom p {
      font-size: 13px;       
      margin-bottom: 15px;
    }

    .card-custom .btn-view {
      width: 70%;
      font-size: 13px;
      padding: 8px;
    }
  }
  
  
  /**/
  
  /* ✅ Banner Base */
.banner-container {
  text-align: center;
  margin-top: 110px;
  padding: 0;
}

.banner-container .banner-img {
  max-width: 100%;
  /*height: 300px;         */
  border-radius: 12px;
  object-fit: cover;     /* ratio maintain hoga */
}

/* ✅ Mobile View */
@media (max-width: 480px) {
  .banner-container {
    margin-top: 20px;   /* Mobile me kam gap */
    padding: 0 10px;    /* dono side thoda space */
  }

  .banner-container .banner-img {
    height: auto;       /* ✅ Mobile me auto height */
    max-height: 250px;  /* ✅ Image jyada badi na ho */
    border-radius: 8px; /* Mobile ke liye halka radius */
  }
}

</style>

    @php
   use App\Helpers\PermissionHelper;
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
     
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
                <!-- basic table -->
                
                <!-- Banner Section -->
<div class="banner-container">
<img src="{{ asset('images/26-09-25 Web image.png') }}" alt="Camp Banner" class="banner-img">

</div>

          <div class="row g-5" style="margin-top:38px;">

  <!-- Camp Registration -->
  
    @if(
    PermissionHelper::check('camp_registration_view_own') ||
    PermissionHelper::check('camp_registration_view_bank') ||
    PermissionHelper::check('camp_registration_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
  <div class="col-md-4">
    <div class="card-custom">
      <div class="icon-box">
        <i class="fas fa-clipboard-list fa-2x" style="color:#3399ff;"></i>
      </div>
     <h3 style="font-weight:600 !important;font-size: 1.2rem !important;">Camp Registration</h3>
<p>Register Camps seamlessly in one place.</p>
      <a href="{{route('camp.index', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#3399ff; border-color:#3399ff; color:#fff;">
         View
      </a>
    </div>
  </div>
@endif
  <!-- Camp Checklist -->
   @if(
    PermissionHelper::check('camp_checklist_view_own') ||
    PermissionHelper::check('camp_checklist_view_bank') ||
    PermissionHelper::check('camp_checklist_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
  <div class="col-md-4">
    <div class="card-custom">
      <div class="icon-box">
        <i class="fas fa-tasks fa-2x" style="color:#28a745;"></i>
      </div>
<!-- Camp Checklist -->
<h4>Camp Checklist</h4>
<p>Checklist to prepare before camp.</p>
      <a href="{{route('camp.checklist.view', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#28a745; border-color:#28a745; color:#fff;">
         View
      </a>
    </div>
  </div>
@endif
  <!-- Camp Duty -->
     @if(
    PermissionHelper::check('camp_duty_view_own') ||
    PermissionHelper::check('camp_duty_view_bank') ||
    PermissionHelper::check('camp_duty_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin'
)
  <div class="col-md-4">
    <div class="card-custom">
      <div class="icon-box">
        <i class="fas fa-calendar-alt fa-2x" style="color:#17a2b8;"></i>
      </div>
<!-- Camp Duty -->
<h4>Camp Duty</h4>
<p>Assign and track daily camp tasks.</p>

      <a href="{{route('camp.duty.view', ['company' => $company])}}" 
         class="btn btn-view" 
         style="background-color:#17a2b8; border-color:#17a2b8; color:#fff;">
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
