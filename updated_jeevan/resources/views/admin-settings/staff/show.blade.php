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
                                <h4 class="card-title">View Staff</h4>
                                <div class="card-body">
    <div class="row">
        <!-- Prefix -->
        <div class="form-group col-md-4">
            <label>Prefix</label>
            <input type="text" class="form-control" value="{{ $staff->prefix }}" readonly>
        </div>

        <!-- First Name -->
        <div class="form-group col-md-4">
            <label>First Name</label>
            <input type="text" class="form-control" value="{{ explode(' ', $staff->name)[0] ?? '' }}" readonly>
        </div>

        <!-- Middle Name -->
        <div class="form-group col-md-4">
            <label>Middle Name</label>
            <input type="text" class="form-control" value="{{ explode(' ', $staff->name)[1] ?? '' }}" readonly>
        </div>
  
        <!-- Last Name -->
        <div class="form-group col-md-4">
            <label>Last Name</label>
            <input type="text" class="form-control" value="{{ explode(' ', $staff->name)[2] ?? '' }}" readonly>
        </div>

        <!-- Mobile Number -->
        <div class="form-group col-md-4">
            <label>Mobile Number</label>
            <input type="text" class="form-control" value="{{ $staff->mobile }}" readonly>
        </div>

        <!-- Email -->
        <div class="form-group col-md-4">
            <label>Email</label>
            <input type="email" class="form-control" value="{{ $staff->email }}" readonly>
        </div>

        <!-- Role -->
        <div class="form-group col-md-4">
            <label>Role</label>
             <?php 
            $role_name=DB::table('roles')->where('id',$staff->role_id)->first();
            ?>
            <input type="text" class="form-control" value="{{ $role_name->role_name }}" readonly>
        </div>

        <!-- Profile Picture -->
        <div class="form-group col-md-4">
            <label>Profile Picture</label>
            @if($staff->profile_pic)
                <div>
                    <img src="{{ asset('storage/' . $staff->logo) }}" alt="Profile Picture" style="width:100px; height:auto;">
                </div>
            @else
                <p>No profile picture uploaded.</p>
            @endif
        </div>

        <div class="col-md-12 text-right">
            <a href="{{ route('staff.index',$company) }}" class="btn btn-dark">Back</a>
        </div>
    </div>
</div>

            
<script>
  function togglePassword(fieldId) {
    const input = document.getElementById(fieldId);
    if (input.type === "password") {
      input.type = "text";
    } else {
      input.type = "password";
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

</body>
