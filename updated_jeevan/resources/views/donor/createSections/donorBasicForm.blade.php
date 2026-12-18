 <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

   <h4 class="card-title">Basic Details of Donor</h4>
                  <hr>  
<form id="donorBasicForm" action="{{ route('donors.store.basic', ['company' => $company]) }}" method="POST">
  @csrf
  <input type="hidden" name="donor_id" id="donor_id" value="{{ old('donor_id', $donor->id ?? '') }}">
  <input type="hidden" name="uniqueNo" value="{{ $uniqueNo ?? '' }}">
  <input type="hidden" name="camp_barcode" value="{{ $campBarcode ?? '' }}">
   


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
    <label>Type of Donor<span class="text-danger"> *</span></label>
    <select class="form-control" name="donor_type" >
        <option value="">-- Select --</option>
        <option value="VOLUNTARY" {{ old('donor_type', $donor->donor_type ?? '') == 'VOLUNTARY' ? 'selected' : '' }}>Voluntary</option>
        <option value="REPLACEMENT" {{ old('donor_type', $donor->donor_type ?? '') == 'REPLACEMENT' ? 'selected' : '' }}>Replacement</option>
        <option value="WALK-IN" {{ old('donor_type', $donor->donor_type ?? '') == 'WALK-IN' ? 'selected' : '' }}>Walk-In</option>
        <option value="INHOUSE" {{ old('donor_type', $donor->donor_type ?? '') == 'INHOUSE' ? 'selected' : '' }}>Inhouse</option>
        <option value="CAMP" {{ old('donor_type', $donor->donor_type ?? (isset($campBarcode) ? 'CAMP' : '')) == 'CAMP' ? 'selected' : '' }}>Camp</option>
    </select>
</div>


    <div class="form-group col-md-4">
      <label>Prefix<span class="text-danger"> *</span></label>
      <select id="prefix" class="form-control" name="prefix">
        <option value="">Select Prefix</option>
        <option value="Dr" {{ old('prefix', $donor->prefix ?? '') == 'Dr' ? 'selected' : '' }}>Dr</option>
        <option value="Mr" {{ old('prefix', $donor->prefix ?? '') == 'Mr' ? 'selected' : '' }}>Mr</option>
        <option value="Mrs" {{ old('prefix', $donor->prefix ?? '') == 'Mrs' ? 'selected' : '' }}>Mrs</option>
        <option value="Ms" {{ old('prefix', $donor->prefix ?? '') == 'Ms' ? 'selected' : '' }}>Ms</option>
      </select>
    </div>

    <div class="form-group col-md-4">
      <label>First Name<span class="text-danger"> *</span></label>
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
    <label>Donor ID Proof / ABHA<span class="text-danger"> *</span></label>
    <div class="input-group">
        <input 
            type="text"
            class="form-control"
            name="donor_id_proof"
            id="donor_id_proof"
            value="{{ old('donor_id_proof') }}"
            placeholder="Ex. Aadhaar / ABHA Number"
        >
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#abhaCreateModal">Create ABHA</button>
    </div>
</div>

  <div class="form-group col-md-4">
    <label>Date of Birth</label>
    <input type="date" class="form-control" id="dob" name="dob"
        value="{{ old('dob', isset($donor->dob) ? $donor->dob->format('Y-m-d') : '') }}">
</div>

<div class="form-group col-md-4">
    <label>Age<span class="text-danger"> *</span></label>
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
      <label>Gender<span class="text-danger"> *</span></label>
      <select id="gender" class="form-control" name="gender">
        <option value="">Select Gender</option>
        <option value="Male" {{ old('gender', $donor->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
        <option value="Female" {{ old('gender', $donor->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
        <option value="Other" {{ old('gender', $donor->gender ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
      </select>
    </div>

    <div class="form-group col-md-4">
      <label>Address<span class="text-danger"> *</span></label>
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
      <label>Mobile Number<span class="text-danger"> *</span></label>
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
    <label>Willing to be a Donor For<span class="text-danger"> *</span></label>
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
      <label>Donor Approve<span class="text-danger"> *</span></label>
      <select class="form-control" name="donor_approve">
        <option value="FIT" {{ old('donor_approve', $donor->donor_approve ?? '') == 'FIT' ? 'selected' : '' }}>Fit</option>
        <option value="UNFIT" {{ old('donor_approve', $donor->donor_approve ?? '') == 'UNFIT' ? 'selected' : '' }}>Unfit</option>
      </select>
    </div>
    <div class="form-group col-md-4">
      <label>Counselling By<span class="text-danger"> *</span></label>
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

<!-- ABHA Creation Modal -->
<div class="modal fade" id="abhaCreateModal" tabindex="-1" aria-labelledby="abhaCreateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="abhaCreateModalLabel">ABHA Creation / Verification</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Select Mode</label>
          <select class="form-select" id="abhaMode">
            <option value="Aadhaar_BIO">Aadhaar_BIO</option>
            <option value="Aadhaar_OTP">Aadhaar_OTP</option>
            <option value="Mobile_OTP">Mobile_OTP</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Aadhaar No.</label>
          <input type="text" class="form-control" id="abhaAadhaarNo" placeholder="12-digit Aadhaar">
        </div>
        <div class="mb-3">
          <label class="form-label">Mobile No.</label>
          <input type="text" class="form-control" id="abhaMobileNo" placeholder="10-digit Mobile">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btnSubmitAbhaMode">Submit</button>
      </div>
    </div>
  </div>
</div>

<!-- Fingerprint Scan Modal -->
<div class="modal fade" id="abhaScanModal" tabindex="-1" aria-labelledby="abhaScanModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="abhaScanModalLabel">Scan Fingerprint</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <!-- Fingerprint Icon -->
        <svg id="fpIcon" xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-fingerprint text-secondary" viewBox="0 0 16 16">
          <path d="M8.06 6.5a.5.5 0 0 1 .49.52c-.035.777-.422 1.41-.739 1.775-.205.237-.473.494-.738.636a.5.5 0 1 1-.502-.866c.18-.104.375-.294.545-.49.256-.296.526-.78.55-1.071a.5.5 0 0 1 .394-.504z"/>
          <path d="M3.269 8.084a.5.5 0 0 1 .497-.503 6.27 6.27 0 0 1 2.059.223.5.5 0 1 1-.316.949 5.27 5.27 0 0 0-1.737-.187.5.5 0 0 1-.503-.482zM4.15 11.233a.5.5 0 0 1 .5.48c.159 3.053 2.909 3.284 3.32 3.284.412 0 3.161-.231 3.32-3.284a.5.5 0 1 1 .998.04c-.2 3.864-3.535 4.244-4.318 4.244-.783 0-4.118-.38-4.318-4.244a.5.5 0 0 1 .498-.52z"/>
          <path d="M6.07 10.96a.5.5 0 0 1 .632-.303c.516.19 1.05.297 1.58.3.528.003 1.05-.104 1.554-.294a.5.5 0 1 1 .34 1.025c-.596.225-1.228.35-1.884.348-.66-.002-1.303-.133-1.918-.363a.5.5 0 0 1-.304-.713zM6.92 8.784a.5.5 0 0 1 .48-.52c.16 0 .324.004.492.013.169.009.345.023.528.04a.5.5 0 0 1-.096.995c-.179-.017-.35-.03-.514-.04a6.83 6.83 0 0 0-.41-.008.5.5 0 0 1-.48-.48z"/>
          <path d="M8.28 2.036c.642 0 1.258.15 1.802.436.56.294 1.058.746 1.458 1.341a.5.5 0 0 1-.836.55c-.328-.497-.732-.862-1.168-1.092-.424-.224-.912-.346-1.424-.346-.511 0-.999.122-1.423.346-.436.23-.84.595-1.168 1.092a.5.5 0 0 1-.836-.55c.4-.595.898-1.047 1.458-1.34C7.022 2.186 7.638 2.036 8.28 2.036zM3.926 5.48a.5.5 0 0 1 .444.646c-.221.73-.357 1.55-.386 2.378-.03 1.107.135 2.193.364 3.039a.5.5 0 1 1-.965.26c-.259-.958-.451-2.19-.418-3.468.033-.94.187-1.874.453-2.748a.5.5 0 0 1 .508-.328h.001z"/>
          <path d="M11.63 5.48a.5.5 0 0 1 .508.328c.265.874.42 1.808.453 2.748.033 1.278-.159 2.51-.418 3.468a.5.5 0 1 1-.965-.26c.229-.846.394-1.932.364-3.039-.029-.828-.165-1.648-.386-2.378a.5.5 0 0 1 .444-.646z"/>
          <path d="M8.28 1.036c-1.066 0-2.072.31-2.923.86a7.1 7.1 0 0 0-2.128 2.194.5.5 0 0 1-.856-.518 8.1 8.1 0 0 1 2.428-2.502C5.9 5.378 7.054 5.036 8.28 5.036c1.225 0 2.38.342 3.479 1.034a8.1 8.1 0 0 1 2.428 2.502.5.5 0 1 1-.856.518 7.1 7.1 0 0 0-2.128-2.194c-.851-.55-1.857-.86-2.923-.86z"/>
        </svg>
        <div class="mt-3" id="fpStatus" style="font-weight: 500;">Ready to scan</div>
        <div class="mt-1 text-muted" id="fpQuality"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="btnScanFinger">Scan</button>
        <button type="button" class="btn btn-success" id="btnCreateAbhaFinal" disabled>Create ABHA</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    // 1. Submit from first modal
    $('#btnSubmitAbhaMode').on('click', function() {
        const mode = $('#abhaMode').val();
        const aadhaar = $('#abhaAadhaarNo').val();
        const mobile = $('#abhaMobileNo').val();

        if(!aadhaar || !mobile) {
            Swal.fire('Error', 'Please enter Aadhaar and Mobile Number', 'error');
            return;
        }

        if(mode === 'Aadhaar_BIO') {
            $('#abhaCreateModal').modal('hide');
            $('#abhaScanModal').modal('show');
            $('#fpStatus').text('Ready to scan').css('color', 'black');
            $('#fpIcon').removeClass('text-success text-danger').addClass('text-secondary');
            $('#btnCreateAbhaFinal').prop('disabled', true);
            window.capturedPidData = null; // Reset
        } else {
            Swal.fire('Info', 'Only Aadhaar_BIO is implemented in this demo.', 'info');
        }
    });

    // 2. Scan Fingerprint (RD Service Integration)
    $('#btnScanFinger').on('click', function() {
        $('#fpStatus').text('Scanning... Please place your finger on the device').css('color', 'blue');
        
        // This is a typical payload for standard UIDAI RD Service capture
        const captureXML = '<?xml version="1.0"?> <PidOptions ver="1.0"> <Opts fCount="1" fType="2" iCount="0" pCount="0" format="0" pidVer="2.0" timeout="10000" env="P" /> </PidOptions>';

        // Most RD services run locally on ports 11100 to 11120
        const rdServiceUrl = 'http://127.0.0.1:11100/rd/capture';

        $.ajax({
            type: "CAPTURE", // RD service uses a custom HTTP verb, but some support POST
            url: rdServiceUrl,
            contentType: "text/xml; charset=utf-8",
            data: captureXML,
            success: function(response) {
                // response is usually XML containing <PidData>
                if (response.indexOf('errCode="0"') > -1) {
                    $('#fpStatus').text('Status: Success').css('color', 'green');
                    $('#fpIcon').removeClass('text-secondary').addClass('text-success');
                    
                    // Extract Quality score if possible (e.g. qScore="85")
                    let qualityMatch = response.match(/qScore="(\d+)"/);
                    if(qualityMatch && qualityMatch[1]) {
                        $('#fpQuality').text('Quality: ' + qualityMatch[1]);
                    }
                    
                    window.capturedPidData = response;
                    $('#btnCreateAbhaFinal').prop('disabled', false);
                } else {
                    $('#fpStatus').text('Scan Failed / Device Error').css('color', 'red');
                    $('#fpIcon').removeClass('text-secondary').addClass('text-danger');
                    window.capturedPidData = null;
                }
            },
            error: function(xhr, status, error) {
                console.error("RD Service Error:", error);
                // For demo/testing without a real device, we simulate success if RD service is unreachable
                Swal.fire({
                    title: 'RD Service Not Found',
                    text: 'Would you like to simulate a successful biometric scan for testing?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, simulate'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#fpStatus').text('Status: Success (Simulated)').css('color', 'green');
                        $('#fpIcon').removeClass('text-secondary text-danger').addClass('text-success');
                        $('#fpQuality').text('Quality: 99');
                        window.capturedPidData = "<PidData><Simulated>True</Simulated></PidData>";
                        $('#btnCreateAbhaFinal').prop('disabled', false);
                    } else {
                        $('#fpStatus').text('Scan Failed').css('color', 'red');
                    }
                });
            }
        });
    });

    // 3. Create ABHA via Backend
    $('#btnCreateAbhaFinal').on('click', function() {
        const aadhaar = $('#abhaAadhaarNo').val();
        const mobile = $('#abhaMobileNo').val();
        const pidData = window.capturedPidData;
        const company = "{{ $company }}"; // Route parameter

        if(!pidData) {
            Swal.fire('Error', 'Please scan fingerprint first', 'error');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).text('Creating...');

        $.ajax({
            url: `/${company}/donor/abha/create`,
            type: 'POST',
            data: {
                _token: $('input[name="_token"]').val(), // CSRF
                aadhaar_no: aadhaar,
                mobile_no: mobile,
                pid_data: pidData
            },
            success: function(response) {
                btn.prop('disabled', false).text('Create ABHA');
                if (response.success) {
                    $('#abhaScanModal').modal('hide');
                    Swal.fire('Success', response.message + '\nABHA No: ' + response.abha_number, 'success');
                    // Auto-fill the donor_id_proof input
                    $('#donor_id_proof').val(response.abha_number);
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                btn.prop('disabled', false).text('Create ABHA');
                Swal.fire('Error', 'Failed to communicate with server', 'error');
            }
        });
    });
});
</script>
