<style>
    .fa{
       color: #fff;
    }

</style>
   @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
 $user = Auth::user();
use App\Helpers\PermissionHelper;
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
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title">Staff Management</h4>
                @if(PermissionHelper::check('blood_bank_staff_add')  ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
    <a href="{{route('staff.create', ['company' => $company])}}" class="btn btn-danger">
        + Create Blood Bank Staff
    </a>
@endif

                <!--<a href="{{route('staff.create', ['company' => $company])}}" class="btn btn-danger">+ Create Blood Bank Staff</a>-->
            </div>

            <div class="table-responsive">
              <table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Mobile No</th>
            <th>Role</th>
            <th>Reg Date & Time</th>
            @if(
    PermissionHelper::check('blood_bank_staff_edit_all') ||
    PermissionHelper::check('blood_bank_staff_edit_bank') ||PermissionHelper::check('blood_bank_staff_delete')||
    (PermissionHelper::check('blood_bank_staff_edit_own') && $staff->id == Auth::id())
 ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
            <th>Action</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($staffs as $key => $staff)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td style="text-align:left;">
                <a href="{{ route('staff.show', ['company' => $company, 'staff' => $staff->id]) }}"> 
                {{ $staff->prefix }} {{ $staff->name }}
                </a>
                </td>
            <td style="text-align:left;">{{ $staff->email }}</td>
            <td>{{ $staff->mobile }}</td>
            <?php 
            $role_name=DB::table('roles')->where('id',$staff->role_id)->first();
            ?>
            <td>{{ $role_name->role_name ??'' }}</td>
            <td>{{ $staff->created_at }}</td>
             @if(
    PermissionHelper::check('blood_bank_staff_edit_all') ||
    PermissionHelper::check('blood_bank_staff_edit_bank') ||PermissionHelper::check('blood_bank_staff_delete')||
    (PermissionHelper::check('blood_bank_staff_edit_own') && $staff->id == Auth::id())
 ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
<td>

@if(
    PermissionHelper::check('blood_bank_staff_edit_all') ||
    PermissionHelper::check('blood_bank_staff_edit_bank') ||
    (PermissionHelper::check('blood_bank_staff_edit_own') && $staff->id == Auth::id())
 ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
    <a href="{{ route('staff.edit', ['company' => $company, 'staff' => $staff->id]) }}" 
       class="btn btn-sm btn-primary">
        <i class="fa fa-edit"></i>
    </a>
@endif

<!--<a href="{{ route('staff.edit', ['company' => $company, 'staff' => $staff->id]) }}" class="btn btn-sm btn-primary">-->
<!--    <i class="fa fa-edit"></i>-->
<!--</a>-->

<!--<form action="{{ route('staff.destroy', ['company' => $company, 'staff' => $staff->id]) }}" method="POST" class="delete-form" style="display:inline-block;">-->
<!--    @csrf-->
<!--    @method('DELETE')-->
<!--    <button type="submit" class="btn btn-sm btn-danger">-->
<!--        <i class="fa fa-trash"></i>-->
<!--    </button>-->
<!--</form>-->
@if(PermissionHelper::check('blood_bank_staff_delete') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin')
    <form action="{{ route('staff.destroy', ['company' => $company, 'staff' => $staff->id]) }}" 
          method="POST" 
          class="delete-form" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">
            <i class="fa fa-trash"></i>
        </button>
    </form>
@endif

</td>
@endif

        </tr>
        @endforeach
    </tbody>
</table>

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
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        confirmButtonColor: '#3085d6',
    });
</script>
@endif
<script>
    // Select all delete forms
    document.querySelectorAll('.delete-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // prevent default form submit

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // submit the form if confirmed
                }
            });
        });
    });
</script>
</body>
