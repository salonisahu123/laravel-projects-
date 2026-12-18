<style>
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
  

  /** Base Cards **/
  /* ===== Base Cards ===== */
  .cards-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;

    padding: 20px 10px;
  }

  .card-custom {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    text-align: center;
    padding: 15px 30px;
    width: 100%;
    max-width: 320px;
    transition: all 0.3s ease;
    border-top: 4px solid transparent;
  }

  .card-custom:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }

  .icon-box {
    margin: 0 auto 18px auto;
    width: 80px;
    height: 80px;
    background: none !important;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .card-custom h4 {
    font-weight: 700;
    font-size: 24px;
    color: #111;
    margin-bottom: 10px;
  }


  .card-custom .btn-view {
    width: 60%;
    border-radius: 8px;
    font-weight: 600;
    padding: 10px;
    font-size: 15px;
    display: block;
    margin: 15px auto 0;
    text-align: center;
    background: #007bff;
    color: #fff;
    transition: all 0.3s ease;
  }

  .card-custom .btn-view:hover {
    background: #0056b3;
    transform: scale(1.05);
  }

  /* ===== Custom Icon Colors ===== */
  .card-blue .icon-box { background: rgba(51,153,255,0.1); }
  .card-green .icon-box { background: rgba(40,167,69,0.1); }

  /* ===== Mobile Responsive ===== */
  @media (max-width: 768px) {
    .cards-container {
      justify-content: center;
      gap: 15px;
    }

    .card-custom {
      max-width: 90%;
      margin: 0 auto;
      padding: 20px 15px;
    }

    .card-custom h4 {
      font-size: 16px;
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
         /* ✅ Desktop ke liye fix height 
  border-radius: 12px;
  object-fit: cover;     /* ratio maintain hoga */
      border-radius: 10px;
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


.highlight-text {
    font-size: 14px !important;
    color: #6c757d !important;
    margin-bottom: 20px;
    line-height: 1.5;
}

/* 📱 Tablet View (768px and below) */
@media (max-width: 768px) {
  .highlight-text {
    font-size: 14px;
    color: #6c757d;
    margin-bottom: 20px;
    line-height: 1.5;
}
}

/* 📱 Mobile View (480px and below) */
@media (max-width: 480px) {
    font-size: 14px;
    color: #6c757d;
    margin-bottom: 20px;
    line-height: 1.5;
}
}

/**/

</style>

@php
use App\Helpers\PermissionHelper;
  $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp

<body>
  <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" 
       data-sidebartype="full" data-sidebar-position="fixed" 
       data-header-position="fixed" data-boxed-layout="full">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
      <div class="container-fluid">
          <div class="banner-container">
<img src="{{ asset('images/image 2 26-09-25.png') }}" alt="Camp Banner" class="banner-img">

</div>
        
        <!-- ✅ Cards Section -->
    
<!-- ✅ Cards Section -->
<div class="row cards-container mt-4">

  <!-- Patient Journey -->
  <!--<div class="col-md-4" >-->
  <!--  <div class="card-custom card-blue">-->
  <!--    <div class="icon-box">-->
  <!--      <i class="fas fa-clipboard-list fa-2x" style="color:#3399ff; font-size: 6rem;"></i>-->
  <!--    </div>-->
  <!--    <h4>Patient Journey</h4>-->
  <!--    <p class="highlight-text" >Track and Manage every step.</p>-->
  <!--    <a href="{{route('patientIndex.view', ['company' => $company])}}" -->
  <!--       class="btn btn-view" -->
  <!--       style="background-color:#3399ff; margin-top:40px;">-->
  <!--       View-->
  <!--    </a>-->
  <!--  </div>-->
  <!--</div>-->
  @if(
    PermissionHelper::check('patient_journey_view_all') ||
    PermissionHelper::check('patient_journey_view_bank') ||
    PermissionHelper::check('patient_journey_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin'||
    strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-4">
  <div class="card-custom card-blue">
    <div class="icon-box">
      <i class="fas fa-clipboard-list fa-2x" style="color:#3399ff; font-size: 6rem;"></i>
    </div>
    <h4>Patient Journey</h4>
    <p class="highlight-text">Track and Manage every step.</p>

    <a href="{{ route('patientIndex.view', ['company' => $company]) }}" 
       class="btn btn-view"
       style="background-color:#3399ff; margin-top:40px;">
       View
    </a>
  </div>
</div>
@endif


  <!-- Donor Journey -->
  <!--<div class="col-md-4">-->
  <!--  <div class="card-custom card-green">-->
  <!--    <div class="icon-box">-->
  <!--      <i class="fas fa-tasks fa-2x" style="color:#28a745; font-size: 6rem;"></i>-->
  <!--    </div>-->
  <!--    <h4>Donor Journey</h4>-->
  <!--    <p class="highlight-text">Monitor and record each stage seamlessly and efficiently.</p>-->
  <!--    <a href="{{route('donorSerology.DonorIndex', ['company' => $company])}}" -->
  <!--       class="btn btn-view" -->
  <!--       style="background-color:#28a745;">-->
  <!--       View-->
  <!--    </a>-->
  <!--  </div>-->
  <!--</div>-->
  @if(
    PermissionHelper::check('donor_journey_view_all') ||
    PermissionHelper::check('donor_journey_view_bank') ||
    PermissionHelper::check('donor_journey_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin'||
    strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-md-4">
  <div class="card-custom card-green">
    <div class="icon-box">
      <i class="fas fa-tasks fa-2x" style="color:#28a745; font-size: 6rem;"></i>
    </div>
    <h4>Donor Journey</h4>
    <p class="highlight-text">Monitor and record each stage seamlessly and efficiently.</p>

    <a href="{{ route('donorSerology.DonorIndex', ['company' => $company]) }}" 
       class="btn btn-view"
       style="background-color:#28a745;">
       View
    </a>
  </div>
</div>
@endif


</div>

        <!-- ✅ End Cards Section -->

      </div>
      <x-footer />
    </div>
  </div>
</body>
