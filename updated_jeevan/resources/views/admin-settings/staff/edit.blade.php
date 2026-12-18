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
                                <h4 class="card-title">Edit Staff</h4>
      <form action="{{ route('staff.update',['staff' =>$staff->id, 'company' => $company] ) }}" method="POST" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  <div class="row">
    <!-- Prefix -->
    <div class="form-group col-md-4">
      <label>Prefix <span class="text-danger">*</span></label>
      <select name="prefix" class="form-control" required>
        <option value="">-- Select --</option>
        <option value="Mr." {{ $staff->prefix == 'Mr.' ? 'selected' : '' }}>Mr.</option>
        <option value="Mrs." {{ $staff->prefix == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
        <option value="Ms." {{ $staff->prefix == 'Ms.' ? 'selected' : '' }}>Ms.</option>
      </select>
      @error('prefix')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    <!-- First Name -->
    <div class="form-group col-md-4">
      <label>First Name <span class="text-danger">*</span></label>
      <input type="text" name="first_name" class="form-control" placeholder="Enter First Name" value="{{ explode(' ', $staff->name)[0] ?? '' }}" required>
      @error('first_name')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    <!-- Middle Name -->
    <div class="form-group col-md-4">
      <label>Middle Name</label>
      <input type="text" name="middle_name" class="form-control" placeholder="Enter Middle Name" value="{{ explode(' ', $staff->name)[1] ?? '' }}">
      @error('middle_name')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>
  
    <!-- Last Name -->
    <div class="form-group col-md-4">
      <label>Last Name <span class="text-danger">*</span></label>
      <input type="text" name="last_name" class="form-control" placeholder="Enter Last Name" value="{{ explode(' ', $staff->name)[2] ?? '' }}" required>
      @error('last_name')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    <!-- Mobile Number -->
    <div class="form-group col-md-4">
      <label>Mobile Number <span class="text-danger">*</span></label>
       <input type="text"
       name="mobile"
       class="form-control"
       placeholder="Enter Mobile Number"
       value="{{ $staff->mobile ?? '' }}"
       onkeyup="limitMobile(this)"
       required>
      <!--<input type="text" name="mobile" class="form-control" placeholder="Enter Mobile Number" value="{{ $staff->mobile ?? '' }}" required>-->
      @error('mobile')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    <!-- Email -->
    <div class="form-group col-md-4">
      <label>Email <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control" placeholder="Enter Email" value="{{ $staff->email ?? '' }}" required>
      @error('email')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    <!-- Password -->
    <div class="form-group col-md-4">
      <label>Password (Leave blank to keep current)</label>
      <div class="input-group">
        <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password">
        <span class="input-group-text" onclick="togglePassword('password', this)">
          <i class="fa fa-eye"></i>
        </span>
      </div>
      @error('password')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    <!-- Confirm Password -->
    <div class="form-group col-md-4">
      <label>Confirm Password</label>
      <div class="input-group">
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm Password">
        <span class="input-group-text" onclick="togglePassword('password_confirmation', this)">
          <i class="fa fa-eye"></i>
        </span>
      </div>
    </div>

    <!-- Role -->
    <!--<div class="form-group col-md-4">-->
    <!--  <label>Role <span class="text-danger">*</span></label>-->
    <!--  <select name="role" class="form-control" required>-->
    <!--    <option value="">-- Select Role --</option>-->
    <!--    <option value="Admin" {{ $staff->role_id == 'Admin' ? 'selected' : '' }}>Admin</option>-->
    <!--    <option value="Staff" {{ $staff->role_id == 'Staff' ? 'selected' : '' }}>Staff</option>-->
    <!--    <option value="Manager" {{ $staff->role_id == 'Manager' ? 'selected' : '' }}>Manager</option>-->
    <!--    <option value="Technician" {{ $staff->role_id == 'Technician' ? 'selected' : '' }}>Technician</option>-->
    <!--  </select>-->
    <!--  @error('role')-->
    <!--    <span class="text-danger">{{ $message }}</span>-->
    <!--  @enderror-->
    <!--</div>-->
    
    <div class="form-group col-md-4">
    <label>Role <span class="text-danger">*</span></label>

    <select name="role" class="form-control" required>
        <option value="">-- Select Role --</option>

        @foreach($roles as $role)
            <option value="{{ $role->id }}"
                {{ $staff->role_id == $role->id ? 'selected' : '' }}>
                
                {{ $role->role_name }}
                @if($role->user)
                    ({{ $role->user->blood_bank_name }})
                @endif

            </option>
        @endforeach
    </select>

    @error('role_id')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


    <!-- Profile Picture -->
    <div class="form-group col-md-4">
      <label>Profile Picture</label>
      <input type="file" name="profile_pic" class="form-control-file" accept="image/*">
      @if($staff->profile_pic)
        <img src="{{ asset('storage/' . $staff->logo) }}" alt="Profile Picture" width="80" class="mt-2">
      @endif
      @error('profile_pic')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    <div class="col-md-12 text-right mt-3">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="{{ route('staff.index',['company' => $company] ) }}" class="btn btn-dark">Back</a>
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
function limitMobile(input) {
    // Remove non-numeric characters
    input.value = input.value.replace(/[^0-9]/g, '');

    // Stop after 10 digits
    if (input.value.length > 10) {
        input.value = input.value.slice(0, 10);
    }
}
</script>

</body>
