<style>
  .hidden {
    display: none;
  }

  /* Increase Select2 input height */
.select2-container .select2-selection--single {
    height: 35px !important;   /* adjust as needed */
    display: flex;
    align-items: center;       /* vertically center text */
    font-size: 16px;  
        color: black; /* increase font size */
}
.select2-results__option {
    padding: 4px;
    user-select: none;
    color: black !important;
    -webkit-user-select: none;
}

.select2-container--default .select2-selection--single .select2-selection__arrow b {

    margin-top: -5px !important;

}

/* Adjust the rendered text */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important; /* slightly less than height */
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
.select2-container--default .select2-selection--single .select2-selection__clear {
    margin-top:5px !important;
}
</style>
   @php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp
      <!-- Add Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                                <h4 class="card-title">Create Patient Registration</h4>
<form action="{{ route('patient.store', ['company' => $company]) }}" method="post">
  @csrf
 <div class="row">
  <!-- Unique No -->
  <div class="col-md-4">
    <div class="form-group">
      <label>Patient ID.</label>
      <input type="text" id="uniqueNo" name="unique_no" 
             class="form-control" 
             value="{{ old('unique_no', $uniqueNo) }}" 
             readonly>
      @error('unique_no')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>
  </div>

<div class="col-md-4">
  <div class="form-group">
    <label>Request Type <span class="text-danger">*</span></label>
    <select class="form-control" id="requestType" name="request_type">
      <option value="">-- Select Request Type --</option>
      <option value="GENERAL" {{ old('request_type') == 'GENERAL' ? 'selected' : '' }}>General</option>
      <option value="THALESEMIA" {{ old('request_type') == 'THALESEMIA' ? 'selected' : '' }}>Thalesemia</option>
      <option value="SICKEL_CELL" {{ old('request_type') == 'SICKEL_CELL' ? 'selected' : '' }}>Sickel Cell</option>
      <option value="HAEMOPHILIA" {{ old('request_type') == 'HAEMOPHILIA' ? 'selected' : '' }}>Haemophilia</option>
      <option value="NEONATE" {{ old('request_type') == 'NEONATE' ? 'selected' : '' }}>Neonate</option>
    </select>
    @error('request_type') 
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>
</div>

<!-- Patient Dropdown: Hidden initially -->
<div class="col-md-4 hidden" id="patientDropdownDiv">
  <div class="form-group">
    <label>Select Patient <span class="text-danger">*</span></label>
    <select class="form-control" id="patientDropdown" name="patient_id">
      <option value="">-- Select Patient --</option>
      <!-- Options will be added dynamically -->
    </select>
    @error('patient_id')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>
</div>



  <!-- Mother Name (Neonate Extra Field) -->
  <div class="col-md-4 {{ old('request_type') == 'NEONATE' ? '' : 'hidden' }}" id="neonateFields">
    <div class="form-group">
      <label>Mother Name</label>
      <input type="text" name="mother_name" class="form-control" 
             placeholder="Enter Mother Name"
             value="{{ old('mother_name') }}">
      @error('mother_name')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>
  </div>

  <!-- Prefix -->
  <div class="form-group col-md-4">
    <label>Prefix<span class="text-danger" ></span></label>
    <select id="prefix" name="prefix" class="form-control">
      <option value="">Select Prefix</option>
      <option value="Dr" {{ old('prefix') == 'Dr' ? 'selected' : '' }}>Dr</option>
      <option value="Mr" {{ old('prefix') == 'Mr' ? 'selected' : '' }}>Mr</option>
      <option value="Mrs" {{ old('prefix') == 'Mrs' ? 'selected' : '' }}>Mrs</option>
      <option value="Master" {{ old('prefix') == 'Master' ? 'selected' : '' }}>Master</option>
      <option value="Ms" {{ old('prefix') == 'Ms' ? 'selected' : '' }}>Ms</option>
      <option value="B/O" {{ old('prefix') == 'B/O' ? 'selected' : '' }}>B/O</option>
      <option value="Baby" {{ old('prefix') == 'Baby' ? 'selected' : '' }}>Baby</option>
    </select>
    @error('prefix')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <!-- First Name -->
  <div class="form-group col-md-4">
    <label>Name <span class="text-danger">*</span></label>
    <input type="text" name="first_name" id="firstName" class="form-control" 
           placeholder="First Name" 
           value="{{ old('first_name') }}">
    @error('first_name')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <!-- Middle Name -->
  <div class="form-group col-md-4">
    <label>Middle Name</label>
    <input type="text" name="middle_name"  id="middleName"  class="form-control" 
           placeholder="Middle Name" 
           value="{{ old('middle_name') }}">
    @error('middle_name')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <!-- Surname -->
  <div class="form-group col-md-4">
    <label>Surname</label>
    <input type="text" name="surname"  id="lastName"  class="form-control" 
           placeholder="Surname" 
           value="{{ old('surname') }}">
    @error('surname')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <!-- Gender -->
  <div class="form-group col-md-4">
    <label>Gender <span class="text-danger">*</span></label>
    <select id="gender" name="gender" class="form-control">
      <option value="">Select Gender</option>
      <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
      <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
      <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
    </select>
    @error('gender')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <!-- Age -->
<div class="form-group col-md-4">
    <label>Age <span class="text-danger">*</span></label>

    <div class="input-group">
        <!-- Number field -->
        <input type="number" name="age" class="form-control" 
               placeholder="Enter Age" min="0"
               value="{{ old('age') }}">

        <!-- Dropdown attached -->
        <select class="form-control" name="age_unit" style="max-width: 120px;">
            <option value="">Select</option>
            <option value="day" {{ old('age_unit') == 'day' ? 'selected' : '' }}>Day</option>
            <option value="month" {{ old('age_unit') == 'month' ? 'selected' : '' }}>Month</option>
            <option value="year" {{ old('age_unit') == 'year' ? 'selected' : '' }}>Year</option>
        </select>
    </div>

    <!-- Move errors BELOW the input-group -->
    @error('age')
        <div class="text-danger">{{ $message }}</div>
    @enderror

    @error('age_unit')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

    <!-- Hospital -->
  <div class="form-group col-md-4">
    <label>Hospital <span class="text-danger">*</span></label>
    <div class="input-group">

<!-- Dropdown -->
<select class="form-control hospital-select" name="hospital" id="hospitalSelect"
    style="height:20px !important; line-height:30px; padding:2px 8px; font-size:14px;">
    <option value="">-- Select Hospital --</option>
    @foreach($hospitals as $hospital)
        <option value="{{ $hospital->name }}" {{ old('hospital') == $hospital->name ? 'selected' : '' }}>
            {{ $hospital->name }}
        </option>
    @endforeach
</select>
 <div class="input-group-append">
<button type="button" class="btn btn-danger" onclick="openHospitalModal()">
  <i class="fa fa-plus text-white"></i>
</button>
      </div>
    </div>
    @error('hospital')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>
  <div class="form-group col-md-4">
    <label>Dr.Name </label>
<input type="text" 
       name="dr_name" 
       id="dr_name" 
       class="form-control" 
       placeholder="Enter Dr Name" 
       value="{{ old('dr_name') }}" 
       >

    @error('dr_name')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <!-- Transfusion Indication -->
  <div class="form-group col-md-4">
    <label>Transfusion Indication <span class="text-danger">*</span></label>
<select class="form-control" name="transfusion_indication">
    <option value="">--Select Transfusion Indication--</option>
  <option value="ANEMIA" {{ old('transfusion_indication') == 'ANEMIA' ? 'selected' : '' }} selected>Anemia</option>
  <option value="BLOOD_LOSS" {{ old('transfusion_indication') == 'BLOOD_LOSS' ? 'selected' : '' }}>Blood Loss</option>
  <option value="COVID_19_POSITIVE" {{ old('transfusion_indication') == 'COVID_19_POSITIVE' ? 'selected' : '' }}>Covid 19 Positive</option>
  <option value="EXCHANGE_TRANSFUSION" {{ old('transfusion_indication') == 'EXCHANGE_TRANSFUSION' ? 'selected' : '' }}>Exchange Transfusion</option>
  <option value="HYPOPROTEINAEMEA" {{ old('transfusion_indication') == 'HYPOPROTEINAEMEA' ? 'selected' : '' }}>Hypoproteinaemea</option>
  <option value="OPERATION" {{ old('transfusion_indication') == 'OPERATION' ? 'selected' : '' }}>Operation</option>
  <option value="PLANNED_SURGERY" {{ old('transfusion_indication') == 'PLANNED_SURGERY' ? 'selected' : '' }}>Planned Surgery</option>
  <option value="THALESEMIA" {{ old('transfusion_indication') == 'THALESEMIA' ? 'selected' : '' }}>Thalesemia</option>
  <option value="THROBOCYTOPENIA" {{ old('transfusion_indication') == 'THROBOCYTOPENIA' ? 'selected' : '' }}>Throbocytopenia</option>
</select>

    @error('transfusion_indication')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>

  <!-- Mobile Number -->
  <div class="form-group col-md-4">
    <label>Mobile Number <span class="text-danger">*</span></label>
<input type="tel" 
       name="mobile_number" 
       id="mobile" 
       class="form-control" 
       placeholder="Enter Mobile Number" 
       value="{{ old('mobile_number') }}" 
       pattern="^\d{10}$" 
       maxlength="10" 
       inputmode="numeric" >

    @error('mobile_number')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>


  <div class="col-md-12">
    <label><strong>Component Details</strong></label>
    <div class="table-responsive">
    <table class="table table-striped table-bordered no-wrap" id="componentTable">
      <thead>
        <tr>
          <th>Component</th>
          <th>Quantity</th>
          <th>Volume(ml)</th>
          <th>Testing</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <!-- Component -->
          <td>
    <select class="form-control" id="componentSerach" name="components[0][component]">
        <option value="">-- Select Component --</option>

        @foreach($componentPrices as $component => $price)
            <option value="{{ $component }}"
                {{ old('components.0.component') == $component ? 'selected' : '' }}>
                {{ $component }} 
            </option>
        @endforeach
    </select>

    <input type="hidden"
           name="components[0][component_price]"
           class="component-price"
           value="0">

    @error('components.0.component')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</td>

          <!-- Quantity -->
          <td>
            <select class="form-control" name="components[0][quantity]" >
              @for($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}" {{ old('components.0.quantity') == $i ? 'selected' : '' }}>{{ $i }}</option>
              @endfor
            </select>
            @error('components.0.quantity')
    <div class="text-danger">{{ $message }}</div>
  @enderror
          </td>

          <!-- Volume -->
          <td>
            <input type="text" class="form-control" name="components[0][volume]" value="{{ old('components.0.volume') }}" placeholder="Volume">
          </td>

          <!-- Testing -->
       <td>
    <select class="form-control" name="components[0][testing]">
        <option value="">-- Select Testing --</option>

        @foreach($testingPrices as $testing => $price)
            <option value="{{ $testing }}"
                {{ old('components.0.testing') == $testing ? 'selected' : '' }}>
                {{ $testing }} 
            </option>
        @endforeach

        <option value="NA"
            {{ old('components.0.testing') == 'NA' ? 'selected' : '' }}>
            NA
        </option>
    </select>

    <input type="hidden"
           name="components[0][testing_price]"
           class="testing-price"
           value="0">

    @error('components.0.testing')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</td>

          <!-- Action -->
          <td class="text-center">
            <button type="button" class="btn btn-primary btn-sm addRow"><i class="fa fa-plus text-white"></i></button>
          </td> 
        </tr>
      </tbody>
    </table>
    </div>
  </div>

       <div class="form-group col-md-4">
    <label>Component Charges</label>
    <input type="text" id="componentAmount" name="component_amount" 
           value="{{ old('component_amount', 0) }}" 
           class="form-control" readonly>
    @error('component_amount')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>
  
    <!-- Testing Amount -->
  <div class="form-group col-md-4">
    <label>Testing Charges</label>
    <input type="text" id="testingAmount" name="testing_amount" 
           value="{{ old('testing_amount', 0) }}" 
           class="form-control" readonly>
    @error('testing_amount')
      <div class="text-danger">{{ $message }}</div>
    @enderror
  </div>
    <div class="form-group col-md-4">
        <label>Discount</label>
        <input type="number" id="discount" name="discount" value="0" class="form-control">
        @error('discount')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
     <div class="form-group col-md-4">
        <label>Total Amount to be Paid</label>
        <input type="text" id="totalAmount" name="total_amount" value="0" class="form-control font-weight-bold" readonly>
        @error('total_amount')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Payment Mode -->
    <div class="form-group col-md-4">
        <label>Payment Mode <span class="text-danger">*</span></label>
        <select class="form-control" name="payment_mode">
            <option value="Cash">Cash</option>
            <option value="Online">Online</option>
        </select>
        @error('payment_mode')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    
<div class="form-group col-md-4">
    <label>Donor Type</label>
    <select id="donor_type" name="donor_type" class="form-control">
        <option value="">Select Donor Type</option>

        <option value="Voluntary" {{ old('donor_type') == 'Voluntary' ? 'selected' : '' }}>
            Voluntary
        </option>

        <option value="Replacement" {{ old('donor_type') == 'Replacement' ? 'selected' : '' }}>
            Replacement
        </option>
    </select>

    @error('donor_type')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>


     <div class="form-group col-md-4">
        <label>Referred By</label>
        <input type="text" id="referred_by" name="referred_by" Placeholder="Referred By" class="form-control">
        @error('referred_by')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
   <div class="form-group col-md-4">
    <label>Coupon Code</label>
    <input type="text"
           id="coupon_code"
           name="coupon_code"
           maxlength="8"
           class="form-control"
           placeholder="Coupon Code">

    <small id="couponMessage" class="d-block mt-1"></small>
     @error('coupon_code')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

  </div>

  <!-- Buttons -->
<div class="row">
  <div class="col-md-12 text-right">
    <button type="submit" id="" class="btn btn-primary">Submit</button>
    <a href="{{ route('patient.index', ['company' => $company]) }}" class="btn btn-dark">Back</a>

  </div>
</div>
</form>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
            </div>
            
            <!-- Add Hospital Modal -->

<!-- Add Hospital Modal -->
<div class="modal fade" id="addHospitalModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add New Hospital</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
    <div class="form-group">
        <label for="newHospitalName">Hospital Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="newHospitalName" placeholder="Enter Hospital Name">
    </div>

<!--    <div class="form-group">-->
<!--    <label for="newHospitalMobileNo">Hospital Mobile No <span class="text-danger">*</span></label>-->
<!--    <input type="tel" -->
<!--           class="form-control" -->
<!--           id="newHospitalMobileNo" -->
<!--           name="hospital_mobile_no"-->
<!--           placeholder="Enter Hospital Mobile No"-->
<!--           minlength="10"-->
<!--           maxlength="10"-->
<!--           pattern="[0-9]{10}"-->
<!--           oninput="this.value = this.value.replace(/[^0-9]/g, '')">-->
<!--</div>-->
<div class="form-group">
    <label for="newHospitalMobileNo">
        Hospital Mobile No <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        class="form-control"
        id="newHospitalMobileNo"
        name="hospital_mobile_no"
        placeholder="Enter Hospital Mobile No"
        maxlength="10"
        onkeyup="allowOnlyTenDigits(this)"
        inputmode="numeric"
        autocomplete="off"
    >
</div>



    <div class="form-group">
        <label for="newHospitalAddress">Hospital Address <span class="text-danger">*</span></label>
        <textarea class="form-control" id="newHospitalAddress" placeholder="Enter Hospital Address"></textarea>
    </div>
</div>


      <div class="modal-footer">
           <button type="button" class="btn btn-primary" id="saveHospitalBtn">Save</button>
        <button type="button" class="btn btn-dark" data-dismiss="modal">Cancel</button>
       
      </div>

    </div>
  </div>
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
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$('#coupon_code').on('keyup', function () {

    let input = $(this);
    let code  = input.val().trim();
    let msg   = $('#couponMessage');

    // 🔄 Reset styles while typing
    input.removeClass('text-success text-danger border-success border-danger');
    msg.text('').removeClass('text-success text-danger');

    // Only check when exactly 8 characters
    if (code.length !== 8) return;

    $.ajax({
        url: "{{ route('coupon.check', $company) }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            coupon_code: code
        },
        success: function (res) {

            if (res.valid) {
                // ✅ GREEN
                input
                    .addClass('text-success border-success');

                msg
                    .addClass('text-success')
                    .html(`<strong>Camp:</strong> ${res.camp_name}`);
            } else {
                // ❌ RED
                input
                    .addClass('text-danger border-danger');

                msg
                    .addClass('text-danger')
                    .text(res.message);
            }
        },
        error: function () {
            input.addClass('text-danger border-danger');
            msg.addClass('text-danger').text('Something went wrong');
        }
    });
});
</script>


<script>
$(document).ready(function () {

    const componentPrices = @json($componentPrices);
    const testingPrices   = @json($testingPrices);

    function priceNotDefinedAlert(type, name) {
        Swal.fire({
            icon: 'warning',
            title: 'Pricing Not Defined',
            html: `
                <strong>${name}</strong> (${type})<br><br>
                Price is not defined for this blood bank.<br>
                Please add pricing before proceeding.
            `,
            confirmButtonText: 'OK',
            confirmButtonColor: '#d33',
            allowOutsideClick: false
        });
    }

    function calculateAmount() {
        let componentTotal = 0;
        let testingTotal   = 0;

        let requestType = $('#requestType').val() || '';
        let discount    = parseFloat($('#discount').val()) || 0;

        const freeTypes = ['THALESEMIA', 'SICKEL_CELL', 'HAEMOPHILIA'];
        const isFreeCase = freeTypes.includes(requestType);

        let hasError = false;

        $("#componentTable tbody tr").each(function () {
            let row = $(this);

            let component = row.find("select[name*='[component]']").val();
            let testing   = row.find("select[name*='[testing]']").val();
            let quantity  = parseInt(row.find("select[name*='[quantity]']").val()) || 1;

            /* ================= COMPONENT VALIDATION ================= */

            // 🔴 Show alert if price missing EXCEPT free PRBC
            if (
                component &&
                !(component in componentPrices) &&
                !(isFreeCase && component === 'PRBC')
            ) {
                priceNotDefinedAlert('Component', component);
                row.find("select[name*='[component]']").val('');
                hasError = true;
                return false; // break loop
            }

            /* ================= TESTING VALIDATION ================= */

            if (testing && testing !== 'NA' && !(testing in testingPrices)) {
                priceNotDefinedAlert('Testing', testing);
                row.find("select[name*='[testing]']").val('');
                hasError = true;
                return false; // break loop
            }

            /* ================= PRICE CALCULATION ================= */

            let compPrice = 0;

            // ✅ PRBC free only for special request types
            if (isFreeCase && component === 'PRBC') {
                compPrice = 0;
            } else {
                compPrice = componentPrices[component] || 0;
            }

            let testPrice = (testing === 'NA') ? 0 : (testingPrices[testing] || 0);

            row.find(".component-price").val(compPrice);
            row.find(".testing-price").val(testPrice);

            componentTotal += compPrice * quantity;
            testingTotal   += testPrice * quantity;
        });

        if (hasError) {
            $("#componentAmount").val('0.00');
            $("#testingAmount").val('0.00');
            $("#totalAmount").val('0.00');
            return;
        }

        $("#componentAmount").val(componentTotal.toFixed(2));
        $("#testingAmount").val(testingTotal.toFixed(2));

        let grossTotal = componentTotal + testingTotal;

        if (discount > grossTotal) {
            discount = grossTotal;
            $("#discount").val(discount);
        }

        $("#totalAmount").val((grossTotal - discount).toFixed(2));
    }

    /* ================= EVENTS ================= */

    $(document).on("change", "#requestType, #componentTable select", calculateAmount);
    $(document).on("input", "#discount", calculateAmount);
    $(document).on("click", ".addRow, .removeRow", function () {
        setTimeout(calculateAmount, 50);
    });

    calculateAmount();
});
</script>



<script>
  document.getElementById('requestType').addEventListener('change', function () {
    document.getElementById('neonateFields').classList.toggle('hidden', this.value !== 'NEONATE');
  });
</script>
<script>
function allowOnlyTenDigits(input) {
    // Remove all non-numeric characters
    input.value = input.value.replace(/\D/g, '');

    // Limit to 10 digits only
    if (input.value.length > 10) {
        input.value = input.value.slice(0, 10);
    }
}
</script>

<script>
    
$(document).ready(function () {
    let rowIndex = 1;


    // ✅ Add row
let rowIndex = 0; // Make sure this is declared outside

// Remove previous bindings and attach new
$(document).off("click", ".addRow").on("click", ".addRow", function () {
    let newRow = `
    <tr>
      <td>
        <select class="form-control" name="components[${rowIndex}][component]" required>
          <option value="">-- Select Component --</option>
          ${Object.keys(componentPrices).map(c => `<option value="${c}">${c}</option>`).join("")}
        </select>
      </td>
      <td>
        <select class="form-control" name="components[${rowIndex}][quantity]" required>
          ${[...Array(10).keys()].map(i => `<option value="${i+1}">${i+1}</option>`).join("")}
        </select>
      </td>
      <td>
        <input type="text" class="form-control" name="components[${rowIndex}][volume]" placeholder="Volume">
      </td>
      <td>
        <select class="form-control" name="components[${rowIndex}][testing]" required>
          <option value="">-- Select Testing --</option>
          ${Object.keys(testingPrices).map(t => `<option value="${t}">${t}</option>`).join("")}
        </select>
      </td>
      <td class="text-center">
       <button type="button" class="btn btn-dark btn-sm removeRow">   <i class="fa fa-times text-white"></i></button>

 
      </td>
    </tr>`;
    $("#componentTable tbody").append(newRow);
    rowIndex++;
});


    // ✅ Remove row
    $(document).on("click", ".removeRow", function () {
        $(this).closest("tr").remove();
        calculateAmount(); // recalc after removal
    });

    // ✅ Recalculate whenever something changes
    $(document).on("change", "#componentTable select", calculateAmount);

    // Initial calc
    calculateAmount();
});
</script>
<script>
// $(document).ready(function () {

// const componentPrices = @json($componentPrices);
//     const testingPrices = @json($testingPrices);
    
//     // ✅ Calculation function
//     function calculateAmount() {
//         let compAmount = 0;
//         let testAmount = 0;

//         let requestType = $('#requestType').val(); // if exists in form

//         $("#componentTable tbody tr").each(function () {
//             let component = $(this).find("select[name*='[component]']").val();
//             let quantity  = parseInt($(this).find("select[name*='[quantity]']").val()) || 1;
//             let testing   = $(this).find("select[name*='[testing]']").val();

//             // Component price
//             let compPrice = componentPrices[component] || 0;

//             // ✅ Free PRBC for special request types
//             if (component === 'PRBC' && ['THALESEMIA', 'SICKEL_CELL', 'HAEMOPHILIA'].includes(requestType)) {
//                 compPrice = 0;
//             }

//             compAmount += compPrice * quantity;

//             // Testing price
//             let testPrice = testingPrices[testing] || 0;
//           testAmount = (Number(testAmount) + Number(testPrice)).toFixed(2);

//         });

//         // Update totals
//       $("#componentAmount").val(Number(compAmount).toFixed(2));
//         $("#testingAmount").val((+testAmount).toFixed(2)); // removes string, ensures number
//       $("#totalAmount").val((parseFloat(compAmount) + parseFloat(testAmount)).toFixed(2));

//     }

//     // ✅ Trigger calc when dropdowns change
//     $(document).on("change", "#componentTable select", calculateAmount);

//     // ✅ Trigger calc on row removal
//     $(document).on("click", ".removeRow", calculateAmount);

//     // ✅ Initial calculation on page load
//     calculateAmount();
// });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
function priceNotDefinedAlert(type, name) {
    Swal.fire({
        icon: 'warning',
        title: 'Pricing Not Defined',
        html: `
            <strong>${name}</strong> (${type})<br><br>
            Price is not defined for this blood bank.<br>
            Please add pricing before proceeding.
        `,
        confirmButtonText: 'OK',
        confirmButtonColor: '#d33',
        allowOutsideClick: false
    });
}


    const componentPrices = @json($componentPrices);
    const testingPrices = @json($testingPrices);

    // ✅ Main total calculation
    // function calculateAmount() {
    //     let compAmount = 0;
    //     let testAmount = 0;
    //     let requestType = $('#requestType').val() || '';

    //     $("#componentTable tbody tr").each(function () {
    //         let row = $(this);
    //         let component = row.find("select[name*='[component]']").val();
    //         let quantity  = parseInt(row.find("select[name*='[quantity]']").val()) || 1;
    //         let testing   = row.find("select[name*='[testing]']").val();

    //         let compPrice = componentPrices[component] || 0;
    //         let testPrice = testingPrices[testing] || 0;

    //         // ✅ Free PRBC for specific request types
    //         if (component === 'PRBC' && ['THALESEMIA', 'SICKEL_CELL', 'HAEMOPHILIA'].includes(requestType)) {
    //             compPrice = 0;
    //         }

    //         compAmount += compPrice * quantity;
    //         testAmount += testPrice * quantity;
    //     });

    //     // ✅ Update totals before discount
    //     $("#componentAmount").val(compAmount.toFixed(2));
    //     $("#testingAmount").val(testAmount.toFixed(2));

    //     // ✅ Apply discount automatically
    //     applyDiscount();
    // }
// function calculateAmount() {
//     let compAmount = 0;
//     let testAmount = 0;
//     let requestType = $('#requestType').val() || '';

//     let hasError = false;

//     $("#componentTable tbody tr").each(function () {
//         let row = $(this);

//         let component = row.find("select[name*='[component]']").val();
//         let quantity  = parseInt(row.find("select[name*='[quantity]']").val()) || 1;
//         let testing   = row.find("select[name*='[testing]']").val();

//         // ---------------- COMPONENT PRICE CHECK ----------------
//         if (component && !(component in componentPrices)) {
//             priceNotDefinedAlert('Component', component);
//             row.find("select[name*='[component]']").val('');
//             hasError = true;
//             return false; // break loop
//         }

//         // ---------------- TESTING PRICE CHECK ----------------
//         // ✅ Allow NA (no testing, no price)
//         if (testing && testing !== 'NA' && !(testing in testingPrices)) {
//             priceNotDefinedAlert('Testing', testing);
//             row.find("select[name*='[testing]']").val('');
//             hasError = true;
//             return false; // break loop
//         }

//         let compPrice = componentPrices[component] || 0;

//         // ✅ NA → price = 0
//         let testPrice = (testing === 'NA') ? 0 : (testingPrices[testing] || 0);

//         // ✅ Free PRBC rule
//         if (
//             component === 'PRBC' &&
//             ['THALESEMIA', 'SICKEL_CELL', 'HAEMOPHILIA'].includes(requestType)
//         ) {
//             compPrice = 0;
//         }

//         compAmount += compPrice * quantity;
//         testAmount += testPrice * quantity;
//     });

//     // ❌ Stop calculation if error exists
//     if (hasError) {
//         $("#componentAmount").val('0.00');
//         $("#testingAmount").val('0.00');
//         $("#totalAmount").val('0.00');
//         return;
//     }

//     // ✅ Update totals
//     $("#componentAmount").val(compAmount.toFixed(2));
//     $("#testingAmount").val(testAmount.toFixed(2));

//     applyDiscount();
// }


    // ✅ Apply discount in rupees
    function applyDiscount() {
        let total = parseFloat($("#componentAmount").val() || 0) + parseFloat($("#testingAmount").val() || 0);
        let discount = parseFloat($("#discount").val() || 0);

        // Prevent discount greater than total
        if (discount > total) {
            discount = total;
            $("#discount").val(discount);
        }

        let finalAmount = total - discount;
        $("#totalAmount").val(finalAmount.toFixed(2));
    }

    // ✅ Trigger discount when user types in discount box
    $(document).on("input", "#discount", applyDiscount);

    // ✅ Trigger recalculation on dropdown changes
    $(document).on("change", "#componentTable select", calculateAmount);

    // ✅ Trigger recalculation when rows are removed or added
    $(document).on("click", ".addRow, .removeRow", function () {
        setTimeout(calculateAmount, 100); // small delay to ensure DOM updates
    });

    // ✅ Initial calculation on load
    calculateAmount();

});
</script>


<script>
// $(document).ready(function () {
//     let rowIndex = 1;

//     // ✅ All component options (copied from your table dropdown)
//     const componentOptions = `
//         <option value="">-- Select Component --</option>
//         <option value="PRBC">PRBC</option>
//         <option value="WHB">WHB</option>
//         <option value="WB_ALIQUOT-A">WB ALIQUOT-A</option>
//         <option value="WB_ALIQUOT-B">WB ALIQUOT-B</option>
//         <option value="WB_ALIQUOT-C">WB ALIQUOT-C</option>
//         <option value="WB_ALIQUOT-D">WB ALIQUOT-D</option>
//         <option value="SDP">SDP</option>
//         <option value="SDP-1">SDP-1</option>
//         <option value="SDP-2">SDP-2</option>
//         <option value="COV-CVP">COV-CVP</option>
//         <option value="COV-CVP-1">COV-CVP-1</option>
//         <option value="COV-CVP-2">COV-CVP-2</option>
//         <option value="PRP">PRP</option>
//         <option value="PRBC_ALIQUOT-A">PRBC ALIQUOT-A</option>
//         <option value="PRBC_ALIQUOT-B">PRBC ALIQUOT-B</option>
//         <option value="PRBC_ALIQUOT-C">PRBC ALIQUOT-C</option>
//         <option value="PRBC_ALIQUOT-D">PRBC ALIQUOT-D</option>
//         <option value="RDP">RDP</option>
//         <option value="RDP_ALIQUOT-A">RDP ALIQUOT-A</option>
//         <option value="RDP_ALIQUOT-B">RDP ALIQUOT-B</option>
//         <option value="FFP">FFP</option>
//         <option value="FFP_ALIQUOT-A">FFP ALIQUOT-A</option>
//         <option value="FFP_ALIQUOT-B">FFP ALIQUOT-B</option>
//         <option value="LD-PRBC">LD-PRBC</option>
//         <option value="LD-PRBC_ALIQUOT-A">LD-PRBC ALIQUOT-A</option>
//         <option value="LD-PRBC_ALIQUOT-B">LD-PRBC ALIQUOT-B</option>
//         <option value="LD-PRBC_ALIQUOT-C">LD-PRBC ALIQUOT-C</option>
//         <option value="LD-PRBC_ALIQUOT-D">LD-PRBC ALIQUOT-D</option>
//     `;

//     // ✅ Testing options
//     const testingOptions = `
//         <option value="">-- Select Testing --</option>
//         <option value="CHEMI">CHEMI</option>
//         <option value="CLIA">CLIA</option>
//         <option value="NAT">NAT</option>
//         <option value="MIS_CHARGE">MIS CHARGE</option>
//         <option value="COV_ANTIBODY">COV ANTIBODY</option>
//         <option value="NA">NA</option>
//     `;

//     // Add row
//   $(document).on("click", ".addRow", function () {
//     let newRow = `
//     <tr>
//       <!-- Component -->
//       <td>
//         <select class="form-control" name="components[${rowIndex}][component]" required>
//           ${componentOptions}
//         </select>
//       </td>

//       <!-- Quantity -->
//       <td>
//         <select class="form-control" name="components[${rowIndex}][quantity]" required>
//           ${[...Array(10).keys()].map(i => `<option value="${i+1}">${i+1}</option>`).join('')}
//         </select>
//       </td>

//       <!-- Volume -->
//       <td>
//         <input type="text" class="form-control" name="components[${rowIndex}][volume]" placeholder="Volume">
//       </td>

//       <!-- Testing -->
//       <td>
//         <select class="form-control" name="components[${rowIndex}][testing]" required>
//           ${testingOptions}
//         </select>
//       </td>

//       <!-- Hidden Prices (per-row, not multiplied by qty) -->
//       <td style="display:none;">
//         <input type="text" name="components[${rowIndex}][component_price]" class="component-price" value="0">
//         <input type="text" name="components[${rowIndex}][testing_price]" class="testing-price" value="0">
//       </td>

//       <!-- Action -->
//       <td class="text-center">
//         <button type="button" class="btn btn-dark btn-sm removeRow">
//           <i class="fa fa-times text-white"></i>
//         </button>
//       </td>
//     </tr>
//     `;
//     $("#componentTable tbody").append(newRow);
//     rowIndex++;
// });


//     // Remove row
//     $(document).on("click", ".removeRow", function () {
//         $(this).closest("tr").remove();
//         calculateAmount();
//     });
// });
</script>
<script>
$(document).ready(function () {
    let rowIndex = 1;

    // ✅ Prices from backend
    const componentPrices = @json($componentPrices);
    const testingPrices = @json($testingPrices);

    // ✅ Component dropdown
    const componentOptions = `
        <option value="">-- Select Component --</option>
        ${Object.keys(componentPrices).map(c => `<option value="${c}">${c}</option>`).join('')}
    `;

    // ✅ Testing dropdown
    const testingOptions = `
        <option value="">-- Select Testing --</option>
        ${Object.keys(testingPrices).map(t => `<option value="${t}">${t}</option>`).join('')}
    `;

    // ✅ Calculate totals
    // function calculateAmount() {
    //     let compAmount = 0;
    //     let testAmount = 0;
    //     let requestType = $('#requestType').val() || '';

    //     $("#componentTable tbody tr").each(function () {
    //         let row = $(this);
    //         let component = row.find("select[name*='[component]']").val();
    //         let quantity  = parseInt(row.find("select[name*='[quantity]']").val()) || 1;
    //         let testing   = row.find("select[name*='[testing]']").val();

    //         let compPrice = componentPrices[component] || 0;
    //         let testPrice = testingPrices[testing] || 0;

    //         // Free PRBC rule
    //         if (component === 'PRBC' && ['THALESEMIA', 'SICKEL_CELL', 'HAEMOPHILIA'].includes(requestType)) {
    //             compPrice = 0;
    //         }

    //         // Update hidden fields
    //         row.find(".component-price").val(compPrice);
    //         row.find(".testing-price").val(testPrice);

    //         // Multiply prices by quantity
    //         compAmount += compPrice * quantity;
    //         testAmount += testPrice * quantity;
    //     });

    //     // Update totals
    //     $("#componentAmount").val(compAmount.toFixed(2));
    //     $("#testingAmount").val(testAmount.toFixed(2));
    //     $("#totalAmount").val((compAmount + testAmount).toFixed(2));
    // }

    // ✅ Add new row
    $(document).on("click", ".addRow", function () {
        let newRow = `
        <tr>
            <!-- Component -->
            <td>
                <select class="form-control" name="components[${rowIndex}][component]" required>
                    ${componentOptions}
                </select>
            </td>

            <!-- Quantity -->
            <td>
                <select class="form-control" name="components[${rowIndex}][quantity]" required>
                    ${[...Array(10).keys()].map(i => `<option value="${i+1}">${i+1}</option>`).join('')}
                </select>
            </td>

            <!-- Volume -->
            <td>
                <input type="text" class="form-control" name="components[${rowIndex}][volume]" placeholder="Volume">
            </td>

            <!-- Testing -->
            <td>
                <select class="form-control" name="components[${rowIndex}][testing]" required>
               
                    ${testingOptions}
                     <option value="NA">NA</option>
                </select>
            </td>

            <!-- Hidden price fields -->
            <td style="display:none;">
                <input type="hidden" name="components[${rowIndex}][component_price]" class="component-price" value="0">
                <input type="hidden" name="components[${rowIndex}][testing_price]" class="testing-price" value="0">
            </td>

            <!-- Action -->
            <td class="text-center">
                <button type="button" class="btn btn-dark btn-sm removeRow">
                    <i class="fa fa-times text-white"></i>
                </button>
            </td>
        </tr>`;
        $("#componentTable tbody").append(newRow);
        rowIndex++;
        calculateAmount();
    });

    // ✅ Remove row and recalc
    $(document).on("click", ".removeRow", function () {
        $(this).closest("tr").remove();
        calculateAmount();
    });

    // ✅ Recalculate on any dropdown change
    $(document).on("change", "#componentTable select", calculateAmount);

    // ✅ Initial total calculation
    calculateAmount();
});
</script>

<script>
$(document).ready(function () {

    const componentPrices = @json($componentPrices);
    const testingPrices = @json($testingPrices);

    // ✅ Update per-row component and testing prices
    // function updateRowPrices() {
    //     $("#componentTable tbody tr").each(function () {
    //         let row = $(this);
    //         let component = row.find("select[name*='[component]']").val();
    //         let testing   = row.find("select[name*='[testing]']").val();

    //         let compPrice = componentPrices[component] || 0;
    //         let testPrice = testingPrices[testing] || 0;

    //         row.find(".component-price").val(compPrice);
    //         row.find(".testing-price").val(testPrice);
    //     });

    //     // After updating row prices, recalculate total
    //     calculateTotal();
    // }

    // ✅ Calculate total + discount
    // function calculateTotal() {
    //     let total = 0;

    //     $("#componentTable tbody tr").each(function () {
    //         let row = $(this);
    //         let compPrice = parseFloat(row.find(".component-price").val()) || 0;
    //         let testPrice = parseFloat(row.find(".testing-price").val()) || 0;
    //         let quantity  = parseInt(row.find("select[name*='[quantity]']").val()) || 1;

    //         total += (compPrice + testPrice) * quantity;
    //     });

    //     // Apply discount after computing total
    //     applyDiscount(total);
    // }

    // ✅ Apply discount in rupees
    function applyDiscount(total = 0) {
        let discount = parseFloat($("#discount").val()) || 0;

        // Prevent discount greater than total
        if (discount > total) {
            discount = total;
            $("#discount").val(discount);
        }

        let finalAmount = total - discount;
        $("#totalAmount").val(finalAmount.toFixed(2));
    }

    // ✅ Discount field listener
    $(document).on("input", "#discount", function () {
        calculateTotal();
    });

    // ✅ Recalculate on change or row updates
    $(document).on("change", "#componentTable select[name*='[component]'], #componentTable select[name*='[testing]'], #componentTable select[name*='[quantity]']", updateRowPrices);
    $(document).on("click", ".addRow, .removeRow", function () {
        setTimeout(updateRowPrices, 100);
    });

    // ✅ Initial load
    updateRowPrices();

});
</script>




<script>
  function selectHospital(name, mobile, address) {
    // ✅ Set selected hospital name in dropdown
    document.getElementById('hospitalDropdown').innerText = name;

    // ✅ Save full details in hidden input (JSON for later use)
    document.getElementById('selectedHospital').value = JSON.stringify({
      name: name,
      mobile: mobile,
      address: address
    });
  }

  function openHospitalModal() {
    $('#addHospitalModal').modal('show');
  }

  document.getElementById('saveHospitalBtn').addEventListener('click', function () {
    let hospitalName   = document.getElementById('newHospitalName').value.trim();
    let hospitalMobile = document.getElementById('newHospitalMobileNo').value.trim();
    let hospitalAddr   = document.getElementById('newHospitalAddress').value.trim();

    if (!hospitalName) {
      alert("Please enter hospital name");
      return;
    }
    if (!hospitalMobile) {
      alert("Please enter hospital mobile no");
      return;
    }
    if (!hospitalAddr) {
      alert("Please enter hospital address");
      return;
    }

    // ✅ Add new hospital as dropdown item
    let menu = document.querySelector('#hospitalDropdown + .dropdown-menu');
    let newItem = document.createElement('a');
    newItem.className = "dropdown-item";
    newItem.href = "#";
    newItem.innerText = hospitalName + " (" + hospitalMobile + ")";
    newItem.onclick = () => selectHospital(hospitalName, hospitalMobile, hospitalAddr);
    menu.insertBefore(newItem, menu.querySelector('.dropdown-divider'));

    // ✅ Auto select new hospital
    selectHospital(hospitalName, hospitalMobile, hospitalAddr);

    // ✅ Close modal and reset fields
    $('#addHospitalModal').modal('hide');
    document.getElementById('newHospitalName').value = "";
    document.getElementById('newHospitalMobileNo').value = "";
    document.getElementById('newHospitalAddress').value = "";
  });
</script>


<script>
  function generateUniqueNo() {
    const year = new Date().getFullYear().toString().slice(-2); // Get last 2 digits of year
    const randomNum = Math.floor(1000 + Math.random() * 9000);  // Random 4-digit number
    return `PVBC-${year}-${randomNum}`;
  }

  // Set placeholder with unique number
  document.getElementById("uniqueNo").placeholder = generateUniqueNo();

  // If you want to set value instead of placeholder:
  // document.getElementById("uniqueNo").value = generateUniqueNo();
</script>
<script>
  document.getElementById("prefix").addEventListener("change", function () {
    const genderSelect = document.getElementById("gender");
    const prefix = this.value;

    if (prefix === "Mr" || prefix === "Master" || prefix === "Dr") {
      genderSelect.value = "Male";
    } 
    else if (prefix === "Ms" || prefix === "Mrs" || prefix === "Baby") {
      genderSelect.value = "Female";
    } 
    else if (prefix === "B/O") {
      genderSelect.value = ""; // Cannot determine gender for B/O
    }
    else {
      genderSelect.value = "";
    }
  });
</script>

<script>
let company = "{{ $company }}"; // use this as a route parameter

function openHospitalModal() {
    $('#addHospitalModal').modal('show');
}

$('#saveHospitalBtn').click(function() {
    let name = $('#newHospitalName').val();
    let mobile = $('#newHospitalMobileNo').val();
    let address = $('#newHospitalAddress').val();
    if (!name) {
        alert('Please enter hospital name.');
        return;
    }
     if (!mobile) {
        alert('Please enter hospital mobile no.');
        return;
    }
     if (!address) {
        alert('Please enter hospital address.');
        return;
    }

    $.ajax({
        url: "/{{ $company }}/hospitals", // pass company in route
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            name: name,
            mobile:mobile,
            address:address
        },
        success: function(response) {
            if (response.success) {
                // Append to dropdown
                $('#hospitalSelect').append(
                    `<option value="${response.hospital.name}" selected>${response.hospital.name}</option>`
                );
                $('#addHospitalModal').modal('hide');
                $('#newHospitalName').val('');
                $('#newHospitalMobileNo').val('');
                $('#newHospitalAddress').val('');
            }
        },
        error: function(xhr) {
            alert(xhr.responseJSON.errors.name[0]);
        }
    });
});

// Load hospitals for this company
function loadHospitals() {
    $.get(`/{{ $company }}/hospitals/list`, function(data) {
        $('#hospitalSelect').empty().append('<option value="">-- Select Hospital --</option>');
        data.forEach(h => {
            $('#hospitalSelect').append(`<option value="${h.name}">${h.name}</option>`);
        });
    });
}

$(document).ready(function(){
    loadHospitals();
});
</script>
<script>
$(document).ready(function() {
    $('#hospitalSelect').select2({
        placeholder: "-- Select Hospital --",
        allowClear: true
    });
});
</script>
<script>
$(document).ready(function() {

    let company = "{{ $company }}"; // Blade variable for route parameter

    $('#requestType').change(function() {
        let type = $(this).val();

        // Only show dropdown for these 3 types
        if(['THALESEMIA', 'SICKEL_CELL', 'HAEMOPHILIA'].includes(type)) {
            $('#patientDropdownDiv').removeClass('hidden'); // show dropdown

            $.ajax({
                url: `/${company}/patients-by-disease`, 
                type: 'GET',
                data: { disease_name: type }, // send selected request_type
                success: function(data) {
                    $('#patientDropdown').empty().append('<option value="">-- Select Patient --</option>');
                    
                    // Populate dropdown with patient info + store details in data attributes
                    data.forEach(function(patient) {
                        $('#patientDropdown').append(
                            `<option value="${patient.id}" 
                                     data-firstname="${patient.first_name}" 
                                     data-middlename="${patient.middle_name || ''}" 
                                     data-lastname="${patient.last_name || ''}" 
                                     data-mobile="${patient.mobile || ''}">
                                ${patient.first_name} ${patient.middle_name ?? ''} ${patient.last_name ?? ''} (${patient.mobile})
                             </option>`
                        );
                    });
                },
                error: function(xhr) {
                    alert('Failed to load patients.');
                }
            });

        } else {
            // hide dropdown for other types
            $('#patientDropdownDiv').addClass('hidden'); 
            $('#patientDropdown').empty();
        }
    });

    // ✅ Auto-fill input fields when patient is selected
    // $('#patientDropdown').change(function() {
    //     let selected = $(this).find('option:selected');
    //      console.log('Selected patient:', selected.data()); // debug
    //     $('#firstName').val(selected.data('firstname') || '');
    //     $('#middleName').val(selected.data('middlename') || '');
    //     $('#lastName').val(selected.data('lastname') || '');
    //     $('#mobile').val(selected.data('mobile') || '');
    // });
    // 🔥 WORKS with Select2
$('#patientDropdown').on('select2:select change', function (e) {

    let selected = $(this).find('option:selected').data();

    console.log('Selected patient:', selected);

    $('#firstName').val(selected.firstname || '');
    $('#middleName').val(selected.middlename || '');
    $('#lastName').val(selected.lastname || '');
    $('#mobile').val(selected.mobile || '');

});

});
</script>

</body>


