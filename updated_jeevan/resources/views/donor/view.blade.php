 <style>
    .hidden { display: none; }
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
        <h4 class="card-title mb-0">Donor Registration Details</h4>
    </div>
<div class="card-body">

    <!-- Donor Type & Name Fields (4 per row) -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <label><strong>Donor Type</strong></label>
            <input type="text" class="form-control" value="{{ $donor->donor_type }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Prefix</strong></label>
            <input type="text" class="form-control" value="{{ $donor->prefix }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>First Name</strong></label>
            <input type="text" class="form-control" value="{{ $donor->first_name }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Middle Name</strong></label>
            <input type="text" class="form-control" value="{{ $donor->middle_name }}" disabled>
        </div>

        <div class="col-md-3 mb-3">
            <label><strong>Last Name</strong></label>
            <input type="text" class="form-control" value="{{ $donor->last_name }}" disabled>
        </div>
         <div class="col-md-3 mb-3">
            <label><strong>Donor Id  proof </strong></label>
            <input type="text" class="form-control" value="{{ $donor->donor_id_proof }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Date of Birth</strong></label>
            <input type="text" class="form-control" value="{{ $donor->dob }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Age</strong></label>
            <input type="text" class="form-control" value="{{ $donor->age }} {{ $donor->age_type }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Gender</strong></label>
            <input type="text" class="form-control" value="{{ $donor->gender }}" disabled>
        </div>

        <div class="col-md-3 mb-3">
            <label><strong>Mobile Number</strong></label>
            <input type="text" class="form-control" value="{{ $donor->mobile }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Last Donated</strong></label>
            <input type="text" class="form-control" value="{{ $donor->last_donated }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Profession</strong></label>
            <input type="text" class="form-control" value="{{ $donor->profession }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Consent to SMS</strong></label>
            <input type="text" class="form-control" value="{{ $donor->consent_sms }}" disabled>
        </div>

        <div class="col-md-3 mb-3">
            <label><strong>Consent to Call</strong></label>
            <input type="text" class="form-control" value="{{ $donor->consent_call }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Willing to be Donor For</strong></label>
            <input type="text" class="form-control" value="{{ $donor->donor_for }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Donor Approve</strong></label>
            <input type="text" class="form-control" value="{{ $donor->donor_approve }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Counselling By</strong></label>
            <input type="text" class="form-control" value="{{ $donor->counselling_by }}" disabled>
        </div>

        <!--<div class="col-md-3 mb-3">-->
        <!--    <label><strong>Donor Defer</strong></label>-->
        <!--    <input type="text" class="form-control" value="{{ $donor->donor_defer }}" disabled>-->
        <!--</div>-->
        <div class="col-md-3 mb-3">
            <label><strong>Blood Group</strong></label>
            <input type="text" class="form-control" value="{{ $donor->blood_group }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Weight (Kg)</strong></label>
            <input type="text" class="form-control" value="{{ $donor->weight }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>HB</strong></label>
            <input type="text" class="form-control" value="{{ $donor->hb }}" disabled>
        </div>

        <div class="col-md-3 mb-3">
            <label><strong>BP</strong></label>
            <input type="text" class="form-control" value="{{ $donor->bp }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Pulse</strong></label>
            <input type="text" class="form-control" value="{{ $donor->pulse }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Body Temp</strong></label>
            <input type="text" class="form-control" value="{{ $donor->body_temp }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Height</strong></label>
            <input type="text" class="form-control" value="{{ $donor->height }}" disabled>
        </div>

        <div class="col-md-3 mb-3">
            <label><strong>Venipunture</strong></label>
            <input type="text" class="form-control" value="{{ $donor->arms_inspected }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Post Donation Tips Given</strong></label>
            <input type="text" class="form-control" value="{{ $donor->post_tips }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Medical Officer</strong></label>
            <input type="text" class="form-control" value="{{ $donor->medical_officer }}" disabled>
        </div>
        <!--<div class="col-md-3 mb-3">-->
        <!--    <label><strong>Deferred Reason</strong></label>-->
        <!--    <input type="text" class="form-control" value="{{ $donor->deferred_reason }}" disabled>-->
        <!--</div>-->

        <div class="col-md-3 mb-3">
            <label><strong>Apheresis Donor</strong></label>
            <input type="text" class="form-control" value="{{ $donor->apheresis_donor }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Vein OK</strong></label>
            <input type="text" class="form-control" value="{{ $donor->vein_ok }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Pre-Screening Required</strong></label>
            <input type="text" class="form-control" value="{{ $donor->pre_screening }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Donation Date</strong></label>
            <input type="text" class="form-control" value="{{ $donor->donation_date }}" disabled>
        </div>
 
        <div class="col-md-3 mb-3">
            <label><strong>Donation Time</strong></label>
            <input type="text" class="form-control" value="{{ $donor->donation_time }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Bag Type</strong></label>
            <input type="text" class="form-control" value="{{ $donor->bag_type }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Manufacturer</strong></label>
            <input type="text" class="form-control" value="{{ $donor->manufacturer }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Batch Number</strong></label>
            <input type="text" class="form-control" value="{{ $donor->batch_number }}" disabled>
        </div>
 
        <div class="col-md-3 mb-3">
            <label><strong>Segment</strong></label>
            <input type="text" class="form-control" value="{{ $donor->segment }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>ML</strong></label>
            <input type="text" class="form-control" value="{{ $donor->ml }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Unique Number</strong></label>
            <input type="text" class="form-control" value="{{ $donor->unique_number }}" disabled>
        </div>
        <div class="col-md-3 mb-3">
            <label><strong>Print Barcode</strong></label>
            <input type="text" class="form-control" value="{{ $donor->print_barcode }}" disabled>
        </div>
        @if(!empty($donor->signature))
        <div class="col-md-3 mb-3">
            <label><strong>Donor Signature</strong></label>
            <div class="p-2 border rounded bg-white text-center shadow-sm" style="height: 38px; display: flex; align-items: center; justify-content: center;">
                <img src="{{ asset($donor->signature) }}" alt="Donor Signature" style="max-height: 32px; max-width: 100%; object-fit: contain;">
            </div>
        </div>
        @endif
    </div>

    <a href="{{ route('donor.index', ['company' => $company]) }}" class="btn btn-dark mt-3">Back</a>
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
