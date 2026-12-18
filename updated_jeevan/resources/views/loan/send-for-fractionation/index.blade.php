<style>
    .fa{
       color: #fff;
    }
</style>
  @php
use App\Helpers\PermissionHelper;

$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));

// VIEW Perms
$canViewAll  = PermissionHelper::check('send_fraction_view_all') ||
               strtolower(Auth::user()->is_admin) === 'admin';

$canViewBank = PermissionHelper::check('send_fraction_view_bank') ||
               strtolower(Auth::user()->role_id) === 'admin';

$canViewOwn  = PermissionHelper::check('send_fraction_view_own');

// ACTION Perms
$canAdd    = PermissionHelper::check('send_fraction_add') ||
             strtolower(Auth::user()->is_admin) === 'admin' ||
             strtolower(Auth::user()->role_id) === 'admin';

$canEdit   = PermissionHelper::check('send_fraction_edit') ||
             strtolower(Auth::user()->is_admin) === 'admin' ||
             strtolower(Auth::user()->role_id) === 'admin';

$canDelete = PermissionHelper::check('send_fraction_delete') ||
             strtolower(Auth::user()->is_admin) === 'admin' ||
             strtolower(Auth::user()->role_id) === 'admin';

// Can see table?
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
                <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Send for Fractionation</h3>
                @if($canAdd)
    <a href="{{ route('sendForFractionation.sendForFractionationCreate', ['company' => $company]) }}"
       class="btn btn-danger">+ Add Loan</a>
@endif
                <!--<a href="{{route('sendForFractionation.sendForFractionationCreate', ['company' => $company])}}" class="btn btn-danger">+ Add Loan</a>-->
            </div>

@if($canView)
            <div class="table-responsive">
                <table id="zero_config" class="table table-striped table-bordered no-wrap">
                    <thead>
                        <tr>
                            <th> Name</th>
                            <th>Request Type</th>
                            <th>Unique Number</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Yogesh</td>
                            <td>Sickel</td>
                            <td>PVBC-77665543</td>
                            <td>Male</td>
                            <td>03-03-1997</td>
                                                      <!-- Table cell with action buttons -->
                            <td>
                              <a href="{{url('view-loans')}}"><button type="button" class="btn btn-sm" style="background-color:#e74d36" data-toggle="tooltip" data-placement="top" title="View Record">
                                <i class="fa fa-eye"></i>
                              </button></a>
                            @if($canEdit)
                              <a href="{{url('edit-loans')}}"><button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Record">
                                <i class="fa fa-edit"></i>
                              </button></a>
                            @endif
                             @if($canDelete)
                              <button type="button" class="btn btn-sm" data-toggle="tooltip" style="background-color:#299ebd" data-placement="top" title="Delete Record">
                                <i class="fa fa-trash"></i>
                              </button>
                              @endif
                            </td>


                        </tr>
                        <tr>
                            <td>Yogesh</td>
                            <td>Sickel</td>
                            <td>PVBC-77665543</td>
                            <td>Male</td>
                            <td>03-03-1997</td>
                                     <!-- Table cell with action buttons -->
                            <td>
                              <a href="{{url('view-loans')}}"><button type="button" class="btn btn-sm" style="background-color:#e74d36" data-toggle="tooltip" data-placement="top" title="View Record">
                                <i class="fa fa-eye"></i>
                              </button></a>
                            
                              @if($canEdit)
                              <a href="{{url('edit-loans')}}"><button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Record">
                                <i class="fa fa-edit"></i>
                              </button></a>
                            @endif
                             @if($canDelete)
                              <button type="button" class="btn btn-sm" data-toggle="tooltip" style="background-color:#299ebd" data-placement="top" title="Delete Record">
                                <i class="fa fa-trash"></i>
                              </button>
                              @endif
                            </td>


                        </tr>
                        <tr>
                             <td>Yogesh</td>
                            <td>Sickel</td>
                            <td>PVBC-77665543</td>
                            <td>Male</td>
                            <td>03-03-1997</td>
                        <!-- Table cell with action buttons -->
                              <td>
                              <a href="{{url('view-loans')}}"><button type="button" class="btn btn-sm" style="background-color:#e74d36" data-toggle="tooltip" data-placement="top" title="View Record">
                                <i class="fa fa-eye"></i>
                              </button></a>
                            
                               @if($canEdit)
                              <a href="{{url('edit-loans')}}"><button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Record">
                                <i class="fa fa-edit"></i>
                              </button></a>
                            @endif
                             @if($canDelete)
                              <button type="button" class="btn btn-sm" data-toggle="tooltip" style="background-color:#299ebd" data-placement="top" title="Delete Record">
                                <i class="fa fa-trash"></i>
                              </button>
                              @endif
                            </td>


                        </tr>
                        <tr>
                              <td>Yogesh</td>
                            <td>Sickel</td>
                            <td>PVBC-77665543</td>
                            <td>Male</td>
                            <td>03-03-1997</td>
                                  <td>
                              <a href="{{url('view-loans')}}"><button type="button" class="btn btn-sm" style="background-color:#e74d36" data-toggle="tooltip" data-placement="top" title="View Record">
                                <i class="fa fa-eye"></i>
                              </button></a>
                            
                               @if($canEdit)
                              <a href="{{url('edit-loans')}}"><button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Record">
                                <i class="fa fa-edit"></i>
                              </button></a>
                            @endif
                             @if($canDelete)
                              <button type="button" class="btn btn-sm" data-toggle="tooltip" style="background-color:#299ebd" data-placement="top" title="Delete Record">
                                <i class="fa fa-trash"></i>
                              </button>
                              @endif
                            </td>

                        </tr>
                        <tr>
                            <td>Yogesh</td>
                            <td>Sickel</td>
                            <td>PVBC-77665543</td>
                            <td>Male</td>
                            <td>03-03-1997</td>
                                <!-- Table cell with action buttons -->
                                      <td>
                              <a href="{{url('view-loans')}}"><button type="button" class="btn btn-sm" style="background-color:#e74d36" data-toggle="tooltip" data-placement="top" title="View Record">
                                <i class="fa fa-eye"></i>
                              </button></a>
                            
                               @if($canEdit)
                              <a href="{{url('edit-loans')}}"><button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Record">
                                <i class="fa fa-edit"></i>
                              </button></a>
                            @endif
                             @if($canDelete)
                              <button type="button" class="btn btn-sm" data-toggle="tooltip" style="background-color:#299ebd" data-placement="top" title="Delete Record">
                                <i class="fa fa-trash"></i>
                              </button>
                              @endif
                            </td>


                        </tr>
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
