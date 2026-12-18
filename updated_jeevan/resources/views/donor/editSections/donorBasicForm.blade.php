    <h4 class="card-title">Basic Details of Donor</h4>
                  <hr> 
 <form id="donorBasicForm" action="{{ route('donor.update', ['company' => $company, 'id' => $donor->id]) }}" method="POST">
    @csrf
                        <!--<input type="hidden" name="donor_id" id="donor_id" value="{{ $donor->id ?? '' }}">-->

                        <div class="row">
                          

                            <div class="form-group col-md-4">
                                <label>Type of Donor<span class="text-danger"> *</span></label>
                                <select class="form-control" name="donor_type" >
                                    <option value="">-- Select --</option>
                                    <option value="VOLUNTARY" {{ old('donor_type', $donor->donor_type) == 'VOLUNTARY' ? 'selected' : '' }}>Voluntary</option>
                                    <option value="REPLACEMENT" {{ old('donor_type', $donor->donor_type) == 'REPLACEMENT' ? 'selected' : '' }}>Replacement</option>
                                    <option value="WALK-IN" {{ old('donor_type', $donor->donor_type) == 'WALK-IN' ? 'selected' : '' }}>Walk-In</option>
                                    <option value="INHOUSE" {{ old('donor_type', $donor->donor_type) == 'INHOUSE' ? 'selected' : '' }}>Inhouse</option>
                                    <option value="CAMP" {{ old('donor_type', $donor->donor_type) == 'CAMP' ? 'selected' : '' }}>Camp</option>
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Prefix<span class="text-danger"> *</span></label>
                                <select id="prefix" class="form-control" name="prefix">
                                    <option value="">Select Prefix</option>
                                    @foreach(['Dr','Mr','Msr','Ms'] as $prefix)
                                        <option value="{{ $prefix }}" {{ $donor->prefix == $prefix ? 'selected' : '' }}>{{ $prefix }}</option>
                                    @endforeach
                                </select>
                            </div>
                      
                            <div class="form-group col-md-4">
                                <label>First Name<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" name="first_name" placeholder="First Name" value="{{ $donor->first_name }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label>Middle Name</label>
                                <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" value="{{ $donor->middle_name }}">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Last Name</label>
                                <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{ $donor->last_name }}">
                            </div>
                             <div class="form-group col-md-4">
    <label>Donor ID Proof</label>

    <input 
        type="text"
        class="form-control"
        name="donor_id_proof"
        id="donor_id_proof"
        value="{{ old('donor_id_proof', $donor->donor_id_proof ?? '') }}"
        placeholder="Ex. Aadhaar Number"
    >
</div>
                  
                           <div class="form-group col-md-4">
    <label>Date of Birth</label>
    <input type="date" class="form-control" id="dob" name="dob" value="{{ $donor->dob }}">
</div>

<div class="form-group col-md-4">
    <label>Age</label>
    <div class="input-group">
        <input type="number" class="form-control" id="age" name="age" value="{{ $donor->age }}">
        <select class="form-control" id="age_type" name="age_type" style="max-width:120px;">
            <option value="year" {{ $donor->age_type == 'year' ? 'selected' : '' }}>Year</option>
            <option value="month" {{ $donor->age_type == 'month' ? 'selected' : '' }}>Month</option>
            <option value="day" {{ $donor->age_type == 'day' ? 'selected' : '' }}>Day</option>
        </select>
    </div>
</div>

<script>
document.getElementById("dob").addEventListener("change", calculateAge);
document.getElementById("age_type").addEventListener("change", calculateAge);

function calculateAge() {
    let dob = new Date(document.getElementById("dob").value);
    let today = new Date();

    if (isNaN(dob)) return;

    let ageType = document.getElementById("age_type").value;
    let ageInput = document.getElementById("age");

    let age = 0;

    if (ageType === "year") {
        age = today.getFullYear() - dob.getFullYear();
        let m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    }

    if (ageType === "month") {
        age = (today.getFullYear() - dob.getFullYear()) * 12 +
              (today.getMonth() - dob.getMonth());
        if (today.getDate() < dob.getDate()) age--; // Adjust for incomplete month
    }

    if (ageType === "day") {
        let diff = today - dob;
        age = Math.floor(diff / (1000 * 60 * 60 * 24)); // Convert ms → days
    }

    ageInput.value = age;
}
</script>

                            <div class="form-group col-md-4">
                                <label>Gender</label>
                                <select id="gender" class="form-control" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ $donor->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $donor->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ $donor->gender == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
       
                            <div class="form-group col-md-4">
                                <label>Address</label>
                                <textarea class="form-control" rows="2" name="address">{{ $donor->address }}</textarea>
                            </div>
                                      <!-- State -->
        <div class="form-group col-md-4">
            <label>State <span class="text-danger"> *</span></label>
            <select class="form-control" name="state" id="stateSelect">
                <option value="">-- Select State --</option>
                @foreach($states as $state)
                    <option value="{{ $state }}" {{ $donor->state == $state ? 'selected' : '' }}>{{ $state }}</option>
                @endforeach
            </select>
            @error('state')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        
          <!-- District -->
        <div class="form-group col-md-4">
            <label>District <span class="text-danger"> *</span></label>
            <select class="form-control" name="district" id="districtSelect">
                <option value="">-- Select District --</option>
                @foreach($districts as $district)
                    <option value="{{ $district }}" {{ $donor->district == $district ? 'selected' : '' }}>{{ $district }}</option>
                @endforeach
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
       value="{{ $donor->mobile }}" 
       placeholder="Enter 10-digit Mobile Number"
       pattern="^\d{10}$" 
       maxlength="10" 
       inputmode="numeric" >

                            </div>
                            <!--<div class="form-group col-md-4">-->
                            <!--    <label>Last Donated</label>-->
                            <!--    <input type="date" class="form-control" name="last_donated" value="{{ $donor->last_donated}}">-->
                            <!--</div>-->
                            <div class="form-group col-md-4">
    <label>Last Donated</label>
    <input
        type="date"
        class="form-control"
        name="last_donated"
        id="last_donated"
        value="{{ $donor->last_donated }}"
    >
    <div id="lastDonatedError" class="text-danger mt-1" style="display:none;"></div>
</div>

                            <div class="form-group col-md-4">
                                <label>Profession</label>
                                <input type="text" class="form-control" name="profession" value="{{ $donor->profession }}">
                            </div>
                    
                            <div class="form-group col-md-4">
                                <label>Consent to Send SMS</label>
                                <select class="form-control" name="consent_sms">
                                    <option value="Yes" {{ $donor->consent_sms=='Yes' ? 'selected':'' }}>Yes</option>
                                    <option value="No" {{ $donor->consent_sms=='No' ? 'selected':'' }}>No</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Consent to Call</label>
                                <select class="form-control" name="consent_call">
                                    <option value="Yes" {{ $donor->consent_call=='Yes' ? 'selected':'' }}>Yes</option>
                                    <option value="No" {{ $donor->consent_call=='No' ? 'selected':'' }}>No</option>
                                </select>
                            </div>
<div class="form-group col-md-4">
    <label>Willing to be a Donor For</label>
    <select id="donorForSelect" class="form-control" name="donor_for[]" multiple="multiple">
        @php
            // Convert stored comma-separated string into array
            $selectedDonorFor = old('donor_for', explode(',', $donor->donor_for ?? ''));
        @endphp
<option value="No" {{ in_array('No', $selectedDonorFor) ? 'selected' : '' }}>No</option>
        <option value="APHERESIS" {{ in_array('APHERESIS', $selectedDonorFor) ? 'selected' : '' }}>Apheresis</option>
        <option value="WHOLE BLOOD" {{ in_array('WHOLE BLOOD', $selectedDonorFor) ? 'selected' : '' }}>Whole Blood</option>
        <option value="STEM CELL" {{ in_array('STEM CELL', $selectedDonorFor) ? 'selected' : '' }}>Stem Cell</option>
        <option value="ALL" {{ in_array('ALL', $selectedDonorFor) ? 'selected' : '' }}>All</option>
    </select>
</div>

                     
                            <div class="form-group col-md-4">
                                <label>Donor Approve</label>
                                <select class="form-control" name="donor_approve">
                                    <option value="FIT" {{ $donor->donor_approve=='FIT' ? 'selected':'' }}>Fit</option>
                                    <option value="UNFIT" {{ $donor->donor_approve=='UNFIT' ? 'selected':'' }}>Unfit</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Counselling By</label>
                                <input type="text" class="form-control" name="counselling_by" value="{{ $donor->counselling_by }}">
                            </div>
                            <!--<div class="form-group col-md-4">-->
                            <!--    <label>Donor Defer</label>-->
                            <!--    <select class="form-control" name="donor_defer">-->
                            <!--        <option value="TEMPORARY" {{ $donor->donor_defer=='TEMPORARY' ? 'selected':'' }}>Temporary</option>-->
                            <!--        <option value="PERMANENT" {{ $donor->donor_defer=='PERMANENT' ? 'selected':'' }}>Permanent</option>-->
                            <!--    </select>-->
                            <!--</div>-->
                        </div>

                        <div class="text-right mt-3">
                                   <button type="submit" id="basicSaveBtn" class="btn btn-primary">Update &  Next</button>

                        </div>
                    </form>
                    <!-- jQuery (must load before Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('last_donated');
    const error = document.getElementById('lastDonatedError');

    // Get yesterday's date
    const today = new Date();
    today.setDate(today.getDate() - 1);

    const maxDate = today.toISOString().split('T')[0];
    input.setAttribute('max', maxDate);

    input.addEventListener('change', function () {
        const selectedDate = new Date(this.value);
        const now = new Date();
        now.setHours(0,0,0,0);

        if (selectedDate >= now) {
            error.style.display = 'block';
            error.innerText = 'Only past dates are allowed.';
            this.value = '';
        } else {
            error.style.display = 'none';
        }
    });
});
</script>

<script>
$(document).ready(function() {

    // Select2 init (your existing code)
    $('#donorForSelect').select2({
        placeholder: "Select Donor Type(s)",
        allowClear: true,
        width: '100%'
    });

    $('#donorForSelect').on('change', function() {
        let selected = $(this).val() || [];
        if (selected.includes('ALL')) {
            $(this).val(['APHERESIS', 'WHOLE BLOOD', 'STEM CELL', 'ALL']).trigger('change.select2');
        }
        if (selected.includes('No')) {
            $(this).val(['No']).trigger('change.select2');
        }
    });

    // ---------------------------
    // 🛡️ CLIENT-SIDE VALIDATION
    // ---------------------------
    // $('#donorBasicForm').on('submit', function(e) {
    //     let isValid = true;
    //     $('.text-danger').remove(); // Remove old errors

    //     // Utility: show error under field
    //     function showError(input, message) {
    //         $(input).after('<div class="text-danger mt-1 small">' + message + '</div>');
    //         isValid = false;
    //     }

    //     // Validate required dropdowns
    //     if ($('select[name="donor_type"]').val() === '') {
    //         showError('select[name="donor_type"]', 'Please select donor type.');
    //     }

    //     if ($('select[name="prefix"]').val() === '') {
    //         showError('select[name="prefix"]', 'Prefix is required.');
    //     }

    //     // Validate names
    //     const nameRegex = /^[A-Za-z\s]+$/;
    //     const firstName = $('input[name="first_name"]').val().trim();
    //     const lastName = $('input[name="last_name"]').val().trim();

    //     if (firstName === '' || !nameRegex.test(firstName)) {
    //         showError('input[name="first_name"]', 'Valid first name is required (letters only).');
    //     }

    //     if (lastName === '' || !nameRegex.test(lastName)) {
    //         showError('input[name="last_name"]', 'Valid last name is required (letters only).');
    //     }

    //     // Validate age
    //     const age = parseInt($('input[name="age"]').val());
    //     if (isNaN(age) || age < 18 || age > 60) {
    //         showError('input[name="age"]', 'Age must be between 18 and 60.');
    //     }

    //     // Validate gender
    //     if ($('select[name="gender"]').val() === '') {
    //         showError('select[name="gender"]', 'Please select gender.');
    //     }

    //     // Validate address
    //     if ($('textarea[name="address"]').val().trim() === '') {
    //         showError('textarea[name="address"]', 'Address is required.');
    //     }

    //     // Validate state & district
    //     if ($('#stateSelect').val() === '') {
    //         showError('#stateSelect', 'State is required.');
    //     }

    //     if ($('#districtSelect').val() === '') {
    //         showError('#districtSelect', 'District is required.');
    //     }

    //     // Validate mobile
    //     const mobile = $('input[name="mobile"]').val().trim();
    //     if (!/^\d{10}$/.test(mobile)) {
    //         showError('input[name="mobile"]', 'Enter a valid 10-digit mobile number.');
    //     }

    //     // Validate donor_for
    //     const donorFor = $('#donorForSelect').val();
    //     if (!donorFor || donorFor.length === 0) {
    //         showError('#donorForSelect', 'Select at least one donor type.');
    //     }

    //     // Validate counselling_by
    //     if ($('input[name="counselling_by"]').val().trim() === '') {
    //         showError('input[name="counselling_by"]', 'Counselling by is required.');
    //     }

    //     // Stop submission if invalid
    //     if (!isValid) {
    //         e.preventDefault();
    //         $('html, body').animate({
    //             scrollTop: $('.text-danger:first').offset().top - 100
    //         }, 400);
    //     }
    // });
    $('#donorBasicForm').on('submit', function(e) {
    let isValid = true;
    $('.text-danger').remove(); // Remove old errors

    // Utility: show error under field
    function showError(input, message) {
        $(input).after('<div class="text-danger mt-1 small">' + message + '</div>');
        isValid = false;
    }

    // Validate required dropdowns
    if ($('select[name="donor_type"]').val() === '') {
        showError('select[name="donor_type"]', 'Please select donor type.');
    }

    if ($('select[name="prefix"]').val() === '') {
        showError('select[name="prefix"]', 'Prefix is required.');
    }

    // Validate names
    const nameRegex = /^[A-Za-z\s]+$/;
    const firstName = $('input[name="first_name"]').val().trim();
    const lastName = $('input[name="last_name"]').val().trim();

    if (firstName === '' || !nameRegex.test(firstName)) {
        showError('input[name="first_name"]', 'Valid first name is required (letters only).');
    }

    if (lastName === '' || !nameRegex.test(lastName)) {
        showError('input[name="last_name"]', 'Valid last name is required (letters only).');
    }

    // Validate age
    const age = parseInt($('input[name="age"]').val());
    if (isNaN(age) || age < 18 || age > 60) {
        showError('input[name="age"]', 'Age must be between 18 and 60.');
    }

    // Validate gender
    if ($('select[name="gender"]').val() === '') {
        showError('select[name="gender"]', 'Please select gender.');
    }

    // Validate address
    if ($('textarea[name="address"]').val().trim() === '') {
        showError('textarea[name="address"]', 'Address is required.');
    }

    // Validate state & district
    if ($('#stateSelect').val() === '') {
        showError('#stateSelect', 'State is required.');
    }

    if ($('#districtSelect').val() === '') {
        showError('#districtSelect', 'District is required.');
    }

    // Validate mobile
    const mobile = $('input[name="mobile"]').val().trim();
    if (!/^\d{10}$/.test(mobile)) {
        showError('input[name="mobile"]', 'Enter a valid 10-digit mobile number.');
    }

    // ✅ Validate donor_for (matches backend wording)
    const donorFor = $('#donorForSelect').val();
    if (!donorFor || donorFor.length === 0) {
        showError('#donorForSelect', 'Willing to be a donor for is required.');
    }

    // Validate counselling_by
    if ($('input[name="counselling_by"]').val().trim() === '') {
        showError('input[name="counselling_by"]', 'Counselling by is required.');
    }

    // Stop submission if invalid
    if (!isValid) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: $('.text-danger:first').offset().top - 100
        }, 400);
    }
});

});
</script>

<script>
$(document).ready(function() {
    $('#donorForSelect').select2({
        placeholder: "Select Donor Type(s)",
        allowClear: true,
        width: '100%'
        
    });

    $('#donorForSelect').on('change', function() {
        let selected = $(this).val() || [];

        // If "ALL" selected → select everything except "No"
        if (selected.includes('ALL')) {
            $(this).val(['APHERESIS', 'WHOLE BLOOD', 'STEM CELL', 'ALL']).trigger('change.select2');
        }

        // If "No" selected → disable other selections
        if (selected.includes('No')) {
            $(this).val(['No']).trigger('change.select2');
        }
    });
});
</script>

