<style>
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

/**/
.card-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0px  20px;
  max-width: 1100px;
  width: 100%;
  padding:20px 30px;
}

.card {
  border-radius: 16px !important;
  padding: 10px;
  background: #f9fafb;
  text-align: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  transition: 0.3s;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: space-between;
  height: 200px; /* ðŸ”¥ fixed height same for all cards */
}


.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card-header {
  display: flex;
  flex-direction: row; /* ek line me icon + heading */
  align-items: center;
  justify-content: center;
  gap: 50px; /* fix 50px gap between icon and heading */
  margin-bottom: 18px;
  background: none !important;
}



.card-header i {
  font-size: 75px; /* icon bada */
  line-height: 1;
}

.card h3 {
  font-size: 26px; /* title bada */
  font-weight: 700;
  color: #0f172a;
  margin: 0;
}


.card p {
  font-size: 18px;
  color: #444;
  margin-top: 5px;
}

.view {
  font-size: 20px;
  font-weight: 600;
 
  color: #111;
}
/**/

/* Tablet View (2 columns) */
@media (max-width: 992px) {
  .card-container {
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    padding: 15px;
  }

  .card-header i {
    font-size: 60px; /* à¤¥à¥‹à¤¡à¤¼à¤¾ à¤›à¥‹à¤Ÿà¤¾ icon */
  }

  .card h3 {
    font-size: 22px;
  }
}

/* Mobile View (1 column) */
@media (max-width: 576px) {
  .card-container {
    grid-template-columns: 1fr;
    gap: 15px;
    padding: 10px;
  }

  .card {
    min-height: 150px;
  }

  .card-header i {
    font-size: 50px;
  }

  .card h3 {
    font-size: 20px;
  }
}
/**/

/* Individual card bg and icon colors */
.billing { background: #fff7eb; }
.billing i { color: #f97316; }

.mis { background: #f9fafb; }
.mis i { color: #0f172a; }

.issue { background: #fff4ed; }
.issue i { color: #f97316; }

.stock { background: #f0faff; }
.stock i { color: #0f172a; }

.voucher { background: #f9fafb; }
.voucher i { color: #0f172a; }

.blood { background: #fff0f3; }
.blood i { color: #ef4444; }

.blood-du { background: #f9fafb; }
.blood-du i { color: #0f172a; }

.donor { background: #fff0f3; }
.donor i { color: #ef4444; }

.eligible { background: #f0faff; }
.eligible i { color: #0e7490; }
/**/




    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
 @php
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
<!--            </div>-->
<div class="card-container">
  <!-- Donor List Complete -->
  <div class="card" style="background:#e8f5e9;">
    <div class="card-header" style="display:flex; align-items:center; justify-content:center;">
      <i class="fas fa-users" style="color:#1e88e5;"></i>
      <h3 style="margin:0; font-size:22px; font-weight:700; color:#0f172a;">DONOR LIST COMPLETE</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Donor Register -->
  <div class="card" style="background:#e0f2ff;">
    <div class="card-header">
      <i class="fas fa-address-book" style="color:#43a047;"></i>
      <h3>DONOR REGISTER</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Eligible Donor List -->
  <div class="card" style="background:#fff4ed;">
    <div class="card-header">
      <i class="fas fa-user-check" style="color:#fbc02d;"></i>
      <h3>ELIGIBLE DONOR LIST</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Donor Certificate -->
  <div class="card" style="background:#f0faff;">
    <div class="card-header">
      <i class="fas fa-certificate" style="color:#8e24aa;"></i>
      <h3>DONOR CERTIFICATE</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Donor Card -->
  <div class="card" style="background:#fff3e0;">
    <div class="card-header">
      <i class="fas fa-id-card" style="color:#fb8c00;"></i>
      <h3>DONOR CARD</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Bag Count -->
  <div class="card" style="background:#fff0f3;">
    <div class="card-header">
      <i class="fas fa-box" style="color:#e53935;"></i>
      <h3>BAG COUNT(20)</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Donor Thanks Message -->
  <div class="card" style="background:#f9fafb;">
    <div class="card-header">
      <i class="fas fa-comment-dots" style="color:#1e88e5;"></i>
      <h3>DONOR THANKS MESSAGE</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Apheresis Register -->
  <div class="card" style="background:#fff0f3;">
    <div class="card-header">
      <i class="fas fa-vials" style="color:#d81b60;"></i>
      <h3>APHERESIS REGISTER</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Ineligible Donor List -->
  <div class="card" style="background:#f0faff;">
    <div class="card-header">
      <i class="fas fa-user-times" style="color:#f4511e;"></i>
      <h3>INELIGIBLE DONOR LIST</h3>
    </div>
    <div class="view">View</div>
  </div>

  <!-- Camp Wise Donor List -->
  <div class="card" style="background:#f3e8ff;">
    <div class="card-header">
      <i class="fas fa-building" style="color:#8e24aa;"></i>
      <h3>CAMP WISE DONOR LIST</h3>
    </div>
    <div class="view">View</div>
  </div>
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
