<style>
    .fa{
       color: #fff;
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

    .section-title {
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 18px;
    }

    .form-box {
        background: #ffffff;
        border: 1px solid #e9ecef;
        padding: 20px;
        border-radius: 10px;
    }

    .form-control,
    .form-select {
        height: 45px;
        width: 100%;
        border-radius: 4px !important;
        border: 1px solid #c9cdd2;
        font-size: 14px;
    }

    .btn-primary {
        padding: 8px 24px;
        font-size: 15px;
        border-radius: 30px;
    }

    .table thead th {
        background-color: #5dd3e2;
        color: #000;
        text-align: center;
        font-weight: 600;
    }

    .table tbody td {
        text-align: center;
        font-size: 14px;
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
  @php
   use App\Helpers\PermissionHelper;
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
    

    // ---------------------------
    // Permissions
    // ---------------------------
    $canViewAll = PermissionHelper::check('role_permission_view_all') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';

    $canViewBank = PermissionHelper::check('role_permission_view_bank');

    $canViewOwn = PermissionHelper::check('role_permission_view_own');
    
      $canadd = PermissionHelper::check('role_permission_add')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
            $canedit = PermissionHelper::check('role_permission_edit')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
      $candelete = PermissionHelper::check('role_permission_delete')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
    
    $canview = $canViewAll || $canViewBank || $canViewOwn ;
@endphp

        
<div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-4">Roles Management</h4>
                             </div>

                            <div class="row">

                                <!-- ================= LEFT FORM ================= -->
                                     @if($canadd)
                                <div class="col-md-5">

                                    <h5 class="section-title">
                                        {{ isset($roleToEdit) ? 'Edit Role' : 'Create Role' }}
                                    </h5>

                                    <div class="form-box">

                                        <form action="{{ isset($roleToEdit)
        ? route('roles.update', ['company' => $company, 'role' => $roleToEdit->id])
        : route('roles.store', ['company' => $company]) }}"
      method="POST">


                                            @csrf
                                            @if(isset($roleToEdit))
                                                @method('PUT')
                                            @endif

                                            {{-- ROLE NAME --}}
                                            <label class="fw-bold mb-1">Role Name</label>
                                            <input type="text" name="role_name" class="form-control mb-3"
                                                   required placeholder="Enter Role Name"
                                                   value="{{ old('role_name', $roleToEdit->role_name ?? '') }}">

                                            {{-- USER SELECT --}}
                                            <label class="fw-bold mb-1">Assign User</label>
                                            <select name="user_id" class="form-select mb-3" required>
                                                <option value="">Select Blood Bank</option>

                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}"
                                                        {{ old('user_id', optional($roleToEdit)->user_id) == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <div class="mt-3">
                                                <button type="submit" class="btn btn-primary">
                                                    {{ isset($roleToEdit) ? 'Update Role' : 'Save Role' }}
                                                </button>

                                                @if(isset($roleToEdit))
                                                    <a href="{{ route('roles.index', ['company' => $company]) }}"
                                                       class="btn btn-secondary"
                                                       style="border-radius:30px;margin-left:8px;">
                                                        Cancel
                                                    </a>
                                                @endif
                                            </div>

                                        </form>

                                    </div>
                                </div>
@endif

                                <!-- ================= RIGHT TABLE ================= -->
                                     @if($canview)
                                <div class="col-md-7">

                                    <h5 class="section-title">Existing Roles</h5>

                                    <div class="table-responsive">

                                        <table class="table table-bordered table-hover" id="rolesTable">
                                            <thead>
                                                <tr>
                                                    <th>S.No.</th>
                                                    <th>Role Name</th>
                                                    <th>Assigned User</th>
                                                      @if($canedit || $candelete)
                                                    <th>Action</th>
                                                    @endif
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @forelse($roles as $index => $role)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>

                                                        <td>{{ $role->role_name }}</td>

                                                        <td>{{ optional($role->user)->name ?? 'N/A' }}</td>
 @if($canedit || $candelete)
                                                        <td>
                                                             @if($canedit)
                                                           <a href="{{ route('roles.edit', ['company' => $company, 'role' => $role->id]) }}"

                                                               class="btn btn-sm btn-primary">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            @endif
@if($candelete)
                                                            <form action="{{ route('roles.destroy', ['company' => $company, 'role' => $role->id]) }}"
                                                                  method="POST" class="d-inline delete-form">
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

                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center text-muted">No Roles Found</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>

                                    </div>

                                </div> <!-- end col -->
@endif
                            </div> <!-- row -->

                        </div>
                    </div>

                </div>
            </div>

        </div>

        <x-footer />
    </div>

</div>


{{-- ======================= Scripts ======================= --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('#rolesTable').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true
        });
    });

    // Delete Confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: "Are you sure?",
                text: "This role will be permanently deleted!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it",
                cancelButtonText: "Cancel"
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: "{{ session('success') }}",
        confirmButtonColor: '#3085d6',
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Cannot Delete Role',
        text: "{{ session('error') }}",
        confirmButtonColor: '#d33',
    });
</script>
@endif

</body>
  