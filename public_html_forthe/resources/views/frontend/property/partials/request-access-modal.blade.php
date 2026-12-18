<style>
.request-close {
    position: absolute;
    top: 22px;
    right: 22px;
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 50%;
    background: rgba(255,255,255,.14);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 1000;
    transition: .3s ease;
    font-size: 16px;
}

.request-close:hover {
    background: #fff;
    color: #14382f;
    transform: rotate(90deg);
}

.request-access-modal {
    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 999999;
    padding: 30px;
}

.request-access-modal.active {
    display: flex;
}

.request-modal-overlay {
    position: absolute;
    inset: 0;
    background: rgba(8,22,18,.58);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.request-modal {
    position: relative;
    width: 100%;
    max-width: 760px;
    max-height: 90vh;
    overflow-y: auto;
    background: #f8f2e6;
    border-radius: 20px;
    box-shadow: 0 35px 80px rgba(0,0,0,.28);
    z-index: 5;
    animation: requestModalFade .35s ease;
}

@keyframes requestModalFade {
    from {
        opacity: 0;
        transform: translateY(40px) scale(.95);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.request-header {
    background: #14382f;
    padding: 28px 32px 24px;
    border-radius: 20px 20px 0 0;
    color: #fff;
}

.request-badge {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
}

.request-icon {
    width: 48px;
    height: 48px;
    border: 2px solid #dcb87a;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: #dcb87a;
}

.request-badge span {
    display: block;
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: 700;
    color: #f4cf8e;
    line-height: 1.3;
}

.request-header h2 {
    font-size: 32px;
    line-height: 1.2;
    font-weight: 700;
    font-family: "Playfair Display", Georgia, serif;
    margin: 0;
    color: #ffffff;
    max-width: 100%;
}

.request-body {
    padding: 28px 32px;
}

.request-alert {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    background: #efe4d2;
    border-radius: 14px;
    padding: 14px 15px;
    margin-bottom: 20px;
    border: 1px solid rgba(198,166,106,.28);
}

.request-alert i {
    color: #bd8a35;
    margin-top: 2px;
}

.request-alert p {
    margin: 0;
    font-size: 12px;
    line-height: 1.65;
    color: #6f6656;
}

.request-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 14px;
}

.request-field {
    display: flex;
    flex-direction: column;
}

.request-field-full {
    margin-bottom: 14px;
}

.request-field label {
    font-size: 12px;
    font-weight: 700;
    color: #19372f;
    margin-bottom: 8px;
}

.request-field label small {
    font-weight: 500;
    color: #a58d67;
}

.request-field input,
.request-field select,
.request-field textarea {
    width: 100%;
    background: #faf5ea;
    border: 1px solid #d8ccb6;
    border-radius: 11px;
    padding: 13px 14px;
    font-size: 14px;
    color: #20342d;
    outline: none;
    box-sizing: border-box;
}

.request-field textarea {
    resize: none;
    min-height: 90px;
}

.request-field input:focus,
.request-field select:focus,
.request-field textarea:focus {
    border-color: #0f5a48;
    box-shadow: 0 0 0 4px rgba(18,87,69,.12);
    background: #fff;
}

.request-field .input-error {
    border-color: #dc3545 !important;
}

.property-request-error {
    display: block;
    min-height: 15px;
    margin-top: 5px;
    font-size: 11px;
    line-height: 1.3;
    color: #dc3545;
}

.request-footer {
    margin: 16px 0 20px;
}

.request-check {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    cursor: pointer;
}

.request-check input {
    margin-top: 3px;
    accent-color: #17382f;
}

.request-check span {
    font-size: 11px;
    line-height: 1.6;
    color: #6d6457;
}

.request-submit {
    width: 100%;
    height: 56px;
    border: none;
    border-radius: 40px;
    background: #14382f;
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.request-submit:disabled {
    opacity: .7;
    cursor: not-allowed;
}

.property-request-success {
    display: none;
    margin-bottom: 16px;
    padding: 11px 14px;
    border-radius: 10px;
    background: #e8f4ed;
    color: #155c36;
    font-size: 13px;
    font-weight: 600;
}

@media(max-width:600px) {
    .request-access-modal {
        padding: 12px;
    }

    .request-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .request-header h2 {
        font-size: 24px;
    }
}
</style>


<div class="request-access-modal" id="requestAccessModal">

    <div class="request-modal-overlay"></div>

    <div class="request-modal">

        <button type="button"
                class="request-close"
                id="closeRequestModal">

            <i class="fa-solid fa-xmark"></i>

        </button>


        <div class="request-header">

            <div class="request-badge">

                <div class="request-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div>
                    <span>REQUEST</span>
                    <span>ACCESS</span>
                </div>

            </div>

            <h2>
                Request access —
                <span id="requestPropertyTitle">Property</span>
            </h2>

        </div>


        <div class="request-body">

            <div class="request-alert">

                <i class="fa-regular fa-circle-info"></i>

                <p>
                    Sensitive details — identity, exact location,
                    financials and documents — are shared only
                    after screening and approval.
                    Tell us who you are.
                </p>

            </div>


            <div class="property-request-success"
                 id="propertyRequestSuccess">
            </div>


            <form id="propertyAccessRequestForm"
                  method="POST"
                  action="{{ route('frontend.property-access-requests.store') }}"
                  novalidate>

                @csrf

                <input type="hidden"
                       name="property_listing_id"
                       id="propertyAccessListingId">


                <div class="request-grid">

                    <div class="request-field">

                        <label>
                            Full name *
                        </label>

                        <input type="text"
                               name="full_name"
                               placeholder="Your name">

                        <small class="property-request-error"
                               data-error="full_name"></small>

                    </div>


                    <div class="request-field">

                        <label>
                            Company
                        </label>

                        <input type="text"
                               name="company"
                               placeholder="Entity / firm">

                        <small class="property-request-error"
                               data-error="company"></small>

                    </div>

                </div>


                <div class="request-grid">

                    <div class="request-field">

                        <label>
                            Role *
                        </label>

                        <select name="role">

                            <option value="">Select</option>
                            <option value="Investor">Investor</option>
                            <option value="Hotel Owner">Hotel Owner</option>
                            <option value="Developer">Developer</option>
                            <option value="Consultant">Consultant</option>
                            <option value="Broker">Broker</option>
                            <option value="Operator">Operator</option>

                        </select>

                        <small class="property-request-error"
                               data-error="role"></small>

                    </div>


                    <div class="request-field">

                        <label>
                            Mobile / WhatsApp *
                        </label>

                        <input type="text"
                               name="mobile"
                               placeholder="Contact number">

                        <small class="property-request-error"
                               data-error="mobile"></small>

                    </div>

                </div>


                <div class="request-field request-field-full">

                    <label>
                        Email *
                    </label>

                    <input type="email"
                           name="email"
                           placeholder="you@email.com">

                    <small class="property-request-error"
                           data-error="email"></small>

                </div>


                <div class="request-grid">

                    <div class="request-field">

                        <label>
                            Budget range *
                        </label>

                        <select name="budget_range">

                            <option value="">Select</option>
                            <option value="< ₹2 Cr">&lt; ₹2 Cr</option>
                            <option value="₹2–5 Cr">₹2–5 Cr</option>
                            <option value="₹5–10 Cr">₹5–10 Cr</option>
                            <option value="₹10–25 Cr">₹10–25 Cr</option>
                            <option value="₹25 Cr+">₹25 Cr+</option>

                        </select>

                        <small class="property-request-error"
                               data-error="budget_range"></small>

                    </div>


                    <div class="request-field">

                        <label>
                            Timeline *
                        </label>

                        <select name="timeline">

                            <option value="">Select</option>
                            <option value="Immediate (0–3 mo)">
                                Immediate (0–3 mo)
                            </option>
                            <option value="3–6 Months">
                                3–6 Months
                            </option>
                            <option value="6–12 Months">
                                6–12 Months
                            </option>
                            <option value="12+ Months">
                                12+ Months
                            </option>

                        </select>

                        <small class="property-request-error"
                               data-error="timeline"></small>

                    </div>

                </div>


                <div class="request-grid">

                    <div class="request-field">

                        <label>
                            Funding readiness *
                        </label>

                        <select name="funding_readiness">

                            <option value="">Select</option>
                            <option value="Funds ready">
                                Funds ready
                            </option>
                            <option value="Seeking funding">
                                Seeking funding
                            </option>
                            <option value="Need financing">
                                Need financing
                            </option>

                        </select>

                        <small class="property-request-error"
                               data-error="funding_readiness"></small>

                    </div>


                    <div class="request-field">

                        <label>
                            Hospitality experience *
                        </label>

                        <select name="hospitality_experience">

                            <option value="">Select</option>

                            <option value="Operate / own hotels">
                                Operate / own hotels
                            </option>

                            <option value="First investment">
                                First investment
                            </option>

                            <option value="Hospitality professional">
                                Hospitality professional
                            </option>

                        </select>

                        <small class="property-request-error"
                               data-error="hospitality_experience"></small>

                    </div>

                </div>


                <div class="request-field request-field-full">

                    <label>
                        Purpose
                        <small>(optional)</small>
                    </label>

                    <textarea name="purpose"
                              rows="5"
                              placeholder="What are you looking to do with this opportunity?"></textarea>

                    <small class="property-request-error"
                           data-error="purpose"></small>

                </div>


                <div class="request-footer">

                    <label class="request-check">

                        <input type="checkbox"
                               name="nda_agreed"
                               value="1">

                        <span>
                            I'm willing to sign an NDA,
                            and understand access is granted
                            only after screening.
                        </span>

                    </label>

                    <small class="property-request-error"
                           data-error="nda_agreed"></small>

                </div>


                <button type="submit"
                        class="request-submit"
                        id="propertyRequestSubmitBtn">

                    Submit access request

                </button>

            </form>

        </div>

    </div>

</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    
    if (window.propertyRequestModalInitialized) {
    return;
    }
    
    window.propertyRequestModalInitialized = true;

    const modal =
        document.getElementById("requestAccessModal");

    const closeBtn =
        document.getElementById("closeRequestModal");

    const overlay =
        modal?.querySelector(".request-modal-overlay");

    const form =
        document.getElementById("propertyAccessRequestForm");

    const propertyIdInput =
        document.getElementById("propertyAccessListingId");

    const propertyTitle =
        document.getElementById("requestPropertyTitle");

    const submitBtn =
        document.getElementById("propertyRequestSubmitBtn");

    const successBox =
        document.getElementById("propertyRequestSuccess");


    if (!modal || !form) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | OPEN MODAL
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".open-request-modal")
        .forEach(function (button) {

            button.addEventListener("click", function (e) {

                e.preventDefault();

                clearErrors();

                const id =
                    this.dataset.id || "";

                const title =
                    this.dataset.title || "Property";

                propertyIdInput.value = id;

                propertyTitle.textContent = title;

                modal.classList.add("active");

                document.body.style.overflow = "hidden";

            });

        });


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    function closeModal() {

        modal.classList.remove("active");

        document.body.style.overflow = "";

        if (successBox) {
            successBox.style.display = "none";
            successBox.textContent = "";
        }

    }


    closeBtn?.addEventListener(
        "click",
        closeModal
    );


    overlay?.addEventListener(
        "click",
        closeModal
    );


    document.addEventListener(
        "keydown",
        function (e) {

            if (e.key === "Escape") {
                closeModal();
            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | REMOVE OLD ERRORS
    |--------------------------------------------------------------------------
    */

    function clearErrors() {

        form.querySelectorAll(".property-request-error")
            .forEach(function (error) {

                error.textContent = "";

            });


        form.querySelectorAll(".input-error")
            .forEach(function (field) {

                field.classList.remove("input-error");

            });

    }


    /*
    |--------------------------------------------------------------------------
    | DISPLAY LARAVEL VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    function showErrors(errors) {

        Object.keys(errors).forEach(function (fieldName) {

            const message =
                errors[fieldName][0];

            const errorElement =
                form.querySelector(
                    '[data-error="' + fieldName + '"]'
                );

            const field =
                form.querySelector(
                    '[name="' + fieldName + '"]'
                );

            if (errorElement) {
                errorElement.textContent = message;
            }

            if (field) {
                field.classList.add("input-error");
            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | AJAX SUBMIT
    |--------------------------------------------------------------------------
    */

    form.addEventListener("submit", async function (e) {

        e.preventDefault();

        clearErrors();

        if (successBox) {
            successBox.style.display = "none";
        }

        const originalText =
            submitBtn.innerHTML;

        submitBtn.disabled = true;

        submitBtn.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin me-1"></i> Submitting...';


        try {

            const response = await fetch(
                form.action,
                {
                    method: "POST",

                    body: new FormData(form),

                    headers: {
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    }
                }
            );


            const data =
                await response.json();


            /*
            |--------------------------------------------------------------------------
            | VALIDATION ERROR
            |--------------------------------------------------------------------------
            */

            if (
                response.status === 422 &&
                data.errors
            ) {

                showErrors(data.errors);

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | OTHER ERROR
            |--------------------------------------------------------------------------
            */

            if (!response.ok) {

                throw new Error(
                    data.message ||
                    "Unable to submit access request."
                );

            }


            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            const successMessage =
            data.message ||
            "Your access request has been submitted successfully.";
        
        if (typeof toastr !== "undefined") {
        
            toastr.success(successMessage);
        
        } else {
        
            alert(successMessage);
        
        }


            const selectedPropertyId =
                propertyIdInput.value;

            form.reset();

            propertyIdInput.value =
                selectedPropertyId;


            setTimeout(function () {

                closeModal();

            }, 1400);


        } catch (error) {

            alert(
                error.message ||
                "Something went wrong. Please try again."
            );

        } finally {

            submitBtn.disabled = false;

            submitBtn.innerHTML =
                originalText;

        }

    });

});
</script>