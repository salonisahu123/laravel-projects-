{{-- resources/views/donor/edit.blade.php --}}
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
    height: fit-content !important;  /* apne design ke hisab se adjust kar sakte ho */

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


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Add Bootstrap 5 CSS to match other project fonts -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6"
     data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
 
    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                           

                            {{-- ===== Stepper ===== --}}
                            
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
                                {{-- Step 1 --}}
                                <div id="step1">@include('donor.editSections.donorBasicForm')</div>
                                {{-- Step 2 --}}
                                <div id="step2" style="display:none;">@include('donor.editSections.donorMedicalForm')</div>
                                {{-- Step 3 --}}
                                <div id="step3" style="display:none;">@include('donor.editSections.donorBagForm')</div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <x-footer />
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ✅ Venipuncture behavior (checkbox but acts like radio)
    const checkboxes = document.querySelectorAll('.venipuncture');
    checkboxes.forEach(box => {
        box.addEventListener('change', function() {
            if (this.checked) {
                checkboxes.forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            } else {
                // If both unchecked → keep Yes checked
                if (![...checkboxes].some(cb => cb.checked)) {
                    document.getElementById('armsYes').checked = true;
                }
            }
        });
    });

    // ✅ Apheresis donor dependency behavior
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
// $(document).ready(function() {
// // ===== AUTO SHOW STEP BASED ON DONOR STATUS =====


//     // ===== Initialize Select2 =====
//     $('#searchDonorName').select2({ placeholder: "-- Search Donor --", allowClear: true });

//     // ===== Step control function =====
//     function showStep(step) {
//         $('#stepForms > div').hide();
//         $('#step' + step).show();
//         $('.step-link').each(function() {
//             const s = $(this).data('step');
//             if (s < step) $(this).addClass('completed').removeClass('active disabled');
//             else if (s === step) $(this).addClass('active').removeClass('completed disabled');
//             else $(this).addClass('disabled').removeClass('active completed');
//         });
//     }


//     showStep(1);


//     $('.step-link').click(function() {
//         const step = $(this).data('step');
//         if (!$(this).hasClass('disabled')) showStep(step);
//     });

//     // ===== BASIC FORM SUBMIT =====
//     $('#donorBasicForm').on('submit', function(e) {
//         e.preventDefault();
//         const form = $(this), btn = $('#basicSaveBtn');
//         btn.prop('disabled', true).text('Saving...');
//         $.ajax({
//             url: form.attr('action'),
//             method: 'POST',
//             data: form.serialize(),
//             dataType: 'json',
//             success: function(resp) {
//                 btn.prop('disabled', false).text('Save Basic Details & Next');
//                 if (resp.donor) {
//                     $('#donorMedicalForm input[name="donor_id"]').val(resp.donor.id);
//                     $('#donorBagForm input[name="donor_id"]').val(resp.donor.id);
//                     $('.step-link[data-step="2"]').removeClass('disabled');
//                     showStep(2);
//                     Swal.fire('Success', 'Basic details saved successfully!', 'success');
//                 }
//             },
//             error: function() {
//                 btn.prop('disabled', false).text('Save Basic Details & Next');
//                 Swal.fire('Error', 'Failed to save basic details.', 'error');
//             }
//         });
//     });

//     // ===== MEDICAL FORM SUBMIT =====
//     $('#donorMedicalForm').on('submit', function(e) {
//         e.preventDefault();
//         const form = $(this), btn = form.find('button[type="submit"]');
//         btn.prop('disabled', true).text('Saving...');
//         $.ajax({
//             url: form.attr('action'),
//             method: 'POST',
//             data: form.serialize(),
//             dataType: 'json',
//             success: function(resp) {
//                 btn.prop('disabled', false).text('Save Medical Details & Next');
//                 if (resp.success) {
//                     $('.step-link[data-step="3"]').removeClass('disabled');
//                     showStep(3);
//                     Swal.fire('Success', 'Medical details saved!', 'success');
//                 }
//             },
//             error: function() { btn.prop('disabled', false).text('Save Medical Details & Next'); }
//         });
//     });

//     // ===== BAG FORM SUBMIT =====
//     $('#donorBagForm').on('submit', function(e) {
//         e.preventDefault();
//         const form = $(this), btn = form.find('button[type="submit"]');
//         btn.prop('disabled', true).text('Saving...');
//         $.ajax({
//             url: form.attr('action'),
//             method: 'POST',
//             data: form.serialize(),
//             dataType: 'json',
//             success: function(resp) {
//                 btn.prop('disabled', false).text('Save Bag Details');
//                 if (resp.success) {
//                     Swal.fire({ icon: 'success', title: 'Bag Details Saved!', text: resp.message || 'Updated successfully!' })
//                         .then(() => window.location.href = "{{ route('donor.index', ['company' => $company]) }}");
//                 }
//             },
//             error: function() { btn.prop('disabled', false).text('Save Bag Details'); }
//         });
//     });

//     // ===== Auto-fill bag ml =====
//     $('#bag_type').on('change', function() {
//         const val = $(this).val();
//         $('#bag_ml').val(val.includes('450') ? '450 ml' : val.includes('350') ? '350 ml' : '');
//     });

//     // ===== Unique number placeholder =====
//     const uniqueNo = () => {
//         const year = new Date().getFullYear().toString().slice(-2);
//         const rand = Math.floor(1000 + Math.random() * 9000);
//         return `PVBC-${year}-${rand}`;
//     }
//     $('#uniqueNo').attr('placeholder', uniqueNo());

//     // ===== Prefix → Gender =====
//     $('#prefix').change(function() {
//         const prefix = $(this).val();
//         const gender = ['Mr','Dr'].includes(prefix) ? 'Male' : ['Ms','Mrs'].includes(prefix) ? 'Female' : '';
//         $('#gender').val(gender);
//     });

//     // ===== Current Date & Time =====
//     const today = new Date();
//     $('#currentDate').val(today.toISOString().split('T')[0]);
//     $('#currentTime').val(`${String(today.getHours()).padStart(2,'0')}:${String(today.getMinutes()).padStart(2,'0')}`);

//     // ===== State → District =====
//     $.getJSON('{{ asset("assets/india-states-districts.json") }}', function(data) {
//         const states = data.states;
//         states.forEach(s => $('#stateSelect').append(`<option value="${s.state}">${s.state}</option>`));
//         $('#stateSelect').change(function() {
//             const selectedState = $(this).val();
//             const districts = states.find(s=>s.state===selectedState)?.districts||[];
//             $('#districtSelect').empty().append('<option value="">-- Select District --</option>');
//             districts.forEach(d => $('#districtSelect').append(`<option value="${d}">${d}</option>`));
//         });
//     });

//     // ===== Flash Success Alert =====
//     @if(session('success'))
//     Swal.fire({ icon:'success', title:'Success', text:"{{ session('success') }}", confirmButtonColor:'#3085d6' });
//     @endif

// });

</script>
<script>
$(document).ready(function() {
// ===== BACK BUTTONS =====


    // ===== Initialize Select2 =====
    $('#searchDonorName').select2({ placeholder: "-- Search Donor --", allowClear: true });

    // ===== Step control function =====
    // function showStep(step) {
    //     $('#stepForms > div').hide();
    //     $('#step' + step).show();

    //     $('.step-link').each(function() {
    //         const s = $(this).data('step');
    //         if (s < step) $(this).addClass('completed').removeClass('active disabled');
    //         else if (s === step) $(this).addClass('active').removeClass('completed disabled');
    //         else $(this).addClass('disabled').removeClass('active completed');
    //     });
    // }
    // ===== Step control function =====
function showStep(step) {
    // Hide all step forms, then show selected one
    $('#stepForms > div').hide();
    $('#step' + step).show();

    // Update stepper item classes
    $('.stepper-item').each(function() {
        const s = $(this).data('step');
        if (s < step) {
            $(this).addClass('completed').removeClass('active');
        } else if (s === step) {
            $(this).addClass('active').removeClass('completed');
        } else {
            $(this).removeClass('active completed');
        }
    });

    if (step === 3 && typeof syncBagTypeOptions === 'function') {
        syncBagTypeOptions();
    }
}

// ===== Step click navigation =====
$('.stepper-item').on('click', function() {
    const step = $(this).data('step');

    // Allow navigation only to completed or active steps
    if ($(this).hasClass('completed') || $(this).hasClass('active')) {
        showStep(step);
    }
});

    
    $('#backToBasic').on('click', function() {
        showStep(1);
    });

    $('#backToMedical').on('click', function() {
        showStep(2);
    });

    // ===== AUTO SHOW STEP BASED ON DONOR STATUS =====
   // ===== AUTO SHOW STEP BASED ON DONOR STATUS =====
const donorStep = "{{ $donor->step ?? '' }}"; // coming from DB

if (donorStep === 'step1_done') {
    // Step 2 unlocked
    $('.step-link[data-step="2"]').removeClass('disabled');
    // Step 3 pending because step 2 not done
    $('.step-link[data-step="3"]').addClass('pending');
    showStep(2);
}
else if (donorStep === 'step2_done') {
    // Step 2 and 3 unlocked
    $('.step-link[data-step="2"], .step-link[data-step="3"]').removeClass('disabled');
    $('.step-link[data-step="1"], .step-link[data-step="2"]').addClass('completed');
      $('.step-link[data-step="3"]').addClass('pending');
    showStep(3);
}
else if (donorStep === 'completed') {
    $('.step-link').removeClass('disabled pending').addClass('completed');
    showStep(3);
}
else {
    // New donor
    showStep(1);
}


    // ===== Step click navigation =====
    $('.step-link').click(function() {
        const step = $(this).data('step');
        if (!$(this).hasClass('disabled')) showStep(step);
    });

    // ===== BASIC FORM SUBMIT =====
    // $('#donorBasicForm').on('submit', function(e) {
    //     e.preventDefault();
    //     const form = $(this), btn = $('#basicSaveBtn');
    //     btn.prop('disabled', true).text('Saving...');
    //     $.ajax({
    //         url: form.attr('action'),
    //         method: 'POST',
    //         data: form.serialize(),
    //         dataType: 'json',
    //         success: function(resp) {
    //             btn.prop('disabled', false).text('Save & Next');
    //             if (resp.donor) {
    //                 $('#donorMedicalForm input[name="donor_id"]').val(resp.donor.id);
    //                 $('#donorBagForm input[name="donor_id"]').val(resp.donor.id);
    //                 $('.step-link[data-step="2"]').removeClass('disabled');
    //                 showStep(2);
    //                 Swal.fire('Success', 'Basic details saved successfully!', 'success');
    //             }
    //         },
    //         error: function() {
    //             btn.prop('disabled', false).text('Save & Next');
    //             Swal.fire('Error', 'Failed to save basic details.', 'error');
    //         }
    //     });
    // });
    $('#donorBasicForm').on('submit', function(e) {
    e.preventDefault();

    const form = $(this);
    const btn = $('#basicSaveBtn');

    btn.prop('disabled', true).text('Saving...');

    // Remove previous errors
    form.find('.text-danger').remove();

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'json',

        success: function(resp) {
            btn.prop('disabled', false).text('Save & Next');

            if (resp.donor) {
                $('#donorMedicalForm input[name="donor_id"]').val(resp.donor.id);
                $('#donorBagForm input[name="donor_id"]').val(resp.donor.id);

                $('.step-link[data-step="2"]').removeClass('disabled');
                showStep(2);

                Swal.fire('Success', 'Basic details saved successfully!', 'success');
            }
        },

        error: function(xhr) {
    btn.prop('disabled', false).text('Save & Next');
    form.find('.text-danger').remove();

    if (xhr.status === 422) {
        const errors = xhr.responseJSON.errors;

        for (const field in errors) {

            // FIX: handle both array & string errors
            const message = Array.isArray(errors[field]) 
                            ? errors[field][0] 
                            : errors[field];

            const input = form.find(`[name="${field}"], [name="${field}[]"]`);

            if (input.length) {
                input.closest('.form-group')
                     .append(`<div class="text-danger mt-1">${message}</div>`);
            }
        }

        const firstError = form.find('.text-danger').first();
        if (firstError.length) {
            $('html, body').animate({
                scrollTop: firstError.offset().top - 120
            }, 500);
        }
    } else {
        Swal.fire('Error', 'Failed to save basic details.', 'error');
    }
}

    });
});


    // ===== MEDICAL FORM SUBMIT =====
    $('#donorMedicalForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this), btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).text('Saving...');
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(resp) {
                btn.prop('disabled', false).text('Save & Next');
                if (resp.success) {
                    if (resp.donor && resp.donor.unique_number) {
                        $('#uniqueNumber').val(resp.donor.unique_number);
                        $('#donorBagForm input[name="unique_number"]').val(resp.donor.unique_number);
                    }
                    if (typeof syncBagTypeOptions === 'function') {
                        syncBagTypeOptions();
                    }
                    $('.step-link[data-step="3"]').removeClass('disabled');
                    showStep(3);
                    Swal.fire('Success', 'Medical details saved!', 'success');
                }
            },
            error: function() { btn.prop('disabled', false).text('Save & Next'); }
        });
    });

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
                    title: 'Registration Completed!',
                    html: uniqueId ? `Unique Number: <strong>${uniqueId}</strong><br>Donor details saved successfully!` : (resp.message || 'Updated successfully!')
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

    // ===== Auto-fill bag ml =====
  $('#bag_type').on('change', function() {
    const val = $(this).val();

    $('#bag_ml').val(
        val.includes('450') ? '450 ml' :
        val.includes('350') ? '350 ml' :
        val.includes('250') ? '250 ml' :
        ''
    );
});

    // ===== Unique number placeholder =====
    const uniqueNo = () => {
        const year = new Date().getFullYear().toString().slice(-2);
        const rand = Math.floor(1000 + Math.random() * 9000);
        return `PVBC-${year}-${rand}`;
    }
    $('#uniqueNo').attr('placeholder', uniqueNo());

    // ===== Prefix → Gender =====
    $('#prefix').change(function() {
        const prefix = $(this).val();
        const gender = ['Mr','Dr'].includes(prefix) ? 'Male' : ['Ms','Mrs'].includes(prefix) ? 'Female' : '';
        $('#gender').val(gender);
    });

    // ===== Current Date & Time (if empty) =====
    if (!$('#currentDate').val()) {
        const today = new Date();
        $('#currentDate').val(today.toISOString().split('T')[0]);
        $('#currentTime').val(`${String(today.getHours()).padStart(2,'0')}:${String(today.getMinutes()).padStart(2,'0')}`);
    }

    // ===== State → District =====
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

    // ===== Flash Success Alert =====
    @if(session('success'))
    Swal.fire({ icon:'success', title:'Success', text:"{{ session('success') }}", confirmButtonColor:'#3085d6' });
    @endif

    // ===== Apheresis & SDP Management =====
    const nextNumberUrl = "{{ route('donor.getNextNumber', ['company' => $company]) }}";
    const editDonorId = "{{ $donor->id ?? '' }}";
    const editDonorUniqueNo = "{{ $donor->unique_number ?? '' }}";

    function generateUniqueNumber() {
        const apheresis = $('#apheresisDonor').val();
        if (!apheresis) return;

        // If donor has not completed registration yet, do not generate unique number until Step 3 completion
        if (!editDonorUniqueNo) {
            $('#uniqueNumber').val('');
            $('#donorBagForm input[name="unique_number"]').val('');
            $('#uniqueNumber').attr('placeholder', 'Auto-generated on completion (' + (apheresis === 'Yes' ? 'Apheresis' : 'Normal') + ')');
            return;
        }

        let type = (apheresis === 'Yes') ? 'A' : 'normal';

        $.ajax({
            url: nextNumberUrl,
            type: 'GET',
            data: {
                type: type,
                donor_id: editDonorId
            },
            success: function (res) {
                $('#uniqueNumber').val(res.prefix + res.nextNumber);
                $('#donorBagForm input[name="unique_number"]').val(res.prefix + res.nextNumber);
            }
        });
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

    syncBagTypeOptions();

});


</script>


