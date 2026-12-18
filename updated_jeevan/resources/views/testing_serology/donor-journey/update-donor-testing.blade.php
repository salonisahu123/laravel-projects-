@php

// Define the blood group labels for the dropdown
$bloodGroups = [
    'A+' => 'A Rh Positive',
    'A-' => 'A Rh Negative',
    'B+' => 'B Rh Positive',
    'B-' => 'B Rh Negative',
    'AB+' => 'AB Rh Positive',
    'AB-' => 'AB Rh Negative',
    'O+' => 'O Rh Positive',
    'O-' => 'O Rh Negative',
    'A'  => 'A Rh Du Positive',
    'BomO+'  => 'Bom O Rh Positive',
    'BomO-'  => 'Bom O Rh Negative',
    'A2B+'  => 'A2B Rh Positive',
    'A2B-'  => 'A2B Rh Negative',
    'A2+'  => 'A2 Rh Positive',
    'A2-'  => 'A2 Rh Negative',
];

// Determine if Save button should be disabled (already filled date & time)
$disableSave = $donorJourney && $donorJourney->blood_group_date && $donorJourney->blood_group_time;

// Determine donor's stored blood group (like “A Rh Positive”)
$donorBloodGroup = $donor->blood_group ?? null;

// Find shorthand (A+, O-, etc.) matching donor’s stored blood group
$matchedGroupKey = collect($bloodGroups)->search($donorBloodGroup);

    $firstComponentType = '';
    if(!empty($donorJourney) && $donorJourney->components) {
        $firstComponent = $donorJourney->components->first();
        $firstComponentType = $firstComponent->component_type ?? '';
    }

    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));


    $activeSection = 1;
    $stepCompleted = [
        0 => false,
        1 => false,
        2 => false,
        3 => false,
        4 => false,
        5 => false,
    ];

    if (!empty($donorJourney)) {
        if (!empty($donorJourney->blood_group_date) && !empty($donorJourney->blood_group_time)) {
            $stepCompleted[1] = true;
            $activeSection = 2;
        }
        if (!empty($donorJourney->blood_group_validate_date) && !empty($donorJourney->blood_group_validate_time)) {
            $stepCompleted[2] = true;
            $activeSection = 3;
        }
        if (!empty($donorJourney->component_processing_date) && !empty($donorJourney->component_processing_time)) {
            $stepCompleted[3] = true;
            $activeSection = 4;
        }
        if (!empty($donorJourney->ttd_processing_date) && !empty($donorJourney->ttd_processing_time)) {
            $stepCompleted[4] = true;
            $activeSection = 5;
        }
        if (!empty($donorJourney->ttd_validation_date) && !empty($donorJourney->ttd_validation_time)) {
            $stepCompleted[5] = true;
            $activeSection = 5; // last step completed
        }
    }


@endphp
<meta name="csrf-token" content="{{ csrf_token() }}">

<body>
<div id="main-wrapper" data-theme="light" data-layout="vertical">
<x-header />
<style>
    .page-wrapper {
        flex: 1;
        height: 100vh;
        overflow-y: auto;
        /* only page content scrolls */
    }

    /* Section display */
    .section {
        display: none;
        padding: 1rem;
        background: #fff;
        border-radius: 8px;
    }

    .section.active {
        display: block;
    }

    /* Form elements */
    .form-group {
        margin-bottom: 15px;
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    textarea {
        resize: vertical;
    }

    /* Layout */
    .row {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .col {
        flex: 1;
        min-width: 120px;
    }

    /* Buttons */
    /*.btn {*/
    /*    padding: 10px 20px;*/
    /*    border: none;*/
    /*    border-radius: 4px;*/
    /*    cursor: pointer;*/
    /*    margin: 5px 0;*/
    /*}*/

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn:hover {
        opacity: 0.9;
    }

    /* Text */
    .text-danger {
        color: #dc2626;
    }

    /* Stepper */
    .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        margin: 20px 0;
        position: relative;
    }

    .stepper-item {
        position: relative;
        flex: 1;
        text-align: center;
    }

    .stepper-item::before,
    .stepper-item::after {
        content: "";
        position: absolute;
        top: 18px;
        border-top: 2px solid #dcdcdc;
        width: 100%;
        z-index: 1;
    }

    .stepper-item::before {
        left: -50%;
    }

    .stepper-item::after {
        left: 50%;
    }

    .stepper-item:first-child::before,
    .stepper-item:last-child::after {
        content: none;
    }

    .step-counter {
        position: relative;
        z-index: 2;
        width: 36px;
        height: 36px;
        margin: 0 auto;
        border-radius: 50%;
        background: #dcdcdc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: #555;
    }

    .step-name {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #6c757d;
    }

    .stepper-item.active .step-counter {
        background: #3399ff;
        color: #fff;
    }

    .stepper-item.active .step-name {
        color: #3399ff;
    }

    .stepper-item.completed .step-counter {
        background: #28a745;
        color: #fff;
    }

    .stepper-item.completed .step-name {
        color: #28a745;
    }

    .stepper-item.completed::after {
        border-top-color: #28a745;
    }

    /* Form groups inside rows */
    .group-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .group-row .col {
        flex: 1 1 120px;
    }
</style>
<x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
    
                            <!-- ==================== Stepper Start ==================== -->
                            <div class="stepper-wrapper mb-4">
                                @foreach(['BG Testing', 'BG Validation', 'Component Processing', 'TTD Processing', 'TTD Validation'] as $index => $name)
                                    @php
                                        $stepNum = $index + 1;
                                        $classes = '';
                                        if ($stepNum == $activeSection)
                                            $classes = 'active';             // Current active step
                                        elseif (!empty($stepCompleted[$stepNum]))
                                            $classes = 'completed';          // Completed step
                                    @endphp
    
                                    <!-- Stepper item -->
                                    <div class="stepper-item {{ $classes }}" id="step{{ $stepNum }}">
                                        <div class="step-counter">{{ $stepNum }}</div>
                                        <div class="step-name">{{ $name }}</div>
                                    </div>
                                @endforeach
                            </div>
                            <!-- ==================== Stepper End ==================== -->
    
                            <hr>
    
                            <!-- ==================== Section 1: Blood Group Testing Start ==================== -->
                            <div id="section1" class="section {{ $activeSection == 1 ? 'active' : '' }}">
                                <form id="bloodTestForm" action="{{ route('testing.serology.store-journey', $company) }}"
                                    method="POST">
                                    @csrf
                                    <input type="hidden" name="donor_id" value="{{ $donorID ?? '' }}">
                                    <input type="hidden" name="donor_journey_id" value="{{ $donorJourney->id ?? '' }}">
    
                                    <!-- Include Blood Group Testing Form Partial -->
                                    @include('testing_serology.donor-journey.update_donor.blood_group_testing')
    
                                    <!-- Save & Next Button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="button" class="btn btn-primary px-4 py-2 fw-semibold" id="bloodTestFormButton">Save & Next</button>
                                    </div>
                                </form>
                            </div>
                            <!-- ==================== Section 1 End ==================== -->
    
                            <!-- ==================== Section 2: Validation Start ==================== -->
                            @if($donorJourney && $donorJourney->donor_id == $donorID)
                                <div id="section2" class="section {{ $activeSection == 2 ? 'active' : '' }}">
                                    <form id="bloodTestValidateForm"
                                        action="{{ route('testing.serology.validate-donor-bloodgroup', $company) }}"
                                        method="POST">
                                        @csrf
                                        <input type="hidden" name="donor_id" value="{{ $donorID ?? '' }}">
                                        <input type="hidden" name="donor_journey_id" value="{{ $donorJourney->id ?? '' }}">
    
                                        <!-- Include Validation Form Partial -->
                                        @include('testing_serology.donor-journey.update_donor.validation')
                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold" onclick="prevSection('section1')">Back</button>
                                            <button type="button" id="bloodTestValidateFormButton" class="btn btn-primary px-4 py-2 fw-semibold">Save & Next</button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                            <!-- ==================== Section 2 End ==================== -->
    
                            <!-- ==================== Section 3: Component Processing Start ==================== -->
                            @if($donorJourney && $donorJourney->blood_group_validate_date != null)
                                @php
                                    $showSaveNext = $donorJourney && $donorJourney->components->first() && $donorJourney->components->first()->children->count() > 0;
                                @endphp
    
                                <div id="section3" class="section {{ $activeSection == 3 ? 'active' : '' }}">
                                    <form id="componentProcessingFormFinal">
    
                                        <!-- Include Component Processing Form Partial -->
                                        @include('testing_serology.donor-journey.update_donor.component_processing')
    
                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold" onclick="prevSection('section2')">Back</button>
                                            @if($showSaveNext)
                                                <button type="button" class="btn btn-primary px-4 py-2 fw-semibold" id="componentProcessingCompleteBtn">Save & Next</button>
                                            @endif
                                        </div>
    
                                    </form>
                                </div>
                            @endif
                            <!-- ==================== Section 3 End ==================== -->
    
                            <!-- ==================== Section 4: TTD Processing Start ==================== -->
                         <div id="section4" class="section {{ $activeSection == 4 ? 'active' : '' }}">
    <form id="ttdProcessingForm" method="POST" action="{{ route('serology.storetest') }}">
        @csrf
        <input type="hidden" name="donor_journey_id" value="{{ $donorJourney->id ?? '' }}">
        <input type="hidden" name="donor_journey_data_id" value="{{ $donorJourneyData->id ?? '' }}">

        @include('testing_serology.donor-journey.update_donor.ttd_processing')

        <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold" onclick="prevSection('section3')">Back</button>
            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" id="ttdProcessingbutton">Save & Next</button>
        </div>
    </form>
</div>

                            <!-- ==================== Section 4 End ==================== -->
      
                            <!-- ==================== Section 5: TTD Validation Start ==================== -->
                            @if($donorJourney && $donorJourney->ttd_processing_date != null)
                                <div id="section5" class="section {{ $activeSection == 5 ? 'active' : '' }}">
                                    <form id="ttdValidationForm">
    
                                        <!-- Include TTD Validation Form Partial -->
                                        @include('testing_serology.donor-journey.update_donor.ttd_validation')
    
                                        <!-- Submit Button -->
                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-secondary px-4 py-2 fw-semibold" onclick="prevSection('section4')">Back</button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                            <!-- ==================== Section 5 End ==================== -->
    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- ==================== Multi-Step Donor Journey Container End ==================== -->

<x-footer />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

  document.addEventListener("DOMContentLoaded", () => {

    // ===== Section Navigation =====
    window.showSection = (id) => {
      document.querySelectorAll(".section").forEach(s => s.classList.remove("active"));
      document.getElementById(id)?.classList.add("active");
      updateStepper(id);
    };
    window.nextSection = (id) => {
      if (validateSection(id)) { // Validate before showing next
        showSection(id);
      }
    };
    window.prevSection = showSection;

    // Allow user to click any step tab to navigate freely
    document.querySelectorAll(".stepper-item").forEach((step, idx) => {
      step.style.cursor = "pointer";
      step.addEventListener("click", () => {
        const targetSection = "section" + (idx + 1);
        if (document.getElementById(targetSection)) {
          showSection(targetSection);
        }
      });
    });

    function updateStepper(activeId) {
      const steps = document.querySelectorAll(".stepper-item");
      steps.forEach((step, idx) => {
        step.classList.remove("active", "completed");
        const stepNum = idx + 1;
        if ("section" + stepNum === activeId) step.classList.add("active");
        else if (stepNum < parseInt(activeId.replace("section", ""))) step.classList.add("completed");
      });
    }

    // ===== Section Validation =====
    function validateSection(nextSectionId) {
      clearErrors(); // remove previous errors
      let valid = true;

      if (nextSectionId === 'section2') { // Validate section 1 before moving to 2
        const method = document.querySelector('select[name="blood_group[method]"]');
        const bloodGroup = document.querySelector('select[name="blood_group[blood_group]"]');
        if (!method.value) {
          showError(method, "Method is required");
          valid = false;
        }
        if (!bloodGroup.value) {
          showError(bloodGroup, "Blood Group is required");
          valid = false;
        }
      }

      if (nextSectionId === 'section3') { // Validate section 2 before moving to 3
        const validatedBy = document.querySelector('input[name="validate_by"]'); // Add name="validate_by" to input
        if (validatedBy && !validatedBy.value) {
          showError(validatedBy, "Validated By is required");
          valid = false;
        }
      }

      if (nextSectionId === 'section4') { // Validate section 3 before moving to 4
        const donor = document.querySelector('input[name="component_processing[donor_id]"]');
        const componentType = document.querySelector('select[name="component_processing[component_type]"]');
        if (!donor.value) {
          showError(donor, "Donor must be selected");
          valid = false;
        }
        if (!componentType.value) {
          showError(componentType, "Component Type is required");
          valid = false;
        }
      }

      if (nextSectionId === 'section5') { // Validate section 4 before moving to 5
        const ttdMethods = document.querySelectorAll('select[name^="ttd[method]"]');
        const ttdBags = document.querySelectorAll('select[name^="ttd[bag]"]');

        ttdMethods.forEach(select => {
          if (!select.value) {
            showError(select, "Method is required");
            valid = false;
          }
        });

        // At least 1 bag row must have values filled
        let bagValid = false;
        document.querySelectorAll('tbody tr').forEach(row => {
          const selects = row.querySelectorAll('select[name^="ttd[bag]"]');
          if (selects.length > 0) {
            let filled = Array.from(selects).every(s => s.value !== "");
            if (filled) bagValid = true;
          }
        });
        if (!bagValid) {
          alert("At least one TTD Bag row must have all values filled");
          valid = false;
        }
      }

      return valid;
    }

    function showError(el, msg) {
      let errorEl = el.closest('.col-md-2, .col-md-3, .col-md-4, .flex-grow-1')?.querySelector('.error-message');
      if (!errorEl) {
        // create error div if not exist
        errorEl = document.createElement('div');
        errorEl.className = 'error-message text-danger small mt-1';
        el.parentNode.appendChild(errorEl);
      }
      errorEl.textContent = msg;
    }

    function clearErrors() {
      document.querySelectorAll('.error-message').forEach(e => e.textContent = '');
    }

  });
</script>

<!-- Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const oneRadio = document.getElementById('antibody_one');
    const threeRadio = document.getElementById('antibody_three');
    const dropdowns = document.getElementById('antibody-dropdowns');
    const oneDropdown = document.getElementById('dropdown-one');
    const threeDropdowns = document.getElementById('dropdown-three');

    function toggleDropdowns() {
        dropdowns.style.display = 'block';
        if (oneRadio.checked) {
            oneDropdown.style.display = 'block';
            threeDropdowns.style.display = 'none';
        } else if (threeRadio.checked) {
            oneDropdown.style.display = 'none';
            threeDropdowns.style.display = 'block';
        } else {
            dropdowns.style.display = 'none';
        }
    }

    oneRadio.addEventListener('change', toggleDropdowns);
    threeRadio.addEventListener('change', toggleDropdowns);
});
</script>

<!-- =================== JS Auto-fill =================== -->
<script>
  document.addEventListener("DOMContentLoaded", () => {


const bloodGroupData = {
    "A+":   { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

    "A-":   { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

    "B+":   { anti_a: "0", anti_b: "+", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "NA", anti_h: "NA", a_cell: "+", b_cell: "0", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

    "B-":   { anti_a: "0", anti_b: "+", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "NA", anti_h: "NA", a_cell: "+", b_cell: "0", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

    "AB+":  { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

    "AB-":  { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "+", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

    "O+":   { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "+", anti_d2: "+", anti_a1: "NA", anti_h: "+", a_cell: "+", b_cell: "+", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

    "O-":   { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "0", anti_d2: "0", anti_a1: "NA", anti_h: "+", a_cell: "+", b_cell: "+", o_cell: "+", igg_m: "0", igg_m1: "0", igg_m2: "0" },

    "BomO+": { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "+", anti_d2: "+", anti_a1: "NA", anti_h: "0", a_cell: "+", b_cell: "+", o_cell: "+", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

    "BomO-": { anti_a: "0", anti_b: "0", anti_ab: "0", anti_d1: "0", anti_d2: "0", anti_a1: "NA", anti_h: "0", a_cell: "+", b_cell: "+", o_cell: "+", igg_m: "0", igg_m1: "0", igg_m2: "0" },

    "A2B+": { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

    "A2B-": { anti_a: "+", anti_b: "+", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "0", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" },

    "A2+":  { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "+", anti_d2: "+", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "NA", igg_m1: "NA", igg_m2: "NA" },

    "A2-":  { anti_a: "+", anti_b: "0", anti_ab: "+", anti_d1: "0", anti_d2: "0", anti_a1: "0", anti_h: "NA", a_cell: "0", b_cell: "+", o_cell: "0", igg_m: "0", igg_m1: "0", igg_m2: "0" }
};


    const select = document.getElementById('bloodGroupSelect');
    const preSelected = select.value;

    if (preSelected && bloodGroupData[preSelected]) {
      autoFill(preSelected);
    }

    select.addEventListener('change', e => autoFill(e.target.value));

    function autoFill(group) {
      const data = bloodGroupData[group];
      if (!data) return;

      Object.entries(data).forEach(([key, val]) => {
        const field =
          document.querySelector(`select[name="blood_group[cell][${key}]"]`) ||
          document.querySelector(`select[name="blood_group[weakd][${key}]"]`) ||
          document.querySelector(`select[name="blood_group[reverse][${key}]"]`);
        if (field) field.value = val;
      });
    }
  });
</script>






<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Section 1: Blood Test Form
    const bloodTestSaveBtn = document.querySelector('#section1 button');
    if (bloodTestSaveBtn) {
      bloodTestSaveBtn.addEventListener('click', function (e) {
        e.preventDefault();
        handleBloodTestSaveAndNext();
      });
    }

    // Section 2: Blood Test Validate Form
    const bloodTestValidateBtn = document.getElementById('bloodTestValidateFormButton');
    if (bloodTestValidateBtn) {
      bloodTestValidateBtn.addEventListener('click', function (e) {
        e.preventDefault();
        handleBloodTestValidateSaveAndNext();
      });
    }
  });

  // Section 1 validation
//   function validateBloodTestSection() {
//     const form = document.getElementById('bloodTestForm');
//     if (!form) return false;
//     let isValid = true;

//     const methodSelect = form.querySelector('select[name="blood_group[method]"]');
//     const bloodGroupSelect = form.querySelector('select[name="blood_group[blood_group]"]');

//     if (methodSelect && methodSelect.value === "") {
//       methodSelect.classList.add('is-invalid');
//       isValid = false;
//     } else if (methodSelect) methodSelect.classList.remove('is-invalid');

//     if (bloodGroupSelect && bloodGroupSelect.value === "") {
//       bloodGroupSelect.classList.add('is-invalid');
//       isValid = false;
//     } else if (bloodGroupSelect) bloodGroupSelect.classList.remove('is-invalid');

//     return isValid;
//   }
function validateBloodTestSection() {
    const form = document.getElementById('bloodTestForm');
    if (!form) return false;

    let isValid = true;

    const methodSelect = form.querySelector('select[name="blood_group[method]"]');
    const bloodGroupSelect = form.querySelector('select[name="blood_group[blood_group]"]');

    // Clear old errors
    document.querySelector('.error-method').textContent = "";
    document.querySelector('.error-blood-group').textContent = "";

    // Validate Method
    if (methodSelect.value === "") {
        methodSelect.classList.add('is-invalid');
        document.querySelector('.error-method').textContent = "Method is required";
        isValid = false;
    } else {
        methodSelect.classList.remove('is-invalid');
    }

    // Validate Blood Group
    if (bloodGroupSelect.value === "") {
        bloodGroupSelect.classList.add('is-invalid');
        document.querySelector('.error-blood-group').textContent = "Blood Group is required";
        isValid = false;
    } else {
        bloodGroupSelect.classList.remove('is-invalid');
    }

    return isValid;
}


  // Section 1 Save & Next (reload page on success)
  function handleBloodTestSaveAndNext() {
    if (!validateBloodTestSection()) return;

    const form = document.getElementById('bloodTestForm');
    const formData = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json'
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: data.message || 'Blood Group testing successfully.',
            confirmButtonText: 'OK'
          }).then(() => {
            // Reload the page after user clicks OK
            location.reload();
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: data.message || 'Could not save data.'
          });
        }
      })
      .catch(err => {
        console.error(err);
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: 'An unexpected error occurred.'
        });
      });
  }

  // Section 2 validation
  function validateBloodTestValidateSection() {
    const form = document.getElementById('bloodTestValidateForm');
    if (!form) return false;
    let isValid = true;

    const methodInput = form.querySelector('input[name="validate[method]"]');
    const bloodGroupInput = form.querySelector('input[name="validate[blood_group]"]');

    if (methodInput && methodInput.value.trim() === "") {
      methodInput.classList.add('is-invalid');
      isValid = false;
    } else if (methodInput) methodInput.classList.remove('is-invalid');

    if (bloodGroupInput && bloodGroupInput.value.trim() === "") {
      bloodGroupInput.classList.add('is-invalid');
      isValid = false;
    } else if (bloodGroupInput) bloodGroupInput.classList.remove('is-invalid');

    return isValid;
  }

  // Section 2 Save & Next (reload page on success)
  function handleBloodTestValidateSaveAndNext() {
    if (!validateBloodTestValidateSection()) return;

    const form = document.getElementById('bloodTestValidateForm');
    const formData = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json'
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: data.message || 'Blood Group testing successfully.',
            confirmButtonText: 'OK'
          }).then(() => {
            // Reload the page after user clicks OK
            location.reload();
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: data.message || 'Could not save data.'
          });
        }
      })
      .catch(err => {
        console.error(err);
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: 'An unexpected error occurred.'
        });
      });
  }

  // Optional: section navigation functions (if still needed)
  function nextSection(sectionId) {
    document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
    const nextSec = document.getElementById(sectionId);
    if (nextSec) nextSec.classList.add('active');
  }

  function prevSection(sectionId) {
    document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
    const prevSec = document.getElementById(sectionId);
    if (prevSec) prevSec.classList.add('active');
  }
</script>


<script>
  document.getElementById('validatedDonorSelect').addEventListener('change', function () {
    const selected = this.selectedOptions[0];
    if (!selected || !selected.value) return;

    // Fill hidden IDs
    document.getElementById('donorIdField').value = selected.dataset.donorId;
    document.getElementById('donorJourneyIdField').value = selected.value;

    // Fill other fields
    document.getElementById('componentType').value = selected.dataset.componentType || '';
    document.getElementById('bagCount').value = selected.dataset.bagCount || '';
    document.getElementById('maxProcessHrs').value = selected.dataset.maxProcessHrs || 6;
    document.getElementById('bagType').value = selected.dataset.bagType || '';
    document.getElementById('machine').value = selected.dataset.machine || '';
  });
</script>

<script>
$(document).ready(function () {

  // === Helper functions ===
  function showError(element, message) {
    element.addClass('is-invalid');
    if (element.next('.invalid-feedback').length === 0) {
      element.after('<div class="invalid-feedback">' + message + '</div>');
    } else {
      element.next('.invalid-feedback').text(message);
    }
  }

  function clearErrors() {
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').remove();
  }

  // === Bag Count Auto Logic ===
  function setBagCountBasedOnType(bagType) {
    const bagCountSelect = $('#bagCount');
    let count = '';

    switch (bagType) {
      case 'SINGLE_350':
        count = 1;
        break;
        case 'SDP_250':
        count = 1;
        break;
      case 'DS_350':
      case 'DS_450':
        count = 2;
        break;
      case 'TBS_350':
      case 'TBS_450':
        count = 3;
        break;
      case 'QBS_350':
      case 'QBS_450':
        count = 4;
        break;
      default:
        count = '';
    }

    if (count) {
      bagCountSelect.val(count);
    } else {
      bagCountSelect.val('');
    }
  }

  // === Donor Change Event ===
  $('#validatedDonorSelect').on('change', function () {
    const selected = $(this).find('option:selected');

    const donorId = selected.data('donor-id') || '';
    const donorJourneyId = selected.val() || '';
    const componentType = selected.data('component-type') || '';
    const bagCount = selected.data('bag-count') || '';
    const maxProcessHrs = selected.data('max-process-hrs') || 6;
    const bagType = selected.data('bag-type') || '';
    const machine = selected.data('machine') || '';

    // Fill form fields
    $('#donorIdField').val(donorId);
    $('#donorJourneyIdField').val(donorJourneyId);
    $('#componentType').val(componentType);
    $('#bagCount').val(bagCount);
    $('#maxProcessHrs').val(maxProcessHrs);
    $('#bagType').val(bagType);
    $('#bagTypeHidden').val(bagType);
    $('#machine').val(machine);

    // Apply bag count logic automatically
    if (bagType) setBagCountBasedOnType(bagType);

    console.log("Donor selected:", { donorId, donorJourneyId, componentType, bagCount, maxProcessHrs, bagType, machine });
  });

  // === Also trigger bag count change manually if needed ===
  $('#bagType').on('change', function () {
    setBagCountBasedOnType($(this).val());
  });

  // === Save button click ===
  $('#componentProcessingFormbutton').on('click', function () {
    clearErrors();
    let isValid = true;

    const donorJourneyId = $('#validatedDonorSelect').val();
    const donorId = $('#donorIdField').val();
    const componentType = $('#componentType').val();
    const bagCount = $('#bagCount').val();
    const maxProcessHrs = $('#maxProcessHrs').val();
    const bagType = $('#bagTypeHidden').val();
    const machine = $('#machine').val();
    const date = $('input[name="component_processing[date]"]').val();
    const time = $('input[name="component_processing[time]"]').val();
    const technician = $('input[name="component_processing[technician]"]').val();

    if (!donorJourneyId) { showError($('#validatedDonorSelect'), 'Please select a validated donor.'); isValid = false; }
    if (!componentType) { showError($('#componentType'), 'Please select a component type.'); isValid = false; }
    if (!bagCount) { showError($('#bagCount'), 'Please select a bag count.'); isValid = false; }
    if (!maxProcessHrs || maxProcessHrs <= 0) { showError($('#maxProcessHrs'), 'Please enter max process hours.'); isValid = false; }
    if (!bagType) { showError($('#bagType'), 'Please select a bag type.'); isValid = false; }


    if (!isValid) return;

    // Prepare payload
    let formData = {
      donor_id: donorId,
      donor_journey_id: donorJourneyId,
      component_processing: {
        component_type: componentType,
        bag_count: bagCount,
        max_process_hrs: maxProcessHrs,
        bag_type: bagType,
        machine: machine,
        date: date,
        time: time,
        technician: technician
      }
    };

    // Collect mb_vol + result fields
    formData.mb_vol = {};
    $('.mb-vol-input').each(function () {
      const id = $(this).data('id');
      formData.mb_vol[id] = $(this).val();
    });

    formData.result = {};
    $('.result-select').each(function () {
      const id = $(this).data('id');
      formData.result[id] = $(this).val();
    });

    // AJAX call
    $.ajax({
      url: "{{ route('testing.serology.component-initial-bloodgroup', $company) }}",
      type: "POST",
      data: formData,
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      success: function (response) {
        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message,
        }).then(() => location.reload());
      },
      error: function (xhr) {
        if (xhr.status === 422) {
          const errors = xhr.responseJSON.errors;
          $.each(errors, function (key, message) {
            const input = $('[name="' + key + '"], [name="' + key + '[]"]');
            if (input.length) showError(input, message[0]);
          });
        } else {
          alert('Something went wrong. Please try again.');
        }
      }
    });
  });

  // Trigger auto-fill on page load if preselected donor exists
  if ($('#validatedDonorSelect').val()) {
    $('#validatedDonorSelect').trigger('change');
  }

});
</script>

<script>
$(document).ready(function() {
    $('#componentChildrenFormButton').on('click', function () {
        $.ajax({
            url: "{{ route('testing.serology.component-child-update', $company) }}",
            type: "POST",
            data: $('#componentProcessingEach').serialize(),
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message,
                }).then(() => location.reload());
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let messages = Object.values(errors).map(e => e[0]).join("\n");
                    alert(messages);
                } else {
                    alert('Something went wrong!');
                }
            }
        });
    });
});
</script>



<script>


//   document.addEventListener("DOMContentLoaded", () => {

//     // ===== Section Navigation =====
//     window.showSection = (id) => {
//       document.querySelectorAll(".section").forEach(s => s.classList.remove("active"));
//       document.getElementById(id)?.classList.add("active");
//       updateStepper(id);
//     };

//     window.nextSection = (id) => {
//       if (validateSection(id)) {
//         showSection(id);
//       }
//     };

//     window.prevSection = showSection;

//     function updateStepper(activeId) {
//       const steps = document.querySelectorAll(".stepper-item");
//       steps.forEach((step, idx) => {
//         step.classList.remove("active", "completed");
//         const stepNum = idx + 1;
//         if ("section" + stepNum === activeId) step.classList.add("active");
//         else if (stepNum < parseInt(activeId.replace("section", ""))) step.classList.add("completed");
//       });
//     }

//     // ===== Section Validation =====
//     function validateSection(nextSectionId) {
//       clearErrors();
//       let valid = true;

//       if (nextSectionId === 'section4') {
//         const donor = document.querySelector('input[name="component_processing[donor_id]"]');
//         const componentType = document.querySelector('select[name="component_processing[component_type]"]');
//         if (!donor.value) { showError(donor, "Donor must be selected"); valid = false; }
//         if (!componentType.value) { showError(componentType, "Component Type is required"); valid = false; }
//       }

//       return valid;
//     }

//     function showError(el, msg) {
//       let errorEl = el.closest('.flex-grow-1, .col-md-2, .col-md-3, .col-md-4')?.querySelector('.error-message');
//       if (!errorEl) {
//         errorEl = document.createElement('div');
//         errorEl.className = 'error-message text-danger small mt-1';
//         el.parentNode.appendChild(errorEl);
//       }
//       errorEl.textContent = msg;
//     }

//     function clearErrors() {
//       document.querySelectorAll('.error-message').forEach(e => e.textContent = '');
//     }

//     // ===== Save & Next Button AJAX =====


// const saveNextBtn = document.getElementById('componentProcessingCompleteBtn');

// if (saveNextBtn) {
//   saveNextBtn.addEventListener('click', function () {
//     clearErrors();

//     // Collect all donor journey IDs from the hidden inputs
//     const journeyInputs = document.querySelectorAll('input[name="component_processing_journey[]"]');
//     const donorJourneyIds = Array.from(journeyInputs).map(input => input.value).filter(Boolean);

//     if (donorJourneyIds.length === 0) {
//       alert("No Donor Journey IDs found!");
//       return;
//     }

//     fetch("{{ route('testing.serology.component-processing-complete', $company) }}", {
//       method: "POST",
//       headers: {
//         "Content-Type": "application/json",
//         "X-CSRF-TOKEN": "{{ csrf_token() }}"
//       },
//       body: JSON.stringify({ donor_journey_ids: donorJourneyIds })
//     })
//       .then(res => res.json())
//       .then(data => {
//         if (data.success) {
//           showSection('section4');
//           location.reload(); // go to next section
//         } else {
//           alert(data.message || "Something went wrong");
//         }
//       })
//       .catch(err => {
//         console.error(err);
//         alert("Error processing request.");
//       });
//   });
// }


//     });
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {

    // ============================
    // SECTION NAVIGATION
    // ============================
    window.showSection = (id) => {
      document.querySelectorAll(".section").forEach(s => s.classList.remove("active"));
      document.getElementById(id)?.classList.add("active");
      updateStepper(id);
    };

    window.nextSection = (id) => {
      if (validateSection(id)) {
        showSection(id);
      }
    };

    window.prevSection = showSection;

    // Allow user to click any step tab to navigate freely
    document.querySelectorAll(".stepper-item").forEach((step, idx) => {
      step.style.cursor = "pointer";
      step.addEventListener("click", () => {
        const targetSection = "section" + (idx + 1);
        if (document.getElementById(targetSection)) {
          showSection(targetSection);
        }
      });
    });

    function updateStepper(activeId) {
      const steps = document.querySelectorAll(".stepper-item");
      steps.forEach((step, idx) => {
        step.classList.remove("active", "completed");
        const stepNum = idx + 1;

        if ("section" + stepNum === activeId) {
          step.classList.add("active");
        } else if (stepNum < parseInt(activeId.replace("section", ""))) {
          step.classList.add("completed");
        }
      });
    }


    // ============================
    // VALIDATION
    // ============================
    function validateSection(nextSectionId) {
      clearErrors();
      let valid = true;

      if (nextSectionId === 'section4') {
        const donor = document.querySelector('input[name="component_processing[donor_id]"]');
        const componentType = document.querySelector('select[name="component_processing[component_type]"]');

        if (!donor.value) {
          showError(donor, "Donor must be selected");
          valid = false;
        }
        if (!componentType.value) {
          showError(componentType, "Component Type is required");
          valid = false;
        }
      }

      return valid;
    }


    function showError(el, msg) {
      let errorEl = el.closest('.flex-grow-1, .col-md-2, .col-md-3, .col-md-4')?.querySelector('.error-message');

      if (!errorEl) {
        errorEl = document.createElement('div');
        errorEl.className = 'error-message text-danger small mt-1';
        el.parentNode.appendChild(errorEl);
      }
      errorEl.textContent = msg;
    }

    function clearErrors() {
      document.querySelectorAll('.error-message').forEach(e => e.remove());
    }



    // ============================
    // SDP_250 LOGIC
    // ============================
    const bagType = document.getElementById("bagType");
    const sdpForm = document.getElementById("componentSDPForm");

    const pltInput = document.getElementById("component_processing_plt");
    const hbInput  = document.getElementById("component_processing_hb");

    function toggleSDPForm() {
      if (!bagType) return;

      if (bagType.value === "SDP_250") {

        // Show fields + enable input + required
        sdpForm.style.display = "block";

        pltInput.removeAttribute("disabled");
        hbInput.removeAttribute("disabled");

      } else {

        // Hide fields + reset to 0 + disable inputs
        sdpForm.style.display = "none";

        pltInput.value = 0;
        hbInput.value  = 0;

        pltInput.setAttribute("disabled", true);
        hbInput.setAttribute("disabled", true);

        clearErrors();
      }
    }

    // On change
    bagType?.addEventListener("change", toggleSDPForm);

    // On load
    toggleSDPForm();



    // ============================
    // SAVE & NEXT BUTTON (AJAX)
    // ============================
    const saveNextBtn = document.getElementById('componentProcessingCompleteBtn');

    if (saveNextBtn) {
      saveNextBtn.addEventListener('click', function () {
        
        clearErrors();
        let valid = true;

        // --- SDP_250 VALIDATION ---
        if (bagType && bagType.value === "SDP_250") {

          if (!pltInput.value || parseFloat(pltInput.value) < 1.5) {
            showError(pltInput, "PLT is required (min 1.5)");
            valid = false;
          }

          if (!hbInput.value || parseFloat(hbInput.value) < 12) {
            showError(hbInput, "HB is required (min 12)");
            valid = false;
          }
        }

        if (!valid) {
          return; // Stop submission
        }

        // --- Continue with original submit logic ---
        const journeyInputs = document.querySelectorAll('input[name="component_processing_journey[]"]');
        const donorJourneyIds = Array.from(journeyInputs)
                                      .map(input => input.value)
                                      .filter(Boolean);

        if (donorJourneyIds.length === 0) {
          alert("No Donor Journey IDs found!");
          return;
        }

        const cpDate = document.querySelector('input[name="component_processing[date]"]')?.value;
        const cpTime = document.querySelector('input[name="component_processing[time]"]')?.value;

        fetch("{{ route('testing.serology.component-processing-complete', $company) }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({
            donor_journey_ids: donorJourneyIds,
            date: cpDate,
            time: cpTime,
            component_processing: {
                plt: pltInput.value || 0,
                hb: hbInput.value || 0,
                date: cpDate,
                time: cpTime
            }
          })

        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            showSection('section4');
            location.reload();  
          } else {
            alert(data.message || "Something went wrong");
          }
        })
        .catch(err => {
          console.error(err);
          alert("Error processing request.");
        });

      });
    }

});
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('bagSearch');
    
    if (!searchInput) return;

    searchInput.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        
        // Get all rows in all tables with class "ttd-bag-row"
        const rows = document.querySelectorAll('.ttd-bag-row');

        rows.forEach(row => {
            const bagCell = row.querySelector('td:first-child'); // first td = Bag Barcode
            if (!bagCell) return;

            const text = bagCell.textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = ''; // show row
            } else {
                row.style.display = 'none'; // hide row
            }
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form           = document.getElementById('ttdProcessingForm');
    const ttdTableBody   = document.getElementById('ttdTableBody'); // only exists in fallback table
    const selectAll      = document.getElementById('selectAllBags');
    const bagSearchInput = document.getElementById('bagSearch');

    const donorSelect    = document.getElementById('ComponentDonorSelect');
    const donorAgeInput  = document.getElementById('donorAge');

    /* --------------------------------------------
       PRELOAD ALL DONOR DATA (same as original)
    -------------------------------------------- */
    const allDonorData = @json(
        ($donorJourney && $donorJourney->ttd_processing_date != null )
            ? [$donorJourney->load(['components.children', 'donor'])]
            : $allComponentDonorJourney->load(['components.children', 'donor'])
    ) || [];

    console.log('allDonorData', allDonorData);

    /* --------------------------------------------
       HELPERS
    -------------------------------------------- */

    // Unique first child per donor_journey_id
    function getUniqueChildrenByJourney() {
        const seenJourneyIds = new Set();
        const uniqueChildren = [];

        allDonorData.forEach(donor => {
            donor.components?.forEach(component => {
                component.children?.forEach(child => {
                    if (!seenJourneyIds.has(child.donor_journey_id)) {
                        seenJourneyIds.add(child.donor_journey_id);
                        uniqueChildren.push(child);
                    }
                });
            });
        });

        return uniqueChildren;
    }

    /* --------------------------------------------
       RENDER BAG ROWS  (with checkbox, NO delete)
       Used only for the fallback table (when tbody#ttdTableBody exists)
    -------------------------------------------- */
    function renderBagRows(children) {
        if (!ttdTableBody) return; // in groupedBags case, table is rendered from Blade

        // Remove existing bag rows
        ttdTableBody.querySelectorAll('.ttd-bag-row').forEach(row => row.remove());

        if (!children || children.length === 0) return;

        children.forEach((child, index) => {
            const tr = document.createElement('tr');
            tr.classList.add('ttd-bag-row');
            tr.dataset.row = index + 1;
            tr.dataset.childId = child.id || '';

            tr.innerHTML = `
                <!-- Column 1: checkbox -->
                <td>
                    <input type="checkbox" class="bag-select-checkbox" data-bag-id="${child.id}">
                </td>

                <!-- Column 2: Bag Barcode + hidden journey ids -->
                <td>
                    ${child.bagbarcode || 'Bag ' + (index + 1)}
                    <input type="hidden" class="donor-journey-id" value="${child.donor_journey_id}">
                    <input type="hidden" class="donor-journey-data-id" value="${child.id}">
                </td>

                <!-- HIV / HCV / HBSAG / VDRL -->
                ${['hiv','hcv','hbsag','vdrl'].map(t => `
                    <td>
                        <select class="form-select ttd-bag-select" data-test="${t}">
                            <option value="">-- Select --</option>
                            <option value="Reactive"     ${child['result_'+t]==='Reactive'?'selected':''}>Reactive</option>
                            <option value="Non-Reactive" ${!child['result_'+t] || child['result_'+t]==='Non-Reactive'?'selected':''}>Non-Reactive</option>
                        </select>
                    </td>
                `).join('')}

                <!-- MP -->
                <td>
                    <select class="form-select ttd-bag-select" data-test="mp">
                        <option value="">-- Select --</option>
                        <option value="Positive" ${child['result_mp']==='Positive'?'selected':''}>Positive</option>
                        <option value="Negative" ${child['result_mp']==='Negative'?'selected':''}>Negative</option>
                    </select>
                </td>

                <!-- Action column empty (no cross button) -->
               
            `;

            ttdTableBody.appendChild(tr);
        });
    }

    /* --------------------------------------------
       INITIAL LOAD (only for fallback table)
    -------------------------------------------- */
    if (ttdTableBody) {
        renderBagRows(getUniqueChildrenByJourney());
    }

    /* --------------------------------------------
       DONOR DROPDOWN CHANGE  (keep original logic)
    -------------------------------------------- */
    if (donorSelect && ttdTableBody) {
        donorSelect.addEventListener('change', function () {
            const donorId        = this.value;
            const selectedOption = this.selectedOptions[0];

            if (donorAgeInput) {
                donorAgeInput.value = selectedOption?.dataset.age || '';
            }

            if (!donorId) {
                renderBagRows(getUniqueChildrenByJourney());
                return;
            }

            const donorJourney = allDonorData.find(d => d.id == donorId);
            const children = donorJourney?.components?.flatMap(c => c.children ?? []) ?? [];
            renderBagRows(children);
        });
    }

    /* --------------------------------------------
       SELECT ALL CHECKBOX
    -------------------------------------------- */
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            const checked = this.checked;
            document.querySelectorAll('.bag-select-checkbox')
                .forEach(cb => cb.checked = checked);
        });
    }

    /* --------------------------------------------
       BAG SEARCH (works for both static and JS rows)
    -------------------------------------------- */
    if (bagSearchInput) {
        bagSearchInput.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.ttd-bag-row').forEach(row => {
                // col1 = checkbox, col2 = bag barcode
                const barcodeCell = row.querySelector('td:nth-child(2)');
                const barcodeText = (barcodeCell?.textContent || '').toLowerCase();
                row.style.display = barcodeText.includes(term) ? '' : 'none';
            });
        });
    }

    /* --------------------------------------------
       SUBMIT: send only selected rows
    -------------------------------------------- */
    // if (form) {
    //     form.addEventListener('submit', function (e) {
    //         e.preventDefault();

    //         const mainDonorJourneyId     = form.querySelector('[name="donor_journey_id"]').value;
    //         const mainDonorJourneyDataId = form.querySelector('[name="donor_journey_data_id"]').value;

    //         // Only selected rows
    //         const checkedRows = document.querySelectorAll('.bag-select-checkbox:checked');
    //         if (checkedRows.length === 0) {
    //             Swal.fire('Validation Error', 'Please select at least one bag row.', 'error');
    //             return;
    //         }

    //         // Method row (global for each test type)
    //         const methodSelections = {};
    //         document.querySelectorAll('.ttd-method-select').forEach(select => {
    //             const key = (select.dataset.test || '').toUpperCase();
    //             if (key) methodSelections[key] = select.value;
    //         });

    //         let tests = [];

    //         try {
    //             checkedRows.forEach(cb => {
    //                 const row = cb.closest('.ttd-bag-row');
    //                 if (!row) return;

    //                 const donorJourneyId =
    //                     row.querySelector('.donor-journey-id')?.value || mainDonorJourneyId;
    //                 const donorJourneyDataId =
    //                     row.querySelector('.donor-journey-data-id')?.value || mainDonorJourneyDataId;

    //                 row.querySelectorAll('.ttd-bag-select').forEach(select => {
    //                     const testType   = (select.dataset.test || '').toUpperCase();
    //                     const testResult = select.value;
    //                     const method     = methodSelections[testType] || '';

    //                     if (!method || !testResult) {
    //                         throw {
    //                             type: 'validation',
    //                             message: 'For all selected rows, please select method and result for each test.'
    //                         };
    //                     }

    //                     tests.push({
    //                         test_type: testType,
    //                         method: method,
    //                         test_result: testResult,
    //                         test_donor_journey_id: donorJourneyId,
    //                         test_donor_journey_data_id: donorJourneyDataId
    //                     });
    //                 });
    //             });
    //         } catch (err) {
    //             Swal.fire(
    //                 'Validation Error',
    //                 err.message || 'Invalid input in selected rows.',
    //                 'error'
    //             );
    //             return;
    //         }

    //         if (tests.length === 0) {
    //             Swal.fire('Validation Error', 'No tests found to submit.', 'error');
    //             return;
    //         }

    //         // AJAX submit
    //         fetch(form.action, {
    //             method: "POST",
    //             headers: {
    //                 "Content-Type": "application/json",
    //                 "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    //             },
    //             body: JSON.stringify({
    //                 donor_journey_id: mainDonorJourneyId,
    //                 donor_journey_data_id: mainDonorJourneyDataId,
    //                 tests: tests
    //             })
    //         })
    //         .then(res => res.json())
    //         .then(data => {
    //             if (data.status === 'success') {
    //                 Swal.fire({
    //                     icon: 'success',
    //                     title: 'Saved!',
    //                     text: data.message,
    //                     timer: 2000,
    //                     showConfirmButton: false
    //                 }).then(() => {
    //                     location.reload();
    //                 });
    //             } else {
    //                 Swal.fire('Error', data.message || 'Something went wrong.', 'error');
    //             }
    //         })
    //         .catch(err => {
    //             console.error(err);
    //             Swal.fire('Error', 'Request failed. Check console for details.', 'error');
    //         });
    //     });
    // }
if (form) {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // CLEAR OLD ERRORS
        document.querySelectorAll('.ttd-error').forEach(el => el.remove());

        const mainDonorJourneyId     = form.querySelector('[name="donor_journey_id"]').value;
        const mainDonorJourneyDataId = form.querySelector('[name="donor_journey_data_id"]').value;

        // Selected rows
        const checkedRows = document.querySelectorAll('.bag-select-checkbox:checked');
        if (checkedRows.length === 0) {
            Swal.fire('Validation Error', 'Please select at least one bag row.', 'error');
            return;
        }

        let hasError = false;

        // 🚀 VALIDATE METHOD ROW (Only once per test type)
        const methodSelections = {};
        document.querySelectorAll('.ttd-method-select').forEach(select => {
            const testKey = (select.dataset.test || '').toUpperCase();
            const value = select.value;

            methodSelections[testKey] = value;

            if (!value) {
                hasError = true;

                // Only add error if not already added
                if (!select.parentElement.querySelector('.ttd-error')) {
                    let errorDiv = document.createElement("div");
                    errorDiv.className = "ttd-error";
                    errorDiv.innerText = "Method is required";
                    select.parentElement.appendChild(errorDiv);
                }
            }
        });

        let tests = [];

        // 🚀 VALIDATE EACH SELECTED ROW (results only)
        checkedRows.forEach(cb => {
            const row = cb.closest('.ttd-bag-row');
            if (!row) return;

            const donorJourneyId =
                row.querySelector('.donor-journey-id')?.value || mainDonorJourneyId;

            const donorJourneyDataId =
                row.querySelector('.donor-journey-data-id')?.value || mainDonorJourneyDataId;

            row.querySelectorAll('.ttd-bag-select').forEach(select => {
                const testType = (select.dataset.test || '').toUpperCase();
                const testResult = select.value;
                const method     = methodSelections[testType] || "";

                // RESULT REQUIRED (Row specific)
                if (!testResult) {
                    hasError = true;

                    let errorDiv = document.createElement("div");
                    errorDiv.className = "ttd-error";
                    errorDiv.innerText = "Result is required";

                    // Avoid duplicate errors
                    if (!select.parentElement.querySelector('.ttd-error')) {
                        select.parentElement.appendChild(errorDiv);
                    }
                }

                // ❌ NO METHOD CHECK INSIDE ROWS (prevents duplicate messages)

                tests.push({
                    test_type: testType,
                    method: method,
                    test_result: testResult,
                    test_donor_journey_id: donorJourneyId,
                    test_donor_journey_data_id: donorJourneyDataId
                });
            });
        });

        // STOP if JS validation has errors
        if (hasError) {
            Swal.fire("Validation Error", "Please fix the highlighted fields.", "error");
            return;
        }

        // 🚀 AJAX SUBMIT (ONLY IF NO ERRORS)
        fetch(form.action, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                donor_journey_id: mainDonorJourneyId,
                donor_journey_data_id: mainDonorJourneyDataId,
                tests: tests
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', data.message || 'Something went wrong.', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Request failed. Check console.', 'error');
        });
    });
}



});
</script>


<script>
//   document.addEventListener('DOMContentLoaded', function () {
//     const donorSelect = document.getElementById('ComponentDonorSelect');
//     const donorAgeInput = document.getElementById('donorAge');
//     const ttdTableBody = document.getElementById('ttdTableBody');
//     const bagSearchInput = document.getElementById('bagSearch');

//     // Preload all donor journeys with children safely
//     const allDonorData = @json(
//     ($donorJourney && $donorJourney->ttd_processing_date != null )
//       ? [$donorJourney->load(['components.children', 'donor'])]
//       : $allComponentDonorJourney->load(['components.children', 'donor'])
//   ) || [];
//   console.log(allDonorData);

//     let bagCounter = 0;

   
// function getUniqueChildrenByJourney() {
//     const seenJourneyIds = new Set();
//     const uniqueChildren = [];

//     allDonorData.forEach(donor => {
//         donor.components?.forEach(component => {
//             component.children?.forEach(child => {
//                 if (!seenJourneyIds.has(child.donor_journey_id)) {
//                     seenJourneyIds.add(child.donor_journey_id);
//                     uniqueChildren.push(child);
//                 }
//             });
//         });
//     });

//     return uniqueChildren;
// }

// // Render bag rows
// function renderBagRows(children) {
//     // Remove existing bag rows
//     ttdTableBody.querySelectorAll('.ttd-bag-row').forEach(row => row.remove());

//     if (!children || children.length === 0) return;

//     children.forEach((child, index) => {
//         const tr = document.createElement('tr');
//         tr.classList.add('ttd-bag-row');
//         tr.dataset.row = index + 1;
//         tr.dataset.childId = child.id || '';

//         tr.innerHTML = `
//             <td>${child.bagbarcode || 'Bag ' + (index + 1)}
//                 <input type="hidden" class="donor-journey-id" value="${child.donor_journey_id}">
//                 <input type="hidden" class="donor-journey-data-id" value="${child.id}">
//             </td>
            
//             ${['hiv','hcv','hbsag','vdrl'].map(t => `
//                 <td>
//                     <select name="ttd[bag][${index + 1}][${t}]" class="form-select ttd-bag-select" data-test="${t}">
//                         <option value="">-- Select --</option>
//                         <option value="Reactive" ${child['result_'+t]==='Reactive'?'selected':''}>Reactive</option>
//                         <option value="Non-Reactive" ${!child['result_'+t]||child['result_'+t]==='Non-Reactive'?'selected':''}>Non-Reactive</option>
//                     </select>
//                 </td>
//             `).join('')}
//             ${['mp'].map(t => `
//                 <td>
//                     <select name="ttd[bag][${index + 1}][${t}]" class="form-select ttd-bag-select" data-test="${t}">
//                         <option value="">-- Select --</option>
//                         <option value="Positive" ${child['result_'+t]==='Positive'?'selected':''}>Positive</option>
//                         <option value="Negative" ${child['result_'+t]==='Negative'?'selected':''}>Negative</option>
//                     </select>
//                 </td>
//             `).join('')}
//             <td class="text-center">
//                 <button type="button" class="btn btn-dark btn-sm remove-bag-btn" data-id="${child.id}">
//                     <i class="fa fa-times text-white"></i>
//                 </button>
//             </td>
//         `;
//         ttdTableBody.appendChild(tr);
//     });
// }

// // Initial load: show only unique first child per donor_journey_id
// renderBagRows(getUniqueChildrenByJourney());



//     // Initial load: show all children
//     // renderBagRows(getAllChildren());

//     // On donor change: update age & show donor's children
//     donorSelect.addEventListener('change', function () {
//       const donorId = this.value;
//       const selectedOption = this.selectedOptions[0];

//       donorAgeInput.value = selectedOption?.dataset.age || '';

//       if (!donorId) {
//         renderBagRows(getAllChildren());
//         return;
//       }

//       const donorJourney = allDonorData.find(d => d.id == donorId);
//       const children = donorJourney?.components?.flatMap(c => c.children ?? []) ?? [];
//       renderBagRows(children);
//     });

//     // Search by bag barcode
//     bagSearchInput.addEventListener('input', function () {
//       const term = this.value.toLowerCase();
//       ttdTableBody.querySelectorAll('.ttd-bag-row').forEach(row => {
//         const barcode = row.children[0].textContent.toLowerCase();
//         row.style.display = barcode.includes(term) ? '' : 'none';
//       });
//     });
//   });

  // Remove row and delete from DB


</script>

<script>
  $(document).on('click', '.remove-bag-btn', function () {
    let button = $(this);
    let childId = button.data('id');

    if (!childId) {
      button.closest('tr').remove(); // If no ID, just remove row
      return;
    }

    Swal.fire({
      title: 'Are you sure?',
      text: "This bag entry will be deleted permanently.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: '/serology/delete-bag/' + childId,
          type: 'DELETE',
          data: {
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function (res) {
            if (res.success) {
              Swal.fire({
                title: 'Deleted!',
                text: res.message || 'Bag deleted successfully.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
              }).then(() => {
                location.reload(); // reload after success
              });
            } else {
              Swal.fire('Error', res.message || 'Failed to delete bag.', 'error');
            }
          },
          error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire('Error', 'Error deleting bag.', 'error');
          }
        });
      }
    });
  });
</script>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('ttdProcessingForm');

    // Select all checkbox
    const selectAll = document.getElementById('selectAllBags');
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            const checked = this.checked;
            document.querySelectorAll('.bag-select-checkbox').forEach(cb => {
                cb.checked = checked;
            });
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const mainDonorJourneyId = form.querySelector('[name="donor_journey_id"]').value;
        const mainDonorJourneyDataId = form.querySelector('[name="donor_journey_data_id"]').value;

        // Only selected rows
        const checkedRows = document.querySelectorAll('.bag-select-checkbox:checked');
        if (checkedRows.length === 0) {
            Swal.fire('Validation Error', 'Please select at least one bag row to save.', 'error');
            return;
        }

        // Collect method row (global for each test type)
        const methodSelections = {};
        document.querySelectorAll('.ttd-method-select').forEach(select => {
            const testKey = (select.dataset.test || '').toUpperCase(); // e.g. HIV, HCV..
            if (testKey) {
                methodSelections[testKey] = select.value;
            }
        });

        let tests = [];

        try {
            checkedRows.forEach(checkbox => {
                const row = checkbox.closest('.ttd-bag-row');
                if (!row) return;

                // Per-row journey IDs (fallback to main if not present)
                const journeyIdInput = row.querySelector('.donor-journey-id');
                const journeyDataIdInput = row.querySelector('.donor-journey-data-id');

                const donorJourneyId = journeyIdInput ? journeyIdInput.value : mainDonorJourneyId;
                const donorJourneyDataId = journeyDataIdInput ? journeyDataIdInput.value : mainDonorJourneyDataId;

                row.querySelectorAll('.ttd-bag-select').forEach(select => {
                    const testType = (select.dataset.test || '').toUpperCase(); // e.g. HIV
                    const testResult = select.value;
                    const method = methodSelections[testType] || '';

                    // Validate only for selected rows
                    if (!method || !testResult) {
                        throw {
                            type: 'validation',
                            message: 'For all selected rows, please select method and result for each test.'
                        };
                    }

                    tests.push({
                        test_type: testType,
                        method: method,
                        test_result: testResult,
                        test_donor_journey_id: donorJourneyId,
                        test_donor_journey_data_id: donorJourneyDataId
                    });
                });
            });
        } catch (err) {
            if (err.type === 'validation') {
                Swal.fire('Validation Error', err.message, 'error');
                return;
            }
            console.error(err);
            Swal.fire('Error', 'Unexpected error while preparing tests.', 'error');
            return;
        }

        if (tests.length === 0) {
            Swal.fire('Validation Error', 'No tests found to submit for selected rows.', 'error');
            return;
        }

        const ttdProcDate = document.getElementById('ttd_processing_date')?.value;
        const ttdProcTime = document.getElementById('ttd_processing_time')?.value;

        // AJAX request
        fetch(form.action, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                donor_journey_id: mainDonorJourneyId,
                donor_journey_data_id: mainDonorJourneyDataId,
                date: ttdProcDate,
                time: ttdProcTime,
                ttd_processing_date: ttdProcDate,
                ttd_processing_time: ttdProcTime,
                tests: tests
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', data.message || 'Something went wrong.', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Request failed. Check console for details.', 'error');
        });
    });
});
</script>

<script>
//   document.addEventListener('DOMContentLoaded', function () {
//     const form = document.getElementById('ttdProcessingForm');

//     form.addEventListener('submit', function (e) {
//       e.preventDefault();

//       let donorJourneyId = form.querySelector('[name="donor_journey_id"]').value;
//       let donorJourneyDataId = form.querySelector('[name="donor_journey_data_id"]').value;

//       // Collect method row
//       const methodSelections = {};
//       document.querySelectorAll('.ttd-method-select').forEach(select => {
//         methodSelections[select.dataset.test.toUpperCase()] = select.value;
//       });

//       // Collect bag rows
//       let tests = [];
//       document.querySelectorAll('.ttd-bag-row').forEach(row => {
//         const donorJourneyId = row.querySelector('.donor-journey-id').value;
//         const donorJourneyDataId = row.querySelector('.donor-journey-data-id').value;

//         row.querySelectorAll('.ttd-bag-select').forEach(select => {
//           const testType = select.dataset.test.toUpperCase();
//           const testResult = select.value;
//           const method = methodSelections[testType] || '';

//           if (!method || !testResult) {
//             Swal.fire('Validation Error', 'Please select method and result for all tests.', 'error');
//             throw new Error("Validation failed");
//           }

//           tests.push({
//             test_type: testType,
//             method: method,
//             test_result: testResult,
//             test_donor_journey_id: donorJourneyId,
//             test_donor_journey_data_id: donorJourneyDataId
//           });
//         });
//       });


//       if (tests.length === 0) {
//         Swal.fire('Validation Error', 'No tests found to submit.', 'error');
//         return;
//       }

//       // AJAX request
//       fetch(form.action, {
//         method: "POST",
//         headers: {
//           "Content-Type": "application/json",
//           "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//         },
//         body: JSON.stringify({
//           donor_journey_id: donorJourneyId,
//           donor_journey_data_id: donorJourneyDataId,
//           tests: tests
//         })
//       })
//         .then(res => res.json())
//         .then(data => {
//           if (data.status === 'success') {
//             Swal.fire({
//               icon: 'success',
//               title: 'Saved!',
//               text: data.message,
//               timer: 2000,
//               showConfirmButton: false
//             }).then(() => {
//               location.reload();  // move to next section
//               // reload page
//             });
//           } else {
//             Swal.fire('Error', data.message || 'Something went wrong.', 'error');
//           }
//         })
//         .catch(err => {
//           Swal.fire('Error', 'Request failed. Check console for details.', 'error');
//           console.error(err);
//         });
//     });
//   });
</script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const submitBtn = document.getElementById('ttdValidationSubmitBtn');

    submitBtn.addEventListener('click', function () {
      const form = document.getElementById('ttdValidationForm');
      const formData = new FormData(form);

      const valDate = document.getElementById('ttd_validation_common_date')?.value;
      const valTime = document.getElementById('ttd_validation_common_time')?.value;
      if (valDate) formData.append('date', valDate);
      if (valTime) formData.append('time', valTime);

      // Collect selected methods for each bag
      document.querySelectorAll('.ttd-bag-row').forEach(row => {
        const bagId = row.dataset.childId;
        ['hiv', 'hcv', 'hbsag', 'mp', 'vdrl'].forEach(test => {
          const select = row.querySelector(`select[data-test="${test}"]`);
          if (select) {
            formData.append(`methods[${bagId}][${test}]`, select.value);
          }
        });
      });

      axios.post("{{ route('ttd.validate', $company) }}", formData)

        .then(response => {
          if (response.data.success) {
            Swal.fire({
              icon: 'success',
              title: 'TTD Validation Completed!',
              showConfirmButton: false,
              timer: 1500
            }).then(() => {
              window.location.href = "{{ route('donorSerology.DonorIndex', $company) }}";
            });
          }
        })
        .catch(error => {
          console.error(error);
          Swal.fire('Error', 'Something went wrong!', 'error');
        });
    });
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.validate-btn, .invalidate-btn').forEach(button => {
        button.addEventListener('click', function () {
            const bagId = this.dataset.bagId;
            const bagBarcode = this.dataset.bagBarcode;
            const status = this.dataset.status; // 'valid' or 'invalid'
            const formData = new FormData();
            
            const date = document.getElementById('ttd_validation_common_date')?.value || document.querySelector(`[name="tdd_validated[${bagId}][date]"]`)?.value || '';
            const time = document.getElementById('ttd_validation_common_time')?.value || document.querySelector(`[name="tdd_validated[${bagId}][time]"]`)?.value || '';
            const technician = document.querySelector(`[name="tdd_validated[${bagId}][technician]"]`)?.value || '';
            const donor_journey_id = document.querySelector(`[name="tdd_validated[${bagId}][donor_journey_id]"]`)?.value || '';

            formData.append('bag_id', bagId);
            formData.append('date', date);
            formData.append('time', time);
            formData.append('technician', technician);
            formData.append('donor_journey_id', donor_journey_id);
            formData.append('valid_or_invalid', status);
            

            axios.post(`{{ route('ttd.validate.single', $company) }}`, formData)
                // .then(response => {
                //     if (response.data.success) {
                //         Swal.fire({
                //             icon: status === 'valid' ? 'success' : 'warning',
                //             title: `Bag ${status === 'valid' ? 'Validated' : 'Invalidated'}`,
                //             text: `Bag ${bagId} updated successfully.`,
                //             showConfirmButton: false,
                //             timer: 1500
                //         }).then(() => location.reload());
                //     }
                // })
                .then(response => {
    if (response.data.success) {

        Swal.fire({
            icon: status === 'valid' ? 'success' : 'warning',
            title: `Bag ${status === 'valid' ? 'Validated' : 'Invalidated'}`,
            text: `Bag ${bagBarcode} ${
    status === 'valid' ? 'validated' : 'invalidated'
} successfully.`,
            showConfirmButton: false,
            timer: 1500
        }).then(() => {

            if (response.data.redirect) {
                window.location.href = response.data.redirect;
                return;
            }

            location.reload();
        });
    }
})

                .catch(error => {
                    // Handle server-side validation error (422) or other errors
                    if (error.response && error.response.data && error.response.data.message) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: error.response.data.message
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong!'
                        });
                    }
                });
        });
    });
});
</script>



<script>
document.addEventListener('DOMContentLoaded', function () {
    
    
    // Handle individual "Validate" button clicks
    // document.querySelectorAll('.validate-btn').forEach(button => {
    //     button.addEventListener('click', function () {
    //         const bagId = this.dataset.bagId;
    //         const formData = new FormData();

    //         // Collect only that bag's data
                
    //         const date = document.querySelector(`[name="tdd_validated[${bagId}][date]"]`).value;
    //         const time = document.querySelector(`[name="tdd_validated[${bagId}][time]"]`).value;
    //         const technician = document.querySelector(`[name="tdd_validated[${bagId}][technician]"]`).value;

    //         formData.append('bag_id', bagId);
    //         formData.append('date', date);
    //         formData.append('time', time);
    //         formData.append('technician', technician);

    //       axios.post(`{{ route('ttd.validate.single', $company) }}`, formData)
    //             .then(response => {
    //                 if (response.data.success) {
    //                     Swal.fire({
    //                         icon: 'success',
    //                         title: `Bag ${status === 'valid' ? 'Validated' : 'Marked Invalid'}`,
    //                         text: `Bag ${bagId} updated successfully.`,
    //                         showConfirmButton: false,
    //                         timer: 1500
    //                     }).then(() => {
    //                         // Reload page or update row dynamically
    //                         location.reload();
    //                     });
    //                 } else {
    //                     Swal.fire('Error', response.data.message || 'Action failed', 'error');
    //                 }
    //             })
    //             .catch(err => {
    //                 console.error(err);
    //                 Swal.fire('Error', 'Something went wrong!', 'error');
    //             });
    //     });
    // });
});
</script>
<script>
// $(document).ready(function () {
//     // Map bag types to allowed component types
//     const bagTypeComponents = {
//         'SDP_250': ['SDP'],
//         'SINGLE_350': ['WHB'],
//         'DS_350': ['WHB','PRBC + FFP', 'PRBC + PRP', 'PRBC + PRBC Aliqout A', 'PRBC + PRBC Aliqout B', 'PRBC + PRBC Aliqout C', 'PRBC + PRBC Aliqout D'],
//         'DS_450': ['WHB','PRBC + FFP', 'PRBC + PRP', 'PRBC + PRBC Aliqout A', 'PRBC + PRBC Aliqout B', 'PRBC + PRBC Aliqout C', 'PRBC + PRBC Aliqout D'],
//         'TBS_350': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
//         'TBS_450': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
//         'QBS_350': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
//         'QBS_450': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
//     };

//     const bagTypeDropdown = $('#bagType');
//     const bagTypeHidden = $('#bagTypeHidden');
//     const componentTypeDropdown = $('#componentType');

//     // Populate component type options
//     function populateComponentType(bagType, selectedValue = null) {
//         componentTypeDropdown.empty();
//         const options = bagTypeComponents[bagType] || [];
//         options.forEach(opt => {
//             const selected = (opt === selectedValue) ? 'selected' : '';
//             componentTypeDropdown.append(`<option value="${opt}" ${selected}>${opt}</option>`);
//         });
//     }

//     // Initialize on page load
//     const initialBagType = bagTypeDropdown.val();
//     const initialComponentType = "{{ $firstComponentType ?? '' }}";
//     if (initialBagType) {
//         populateComponentType(initialBagType, initialComponentType);
//     }

//     // On donor selection change
//     $('#validatedDonorSelect').on('change', function () {
//         const selectedOption = $(this).find('option:selected');
//         const bagType = selectedOption.data('bag-type') || '';
//         console.log(bagType);
//         const componentType = selectedOption.data('component-type') || '';

//         if (bagType) {
//             bagTypeDropdown.val(bagType);        // visually update bag type
//             bagTypeHidden.val(bagType);          // update hidden input for form submission
//             populateComponentType(bagType, componentType); // pre-select component type
//         } else {
//             componentTypeDropdown.empty();
//             bagTypeHidden.val('');
//         }

//         // Update hidden donor ids
//         $('#donorIdField').val(selectedOption.data('donor-id') || '');
//         $('#donorJourneyIdField').val(selectedOption.val() || '');
//     });
// });
</script>
<script>
$(document).ready(function () {

    // Map bag types to allowed component types
    const bagTypeComponents = {
        'SDP_250': ['SDP'],
        'SINGLE_350': ['WHB'],
        'DS_350': ['WHB','PRBC + FFP', 'PRBC + PRP', 'PRBC + PRBC Aliqout A', 'PRBC + PRBC Aliqout B', 'PRBC + PRBC Aliqout C', 'PRBC + PRBC Aliqout D'],
        'DS_450': ['WHB','PRBC + FFP', 'PRBC + PRP', 'PRBC + PRBC Aliqout A', 'PRBC + PRBC Aliqout B', 'PRBC + PRBC Aliqout C', 'PRBC + PRBC Aliqout D'],
        'TBS_350': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
        'TBS_450': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
        'QBS_350': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
        'QBS_450': ['RDP + RDP Aliqout A + RDP Aliqout B', 'SDP + SDP Aliqout A + SDP Aliqout B', 'PRBC + FFP + RDP', 'LDPRBC + FFP + RDP'],
    };

    const bagTypeDropdown = $('#bagType');
    const bagTypeHidden = $('#bagTypeHidden');
    const componentTypeDropdown = $('#componentType');

    // Populate component types based on bag type
    function populateComponentType(bagType, selectedValue = null) {
        componentTypeDropdown.empty();
        const options = bagTypeComponents[bagType] || [];

        options.forEach(opt => {
            const selected = (opt === selectedValue) ? 'selected' : '';
            componentTypeDropdown.append(`<option value="${opt}" ${selected}>${opt}</option>`);
        });
    }

    // SHOW/HIDE SDP FORM BASED ON BAG TYPE
    function toggleSDPForm(bagType) {
        if (bagType === "SDP_250") {
            $("#componentSDPForm").show();
        } else {
            $("#componentSDPForm").hide();
        }
    }

    // On first page load
    const initialBagType = bagTypeDropdown.val();
    const initialComponentType = "{{ $firstComponentType ?? '' }}";

    if (initialBagType) {
        populateComponentType(initialBagType, initialComponentType);
        toggleSDPForm(initialBagType);  // <<< Show/hide at page load
    }

    // On donor selection change
    $('#validatedDonorSelect').on('change', function () {

        const selectedOption = $(this).find('option:selected');
        const bagType = selectedOption.data('bag-type') || '';
        const componentType = selectedOption.data('component-type') || '';

        // Update fields
        if (bagType) {
            bagTypeDropdown.val(bagType);
            bagTypeHidden.val(bagType);
            populateComponentType(bagType, componentType);
        } else {
            componentTypeDropdown.empty();
            bagTypeHidden.val('');
        }

        // Show/hide SDP form based on selected donor's bagType
        toggleSDPForm(bagType);

        // Update donor hidden fields
        $('#donorIdField').val(selectedOption.data('donor-id') || '');
        $('#donorJourneyIdField').val(selectedOption.val() || '');
    });

});
</script>



<script>
document.addEventListener('DOMContentLoaded', function () {
    // ======= For each table =======
    const tables = document.querySelectorAll('.table-responsive table');

    tables.forEach(table => {
        const selectAllCheckbox = table.querySelector('.select-all-valid');
        const rowCheckboxes = table.querySelectorAll('.select-bag-checkbox');

        // ======= Select All functionality =======
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function () {
                rowCheckboxes.forEach(cb => cb.checked = this.checked);
            });
        }

        // If any individual checkbox changes, update "select all" state
        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = Array.from(rowCheckboxes).every(c => c.checked);
                }
            });
        });
    });

    // ======= Move Individual Bag to Stock Button =======
    document.querySelectorAll('.move-stock-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const bagId = this.dataset.bagId;
            const bagBarcode = this.dataset.bagBarcode;

            if (!bagId) return;

            axios.post("{{ route('donorBloodStock.move') }}", { bag_ids: [bagId] })
                .then(res => {
                    if (res.data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Stock Moved Successfully',
                            html: `<strong>Moved Bag Barcode:</strong><br>${bagBarcode}`
                        }).then(() => {
                            window.location.href = "{{ route('donorSerology.DonorIndex', $company) }}";
                        });
                    } else {
                        Swal.fire('Error', res.data.message, 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error', 'Something went wrong!', 'error');
                });
        });
    });

    // ======= Move Selected Bags Button =======
    const moveButton = document.querySelector('.move-selected-stock-btn');
    if (!moveButton) return;

    moveButton.addEventListener('click', function () {
        const selectedCheckboxes = Array.from(document.querySelectorAll('.select-bag-checkbox:checked'));
        const bagIds = selectedCheckboxes.map(cb => cb.value);
        const bagBarcodes = selectedCheckboxes.map(cb => cb.dataset.bagBarcode);

        if (!bagIds.length) {
            Swal.fire('No Selection', 'Please select at least one valid bag.', 'info');
            return;
        }

        // Proceed with Axios request
        axios.post("{{ route('donorBloodStock.move') }}", { bag_ids: bagIds })
            .then(res => {
                if (res.data.success) {
                    // Swal.fire('Success', res.data.message, 'success');
                    //  window.location.href = "{{ route('donorSerology.DonorIndex',$company) }}";
                    Swal.fire({
    icon: 'success',
    title: 'Stock Moved Successfully',
    html: `
        <strong>Moved Bag Barcodes:</strong><br>
        ${bagBarcodes.join(', ')}
    `
}).then(() => {
    window.location.href = "{{ route('donorSerology.DonorIndex',$company) }}";
});
                } else {
                    Swal.fire('Error', res.data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Something went wrong!', 'error');
            });
    });
});

</script>


<script>
$(document).ready(function () {

    const methodRow = $('#methodRow');

    // 🩸 Pre-select MP and VDRL → Rapid
    ['mp', 'vdrl'].forEach(test => {
        const select = methodRow.find(`.ttd-method-select[data-test="${test}"]`);
        select.val('Rapid');
    });

    // ⚙️ Pre-select NAT → NAT
    const natSelect = methodRow.find(`.ttd-method-select[data-test="nat"]`);
    natSelect.val('NAT');

    // 🧬 When HIV method changes → update HCV and HBSAG only
    methodRow.find('.ttd-method-select[data-test="hiv"]').on('change', function () {
        const hivMethod = $(this).val();
        if (!hivMethod) return;

        ['hcv', 'hbsag'].forEach(test => {
            methodRow.find(`.ttd-method-select[data-test="${test}"]`).val(hivMethod);
        });
    });

});
</script>


    </div>

</body>