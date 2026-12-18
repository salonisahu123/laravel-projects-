<style>
  .hidden {
    display: none;
  }
</style>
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
               <div class="row">
                 <div class="col-12">
<div class="card">
  <div class="card-body">
    <h4 class="card-title">Show Component and Testing Price</h4>
            
   <form id="pricingForm">
  <div class="row">
    <!-- Blood Bank -->
    <div class="form-group col-md-4">
      <label>Blood Bank</label>
      <input type="text" class="form-control" 
             value="{{ $pricing->blood_bank_name }}" 
             disabled>
    </div>

    <!-- Name -->
    <div class="form-group col-md-4">
      <label>Name</label>
      <input type="text" class="form-control" 
             value="{{ $pricing->name }}" 
             disabled>
    </div>

    <!-- Pricing -->
    <div class="form-group col-md-4">
      <label>Pricing (₹)</label>
      <input type="text" class="form-control" 
             value="{{ number_format($pricing->price, 2) }}" 
             disabled>
    </div>

    <!-- Type -->
    <div class="form-group col-md-4">
      <label>Type</label>
      <input type="text" class="form-control" 
             value="{{ $pricing->type }}" 
             disabled>
    </div>
  </div>

  <!-- Buttons -->
  <div class="row mt-4">
    <div class="col-md-12 text-right">
      <a href="{{ route('pricing.indexPricing', ['company' => $company]) }}" class="btn btn-dark">Back</a>
    </div>
  </div>
</form>


  </div>
</div>


</div>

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