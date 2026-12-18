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
    $canViewAll = PermissionHelper::check('camp_registration_view_all') ||
                  strtolower($user->is_admin) === 'admin';

    $canViewBank = PermissionHelper::check('camp_registration_view_bank') ||
                  strtolower($user->role_id) === 'admin';

    $canViewOwn = PermissionHelper::check('camp_registration_view_own');
    
      $canadd = PermissionHelper::check('camp_registration_add')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
       $canedit = PermissionHelper::check('camp_registration_edit')||
                  strtolower($user->is_admin) === 'admin' ||
                  strtolower($user->role_id) === 'admin';
      
      $candelete = PermissionHelper::check('camp_registration_delete')||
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
                <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Camp Registration</h3>
                @if($canadd)
                <div>
                    <a href="{{route('camp.barcode.generate', ['company' => $company])}}" class="btn btn-danger">+ Generate Barcodes</a>
                    <a href="{{route('coupons.index', ['company' => $company])}}" class="btn btn-danger">+ Bulk Coupon</a>
                    <a href="{{route('camp.registration', ['company' => $company])}}" class="btn btn-danger">+ Camp Registration</a>
                </div>
             
                @endif
            </div>
@if($canview)
         <div class="table-responsive">
    <table id="zero_config" class="table table-striped table-bordered no-wrap">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Camp Name</th>
                <th>Organizer Type</th>
                <th>Organizer Name</th>
                <th>State</th>
                <th>City</th>
                <th>Camp Date</th>
                <th>Unit Collected</th>
                  @if($canedit || $candelete)
                <th>Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($camps as $key => $camp)
            <tr>
                <td>{{++$key}}</td>
               
                <td style="text-align:left;">
                     <a href="{{ route('camps.show', [$company, $camp->id]) }}">
                    {{ $camp->camp_name ?? '' }}
                 </a>
                </td>
                 <td style="text-align:left;">
                    {{ $camp->organiser->type ?? '' }}
                 
                </td>
                <td style="text-align:left;">{{ $camp->organiser->name ?? '' }}</td>
                <td style="text-align:left;">{{ $camp->state }}</td>
                <td style="text-align:left;">{{ $camp->city }}</td>
                <td style="text-align:left;">
    {{ \Carbon\Carbon::parse($camp->camp_date)->format('d M Y') }}
</td>
                
                
                <td style="text-align:center;">
    <span class="unit-value-{{ $camp->id }}">
        {{ $camp->unit_collected ?? '' }}
    </span>

    @if(!$camp->unit_collected)
        <button class="btn btn-sm btn-success add-unit-btn" 
                data-id="{{ $camp->id }}">
            Add
        </button>

        <input type="number" class="form-control unit-input-{{ $camp->id }} d-none" 
               placeholder="Enter Units" style="width:120px; display:inline-block;">
               
        <button class="btn btn-sm btn-primary save-unit-btn d-none" 
                data-id="{{ $camp->id }}">
            Save
        </button>
    @endif
</td>
@if($canedit || $candelete)
               <td>

    <a href="{{ route('camps.edit', [$company, $camp->id]) }}">
        <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
            <i class="fa fa-edit"></i>
        </button>
    </a>

<form action="{{ route('camps.destroy', [$company, $camp->id]) }}" method="POST" class="delete-form" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger"  data-toggle="tooltip" title="Delete Record">
        <i class="fa fa-trash"></i>
    </button>
</form>

@if($camp->excelImports->count() > 0)

    @foreach($camp->excelImports as $file)

        <div style="font-size:13px; margin-bottom:4px;">
            <a href="{{ route('camp-donor.download', [$company, $file->id]) }}" 
               style="text-decoration:none;">

                <i class="fa fa-download text-primary"></i>
            </a>

            <span style="color:#888; margin-left:6px;">
                {{ $file->created_at->format('d M Y') }}
            </span>
        </div>

    @endforeach

@endif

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
    $(document).on("click", ".add-unit-btn", function () {
    let id = $(this).data("id");

    $(this).addClass("d-none"); 
    $(".unit-input-" + id).removeClass("d-none");
    $(".save-unit-btn[data-id='" + id + "']").removeClass("d-none");
});

$(document).on("click", ".save-unit-btn", function () {
    let id = $(this).data("id");
    let unit = $(".unit-input-" + id).val();

    if (unit === "" || unit <= 0) {
        alert("Please enter valid units");
        return;
    }

   $.ajax({
    url: "{{ route('camps.storeUnit', $company) }}",
    type: "POST",
    data: {
        id: id,
        unit: unit,
        _token: "{{ csrf_token() }}"
    },
    success: function () {
        $(".unit-value-" + id).text(unit);

        $(".unit-input-" + id).addClass("d-none");
        $(".save-unit-btn[data-id='" + id + "']").addClass("d-none");
    }
});

});

</script>
</body>
