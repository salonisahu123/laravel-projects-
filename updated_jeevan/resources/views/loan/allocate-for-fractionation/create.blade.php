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
    <h4 class="card-title">Allocate for Fractionation</h4>
<form action="{{ route('loan-outwards.store', ['company' => $company]) }}" method="POST">
  @csrf
  <div class="row">
    <div class="form-group col-md-4">
      <label>Outward For <span class="text-danger">*</span></label>
      <select class="form-control @error('outward_for') is-invalid @enderror" name="outward_for" >
        <option value="">-- Select From Loan Master --</option>
        @foreach($loanMasters as $loan)
            <option value="{{ $loan->id }}" {{ old('outward_for') == $loan->id ? 'selected' : '' }}>
                {{ $loan->loan_bank_name }}
            </option>
        @endforeach
      </select>
      @error('outward_for')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group col-md-4">
      <label>Bag Count <span class="text-danger">*</span></label>
      <input type="number" class="form-control @error('bag_count') is-invalid @enderror" name="bag_count" placeholder="Enter Number of Bags" value="{{ old('bag_count') }}" >
      @error('bag_count')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group col-md-4">
      <label>Date & Time <span class="text-danger">*</span></label>
      <input type="datetime-local" class="form-control @error('date_time') is-invalid @enderror" name="date_time" value="{{ old('date_time') }}" >
      @error('date_time')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>
  </div>

  <table class="table table-bordered mt-3">
    <thead>
      <tr>
        <th>Bag ID</th>
        <th>Component</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="outwardRows">
      <tr>
        <td>
          <input type="text" name="bags[0][bag_id]" class="form-control @error('bags.0.bag_id') is-invalid @enderror" placeholder="Enter Bag ID" value="{{ old('bags.0.bag_id') }}" >
          @error('bags.0.bag_id')
            <span class="text-danger small">{{ $message }}</span>
          @enderror
        </td>
        <td>
         <select class="form-control @error('bags.0.component') is-invalid @enderror" name="bags[0][component]" >
    <option value="">-- Select Component --</option>
    <option value="PRBC" {{ old('bags.0.component') == 'PRBC' ? 'selected' : '' }}>PRBC</option>
    <option value="WHB" {{ old('bags.0.component') == 'WHB' ? 'selected' : '' }}>WHB</option>
    <option value="WB_ALIQUOT-A" {{ old('bags.0.component') == 'WB_ALIQUOT-A' ? 'selected' : '' }}>WB ALIQUOT-A</option>
    <option value="WB_ALIQUOT-B" {{ old('bags.0.component') == 'WB_ALIQUOT-B' ? 'selected' : '' }}>WB ALIQUOT-B</option>
    <option value="WB_ALIQUOT-C" {{ old('bags.0.component') == 'WB_ALIQUOT-C' ? 'selected' : '' }}>WB ALIQUOT-C</option>
    <option value="WB_ALIQUOT-D" {{ old('bags.0.component') == 'WB_ALIQUOT-D' ? 'selected' : '' }}>WB ALIQUOT-D</option>
    <option value="SDP" {{ old('bags.0.component') == 'SDP' ? 'selected' : '' }}>SDP</option>
    <option value="SDP-1" {{ old('bags.0.component') == 'SDP-1' ? 'selected' : '' }}>SDP-1</option>
    <option value="SDP-2" {{ old('bags.0.component') == 'SDP-2' ? 'selected' : '' }}>SDP-2</option>
    <option value="COV-CVP" {{ old('bags.0.component') == 'COV-CVP' ? 'selected' : '' }}>COV-CVP</option>
    <option value="COV-CVP-1" {{ old('bags.0.component') == 'COV-CVP-1' ? 'selected' : '' }}>COV-CVP-1</option>
    <option value="COV-CVP-2" {{ old('bags.0.component') == 'COV-CVP-2' ? 'selected' : '' }}>COV-CVP-2</option>
    <option value="PRP" {{ old('bags.0.component') == 'PRP' ? 'selected' : '' }}>PRP</option>
    <option value="PRBC_ALIQUET-A" {{ old('bags.0.component') == 'PRBC_ALIQUET-A' ? 'selected' : '' }}>PRBC ALIQUET-A</option>
    <option value="PRBC_ALIQUET-B" {{ old('bags.0.component') == 'PRBC_ALIQUET-B' ? 'selected' : '' }}>PRBC ALIQUET-B</option>
    <option value="PRBC_ALIQUET-C" {{ old('bags.0.component') == 'PRBC_ALIQUET-C' ? 'selected' : '' }}>PRBC ALIQUET-C</option>
    <option value="PRBC_ALIQUET-D" {{ old('bags.0.component') == 'PRBC_ALIQUET-D' ? 'selected' : '' }}>PRBC ALIQUET-D</option>
</select>

          @error('bags.0.component')
            <span class="text-danger small">{{ $message }}</span>
          @enderror
        </td>
        <td>
          <button type="button" class="btn btn-sm btn-primary addRow">
            <i class="fa fa-plus text-white"></i>
          </button>
        </td>
      </tr>
    </tbody>
  </table>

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
<!-- Script -->

<script>
let rowIndex = 1;

document.addEventListener("click", function (e) {
  // Add row
  if (e.target.closest(".addRow")) {
    let newRow = `
      <tr>
        <td>
          <input type="text" name="bags[${rowIndex}][bag_id]" class="form-control" placeholder="Enter Bag ID" >
        </td>
        <td>
          <select class="form-control" name="bags[${rowIndex}][component]" >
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

  // Remove row
  if (e.target.closest(".removeRow")) {
    e.target.closest("tr").remove();
  }
});
</script>
</body>
