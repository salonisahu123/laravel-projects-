<style>
  .hidden {
    display: none;
  }
  /* Active link (already you have) */
#sidebarnav .sidebar-link.active,
#sidebarnav .sidebar-link.active i,
#sidebarnav .sidebar-link.active .hide-menu {
    color: #fff !important;
}

/* Hover effect */
#sidebarnav .sidebar-link:hover {
    border-left: 3px solid #e7211c;   /* Left border red */
    color: #e7211c !important;        /* Text color red (optional) */
}
</style>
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
            <h3 class="card-title mb-4">Patient Details</h3>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Unique No:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->unique_no }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Request Type:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->request_type }}" disabled>
                </div>

                @if($patient->request_type == "NEONATE")
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Mother Name:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->mother_name ?? '-' }}" disabled>
                </div>
                @endif

                @if(in_array($patient->request_type, ['THALESEMIA', 'SICKEL_CELL', 'HAEMOPHILIA']))
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Patient Name:</strong></label>
                    <input type="text" class="form-control" 
                        value="{{ $getPatientDisease->first_name  ?? ''}} {{ $getPatientDisease->middle_name ?? ''}} {{ $getPatientDisease->last_name ?? '' }}" 
                        disabled>
                </div>
                @endif
       
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Prefix:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->prefix }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>First Name:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->first_name }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Middle Name:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->middle_name ?? '-' }}" disabled>
                </div>
      
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Surname:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->surname }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Gender:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->gender }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Age:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->age }} {{ ucfirst($patient->age_unit) }}" disabled>
                </div>
         
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Hospital:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->hospital }}" disabled>
                </div>
                 <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Dr. Name:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->dr_name }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Transfusion Indication:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->transfusion_indication }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Mobile Number:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->mobile_number }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Component Charges:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->component_amount }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Testing Charges:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->testing_amount }}" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Total Amount:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->total_amount }}" disabled>
                </div>
         
                <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Payment Mode:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->payment_mode }}" disabled>
                </div>
                 <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Discount:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->discount }}" disabled>
                </div>
                 <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Referred By:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->referred_by ?? 'NA' }}" disabled>
                </div>
                 <div class="col-md-4 mb-3">
                    <label class="form-label"><strong>Donor Type:</strong></label>
                    <input type="text" class="form-control" value="{{ $patient->donor_type ?? 'NA' }}" disabled>
                </div>
                <div class="col-md-12">
                    <label class="form-label"><strong>Component Details:</strong></label>
                    <table class="table table-bordered mt-2">
                        <thead class="table-light">
                            <tr>
                                <th>Component</th>
                                <th>Quantity</th>
                                <th>Volume</th>
                                <th>Testing</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($patient->components as $comp)
                            <tr>
                                <td>{{ $comp->component }}</td>
                                <td>{{ $comp->quantity }}</td>
                                <td>{{ $comp->volume ?? '-' }}</td>
                                <td>{{ $comp->testing }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                </div>

                @if($patient->refunds && $patient->refunds->count() > 0)
                <div class="col-md-12 mt-4">
                    <label class="form-label text-warning"><strong>Refund Details:</strong></label>
                    <table class="table table-sm table-bordered mt-2">
                        <thead class="table-light">
                            <tr>
                                <th>Date & Time</th>
                                <th>Refund Amount</th>
                                <th>Remark</th>
                                <th>Processed By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($patient->refunds as $refund)
                            <tr>
                                <td>{{ $refund->created_at ? $refund->created_at->format('d/M/Y h:i A') : 'NA' }}</td>
                                <td><strong class="text-danger">Rs. {{ number_format($refund->refund_amount, 2) }}</strong></td>
                                <td>{{ $refund->remark ?? 'NA' }}</td>
                                <td>{{ $refund->user ? $refund->user->name : 'System' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <a href="{{ route('patient.index', ['company' => $company]) }}" class="btn btn-dark">Back</a>
                </div>
            </div>

        </div>
    </div>
</div>


</div>

                <!-- ============================================================== -->
            </div>
            
            <!-- Add Hospital Modal -->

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
