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

  <!-- ============================================================== -->
  <!-- Start Page Content -->
  <!-- ============================================================== -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title" style="font-weight:600 !important;font-size: 1.2rem !important;">Edit Camp Registration</h3>
<form id="campForm" method="POST" action="{{ route('camps.update', ['company' => $company, 'id' => $camp->id]) }}">
    @csrf
    @method('PUT')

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
                            {{ $camp->organiser_id == $organiser->id ? 'selected' : '' }}>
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
            <input type="text" class="form-control" name="organiser_type" id="organiserType" value="{{ $camp->organiser_type }}" placeholder="Enter Organizer Type">
            @error('organiser_type')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Address -->
        <div class="form-group col-md-4">
            <label>Address <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="organiser_address" id="organiserAddress" value="{{ $camp->organiser_address }}" placeholder="Enter Address">
            @error('organiser_address')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Mobile No -->
        <div class="form-group col-md-4">
            <label>Mobile No <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="organiser_mobile" id="organiserMobile" value="{{ $camp->organiser_mobile }}" placeholder="Enter Mobile Number">
            @error('organiser_mobile')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group col-md-4">
            <label>Email ID</label>
            <input type="email" class="form-control" name="organiser_email" id="organiserEmail" value="{{ $camp->organiser_email }}" placeholder="Enter Email">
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
            <input type="date" class="form-control" name="camp_date" value="{{ $camp->camp_date }}">
            @error('camp_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Start Time -->
        <div class="form-group col-md-4">
            <label>Start Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" name="start_time" value="{{ $camp->start_time }}">
            @error('start_time')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- End Time -->
        <div class="form-group col-md-4">
            <label>End Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" name="end_time" value="{{ $camp->end_time }}">
            @error('end_time')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Camp Name -->
        <div class="form-group col-md-4">
            <label>Camp Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="camp_name" value="{{ $camp->camp_name }}" placeholder="Enter Camp Name">
            @error('camp_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Camp Type -->
    <div class="form-group col-md-4">
    <label>Camp Type <span class="text-danger">*</span></label>

    <select class="form-control" name="camp_type" required>
        <option value="">-- Select Camp Type --</option>

        <option value="Outdoor" 
            {{ $camp->camp_type == 'Outdoor' ? 'selected' : '' }}>
            Outdoor
        </option>

        <option value="In-House" 
            {{ $camp->camp_type == 'In-House' ? 'selected' : '' }}>
            In-House
        </option>
    </select>

    @error('camp_type')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

        <!-- Expected Donors -->
        <div class="form-group col-md-4">
            <label>Expected Donors <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="expected_donor" value="{{ $camp->expected_donor }}" placeholder="Enter Number">
            @error('expected_donor')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
         <div class="form-group col-md-4">
           <label>
    Unit Collected <span class="text-danger">*</span>
</label>
            <input type="number" class="form-control" name="unit_collected" value="{{ $camp->unit_collected }}" placeholder="Enter Unit">
            @error('unit_collected')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

  <!-- Camp Address -->
        <div class="form-group col-md-4">
            <label>Camp Address <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="camp_address" value="{{ $camp->camp_address }}" placeholder="Enter Camp Address">
            @error('camp_address')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        
            <!-- State -->
        <div class="form-group col-md-4">
            <label>State <span class="text-danger">*</span></label>
            <select class="form-control" name="state" id="stateSelect">
                <option value="">-- Select State --</option>
                @foreach($states as $state)
                    <option value="{{ $state }}" {{ $camp->state == $state ? 'selected' : '' }}>{{ $state }}</option>
                @endforeach
            </select>
            @error('state')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        
          <!-- District -->
        <!--<div class="form-group col-md-4">-->
        <!--    <label>District <span class="text-danger">*</span></label>-->
        <!--    <select class="form-control" name="district" id="districtSelect">-->
        <!--        <option value="na">-- Select District --</option>-->
        <!--        @foreach($districts as $district)-->
        <!--            <option value="{{ $district }}" {{ $camp->district == $district ? 'selected' : '' }}>{{ $district }}</option>-->
        <!--        @endforeach-->
        <!--    </select>-->
        <!--    @error('district')-->
        <!--        <div class="text-danger">{{ $message }}</div>-->
        <!--    @enderror-->
        <!--</div>-->
        
    

<div class="form-group col-md-4">
    <label>City <span class="text-danger">*</span></label>
    <input type="text" class="form-control" name="city"
           value="{{ old('city', $camp->city) }}" placeholder="Enter city">
    @error('city')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-group col-md-4">
    <label>Pincode <span class="text-danger">*</span></label>
    <input type="text" class="form-control" name="pincode"
           maxlength="6"
           value="{{ old('pincode', $camp->pincode) }}" placeholder="Enter pincode">
    @error('pincode')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>


    

        <!-- Special Instructions -->
        <div class="form-group col-md-8">
            <label>Special Instructions</label>
            <textarea class="form-control" rows="3" name="special_instructions" placeholder="Enter Special Instructions">{{ $camp->special_instructions }}</textarea>
            @error('special_instructions')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-12 text-right">
            <button type="submit" class="btn btn-primary">Update</button>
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
  <!--<input type="tel" class="form-control" id="newOrganiserMobile" placeholder="Enter Mobile No">-->
  <input
  type="tel"
  class="form-control"
  id="newOrganiserMobile"
  placeholder="Enter Mobile No"
  maxlength="10"
/>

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
<script>
document.getElementById('organiserMobile').addEventListener('keyup', function () {
    let value = this.value.replace(/\D/g, ''); // allow only digits

    if (value.length > 10) {
        value = value.substring(0, 10);
    }

    this.value = value;

    let errorBox = document.getElementById('mobileError');

    if (value.length !== 10) {
        errorBox.textContent = 'Mobile number must be exactly 10 digits';
    } else {
        errorBox.textContent = '';
    }
});
</script>

<script>
  document.getElementById("newOrganiserMobile").addEventListener("keyup", function () {
    let mobile = this.value.replace(/\D/g, ""); // remove non-digits

    // limit to 10 digits
    if (mobile.length > 10) {
      mobile = mobile.slice(0, 10);
    }

    this.value = mobile;

    // validation message
    if (mobile.length < 10) {
      document.getElementById("err_mobile").textContent = "Mobile number must be 10 digits";
    } else {
      document.getElementById("err_mobile").textContent = "";
    }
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

        // Validation
        if (name === "") {
            $('#err_name').text("Organizer name is required.");
            hasError = true;
        }
        if (type === "") {
            $('#err_type').text("Organizer type is required.");
            hasError = true;
        }
        if (address === "") {
            $('#err_address').text("Address is required.");
            hasError = true;
        }
        if (mobile === "") {
            $('#err_mobile').text("Mobile number is required.");
            hasError = true;
        }

        // EMAIL IS OPTIONAL — only validate if user filled it
        if (email !== "" && !email.match(/^\S+@\S+\.\S+$/)) {
            $('#err_email').text("Invalid email format.");
            hasError = true;
        }

        // Stop submission if errors exist
        if (hasError) return;

        // Send AJAX request  
        $.ajax({
            url: "/" + company + "/organisers/store",
            type: "POST",
            data: {
                name: name,
                type: type,
                address: address,
                mobile: mobile,
                email: email,  // optional
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {

                $('#organiserSelect').append(
                    `<option value="${response.id}" selected>${response.name}</option>`
                );

                $('#addOrganiserModal').modal('hide');

                // Clear inputs
                $('#newOrganiserName, #newOrganiserType, #newOrganiserAddress, #newOrganiserMobile, #newOrganiserEmail').val('');

                // Clear errors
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

