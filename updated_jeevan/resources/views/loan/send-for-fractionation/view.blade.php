 <style>
    .hidden { display: none; }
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
           <div class="container-fluid mt-4">
    <div class="row">
       <div class="col-12">
    <div class="card shadow">
        <div class="card-header bg-light">
            <h3 class="card-title mb-0" style="font-weight:600 !important;font-size: 1.2rem !important;">Loan Bank Master Details</h3>
        </div>
        <div class="card-body">

            <!-- Loan Bank Master -->
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>Name of Blood Bank</strong></label>
                    <input type="text" class="form-control" value="City Blood Bank" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Loan Type</strong></label>
                    <input type="text" class="form-control" value="RESEARCH CENTRE" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Address</strong></label>
                    <input type="text" class="form-control" value="123 Main Street" disabled>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>City</strong></label>
                    <input type="text" class="form-control" value="Mumbai" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Contact Person</strong></label>
                    <input type="text" class="form-control" value="Dr. Mehta" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Mobile Number</strong></label>
                    <input type="text" class="form-control" value="9876543210" disabled>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>License Number</strong></label>
                    <input type="text" class="form-control" value="LIC12345" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Validity License</strong></label>
                    <input type="text" class="form-control" value="31-12-2025" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>SBTC</strong></label>
                    <input type="text" class="form-control" value="YES" disabled>
                </div>
            </div>

            <!-- Loan Details -->
            <h5 class="mt-4">Loan Details</h5>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>Loan Bank Name</strong></label>
                    <input type="text" class="form-control" value="Blood Bank A" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Request To</strong></label>
                    <input type="text" class="form-control" value="Blood Bank B" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Request By</strong></label>
                    <input type="text" class="form-control" value="Dr. Sharma" disabled>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>Date</strong></label>
                    <input type="text" class="form-control" value="05-09-2025" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Supply Date</strong></label>
                    <input type="text" class="form-control" value="10-09-2025" disabled>
                </div>
            </div>

            <!-- Receive Request Loan -->
            <h5 class="mt-4">Receive Request Loan</h5>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>Loan Bank Name</strong></label>
                    <input type="text" class="form-control" value="Blood Bank C" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Request By</strong></label>
                    <input type="text" class="form-control" value="Dr. Verma" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Request Name</strong></label>
                    <input type="text" class="form-control" value="Blood Request" disabled>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>Date</strong></label>
                    <input type="text" class="form-control" value="07-09-2025" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Supply Date</strong></label>
                    <input type="text" class="form-control" value="12-09-2025" disabled>
                </div>
            </div>

            <a href="{{ url('loanbank') }}" class="btn btn-dark">Back</a>
        </div>
    </div>
</div>

    </div>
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
