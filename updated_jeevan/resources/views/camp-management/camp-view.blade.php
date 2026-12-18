<style>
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

  <!-- ============================================================== -->
  <!-- Start Page Content -->
  <!-- ============================================================== -->
 <div class="row">
            <div class="col-12">
                <div class="card">
                 <div class="card-body">
    <h3 class="card-title mb-4" style="font-weight:600 !important;font-size: 1.2rem !important;">Camp Registration Details</h3>

    <!-- Organizer Details -->
    <h5 class="mt-3 mb-3 text-primary">Organizer Details</h5>
    <div class="row g-3">
        <div class="form-group col-md-4">
            <label><strong>Name</strong></label>
            <input type="text" class="form-control" value="{{ $camp->organiser->name ?? $camp->organiser_name }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Type</strong></label>
            <input type="text" class="form-control" value="{{ $camp->organiser_type }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Address</strong></label>
            <input type="text" class="form-control" value="{{ $camp->organiser_address }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Mobile</strong></label>
            <input type="text" class="form-control" value="{{ $camp->organiser_mobile }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Email</strong></label>
            <input type="text" class="form-control" value="{{ $camp->organiser_email }}" disabled>
        </div>
    </div>

    <!-- Camp Details -->
    <h5 class="mt-4 mb-3 text-primary">Camp Details</h5>
    <div class="row g-3">
        <div class="form-group col-md-4">
            <label><strong>Camp Date</strong></label>
            <input type="text" class="form-control" value="{{ $camp->camp_date }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Start Time</strong></label>
            <input type="text" class="form-control" value="{{ $camp->start_time }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>End Time</strong></label>
            <input type="text" class="form-control" value="{{ $camp->end_time }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Camp Name</strong></label>
            <input type="text" class="form-control" value="{{ $camp->camp_name }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Camp Type</strong></label>
            <input type="text" class="form-control" value="{{ $camp->camp_type }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Expected Donors</strong></label>
            <input type="text" class="form-control" value="{{ $camp->expected_donor }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>State</strong></label>
            <input type="text" class="form-control" value="{{ $camp->state }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>District</strong></label>
            <input type="text" class="form-control" value="{{ $camp->district }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Camp Address</strong></label>
            <input type="text" class="form-control" value="{{ $camp->camp_address }}" disabled>
        </div>

        <div class="form-group col-md-4">
            <label><strong>Projected Material Qty</strong></label>
            <input type="text" class="form-control" value="{{ $camp->material_qty ?? '-' }}" disabled>
        </div>

        <div class="col-md-12">
            <label><strong>Special Instructions</strong></label>
            <textarea class="form-control" rows="3" disabled>{{ $camp->special_instructions ?? '-' }}</textarea>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12 text-end">
            <a href="{{ route('camp.index', $company) }}" class="btn btn-dark">Back</a>
        </div>
    </div>
</div>

                </div>
            </div>
        </div>
  <!-- ============================================================== -->

            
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
<!-- Organizer Modal -->

</body>
<script>
$(document).ready(function() {
    let company = "{{ $company }}";

    $('#saveOrganiserBtn').click(function() {
        let data = {
            name: $('#newOrganiserName').val(),
            type: $('#newOrganiserType').val(),
            address: $('#newOrganiserAddress').val(),
            mobile: $('#newOrganiserMobile').val(),
            email: $('#newOrganiserEmail').val(),
            _token: "{{ csrf_token() }}"
        };

        $.ajax({
            url: "/" + company + "/organisers/store",
            type: "POST",
            data: data,
            success: function(response) {
                // Add to dropdown
                $('#organiserSelect').append(
                    `<option value="${response.id}" selected>${response.name}</option>`
                );

                // Close modal
                $('#addOrganiserModal').modal('hide');

                // Reset fields
                $('#newOrganiserName, #newOrganiserType, #newOrganiserAddress, #newOrganiserMobile, #newOrganiserEmail').val('');
            },
            error: function(xhr) {
                alert("Something went wrong!");
            }
        });
    });
});
</script>

<!--get organiser data in field-->
<script>
$(document).ready(function() {
    $('#organiserSelect').on('change', function() {
        let selected = $(this).find(':selected');

        $('#organiserType').val(selected.data('type') || '');
        $('#organiserAddress').val(selected.data('address') || '');
        $('#organiserMobile').val(selected.data('mobile') || '');
        $('#organiserEmail').val(selected.data('email') || '');
    });
});
</script>
<script>
$(document).ready(function() {
    $.getJSON('{{ asset("assets/india-states-districts.json") }}', function(data) {
        let states = data.states;

        // Populate state dropdown
        $.each(states, function(index, stateObj) {
            $('#stateSelect').append(
                `<option value="${stateObj.state}">${stateObj.state}</option>`
            );
        });

        // On state change, populate districts
        $('#stateSelect').change(function() {
            let selectedState = $(this).val();
            let districts = [];
            $.each(states, function(index, stateObj) {
                if(stateObj.state === selectedState) {
                    districts = stateObj.districts;
                    return false; // break loop
                }
            });

            $('#districtSelect').empty().append('<option value="">-- Select District --</option>');
            $.each(districts, function(i, district) {
                $('#districtSelect').append(`<option value="${district}">${district}</option>`);
            });
        });
    });
});
</script>

