<style>
/* Fix table bottom border issue */
.table > :not(:last-child) > :last-child > * {
    border-bottom-color: #040c14 !important;
}
    .fa{
       color: #fff;
    }


</style>
   @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
   use App\Helpers\PermissionHelper;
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
                <h4 class="card-title">Donor Journey</h4>
                <!--<a href="{{route('donor.create', ['company' => $company])}}" class="btn btn-danger">+ Create Donor</a>-->
            </div>

            <div class="table-responsive">
<table id="zero_config" class="table table-striped table-bordered no-wrap">
    <thead>
        <tr>
            <th>S.No.</th>
            <!--<th>Donor ID</th>-->
            <th>Donor Full Name</th>
            <th>Age/Gender</th>
            <th>Donor ID</th>
            <th>Donor Type</th>
            <th>Mobile Number</th>
            <th>Date & Time</th>
        </tr>
    </thead>
    <tbody>
        @foreach($donors as $key => $donor)
        <tr>
            <td>{{++$key}}</td>
            <!--<td>{{$donor->donor_id}}</td>-->
           <td style="text-align:left">
                   <a href="{{ route('donorSerology.DonorCreate', ['company' => $company, 'id' => $donor->id]) }}"> 
                {{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}
                 </a>
                </td>
                  <td>
            
            {{ $donor->age }} Y/{{ strtoupper(substr($donor->gender, 0, 1)) }}

            
            </td>
              <td>
                @if(!empty($donor->unique_number))
                    <strong>{{ $donor->unique_number }}</strong>
                @elseif(!empty($donor->donor_id))
                    {{ $donor->donor_id }}
                @elseif($donor->step === 'step1_done')
                    <span class="badge bg-warning text-dark"><i class="fa fa-clock"></i> Draft (Step 1)</span>
                @elseif($donor->step === 'step2_done')
                    <span class="badge bg-info text-dark"><i class="fa fa-clock"></i> Draft (Step 2)</span>
                @else
                    <span class="badge bg-secondary">N/A</span>
                @endif
              </td>
         <td>{{ ucfirst(strtolower($donor->donor_type)) }}</td>

            <td>{{ $donor->mobile }}</td>
          
                    <td>{{ $donor->created_at ? \Carbon\Carbon::parse($donor->created_at)->format('d-M-Y h:i A') : 'N/A' }}</td>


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
<!-- Add these in your <head> or before closing </body> -->


</body>
