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
  <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Received Request Outward</h3>

  <form id="loanBankForm" action="{{ route('received-request.store', ['company' => $company]) }}" method="POST">
    @csrf

    @php
      use Carbon\Carbon;
      $currentDate = Carbon::now()->format('Y-m-d');
      $currentTime = Carbon::now()->format('H:i');
    @endphp

    <div class="row">
      <!-- Loan Bank -->
      <div class="form-group col-md-4">
        <label>Loan Bank <span class="text-danger">*</span></label>
        <input type="text" name="loan_bank" class="form-control" placeholder="Enter Loan Bank" value="{{ old('loan_bank') }}" >
        @error('loan_bank')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <!-- Request By -->
      <div class="form-group col-md-4">
        <label>Request By <span class="text-danger">*</span></label>
        <input type="text" name="request_by" class="form-control" placeholder="Sending Blood Bank" value="{{ old('request_by') }}" >
        @error('request_by')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <!-- Request To -->
      <div class="form-group col-md-4">
        <label>Request To <span class="text-danger">*</span></label>
        <input type="text" name="request_to" class="form-control" placeholder="Blood Bank Incharge" value="{{ old('request_to') }}" >
        @error('request_to')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <!-- Date -->
      <div class="form-group col-md-4">
        <label>Date</label>
        <input type="date" name="request_date" class="form-control" value="{{ $currentDate }}" readonly>
      </div>

      <!-- Time -->
      <div class="form-group col-md-4">
        <label>Time</label>
        <input type="time" name="request_time" class="form-control" value="{{ $currentTime }}" readonly>
      </div>

      <!-- Supply Date -->
      <div class="form-group col-md-4">
        <label>Supply Date</label>
        <input type="date" name="supply_date" class="form-control" value="{{ old('supply_date') }}">
        @error('supply_date')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <!-- Bag Stock -->
      <div class="form-group col-md-4">
        <label>Bag Stock</label>
        <select name="bag_stock" class="form-control">
          <option value="">-- Select Bag Stock --</option>
          <option value="In Stocks" {{ old('bag_stock') == 'In Stocks' ? 'selected' : '' }}>In Stocks</option>
          <option value="Out of Stock" {{ old('bag_stock') == 'Out of Stock' ? 'selected' : '' }}>Out of Stock</option>
        </select>
        @error('bag_stock')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <!-- TTI Status -->
      <div class="form-group col-md-4">
        <label>TTI Status</label>
        <select name="tti_status" class="form-control">
          <option value="">-- Select TTI Status --</option>
          <option value="Yes" {{ old('tti_status') == 'Yes' ? 'selected' : '' }}>Yes</option>
          <option value="No" {{ old('tti_status') == 'No' ? 'selected' : '' }}>No</option>
        </select>
        @error('tti_status')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <!-- NAT Status -->
      <div class="form-group col-md-4">
        <label>NAT Status</label>
        <select name="nat_status" class="form-control">
          <option value="">-- Select NAT Status --</option>
          <option value="Yes" {{ old('nat_status') == 'Yes' ? 'selected' : '' }}>Yes</option>
          <option value="No" {{ old('nat_status') == 'No' ? 'selected' : '' }}>No</option>
        </select>
        @error('nat_status')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <!-- Request Details -->
      <div class="form-group col-md-12">
        <label>Request Details</label>
        <textarea name="request_details" class="form-control" placeholder="Enter Request Details">{{ old('request_details') }}</textarea>
        @error('request_details')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>
    </div>

    <!-- Components Section -->
    <h5 class="mt-4">Components</h5>
    <div class="row">
      <div class="form-group col-md-4">
        <label>Component</label>
        <select id="componentSelect" class="form-control">
          <option value="">-- Select Component --</option>
          <option value="PRBC">PRBC</option>
          <option value="WHB">WHB</option>
          <option value="WB_ALIQUOT-A">WB ALIQUOT-A</option>
          <option value="WB_ALIQUOT-B">WB ALIQUOT-B</option>
          <option value="WB_ALIQUOT-C">WB ALIQUOT-C</option>
          <option value="WB_ALIQUOT-D">WB ALIQUOT-D</option>
          <option value="SDP">SDP</option>
          <option value="SDP-1">SDP-1</option>
          <option value="SDP-2">SDP-2</option>
          <option value="COV-CVP">COV-CVP</option>
          <option value="COV-CVP-1">COV-CVP-1</option>
          <option value="COV-CVP-2">COV-CVP-2</option>
          <option value="PRP">PRP</option>
          <option value="PRBC_ALIQUET-A">PRBC ALIQUET-A</option>
          <option value="PRBC_ALIQUET-B">PRBC ALIQUET-B</option>
          <option value="PRBC_ALIQUET-C">PRBC ALIQUET-C</option>
          <option value="PRBC_ALIQUET-D">PRBC ALIQUET-D</option>
          <option value="RDP">RDP</option>
          <option value="RDP_ALIQUOT-A">RDP ALIQUOT-A</option>
          <option value="RDP_ALIQUOT-B">RDP ALIQUOT-B</option>
          <option value="FFP">FFP</option>
          <option value="FFP_ALIQIOAT-A">FFP ALIQIOAT-A</option>
          <option value="FFP_ALIQIOAT-B">FFP ALIQIOAT-B</option>
          <option value="LD-PRBC">LD-PRBC</option>
          <option value="LD-PRBC_ALIQUOT-A">LD-PRBC ALIQUOT-A</option>
          <option value="LD-PRBC_ALIQUOT-B">LD-PRBC ALIQUOT-B</option>
          <option value="LD-PRBC_ALIQUOT-C">LD-PRBC ALIQUOT-C</option>
          <option value="LD-PRBC_ALIQUOT-D">LD-PRBC ALIQUOT-D</option>
        </select>
      </div>

      <div class="form-group col-md-4">
        <label>Blood Group</label>
        <select id="bloodGroupSelect" class="form-control">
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
      </div>

      <div class="form-group col-md-3">
        <label>Quantity</label>
        <input type="number" id="quantityInput" class="form-control" placeholder="Quantity">
      </div>

      <div class="form-group col-md-1">
        <label>&nbsp;</label>
        <button type="button" id="addComponentBtn" class="btn btn-primary btn-block">Add</button>
      </div>
    </div>

    <!-- Components Table -->
    <table class="table table-bordered mt-2">
      <thead>
        <tr>
          <th>Component</th>
          <th>Blood Group</th>
          <th>Quantity</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="componentsTableBody">
        <!-- Dynamically added rows will appear here -->
      </tbody>
    </table>

    <!-- Buttons -->
    <div class="row mt-4">
      <div class="col-md-12 text-right">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-dark" onclick="history.back()">Back</button>
      </div>
    </div>
  </form>
</div>

<!-- JS Section -->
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
