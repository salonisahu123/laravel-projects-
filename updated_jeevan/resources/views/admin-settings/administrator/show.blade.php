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
    <h4 class="card-title mb-3">Blood Bank Details</h4>

    <div class="row g-3">
        <div class="form-group col-md-4">
            <label><strong>Name of Blood Bank</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->name }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Authorize Person</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->authorize_person }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Mobile Number</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->mobile }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Email</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->email }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Licence No</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->licence_no }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Licence Expiry Date</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->licence_expiry }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Medical Officer Incharge</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->medical_officer_incharge }}" disabled>
        </div>

        <div class="form-group col-md-3">
            <label><strong>Patient ID Prefix</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->patient_id_prefix }}" disabled>
        </div>

        <div class="form-group col-md-3">
            <label><strong>Patient Start Serial No.</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->patient_start_number ?? 1 }}" disabled>
        </div>

        <div class="form-group col-md-3">
            <label><strong>Donor ID Prefix</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->donor_id_prefix }}" disabled>
        </div>

        <div class="form-group col-md-3">
            <label><strong>Donor Start Serial No.</strong></label>
            <input type="text" class="form-control" value="{{ $bloodBank->donor_start_number ?? 1 }}" disabled>
        </div>

      

        <div class="form-group col-md-4">
            <label><strong>Role</strong></label>
            <input type="text" class="form-control" value="{{ ucfirst($bloodBank->role_id) }}" disabled>
        </div>
  <div class="form-group col-md-4">
            <label><strong>Logo</strong></label>
            @if($bloodBank->logo)
                <div>
                    <img src="{{ asset($bloodBank->logo) }}" alt="Logo" width="100" class="border rounded">
                </div>
            @else
                <input type="text" class="form-control text-muted" value="No Logo" disabled>
            @endif
        </div>
        <div class="form-group col-md-12 mt-3">
            <a href="{{ route('blood-banks.index', ['company' => $company]) }}" class="btn btn-dark">
                Back
            </a>
        </div>
        
    </div>
</div>


                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
            </div>
            
            <!-- Add Hospital Modal -->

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
