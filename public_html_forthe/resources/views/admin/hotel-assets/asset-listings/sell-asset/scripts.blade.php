<script>
document.addEventListener('DOMContentLoaded', function () {

    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const step4 = document.getElementById('step4');

    /*
    |--------------------------------------------------------------------------
    | Common step function
    |--------------------------------------------------------------------------
    */

    function showStep(activeStep) {

        [step1, step2, step3, step4].forEach(function (step) {

            if (!step) {
                return;
            }

            step.style.display =
                step === activeStep
                    ? 'block'
                    : 'none';
        });

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 1 — Listing Type
    |--------------------------------------------------------------------------
    */

    const listingCards = document.querySelectorAll(
        '#step1 .listing-card'
    );

    const selectedTypeInput = document.getElementById(
        'selectedAssetListingTypeId'
    );

    const continueBtn = document.getElementById(
        'continueBtn'
    );

    function updateStepOneButton() {

        if (!continueBtn || !selectedTypeInput) {
            return;
        }

        const hasSelection =
            String(selectedTypeInput.value).trim() !== '';

        continueBtn.disabled = !hasSelection;

        continueBtn.classList.toggle(
            'disabled',
            !hasSelection
        );
    }

    listingCards.forEach(function (card) {

        card.addEventListener('click', function () {

            listingCards.forEach(function (item) {
                item.classList.remove('active');
            });

            card.classList.add('active');

            selectedTypeInput.value =
                card.getAttribute(
                    'data-listing-type-id'
                ) || '';

            updateStepOneButton();
        });
    });

    updateStepOneButton();

    if (continueBtn) {

        continueBtn.addEventListener(
            'click',
            function () {

                if (
                    !selectedTypeInput ||
                    !selectedTypeInput.value
                ) {
                    return;
                }

                showStep(step2);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 2 — Category
    |--------------------------------------------------------------------------
    */

    const categoryCards = document.querySelectorAll(
        '#step2 .category-card'
    );

    const selectedCategoryInput = document.getElementById(
        'selectedAssetCategoryId'
    );

    const continueStep2 = document.getElementById(
        'continueStep2'
    );

    const backStep1 = document.getElementById(
        'backStep1'
    );

    function updateCategoryButton() {

        if (
            !continueStep2 ||
            !selectedCategoryInput
        ) {
            return;
        }

        const hasCategory =
            String(
                selectedCategoryInput.value
            ).trim() !== '';

        continueStep2.disabled = !hasCategory;

        continueStep2.classList.toggle(
            'disabled',
            !hasCategory
        );
    }

    categoryCards.forEach(function (card) {

        card.addEventListener('click', function () {

            categoryCards.forEach(function (item) {
                item.classList.remove('active');
            });

            card.classList.add('active');

            selectedCategoryInput.value =
                card.getAttribute(
                    'data-category-id'
                ) || '';

            updateCategoryButton();
        });
    });

    updateCategoryButton();

    if (backStep1) {

        backStep1.addEventListener(
            'click',
            function () {
                showStep(step1);
            }
        );
    }

    if (continueStep2) {

        continueStep2.addEventListener(
            'click',
            function () {

                if (
                    !selectedCategoryInput ||
                    !selectedCategoryInput.value
                ) {
                    return;
                }

                filterSubcategories(
                    selectedCategoryInput.value
                );

                showStep(step3);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Subcategory filtering
    |--------------------------------------------------------------------------
    */

    const subcategorySelect = document.getElementById(
        'asset_subcategory_id'
    );

    function filterSubcategories(categoryId) {

        if (!subcategorySelect) {
            return;
        }

        Array.from(
            subcategorySelect.options
        ).forEach(function (option) {

            if (!option.value) {
                option.hidden = false;
                return;
            }

            const optionCategoryId =
                option.getAttribute(
                    'data-category-id'
                );

            option.hidden =
                String(optionCategoryId) !==
                String(categoryId);
        });

        const selectedOption =
            subcategorySelect.options[
                subcategorySelect.selectedIndex
            ];

        if (
            selectedOption &&
            selectedOption.value &&
            String(
                selectedOption.getAttribute(
                    'data-category-id'
                )
            ) !== String(categoryId)
        ) {
            subcategorySelect.value = '';
        }
    }

    if (
        selectedCategoryInput &&
        selectedCategoryInput.value
    ) {
        filterSubcategories(
            selectedCategoryInput.value
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 3 — Core Details
    |--------------------------------------------------------------------------
    */

    const backStep2 = document.getElementById(
        'backStep2'
    );

    const continueStep3 = document.getElementById(
        'continueStep3'
    );

    if (backStep2) {

        backStep2.addEventListener(
            'click',
            function () {
                showStep(step2);
            }
        );
    }

    function validateStepFields(
        step,
        errorClass
    ) {
        let valid = true;

        if (!step) {
            return false;
        }

        const fields = step.querySelectorAll(
            '.form-group:not(.optional) input, ' +
            '.form-group:not(.optional) select, ' +
            '.form-group:not(.optional) textarea'
        );

        fields.forEach(function (field) {

            const wrapper = field.closest(
                '.form-group'
            );

            const error = wrapper
                ? wrapper.querySelector(
                    errorClass
                )
                : null;

            const value =
                String(field.value).trim();

            if (value === '') {

                field.style.borderColor =
                    '#dc2626';

                if (error) {
                    error.textContent =
                        'This field is required.';
                }

                valid = false;

            } else {

                field.style.borderColor =
                    '#d9d4c8';

                if (error) {
                    error.textContent = '';
                }
            }
        });

        return valid;
    }

    if (continueStep3) {

        continueStep3.addEventListener(
            'click',
            function () {

                const valid = validateStepFields(
                    step3,
                    '.asset-step-error'
                );

                if (!valid) {
                    return;
                }

                showStep(step4);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 4 — Details and submit
    |--------------------------------------------------------------------------
    */

    const backStep3 = document.getElementById(
        'backStep3'
    );

    const sellAssetForm = document.getElementById(
        'sellAssetForm'
    );

    const submitListing = document.getElementById(
        'submitListing'
    );

    if (backStep3) {

        backStep3.addEventListener(
            'click',
            function () {
                showStep(step3);
            }
        );
    }

    if (sellAssetForm) {

        sellAssetForm.addEventListener(
            'submit',
            function (event) {

                const valid = validateStepFields(
                    step4,
                    '.asset-step-four-error'
                );

                if (!valid) {
                    event.preventDefault();
                    return;
                }

                if (submitListing) {

                    submitListing.disabled = true;

                    submitListing.innerHTML =
                        '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
                }
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Remove field error after selection or typing
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(
        '#sellAssetForm input, ' +
        '#sellAssetForm select, ' +
        '#sellAssetForm textarea'
    ).forEach(function (field) {

        const eventName =
            field.tagName === 'SELECT'
                ? 'change'
                : 'input';

        field.addEventListener(
            eventName,
            function () {

                if (
                    String(this.value).trim() === ''
                ) {
                    return;
                }

                this.style.borderColor =
                    '#d9d4c8';

                const wrapper = this.closest(
                    '.form-group'
                );

                if (!wrapper) {
                    return;
                }

                const error = wrapper.querySelector(
                    '.asset-step-error, ' +
                    '.asset-step-four-error'
                );

                if (error) {
                    error.textContent = '';
                }
            }
        );
    });

    /*
    |--------------------------------------------------------------------------
    | DISTRICTS
    |--------------------------------------------------------------------------
    */

    const stateSelect = document.getElementById(
        'state_id'
    );

    const districtSelect = document.getElementById(
        'district_id'
    );

    if (stateSelect && districtSelect) {

        const districtUrl = @json(
            route(
                'hotel-assets.districts',
                ['state' => '__STATE__']
            )
        );

        function loadDistricts(
            stateId,
            selectedDistrictId = ''
        ) {
            if (!stateId) {

                districtSelect.innerHTML =
                    '<option value="">Select District</option>';

                return;
            }

            districtSelect.innerHTML =
                '<option value="">Loading districts...</option>';

            fetch(
                districtUrl.replace(
                    '__STATE__',
                    stateId
                ),
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            )
            .then(function (response) {

                if (!response.ok) {
                    throw new Error(
                        'Unable to load districts.'
                    );
                }

                return response.json();
            })
            .then(function (response) {

                districtSelect.innerHTML =
                    '<option value="">Select District</option>';

                const districts =
                    response.districts || [];

                districts.forEach(
                    function (district) {

                        const option =
                            document.createElement(
                                'option'
                            );

                        option.value = district.id;
                        option.textContent =
                            district.name;

                        if (
                            String(district.id) ===
                            String(selectedDistrictId)
                        ) {
                            option.selected = true;
                        }

                        districtSelect.appendChild(
                            option
                        );
                    }
                );
            })
            .catch(function () {

                districtSelect.innerHTML =
                    '<option value="">Unable to load districts</option>';
            });
        }

        stateSelect.addEventListener(
            'change',
            function () {
                loadDistricts(this.value);
            }
        );

        const oldDistrictId =
            districtSelect.getAttribute(
                'data-old-value'
            ) || '';

        if (stateSelect.value) {

            loadDistricts(
                stateSelect.value,
                oldDistrictId
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Open correct step after Laravel validation error
    |--------------------------------------------------------------------------
    */

    @if($errors->hasAny([
        'inspection_allowed',
        'photos_available',
        'video_available',
        'packing_available',
        'transport_support',
        'immediate_availability',
        'reason_for_sale',
        'ideal_buyer',
        'contact_name',
        'contact_company',
        'contact_mobile',
        'contact_email',
        'seller_notes'
    ]))

        showStep(step4);

    @elseif($errors->hasAny([
        'asset_subcategory_id',
        'asset_type_id',
        'label_ids',
        'label_ids.*',
        'asset_title',
        'image',
        'brand',
        'model',
        'year_purchased',
        'asset_level',
        'condition',
        'quantity_available',
        'state_id',
        'district_id',
        'city',
        'price',
        'price_tag',
        'sale_unit_type',
        'under_amc',
        'warranty_available',
        'is_document_verified',
        'is_inspection_verified'
    ]))

        showStep(step3);

    @elseif($errors->has('asset_category_id'))

        showStep(step2);

    @else

        showStep(step1);

    @endif
});
</script>