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
            <h4 class="card-title mb-0">Loan Master Details</h4>
        </div>
        <div class="card-body">

            <!-- Loan Bank Master -->
            <h5 class="text-primary mb-3">Loan Bank Master</h5>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>Loan Bank Name</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->loan_bank_name }}" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Loan Type</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->loan_type }}" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Address</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->address ?? '—' }}" disabled>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>Contact Person</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->contact_name ?? '—' }}" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>Mobile Number</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->contact_number ?? '—' }}" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>License Number</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->license_no ?? '—' }}" disabled>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label><strong>License Validity</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->license_validity ? \Carbon\Carbon::parse($loanBank->license_validity)->format('d-m-Y') : '—' }}" disabled>
                </div>
                <div class="form-group col-md-4">
                    <label><strong>SBTC Certified</strong></label>
                    <input type="text" class="form-control" value="{{ $loanBank->sbtc_certified ?? '—' }}" disabled>
                </div>
            </div>

            <!-- Back Button -->
            <div class="text-right mt-4">
               <a href="{{ route('loan.loanDetailsIndex', ['company' => $company]) }}" class="btn btn-dark">Back</a>
            </div>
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
