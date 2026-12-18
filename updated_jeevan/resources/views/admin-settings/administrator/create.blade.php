<style>
  .hidden {
    display: none;
  }
  /* Active link (already you have) */
#sidebarnav .sidebar-link.active,
#sidebarnav .sidebar-link.active i,
#sidebarnav .sidebar-link.active .hide-menu {
    color: #fff !important;
}

/* Hover effect */
#sidebarnav .sidebar-link:hover {
    border-left: 3px solid #e7211c;   /* Left border red */
    color: #e7211c !important;        /* Text color red (optional) */
}
</style>
 @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp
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
                                <h4 class="card-title">Create Blood Bank</h4>
<form action="{{ route('blood-banks.store', ['company' => $company]) }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="row">

    <!-- Name of Blood Bank -->
    <div class="form-group col-md-4">
      <label>Name of Blood Bank <span class="text-danger">*</span></label>
      <input type="text" name="blood_bank_name" class="form-control"
             placeholder="Enter Blood Bank Name" value="{{ old('blood_bank_name') }}">
      @error('blood_bank_name') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Prefix -->
    <div class="form-group col-md-4">
      <label>Prefix <span class="text-danger">*</span></label>
      <select name="prefix" class="form-control">
        <option value="">-- Select --</option>
        <option value="Mr." {{ old('prefix') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
        <option value="Mrs." {{ old('prefix') == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
        <option value="Ms." {{ old('prefix') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
        <option value="Dr." {{ old('prefix') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
      </select>
      @error('prefix') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Authorize Person -->
    <div class="form-group col-md-4">
      <label>Authorize Person <span class="text-danger">*</span></label>
      <input type="text" name="authorize_person" class="form-control"
             placeholder="Enter Authorize Person Name" value="{{ old('authorize_person') }}">
      @error('authorize_person') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Email -->
    <div class="form-group col-md-4">
      <label>Email <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control"
             placeholder="Enter Email" value="{{ old('email') }}">
      @error('email') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Licence No -->
    <div class="form-group col-md-4">
      <label>Licence No <span class="text-danger">*</span></label>
      <input type="text" name="licence_no" class="form-control"
             placeholder="Enter Licence No" value="{{ old('licence_no') }}">
      @error('licence_no') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Licence Expiry -->
    <div class="form-group col-md-4">
      <label>Licence Expiry Date <span class="text-danger">*</span></label>
      <input type="date" name="licence_expiry" class="form-control" value="{{ old('licence_expiry') }}">
      @error('licence_expiry') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Mobile -->
    <div class="form-group col-md-4">
      <label>Mobile Number <span class="text-danger">*</span></label>
      <input type="text" name="mobile" id="mobile" class="form-control"
             placeholder="Enter Mobile Number" maxlength="10"
             value="{{ old('mobile') }}" oninput="validateMobile(this)">
      @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Address -->
    <div class="form-group col-md-4">
      <label>Address <span class="text-danger">*</span></label>
      <textarea name="address" class="form-control"
                placeholder="Enter Address">{{ old('address') }}</textarea>
      @error('address') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Role -->
    <div class="form-group col-md-4">
      <label>Role <span class="text-danger">*</span></label>
      <select name="role" class="form-control">
    
        <option value="admin"   {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
      
      </select>
      @error('role') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Password -->
    <div class="form-group col-md-4">
      <label>Password <span class="text-danger">*</span></label>
      <div class="input-group">
        <input type="password" name="password" id="password"
               class="form-control" placeholder="Enter Password">
        <span class="input-group-text" onclick="togglePassword('password', this)">
          <i class="fa fa-eye"></i>
        </span>
      </div>
      @error('password') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Confirm Password -->
    <div class="form-group col-md-4">
      <label>Confirm Password <span class="text-danger">*</span></label>
      <div class="input-group">
        <input type="password" name="password_confirmation" id="confirm_password"
               class="form-control" placeholder="Confirm Password">
        <span class="input-group-text" onclick="togglePassword('confirm_password', this)">
          <i class="fa fa-eye"></i>
        </span>
      </div>
      @error('password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Medical Officer Incharge -->
    <div class="form-group col-md-4">
      <label>Medical Officer Incharge <span class="text-danger">*</span></label>
      <input type="text" name="medical_officer_incharge" class="form-control"
             placeholder="Medical Officer Incharge" value="{{ old('medical_officer_incharge') }}">
      @error('medical_officer_incharge') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Prefix & Starting Serial Number Notice -->
    <div class="col-12 mb-3 mt-2">
      <div class="alert alert-warning border-warning shadow-sm" style="border-left: 5px solid #ff9800; background-color: #fff8e1; color: #856404; padding: 12px 18px; border-radius: 6px;">
        <div class="d-flex align-items-center">
          <i class="fa fa-exclamation-triangle fa-2x mr-3 text-warning" style="margin-right: 15px;"></i>
          <div>
            <strong style="font-size: 14px;">Important Note:</strong><br>
            <span style="font-size: 13px;">Blood Bank Prefix and Starting Serial Number can only be set <strong>One Time</strong>. Once saved, they cannot be edited. If you want the first Unique Number to start from a number other than 1, please enter that number in Starting Serial Number.</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Patient ID Prefix -->
    <div class="form-group col-md-3">
      <label>Patient ID Prefix <span class="text-danger">*</span></label>
      <input type="text" name="patient_id_prefix" class="form-control"
             placeholder="e.g. PVB, APL" maxlength="10"
             style="text-transform: uppercase;"
             value="{{ old('patient_id_prefix') }}"
             oninput="this.value=this.value.toUpperCase()" required>
      <small class="form-text text-muted">Result: PVB26-R0001</small>
      @error('patient_id_prefix') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Patient Start Serial Number -->
    <div class="form-group col-md-3">
      <label>Patient Start Serial No.</label>
      <input type="number" name="patient_start_number" class="form-control"
             placeholder="1" min="1"
             value="{{ old('patient_start_number', 1) }}">
      <small class="form-text text-muted">First ID start number (Default: 1)</small>
      @error('patient_start_number') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Donor ID Prefix -->
    <div class="form-group col-md-3">
      <label>Donor ID Prefix <span class="text-danger">*</span></label>
      <input type="text" name="donor_id_prefix" class="form-control"
             placeholder="e.g. PVB, APL" maxlength="10"
             style="text-transform: uppercase;"
             value="{{ old('donor_id_prefix') }}"
             oninput="this.value=this.value.toUpperCase()" required>
      <small class="form-text text-muted">Result: PVB26-00001</small>
      @error('donor_id_prefix') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Donor Start Serial Number -->
    <div class="form-group col-md-3">
      <label>Donor Start Serial No.</label>
      <input type="number" name="donor_start_number" class="form-control"
             placeholder="1" min="1"
             value="{{ old('donor_start_number', 1) }}">
      <small class="form-text text-muted">First ID start number (Default: 1)</small>
      @error('donor_start_number') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Donor Type Prefixes & Sequences Header -->
    <div class="col-12 mt-2 mb-2">
      <div style="background-color: #f1f5f9; border: 1px solid #cbd5e1; border-left: 4px solid #2563eb; padding: 10px 15px; border-radius: 6px;">
        <strong style="color: #1e293b; font-size: 13.5px;"><i class="fa fa-id-card text-primary mr-1"></i> Donor Type Unique Number Settings:</strong>
        <p class="text-muted mb-0" style="font-size: 12px;">Configure prefixes for In-House, Camp, Apheresis, and Blood Upload (e.g. I, C, A, L) and sequence modes.</p>
      </div>
    </div>

    <!-- In-House Prefix -->
    <div class="form-group col-md-3">
      <label>In-House Prefix</label>
      <input type="text" name="inhouse_prefix" class="form-control"
             placeholder="e.g. I (or leave blank)" maxlength="5"
             style="text-transform: uppercase;"
             value="{{ old('inhouse_prefix', 'I') }}"
             oninput="this.value=this.value.toUpperCase()">
      <small class="form-text text-muted">Default: <strong>I</strong> (PVB26-I00001, or PVB26-00001 if blank)</small>
      @error('inhouse_prefix') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Camp Prefix -->
    <div class="form-group col-md-3">
      <label>Camp Prefix</label>
      <input type="text" name="camp_prefix" class="form-control"
             placeholder="e.g. C" maxlength="5"
             style="text-transform: uppercase;"
             value="{{ old('camp_prefix', 'C') }}"
             oninput="this.value=this.value.toUpperCase()">
      <small class="form-text text-muted">Default: <strong>C</strong> (e.g. PVB26-C00001)</small>
      @error('camp_prefix') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Apheresis Prefix -->
    <div class="form-group col-md-3">
      <label>Apheresis Prefix</label>
      <input type="text" name="apheresis_prefix" class="form-control"
             placeholder="e.g. A" maxlength="5"
             style="text-transform: uppercase;"
             value="{{ old('apheresis_prefix', 'A') }}"
             oninput="this.value=this.value.toUpperCase()">
      <small class="form-text text-muted">Default: <strong>A</strong> (e.g. PVB26-A00001)</small>
      @error('apheresis_prefix') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Blood Import / Upload Prefix -->
    <div class="form-group col-md-3">
      <label>Blood Upload Prefix</label>
      <input type="text" name="import_prefix" class="form-control"
             placeholder="e.g. L" maxlength="5"
             style="text-transform: uppercase;"
             value="{{ old('import_prefix', 'L') }}"
             oninput="this.value=this.value.toUpperCase()">
      <small class="form-text text-muted">Default: <strong>L</strong> (e.g. ABC26-L00001)</small>
      @error('import_prefix') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Apheresis Sequence Mode -->
    <div class="form-group col-md-6">
      <label>Apheresis Sequence Mode</label>
      <select name="apheresis_independent_sequence" class="form-control">
        <option value="0" {{ old('apheresis_independent_sequence', '0') == '0' ? 'selected' : '' }}>Shared Continuous Sequence (In-House, Camp, and Apheresis share one continuous sequence)</option>
        <option value="1" {{ old('apheresis_independent_sequence') == '1' ? 'selected' : '' }}>Independent Sequence (Apheresis has its own separate serial number starting from 00001)</option>
      </select>
      <small class="form-text text-muted">Select Independent Sequence if Apheresis should maintain a separate counter.</small>
    </div>

    <!-- Apheresis Start Serial Number -->
    <div class="form-group col-md-6">
      <label>Apheresis Start Serial No.</label>
      <input type="number" name="apheresis_start_number" class="form-control"
             placeholder="1" min="1"
             value="{{ old('apheresis_start_number', 1) }}">
      <small class="form-text text-muted">Starting serial number when Independent Sequence is selected (Default: 1)</small>
      @error('apheresis_start_number') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <!-- Logo -->
 <!-- Logo -->
<div class="form-group col-md-4">
  <label>Logo</label>

  <input type="file"
         name="logo"
         class="form-control-file"
         accept="image/*"
         onchange="previewLogo(this)">

  @error('logo')
    <span class="text-danger">{{ $message }}</span>
  @enderror

  <!-- Preview -->
  <div class="mt-2">
    <img id="logoPreview"
         src="#"
         alt="Logo Preview"
         style="display:none; max-height:120px; border:1px solid #ddd; padding:5px;">
  </div>
</div>


    <!-- Submit -->
    <div class="col-md-12 text-right mt-3">
      <button type="submit" class="btn btn-primary">Register</button>
      <a href="{{ route('blood-banks.index', ['company' => $company]) }}" class="btn btn-dark">Back</a>
    </div>

  </div>
</form>


<script>
function togglePassword(fieldId, iconElement) {
  const input = document.getElementById(fieldId);
  const icon = iconElement.querySelector("i");
  
  if (input.type === "password") {
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>
<script>
function validateMobile(input) {
    // Remove all non-digits
    input.value = input.value.replace(/\D/g, '');

    // Limit to 10 digits MAX
    if (input.value.length > 10) {
        input.value = input.value.slice(0, 10);
    }
}
</script>

<script>
function previewLogo(input) {
    const preview = document.getElementById('logoPreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}
</script>



                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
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
