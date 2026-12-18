<style>
    .fa{
       color: #fff;
    }
</style>
   @php
    use App\Helpers\PermissionHelper;

    // Current company
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

    // Permissions
    $canViewAll  = PermissionHelper::check('loan_master_view_all') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin';
    
    $canViewBank = PermissionHelper::check('loan_master_view_bank') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin';
    
    $canViewOwn  = PermissionHelper::check('loan_master_view_own') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin';

    $canAdd    = PermissionHelper::check('loan_master_add') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin';
    $canEdit   = PermissionHelper::check('loan_master_edit') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin';
    $canDelete = PermissionHelper::check('loan_master_delete') ||
    strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin';

    // If NO view permission → hide list completely
    $canView = $canViewAll || $canViewBank || $canViewOwn;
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
                <h4 class="card-title">Loan Master</h4>
                @if($canAdd)
    <a href="{{route('loan.loanDetailsCreate', ['company' => $company])}}" class="btn btn-danger">+ Add Loan</a>
@endif
                <!--<a href="{{route('loan.loanDetailsCreate', ['company' => $company])}}" class="btn btn-danger">+ Add Loan</a>-->
            </div>
@if($canView)
          <div class="table-responsive">
  <table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
      <tr>
          <th>S.No</th>
        <th>Loan Bank Name</th>
        <th>Loan Type</th>
        <th>Contact Name</th>
        <th>Contact Number</th>
        <th>SBTC Certified</th>
        @if($canEdit || $canDelete)
        <th>Action</th>
        @endif
      </tr>
    </thead>
    <tbody>
      @forelse ($loans as $key => $loan)
        <tr>
            <td>{{++$key}}</td>
          <td>
             <a href="{{ route('loan-master.show', ['company' => $company, 'id' => $loan->id]) }}"> 
              {{ $loan->loan_bank_name }}
              </a>
              </td>
          <td>{{ $loan->loan_type }}</td>
          <td>{{ $loan->contact_name ?? '-' }}</td>
          <td>{{ $loan->contact_number ?? '-' }}</td>
          <td>{{ $loan->sbtc_certified ?? '-' }}</td>
          @if($canEdit || $canDelete)
          <td>
            
 @if($canEdit)
            <a href="{{ route('loan-master.edit', ['company' => $company, 'id' => $loan->id]) }}">
              <button type="button" class="btn btn-sm btn-primary" title="Edit Record">
                <i class="fa fa-edit"></i>
              </button>
            </a>
            @endif
 @if($canDelete)
            <form action="{{ route('loan-master.destroy', ['company' => $company, 'id' => $loan->id]) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm" style="background-color:#299ebd" title="Delete Record" onclick="return confirm('Are you sure you want to delete this record?')">
                <i class="fa fa-trash"></i>
              </button>
            </form>
            @endif
          </td>
          @endif
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted">No Loan Bank Records Found</td>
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
