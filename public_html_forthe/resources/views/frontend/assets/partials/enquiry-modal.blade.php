<div class="enquiry-modal-overlay" id="enquiryModal">

    <div class="enquiry-modal">

        <!-- Header -->
        <div class="enquiry-modal-header">

            <div class="modal-title-wrap">

                <div class="modal-icon">
                    <i class="fa-solid fa-key"></i>
                </div>

                <div class="modal-small-title">
                    <span>ENQUIRE</span>
                    <span>/</span>
                    <span>INSPECT</span>
                </div>

            </div>

            <button class="modal-close" id="closeEnquiryModal">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <!-- Body -->

        <div class="enquiry-modal-body">

            <h2 class="asset-title">
                Enquire —
                <span id="assetTitle">
                    Industrial laundry line (OPL)
                </span>
            </h2>

            <!-- Alert -->

            <div class="modal-alert">

                <div class="alert-icon">
                    <i class="fa-solid fa-circle-info"></i>
                </div>

                <div class="alert-content">

                    Tell us what you need.

                    Inspection (on-site or video)
                    can be arranged before any purchase —
                    assets are sold on inspection,
                    not sight unseen.

                </div>

            </div>

            <!-- FORM -->

           <!-- FORM -->

<form id="enquiryForm"
      method="POST"
      action="{{ route('frontend.asset-enquiries.store') }}"
      novalidate>

    @csrf

    <input type="hidden"
           name="asset_listing_id"
           id="enquiryAssetListingId"
           value="{{ old('asset_listing_id') }}">

    <div class="form-grid">

        {{-- Name --}}
        <div class="form-group">

            <label>
                Your name
                <span class="required">*</span>
            </label>

            <input type="text"
                   name="name"
                   id="enquiryName"
                   value="{{ old('name') }}"
                   placeholder="Name"
                   maxlength="150"
                   required>

            @error('name')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Enquirer Type --}}
        <div class="form-group">

            <label>
                I am a...
                <span class="required">*</span>
            </label>

            <select name="enquirer_type"
                    id="enquirer_type"
                    required>

                <option value="">
                    Select
                </option>

                @foreach([
                    'Hotel Owner',
                    'Investor',
                    'Broker',
                    'Operator',
                    'Consultant',
                    'Dealer',
                    'Other'
                ] as $enquirerType)

                    <option value="{{ $enquirerType }}"
                        {{ old('enquirer_type') === $enquirerType
                            ? 'selected'
                            : '' }}>

                        {{ $enquirerType }}

                    </option>

                @endforeach

            </select>

            @error('enquirer_type')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Interest --}}
        <div class="form-group">

            <label>
                Interest
                <span class="required">*</span>
            </label>

            <select name="interest"
                    id="interest"
                    required>

                <option value="">
                    Select
                </option>

                @foreach([
                    'Buy',
                    'Inspect',
                    'Lease',
                    'Partnership',
                    'Need Details'
                ] as $interest)

                    <option value="{{ $interest }}"
                        {{ old('interest') === $interest
                            ? 'selected'
                            : '' }}>

                        {{ $interest }}

                    </option>

                @endforeach

            </select>

            @error('interest')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Quantity --}}
        <div class="form-group">

            <label>
                Quantity wanted
            </label>

            <input type="text"
                   name="quantity_wanted"
                   id="quantity_wanted"
                   value="{{ old('quantity_wanted') }}"
                   placeholder="e.g. 40 units / whole lot"
                   maxlength="150"
                   required>

            @error('quantity_wanted')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Mobile --}}
        <div class="form-group">

            <label>
                Mobile / WhatsApp
                <span class="required">*</span>
            </label>

            <input type="text"
                   name="mobile"
                   id="enquiryMobile"
                   value="{{ old('mobile') }}"
                   placeholder="Enter mobile number"
                   maxlength="25"
                   >

            @error('mobile')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Email --}}
        <div class="form-group">

            <label>
                Email
                <span class="required">*</span>
            </label>

            <input type="email"
                   name="email"
                   id="enquiryEmail"
                   value="{{ old('email') }}"
                   placeholder="Email"
                   maxlength="190"
                   required>

            @error('email')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Transport Support --}}
        <div class="form-group">

            <label>
                Transport support needed?
            </label>

            <select name="transport_support_needed"
                    id="transport_support_needed">

                <option value="">
                    Select
                </option>

                @foreach([
                    'Yes',
                    'No',
                    'Maybe'
                ] as $transport)

                    <option value="{{ $transport }}"
                        {{ old('transport_support_needed') === $transport
                            ? 'selected'
                            : '' }}>

                        {{ $transport }}

                    </option>

                @endforeach

            </select>

            @error('transport_support_needed')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

        {{-- Timeline --}}
        <div class="form-group">

            <label>
                Timeline
            </label>

            <select name="timeline"
                    id="timeline">

                <option value="">
                    Select
                </option>

                @foreach([
                    'Immediate',
                    'Within 1 Week',
                    'Within 1 Month',
                    'Planning Stage'
                ] as $timeline)

                    <option value="{{ $timeline }}"
                        {{ old('timeline') === $timeline
                            ? 'selected'
                            : '' }}>

                        {{ $timeline }}

                    </option>

                @endforeach

            </select>

            @error('timeline')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror

        </div>

    </div>

    {{-- Notes --}}
    <div class="form-group full-width">

        <label>
            Offer / notes
            <small>(optional)</small>
        </label>

        <textarea name="notes"
                  id="notes"
                  rows="5"
                  maxlength="3000"
                  placeholder="Indicative offer or questions">{{ old('notes') }}</textarea>

        @error('notes')
            <small class="text-danger">
                {{ $message }}
            </small>
        @enderror

    </div>

    <button type="submit"
            class="submit-enquiry"
            id="submitEnquiryBtn">

        Send enquiry

    </button>

</form>

        </div>

    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("enquiryModal");
    const closeBtn = document.getElementById("closeEnquiryModal");
    const assetTitle = document.getElementById("assetTitle");
    const assetIdInput = document.getElementById("enquiryAssetListingId");
    const enquiryForm = document.getElementById("enquiryForm");

    const validationAssetId = @json(old('asset_listing_id'));

    /*
    |--------------------------------------------------------------------------
    | OPEN MODAL
    |--------------------------------------------------------------------------
    */

    document.addEventListener("click", function (e) {

    const button = e.target.closest(".enquireBtn");

    if (!button) {
        return;
    }

    e.preventDefault();

    const assetId = String(button.dataset.id || "");
    const title = button.dataset.title || "Asset";

    if (
        validationAssetId &&
        String(validationAssetId) !== assetId
    ) {
        if (enquiryForm) {

            enquiryForm.querySelectorAll(".text-danger")
                .forEach(function (error) {
                    error.style.display = "none";
                });

            enquiryForm.querySelectorAll(
                'input:not([type="hidden"]):not([type="submit"]), textarea'
            ).forEach(function (field) {
                field.value = "";
            });

            enquiryForm.querySelectorAll("select")
                .forEach(function (field) {
                    field.selectedIndex = 0;
                });
        }
    }

    if (assetIdInput) {
        assetIdInput.value = assetId;
    }

    if (assetTitle) {
        assetTitle.innerText = title;
    }

    if (modal) {
        modal.classList.add("active");
        document.body.style.overflow = "hidden";
    }

});


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    function closeModal() {

        if (!modal) {
            return;
        }

        modal.classList.remove("active");
        document.body.style.overflow = "";
    }


    if (closeBtn) {

        closeBtn.addEventListener("click", function (e) {

            e.preventDefault();

            closeModal();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | OUTSIDE CLICK
    |--------------------------------------------------------------------------
    */

    if (modal) {

        modal.addEventListener("click", function (e) {

            if (e.target === modal) {
                closeModal();
            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | ESC KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener("keydown", function (e) {

        if (e.key === "Escape") {
            closeModal();
        }

    });


    /*
    |--------------------------------------------------------------------------
    | REOPEN SAME ASSET MODAL AFTER SERVER VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    @if($errors->any() && old('asset_listing_id'))

        const errorAssetId = @json(old('asset_listing_id'));

        if (assetIdInput) {
            assetIdInput.value = errorAssetId;
        }

        const errorAssetButton = document.querySelector(
            '.enquireBtn[data-id="' + errorAssetId + '"]'
        );

        if (errorAssetButton && assetTitle) {
            assetTitle.innerText =
                errorAssetButton.dataset.title || "Asset";
        }

        if (modal) {
            modal.classList.add("active");
            document.body.style.overflow = "hidden";
        }

    @endif

});
</script>
