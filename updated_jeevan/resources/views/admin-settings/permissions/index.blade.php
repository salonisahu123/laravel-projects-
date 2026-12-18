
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

  @php
   use App\Helpers\PermissionHelper;
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
    

    // ---------------------------
    // Permissions
    // ---------------------------
    $canViewAll = PermissionHelper::check('role_permission_view_all') ||
                  strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('role_permission_view_bank') ||
                  strtolower($user->role_id) === 'admin';

    $canViewOwn = PermissionHelper::check('role_permission_view_own');
    
      $canadd = PermissionHelper::check('role_permission_add')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
            $candedit = PermissionHelper::check('role_permission_edit')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
      $candelete = PermissionHelper::check('role_permission_delete')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
    
    $canview = $canViewAll || $canViewBank || $canViewOwn ;
@endphp



                            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-body">

                            {{-- PAGE HEADER --}}
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="card-title" style="font-weight:600; font-size:1.2rem;">Permission Management</h3>

                                {{-- ADD BUTTON --}}
                              
                                    <a href="{{ route('permissions.create', ['company' => $company]) }}" class="btn btn-danger">
                                        + Add Permission
                                    </a>
                              
                            </div>

                            {{-- TABLE --}}
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">

                                    <thead>
                                        <tr>
                                            <th>#</th>
                                           
                                            <th>Role</th>
                                            <th>User</th>
                                            <th>Blood Bank</th>
                                             <th>Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($permissions as $index => $permission)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>


                                                <td>{{ $permission->role->role_name ?? 'N/A' }}</td>
                                                <td>{{ $permission->user->name ?? 'N/A' }}</td>
                                                <td>{{ $permission->user->blood_bank_name ?? '-' }}</td>
                                                
                                                <td>

                                                    {{-- VIEW BUTTON --}}
                                                    @if(
                                                        PermissionHelper::check('role_permission_view_all') ||
                                                        PermissionHelper::check('role_permission_view_bank') ||
                                                        PermissionHelper::check('role_permission_view_own') ||
                                                        strtolower(Auth::user()->is_admin) === 'admin' ||
                                                        strtolower(Auth::user()->role_id) === 'admin'
                                                    )
                                                        <a href="{{ route('permissions.show', ['company' => $company, 'permission' => $permission->id]) }}"
                                                           class="btn btn-sm btn-success">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    @endif

                                                    {{-- EDIT BUTTON --}}
                                                    @if(
                                                        PermissionHelper::check('role_permission_edit') ||
                                                        PermissionHelper::check('role_permission_edit_all') ||
                                                        PermissionHelper::check('role_permission_edit_bank') ||
                                                        PermissionHelper::check('role_permission_edit_own') ||
                                                        strtolower(Auth::user()->is_admin) === 'admin' ||
                                                        strtolower(Auth::user()->role_id) === 'admin'
                                                    )
                                                        <a href="{{ route('permissions.edit', ['company' => $company, 'permission' => $permission->id]) }}"
                                                           class="btn btn-sm btn-info">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif

                                                    {{-- DELETE BUTTON --}}
                                                    @if(
                                                        PermissionHelper::check('role_permission_delete') ||
                                                        strtolower(Auth::user()->is_admin) === 'admin' ||
                                                        strtolower(Auth::user()->role_id) === 'admin'
                                                    )
                                                        <form method="POST"
                                                              action="{{ route('permissions.destroy', ['company' => $company, 'permission' => $permission->id]) }}"
                                                              class="delete-form"
                                                              style="display:inline-block;">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

       
            </div>
        <x-footer />
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: "Are you sure?",
            text: "This permission will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33"
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>

</body>

