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

</style>

   @php
   use App\Helpers\PermissionHelper;
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
    

    // ---------------------------
    // Permissions
    // ---------------------------
    $canViewAll = PermissionHelper::check('blood_bank_m_view_all') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';

    $canViewBank = PermissionHelper::check('blood_bank_m_view_bank');

    $canViewOwn = PermissionHelper::check('blood_bank_m_view_own');
    
      $canadd = PermissionHelper::check('blood_bank_m_add')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
            $candedit = PermissionHelper::check('blood_bank_m_edit')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
      $candelete = PermissionHelper::check('blood_bank_m_delete')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
    
    $canview = $canViewAll || $canViewBank || $canViewOwn ;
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
                <h4 class="card-title">Blood Bank Registration</h4>
                   @if($canadd)
                <a href="{{route('blood-banks.create', ['company' => $company])}}" class="btn btn-danger">+ Create Blood Bank</a>
                @endif
            </div>

            <div class="table-responsive">
              <table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No.</th>
            <th>Blood Bank Name</th>
            <th>Authorized Name</th>
            <th>Licence No</th>
            <th>Licence Expiry Date</th>
            <th>Reg Date & Time</th>
               @if($candedit || $candelete )
            <th>Action</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse($bloodBanks as $key => $bank)
            <tr>
                <td>{{ $key + 1 }}</td>
                
                <td  style="text-align:left;">
                     <a href="{{ route('blood-banks.show', ['company' => $company, 'blood_bank' => $bank->id]) }}">
                    {{ $bank->name ?? 'N/A' }}
                   </a>
                </td>
                <td  style="text-align:left;">{{ $bank->authorize_person ?? 'N/A' }}</td>
                <td  style="text-align:left;">{{ $bank->licence_no ?? 'N/A' }}</td>
                <td>{{ $bank->licence_expiry ?? 'N/A' }}</td>
                <td>{{ $bank->created_at }}</td>
                   @if($candedit || $candelete )
            <td>
  @if($candedit  )
    <a href="{{ route('blood-banks.edit', ['company' => $company, 'blood_bank' => $bank->id]) }}">
        <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
            <i class="fa fa-edit"></i>
        </button>
    </a>
    @endif
      @if($candelete )
     <form action="{{ route('bloodbank.cleanup',$company) }}"
      method="POST"
      class="cleanup-form"
      style="display:inline-block;">

    @csrf
    @method('DELETE')

    {{-- REQUIRED FOR CLEANUP --}}
    <input type="hidden" name="blood_bank_id" value="{{ $bank->id }}">
    <input type="hidden" name="blood_bank_name" value="{{ $bank->blood_bank_name }}">

 <button type="submit"
        class="btn btn-sm btn-danger"
        data-toggle="tooltip"
        title="Manage Blood Bank Data">
    <i class="fa fa-trash"></i>
</button>
</form>


    <form action="{{ route('blood-banks.destroy', ['company' => $company, 'blood_bank' => $bank->id]) }}" 
          method="POST" class="delete-form" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    @endif
</td>
@endif
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No records found</td>
            </tr>
        @endforelse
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
<script>
    // Unified Data Management (Clear Data vs Permanent Delete)
    document.querySelectorAll('.cleanup-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // stop immediate submit

            Swal.fire({
                title: 'Manage Blood Bank Data',
                html: `What would you like to do with this Blood Bank?<br><br>
                       <b style="color:#ffc107;">Clear Data Only:</b> Removes donors, patients, stocks, tests, etc., but KEEPS roles, permissions, and staff users.<br><br>
                       <b style="color:#d33;">Permanent Delete:</b> Completely deletes everything including the Blood Bank and all staff/settings.`,
                icon: 'warning',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                denyButtonColor: '#d33',
                confirmButtonText: 'Clear Data Only',
                denyButtonText: 'Permanent Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // CLEAR DATA ONLY -> submit cleanup form
                    form.submit();
                } else if (result.isDenied) {
                    // PERMANENT DELETE -> submit hidden delete form
                    let deleteForm = form.nextElementSibling;
                    if(deleteForm && deleteForm.classList.contains('delete-form')) {
                        deleteForm.submit();
                    }
                }
            });
        });
    });
</script>

</body>
