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
    <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Loan Details</h3>

    <form id="loanBankForm">
      <div class="row">
        <div class="form-group col-md-4">
          <label>Loan Bank <span class="text-danger">*</span></label>
          <input type="text" name="loan_bank" class="form-control" placeholder="Enter Loan Bank" required>
        </div>

        <div class="form-group col-md-4">
          <label>Priority <span class="text-danger">*</span></label>
          <select name="priority" class="form-control" required>
            <option value="">-- Select Priority --</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
          </select>
        </div>

        <div class="form-group col-md-4">
          <label>Request To</label>
          <input type="text" name="request_to" class="form-control" placeholder="Enter Request To">
        </div>
      </div>

      <div class="row">
        <div class="form-group col-md-4">
          <label>Request By</label>
          <input type="text" name="request_by" class="form-control" placeholder="Enter Request By">
        </div>

        <div class="form-group col-md-4">
          <label>Request Date</label>
          <input type="date" name="request_date" class="form-control">
        </div>

        <div class="form-group col-md-4">
          <label>Request Time</label>
          <input type="time" name="request_time" class="form-control">
        </div>
      </div>

      <div class="row">
        <div class="form-group col-md-4">
          <label>Supply Date</label>
          <input type="date" name="supply_date" class="form-control">
        </div>

        <div class="form-group col-md-4">
          <label>Bag Status</label>
          <select name="bag_status" class="form-control">
            <option value="">-- Select Bag Status --</option>
            <option value="In Stocks">In Stocks</option>
            <option value="Under Testing">Under Testing</option>
            <option value="TTI">TTI</option>
            <option value="NAT">NAT</option>
          </select>
        </div>
      <div class="form-group col-md-4">
  <label>Request Details</label>
  <div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="request_details" id="requestYes" value="Yes">
      <label class="form-check-label" for="requestYes">Yes</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="request_details" id="requestNo" value="No">
      <label class="form-check-label" for="requestNo">No</label>
    </div>
  </div>
</div>


      </div>


      <!-- Components -->
      <h5 class="mt-4 mb-2">Components</h5>
    <table class="table table-bordered">
  <thead>
    <tr>
      <th>Blood Group</th>
      <th>Quantity</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody id="componentRows">
    <tr>
      <td>
        <select name="components[0][blood_group]" class="form-control">
          <option value="">-- Select Blood Group --</option>
          <option value="A Rh Positive">A Rh Positive</option>
          <option value="A Rh Negative">A Rh Negative</option>
          <option value="B Rh Positive">B Rh Positive</option>
          <option value="B Rh Negative">B Rh Negative</option>
          <option value="AB Rh Positive">AB Rh Positive</option>
          <option value="AB Rh Negative">AB Rh Negative</option>
          <option value="O Rh Positive">O Rh Positive</option>
          <option value="O Rh Negative">O Rh Negative</option>
        </select>
      </td>
      <td><input type="number" name="components[0][quantity]" class="form-control" placeholder="Quantity"></td>
      <td><button type="button" class="btn btn-sm btn-primary addRow"><i class="fa fa-plus text-white"></i></button></td>
    </tr>
  </tbody>
</table>

  <h5 class="mt-4 mb-2">Allocate to Fractionation</h5>
      <!-- Fractionation -->
      <div class="row">

        <div class="form-group col-md-4">
          <label>Loan Details</label>
          <input type="text" name="loan_details" class="form-control" placeholder="Enter Loan Details">
        </div>

        <div class="form-group col-md-4">
          <label>Outward For</label>
          <input type="text" name="outward_for" class="form-control" placeholder="Enter Outward For">
        </div>
    
        <div class="form-group col-md-4">
          <label>Bag Count</label>
          <input type="number" name="bag_count" class="form-control" placeholder="Enter Bag Count">
        </div>

        <div class="form-group col-md-4">
          <label>Outward Date</label>
          <input type="date" name="outward_date" id="outward_date" class="form-control" readonly>
        </div>
        
        <div class="form-group col-md-4">
          <label>Outward Time</label>
          <input type="time" name="outward_time" id="outward_time" class="form-control" readonly>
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
<script>
  let rowIndex = 1; // start after first default row

  document.addEventListener("click", function(e){
    // Add row
    if(e.target && e.target.closest(".addRow")){
      let row = `
        <tr>
          <td>
            <select name="components[${rowIndex}][blood_group]" class="form-control">
              <option value="">-- Select Blood Group --</option>
              <option value="A Rh Positive">A Rh Positive</option>
              <option value="A Rh Negative">A Rh Negative</option>
              <option value="B Rh Positive">B Rh Positive</option>
              <option value="B Rh Negative">B Rh Negative</option>
              <option value="AB Rh Positive">AB Rh Positive</option>
              <option value="AB Rh Negative">AB Rh Negative</option>
              <option value="O Rh Positive">O Rh Positive</option>
              <option value="O Rh Negative">O Rh Negative</option>
            </select>
          </td>
          <td><input type="number" name="components[${rowIndex}][quantity]" class="form-control" placeholder="Quantity"></td>
          <td><button type="button" class="btn btn-sm btn-dark removeRow"><i class="fa fa-times text-white"></i></button></td>
        </tr>`;
      document.querySelector("#componentRows").insertAdjacentHTML("beforeend", row);
      rowIndex++;
    }

    // Remove row
    if(e.target && e.target.closest(".removeRow")){
      e.target.closest("tr").remove();
    }
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    let today = new Date();

    // Format YYYY-MM-DD for date input
    let date = today.toISOString().split('T')[0];
    document.getElementById("outward_date").value = date;

    // Format HH:MM for time input
    let hours = String(today.getHours()).padStart(2, '0');
    let minutes = String(today.getMinutes()).padStart(2, '0');
    document.getElementById("outward_time").value = `${hours}:${minutes}`;
  });
</script>
</body>
