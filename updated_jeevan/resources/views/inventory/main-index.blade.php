@php
  $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
  use App\Helpers\PermissionHelper;
@endphp
<style>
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

/* ===== Cards Layout ===== */
.cards-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: stretch;
  gap: 25px;
  margin-top: 30px;
}

/* Card Base */
.card-custom {
  background: #fff;
  border-radius: 15px;
  width: 100%;
  max-width: 350px;
  padding: 25px 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.10);
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: .3s;
}

/* Hover */
.card-custom:hover {
  transform: translateY(-6px);
  box-shadow: 0 14px 30px rgba(0,0,0,0.18);
}

/* Icon */
.icon-box {
  width: 80px;
  height: 80px;
  margin: 0 auto 15px auto;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

/*.card-blue .icon-box { background: rgba(51,153,255,0.15); }*/
/*.card-green .icon-box { background: rgba(40,167,69,0.15); }*/

/* Title */
.card-custom h4 {
  font-size: 20px;
  font-weight: 700;
  color: #1a1a1a;
  margin-top:16px;
}

/* Description */
.card-custom p {
  font-size: 14px;
  color: #555;
  margin-bottom: 0px;
  min-height: 60px;
  text-align: justify;
}

   .icon-large {
        font-size: 6em;
        color: #3399ff;
    }
    
       .icon-task {
        font-size: 6rem;
        color: #28a745;
    }
/* View Button */
.btn-view {
  background: #007bff !important;
  color: #fff !important;  /* FIXED → ALWAYS WHITE */
  padding: 10px 15px;
  border-radius: 25px;
  font-size: 15px;
  font-weight: 600;
  width: 60%;
  margin: 0 auto;
  display: block;
  transition: .3s;
}

.btn-view:hover {
  transform: scale(1.05);
}

/* Mobile Cards */
@media (max-width: 768px) {
  .card-custom {
    max-width: 92%;
  }
  .btn-view {
    width: 80%;
  }
}

/**/
.btn-view {
    background-color: #3399ff !important;
    border-radius: 8px !important;
    color: #fff;
    padding: 8px 20px;
}
/**/
.text-center {
    text-align: center;
}

</style>
<body>
  <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" 
       data-sidebartype="full" data-sidebar-position="fixed" 
       data-header-position="fixed" data-boxed-layout="full">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
      <div class="container-fluid">

        <!-- ===== Banner Full Width ===== -->
        <div class="banner-container">
          <img src="{{ asset('inventory.jpg') }}" alt="Inventory Banner" class="banner-img">
        </div>

        <!-- ===== Cards Section ===== -->
        <div class="row cards-container">

          <!-- Blood Stock -->
          <!--<div class="col-lg-4 col-md-6 col-sm-12">-->
          <!--  <div class="card-custom card-blue">-->
          <!--    <div class="icon-box">-->
          <!--     <i class="fas fa-clipboard-list icon-large"></i>-->

          <!--    </div>-->
          <!--    <h4>Blood Stock</h4>-->
          <!--    <p class="text-center">Keep real-time records of available <br>blood units by type & component.</p>-->

          <!--    <a href="{{ route('inventory.index', ['company' => $company]) }}"-->
          <!--    <a class="btn btn-view">View</a>-->

          <!--  </div>-->
          <!--</div>-->
          
          @if(
    PermissionHelper::check('blood_stock_view_all') ||
    PermissionHelper::check('blood_stock_view_bank') ||
    PermissionHelper::check('blood_stock_view_own') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-lg-4 col-md-6 col-sm-12">
    <div class="card-custom card-blue">
        <div class="icon-box">
            <i class="fas fa-clipboard-list icon-large"></i>
        </div>
        <h4>Blood Stock</h4>
        <p class="text-center">Keep real-time records of available <br>blood units by type & component.</p>

        <a href="{{ route('inventory.index', ['company' => $company]) }}" class="btn btn-view">
            View
        </a>
    </div>
</div>
@endif


          <!-- Consumables Stock -->
<!--          <div class="col-lg-4 col-md-6 col-sm-12">-->
<!--            <div class="card-custom card-green">-->
<!--              <div class="icon-box">-->
<!--            <i class="fas fa-tasks icon-task"></i>-->

<!--              </div>-->
<!--              <h4>Consumables Stock</h4>-->
<!--<p class="text-center">Track medical consumables like kits,<br> bags & reagents easily.</p>-->


<!--              <a href="{{ route('inventory.consumableStockIndex', ['company' => $company]) }}"-->
<!--                 class="btn btn-view" style="background:#28a745 !important;">View</a>-->
<!--            </div>-->
<!--          </div>-->

@if(
    PermissionHelper::check('consumbles_stock_view_all') ||
    PermissionHelper::check('consumbles_stock_view_bank') ||
    PermissionHelper::check('consumbles_stock_view_own') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin'
)
<div class="col-lg-4 col-md-6 col-sm-12">
    <div class="card-custom card-green">
        <div class="icon-box">
            <i class="fas fa-tasks icon-task"></i>
        </div>
        <h4>Consumables Stock</h4>
        <p class="text-center">Track medical consumables like kits,<br> bags & reagents easily.</p>

        <a href="{{ route('inventory.consumableStockIndex', ['company' => $company]) }}" 
           class="btn btn-view" 
           style="background:#28a745 !important;">
           View
        </a>
    </div>
</div>
@endif


        </div>
        <!-- End Cards -->

      </div>
      <x-footer />
    </div>
  </div>
</body>

