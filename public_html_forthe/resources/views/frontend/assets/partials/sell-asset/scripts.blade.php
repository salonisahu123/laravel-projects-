<script>
document.addEventListener('DOMContentLoaded', function () {

    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const step4 = document.getElementById('step4');

    const listingCards = document.querySelectorAll(
        '#step1 .listing-card'
    );

    const selectedTypeInput = document.getElementById(
        'selectedAssetListingTypeId'
    );

    const continueBtn = document.getElementById(
        'continueBtn'
    );

    const isLoggedIn = @json(auth()->check());

    const isAssetRoleEligible = @json(
        auth()->check()
            ? (bool) $isAssetRoleEligible
            : false
    );

    /*
    |--------------------------------------------------------------------------
    | STEP 1
    |--------------------------------------------------------------------------
    */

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
                card.getAttribute('data-listing-type-id') || '';

            updateStepOneButton();
        });
    });

    updateStepOneButton();

    if (continueBtn) {
        continueBtn.addEventListener('click', function () {

            if (!selectedTypeInput.value) {
                return;
            }

            if (!isLoggedIn) {

                sessionStorage.setItem(
                    'assetListingReturn',
                    '1'
                );

                sessionStorage.setItem(
                    'selectedAssetListingTypeId',
                    selectedTypeInput.value
                );

                const loginUrl = @json(route('login'));

                const assetUrl = @json(
                    route('frontend.asset.marketplace')
                );

                window.location.href =
                    loginUrl
                    + '?redirect='
                    + encodeURIComponent(assetUrl);

                return;
            }

            if (!isAssetRoleEligible) {

                const warning = document.getElementById(
                    'assetAccountWarning'
                );

                if (warning) {
                    warning.style.display = 'flex';

                    warning.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

                return;
            }

            step1.style.display = 'none';
            step2.style.display = 'block';

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RESTORE AFTER LOGIN
    |--------------------------------------------------------------------------
    */

    if (
        isLoggedIn &&
        sessionStorage.getItem('assetListingReturn') === '1'
    ) {
        const storedTypeId = sessionStorage.getItem(
            'selectedAssetListingTypeId'
        );

        sessionStorage.removeItem('assetListingReturn');
        sessionStorage.removeItem(
            'selectedAssetListingTypeId'
        );

        if (storedTypeId) {

            selectedTypeInput.value = storedTypeId;

            listingCards.forEach(function (card) {

                const selected =
                    String(
                        card.getAttribute(
                            'data-listing-type-id'
                        )
                    ) === String(storedTypeId);

                card.classList.toggle(
                    'active',
                    selected
                );
            });

            updateStepOneButton();
        }

        if (storedTypeId && isAssetRoleEligible) {
            step1.style.display = 'none';
            step2.style.display = 'block';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SWITCH ACCOUNT
    |--------------------------------------------------------------------------
    */

    const switchAccountBtn = document.getElementById(
        'assetSwitchAccountBtn'
    );

    const switchAccountForm = document.getElementById(
        'assetSwitchAccountForm'
    );

    if (switchAccountBtn && switchAccountForm) {
        switchAccountBtn.addEventListener(
            'click',
            function () {
                switchAccountForm.submit();
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GO BACK STEP 1
    |--------------------------------------------------------------------------
    */

    const assetGoBackStepOneBtn = document.getElementById(
        'assetGoBackStepOneBtn'
    ) || document.querySelector('#step1 .asset-go-back-btn');

    if (assetGoBackStepOneBtn) {
        assetGoBackStepOneBtn.addEventListener('click', function (e) {
            e.preventDefault();

            const warning = document.getElementById('assetAccountWarning');
            if (warning) {
                warning.style.display = 'none';
            }

            if (step1) {
                step1.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 2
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
        if (!continueStep2 || !selectedCategoryInput) {
            return;
        }

        const hasCategory =
            String(selectedCategoryInput.value).trim() !== '';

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
                card.getAttribute('data-category-id') || '';

            updateCategoryButton();
        });
    });

    updateCategoryButton();

    if (backStep1) {
        backStep1.addEventListener('click', function () {
            step2.style.display = 'none';
            step1.style.display = 'block';
        });
    }

    if (continueStep2) {
        continueStep2.addEventListener('click', function () {

            if (!selectedCategoryInput.value) {
                return;
            }

            const subcategorySelect = document.getElementById(
                'asset_subcategory_id'
            );

            if (subcategorySelect) {

                const categoryId =
                    selectedCategoryInput.value;

                Array.from(
                    subcategorySelect.options
                ).forEach(function (option) {

                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    option.hidden =
                        String(
                            option.getAttribute(
                                'data-category-id'
                            )
                        ) !== String(categoryId);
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

            step2.style.display = 'none';
            step3.style.display = 'block';

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 3
    |--------------------------------------------------------------------------
    */

    const backStep2 = document.getElementById(
        'backStep2'
    );

    const continueStep3 = document.getElementById(
        'continueStep3'
    );

    if (backStep2) {
        backStep2.addEventListener('click', function () {
            step3.style.display = 'none';
            step2.style.display = 'block';
        });
    }

    if (continueStep3) {
        continueStep3.addEventListener('click', function () {

            let valid = true;

            const fields = step3.querySelectorAll(
                '.form-group:not(.optional) input, ' +
                '.form-group:not(.optional) select'
            );

            fields.forEach(function (field) {

                const wrapper = field.closest(
                    '.form-group'
                );

                const error = wrapper
                    ? wrapper.querySelector(
                        '.asset-step-error'
                    )
                    : null;

                if (
                    String(field.value).trim() === ''
                ) {
                    field.style.borderColor = '#dc2626';

                    if (error) {
                        error.textContent =
                            'This field is required.';
                    }

                    valid = false;
                } else {
                    field.style.borderColor = '#d9d4c8';

                    if (error) {
                        error.textContent = '';
                    }
                }
            });

            if (!valid) {
                return;
            }

            step3.style.display = 'none';
            step4.style.display = 'block';

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 4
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
        backStep3.addEventListener('click', function () {
            step4.style.display = 'none';
            step3.style.display = 'block';
        });
    }

    if (sellAssetForm) {
        sellAssetForm.addEventListener(
            'submit',
            function (event) {

                let valid = true;

                const fields = step4.querySelectorAll(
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
                            '.asset-step-four-error'
                        )
                        : null;

                    if (
                        String(field.value).trim() === ''
                    ) {
                        field.style.borderColor =
                            '#dc2626';

                        if (error) {
                            error.textContent =
                                'This field is required.';
                        }

                        valid = false;
                    } else {
                        field.style.borderColor =
                            '#d8d5cb';

                        if (error) {
                            error.textContent = '';
                        }
                    }
                });

                if (!valid) {
                    event.preventDefault();
                    return;
                }

                if (submitListing) {
                    submitListing.disabled = true;

                    submitListing.innerHTML =
                        '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
                }
            }
        );
    }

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
                'frontend.asset.registration.districts',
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
                return response.json();
            })
            .then(function (response) {

                districtSelect.innerHTML =
                    '<option value="">Select District</option>';

                response.districts.forEach(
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
});
</script>