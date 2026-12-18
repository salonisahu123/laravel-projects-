<script>
$(document).ready(function () {
    // 1. Initialize Select2
    if ($.fn.select2) {
        $('.select2-multi').select2({
            width: '100%',
            placeholder: 'Select options',
            allowClear: true,
            closeOnSelect: false
        });
    }

    // 2. Step Navigation & Validation Function
    function showStep(step) {
        $('.step').removeClass('active').hide();
        var current = $('#step' + step);
        if (current.length) {
            current.addClass('active').show();
        }

        // Update progress bar lines
        $('.ri-progress .progress-line').removeClass('active');
        for (var i = 1; i <= step; i++) {
            $('#prog-line-' + i).addClass('active');
        }

        window.scrollTo({
            top: $('.register-interest-page').offset().top - 20,
            behavior: 'smooth'
        });
    }

    // Validate Step 1
    function validateStep1() {
        var isValid = true;
        $('.error-category_family, .error-condition').text('');
        $('#category_family, #condition').removeClass('input-error');
        $('#category_family, #condition').siblings('.select2-container').find('.select2-selection').removeClass('input-error');

        var catVal = $('#category_family').val();
        if (!catVal || catVal.length === 0) {
            $('.error-category_family').text('This field is required.');
            $('#category_family').addClass('input-error');
            $('#category_family').siblings('.select2-container').find('.select2-selection').addClass('input-error');
            isValid = false;
        }

        var condVal = $('#condition').val();
        if (!condVal || condVal.length === 0) {
            $('.error-condition').text('This field is required.');
            $('#condition').addClass('input-error');
            $('#condition').siblings('.select2-container').find('.select2-selection').addClass('input-error');
            isValid = false;
        }

        return isValid;
    }

    // Validate Step 2
    function validateStep2() {
        var isValid = true;
        $('.error-project_type, .error-keys, .error-state_id, .error-district_id').text('');
        $('#project_type, #keys, #ltb_state_id, #ltb_district_id').removeClass('input-error');

        var fields = [
            { id: '#project_type', error: '.error-project_type' },
            { id: '#keys', error: '.error-keys' },
            { id: '#ltb_state_id', error: '.error-state_id' },
            { id: '#ltb_district_id', error: '.error-district_id' }
        ];

        fields.forEach(function (item) {
            var val = $(item.id).val();
            if (!val) {
                $(item.error).text('This field is required.');
                $(item.id).addClass('input-error');
                isValid = false;
            }
        });

        return isValid;
    }

    // Next Button Click
    $(document).on('click', '.next-btn', function (e) {
        e.preventDefault();
        var nextStepStr = $(this).attr('data-next');
        var nextStepNum = parseInt(nextStepStr.replace('step', ''));

        if (nextStepNum === 2) {
            if (!validateStep1()) return;
        } else if (nextStepNum === 3) {
            if (!validateStep2()) return;
        }

        showStep(nextStepNum);
    });

    // Previous Button Click
    $(document).on('click', '.prev-btn', function (e) {
        e.preventDefault();
        var prevStepStr = $(this).attr('data-prev');
        var prevStepNum = parseInt(prevStepStr.replace('step', ''));
        showStep(prevStepNum);
    });

    // 3. State -> District Dynamic AJAX
    $('#ltb_state_id').on('change', function () {
        var stateId = $(this).val();
        var districtSelect = $('#ltb_district_id');
        districtSelect.html('<option value="">Loading districts...</option>');

        if (!stateId) {
            districtSelect.html('<option value="">Select District</option>');
            return;
        }

        $.ajax({
            url: '{{ url("/looking-to-buy/districts") }}/' + stateId,
            type: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.status && res.districts) {
                    var options = '<option value="">Select District</option>';
                    res.districts.forEach(function (d) {
                        options += '<option value="' + d.id + '">' + d.name + '</option>';
                    });
                    districtSelect.html(options);
                } else {
                    districtSelect.html('<option value="">No districts found</option>');
                }
            },
            error: function () {
                districtSelect.html('<option value="">Select District</option>');
            }
        });
    });

    // 4. AJAX Form Submission & Laravel Server Validation
    $('#lookingToBuyForm').on('submit', function (e) {
        e.preventDefault();

        var form = $(this);
        var submitBtn = $('#submitLookingToBuyBtn');
        var originalBtnHtml = submitBtn.html();

        // Clear previous error messages
        $('.error-text').text('');
        $('input, select, .select2-selection').removeClass('input-error');

        submitBtn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Submitting...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function (res) {
                submitBtn.prop('disabled', false).html(originalBtnHtml);

                if (res.status) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    } else {
                        alert(res.message);
                    }

                    // Reset form
                    form[0].reset();
                    if ($.fn.select2) {
                        $('.select2-multi').val(null).trigger('change');
                    }
                    showStep(1);
                }
            },
            error: function (xhr) {
                submitBtn.prop('disabled', false).html(originalBtnHtml);

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    var firstErrorStep = null;

                    $.each(errors, function (field, messages) {
                        var cleanField = field.split('.')[0];
                        var errorSpan = $('.error-' + cleanField);
                        var inputEl = $('[name="' + cleanField + '"], [name="' + cleanField + '[]"]');

                        if (errorSpan.length) {
                            errorSpan.text(messages[0] || 'This field is required.');
                        }

                        inputEl.addClass('input-error');
                        inputEl.siblings('.select2-container').find('.select2-selection').addClass('input-error');

                        if (!firstErrorStep && inputEl.length) {
                            var stepContainer = inputEl.closest('.step');
                            if (stepContainer.length) {
                                var stepId = stepContainer.attr('id');
                                if (stepId) {
                                    firstErrorStep = parseInt(stepId.replace('step', ''));
                                }
                            }
                        }
                    });

                    if (firstErrorStep) {
                        showStep(firstErrorStep);
                    }

                    if (typeof toastr !== 'undefined') {
                        toastr.error('Please fix the validation errors in the form.');
                    }
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Something went wrong. Please try again.');
                    } else {
                        alert('Something went wrong. Please try again.');
                    }
                }
            }
        });
    });
});
</script>