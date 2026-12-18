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
    height: 40px !important;
    display: flex;
    align-items: center;
    font-size: 16px;  
    color: black;
}
.select2-results__option {
    padding: 6px;
    user-select: none;
    color: black !important;
    -webkit-user-select: none;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 40px !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: #e7211c !important; 
    color: white !important;
}
.select2-container--default .select2-selection--multiple {
    min-height: 44px;
    padding: 4px;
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
.select2-container--default.select2-container--focus .select2-selection--multiple {

    height: fit-content !important;
}

.
/*.select2-container--default .select2-selection__clear {*/
/*    display: none;*/
/*}*/
.select2-container--default .select2-selection--single .select2-selection__clear {
    margin-top:7px;
}

/* ==========================
   Stepper Styles
   ========================== */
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

.stepper-item::before { left: -50%; }
.stepper-item::after { left: 50%; }

.stepper-item:first-child::before,
.stepper-item:last-child::after { content: none; }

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


/**/

.select2-container--default .select2-selection--multiple {
    display: flex;
    justify-content: center; /* horizontally center karega */
    align-items: center;      /* vertically center karega */
    flex-wrap: wrap;
    height: fit-content !important; /* apne design ke hisab se adjust kar sakte ho */

    padding: 0 8px;
    box-sizing: border-box;
}

.select2-container--default .select2-selection--multiple .select2-selection__rendered {
    display: flex !important;
 
    align-items: center;     /* center vertically */
    gap: 5px;
    flex-wrap: wrap;
    list-style: none;
    padding: 0;
    margin: 0;
    width: 100%;
}

</style>

<!-- Add Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Add Bootstrap 5 CSS to match other project fonts -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<body>
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
      <x-header />
      <x-sidebar />

      <div class="page-wrapper">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                     <div class="stepper-wrapper mb-4">
                                   
                      <div class="stepper-item" data-step="1">
                          <div class="step-counter">1</div>
                          <div class="step-name">Basic Details</div>
                      </div>
                      <div class="stepper-item" data-step="2">
                          <div class="step-counter">2</div>
                          <div class="step-name">Medical Details</div>
                      </div>
                      <div class="stepper-item" data-step="3">
                          <div class="step-counter">3</div>
                          <div class="step-name">Bag Details</div>
                      </div>
                  </div>
                 
                  
              
                           

                  <div id="stepForms">
                      <div id="step1">
                          {{-- ========== DONOR BASIC DETAILS FORM ========== --}}
                        
                           @include('donor.createSections.donorBasicForm')
                      </div>

                      <div id="step2" style="display:none;">
                          {{-- ========== DONOR MEDICAL DETAILS FORM ========== --}}
                           @include('donor.createSections.donorMedicalForm')
                      </div>

                      <div id="step3" style="display:none;">
                          {{-- ========== DONOR BAG DETAILS FORM ========== --}}
                           @include('donor.createSections.donorBagForm')
                      </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>

        <x-footer />
      </div>
    </div>
<!-- JS Libraries -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Script for ML auto-population -->
  <script>
document.addEventListener("DOMContentLoaded", function () {
    
    const bagType = document.getElementById("bag_type");
    const mlField = document.getElementById("bag_ml");

    bagType.addEventListener("change", function () {
        let selected = this.value;

        if (selected.includes("450")) mlField.value = "450 ml";
        else if (selected.includes("350")) mlField.value = "350 ml";
        else if (selected.includes("250")) mlField.value = "250 ml";
        else mlField.value = "";
    });

});
</script>

  <script>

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

    if (step === 3 && typeof syncBagTypeOptions === 'function') {
        syncBagTypeOptions();
    }
};


  </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // âœ… Venipuncture behavior (checkbox but acts like radio)
    const checkboxes = document.querySelectorAll('.venipuncture');
    checkboxes.forEach(box => {
        box.addEventListener('change', function() {
            if (this.checked) {
                checkboxes.forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            } else {
                // If both unchecked â†’ keep Yes checked
                if (![...checkboxes].some(cb => cb.checked)) {
                    document.getElementById('armsYes').checked = true;
                }
            }
        });
    });

    // âœ… Apheresis donor dependency behavior
    const apheresisSelect = document.getElementById('apheresisDonor');
    const veinOk = document.getElementById('veinOk');
    const preScreening = document.getElementById('preScreening');

    function toggleFields() {
        const isYes = apheresisSelect.value === 'Yes';
        veinOk.disabled = !isYes;
        preScreening.disabled = !isYes;
    }

    // Run once on load + whenever changed
    toggleFields();
    apheresisSelect.addEventListener('change', toggleFields);
});
</script>
<script>
$(document).ready(function() {
    
    
    const company = "{{ $company }}";

    // ==================== INITIALIZE SELECT2 ====================
    const $donorSelect = $('#searchDonorName').select2({
        placeholder: "Search donor by name",
        allowClear: true,
        width: '100%'
    });


// When item cleared, reset all fields
$donorSelect.on('select2:clear', function () {
    clearDonorForm();
});

function clearDonorForm() {

    // text inputs
    $('input[name="first_name"]').val('');
    $('input[name="middle_name"]').val('');
    $('input[name="last_name"]').val('');
    $('input[name="dob"]').val('');
    $('input[name="age"]').val('');
    $('input[name="mobile"]').val('');
    $('input[name="last_donated"]').val('');
    $('input[name="profession"]').val('');
    $('input[name="counselling_by"]').val('');

    // hidden donor_id
    $('#donor_id').val('');

    // select dropdowns
    $('select[name="donor_type"]').val('').trigger('change');
    $('select[name="prefix"]').val('').trigger('change');
    $('select[name="gender"]').val('').trigger('change');
    $('select[name="state"]').val('').trigger('change');
    $('select[name="district"]').val('').trigger('change');
    $('#donorForSelect').val(null).trigger('change');
    $('select[name="consent_sms"]').val('Yes').trigger('change');
    $('select[name="consent_call"]').val('Yes').trigger('change');
    $('select[name="donor_approve"]').val('FIT').trigger('change');

    // textarea
    $('textarea[name="address"]').val('');
}

    // Load donors
    $.get("{{ route('donors.list', ['company' => $company]) }}", function(data) {
        $donorSelect.empty().append('<option value="">-- Select Donor --</option>');
        data.forEach(donor => {
            $donorSelect.append(`<option value="${donor.id}">${donor.name} (${donor.mobile})</option>`);
        });
    });

    // ==================== FETCH DONOR DETAILS ====================
    $donorSelect.on('change', function () {
        const donorId = $(this).val();
        if(!donorId) return;

        $.get(`/${company}/donors/${donorId}`, function(donor) {
            // Check last donation
            if(donor.last_donated) {
                const lastDonated = new Date(donor.last_donated);
                const today = new Date();
                const monthsDiff = (today.getFullYear() - lastDonated.getFullYear()) * 12 + (today.getMonth() - lastDonated.getMonth());
                if(monthsDiff < 3 || (monthsDiff === 3 && today.getDate() < lastDonated.getDate())) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cannot Donate Yet',
                        html: `This donor last donated on <strong>${donor.last_donated}</strong>.<br>Minimum 3 months required.`,
                        confirmButtonText: 'OK'
                    }).then(() => location.reload());
                    return;
                }
            }

            // Fill Basic, Medical, Bag forms
            $('#donor_id').val(donor.id);
            const fields = [
                'donor_type','prefix','first_name','middle_name','last_name','dob','age','age_type',
                'gender','address','mobile','last_donated','profession','consent_sms','consent_call',
                'donor_for','donor_approve','counselling_by','blood_group','weight','hb',
                'technician_name','bp','pulse','body_temp','height','medical_officer','deferred_reason',
                'apheresis_donor','vein_ok','pre_screening'
            ];
            fields.forEach(f => {
                const $el = $(`[name="${f}"]`);
                if($el.is('select')) $el.val(donor[f]).trigger('change');
                else $el.val(donor[f]);
            });

            // Checkboxes
            $('input[name="arms_inspected"]').prop('checked', donor.arms_inspected === "Yes");
            $('input[name="post_tips"]').prop('checked', donor.post_tips === "Yes");

            // Bag form
            const bagFields = ['donation_date','donation_time','bag_type','manufacturer','batch_number','segment','ml','unique_number','print_barcode'];
            bagFields.forEach(f => {
                const $el = $(`[name="${f}"]`);
                if($el.is('select')) $el.val(donor[f]).trigger('change');
                else $el.val(donor[f]);
            });

            // Show only Step 1 initially
            showStep(1);
        });
    });

    // ==================== PREFIX â†’ GENDER ====================
    $("#prefix").change(function() {
        const prefix = $(this).val();
        let gender = '';
        if(prefix === "Mr" || prefix === "Mstr") gender = "Male";
        else if(prefix === "Ms" || prefix === "Mrs" || prefix === "Baby") gender = "Female";
        $("select[name='gender']").val(gender).trigger('change');
    });

    // ==================== CURRENT DATE/TIME ====================
    const today = new Date();
    $("#currentDate").val(today.toISOString().split("T")[0]);
    $("#currentTime").val(`${String(today.getHours()).padStart(2,'0')}:${String(today.getMinutes()).padStart(2,'0')}`);

    // ==================== STEP FUNCTION ====================
    function showStep(step) {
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

    // Show the corresponding form
    $('#stepForms > div').hide();
    $('#step' + step).show();
}

    showStep(1);

    // Stepper click
    $('.step-link').click(function() {
        const step = $(this).data('step');
        if(!$(this).hasClass('disabled')) showStep(step);
    });





$('#donorBasicForm').on('submit', function (e) {
    e.preventDefault();

    const form = $(this);
    const btn = $('#basicSaveBtn');

    // Remove old validation errors
    form.find('.text-danger').remove();

    // -------------------------
    // ðŸ”¥ Last Donated Validation
    // -------------------------
    let lastDonatedVal = $('#last_donated').val();

    if (lastDonatedVal) {
        let lastDonated = new Date(lastDonatedVal);
        let today = new Date();

        let diffDays = (today - lastDonated) / (1000 * 3600 * 24);

        if (diffDays < 90) {
            $('#last_donated')
                .closest('.form-group')
                .append(`<div class="text-danger mt-1">
                    Donor must wait at least 90 days before donating again.
                </div>`);

            $('html, body').animate(
                { scrollTop: $('#last_donated').offset().top - 120 },
                500
            );

            return; // â›” STOP SUBMISSION
        }
    }

    // -------------------------
    // Continue AJAX Save
    // -------------------------
    btn.prop('disabled', true).text('Saving...');

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),

        success: function (resp) {
            btn.prop('disabled', false).text('Save & Next');

            if (resp.donor) {
                $('#donorBasicForm input[name="donor_id"]').val(resp.donor.id);
                $('#donorMedicalForm input[name="donor_id"]').val(resp.donor.id);
                $('#donorBagForm input[name="donor_id"]').val(resp.donor.id);

                $('.step-link[data-step="2"]').removeClass('disabled');
                showStep(2);

                Swal.fire('Success', 'Basic details saved!', 'success');
            }
        },

        error: function (xhr) {
            btn.prop('disabled', false).text('Save & Next');
            form.find('.text-danger').remove();

            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;

                for (const field in errors) {
                    const message = Array.isArray(errors[field])
                        ? errors[field][0]
                        : errors[field];

                    const input = form.find(
                        `[name="${field}"], [name="${field}[]"]`
                    );

                    if (input.length) {
                        if (input.hasClass('select2-hidden-accessible')) {
                            input.next('.select2')
                                .closest('.form-group')
                                .append(`<div class="text-danger mt-1">${message}</div>`);
                        } else {
                            input.closest('.form-group')
                                .append(`<div class="text-danger mt-1">${message}</div>`);
                        }
                    }
                }

                const firstError = form.find('.text-danger').first();
                if (firstError.length) {
                    $('html, body').animate(
                        { scrollTop: firstError.offset().top - 120 },
                        500
                    );
                }
            }
        }
    });
});


// ==================== MEDICAL FORM â†’ STEP 3 ====================
$('#donorMedicalForm').on('submit', function(e) {
    e.preventDefault();
    const form = $(this);
    const btn = form.find('button[type="submit"]');
    
    btn.prop('disabled', true).text('Saving...');

    // Clear previous errors
    form.find('.text-danger').remove();

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        success: function(resp) {
            btn.prop('disabled', false).text('Save Medical Details & Next');

            if (resp.success) {
                // Enable next step
                $('.step-link[data-step="3"]').removeClass('disabled');

                // Hide Step 2 explicitly
                $('#step2').hide();

                // Show Step 3
                showStep(3);

                Swal.fire('Success', 'Medical details saved!', 'success');
            }
        },
        error: function(xhr) {
            btn.prop('disabled', false).text('Save Medical Details & Next');

            if (xhr.status === 422) { // Laravel validation error
                const errors = xhr.responseJSON.errors;

                // Loop through errors and display them under the fields
                for (const field in errors) {
                    const messages = errors[field];

                    // Handle nested fields like medical[0].field
                    const nameSelector = `[name="${field.replace(/\./g, '\\.')}"]`;
                    const input = form.find(nameSelector);

                    if (input.length) {
                        input.after(`<div class="text-danger">${messages[0]}</div>`);
                    }
                }

                // Scroll to first error field
                const firstError = form.find('.text-danger').first();
                if (firstError.length) {
                    $('html, body').animate({ scrollTop: firstError.offset().top - 100 }, 500);
                }
            } else {
                Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
            }
        }
    });
});

    // ==================== BAG FORM SUBMIT ====================
    // $('#donorBagForm').on('submit', function(e) {
    //     e.preventDefault();
    //     const form = $(this);
    //     const btn = form.find('button[type="submit"]');
    //     btn.prop('disabled', true).text('Saving...');
    //     $.post(form.attr('action'), form.serialize(), function(resp) {
    //         btn.prop('disabled', false).text('Save Bag Details');
    //         if(resp.success) {
    //             Swal.fire({icon:'success',title:'Bag Details Saved!',text:resp.message||'Updated successfully!'})
    //                 .then(()=>window.location.href="{{ route('donor.index', ['company' => $company]) }}");
    //         }
    //     }).fail(()=>btn.prop('disabled', false).text('Save Bag Details'));
    // });
    // ==================== BAG FORM â†’ FINAL STEP ====================
$('#donorBagForm').on('submit', function(e) {
    e.preventDefault();
    const form = $(this);
    const btn = form.find('button[type="submit"]');
    
    const bagType = $('#bag_type').val();
    const apheresis = $('#apheresisDonor').val();

    if (bagType === 'SDP_250' && apheresis !== 'Yes') {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'SDP bag type can only be selected for Apheresis Donors. Please set Apheresis Donor to "Yes" in Medical Details.',
            confirmButtonColor: '#e7211c'
        });
        return false;
    }

    btn.prop('disabled', true).text('Saving...');

    // Clear previous errors
    form.find('.text-danger').remove();

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize() + '&apheresis_donor=' + encodeURIComponent(apheresis || ''),
        success: function(resp) {
            btn.prop('disabled', false).text('Save Bag Details');

            if (resp.success) {
                const uniqueId = resp.donor ? resp.donor.unique_number : '';
                Swal.fire({
                    icon: 'success',
                    title: 'Donor Registered Successfully!',
                    html: uniqueId ? `Unique Number: <strong>${uniqueId}</strong><br>Donor registration has been completed.` : (resp.message || 'Updated successfully!')
                }).then(() => {
                    window.location.href = "{{ route('donor.index', ['company' => $company]) }}";
                });
            }
        },
        error: function(xhr) {
            btn.prop('disabled', false).text('Save Bag Details');

            if (xhr.status === 422) { // Laravel validation error
                const errors = xhr.responseJSON.errors;

                // Loop through errors and display them under the fields
                for (const field in errors) {
                    const messages = errors[field];

                    // Handle nested fields like bags[0].field
                    const nameSelector = `[name="${field.replace(/\./g, '\\.')}"]`;
                    const input = form.find(nameSelector);

                    if (input.length) {
                        input.after(`<div class="text-danger">${messages[0]}</div>`);
                    }
                }

                // Scroll to first error field
                const firstError = form.find('.text-danger').first();
                if (firstError.length) {
                    $('html, body').animate({ scrollTop: firstError.offset().top - 100 }, 500);
                }
            } else {
                Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
            }
        }
    });
});


    // ==================== BAG ML AUTOFILL ====================
    $('#bag_type').on('change', function() {
    const val = $(this).val();

    let ml = "";

    if (val.includes("450")) ml = "450 ml";
    else if (val.includes("350")) ml = "350 ml";
    else if (val.includes("250")) ml = "250 ml";
    
    $('#bag_ml').val(ml);
});


    // ==================== UNIQUE NUMBER ====================
// function generateUniqueNumber() {
//     const apheresis = $('#apheresisDonor').val();
//     if (!apheresis) {
//         $('#uniqueNumber').val('');
//         return;
//     }

//     const year = "{{ $year }}";
//     const lastNumber = "{{ $nextNumber }}";
//     const basePrefix = "{{ $getBloodBank->donor_id_prefix ?? 'PVB' }}";

//     let prefix;

//     if (apheresis === 'Yes') {
//         // Apheresis donor → add -A
//         prefix = `${basePrefix}${year}-A`;
//     } else {
//         // Normal donor
//         prefix = `${basePrefix}${year}-`;
//     }

//     $('#uniqueNumber').val(`${prefix}${lastNumber}`);
// }
//   const nextNumberUrl = "{{ route('donor.getNextNumber', ['company' => $company]) }}";

//     function generateUniqueNumber() {

//         const apheresis = $('#apheresisDonor').val();
//         if (!apheresis) return;

//         let type = (apheresis === 'Yes') ? 'A' : 'normal';

//         $.ajax({
//             url: nextNumberUrl,
//             type: 'GET',
//             data: { type },
//             success: function (res) {
//                 $('#uniqueNumber').val(res.prefix + res.nextNumber);
//             }
//         });
//     }

  const nextNumberUrl = "{{ route('donor.getNextNumber', ['company' => $company]) }}";
    const donorId = "{{ $donor->id ?? '' }}"; // empty if new donor

    function generateUniqueNumber() {
        const apheresis = $('#apheresisDonor').val();
        if (!apheresis) return;
        // Unique number is generated only upon completion in Step 3
        $('#uniqueNumber').val('');
        $('#uniqueNumber').attr('placeholder', 'Auto-generated on completion (' + (apheresis === 'Yes' ? 'Apheresis' : 'Normal') + ')');
    }

    function syncBagTypeOptions() {
        const isApheresis = $('#apheresisDonor').val() === 'Yes';
        const $bagType = $('#bag_type');
        const sdpExists = $bagType.find('option[value="SDP_250"]').length > 0;

        if (isApheresis) {
            if (!sdpExists) {
                const $emptyOpt = $bagType.find('option[value=""]');
                const sdpHtml = '<option value="SDP_250" class="sdp-option">SDP 250</option>';
                if ($emptyOpt.length) {
                    $emptyOpt.after(sdpHtml);
                } else {
                    $bagType.prepend(sdpHtml);
                }
            }
            if (!$bagType.val()) {
                $bagType.val('SDP_250').trigger('change');
            }
        } else {
            if ($bagType.val() === 'SDP_250') {
                $bagType.val('').trigger('change');
                $('#bag_ml').val('');
            }
            $bagType.find('option[value="SDP_250"]').remove();
        }
    }

    $('#apheresisDonor').on('change', function() {
        generateUniqueNumber();
        syncBagTypeOptions();
    });

    if($('#apheresisDonor').val()) {
        generateUniqueNumber();
    }
    syncBagTypeOptions();

    // ==================== STATE â†’ DISTRICT ====================
    $.getJSON('{{ asset("assets/india-states-districts.json") }}', function(data) {
        const states = data.states;
        states.forEach(s => $('#stateSelect').append(`<option value="${s.state}">${s.state}</option>`));
        $('#stateSelect').change(function() {
            const selectedState = $(this).val();
            const districts = states.find(s=>s.state===selectedState)?.districts||[];
            $('#districtSelect').empty().append('<option value="">-- Select District --</option>');
            districts.forEach(d => $('#districtSelect').append(`<option value="${d}">${d}</option>`));
        });
    });

    // ==================== SUCCESS FLASH ====================
    @if(session('success'))
    Swal.fire({icon:'success',title:'Success',text:"{{ session('success') }}",confirmButtonColor:'#3085d6'});
    @endif
});
</script>




</body>
