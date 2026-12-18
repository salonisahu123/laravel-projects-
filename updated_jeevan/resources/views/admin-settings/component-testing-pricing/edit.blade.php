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
    <h4 class="card-title">Edit Component and Testing Price</h4>
            
      <form id="pricingForm" method="POST" action="{{ route('pricing.updatePricing', ['company' => $company, 'id' => $pricing->id]) }}">
  @csrf
  @method('PUT')

  <div class="row">
    <!-- Blood Bank -->
    <div class="form-group col-md-4">
      <label>Blood Bank <span class="text-danger">*</span></label>
      <select name="blood_bank_name" class="form-control" required>
        <option value="">-- Select Blood Bank --</option>
        @foreach($bloodBanks as $bank)
          <option value="{{ $bank->blood_bank_name }}" 
            {{ $pricing->blood_bank_name == $bank->blood_bank_name ? 'selected' : '' }}>
            {{ $bank->blood_bank_name }}
          </option>
        @endforeach
      </select>
    </div>
     <div class="form-group col-md-4">
  <label>Type <span class="text-danger">*</span></label>

  {{-- Disabled dropdown (UI only) --}}
  <select class="form-control" disabled>
    <option value="Component" {{ $pricing->type == 'Component' ? 'selected' : '' }}>
      Component
    </option>
    <option value="Testing" {{ $pricing->type == 'Testing' ? 'selected' : '' }}>
      Testing
    </option>
  </select>

  {{-- Hidden input (ACTUAL submitted value) --}}
  <input type="hidden" name="type" value="{{ $pricing->type }}">

  @error('type')
    <small class="text-danger">{{ $message }}</small>
  @enderror
</div>

    <!-- Name -->
    <div class="form-group col-md-4">
      <label>Name <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" 
             value="{{ old('name', $pricing->name) }}" 
             placeholder="Enter Component or Test Name" readonly>
                @error('name')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>

    <!-- Pricing -->
    <div class="form-group col-md-4">
      <label>Pricing (₹) <span class="text-danger">*</span></label>
      <input type="number" name="price" class="form-control" 
             value="{{ old('price', $pricing->price) }}" 
             placeholder="Enter Price">
                @error('price')
        <small class="text-danger">{{ $message }}</small>
      @enderror
    </div>

    <!-- Type -->
   
  </div>

  <!-- Buttons -->
  <div class="row mt-4">
    <div class="col-md-12 text-right">
      <button type="submit" class="btn btn-primary">Update Pricing</button>
      <a href="{{ route('pricing.indexPricing', ['company' => $company]) }}" class="btn btn-dark">Back</a>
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

</body> 