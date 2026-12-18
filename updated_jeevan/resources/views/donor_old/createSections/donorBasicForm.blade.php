 <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

   <h4 class="card-title">Basic Details of Donor</h4>
                  <hr>  
<form id="donorBasicForm" action="{{ route('donors.store.basic', ['company' => $company]) }}" method="POST">
  @csrf
  <input type="hidden" name="donor_id" id="donor_id" value="{{ old('donor_id', $donor->id ?? '') }}">
    <input type="hidden" name="uniqueNo" value="{{$uniqueNo}}">
   


  <div class="row">
<div class="form-group col-md-4">
  <label>Search By Donor Name</label>
  <div class="input-group">
    <select class="form-control" name="search_by_donor_name" id="searchDonorName" style="width: 100%;">
      <option value="">-- Select Donor --</option>
    </select>
  </div>
</div>

  <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
  
  <input type="hidden" name="blood_bank_name" id="blood_bank_name" value="{{ $company}}">
  
   <div class="form-group col-md-4">
    <label>Type of Donor</label>
    <select class="form-control" name="donor_type" >
        <option value="">-- Select --</option>
        <option value="VOLUNTARY" {{ old('donor_type', $donor->donor_type ?? '') == 'VOLUNTARY' ? 'selected' : '' }}>Voluntary</option>
        <option value="REPLACEMENT" {{ old('donor_type', $donor->donor_type ?? '') == 'REPLACEMENT' ? 'selected' : '' }}>Replacement</option>
        <option value="WALK-IN" {{ old('donor_type', $donor->donor_type ?? '') == 'WALK-IN' ? 'selected' : '' }}>Walk-In</option>
        <option value="INHOUSE" {{ old('donor_type', $donor->donor_type ?? '') == 'INHOUSE' ? 'selected' : '' }}>Inhouse</option>
        <option value="CAMP" {{ old('donor_type', $donor->donor_type ?? '') == 'CAMP' ? 'selected' : '' }}>Camp</option>
    </select>
</div>


    <div class="form-group col-md-4">
      <label>Prefix<span class="text-danger">*</span></label>
      <select id="prefix" class="form-control" name="prefix">
        <option value="">Select Prefix</option>
        <option value="Dr" {{ old('prefix', $donor->prefix ?? '') == 'Dr' ? 'selected' : '' }}>Dr</option>
        <option value="Mr" {{ old('prefix', $donor->prefix ?? '') == 'Mr' ? 'selected' : '' }}>Mr</option>
        <option value="Mrs" {{ old('prefix', $donor->prefix ?? '') == 'Mrs' ? 'selected' : '' }}>Mrs</option>
        <option value="Ms" {{ old('prefix', $donor->prefix ?? '') == 'Ms' ? 'selected' : '' }}>Ms</option>
      </select>
    </div>

    <div class="form-group col-md-4">
      <label>First Name<span class="text-danger">*</span></label>
      <input type="text" class="form-control" name="first_name" placeholder="First Name" value="{{ old('first_name', $donor->first_name ?? '') }}" >
    </div>
    <div class="form-group col-md-4">
      <label>Middle Name</label>
      <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" value="{{ old('middle_name', $donor->middle_name ?? '') }}">
    </div>
    <div class="form-group col-md-4">
      <label>Last Name</label>
      <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{ old('last_name', $donor->last_name ?? '') }}">
    </div>

  <div class="form-group col-md-4">
    <label>Date of Birth</label>
    <input type="date" class="form-control" id="dob" name="dob"
        value="{{ old('dob', isset($donor->dob) ? $donor->dob->format('Y-m-d') : '') }}">
</div>

<div class="form-group col-md-4">
    <label>Age</label>
    <div class="input-group">
        <input type="number" class="form-control" id="age" name="age" placeholder="Age" min="0"
            value="{{ old('age', $donor->age ?? '') }}">
        <select class="form-control" name="age_type" style="max-width:120px;">
            <option value="year" {{ old('age_type', $donor->age_type ?? '') == 'year' ? 'selected' : '' }}>Year</option>
        </select>
    </div>
</div>

<script>
document.getElementById("dob").addEventListener("change", function () {
    let dob = new Date(this.value);
    let today = new Date();

    if (!isNaN(dob)) {
        let age = today.getFullYear() - dob.getFullYear();
        let m = today.getMonth() - dob.getMonth();

        // Adjust if birthday hasn't occurred yet this year
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age--;
        }

        document.getElementById("age").value = age;
    }
});
</script>

    <div class="form-group col-md-4">
      <label>Gender</label>
      <select id="gender" class="form-control" name="gender">
        <option value="">Select Gender</option>
        <option value="Male" {{ old('gender', $donor->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
        <option value="Female" {{ old('gender', $donor->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
        <option value="Other" {{ old('gender', $donor->gender ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
      </select>
    </div>

    <div class="form-group col-md-4">
      <label>Address</label>
      <textarea class="form-control" rows="2" name="address" placeholder="Enter Full Address">{{ old('address', $donor->address ?? '') }}</textarea>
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


        <div class="form-group col-md-4">
    <label>District <span class="text-danger">*</span></label>
    <select class="form-control" name="district" id="districtSelect">
        <option value="">-- Select District --</option>
    </select>
    @error('district')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>


    <div class="form-group col-md-4">
      <label>Mobile Number</label>
<input type="text" 
       class="form-control" 
       name="mobile" 
       placeholder="Enter 10-digit Mobile Number" 
       value="{{ old('mobile', $donor->mobile ?? '') }}" 
       pattern="^\d{10}$" 
       maxlength="10" 
       inputmode="numeric" >

    </div>
<!--<div class="form-group col-md-4">-->
<!--    <label>Last Donated</label>-->
<!--    <input type="date" class="form-control" -->
<!--           name="last_donated" id="last_donated"-->
<!--           value="{{ old('last_donated', isset($donor->last_donated) ? $donor->last_donated->format('Y-m-d') : '') }}">-->
    
<!--    <div id="lastDonatedError" class="text-danger mt-1" style="display:none;"></div>-->
<!--</div>-->
<div class="form-group col-md-4">
    <label>Last Donated</label>
    <input 
        type="date"
        class="form-control"
        name="last_donated"
        id="last_donated"
        max="{{ date('Y-m-d') }}"
        value="{{ old('last_donated', isset($donor->last_donated) ? $donor->last_donated->format('Y-m-d') : '') }}"
    >

    <div id="lastDonatedError" class="text-danger mt-1" style="display:none;"></div>
</div>



    <div class="form-group col-md-4">
      <label>Profession</label>
      <input type="text" class="form-control" name="profession" placeholder="Enter Profession" value="{{ old('profession', $donor->profession ?? '') }}">
    </div>

    <div class="form-group col-md-4">
      <label>Consent to Send SMS</label>
      <select class="form-control" name="consent_sms">
        <option value="Yes" {{ old('consent_sms', $donor->consent_sms ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
        <option value="No" {{ old('consent_sms', $donor->consent_sms ?? '') == 'No' ? 'selected' : '' }}>No</option>
      </select>
    </div>
    <div class="form-group col-md-4">
      <label>Consent to Call</label>
      <select class="form-control" name="consent_call">
        <option value="Yes" {{ old('consent_call', $donor->consent_call ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
        <option value="No" {{ old('consent_call', $donor->consent_call ?? '') == 'No' ? 'selected' : '' }}>No</option>
      </select>
    </div>
    <!--<div class="form-group col-md-4">-->
    <!--  <label>Willing to be a Donor For</label>-->
    <!--  <select class="form-control" name="donor_for">-->
    <!--         <option value="No" {{ old('donor_for', $donor->donor_for ?? '') == 'No' ? 'selected' : '' }}>No</option>-->
    <!--    <option value="APHERESIS" {{ old('donor_for', $donor->donor_for ?? '') == 'APHERESIS' ? 'selected' : '' }}>Apheresis</option>-->
    <!--    <option value="WHOLE BLOOD" {{ old('donor_for', $donor->donor_for ?? '') == 'WHOLE BLOOD' ? 'selected' : '' }}>Whole Blood</option>-->
    <!--    <option value="STEM CELL" {{ old('donor_for', $donor->donor_for ?? '') == 'STEM CELL' ? 'selected' : '' }}>Stem Cell</option>-->
    <!--    <option value="ALL" {{ old('donor_for', $donor->donor_for ?? '') == 'ALL' ? 'selected' : '' }}>All</option>-->
    <!--  </select>-->
    <!--</div>-->
<div class="form-group col-md-4">
    <label>Willing to be a Donor For</label>
    <select id="donorForSelect" class="form-control select2" name="donor_for[]" multiple="multiple">
        @php
            $selectedDonorFor = (array) old('donor_for', explode(',', $donor->donor_for ?? ''));
        @endphp

        <option value="No" {{ in_array('No', $selectedDonorFor) ? 'selected' : '' }}>No</option>
        <option value="APHERESIS" {{ in_array('APHERESIS', $selectedDonorFor) ? 'selected' : '' }}>Apheresis</option>
        <option value="WHOLE BLOOD" {{ in_array('WHOLE BLOOD', $selectedDonorFor) ? 'selected' : '' }}>Whole Blood</option>
        <option value="STEM CELL" {{ in_array('STEM CELL', $selectedDonorFor) ? 'selected' : '' }}>Stem Cell</option>
        <option value="ALL" {{ in_array('ALL', $selectedDonorFor) ? 'selected' : '' }}>All</option>
    </select>

  @error('donor_for')
  <div class="text-danger">{{ $message }}</div>
@enderror
@error('donor_for.*')
  <div class="text-danger">{{ $message }}</div>
@enderror
</div>




    <div class="form-group col-md-4">
      <label>Donor Approve</label>
      <select class="form-control" name="donor_approve">
        <option value="FIT" {{ old('donor_approve', $donor->donor_approve ?? '') == 'FIT' ? 'selected' : '' }}>Fit</option>
        <option value="UNFIT" {{ old('donor_approve', $donor->donor_approve ?? '') == 'UNFIT' ? 'selected' : '' }}>Unfit</option>
      </select>
    </div>
    <div class="form-group col-md-4">
      <label>Counselling By</label>
      <input type="text" class="form-control" name="counselling_by" placeholder="Technician Name" value="{{ old('counselling_by', $donor->counselling_by ?? '') }}">
    </div>
    <!--<div class="form-group col-md-4">-->
    <!--  <label>Donor Defer</label>-->
    <!--  <select class="form-control" name="donor_defer">-->
    <!--    <option value="TEMPORARY" {{ old('donor_defer', $donor->donor_defer ?? '') == 'TEMPORARY' ? 'selected' : '' }}>Temporary</option>-->
    <!--    <option value="PERMANENT" {{ old('donor_defer', $donor->donor_defer ?? '') == 'PERMANENT' ? 'selected' : '' }}>Permanent</option>-->
    <!--  </select>-->
    <!--</div>-->
  </div>

  <div class="text-right mt-3">
    <button type="submit" id="basicSaveBtn" class="btn btn-primary">Save & Next</button>
  </div>
</form>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.getElementById('last_donated').addEventListener('change', function () {
    const selectedDate = new Date(this.value);
    const today = new Date();
    today.setHours(0,0,0,0);

    if (selectedDate > today) {
        this.value = '';
        document.getElementById('lastDonatedError').innerText =
            'Future dates are not allowed.';
        document.getElementById('lastDonatedError').style.display = 'block';
    } else {
        document.getElementById('lastDonatedError').style.display = 'none';
    }
});
</script>


<script>
$(document).ready(function () {
    // Initialize Select2
    $('#donorForSelect').select2({
        placeholder: "Select donor types",
        width: '100%'
    });

    // Handle logic on change
    $('#donorForSelect').on('change', function () {
        let selected = $(this).val() || [];
        let allOptions = ["APHERESIS", "WHOLE BLOOD", "STEM CELL", "ALL"];
        let noOption = "No";

        // If "No" is selected — deselect all others and disable them
        if (selected.includes(noOption)) {
            $(this).val([noOption]).trigger('change.select2');

            // Disable other options
            $('#donorForSelect option').each(function () {
                if ($(this).val() !== noOption) {
                    $(this).prop('disabled', true);
                }
            });
        } 
        else {
            // Enable all options again
            $('#donorForSelect option').prop('disabled', false);

            // If "ALL" is selected — select all except "No"
            if (selected.includes("ALL")) {
                $(this).val(allOptions).trigger('change.select2');
            }
        }
    });

    // ✅ If page loads with “No” preselected — disable others
    if ($('#donorForSelect').val() && $('#donorForSelect').val().includes("No")) {
        $('#donorForSelect option').each(function () {
            if ($(this).val() !== "No") {
                $(this).prop('disabled', true);
            }
        });
    }
});
</script>
