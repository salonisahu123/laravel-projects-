document.addEventListener('DOMContentLoaded', () => {
    // =========================================================
    // STATE & CONSTANTS
    // =========================================================
    let currentStep = 1;
    const totalSteps = 7;

    // Select elements
    const steps = [];
    for (let i = 1; i <= totalSteps; i++) {
        steps[i] = document.getElementById(`step${i}`);
    }

    const stepperItems = document.querySelectorAll('.candidate-stepper .candidate-step');
    const progressLabel = document.querySelector('.candidate-header-right small');
    const saveDraftButtons = document.querySelectorAll('.btn-outline, .candidate-btn-outline');
    const submitBtn = document.querySelector('#step7 form');

    // =========================================================
    // STEP NAVIGATION LOGIC
    // =========================================================
    function showStep(stepNum) {
        if (stepNum < 1 || stepNum > totalSteps) return;

        // Hide all steps
        for (let i = 1; i <= totalSteps; i++) {
            if (steps[i]) {
                steps[i].classList.remove('active-step');
            }
        }

        // Show target step
        if (steps[stepNum]) {
            steps[stepNum].classList.add('active-step');
        }

        currentStep = stepNum;
        localStorage.setItem('my_profile_active_step', stepNum);
        updateStepperUI();
        if (stepNum === 4) {
            initWorkstyleSliders();
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function updateStepperUI() {
        stepperItems.forEach((item, index) => {
            const stepIdx = index + 1;
            item.classList.remove('active', 'completed');
            
            if (stepIdx === currentStep) {
                item.classList.add('active');
            } else if (stepIdx < currentStep) {
                item.classList.add('completed');
                // Optional: Replace step number with a checkmark
                const span = item.querySelector('span');
                if (span) span.innerHTML = '✓';
            } else {
                const span = item.querySelector('span');
                if (span) span.innerHTML = stepIdx;
            }
        });

        // Update progress percentage label
        const percent = Math.round((currentStep / totalSteps) * 100);
        if (progressLabel) {
            progressLabel.textContent = `${percent}% through`;
        }
    }

    // Bind continue / back buttons
    const continueButtons = {
        1: document.getElementById('continueStep2'),
        2: document.getElementById('continueStep3'),
        3: document.getElementById('continueStep4'),
        4: document.getElementById('continueStep5'),
        5: document.getElementById('continueStep6'),
        6: document.getElementById('continueStep7')
    };

    const backButtons = {
        1: document.getElementById('backStep1'), // Step 2's back
        2: document.getElementById('backStep2'), // Step 3's back
        3: document.getElementById('backStep3'), // Step 4's back
        4: document.getElementById('backStep4'), // Step 5's back
        5: document.getElementById('backStep5'), // Step 6's back
        6: document.getElementById('backStep6')  // Step 7's back
    };

    // Add continue event listeners
    Object.keys(continueButtons).forEach(step => {
        const btn = continueButtons[step];
        if (btn) {
            btn.addEventListener('click', () => {
                if (validateStep(parseInt(step))) {
                    showStep(parseInt(step) + 1);
                }
            });
        }
    });

    // Add back event listeners
    Object.keys(backButtons).forEach(step => {
        const btn = backButtons[step];
        if (btn) {
            btn.addEventListener('click', () => {
                showStep(parseInt(step));
            });
        }
    });

    // Stepper header click navigation with validation check
    stepperItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            const targetStep = index + 1;
            if (targetStep === currentStep) return;

            // If navigating forward, validate all preceding steps starting from current
            if (targetStep > currentStep) {
                for (let s = currentStep; s < targetStep; s++) {
                    if (!validateStep(s)) {
                        showStep(s);
                        return;
                    }
                }
            }
            showStep(targetStep);
        });
    });

    // =========================================================
    // DYNAMIC ROLES POPULATION (BASED ON DEPARTMENT)
    // =========================================================
    const deptSelect = document.getElementById('departmentSelect') || document.querySelector('#step1 select[name="department"]');
    const currentRoleSelect = document.getElementById('currentRoleSelect') || document.querySelector('#step1 select[name="current_role"]');
    const growthRoleSelect = document.getElementById('growthRoleNextSelect') || document.querySelector('#step6 select[name="growth_role_next"]');

    function updateRolesByDepartment() {
        if (!window.allJobRoles || !Array.isArray(window.allJobRoles)) return;

        const selectedDeptName = deptSelect ? deptSelect.value.trim() : '';
        const selectedDeptOpt = deptSelect ? deptSelect.selectedOptions[0] : null;
        let selectedCatId = selectedDeptOpt ? selectedDeptOpt.getAttribute('data-id') : null;

        if (!selectedCatId && selectedDeptName && window.allJobCategories) {
            const foundCat = window.allJobCategories.find(c => c.name.toLowerCase() === selectedDeptName.toLowerCase());
            if (foundCat) selectedCatId = foundCat.id;
        }

        // Filter roles for the selected department
        let matchingRoles = [];
        if (selectedCatId) {
            matchingRoles = window.allJobRoles.filter(r => String(r.job_category_id) === String(selectedCatId));
        } else {
            matchingRoles = window.allJobRoles;
        }

        // Fallback if matching roles is empty
        if (matchingRoles.length === 0 && window.allJobRoles.length > 0) {
            matchingRoles = window.allJobRoles;
        }

        // Populate Growth Role Next in Step 6
        if (growthRoleSelect) {
            const growthSelected = growthRoleSelect.value || window.savedGrowthRoleNext || '';
            growthRoleSelect.innerHTML = '<option value="">Select...</option>';
            matchingRoles.forEach(r => {
                const opt = document.createElement('option');
                opt.value = r.name;
                opt.textContent = r.name;
                opt.setAttribute('data-category-id', r.job_category_id);
                if (r.name === growthSelected) opt.selected = true;
                growthRoleSelect.appendChild(opt);
            });
        }
    }

    if (deptSelect) {
        deptSelect.addEventListener('change', updateRolesByDepartment);
    }
    updateRolesByDepartment();

    // =========================================================
    // RESTORE SAVED STEP ON PAGE LOAD (OR URL STEP PARAM)
    // =========================================================
    const urlStepParams = new URLSearchParams(window.location.search);
    const stepParam = parseInt(urlStepParams.get('step'));
    const savedStep = parseInt(localStorage.getItem('my_profile_active_step'));

    if (stepParam && stepParam >= 1 && stepParam <= totalSteps) {
        showStep(stepParam);
    } else if (savedStep && savedStep >= 1 && savedStep <= totalSteps) {
        showStep(savedStep);
    } else {
        showStep(1);
    }

    // =========================================================
    // CHIP AND MULTI-SELECT INTERACTIVES
    // =========================================================
    
    // Generic simple toggle chips (Career, Growth, Non-Negotiables)
    const toggleChips = document.querySelectorAll('.career-chip, .growth-chip');
    toggleChips.forEach(chip => {
        // Skip chips inside Step 3 System personality tags (handled separately below)
        if (chip.classList.contains('system-tag') || chip.closest('.property-chip-group')) return;

        chip.addEventListener('click', () => {
            chip.classList.toggle('active');
        });
    });

    // Step 3: Personality tags (Maximum of 2 choices allowed)
    const systemTags = document.querySelectorAll('.system-tag');
    systemTags.forEach(tag => {
        tag.addEventListener('click', () => {
            if (tag.classList.contains('active')) {
                tag.classList.remove('active');
            } else {
                const activeTags = document.querySelectorAll('.system-tag.active');
                if (activeTags.length < 2) {
                    tag.classList.add('active');
                } else {
                    showToast('You can select a maximum of 2 system personality tags.', 'warning');
                }
            }
        });
    });

    // Step 5: Dynamic Preferred Property Types Choice Syncing
    const propertyChips = document.querySelectorAll('.property-chip');
    const topChoiceSelectedContainer = document.querySelector('.top-choice-selected');

    function syncStep5TopChoices() {
        if (!topChoiceSelectedContainer) return;

        // Fetch selected property types
        const selectedProperties = Array.from(propertyChips)
            .filter(chip => chip.classList.contains('active'))
            .map(chip => chip.textContent.trim());

        // Read currently active choices in top choice container
        const previouslyActiveTopChoices = Array.from(topChoiceSelectedContainer.querySelectorAll('.top-choice-chip.active'))
            .map(chip => chip.textContent.trim());

        // Clear top choices container
        topChoiceSelectedContainer.innerHTML = '';

        if (selectedProperties.length === 0) {
            const placeholder = document.createElement('p');
            placeholder.className = 'top-choice-note';
            placeholder.style.fontStyle = 'italic';
            placeholder.textContent = 'Please select preferred property types above first.';
            topChoiceSelectedContainer.appendChild(placeholder);
            return;
        }

        // Re-generate top choice chips
        selectedProperties.forEach(propName => {
            const choiceBtn = document.createElement('button');
            choiceBtn.type = 'button';
            choiceBtn.className = 'top-choice-chip';
            choiceBtn.textContent = propName;

            // Maintain active status if chosen before
            if (previouslyActiveTopChoices.includes(propName)) {
                choiceBtn.classList.add('active');
            }

            // Click action
            choiceBtn.addEventListener('click', () => {
                if (choiceBtn.classList.contains('active')) {
                    choiceBtn.classList.remove('active');
                } else {
                    const activeChoices = topChoiceSelectedContainer.querySelectorAll('.top-choice-chip.active');
                    if (activeChoices.length < 2) {
                        choiceBtn.classList.add('active');
                    } else {
                        showToast('Please select a maximum of 2 top choices.', 'warning');
                    }
                }
            });

            topChoiceSelectedContainer.appendChild(choiceBtn);
        });
    }

    // Set listener on property chips to sync choices
    propertyChips.forEach(chip => {
        chip.addEventListener('click', () => {
            chip.classList.toggle('active');
            syncStep5TopChoices();
        });
    });

    // Run initial sync on DOM load
    syncStep5TopChoices();

    // =========================================================
    // RADIO CARD SELECTORS (SYSTEM OPTIONS & VISIBILITY)
    // =========================================================
    
    // Step 3: System follow/improve/build radio cards
    const systemOptions = document.querySelectorAll('.system-option');
    systemOptions.forEach(card => {
        const radio = card.querySelector('input[type="radio"]');
        if (radio) {
            card.addEventListener('click', () => {
                systemOptions.forEach(opt => opt.classList.remove('active'));
                card.classList.add('active');
                radio.checked = true;
            });
        }
    });

    // Step 7: Visibility options
    const visibilityCards = document.querySelectorAll('.visibility-card');
    visibilityCards.forEach(card => {
        const radio = card.querySelector('input[type="radio"]');
        if (radio) {
            card.addEventListener('click', () => {
                visibilityCards.forEach(opt => opt.classList.remove('active'));
                card.classList.add('active');
                radio.checked = true;
            });
        }
    });

    // =========================================================
    // VALIDATION
    // =========================================================
    function validateStep(stepNum) {
        clearValidationErrors();
        let isValid = true;
        const errors = {};

        if (stepNum === 1) {
            const nameInput = document.querySelector('#step1 input[name="name"]');
            if (!nameInput || nameInput.value.trim() === '') {
                errors['name'] = ['The name field is required.'];
                isValid = false;
            }

            const roleInput = document.querySelector('#step1 select[name="current_role"]');
            if (!roleInput || roleInput.value.trim() === '') {
                errors['current_role'] = ['The current role field is required.'];
                isValid = false;
            }

            const cityInput = document.querySelector('#step1 input[name="current_city"]');
            if (!cityInput || cityInput.value.trim() === '') {
                errors['current_city'] = ['The current city field is required.'];
                isValid = false;
            }

            const locInput = document.querySelector('#step1 select[name="preferred_location"]');
            if (!locInput || locInput.value.trim() === '') {
                errors['preferred_location'] = ['The preferred location field is required.'];
                isValid = false;
            }

            const deptInput = document.querySelector('#step1 select[name="department"]');
            if (!deptInput || deptInput.value.trim() === '') {
                errors['department'] = ['The department field is required.'];
                isValid = false;
            }

            const expInput = document.querySelector('#step1 select[name="years_experience"]');
            if (!expInput || expInput.value.trim() === '') {
                errors['years_experience'] = ['The years of experience field is required.'];
                isValid = false;
            }

            const noticeInput = document.querySelector('#step1 select[name="notice_period"]');
            if (!noticeInput || noticeInput.value.trim() === '') {
                errors['notice_period'] = ['The notice period field is required.'];
                isValid = false;
            }

            const compInput = document.querySelector('#step1 select[name="compensation_expectation"]');
            if (!compInput || compInput.value.trim() === '') {
                errors['compensation_expectation'] = ['The compensation expectation field is required.'];
                isValid = false;
            }
        }

        if (!isValid) {
            displayValidationErrors(errors);
            return false;
        }

        // Auto-save progress
        sendProfileUpdate('silent');
        return true;
    }

    // =========================================================
    // VALIDATION ERROR HANDLING
    // =========================================================
    function clearValidationErrors() {
        document.querySelectorAll('.is-invalid, .invalid-field').forEach(el => {
            el.classList.remove('is-invalid', 'invalid-field');
            el.style.borderColor = '';
        });
        document.querySelectorAll('.validation-error-msg').forEach(el => el.remove());
    }

    function displayValidationErrors(errors) {
        clearValidationErrors();
        let firstErrorEl = null;

        Object.keys(errors).forEach(field => {
            const input = document.querySelector(`[name="${field}"]`) || document.querySelector(`#step1 [placeholder*="${field}"]`);
            if (input) {
                input.classList.add('is-invalid', 'invalid-field');
                input.style.borderColor = '#dc2626';

                const errSpan = document.createElement('span');
                errSpan.className = 'validation-error-msg text-danger';
                errSpan.style.color = '#dc2626';
                errSpan.style.fontSize = '12px';
                errSpan.style.fontWeight = '500';
                errSpan.style.marginTop = '4px';
                errSpan.style.display = 'block';
                errSpan.textContent = Array.isArray(errors[field]) ? errors[field][0] : errors[field];

                const parentGroup = input.closest('.candidate-form-group') || input.closest('.career-field') || input.parentNode;
                parentGroup.appendChild(errSpan);

                if (!firstErrorEl) firstErrorEl = input;

                input.addEventListener('input', function onInp() {
                    input.style.borderColor = '';
                    errSpan.remove();
                }, { once: true });

                input.addEventListener('change', function onChg() {
                    input.style.borderColor = '';
                    errSpan.remove();
                }, { once: true });
            }
        });

        if (firstErrorEl) {
            firstErrorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    // =========================================================
    // REAL PROFILE DATA COLLECTION & AJAX SAVE
    // =========================================================
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function collectProfileData() {
        // Step 1: Basics
        const nameVal = document.querySelector('#step1 input[name="name"]')?.value || '';
        const currentRoleVal = document.querySelector('#step1 select[name="current_role"]')?.value || '';
        const currentCityVal = document.querySelector('#step1 input[name="current_city"]')?.value || '';
        const preferredLocationVal = document.querySelector('#step1 select[name="preferred_location"]')?.value || '';
        const departmentVal = document.querySelector('#step1 select[name="department"]')?.value || '';
        const yearsExpVal = document.querySelector('#step1 select[name="years_experience"]')?.value || '';
        const noticePeriodVal = document.querySelector('#step1 select[name="notice_period"]')?.value || '';
        const compensationVal = document.querySelector('#step1 select[name="compensation_expectation"]')?.value || '';

        // Step 2: Career Scope
        const propertyTypes = Array.from(document.querySelectorAll('#step2 .career-section:nth-of-type(1) .career-chip.active')).map(c => c.textContent.trim());
        const scopeHighlights = Array.from(document.querySelectorAll('#step2 .experience-section .career-chip.active')).map(c => c.textContent.trim());
        const careerMetrics = {
            largest_property: document.querySelector('#step2 select[name="largest_property"]')?.value || '',
            largest_team: document.querySelector('#step2 select[name="largest_team"]')?.value || '',
            revenue_responsibility: document.querySelector('#step2 select[name="revenue_responsibility"]')?.value || '',
            owner_exposure: document.querySelector('#step2 select[name="owner_exposure"]')?.value || ''
        };
        const propertySizes = careerMetrics.largest_property ? [careerMetrics.largest_property] : [];

        // Step 3: Systems
        const systemType = document.querySelector('#step3 input[name="system_type"]:checked')?.value || document.querySelector('#step3 .system-option.active .system-text')?.textContent.trim() || '';
        const systemComfort = Array.from(document.querySelectorAll('#step3 .system-tag-group .system-tag.active')).map(c => c.textContent.trim());

        // Step 4: Work Style Sliders
        const sliders = document.querySelectorAll('.style-slider');
        const workstyleScores = {};
        sliders.forEach(s => {
            const key = s.getAttribute('data-key') || s.closest('.slider-card')?.querySelector('label')?.textContent.trim().toLowerCase().replace(/[^a-z0-9]+/g, '_') || 'slider';
            workstyleScores[key] = parseInt(s.value);
        });

        // Step 5: Preferences
        const preferredHotelTypes = Array.from(document.querySelectorAll('#step5 .property-chip.active')).map(c => c.textContent.trim());
        const topCareerPriorities = Array.from(document.querySelectorAll('#step5 .top-choice-chip.active')).map(c => c.textContent.trim());

        // Step 6: Growth
        const growthRole = document.querySelector('#step6 select[name="growth_role_next"]')?.value || '';
        const growthProperty = document.querySelector('#step6 input[name="growth_property_target"]')?.value || '';
        const whatBringsBest = Array.from(document.querySelectorAll('#step6 [data-section="what_brings_best"] .growth-chip.active')).map(c => c.textContent.trim());
        const whatDrainsYou = Array.from(document.querySelectorAll('#step6 [data-section="what_drains_you"] .growth-chip.active')).map(c => c.textContent.trim());
        const nonNegotiables = Array.from(document.querySelectorAll('#step6 [data-section="non_negotiables"] .growth-chip.active')).map(c => c.textContent.trim());
        const notes = document.querySelector('#step6 textarea[name="notes"]')?.value || '';

        // Step 7: Privacy
        const visibilityMode = document.querySelector('#step7 input[name="visibility"]:checked')?.value || 'approval_required';
        const consentAgreed = document.querySelector('#step7 input[name="consent_agreed"]')?.checked ?? false;
        const privacySettings = {
            show_full_name: document.querySelector('input[name="privacy_show_full_name"]')?.checked ?? false,
            show_contact: document.querySelector('input[name="privacy_show_contact"]')?.checked ?? false,
            show_employer: document.querySelector('input[name="privacy_show_employer"]')?.checked ?? false,
            show_salary: document.querySelector('input[name="privacy_show_salary"]')?.checked ?? true,
            show_references: document.querySelector('input[name="privacy_show_references"]')?.checked ?? false
        };

        return {
            name: nameVal,
            current_role: currentRoleVal,
            current_city: currentCityVal,
            preferred_location: preferredLocationVal,
            department: departmentVal,
            years_experience: yearsExpVal,
            notice_period: noticePeriodVal,
            compensation_expectation: compensationVal,
            property_types: propertyTypes,
            career_metrics: careerMetrics,
            property_sizes: propertySizes,
            scope_highlights: scopeHighlights,
            system_type: systemType,
            system_comfort_level: systemComfort.join(', '),
            workstyle_scores: workstyleScores,
            preferred_culture: preferredHotelTypes,
            preferred_hotel_types: preferredHotelTypes,
            top_career_priorities: topCareerPriorities,
            growth_role_next: growthRole,
            growth_property_target: growthProperty,
            what_brings_best: whatBringsBest,
            what_drains_you: whatDrainsYou,
            non_negotiables: nonNegotiables,
            notes: notes,
            visibility_mode: visibilityMode,
            privacy_settings: privacySettings,
            consent_agreed: consentAgreed
        };
    }

    function sendProfileUpdate(mode = 'silent') {
        clearValidationErrors();
        const payload = collectProfileData();
        
        const formData = new FormData();
        Object.keys(payload).forEach(key => {
            if (typeof payload[key] === 'object' && payload[key] !== null) {
                formData.append(key, JSON.stringify(payload[key]));
            } else {
                formData.append(key, payload[key]);
            }
        });

        const profileImageInput = document.getElementById('profile_image');
        if (profileImageInput && profileImageInput.files.length > 0) {
            formData.append('profile_image', profileImageInput.files[0]);
        }

        fetch('/my-profile/save', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (status === 422 && body.errors) {
                displayValidationErrors(body.errors);
                if (mode !== 'silent') {
                    showToast(body.message || 'Please correct the highlighted fields.', 'error');
                }
                return;
            }

            if (body.success) {
                clearValidationErrors();
                if (progressLabel && body.completion_percentage) {
                    progressLabel.textContent = `${body.completion_percentage}% through`;
                }
                if (mode === 'draft') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Draft Saved Successfully!',
                            text: 'Your progress has been saved.',
                            icon: 'success',
                            confirmButtonColor: '#123d30',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        showToast('Draft saved successfully!', 'success');
                    }
                } else if (mode === 'final') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Profile Saved Successfully!',
                            text: 'Your profile has been saved.',
                            icon: 'success',
                            confirmButtonColor: '#123d30',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false
                        }).then(() => {
                            window.location.href = '/my-profile/view';
                        });
                    } else {
                        showToast('Profile successfully saved!', 'success');
                        setTimeout(() => {
                            window.location.href = '/my-profile/view';
                        }, 1000);
                    }
                }
            } else if (mode !== 'silent') {
                showToast(body.message || 'Error saving profile', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            if (mode !== 'silent') {
                showToast('Saved locally', 'info');
            }
        });
    }

    // Bind save draft buttons to real AJAX save (shows toast only here)
    saveDraftButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            sendProfileUpdate('draft');
        });
    });

    // Step 7 Submit form with consent validation
    if (submitBtn) {
        submitBtn.addEventListener('submit', (e) => {
            e.preventDefault();

            // Validate Step 7 consent checkbox
            const consentCheckbox = document.querySelector('#step7 input[name="consent_agreed"], #step7 .privacy-consent input[type="checkbox"]');
            const consentErrorContainer = document.getElementById('consentErrorContainer') || document.querySelector('.privacy-consent-wrapper');
            
            // Remove previous error
            document.querySelectorAll('.consent-error-msg').forEach(el => el.remove());

            if (consentCheckbox && !consentCheckbox.checked) {
                const errSpan = document.createElement('span');
                errSpan.className = 'validation-error-msg consent-error-msg text-danger';
                errSpan.style.color = '#dc2626';
                errSpan.style.fontSize = '13px';
                errSpan.style.fontWeight = '500';
                errSpan.style.marginTop = '8px';
                errSpan.style.display = 'block';
                errSpan.textContent = 'The consent agreement is required before submitting your profile.';

                if (consentErrorContainer) {
                    consentErrorContainer.appendChild(errSpan);
                }
                consentCheckbox.closest('.privacy-consent')?.scrollIntoView({ behavior: 'smooth', block: 'center' });

                consentCheckbox.addEventListener('change', function onConsentCheck() {
                    errSpan.remove();
                    consentCheckbox.removeEventListener('change', onConsentCheck);
                });
                return;
            }

            sendProfileUpdate('final');
            setTimeout(() => {
                currentStep = 7;
                stepperItems[6]?.classList.remove('active');
                stepperItems[6]?.classList.add('completed');
                const span = stepperItems[6]?.querySelector('span');
                if (span) span.innerHTML = '✓';
            }, 1000);
        });
    }

    // =========================================================
    // SWEETALERT2 & TOAST NOTIFICATIONS
    // =========================================================
    function showToast(message, type = 'success') {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type === 'error' ? 'error' : (type === 'warning' ? 'warning' : (type === 'info' ? 'info' : 'success')),
                title: type === 'error' ? 'Error' : (type === 'warning' ? 'Attention' : (type === 'info' ? 'Info' : 'Profile Saved!')),
                text: message,
                confirmButtonColor: '#123d30',
                timer: type === 'success' ? 3000 : undefined
            });
            return;
        }

        // Fallback custom toast
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.style.position = 'fixed';
            container.style.bottom = '24px';
            container.style.right = '24px';
            container.style.zIndex = '9999';
            container.style.display = 'flex';
            container.style.flexDirection = 'column';
            container.style.gap = '8px';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `custom-toast toast-${type}`;
        
        let bg = '#10B981';
        let icon = 'fa-circle-check';
        if (type === 'error') {
            bg = '#EF4444';
            icon = 'fa-circle-xmark';
        } else if (type === 'warning') {
            bg = '#F59E0B';
            icon = 'fa-triangle-exclamation';
        } else if (type === 'info') {
            bg = '#3B82F6';
            icon = 'fa-circle-info';
        }

        toast.style.backgroundColor = bg;
        toast.style.color = '#ffffff';
        toast.style.padding = '14px 24px';
        toast.style.borderRadius = '8px';
        toast.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)';
        toast.style.display = 'flex';
        toast.style.alignItems = 'center';
        toast.style.gap = '10px';
        toast.style.fontWeight = '500';
        toast.style.fontSize = '14px';
        toast.style.minWidth = '280px';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        toast.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';

        toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
        }, 10);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3500);
    }

    // =========================================================
    // WORKSTYLE SLIDERS FILL EFFECT
    // =========================================================
    function initWorkstyleSliders() {
        const sliders = document.querySelectorAll('.style-slider');
        sliders.forEach(slider => {
            function updateTrack() {
                const min = slider.min || 0;
                const max = slider.max || 100;
                const val = ((slider.value - min) / (max - min)) * 100;
                slider.style.background = `linear-gradient(to right, #123d30 0%, #123d30 ${val}%, #cbd5e1 ${val}%, #cbd5e1 100%)`;
            }
            updateTrack();
            slider.addEventListener('input', updateTrack);
            slider.addEventListener('change', updateTrack);
        });
    }

    initWorkstyleSliders();
});
