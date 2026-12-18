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
<div class="card">
<div class="card">
  <div class="card-body">
    <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">View Received Request</h3>

    <!-- Request Details -->
    <div class="row">
      <div class="form-group col-md-4">
        <label>Loan Bank Name</label>
        <input type="text" class="form-control" value="{{ $allocate->loan_bank ?? '' }}" readonly>
      </div>


      <div class="form-group col-md-4">
        <label>Date & Time</label>
        <input type="text" class="form-control" value="{{ $allocate->created_at ? date('d-m-Y h:i A', strtotime($allocate->created_at)) : '' }}" readonly>
      </div>

      <div class="form-group col-md-4">
        <label>Request By</label>
        <input type="text" class="form-control" value="{{ $allocate->request_by ?? '' }}" readonly>
      </div>

      <div class="form-group col-md-4">
        <label>Request To</label>
        <input type="text" class="form-control" value="{{ $allocate->request_to ?? '' }}" readonly>
      </div>

      <div class="form-group col-md-4">
        <label>Supply Date</label>
        <input type="text" class="form-control" value="{{ $allocate->supply_date ? date('d-m-Y', strtotime($allocate->supply_date)) : '' }}" readonly>
      </div>

      <div class="form-group col-md-4">
        <label>Bag Stock</label>
        <input type="text" class="form-control" value="{{ $allocate->bag_stock ?? '' }}" readonly>
      </div>

      <div class="form-group col-md-4">
        <label>TTI Status</label>
        <input type="text" class="form-control" value="{{ $allocate->tti_status ?? '' }}" readonly>
      </div>

      <div class="form-group col-md-4">
        <label>NAT Status</label>
        <input type="text" class="form-control" value="{{ $allocate->nat_status ?? '' }}" readonly>
      </div>

      <div class="form-group col-md-4">
        <label>Request Details</label>
        <textarea class="form-control" rows="3" readonly>{{ $allocate->request_details ?? '' }}</textarea>
      </div>
    </div>

    <table class="table table-bordered mt-2">
      <thead>
        <tr>
          <th>Sno</th>
          <th>Component</th>
          <th>Blood Group</th>
          <th>Quantity</th>
        </tr>
      </thead>
      <tbody>
        @foreach($allocate->components  as $key => $component)
        <tr>
          <td>{{ ++$key }}</td>
          <td>{{ $component->component ?? '' }}</td>
          <td>{{ $component->blood_group ?? '' }}</td>
          <td>{{ $component->quantity ?? '' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <!-- Back Button -->
    <div class="row mt-4">
      <div class="col-md-12 text-right">
        <a href="{{route('receiveRequest.receiveRequestIndex', ['company' => $company])}}"><button type="button" class="btn btn-dark">Back</button></a>
      </div>
    </div>
  </div>
</div>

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
<!-- Script -->

<!-- Dynamic Row Script -->
<script>
let rowIndex = {{ count(old('bags', $allocate->bags ?? [0])) }};

document.addEventListener("click", function (e) {
  if (e.target.closest(".addRow")) {
    let newRow = `
      <tr>
        <td>
          <input type="text" name="bags[${rowIndex}][bag_id]" class="form-control" placeholder="Enter Bag ID">
        </td>
        <td>
          <select class="form-control" name="bags[${rowIndex}][component]">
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
          </select>
        </td>
        <td>
          <button type="button" class="btn btn-sm btn-dark removeRow">
           <i class="fa fa-times text-white"></i>
          </button>
        </td>
      </tr>
    `;
    document.querySelector("#outwardRows").insertAdjacentHTML("beforeend", newRow);
    rowIndex++;
  }

  if (e.target.closest(".removeRow")) {
    e.target.closest("tr").remove();
  }
});
</script>

</body>
