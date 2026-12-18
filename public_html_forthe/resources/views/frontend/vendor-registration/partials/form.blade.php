
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
      
<style>
   
    .vendor-password-wrap {
    position: relative;
    width: 100%;
}

.vendor-password-input {
    width: 100%;
    padding-right: 46px !important;
}

.vendor-password-toggle {
    position: absolute;
    top: 50%;
    right: 14px;
    z-index: 2;
    transform: translateY(-50%);
    padding: 4px;
    border: 0;
    background: transparent;
    color: #bd8c29;
    cursor: pointer;
}

.vendor-password-toggle:focus {
    outline: none;
}
</style>
<section class="submit-profile-section" id="submit-profile">
  <div class="submit-wrap">

    <h2>Three steps. A checklist that won't let you submit half a profile.</h2>
    <p class="submit-desc">
      Dropdowns keep it fast and consistent; a live checklist confirms you're complete before you send.
      These fields are illustrative — your developer wires the final submit to your backend or inbox.
    </p>

    <div class="profile-form-box">

      <div class="step-lines">
        <div class="step-line active" data-step="0">1. Profile</div>
        <div class="step-line" data-step="1">2. Documents</div>
        <div class="step-line" data-step="2">3. Review</div>
      </div>

      <form id="vendorProfileForm"
            data-profile-url="{{ route('frontend.vendor.onboarding.profile.save') }}"
            data-documents-url="{{ route('frontend.vendor.onboarding.documents.save') }}"
            data-submit-url="{{ route('frontend.vendor.onboarding.submit') }}"
            enctype="multipart/form-data">

        @csrf

        <div id="formSuccessMsg" class="form-success-msg" style="display:none;"></div>
        <div id="formErrorMsg" class="form-error-msg" style="display:none;"></div>

        <!-- STEP 1 -->
        <div class="form-step active">
          <div class="form-grid">

            <div class="form-group">
              <label>Category Applied For *</label>

              <select name="category_id"
                      class="@error('category_id') is-invalid @enderror">
                <option value="">Select...</option>

                @foreach($vendorCategories as $category)
                  <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>

              <small class="text-danger error-category_id">
                @error('category_id')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Company / Firm Name *</label>

              <input type="text"
                     name="company_name"
                     value="{{ old('company_name') }}"
                     class="@error('company_name') is-invalid @enderror">

              <small class="text-danger error-company_name">
                @error('company_name')
                  {{ $message }}
                @enderror
              </small>
            </div>
            
            <div class="form-group">
            <label>Email Address *</label>
        
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter email address"
                   class="@error('email') is-invalid @enderror">
        
            <small class="text-danger error-email">
                @error('email')
                    {{ $message }}
                @enderror
            </small>
        </div>

        <div class="form-group">
            <label>Password *</label>
        
            <div class="vendor-password-wrap">
                <input type="password"
                       name="password"
                       id="vendor_password"
                       placeholder="Enter password"
                       class="vendor-password-input @error('password') is-invalid @enderror">
        
                <button type="button"
                        class="vendor-password-toggle"
                        data-target="vendor_password">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        
            <small class="text-danger error-password">
                @error('password')
                    {{ $message }}
                @enderror
            </small>
        </div>
        
        <div class="form-group">
            <label>Confirm Password *</label>
        
            <div class="vendor-password-wrap">
                <input type="password"
                       name="password_confirmation"
                       id="vendor_password_confirmation"
                       placeholder="Confirm password"
                       class="vendor-password-input">
        
                <button type="button"
                        class="vendor-password-toggle"
                        data-target="vendor_password_confirmation">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
            
            <small class="text-danger error-password_confirmation">
            @error('password_confirmation')
                {{ $message }}
            @enderror
        </small>
        </div>

            <div class="form-group">
              <label>Base State *</label>

              <select name="state_id"
                      class="@error('state_id') is-invalid @enderror">
                <option value="">Select...</option>

                @foreach($states as $state)
                  <option value="{{ $state->id }}"
                    {{ old('state_id') == $state->id ? 'selected' : '' }}>
                    {{ $state->name }}
                  </option>
                @endforeach
              </select>

              <small class="text-danger error-state_id">
                @error('state_id')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Service Geography *</label>

              <select name="service_geography_id"
                      class="@error('service_geography_id') is-invalid @enderror">
                <option value="">Select...</option>

                @foreach($serviceGeographies as $geography)
                  <option value="{{ $geography->id }}"
                    {{ old('service_geography_id') == $geography->id ? 'selected' : '' }}>
                    {{ $geography->name }}
                  </option>
                @endforeach
              </select>

              <small class="text-danger error-service_geography_id">
                @error('service_geography_id')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Hospitality Experience *</label>

              <select name="hospitality_experience_id"
                      class="@error('hospitality_experience_id') is-invalid @enderror">
                <option value="">Select...</option>

                @foreach($hospitalityExperiences as $experience)
                  <option value="{{ $experience->id }}"
                    {{ old('hospitality_experience_id') == $experience->id ? 'selected' : '' }}>
                    {{ $experience->name }}
                  </option>
                @endforeach
              </select>

              <small class="text-danger error-hospitality_experience_id">
                @error('hospitality_experience_id')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Hotel Category Worked On</label>

              <select name="hotel_category_id"
                      class="@error('hotel_category_id') is-invalid @enderror">
                <option value="">Select...</option>

                @foreach($hotelCategories as $hotelCategory)
                  <option value="{{ $hotelCategory->id }}"
                    {{ old('hotel_category_id') == $hotelCategory->id ? 'selected' : '' }}>
                    {{ $hotelCategory->name }}
                  </option>
                @endforeach
              </select>

              <small class="text-danger error-hotel_category_id">
                @error('hotel_category_id')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Typical Project Size</label>

              <select name="project_size_id"
                      class="@error('project_size_id') is-invalid @enderror">
                <option value="">Select...</option>

                @foreach($projectSizes as $projectSize)
                  <option value="{{ $projectSize->id }}"
                    {{ old('project_size_id') == $projectSize->id ? 'selected' : '' }}>
                    {{ $projectSize->name }}
                  </option>
                @endforeach
              </select>

              <small class="text-danger error-project_size_id">
                @error('project_size_id')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Luxury Level</label>

              <select name="luxury_level_id"
                      class="@error('luxury_level_id') is-invalid @enderror">
                <option value="">Select...</option>

                @foreach($luxuryLevels as $luxuryLevel)
                  <option value="{{ $luxuryLevel->id }}"
                    {{ old('luxury_level_id') == $luxuryLevel->id ? 'selected' : '' }}>
                    {{ $luxuryLevel->name }}
                  </option>
                @endforeach
              </select>

              <small class="text-danger error-luxury_level_id">
                @error('luxury_level_id')
                  {{ $message }}
                @enderror
              </small>
            </div>

          </div>
        </div>

        <!-- STEP 2 -->
        <div class="form-step">
          <div class="form-grid document-grid">

            <div class="form-group">
              <label>Completed Excel Form *</label>

              <label class="upload-box">
                 <input type="file"
                  name="excel_form_file"
                  accept=".xlsx,.xls,.csv"
                  class="@error('excel_form_file') is-invalid @enderror">
                <span>↑ Click to upload</span>
              </label>

              <small class="text-danger error-excel_form_file">
                @error('excel_form_file')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Portfolio PDF *</label>

              <label class="upload-box">
                <input type="file"
                name="portfolio_pdf_file"
                accept=".pdf"
                class="@error('portfolio_pdf_file') is-invalid @enderror">
                <span>↑ Click to upload</span>
              </label>

              <small class="text-danger error-portfolio_pdf_file">
                @error('portfolio_pdf_file')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Website</label>

              <input type="url"
                     name="website_url"
                     value="{{ old('website_url') }}"
                     placeholder="https://"
                     class="@error('website_url') is-invalid @enderror">

              <small class="text-danger error-website_url">
                @error('website_url')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group">
              <label>Linkedin</label>

              <input type="url"
                     name="linkedin_url"
                     value="{{ old('linkedin_url') }}"
                     placeholder="https://linkedin.com/..."
                     class="@error('linkedin_url') is-invalid @enderror">

              <small class="text-danger error-linkedin_url">
                @error('linkedin_url')
                  {{ $message }}
                @enderror
              </small>
            </div>

            <div class="form-group full-field">
              <label>Three Client References *</label>

              <input type="text"
                     name="reference_one"
                     value="{{ old('reference_one') }}"
                     placeholder="Reference 1 — name · project · phone/email"
                     class="@error('reference_one') is-invalid @enderror">

              <small class="text-danger error-reference_one">
                @error('reference_one')
                  {{ $message }}
                @enderror
              </small>

              <input type="text"
                     name="reference_two"
                     value="{{ old('reference_two') }}"
                     placeholder="Reference 2 — name · project · phone/email"
                     class="@error('reference_two') is-invalid @enderror">

              <small class="text-danger error-reference_two">
                @error('reference_two')
                  {{ $message }}
                @enderror
              </small>

              <input type="text"
                     name="reference_three"
                     value="{{ old('reference_three') }}"
                     placeholder="Reference 3 — name · project · phone/email"
                     class="@error('reference_three') is-invalid @enderror">

              <small class="text-danger error-reference_three">
                @error('reference_three')
                  {{ $message }}
                @enderror
              </small>
            </div>

          </div>
        </div>

        <!-- STEP 3 -->
        <div class="form-step">
          <div class="review-step">

            <h4>Submission Checklist</h4>

            <div class="checklist-box">
              <div class="check-row">
                <span>Category selected</span>
                <b id="checkCategory">Missing</b>
              </div>

              <div class="check-row">
                <span>Excel form attached</span>
                <b id="checkExcel">Missing</b>
              </div>

              <div class="check-row">
                <span>Portfolio PDF attached</span>
                <b id="checkPortfolio">Missing</b>
              </div>

              <div class="check-row">
                <span>3 references added</span>
                <b id="checkReferences">Missing</b>
              </div>

              <div class="check-row">
                <span>Ethics declaration</span>
                <b id="checkEthics">Missing</b>
              </div>
            </div>

            <label class="confirm-box">
              <input type="checkbox"
                     name="ethics_declaration"
                     value="1"
                     class="@error('ethics_declaration') is-invalid @enderror">

              <span>
                I confirm the information is true, projects are genuine, references may be verified,
                I make no false claims, and I understand this is an owner-side platform with no guaranteed leads.
              </span>
            </label>

            <small class="text-danger error-ethics_declaration">
              @error('ethics_declaration')
                {{ $message }}
              @enderror
            </small>

            <p class="complete-note">Complete every item above to submit.</p>

          </div>
        </div>

        <div class="form-actions">
          <button type="button" class="prev-btn" id="prevBtn">BACK</button>
          <button type="button" class="next-btn" id="nextBtn">CONTINUE →</button>
          <button type="submit" class="submit-btn" id="submitBtn">SUBMIT PROFILE</button>
        </div>

        <p class="email-note">
          Prefer email? Send your completed Excel + portfolio + references to <b>[ADMIN TO CONFIGURE]</b>
        </p>

      </form>
    </div>

  </div>
</section>

@push('scripts')

 {{-- Toaster JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('vendorProfileForm');

    if (!form) {
        return;
    }

    const steps = form.querySelectorAll('.form-step');
    const stepLines = document.querySelectorAll('.step-line');

    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    const successBox = document.getElementById('formSuccessMsg');
    const errorBox = document.getElementById('formErrorMsg');

    let currentStep = 0;

    /*
    |--------------------------------------------------------------------------
    | Show current step
    |--------------------------------------------------------------------------
    */
    function showStep(stepIndex) {
        steps.forEach(function (step, index) {
            step.classList.toggle('active', index === stepIndex);
        });

        stepLines.forEach(function (line, index) {
            line.classList.toggle('active', index <= stepIndex);
        });

        prevBtn.style.display = stepIndex === 0 ? 'none' : 'inline-block';
        nextBtn.style.display = stepIndex === steps.length - 1
            ? 'none'
            : 'inline-block';

        submitBtn.style.display = stepIndex === steps.length - 1
            ? 'inline-block'
            : 'none';

        clearMessages();

        if (stepIndex === 2) {
            updateReviewChecklist();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Clear messages and validation errors
    |--------------------------------------------------------------------------
    */
    function clearMessages() {
        successBox.style.display = 'none';
        successBox.innerHTML = '';

        errorBox.style.display = 'none';
        errorBox.innerHTML = '';

        form.querySelectorAll('.text-danger').forEach(function (element) {
            element.innerHTML = '';
        });

        form.querySelectorAll('.is-invalid').forEach(function (element) {
            element.classList.remove('is-invalid');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Show success message
    |--------------------------------------------------------------------------
    */
   function showSuccess(message) {
    if (successBox) {
        successBox.style.display = 'none';
        successBox.innerHTML = '';
    }

    if (errorBox) {
        errorBox.style.display = 'none';
        errorBox.innerHTML = '';
    }

    if (typeof toastr !== 'undefined') {
        toastr.success(message, 'Success', {
            closeButton: true,
            progressBar: true,
            timeOut: 3000,
            positionClass: 'toast-top-right'
        });
    }
}

    /*
    |--------------------------------------------------------------------------
    | Show Laravel validation errors
    |--------------------------------------------------------------------------
    */
    function showErrors(errors) {
    errorBox.style.display = 'none';
    errorBox.innerHTML = '';

    if (!errors) {
        return;
    }

    Object.keys(errors).forEach(function (field) {
        const input = form.querySelector('[name="' + field + '"]');
        const errorElement = form.querySelector('.error-' + field);

        if (input) {
            input.classList.add('is-invalid');
        }

        if (errorElement) {
            errorElement.innerHTML = errors[field][0];
        }
    });
}

    /*
    |--------------------------------------------------------------------------
    | Send AJAX request
    |--------------------------------------------------------------------------
    */
    async function sendRequest(url, formData) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });

        const result = await response.json();

        if (!response.ok) {
            throw {
                status: response.status,
                message: result.message || 'Something went wrong.',
                errors: result.errors || null
            };
        }

        return result;
    }

    /*
    |--------------------------------------------------------------------------
    | Step 1: Validate profile locally / via AJAX without saving
    |--------------------------------------------------------------------------
    */
    async function saveProfile() {
        clearMessages();

        const profileFormData = new FormData();

        profileFormData.append(
            '_token',
            form.querySelector('[name="_token"]').value
        );

        profileFormData.append(
            'category_id',
            form.querySelector('[name="category_id"]').value
        );

        profileFormData.append(
            'company_name',
            form.querySelector('[name="company_name"]').value
        );

        profileFormData.append(
            'email',
            form.querySelector('[name="email"]').value
        );

        profileFormData.append(
            'password',
            form.querySelector('[name="password"]').value
        );

        profileFormData.append(
            'password_confirmation',
            form.querySelector('[name="password_confirmation"]').value
        );

        profileFormData.append(
            'state_id',
            form.querySelector('[name="state_id"]').value
        );

        profileFormData.append(
            'service_geography_id',
            form.querySelector('[name="service_geography_id"]').value
        );

        profileFormData.append(
            'hospitality_experience_id',
            form.querySelector('[name="hospitality_experience_id"]').value
        );

        profileFormData.append(
            'hotel_category_id',
            form.querySelector('[name="hotel_category_id"]').value
        );

        profileFormData.append(
            'project_size_id',
            form.querySelector('[name="project_size_id"]').value
        );

        profileFormData.append(
            'luxury_level_id',
            form.querySelector('[name="luxury_level_id"]').value
        );

        nextBtn.disabled = true;
        nextBtn.innerHTML = 'CHECKING...';

        try {
            const result = await sendRequest(
                form.dataset.profileUrl,
                profileFormData
            );

            currentStep = 1;
            showStep(currentStep);
        } catch (error) {
            showErrors(
                error.errors,
                error.message
            );
        } finally {
            nextBtn.disabled = false;
            nextBtn.innerHTML = 'CONTINUE →';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Step 2: Validate documents locally without saving
    |--------------------------------------------------------------------------
    */
    function saveDocuments() {
        clearMessages();

        let hasError = false;

        const excelInput = form.querySelector('[name="excel_form_file"]');
        const portfolioInput = form.querySelector('[name="portfolio_pdf_file"]');
        const refOneInput = form.querySelector('[name="reference_one"]');
        const refTwoInput = form.querySelector('[name="reference_two"]');
        const refThreeInput = form.querySelector('[name="reference_three"]');

        if (!excelInput.files || excelInput.files.length === 0) {
            const errorElem = form.querySelector('.error-excel_form_file');
            if (errorElem) errorElem.innerHTML = 'The excel form file field is required.';
            excelInput.classList.add('is-invalid');
            hasError = true;
        }

        if (!portfolioInput.files || portfolioInput.files.length === 0) {
            const errorElem = form.querySelector('.error-portfolio_pdf_file');
            if (errorElem) errorElem.innerHTML = 'The portfolio pdf file field is required.';
            portfolioInput.classList.add('is-invalid');
            hasError = true;
        }

        if (!refOneInput.value.trim()) {
            const errorElem = form.querySelector('.error-reference_one');
            if (errorElem) errorElem.innerHTML = 'Reference one is required.';
            refOneInput.classList.add('is-invalid');
            hasError = true;
        }

        if (!refTwoInput.value.trim()) {
            const errorElem = form.querySelector('.error-reference_two');
            if (errorElem) errorElem.innerHTML = 'Reference two is required.';
            refTwoInput.classList.add('is-invalid');
            hasError = true;
        }

        if (!refThreeInput.value.trim()) {
            const errorElem = form.querySelector('.error-reference_three');
            if (errorElem) errorElem.innerHTML = 'Reference three is required.';
            refThreeInput.classList.add('is-invalid');
            hasError = true;
        }

        if (hasError) {
            return;
        }

        currentStep = 2;
        showStep(currentStep);
    }

    /*
    |--------------------------------------------------------------------------
    | Step 3: Submit ALL 3 steps data in a single request
    |--------------------------------------------------------------------------
    */
    async function submitReview() {
        clearMessages();

        const fullFormData = new FormData(form);

        submitBtn.disabled = true;
        submitBtn.innerHTML = 'SUBMITTING...';

        try {
            const result = await sendRequest(
                form.dataset.submitUrl,
                fullFormData
            );

            showSuccess(
                result.message || 'Vendor profile submitted successfully.'
            );
            
            setTimeout(function () {
                window.location.href = '/vendor-registration';
            }, 1500);
            
            setChecklistStatus('checkCategory', true);
            setChecklistStatus('checkExcel', true);
            setChecklistStatus('checkPortfolio', true);
            setChecklistStatus('checkReferences', true);
            setChecklistStatus('checkEthics', true);
            
            prevBtn.style.display = 'none';
            submitBtn.style.display = 'none';
        } catch (error) {
            const step1Fields = [
                'category_id', 'company_name', 'email', 'password',
                'password_confirmation', 'state_id', 'service_geography_id',
                'hospitality_experience_id', 'hotel_category_id',
                'project_size_id', 'luxury_level_id'
            ];

            const step2Fields = [
                'excel_form_file', 'portfolio_pdf_file', 'website_url',
                'linkedin_url', 'reference_one', 'reference_two', 'reference_three'
            ];

            showErrors(
                error.errors,
                error.message
            );

            if (error.errors) {
                const errorKeys = Object.keys(error.errors);
                const hasStep1Error = errorKeys.some(k => step1Fields.includes(k));
                const hasStep2Error = errorKeys.some(k => step2Fields.includes(k));

                if (hasStep1Error) {
                    showStep(0);
                    currentStep = 0;
                } else if (hasStep2Error) {
                    showStep(1);
                    currentStep = 1;
                }
            }
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'SUBMIT PROFILE';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Review checklist
    |--------------------------------------------------------------------------
    */
    function setChecklistStatus(elementId, completed) {
        const element = document.getElementById(elementId);

        if (!element) {
            return;
        }

        element.innerHTML = completed ? 'Complete' : 'Missing';
        element.classList.toggle('completed', completed);
        element.classList.toggle('missing', !completed);
    }

    function updateReviewChecklist() {
        const categorySelected =
            form.querySelector('[name="category_id"]').value !== '';

        const excelAttached =
            form.querySelector('[name="excel_form_file"]').files.length > 0;

        const portfolioAttached =
            form.querySelector('[name="portfolio_pdf_file"]').files.length > 0;

        const referencesAdded =
            form.querySelector('[name="reference_one"]').value.trim() !== '' &&
            form.querySelector('[name="reference_two"]').value.trim() !== '' &&
            form.querySelector('[name="reference_three"]').value.trim() !== '';

        const ethicsAccepted =
            form.querySelector('[name="ethics_declaration"]').checked;

        setChecklistStatus('checkCategory', categorySelected);
        setChecklistStatus('checkExcel', excelAttached);
        setChecklistStatus('checkPortfolio', portfolioAttached);
        setChecklistStatus('checkReferences', referencesAdded);
        setChecklistStatus('checkEthics', ethicsAccepted);
    }

    /*
    |--------------------------------------------------------------------------
    | Continue button
    |--------------------------------------------------------------------------
    */
    nextBtn.addEventListener('click', function () {
        if (currentStep === 0) {
            saveProfile();
            return;
        }

        if (currentStep === 1) {
            saveDocuments();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Back button
    |--------------------------------------------------------------------------
    */
    prevBtn.addEventListener('click', function () {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Step header line clicks (navigating steps freely)
    |--------------------------------------------------------------------------
    */
    stepLines.forEach(function (line, index) {
        line.style.cursor = 'pointer';
        line.addEventListener('click', function () {
            currentStep = index;
            showStep(currentStep);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Final form submission
    |--------------------------------------------------------------------------
    */
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (currentStep === 2) {
            submitReview();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Update checklist when ethics changes
    |--------------------------------------------------------------------------
    */
    const ethicsCheckbox = form.querySelector(
        '[name="ethics_declaration"]'
    );

    ethicsCheckbox.addEventListener('change', function () {
        updateReviewChecklist();
    });

    /*
    |--------------------------------------------------------------------------
    | Password show/hide
    |--------------------------------------------------------------------------
    */
    document.querySelectorAll('.vendor-password-toggle')
        .forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(
                    this.dataset.target
                );

                const icon = this.querySelector('i');

                if (!input) {
                    return;
                }

                if (input.type === 'password') {
                    input.type = 'text';

                    if (icon) {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    }
                } else {
                    input.type = 'password';

                    if (icon) {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                }
            });
        });

    /*
    |--------------------------------------------------------------------------
    | Initial state
    |--------------------------------------------------------------------------
    */
    showStep(0);


});
</script>
@endpush