<style>
  .hidden {
    display: none;
  }
</style>
<body>
  @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp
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
      <h4 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Create Loan  Master</h4>
<form id="loanBankForm" action="{{ route('loan-master.store', ['company' => $company]) }}" method="POST">
  @csrf

  <div class="row">
    <div class="form-group col-md-4">
      <label>Loan Bank Name <span class="text-danger">*</span></label>
      <input type="text" name="loan_bank_name" class="form-control @error('loan_bank_name') is-invalid @enderror" placeholder="Enter Loan Bank Name" value="{{ old('loan_bank_name') }}" >
      @error('loan_bank_name')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group col-md-4">
      <label>Loan Type <span class="text-danger">*</span></label>
      <select name="loan_type" class="form-control @error('loan_type') is-invalid @enderror" >
        <option value="">-- Select Loan Type --</option>
        <option value="Loan" {{ old('loan_type') == 'Loan' ? 'selected' : '' }}>Loan</option>
        <option value="Research Centre" {{ old('loan_type') == 'Research Centre' ? 'selected' : '' }}>Research Centre</option>
        <option value="Storage" {{ old('loan_type') == 'Storage' ? 'selected' : '' }}>Storage</option>
      </select>
      @error('loan_type')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group col-md-4">
      <label>Address</label>
      <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="Enter Address" value="{{ old('address') }}">
      @error('address')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>
  </div>

  <div class="row">
    <div class="form-group col-md-4">
      <label>Contact Name</label>
      <input type="text" name="contact_name" class="form-control @error('contact_name') is-invalid @enderror" placeholder="Enter Contact Name" value="{{ old('contact_name') }}">
      @error('contact_name')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>

    <!--<div class="form-group col-md-4">-->
    <!--  <label>Contact Number</label>-->
    <!--  <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" placeholder="Enter Contact Number" value="{{ old('contact_number') }}">-->
    <!--  @error('contact_number')-->
    <!--    <span class="text-danger small">{{ $message }}</span>-->
    <!--  @enderror-->
    <!--</div>-->
    <div class="form-group col-md-4">
    <label>Contact Number</label>
    <input
        type="text"
        name="contact_number"
        class="form-control only-10-digits @error('contact_number') is-invalid @enderror"
        placeholder="Enter Contact Number"
        value="{{ old('contact_number') }}">

    @error('contact_number')
        <span class="text-danger small">{{ $message }}</span>
    @enderror
</div>


    <div class="form-group col-md-4">
      <label>License No</label>
      <input type="text" name="license_no" class="form-control @error('license_no') is-invalid @enderror" placeholder="Enter License No" value="{{ old('license_no') }}">
      @error('license_no')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>
  </div>

  <div class="row">
    <div class="form-group col-md-4">
      <label>License Validity</label>
      <input type="date" name="license_validity" class="form-control @error('license_validity') is-invalid @enderror" value="{{ old('license_validity') }}">
      @error('license_validity')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>

    <div class="form-group col-md-4">
      <label>SBTC Certified</label>
      <select name="sbtc_certified" class="form-control @error('sbtc_certified') is-invalid @enderror">
        <option value="">-- Select --</option>
        <option value="Yes" {{ old('sbtc_certified') == 'Yes' ? 'selected' : '' }}>Yes</option>
        <option value="No" {{ old('sbtc_certified') == 'No' ? 'selected' : '' }}>No</option>
      </select>
      @error('sbtc_certified')
        <span class="text-danger small">{{ $message }}</span>
      @enderror
    </div>
  </div>

  <!-- Buttons -->
  <div class="row mt-4">
    <div class="col-md-12 text-right">
      <button type="submit" class="btn btn-primary">Submit</button>
       <a href="{{ route('loan.loanDetailsIndex', ['company' => $company]) }}" class="btn btn-dark">Back</a>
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
document.addEventListener('keyup', function (e) {
    if (e.target.classList.contains('only-10-digits')) {
        // Remove non-numeric characters
        e.target.value = e.target.value.replace(/\D/g, '');

        // Limit to 10 digits
        if (e.target.value.length > 10) {
            e.target.value = e.target.value.slice(0, 10);
        }
    }
});
</script>

</body>
