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
      <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Loan Bank Master</h3>

      <form id="loanBankForm">
        <div class="row">
          <div class="form-group col-md-4">
            <label>Name of Blood Bank <span class="text-danger">*</span></label>
            <input type="text" class="form-control" placeholder="Enter Blood Bank Name" required>
          </div>

          <div class="form-group col-md-4">
            <label>Loan Type <span class="text-danger">*</span></label>
            <select class="form-control" required>
              <option value="">-- Select Loan Type --</option>
              <option value="Loan">Loan</option>
              <option value="Research Centre">Research Centre</option>
              <option value="Storage">Storage</option>
            </select>
          </div>

          <div class="form-group col-md-4">
            <label>Address</label>
            <input type="text" class="form-control" placeholder="Enter Address">
          </div>
        </div>

        <div class="row">
          <div class="form-group col-md-4">
            <label>City</label>
            <input type="text" class="form-control" placeholder="Enter City">
          </div>

          <div class="form-group col-md-4">
            <label>Contact Person</label>
            <input type="text" class="form-control" placeholder="Enter Contact Person">
          </div>

          <div class="form-group col-md-4">
            <label>Mobile Number</label>
            <input type="text" class="form-control" placeholder="Enter Mobile Number">
          </div>
        </div>

        <div class="row">
          <div class="form-group col-md-4">
            <label>License Number</label>
            <input type="text" class="form-control" placeholder="Enter License Number">
          </div>

          <div class="form-group col-md-4">
            <label>Validity License</label>
            <input type="date" class="form-control">
          </div>

          <div class="form-group col-md-4">
            <label>SBTC</label>
            <select class="form-control">
              <option value="Yes">Yes</option>
              <option value="No">No</option>
            </select>
          </div>
        </div>

        <!-- Loan Details Section -->
        <h5 class="mt-4 mb-3">Loan Details</h5>
        <div class="row">
          <div class="form-group col-md-4">
            <label>Loan Bank Name</label>
            <input type="text" class="form-control" placeholder="Enter Loan Bank Name">
          </div>

          <div class="form-group col-md-4">
            <label>Request To</label>
            <input type="text" class="form-control" placeholder="Enter Request To">
          </div>

          <div class="form-group col-md-4">
            <label>Request By</label>
            <input type="text" class="form-control" placeholder="Enter Request By">
          </div>
        </div>

        <div class="row">
          <div class="form-group col-md-4">
            <label>Date</label>
            <input type="date" class="form-control">
          </div>

          <div class="form-group col-md-4">
            <label>Supply Date</label>
            <input type="date" class="form-control">
          </div>
        </div>

        <!-- Receive Request Loan Section -->
        <h5 class="mt-4 mb-3">Receive Request Loan</h5>
        <div class="row">
          <div class="form-group col-md-4">
            <label>Loan Bank Name</label>
            <input type="text" class="form-control" placeholder="Enter Loan Bank Name">
          </div>

          <div class="form-group col-md-4">
            <label>Request By</label>
            <input type="text" class="form-control" placeholder="Enter Request By">
          </div>

          <div class="form-group col-md-4">
            <label>Request Name</label>
            <input type="text" class="form-control" placeholder="Enter Request Name">
          </div>
        </div>

        <div class="row">
          <div class="form-group col-md-4">
            <label>Date</label>
            <input type="date" class="form-control">
          </div>

          <div class="form-group col-md-4">
            <label>Supply Date</label>
            <input type="date" class="form-control">
          </div>
        </div>

        <!-- Buttons -->
        <div class="row mt-4">
          <div class="col-md-12 text-right">
            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="button" class="btn btn-dark" onclick="history.back()">Back</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

                </div>
                <!-- ============================================================== -->
            </div>
            
            <!-- Add Hospital Modal -->

<!-- Add Hospital Modal -->
<div class="modal fade" id="addHospitalModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add New Hospital</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label>Hospital Name</label>
          <input type="text" class="form-control" id="newHospitalName" placeholder="Enter Hospital Name">
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" id="saveHospitalBtn">Save</button>
      </div>

    </div>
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
