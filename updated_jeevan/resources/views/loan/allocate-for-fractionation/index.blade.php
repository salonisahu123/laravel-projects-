<style>
    .fa{
       color: #fff;
    }
</style>
  @php
use App\Helpers\PermissionHelper;

$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

// VIEW PERMISSIONS
$canViewAll  = PermissionHelper::check('allocate_fraction_view_all') ||
               strtolower(Auth::user()->is_admin) === 'admin' ||
               strtolower(Auth::user()->role_id) === 'admin';

$canViewBank = PermissionHelper::check('allocate_fraction_view_bank');

$canViewOwn  = PermissionHelper::check('allocate_fraction_view_own');

// ACTION PERMISSIONS
$canAdd    = PermissionHelper::check('allocate_fraction_add') ||
             strtolower(Auth::user()->is_admin) === 'admin' ||
             strtolower(Auth::user()->role_id) === 'admin';

$canEdit   = PermissionHelper::check('allocate_fraction_edit') ||
             strtolower(Auth::user()->is_admin) === 'admin' ||
             strtolower(Auth::user()->role_id) === 'admin';

$canDelete = PermissionHelper::check('allocate_fraction_delete') ||
             strtolower(Auth::user()->is_admin) === 'admin' ||
             strtolower(Auth::user()->role_id) === 'admin';

// Can user VIEW the table at all?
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
                <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Allocate for Fractionation</h3>
                <!--<a href="{{route('allocateForFractionation.allocateForFractionationCreate', ['company' => $company])}}" class="btn btn-danger">+ Allocate for Fractionation</a>-->
                @if($canAdd)
    <a href="{{ route('allocateForFractionation.allocateForFractionationCreate', ['company' => $company]) }}"
       class="btn btn-danger">+ Allocate for Fractionation</a>
@endif

            </div>
@if($canView)
  <div class="table-responsive">
    <table id="zero_config" class="table table-striped table-bordered no-wrap">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Onward For</th>
                <th>Bag Count</th>
                <th>Date Time</th>
                 @if($canEdit || $canDelete)
                <th>Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($allocateForFractionations as $key => $loan)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>
                    <a href="{{ route('allocateForFractionation.show', ['company' => $company, 'id' => $loan->id]) }}">

                    {{ $loan->loan_bank_name ?? 'N/A' }}
                    </a>
                    </td>
                <td>{{ $loan->bag_count }}</td>
                <td>{{ \Carbon\Carbon::parse($loan->date_time)->format('d-m-Y h:i A') }}</td>
                 @if($canEdit || $canDelete)
                <td>
 @if($canEdit)
                        <a href="{{ route('allocateForFractionation.allocateForFractionationEdit', ['company' => $company, 'id' => $loan->id]) }}">
                            <button type="button" class="btn btn-sm btn-primary" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>
                        </a>
                    @endif

                    {{-- DELETE BUTTON --}}
                    @if($canDelete)
                        <form action="{{ route('allocateForFractionation.destroy', ['company' => $company, 'id' => $loan->id]) }}"
                              method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm" style="background-color:#299ebd"
                                title="Delete Record"
                                onclick="return confirm('Are you sure you want to delete this record?')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    @endif

                    {{-- If no actions allowed --}}
                   
                        <span class="text-muted">No Actions</span>
       

<!--                   <a href="{{ route('allocateForFractionation.allocateForFractionationEdit', ['company' => $company, 'id' => $loan->id]) }}">-->
<!--                            <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">-->
<!--                                <i class="fa fa-edit"></i>-->
<!--                            </button>-->
<!--                        </a>-->
<!--<form action="{{ route('allocateForFractionation.destroy', ['company' => $company, 'id' => $loan->id]) }}" method="POST" style="display:inline-block;">-->
<!--    @csrf-->
<!--    @method('DELETE')-->
<!--    <button type="submit" class="btn btn-sm" data-toggle="tooltip" style="background-color:#299ebd" data-placement="top" title="Delete Record" onclick="return confirm('Are you sure you want to delete this record?')">-->
<!--        <i class="fa fa-trash"></i>-->
<!--    </button>-->
<!--</form>-->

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
