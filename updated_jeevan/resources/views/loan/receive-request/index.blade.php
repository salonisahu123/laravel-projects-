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
    $canViewAll = PermissionHelper::check('received_outward_view_all') ||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';

    $canViewBank = PermissionHelper::check('received_outward_view_bank');

    $canViewOwn = PermissionHelper::check('received_outward_view_own');
    
      $canadd = PermissionHelper::check('received_outward_add');
      
      
      
      $candelete = PermissionHelper::check('received_outward_delete');
    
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
                <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Received Request Outward</h3>
                @if($canadd)
                <a href="{{route('receiveRequest.receiveRequestCreate', ['company' => $company])}}" class="btn btn-danger">+ Received Request Outward</a>
                @endif
            </div>
@if($canview)
            <div class="table-responsive">
<table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No.</th>
            <th>Bank Name</th>
            <th>Priority</th>
            <th>Request To</th>
            <th>Request By</th>
            <th>Request Date</th>
             @if($candelete)
            <th>Action</th>
            @endif
        </tr>
    </thead>

    <tbody>
        @foreach ($requests as $key => $request)
            <tr>
                 <td>{{ ++$key }}</td>
                <td>
                     <a href="{{ route('receiveRequest.receiveRequestShow', ['company' => $company, 'id' => $request->id]) }}">
                    {{ $request->loan_bank }}
                    </a>
                    </td>
                <td>{{ $request->bag_stock ?? 'N/A' }}</td>
                <td>{{ $request->request_to }}</td>
                <td>{{ $request->request_by }}</td>
                <td>{{ \Carbon\Carbon::parse($request->request_date)->format('d-m-Y') }}</td>
  @if($candelete)
                <td>
            

<form action="{{ route('receiveRequest.destroy', ['company' => $company, 'id' => $request->id]) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger"
        onclick="return confirm('Are you sure you want to delete this record?')"
        data-toggle="tooltip" title="Delete Record">
        <i class="fa fa-trash"></i>
    </button>
</form>
                </td>
                @endif
            </tr>
        @endforeach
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

