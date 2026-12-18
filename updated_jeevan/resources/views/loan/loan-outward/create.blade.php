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
    <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Create Loan Outward</h3>

<form id="loanBankForm">
  <div class="row">
    <div class="form-group col-md-4">
      <label>Loan Bank <span class="text-danger">*</span></label>
      <input type="text" name="loan_bank" class="form-control" placeholder="Enter Loan Bank" required>
    </div>

    <div class="form-group col-md-4">
      <label>Request By <span class="text-danger">*</span></label>
      <input type="text" name="request_by" class="form-control" placeholder="Sending Blood Bank" required>
    </div>

    <div class="form-group col-md-4">
      <label>Request To <span class="text-danger">*</span></label>
      <input type="text" name="request_to" class="form-control" placeholder="Blood Bank Incharge" required>
    </div>
  </div>

  <div class="row mt-3">
    <div class="form-group col-md-4">
      <label>Component</label>
      <select id="componentSelect" class="form-control">
        <option value="">-- Select Component --</option>
        <option value="PRBC">PRBC</option>
        <option value="WHB">WHB</option>
        <option value="SDP">SDP</option>
        <option value="FFP">FFP</option>
        <option value="RDP">RDP</option>
      </select>
    </div>

    <div class="form-group col-md-3">
      <label>No. of Bags</label>
      <input type="number" id="bagCountInput" class="form-control" placeholder="Enter Number of Bags">
    </div>

    <div class="form-group col-md-2">
      <label>&nbsp;</label>
      <button type="button" id="generateBagsBtn" class="btn btn-primary btn-block">Add</button>
    </div>
  </div>

  <!-- Generated Bags Table -->
  <h5 class="mt-4">Bag ID Details</h5>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Component</th>
        <th>Bag ID</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="bagsTableBody">
      <!-- Generated bag rows go here -->
    </tbody>
  </table>

  <!-- Buttons -->
  <div class="row mt-4">
    <div class="col-md-12 text-right">
      <button type="submit" class="btn btn-success">Save</button>
      <button type="button" class="btn btn-primary" id="sendToStocksBtn">Send to Stocks</button>
    </div>
  </div>
</form>

<script>
  let bagIndex = 1; // Tracks unique number suffix

  function padNumber(num, size) {
    return num.toString().padStart(size, '0');
  }

  document.getElementById('generateBagsBtn').addEventListener('click', function() {
    const component = document.getElementById('componentSelect').value;
    const count = parseInt(document.getElementById('bagCountInput').value);

    if (!component || !count || count <= 0) {
      alert('Please select a component and enter a valid number of bags.');
      return;
    }

    const tbody = document.getElementById('bagsTableBody');

    for (let i = 0; i < count; i++) {
      const bagID = `PVBC25-L${padNumber(bagIndex, 4)}`;
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${component}<input type="hidden" name="bags[${bagIndex}][component]" value="${component}"></td>
        <td>${bagID}<input type="hidden" name="bags[${bagIndex}][bag_id]" value="${bagID}"></td>
        <td><button type="button" class="btn btn-sm btn-danger removeRow">Remove</button></td>
      `;
      tbody.appendChild(row);
      bagIndex++;
    }

    // Clear inputs
    document.getElementById('componentSelect').value = '';
    document.getElementById('bagCountInput').value = '';
  });

  // Remove row
  document.getElementById('bagsTableBody').addEventListener('click', function(e) {
    if (e.target.closest('.removeRow')) {
      e.target.closest('tr').remove();
    }
  });

  // Example Send to Stocks action
  document.getElementById('sendToStocksBtn').addEventListener('click', function() {
    if (!document.querySelector('#bagsTableBody tr')) {
      alert('No bags to send!');
      return;
    }
    alert('Bags sent to stock successfully!');
    document.getElementById('bagsTableBody').innerHTML = '';
  });
</script>


<script>
  let rowIndex = 0;

  document.getElementById('addComponentBtn').addEventListener('click', function() {
    const component = document.getElementById('componentSelect').value;
    const bloodGroup = document.getElementById('bloodGroupSelect').value;
    const quantity = document.getElementById('quantityInput').value;

    if (!component || !bloodGroup || !quantity) {
      alert('Please fill all fields.');
      return;
    }

    const tbody = document.getElementById('componentsTableBody');

    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${component}<input type="hidden" name="components[${rowIndex}][component]" value="${component}"></td>
      <td>${bloodGroup}<input type="hidden" name="components[${rowIndex}][blood_group]" value="${bloodGroup}"></td>
      <td>${quantity}<input type="hidden" name="components[${rowIndex}][quantity]" value="${quantity}"></td>
      <td><button type="button" class="btn btn-sm btn-danger removeRow">Remove</button></td>
    `;
    tbody.appendChild(row);

    rowIndex++;

    // Clear inputs
    document.getElementById('componentSelect').value = '';
    document.getElementById('bloodGroupSelect').value = '';
    document.getElementById('quantityInput').value = '';
  });

  // Remove component row
  document.getElementById('componentsTableBody').addEventListener('click', function(e) {
    if (e.target.closest('.removeRow')) {
      e.target.closest('tr').remove();
    }
  });
</script>

  </div>
</div>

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
