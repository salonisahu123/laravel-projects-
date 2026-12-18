@extends('admin.layouts.app')

@section('title', 'Edit Property')

@push('css')
<link rel="stylesheet"
      href="{{ asset('admin/assets/css/property-listing-steps.css') }}?v={{ time() }}">

<style>

select.locked-field,
select[disabled],
input[readonly],
.backend-property-form-wrapper select.locked-field,
.backend-property-form-wrapper select[disabled],
.backend-property-form-wrapper input[readonly] {
    background-color: #f3f0e9 !important;
    color: #625b50 !important;
    cursor: not-allowed !important;
    pointer-events: none !important;
}
    
/* Property image upload */
.core-field input[type="file"] {
    width: 100%;
    min-height: 52px;
    padding: 10px 14px;
    border: 1px solid #ded9cc;
    border-radius: 10px;
    background: #fffdf8;
    font-size: 14px;
    color: #2d2d2d;
    cursor: pointer;
}

.core-field input[type="file"]::file-selector-button {
    border: 0;
    border-radius: 7px;
    padding: 9px 14px;
    margin-right: 12px;
    background: #1a3d26;
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.core-field input[type="file"]::file-selector-button:hover {
    background: #12301d;
}

.core-field input[type="file"]:focus {
    outline: none;
    border-color: #1a3d26;
    box-shadow: 0 0 0 3px rgba(26, 61, 38, 0.12);
}

/* Existing image preview */
.core-field img {
    display: block;
    width: 120px !important;
    height: 80px !important;
    margin-top: 10px;
    object-fit: cover;
    border-radius: 10px !important;
    border: 1px solid #ded9cc !important;
} 

</style>
      
@endpush

@section('content')

@include('admin.partials.breadcrumb', [
    'title' => 'Edit Property',
    'breadcrumb' => [
        [
            'name' => 'Dashboard',
            'url' => route('dashboard')
        ],
        [
            'name' => 'Property Listings',
            'url' => route(
                'hotel-property.property-listings.index'
            )
        ],
        [
            'name' => 'Edit Property'
        ]
    ]
])

<div class="content-wrapper">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex
                    justify-content-between align-items-center">

            <h4 class="mb-0">
                Edit Property
            </h4>

            <a href="{{ route(
                    'hotel-property.property-listings.index'
                ) }}"
               class="btn btn-sm btn-light border">

                Back

            </a>

        </div>

        <div class="card-body p-0">

            <div class="backend-property-form-wrapper">

                @include(
                    'admin.hotel-property.property-listings.partials.list-opportunity.index',
                    [
                        'propertyListing' => $propertyListing
                    ]
                )

            </div>

        </div>

    </div>

</div>

@endsection


<script>
   
document.addEventListener("DOMContentLoaded", function () {

    const tabs = document.querySelectorAll(".hospitality-tab");
    const contents = document.querySelectorAll(".tab-content");

    tabs.forEach(tab => {

        tab.addEventListener("click", function () {

            const target = this.getAttribute("data-tab");

            /* Remove Active Class */

            tabs.forEach(btn => btn.classList.remove("active"));

            contents.forEach(content => {
                content.classList.remove("active");
            });

            /* Active Tab */

            this.classList.add("active");

            /* Active Content */

            const activeContent = document.getElementById(target);

            if (activeContent) {
                activeContent.classList.add("active");

                /* Smooth Scroll */

                activeContent.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            }

        });

    });

}); 
    
    
    
    /*==================================================
LIST OPPORTUNITY - STEP 1
==================================================*/

document.addEventListener("DOMContentLoaded", function () {

    // ==========================
    // Elements
    // ==========================

    const cards = document.querySelectorAll(".listing-card");

    const nextBtn = document.getElementById("listingNextBtn");

    const grid = document.querySelector(".listing-grid");

    const header = document.querySelector(".listing-header");

    const footer = document.querySelector(".listing-footer");

    const stepTwo = document.getElementById("listingStepTwo");

    let selectedType = "";
    
    nextBtn.disabled = true;
    nextBtn.classList.add("disabled");
    
    const selectedCategoryId =
        document.getElementById("selectedPropertyCategoryId")?.value || "";
    
    const activeCard = Array.from(cards).find(function (card) {
        return String(card.dataset.categoryId) === String(selectedCategoryId);
    });
    
    if (activeCard) {
        selectedType =
    activeCard.dataset.value ||
    activeCard.dataset.categoryId ||
    "";
    
        activeCard.classList.add("active");
    
        nextBtn.disabled = false;
        nextBtn.classList.remove("disabled");
    }

    // ==========================================
    // Card Click
    // ==========================================

    cards.forEach(function(card){

        card.addEventListener("click", function(){

            // Remove Previous Selection

            cards.forEach(function(item){

                item.classList.remove("active");

            });

            // Add Active

            this.classList.add("active");

            // Save Selected Value

            selectedType =
    this.dataset.value ||
    this.dataset.categoryId ||
    "";
            
            document.getElementById("selectedPropertyCategoryId").value =
            this.dataset.categoryId;

            // Enable Button

            nextBtn.disabled = false;

            nextBtn.classList.remove("disabled");

        });

    });

    // ==========================================
    // Continue
    // ==========================================

    nextBtn.addEventListener("click", function(){

    if (selectedType === "") {

        alert("Please select an option.");
        return;
    }

    @if(!auth()->check())

        sessionStorage.setItem(
            "propertyListingReturn",
            "1"
        );

        window.location.href =
            "{{ route('login', ['redirect' => route('frontend.property.marketplace')]) }}";

        return;

    @endif

    header.style.display = "none";
    grid.style.display = "none";
    footer.style.display = "none";

    stepTwo.style.display = "block";
    stepTwo.style.animation = "fadeUp .45s ease";
    stepTwo.setAttribute("data-selected", selectedType);

    document.getElementById("list-opportunity")
        .scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
});

});



// 

/*=========================================================
STEP 2 - ROLE SELECTION
=========================================================*/

document.addEventListener("DOMContentLoaded", function () {

    const roleCards = document.querySelectorAll(".role-card");

    const roleBackBtn = document.getElementById("roleBackBtn");

    const roleNextBtn = document.getElementById("roleNextBtn");

    const listingHeader = document.querySelector(".listing-header");

    const listingGrid = document.querySelector(".listing-grid");

    const listingFooter = document.querySelector(".listing-footer");

    const listingStepTwo = document.getElementById("listingStepTwo");

    let selectedRole =
    document.getElementById("selectedListingRole")?.value || "";

    //==========================
    // Disable Continue Initially
    //==========================
    
    if (!roleBackBtn || !roleNextBtn) {
    return; 
    }

    roleNextBtn.disabled = true;

    roleNextBtn.classList.add("disabled");

    //==========================
    // Select Role
    //==========================

     roleCards.forEach(function (card) {

    card.style.cursor = "default";

    card.addEventListener("click", function (e) {
        e.preventDefault();
        return;
    });

});
        
        if (selectedRole !== "") {
        roleNextBtn.disabled = false;
        roleNextBtn.classList.remove("disabled");
    }

    //==========================
    // Back Button
    //==========================

    roleBackBtn.addEventListener("click",function(){

        listingStepTwo.style.display="none";

        listingHeader.style.display="block";

        listingGrid.style.display="grid";

        listingFooter.style.display="flex";

        document.getElementById("list-opportunity").scrollIntoView({

            behavior:"smooth",

            block:"start"

        });

    });

    //==========================
    // Continue
    //==========================

    roleNextBtn.addEventListener("click",function(){

        if(selectedRole==""){

            alert("Please select your role.");

            return;

        }

        // Store selected values if needed later

        sessionStorage.setItem(
            "listingRole",
            selectedRole
        );

        sessionStorage.setItem(
            "listingType",
            listingStepTwo.getAttribute("data-selected")
        );

        // Step 2 Hide

        listingStepTwo.style.display="none";

        // Step 3 Show

        if(document.getElementById("listingStepThree")){

            document.getElementById("listingStepThree").style.display="block";

            document.getElementById("listingStepThree").style.animation="fadeUp .45s ease";

            document.getElementById("listingStepThree").scrollIntoView({

                behavior:"smooth",

                block:"start"

            });

        }else{

            alert("Step 3 Coming Next.");

        }

    });

});



// 

/*=========================================================
STEP 3 : CORE DETAILS
=========================================================*/

document.addEventListener("DOMContentLoaded", function () {

    const stepTwo = document.getElementById("listingStepTwo");
    const stepThree = document.getElementById("listingStepThree");

    const coreBackBtn = document.getElementById("coreBackBtn");
    const coreNextBtn = document.getElementById("coreNextBtn");

    const listingTitle = document.getElementById("listingTypeName");

    /*-----------------------------------------
    Dynamic Listing Name
    -----------------------------------------*/

    const listingNames = {

        "hotel-sale":"Hotel / Resort for Sale",

        "hotel-lease":"Hotel / Resort for Lease",

        "land":"Land for Hospitality Development",

        "operator":"Seeking Operator / Brand",

        "investor":"Seeking Investor / Partner",

        "jv":"JV / Collaboration",

        "asset-sale":"Hospitality Asset for Sale",

        "asset-lease":"Hospitality Asset for Lease",

        "liquidation":"Entire Hotel / Resort Liquidation",

        "other":"Other Hospitality Opportunity"

    };

    const selectedType = sessionStorage.getItem("listingType");

    if(selectedType && listingNames[selectedType]){

        listingTitle.innerHTML = listingNames[selectedType];

    }

    /*-----------------------------------------
    BACK
    -----------------------------------------*/

    coreBackBtn.addEventListener("click",function(){

        stepThree.style.display="none";

        stepTwo.style.display="block";

        stepTwo.style.animation="fadeUp .35s ease";

        document.getElementById("list-opportunity").scrollIntoView({

            behavior:"smooth",

            block:"start"

        });

    });

    /*-----------------------------------------
    CONTINUE
    -----------------------------------------*/

    coreNextBtn.addEventListener("click",function(){

        const requiredFields = stepThree.querySelectorAll(
    ".core-field:not(.optional) input, .core-field:not(.optional) select"
);

        let valid=true;

    requiredFields.forEach(function (field) {

    const fieldWrapper = field.closest(".core-field");

    if (!fieldWrapper) {
        return;
    }

    if (fieldWrapper.classList.contains("optional")) {
        return;
    }

    const errorElement =
        fieldWrapper.querySelector(".step-validation-error");

     if (field.value.trim() === "") {
    
        field.style.borderColor = "#dc3545";
    
        const label = fieldWrapper.querySelector("label");
    
        const fieldName = label
            ? label.textContent.replace("(optional)", "").trim()
            : "This field";
    
        if (errorElement) {
            errorElement.textContent =
                fieldName + " is required.";
        }
    
        valid = false;
    } else {

        field.style.borderColor = "#d8cfbf";

        if (errorElement) {
            errorElement.textContent = "";
        }
    }

});

        if(!valid){

            // alert("Please fill all required fields.");

            return;

        }

        /* Save Step 3 */

      


        /* STEP 4 */

        stepThree.style.display="none";

        if(document.getElementById("listingStepFour")){

            document.getElementById("listingStepFour").style.display="block";

            document.getElementById("listingStepFour").style.animation="fadeUp .35s ease";

            document.getElementById("listingStepFour").scrollIntoView({

                behavior:"smooth",

                block:"start"

            });

        }else{

            alert("Step 4 Coming Next.");

        }

    });
    

});



// 
/*=========================================================
STEP 4 : CONTACT & PERMISSIONS
=========================================================*/

document.addEventListener("DOMContentLoaded", function () {

    const stepThree = document.getElementById("listingStepThree");
    const stepFour = document.getElementById("listingStepFour");

    const contactBackBtn = document.getElementById("contactBackBtn");
    const contactForm = document.getElementById("propertyListingForm");

    if (!stepFour || !contactForm) {
        return;
    }

    if (contactBackBtn) {
        contactBackBtn.addEventListener("click", function () {

            stepFour.style.display = "none";
            stepThree.style.display = "block";
            stepThree.style.animation = "fadeUp .4s ease";

            document.getElementById("list-opportunity")
                .scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
        });
    }

    contactForm.addEventListener("submit", function (e) {

    let valid = true;

    const requiredFields = stepFour.querySelectorAll(
        ".contact-field:not(.optional) input, .contact-field:not(.optional) select, .contact-field:not(.optional) textarea"
    );

    requiredFields.forEach(function (field) {

        const fieldWrapper = field.closest(".contact-field");
        const errorElement =
            fieldWrapper.querySelector(".step-four-validation-error");

        const label = fieldWrapper.querySelector("label");

        const fieldName = label
            ? label.textContent.replace("(optional)", "").trim()
            : "This field";

        if (field.value.trim() === "") {

            field.style.borderColor = "#dc3545";

            if (errorElement) {
                errorElement.textContent =
                    fieldName + " is required.";
            }

            valid = false;

        } else {

            field.style.borderColor = "#d8cfbf";

            if (errorElement) {
                errorElement.textContent = "";
            }
        }
    });

    if (!valid) {
        e.preventDefault();
        return;
    }

    const submitBtn =
        document.getElementById("submitListingBtn");

    submitBtn.disabled = true;

    submitBtn.innerHTML =
        '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
});


});

////////////////////////////////////////////////////
document.addEventListener("DOMContentLoaded", function () {

    const stateSelect = document.getElementById("state_id");
    const districtSelect = document.getElementById("district_id");

    if (!stateSelect || !districtSelect) {
        return;
    }

    const districtUrl =
        "{{ route('frontend.property.districts', ['state' => '__STATE__']) }}";

    function loadDistricts(stateId, selectedDistrictId = "") {

        districtSelect.innerHTML =
            '<option value="">Loading districts...</option>';

        districtSelect.disabled = true;

        if (!stateId) {
            districtSelect.innerHTML =
                '<option value="">Select District</option>';

            districtSelect.disabled = false;
            return;
        }

        fetch(districtUrl.replace("__STATE__", stateId), {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(function (response) {

            if (!response.ok) {
                throw new Error("District request failed.");
            }

            return response.json();
        })
        .then(function (response) {

            districtSelect.innerHTML =
                '<option value="">Select District</option>';

            response.districts.forEach(function (district) {

                const option = document.createElement("option");

                option.value = district.id;
                option.textContent = district.name;

                if (
                    String(selectedDistrictId) ===
                    String(district.id)
                ) {
                    option.selected = true;
                }

                districtSelect.appendChild(option);
            });

            districtSelect.disabled = false;
        })
        .catch(function () {

            districtSelect.innerHTML =
                '<option value="">Unable to load districts</option>';

            districtSelect.disabled = false;
        });
    }

    stateSelect.addEventListener("change", function () {
        loadDistricts(this.value);
    });

    const oldDistrictId =
        districtSelect.dataset.oldValue || "";

    if (stateSelect.value) {
        loadDistricts(stateSelect.value, oldDistrictId);
    }

});

////////////////////////////////////////////
@if(auth()->check())

document.addEventListener("DOMContentLoaded", function () {

    if (sessionStorage.getItem("propertyListingReturn") !== "1") {
        return;
    }

    sessionStorage.removeItem("propertyListingReturn");

    const listTab = document.querySelector(
        '.hospitality-tab[data-tab="list-opportunity"]'
    );

    if (listTab) {
        listTab.click();
    }
});

@endif
</script>