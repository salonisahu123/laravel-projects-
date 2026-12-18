<style>
    .fa{
       color: #fff;
    }
</style>
    @php
   use App\Helpers\PermissionHelper;
    $user = Auth::user();
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
    

    // ---------------------------
    // Permissions
    // ---------------------------
    $canViewAll = PermissionHelper::check('camp_duty_view_all') ||
                  strtolower($user->is_admin) === 'admin' ;

    $canViewBank = PermissionHelper::check('camp_duty_view_bank')||
                  strtolower($user->role_id) === 'admin';

    $canViewOwn = PermissionHelper::check('camp_duty_view_own');
    
      $canadd = PermissionHelper::check('camp_duty_add') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
       $canedit = PermissionHelper::check('camp_duty_edit') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
      $candelete = PermissionHelper::check('camp_duty_delete') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
    
    $canview = $canViewAll || $canViewBank || $canViewOwn ;
@endphp
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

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
                <h3 class="card-title">Camp Duty</h3>
                @if($canadd)
                <a href="{{route('camp.duty.create', ['company' => $company])}}" class="btn btn-danger">+ Camp Duty</a>
                @endif
            </div>
  @if($canview)
            <div class="table-responsive">
              <table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Camp Name</th>
            <th>Organiser Name</th>
            <th>Date</th>
             @if($canedit || $candelete)
            <th>Action</th>
            @endif
        </tr>
    </thead>
    <tbody>
        
        @forelse($campDuties as $key => $duty)
            <tr>
                <td>{{++$key}}</td>
                
                <td style="text-align:left;">
                    <a href="{{ route('camps.duty.show', [$company, $duty->id]) }}">
                        {{ $duty->camp_name }}
                    </a>
                </td>
                <td>{{ $duty->organiser_name ?: ($duty->camp_og_name ?? 'N/A') }}</td>
                <td>
                    @if(!empty($duty->camp_date))
                        {{ \Carbon\Carbon::parse($duty->camp_date)->format('d M Y') }}
                    @elseif(!empty($duty->created_at))
                        {{ \Carbon\Carbon::parse($duty->created_at)->format('d M Y') }}
                    @else
                        N/A
                    @endif
                </td>
                  @if($canedit || $candelete)
                <td>
              
   @if($canedit)
                    <!-- Edit -->
                    <a href="{{ route('camps.duty.edit', [$company, $duty->id]) }}">
                        <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Record">
                            <i class="fa fa-edit"></i>
                        </button>
                    </a>
                    @endif
 @if($candelete)
                    <!-- Delete -->
                    <form action="{{ route('camps.duty.destroy', [$company, $duty->id]) }}" method="POST"  class="delete-form" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Delete Record">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No Camp Duties found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

            </div>
            @endif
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
