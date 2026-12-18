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
    $canViewAll = PermissionHelper::check('component_view_all') ||
                  strtolower($user->is_admin) === 'admin' ;

    $canViewBank = PermissionHelper::check('component_view_bank')||
                  strtolower($user->is_admin) === 'admin';

    $canViewOwn = PermissionHelper::check('component_view_own') ||
                  strtolower($user->is_admin) === 'blood_bank';
    
      $canadd = PermissionHelper::check('component_add')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->is_admin) === 'blood_bank';
      
      $candedit = PermissionHelper::check('component_edit')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->is_admin) === 'blood_bank';
      
      $candelete = PermissionHelper::check('component_delete')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->is_admin) === 'blood_bank';
    
    $canview = $canViewAll || $canViewBank || $canViewOwn;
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
                <h4 class="card-title">Component and Testing Price</h4>
                @if($canadd)
                <a href="{{ route('pricing.createPricing', ['company' => $company]) }}" class="btn btn-danger">+ Component and Testing Price</a>
                @endif
            </div>
@if($canview)
            <div class="table-responsive">
          <table id="zero_config" class="table table-striped table-bordered no-wrap">
  <thead>
    <tr>
      <th>S.No</th>
      <th>Blood Bank Name</th>
      <th>Name</th>
      <th>Pricing</th>
      <th>Type</th>
      @if($candedit || $candelete)
      <th>Action</th>
      @endif
    </tr>
  </thead>

  <tbody>
    @foreach($bloodBanksPricing as $index => $price)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>
             <a href="{{ route('pricing.showPricing', ['company' => $company, 'id' => $price->id]) }}"> 
          {{ $price->blood_bank_name }}
           </a>
          </td>
      <td>{{ $price->name }}</td>
      <td>{{ number_format($price->price, 2) }}</td>
      <td>{{ $price->type }}</td>
   @if($candedit || $candelete)
      <td>
    
        <!-- Edit -->
        <a href="{{ route('pricing.editPricing', ['company' => $company, 'id' => $price->id]) }}">
          <button type="button" class="btn btn-sm btn-primary" title="Edit Record">
            <i class="fa fa-edit"></i>
          </button>
        </a>

        <!-- Delete -->
        <form action="{{ route('pricing.destroyPricing', ['company' => $company, 'id' => $price->id]) }}" method="POST" style="display:inline-block;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger" title="Delete Record" onclick="return confirm('Are you sure?')">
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
