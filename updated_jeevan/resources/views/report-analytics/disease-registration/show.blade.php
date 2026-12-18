 <style>
    .hidden { display: none; }
  

    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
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
           <div class="container-fluid mt-4">
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h4 class="card-title mb-0">Patient Disease Registration Details</h4>
            </div>
            <div class="card-body">

                <!-- Patient Details -->
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label><strong>First Name</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->first_name }}" disabled>
                    </div>
                    <div class="form-group col-md-4">
                        <label><strong>Middle Name</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->middle_name }}" disabled>
                    </div>
                    <div class="form-group col-md-4">
                        <label><strong>Last Name</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->last_name }}" disabled>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label><strong>Hospital Name</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->hospital_name }}" disabled>
                    </div>
                     <div class="form-group col-md-4">
                        <label><strong>Disease Name</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->disease_name }}" disabled>
                    </div>
                    <div class="form-group col-md-4">
                            <label><strong>Age</strong></label>
                            <input type="text" class="form-control" value="{{ $patient->age . ' ' . $patient->age_unit }}" disabled>
                        </div>

                    <div class="form-group col-md-4">
                        <label><strong>Mobile</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->mobile }}" disabled>
                    </div>
                    <div class="form-group col-md-4">
                        <label><strong>Date</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->date }}" disabled>
                    </div>
                </div>

                <div class="form-row">
                    
                    <div class="form-group col-md-4">
                        <label><strong>Guardian Mobile No</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->guardian_mobile_no }}" disabled>
                    </div>
                   <div class="form-group col-md-4">
                            <label><strong>Guardian Full Name</strong></label>
                            <input type="text" 
                                   class="form-control" 
                                   value="{{ trim($patient->guardian_first_name . ' ' . $patient->guardian_middle_name . ' ' . $patient->guardian_last_name) }}" 
                                   disabled>
                        </div>
 <div class="form-group col-md-4">
                        <label><strong>Guardian Address</strong></label>
                        <input type="text" class="form-control" value="{{ $patient->address }}" disabled>
                    </div>
                </div>                   

                <a href="{{ route('patient-disease-registrations.index', $company) }}" class="btn btn-dark mt-3">Back</a>
            </div>
        </div>
    </div>
</div>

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
