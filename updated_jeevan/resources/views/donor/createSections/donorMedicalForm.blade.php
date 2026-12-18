<h4 class="card-title">Medical Details of Donor</h4>
                  <hr> 
<form id="donorMedicalForm" action="{{ route('donors.update.medical', ['company' => $company]) }}" method="POST">
  @csrf
<input type="hidden" name="donor_id" value="{{ $donor->id ?? '' }}">



  <div class="row">
    <div class="form-group col-md-4">
      <label>Blood Group<span class="text-danger"> *</span></label>
      <select class="form-control" name="blood_group">
        <option value="">-- Select --</option>
        @foreach(['A Rh Positive','A Rh Negative','B Rh Positive','B Rh Negative','AB Rh Positive','AB Rh Negative','O Rh Positive','O Rh Negative','A2B Rh Negative','A2B Rh Positive','BomO Rh Negative','BomO Rh Positive','A2 Rh Negative','A2 Rh Positive'] as $bg)
          <option value="{{ $bg }}" {{ old('blood_group', $donor->blood_group ?? '') == $bg ? 'selected' : '' }}>
            {{ $bg }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="form-group col-md-4">
      <label>Weight (Kg)<span class="text-danger"> *</span></label>
      <input type="number" class="form-control" name="weight" min="45" max="140" placeholder="45 - 140"
        value="{{ old('weight', $donor->weight ?? '') }}">
    </div>

    <div class="form-group col-md-4">
      <label>HB<span class="text-danger"> *</span></label>
      <input type="text" class="form-control" name="hb" placeholder=">12.5" value="{{ old('hb', $donor->hb ?? '>12.5') }}">
    </div>

    <div class="form-group col-md-4">
    <label>Name of Technician<span class="text-danger"> *</span></label>
    <input 
        type="text" 
        class="form-control" 
        name="technician_name"
        placeholder="Technician Name"
        value="{{Auth::user()->name}}" 
        readonly
    >
</div>


    <div class="form-group col-md-4">
      <label>BP (High/Low)<span class="text-danger"> *</span></label>
      <input type="text" class="form-control" name="bp" placeholder="110-150" value="{{ old('bp', $donor->bp ?? '') }}">
    </div>

    <div class="form-group col-md-4">
  <label>Pulse (per min)<span class="text-danger"> *</span></label>
  <input 
    type="text" 
    class="form-control" 
    name="pulse" 
    id="pulse" 
    min="60" 
    max="100" value="84" placeholder="60-100" >
</div>


    <div class="form-group col-md-4">
      <label>Body Temp<span class="text-danger"> *</span></label>
      <input type="number" class="form-control" name="body_temp" value="{{ old('body_temp', $donor->body_temp ?? 37) }}">
    </div>

    <div class="form-group col-md-4">
      <label>Height (cm)</label>
      <input type="number" class="form-control" name="height" placeholder="Enter Height"
        value="{{ old('height', $donor->height ?? '') }}">
    </div>

<div class="form-group col-md-4">
    <label>Venipuncture<span class="text-danger"> *</span></label><br>

    @php
        // Default to 'Yes' if nothing is set
        $armsInspected = 'Yes';
    @endphp

    <div class="form-check form-check-inline">
        <input 
            type="checkbox" 
            id="armsYes" 
            name="arms_inspected" 
            value="Yes" 
            class="form-check-input venipuncture"
            {{ $armsInspected == 'Yes' ? 'checked' : '' }}>
        <label class="form-check-label" for="armsYes">Yes</label>
    </div>

    <div class="form-check form-check-inline">
        <input 
            type="checkbox" 
            id="armsNo" 
            name="arms_inspected" 
            value="No" 
            class="form-check-input venipuncture"
            {{ $armsInspected == 'No' ? 'checked' : '' }}>
        <label class="form-check-label" for="armsNo">No</label>
    </div>
</div>




 

   

    <!--<div class="form-group col-md-4">-->
    <!--  <label>Deferred Reason</label>-->
    <!--  <input type="text" class="form-control" name="deferred_reason"-->
    <!--    value="{{ old('deferred_reason', $donor->deferred_reason ?? 'Adequate Inventory') }}">-->
    <!--</div>-->

<div class="form-group col-md-4">
    <label>Apheresis Donor</label>
    <select class="form-control" name="apheresis_donor" id="apheresisDonor">
        @php
            // Default to 'No' if not set
            $apheresisVal = old('apheresis_donor', $donor->apheresis_donor ?? 'No');
        @endphp
        @foreach(['Yes','No'] as $val)
            <option value="{{ $val }}" {{ $apheresisVal == $val ? 'selected' : '' }}>
                {{ $val == 'Yes' ? 'Yes (New SDP Number Required)' : 'No' }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group col-md-4">
    <label>Vein OK</label>
    <select class="form-control" name="vein_ok" id="veinOk">
        @foreach(['Yes','No'] as $val)
            <option value="{{ $val }}" {{ old('vein_ok', $donor->vein_ok ?? '') == $val ? 'selected' : '' }}>{{ $val }}</option>
        @endforeach
    </select>
</div>

<div class="form-group col-md-4">
    <label>Pre-Screening Required</label>
    <select class="form-control" name="pre_screening" id="preScreening">
        @foreach(['Yes','No'] as $val)
            <option value="{{ $val }}" {{ old('pre_screening', $donor->pre_screening ?? '') == $val ? 'selected' : '' }}>{{ $val }}</option>
        @endforeach
    </select>
</div>
 <div class="form-group col-md-4">
      <label>Medical Officer<span class="text-danger"> *</span></label>
     <input type="text" 
       class="form-control" 
       name="medical_officer" 
       placeholder="Enter Medical Officer Name"
       value="{{ $getBloodBank->medical_officer_incharge ?? ''}}">

    </div>
       <div class="form-group col-md-4">
      <label>Post Donation Tips Given<span class="text-danger"> *</span></label><br>
      <input type="checkbox" name="post_tips" value="Yes"
        {{ old('post_tips', $donor->post_tips ?? '') == 'Yes' ? 'checked' : '' }}> Yes
    </div>
  </div>

  <div class="text-right mt-3">
    <button type="submit" class="btn btn-primary">Save & Next</button>
    <button type="button" class="btn btn-dark" onclick="showStep(1)">
       Back
    </button>
  </div>
</form>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("donorMedicalForm");

    form.addEventListener("submit", function (e) {
        // Clear old errors
        form.querySelectorAll(".text-danger").forEach(el => el.remove());

        let isValid = true;

        // Helper to show error message
        function showError(fieldName, message) {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                const error = document.createElement("div");
                error.classList.add("text-danger");
                error.style.fontSize = "12px";
                error.textContent = message;
                field.insertAdjacentElement("afterend", error);
                isValid = false;
            }
        }

        // Collect field values
        const bloodGroup = form.querySelector("[name='blood_group']").value.trim();
        const weight = parseFloat(form.querySelector("[name='weight']").value.trim());
        const hb = form.querySelector("[name='hb']").value.trim();
        const technician = form.querySelector("[name='technician_name']").value.trim();
        const bp = form.querySelector("[name='bp']").value.trim();
        const pulse = parseFloat(form.querySelector("[name='pulse']").value.trim());
        const temp = parseFloat(form.querySelector("[name='body_temp']").value.trim());
        const height = form.querySelector("[name='height']").value.trim();
        const arms = form.querySelectorAll("input[name='arms_inspected']:checked");
        const tips = form.querySelector("input[name='post_tips']:checked");
        const officer = form.querySelector("[name='medical_officer']").value.trim();

        // 🩸 Field validations (matching your controller)
        if (!bloodGroup) showError("blood_group", "Blood group is required.");
        if (!weight || weight < 45 || weight > 140) showError("weight", "Weight must be between 45 and 140 kg.");
        if (!hb) showError("hb", "HB value is required.");
        if (!technician) showError("technician_name", "Technician name is required.");
        if (!bp) showError("bp", "BP value is required.");
        if (!pulse || pulse < 60 || pulse > 100) showError("pulse", "Pulse must be between 60 and 100 per minute.");
        if (!temp) showError("body_temp", "Body temperature is required.");
        if (!arms.length) showError("arms_inspected", "Please select Venipuncture option.");
        if (!tips) showError("post_tips", "Please confirm if post donation tips were given.");
        if (!officer) showError("medical_officer", "Medical officer name is required.");

        // Stop form submission if validation fails
        if (!isValid) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: "smooth" });
        }
    });
});
// ==================== STEP FUNCTION ====================
window.showStep = function(step) {

    // Highlight the stepper
    $('.stepper-item').each(function() {
        const s = parseInt($(this).data('step'));
        if (s < step) {
            $(this).addClass('completed').removeClass('active');
        } else if (s === step) {
            $(this).addClass('active').removeClass('completed');
        } else {
            $(this).removeClass('active completed');
        }
    });

    // Hide all forms
    $('#step1').hide();
    $('#step2').hide();
    $('#step3').hide();

    // Show only the selected one
    $('#step' + step).show();
};


</script>

