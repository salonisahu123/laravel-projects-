<style>
/* Fix table bottom border issue */
.table > :not(:last-child) > :last-child > * {
    border-bottom-color: #040c14 !important;
}

/* Icon color */
.fa {
   color: #fff;
}
</style>


   @php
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
                <h3 class="card-title" style="font-weight:600 !important; font-size: 1.2rem !important;">Patient Journey</h3>
          </div>

            <div class="table-responsive">
              <table id="zero_config" class="table table-striped table-bordered no-wrap">
                                    <thead>
        <tr>
            <th>S.No</th>
            <th>Patient Name</th>
            <th>Age/Gender</th>
              <th>Patient ID</th>
            <th>Request Type</th>
          
            <!--<th>Gender</th>-->
            
            <th> Date & Time</th>
         
        </tr>
    </thead>
    <tbody>
        @forelse ($getPatient as $key => $patient)
        <tr>
            <td>{{++$key}}</td>
          
          <td style="text-align:left">
               <a href="{{ route('patientIndex.create', ['company' => $company, 'patient' => $patient->id]) }}">
                {{ $patient->prefix }} {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->surname }}
                  </a>
                </td>
                 <td>
                @if($patient->age && $patient->age_unit)
               {{ $patient->age }} {{ strtoupper(substr($patient->age_unit, 0, 1)) }}/{{ strtoupper(substr($patient->gender, 0, 1)) }}


                @else
                    N/A
                @endif
            </td>
             <td>{{ $patient->unique_no }}</td>
            <td>{{ Str::ucfirst(Str::lower($patient->request_type)) }}</td>

           
            <!--<td>{{ $patient->gender }}</td>-->
         
             <td>{{ $patient->created_at }}</td>
        
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">No patients found.</td>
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

</body>
