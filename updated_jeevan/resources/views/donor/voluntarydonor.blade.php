<style>
    .fa{
       color: #fff;
    }
</style>
   @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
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
                <h4 class="card-title">Donor Registration</h4>
                <a href="{{route('donor.create', ['company' => $company])}}" class="btn btn-danger">+ Create Donor</a>
            </div>

            <div class="table-responsive">
<table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>SNo.</th>
             <th>Donor Full Name</th>
            <th>Donor ID</th>
            <th>Donor Type</th>
            <th>mobile Number</th>
            <th>Age/Gender</th>
            <th>Signature</th>
            <th>Reg Date & Time</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($donors as $key => $donor)
        <tr>
            <td>{{++$key}}</td>
              <td>
                   <a href="{{ route('donor.show', ['company' => $company, 'id' => $donor->id]) }}"> 
                {{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}
                 </a>
                </td>
            <td>{{$donor->unique_number}}</td>
          
         <td>{{ ucfirst(strtolower($donor->donor_type)) }}</td>

            <td>{{ $donor->mobile }}</td>
            <td>
            
            {{ $donor->age }} Y/{{ strtoupper(substr($donor->gender, 0, 1)) }}

            
            </td>
            <td style="text-align:center;" class="donor-sig-status-{{ $donor->id }}">
                @if(!empty($donor->signature))
                    <button type="button" 
                            class="btn btn-sm btn-success open-signature-pad" 
                            data-donor-id="{{ $donor->id }}" 
                            data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                            data-donor-uid="{{ $donor->unique_number }}"
                            data-signature-url="{{ asset($donor->signature) }}"
                            title="Signature Saved. Click to View or Re-sign">
                        <i class="fa fa-check"></i> Signed
                    </button>
                @else
                    <button type="button" 
                            class="btn btn-sm btn-warning text-white open-signature-pad" 
                            data-donor-id="{{ $donor->id }}" 
                            data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                            data-donor-uid="{{ $donor->unique_number }}"
                            data-signature-url=""
                            title="Click to Add Signature (Optional)">
                        <i class="fa fa-pen"></i> Sign
                    </button>
                @endif
            </td>
            <td>{{ $donor->created_at }}</td>
           <td>
            <!-- Signature Button -->
            <button type="button" 
                    class="btn btn-sm {{ !empty($donor->signature) ? 'btn-success' : 'btn-warning text-white' }} open-signature-pad donor-sig-btn-{{ $donor->id }}" 
                    data-donor-id="{{ $donor->id }}" 
                    data-donor-name="{{ trim(($donor->prefix ? $donor->prefix . ' ' : '') . $donor->first_name . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? '')) }}"
                    data-donor-uid="{{ $donor->unique_number }}"
                    data-signature-url="{{ !empty($donor->signature) ? asset($donor->signature) : '' }}"
                    data-toggle="tooltip" 
                    title="{{ !empty($donor->signature) ? 'View / Re-sign Signature' : 'Add Signature (Optional)' }}">
                <i class="fa fa-pen"></i>
            </button>
    
    <!-- Edit Button -->
    <a href="{{ route('donor.edit', ['company' => $company, 'id' => $donor->id]) }}">
        <button type="button" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Edit Record">
            <i class="fa fa-edit"></i>
        </button>
    </a>

    <!-- Delete Button -->
<form action="{{ route('donor.destroy', ['company' => $company, 'id' => $donor->id]) }}" method="POST" class="delete-form" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger">
        <i class="fa fa-trash"></i>
    </button>
</form>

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

    @include('donor.signatureModal')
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