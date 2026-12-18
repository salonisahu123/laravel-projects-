<style>
  .hidden {
    display: none;
  }
.table thead th {
    vertical-align: bottom;
    border-bottom: 2px solid #e8eef3;
    text-align: center !important;
    font-weight: 700 !important;
}
.table th, .table thead th, b, html body .font-weight-medium, strong {
    font-weight: 700 !important;
}
  /* Increase Select2 input height */
.select2-container .select2-selection--single {
    height: 40px !important;   /* adjust as needed */
    display: flex;
    align-items: center;       /* vertically center text */
    font-size: 16px;  
        color: black; /* increase font size */
}
.select2-results__option {
    padding: 6px;
    user-select: none;
    color: black !important;
    -webkit-user-select: none;
}

/* Adjust the rendered text */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 40px !important; /* slightly less than height */
}

/* Adjust the arrow position */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: #e7211c !important; 
    color: white !important;
}
.select2-container--default .select2-selection--multiple {
    min-height: 44px;   /* default is ~36px */
    padding: 4px;       /* extra padding for space */
    line-height: 16px;
}
.select2-container .select2-search--inline .select2-search__field {
    box-sizing: border-box;
    border: none;
    font-size: 100%;
    margin-top: 5px !important;
    margin-left: 5px;
    padding: 5px !important;
    max-width: 100%;
    resize: none;
    height: 26px !important;
    vertical-align: bottom;
    font-family: sans-serif;
    overflow: hidden;
    word-break: keep-all;
}
.select2-container--default .select2-selection__clear {
    display: none;
}
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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

  <!-- ============================================================== -->
  <!-- Start Page Content -->
  <!-- ============================================================== -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Create Camp Registration</h3>
<form id="campForm" method="POST" action="{{ route('camps.store', $company) }}">
    @csrf

    <!-- Organizer Details Section -->
    <h5 class="mt-3 mb-3 text-primary">Organizer Details</h5>
    <div class="row">
        <!-- Organizer Name -->
        <div class="form-group col-md-4">
            <label>Organizer Name <span class="text-danger">*</span></label>
            <div class="input-group">
                <select class="form-control" name="organiser_id" id="organiserSelect">
                    <option value="">-- Select Organizer --</option>
                    @foreach($organisers as $organiser)
                        <option value="{{ $organiser->id }}" 
                            data-type="{{ $organiser->type }}"
                            data-address="{{ $organiser->address }}"
                            data-mobile="{{ $organiser->mobile }}"
                            data-email="{{ $organiser->email }}"
                            {{ old('organiser_id') == $organiser->id ? 'selected' : '' }}>
                            {{ $organiser->name }}
                        </option>
                    @endforeach
                </select>
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#addOrganiserModal">  <i class="fa fa-plus text-white"></i></button>
                </div>
            </div>
            @error('organiser_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Organizer Type -->
        <div class="form-group col-md-4">
            <label>Organizer Type <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="organiser_type" id="organiserType" value="{{ old('organiser_type') }}" placeholder="Enter Organizer Type">
            @error('organiser_type')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Address -->
        <div class="form-group col-md-4">
            <label>Address <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="organiser_address" id="organiserAddress" value="{{ old('organiser_address') }}" placeholder="Enter Address">
            @error('organiser_address')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Mobile No -->
        <!--<div class="form-group col-md-4">-->
        <!--    <label>Mobile No <span class="text-danger">*</span></label>-->
        <!--    <input type="text" class="form-control" name="organiser_mobile" id="organiserMobile" value="{{ old('organiser_mobile') }}" placeholder="Enter Mobile Number">-->
        <!--    @error('organiser_mobile')-->
        <!--        <div class="text-danger">{{ $message }}</div>-->
        <!--    @enderror-->
        <!--</div>-->
        <div class="form-group col-md-4">
    <label>Mobile No <span class="text-danger">*</span></label>

    <input
        type="text"
        class="form-control"
        name="organiser_mobile"
        id="organiserMobile"
        value="{{ old('organiser_mobile') }}"
        placeholder="Enter Mobile Number"
        maxlength="10"
    >

    <small class="text-danger" id="mobileError"></small>

    @error('organiser_mobile')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>


        <!-- Email -->
        <div class="form-group col-md-4">
            <label>Email ID</label>
            <input type="email" class="form-control" name="organiser_email" id="organiserEmail" value="{{ old('organiser_email') }}" placeholder="Enter Email">
            @error('organiser_email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Camp Details Section -->
    <h5 class="mt-4 mb-3 text-primary">Camp Details</h5>
    <div class="row">
        <!-- Camp Date -->
        <div class="form-group col-md-4">
            <label>Camp Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="camp_date" value="{{ old('camp_date') }}">
            @error('camp_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Start Time -->
        <div class="form-group col-md-4">
            <label>Start Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" name="start_time" value="{{ old('start_time') }}">
            @error('start_time')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- End Time -->
        <div class="form-group col-md-4">
            <label>End Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" name="end_time" value="{{ old('end_time') }}">
            @error('end_time')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Camp Name -->
        <div class="form-group col-md-4">
            <label>Camp Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="camp_name" value="{{ old('camp_name') }}" placeholder="Enter Camp Name">
            @error('camp_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Camp Type -->
        <div class="form-group col-md-4">
    <label>Camp Type <span class="text-danger">*</span></label>
    <select class="form-control" name="camp_type" required>
        <option value="">-- Select Camp Type --</option>
        <option value="Outdoor" {{ old('camp_type') == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
        <option value="In-House" {{ old('camp_type') == 'In-House' ? 'selected' : '' }}>In-House</option>
    </select>

    @error('camp_type')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>


        <!-- Expected Donors -->
        <div class="form-group col-md-4">
            <label>Expected Donors <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="expected_donor" value="{{ old('expected_donor') }}" placeholder="Enter Number">
            @error('expected_donor')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Camp Address -->
        <div class="form-group col-md-4">
            <label>Camp Address <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="camp_address" value="{{ old('camp_address') }}" placeholder="Enter Camp Address">
            @error('camp_address')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        


<div class="form-group col-md-4">
    <label>State <span class="text-danger">*</span></label>
    <select class="form-control" name="state" id="stateSelect">
        <option value="">-- Select State --</option>
    </select>
    @error('state')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>


<!--        <div class="form-group col-md-4">-->
<!--    <label>District <span class="text-danger">*</span></label>-->
<!--    <select class="form-control" name="district" id="districtSelect">-->
<!--        <option value="">-- Select District --</option>-->
<!--    </select>-->
<!--    @error('district')-->
<!--        <div class="text-danger">{{ $message }}</div>-->
<!--    @enderror-->
<!--</div>-->

  <div class="form-group col-md-4">
            <label>City <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="city" value="{{ old('city') }}" placeholder="Enter city">
            @error('city')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

  <div class="form-group col-md-4">
            <label>Pincode <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="pincode" value="{{ old('pincode') }}" placeholder="Enter pincode">
            @error('pincode')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Material Qty -->
        <!--<div class="form-group col-md-4">-->
        <!--    <label>Projected Material Qty</label>-->
        <!--    <input type="hidden" class="form-control" name="material_qty" value="{{ old('material_qty') }}" placeholder="Enter Quantity">-->
        <!--    @error('material_qty')-->
        <!--        <div class="text-danger">{{ $message }}</div>-->
        <!--    @enderror-->
        <!--</div>-->




        <!-- Special Instructions -->
        <div class="form-group col-md-8">
            <label>Special Instructions</label>
            <textarea class="form-control" rows="3" name="special_instructions" placeholder="Enter Special Instructions">{{ old('special_instructions') }}</textarea>
            @error('special_instructions')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-12 text-right">
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('camp.index', $company) }}" class="btn btn-dark">Back</a>
        </div>
    </div>
</form>

      </div>
    </div>
  </div>
</div>
<!-- Organizer Modal -->
<div class="modal fade" id="addOrganiserModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add New Organizer</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="form-group">
  <label for="newOrganiserName">Organizer Name <span class="text-danger">*</span></label>
  <input type="text" class="form-control" id="newOrganiserName" placeholder="Enter Organizer Name">
  <small class="text-danger error" id="err_name"></small>
</div>

<div class="form-group">
  <label for="newOrganiserType">Organizer Type <span class="text-danger">*</span></label>
  <input type="text" class="form-control" id="newOrganiserType" placeholder="Enter Organizer Type">
  <small class="text-danger error" id="err_type"></small>
</div>

<div class="form-group">
  <label for="newOrganiserAddress">Address <span class="text-danger">*</span></label>
  <textarea class="form-control" id="newOrganiserAddress" placeholder="Enter Address"></textarea>
  <small class="text-danger error" id="err_address"></small>
</div>

<div class="form-group">
  <label for="newOrganiserMobile">Mobile No <span class="text-danger">*</span></label>

  <input type="tel"
         class="form-control"
         id="newOrganiserMobile"
         placeholder="Enter Mobile No"
         maxlength="10"
         pattern="[0-9]{10}">

  <small class="text-danger error" id="err_mobile"></small>
</div>


<div class="form-group">
  <label for="newOrganiserEmail">Email ID</label>  <!-- removed * -->
  <input type="email" class="form-control" id="newOrganiserEmail" placeholder="Enter Email ID">
  <small class="text-danger error" id="err_email"></small>
</div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" id="saveOrganiserBtn">Save</button>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const mobileInput = document.getElementById('organiserMobile');
    const errorBox = document.getElementById('mobileError');

    if (!mobileInput) return;

    mobileInput.addEventListener('keyup', function () {
        let value = this.value.replace(/\D/g, ''); // allow digits only

        if (value.length > 10) {
            value = value.substring(0, 10);
        }

        this.value = value;

        if (value.length !== 10) {
            errorBox.textContent = 'Mobile number must be exactly 10 digits';
        } else {
            errorBox.textContent = '';
        }
    });

});
</script>

<script>
$(document).ready(function() {
    $('#organiserSelect').select2({
        placeholder: "-- Select Organiser --",
        allowClear: true
    });
});
</script>
<script>
$(document).ready(function() {

    let company = "{{ $company }}";

    // Clear error on input
    $("input, textarea").on("input", function () {
        $(this).siblings(".error").text("");
    });

   $('#saveOrganiserBtn').click(function() {

    let name = $('#newOrganiserName').val().trim();
    let type = $('#newOrganiserType').val().trim();
    let address = $('#newOrganiserAddress').val().trim();
    let mobile = $('#newOrganiserMobile').val().trim();
    let email = $('#newOrganiserEmail').val().trim();

    let hasError = false;

    if (name === "") { $('#err_name').text("Organizer name is required."); hasError = true; }
    if (type === "") { $('#err_type').text("Organizer type is required."); hasError = true; }
    if (address === "") { $('#err_address').text("Address is required."); hasError = true; }
    if (mobile === "") { $('#err_mobile').text("Mobile number is required."); hasError = true; }
    if (email !== "" && !email.match(/^\S+@\S+\.\S+$/)) {
        $('#err_email').text("Invalid email format.");
        hasError = true;
    }

    if (hasError) return;

    $.ajax({
        url: "/" + company + "/organisers/store",
        type: "POST",
        data: {
            name: name,
            type: type,
            address: address,
            mobile: mobile,
            email: email,
            _token: "{{ csrf_token() }}"
        },
        success: function(response) {

            $('#organiserSelect').append(`
                <option value="${response.id}"
                    data-type="${response.type}"
                    data-address="${response.address}"
                    data-mobile="${response.mobile}"
                    data-email="${response.email}"
                    selected>
                    ${response.name}
                </option>
            `);

            $('#organiserSelect').trigger('change.select2');
            $('#organiserSelect').trigger('change');

            $('#organiserType').val(response.type);
            $('#organiserAddress').val(response.address);
            $('#organiserMobile').val(response.mobile);
            $('#organiserEmail').val(response.email);

            $('#addOrganiserModal').modal('hide');

            $('#newOrganiserName, #newOrganiserType, #newOrganiserAddress, #newOrganiserMobile, #newOrganiserEmail').val('');
            $('.error').text('');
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
<script>
document.getElementById("newOrganiserMobile").addEventListener("input", function () {
    this.value = this.value.replace(/\D/g, ""); // allow digits only

    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10); // restrict to max 10 digits
    }

    // Error message
    if (this.value.length !== 10) {
        document.getElementById("err_mobile").innerText = "Mobile number must be 10 digits";
    } else {
        document.getElementById("err_mobile").innerText = "";
    }
});
</script>

