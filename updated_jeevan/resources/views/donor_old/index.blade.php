<style>
    .fa{
       color: #fff;
    }
</style>
   @php
   use App\Helpers\PermissionHelper;
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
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
                <h3 class="card-title">Donor Registration</h3>
                @if(PermissionHelper::check('donor_add') || strtolower(Auth::user()->is_admin) === 'admin' || strtolower(Auth::user()->role_id) === 'admin')
    <a href="{{ route('donor.create', ['company' => $company]) }}" class="btn btn-danger">
        + Add Donor
    </a>
@endif
   </div>

            <div class="table-responsive">
<table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No.</th>
             <th>Donor Name</th>
             <th>Age/Gender</th>
            <th>Donor ID</th>
            <th>Donor Type</th>
            <th>Mobile Number</th>
            
            <th>Date & Time</th>
                @if(PermissionHelper::check('donor_print') || PermissionHelper::check('donor_edit') ||PermissionHelper::check('donor_delete') || strtolower(Auth::user()->is_admin)==='admin'|| strtolower(Auth::user()->role_id) === 'admin')
            <th>Action</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($donors as $key => $donor)
        <tr class="odd">
            <td>{{++$key}}</td>
              <td style="text-align:left">
                   <a href="{{ route('donor.show', ['company' => $company, 'id' => $donor->id]) }}"> 
                {{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}
                 </a>
                </td>
                   <td>
            
            {{ $donor->age }} Y/{{ strtoupper(substr($donor->gender, 0, 1)) }}

            
            </td>
            <td style="text-align:left">{{$donor->unique_number}}</td>
          
         <td>{{ ucfirst(strtolower($donor->donor_type)) }}</td>

            <td>{{ $donor->mobile }}</td>
         
                    <td>{{ $donor->created_at }}</td>
                      @if(PermissionHelper::check('donor_print') || PermissionHelper::check('donor_edit') ||PermissionHelper::check('donor_delete') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
   
           <td>

    {{-- PRINT --}}
    @if(PermissionHelper::check('donor_print') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
        <a href="{{ route('donorPrint', ['company' => $company, 'id' => $donor->id]) }}" 
           target="_blank" 
           class="btn btn-sm btn-success"
           data-toggle="tooltip"
           title="Print Record">
            <i class="fa fa-print"></i>
        </a>
    @endif


    {{-- EDIT --}}
    @if(PermissionHelper::check('donor_edit') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
        <a href="{{ route('donor.edit', ['company' => $company, 'id' => $donor->id]) }}">
            <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit Record">
                <i class="fa fa-edit"></i>
            </button>
        </a>
    @endif


    {{-- DELETE --}}
    @if(PermissionHelper::check('donor_delete') || strtolower(Auth::user()->is_admin)==='admin' || strtolower(Auth::user()->role_id) === 'admin')
        <form action="{{ route('donor.destroy', ['company' => $company, 'id' => $donor->id]) }}" 
              method="POST"
              class="delete-form"
              style="display:inline-block;">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Delete Record">
                <i class="fa fa-trash"></i>
            </button>
        </form>
    @endif

</td>
@endif
        </tr>
        @endforeach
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