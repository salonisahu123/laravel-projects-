if (document.getElementById('approachLottie') && typeof lottie !== 'undefined') {
    lottie.loadAnimation({
        container: document.getElementById('approachLottie'),
        renderer: 'svg',
        loop: false,
        autoplay: true,
        path: 'https://cdn.prod.website-files.com/645050d78e5760b7792173fa/653195b33be0526fd5afc199_Comp-strats.json'
    });
}

window.addEventListener("scroll", function(){

    const header = document.querySelector(".site-header");

    if(window.scrollY > 60){

        header.classList.add("header-fixed");

    }else{

        header.classList.remove("header-fixed");

    }

});

const vendorData = [
  {
    cat:"legal",
    title:"Land Due Diligence Expert",
    desc:"Verify title, zoning and overlays before any payment on land.",
    icon:"fa-solid fa-scale-balanced",
    level:"Specialist"
  },
  {
    cat:"legal",
    title:"Legal / Title Advisor",
    desc:"Independent legal view on title, structure and operator contracts.",
    icon:"fa-solid fa-file-contract",
    level:"Senior"
  },
  {
    cat:"planning",
    title:"Hotel Project Consultant",
    desc:"Steer the project from concept to opening, end to end.",
    icon:"fa-solid fa-hotel",
    level:"Senior"
  },
  {
    cat:"planning",
    title:"Feasibility Consultant",
    desc:"Independent demand, competition and viability call before design.",
    icon:"fa-solid fa-chart-line",
    level:"Specialist"
  },
  {
    cat:"planning",
    title:"Brand / Operator Consultant",
    desc:"Owner-side help to evaluate and negotiate brands and operators.",
    icon:"fa-solid fa-handshake",
    level:"Senior"
  },
  {
    cat:"design",
    title:"Hospitality Architect",
    desc:"Translate concept into operationally sound, buildable drawings.",
    icon:"fa-solid fa-drafting-compass",
    level:"Senior"
  },
  {
    cat:"design",
    title:"MEP Consultant",
    desc:"Plan electrical, plumbing, HVAC and services for hotel performance.",
    icon:"fa-solid fa-plug-circle-bolt",
    level:"Technical"
  },
  {
    cat:"approval",
    title:"Approval Consultant",
    desc:"Guide permissions, NOCs and compliance documentation.",
    icon:"fa-solid fa-stamp",
    level:"Specialist"
  },
  {
    cat:"execution",
    title:"Civil Contractor",
    desc:"Reliable project execution with site coordination and timelines.",
    icon:"fa-solid fa-helmet-safety",
    level:"Execution"
  },
  {
    cat:"interior",
    title:"Interior & FF&E Partner",
    desc:"Guest-ready interiors, furniture, fixtures and equipment support.",
    icon:"fa-solid fa-couch",
    level:"Creative"
  }
];

const grid = document.getElementById("categoryGrid");
const tabs = document.querySelectorAll(".cat-tab");

function renderCards(category){
  const filtered = category === "all"
    ? vendorData
    : vendorData.filter(item => item.cat === category);

  grid.innerHTML = filtered.map(item => `
    <div class="category-card">
      <div class="category-icon"><i class="${item.icon}"></i></div>
      <div class="card-plus">+</div>
      <h3>${item.title}</h3>
      <p>${item.desc}</p>
      <div class="card-meta">
        <span>${item.level}</span>
        <span>~25 min</span>
        <span>36 fields</span>
      </div>
    </div>
  `).join("");
}

if (grid && tabs.length > 0) {
    tabs.forEach(tab => {
        tab.addEventListener("click", function () {
            tabs.forEach(t => t.classList.remove("active"));
            this.classList.add("active");
            renderCards(this.dataset.cat);
        });
    });

    renderCards("all");
}

renderCards("all");

let currentStep = 0;

const form = document.getElementById("vendorProfileForm");
const steps = document.querySelectorAll(".form-step");
const stepLines = document.querySelectorAll(".step-line");
const nextBtn = document.getElementById("nextBtn");
const prevBtn = document.getElementById("prevBtn");
const submitBtn = document.getElementById("submitBtn");

function clearErrors() {
    document.querySelectorAll(".text-danger").forEach(error => {
        error.innerText = "";
    });

    hideMessages();
}

function showError(fieldName, message) {
    const errorBox = document.querySelector(".error-" + fieldName);

    if (errorBox) {
        errorBox.innerText = message;
    }
}

function showSuccess(message) {
    hideMessages();

    toastr.success(message, "Success", {
        closeButton: true,
        progressBar: true,
        timeOut: 3000,
        positionClass: "toast-top-right"
    });
}

function showMainError(message) {
    hideMessages();

    toastr.error(message, "Error", {
        closeButton: true,
        progressBar: true,
        timeOut: 4000,
        positionClass: "toast-top-right"
    });
}

function hideMessages() {
    const successBox = document.getElementById("formSuccessMsg");
    const errorBox = document.getElementById("formErrorMsg");

    if (successBox) {
        successBox.style.display = "none";
        successBox.innerText = "";
    }

    if (errorBox) {
        errorBox.style.display = "none";
        errorBox.innerText = "";
    }
}

function showLaravelErrors(errors) {
    clearErrors();

    Object.keys(errors).forEach(fieldName => {
        showError(fieldName, errors[fieldName][0]);
    });
}

function setButtonLoading(button, isLoading, text) {
    if (!button) return;

    if (isLoading) {
        button.dataset.oldText = button.innerText;
        button.innerText = text;
        button.disabled = true;
    } else {
        button.innerText = button.dataset.oldText || button.innerText;
        button.disabled = false;
    }
}

function showStep(index) {
    steps.forEach((step, i) => {
        step.classList.toggle("active", i === index);
    });

    stepLines.forEach((line, i) => {
        line.classList.toggle("active", i <= index);
    });

    if (prevBtn) {
        prevBtn.style.display = index === 0 ? "none" : "inline-block";
    }

    if (nextBtn) {
        nextBtn.style.display = index === steps.length - 1 ? "none" : "inline-block";
    }

    if (submitBtn) {
        submitBtn.style.display = index === steps.length - 1 ? "inline-block" : "none";
    }

    updateChecklist();
}

function isAllowedFile(fileInput, allowedExtensions) {
    if (!fileInput.files.length) return false;

    const fileName = fileInput.files[0].name.toLowerCase();
    return allowedExtensions.some(ext => fileName.endsWith(ext));
}

function validateStepFrontend() {
    clearErrors();

    let isValid = true;

    if (currentStep === 0) {
        const categoryId = document.querySelector('[name="category_id"]');
        const companyName = document.querySelector('[name="company_name"]');
        const stateId = document.querySelector('[name="state_id"]');
        const serviceGeographyId = document.querySelector('[name="service_geography_id"]');
        const hospitalityExperienceId = document.querySelector('[name="hospitality_experience_id"]');

        if (!categoryId.value) {
            showError("category_id", "Please select category.");
            isValid = false;
        }

        if (!companyName.value.trim()) {
            showError("company_name", "Please enter company / firm name.");
            isValid = false;
        }

        if (!stateId.value) {
            showError("state_id", "Please select base state.");
            isValid = false;
        }

        if (!serviceGeographyId.value) {
            showError("service_geography_id", "Please select service geography.");
            isValid = false;
        }

        if (!hospitalityExperienceId.value) {
            showError("hospitality_experience_id", "Please select hospitality experience.");
            isValid = false;
        }
    }

    if (currentStep === 1) {
        const excelFile = document.querySelector('[name="excel_form_file"]');
        const portfolioFile = document.querySelector('[name="portfolio_pdf_file"]');
        const referenceOne = document.querySelector('[name="reference_one"]');
        const referenceTwo = document.querySelector('[name="reference_two"]');
        const referenceThree = document.querySelector('[name="reference_three"]');

        if (!excelFile.files.length) {
            showError("excel_form_file", "Please upload completed Excel form.");
            isValid = false;
        } else if (!isAllowedFile(excelFile, [".xlsx", ".xls", ".csv"])) {
            showError("excel_form_file", "Only xlsx, xls or csv file is allowed.");
            isValid = false;
        }

        if (!portfolioFile.files.length) {
            showError("portfolio_pdf_file", "Please upload portfolio PDF.");
            isValid = false;
        } else if (!isAllowedFile(portfolioFile, [".pdf"])) {
            showError("portfolio_pdf_file", "Only PDF file is allowed.");
            isValid = false;
        }

        if (!referenceOne.value.trim()) {
            showError("reference_one", "Please enter reference 1.");
            isValid = false;
        }

        if (!referenceTwo.value.trim()) {
            showError("reference_two", "Please enter reference 2.");
            isValid = false;
        }

        if (!referenceThree.value.trim()) {
            showError("reference_three", "Please enter reference 3.");
            isValid = false;
        }
    }

    if (currentStep === 2) {
        const ethics = document.querySelector('[name="ethics_declaration"]');

        if (!ethics.checked) {
            showError("ethics_declaration", "Please accept the ethics declaration.");
            isValid = false;
        }
    }

    updateChecklist();

    return isValid;
}

async function postFormData(url, formData) {
    const response = await fetch(url, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
            "Accept": "application/json"
        },
        body: formData
    });

    const result = await response.json();

    if (response.status === 422) {
        showLaravelErrors(result.errors || {});
        showMainError("Please fix the validation errors.");
        return false;
    }

    if (response.status === 401) {
        showMainError(result.message || "Please login first.");
        setTimeout(() => {
            window.location.href = "/login";
        }, 1200);
        return false;
    }

    if (!response.ok || result.status === false) {
        showMainError(result.message || "Something went wrong.");
        return false;
    }

    return result;
}

function getProfileFormData() {
    const data = new FormData();

    data.append("_token", document.querySelector('input[name="_token"]').value);
    data.append("category_id", document.querySelector('[name="category_id"]').value);
    data.append("company_name", document.querySelector('[name="company_name"]').value);
    data.append("state_id", document.querySelector('[name="state_id"]').value);
    data.append("service_geography_id", document.querySelector('[name="service_geography_id"]').value);
    data.append("hospitality_experience_id", document.querySelector('[name="hospitality_experience_id"]').value);
    data.append("hotel_category_id", document.querySelector('[name="hotel_category_id"]').value);
    data.append("project_size_id", document.querySelector('[name="project_size_id"]').value);
    data.append("luxury_level_id", document.querySelector('[name="luxury_level_id"]').value);

    return data;
}

function getDocumentsFormData() {
    const data = new FormData();

    data.append("_token", document.querySelector('input[name="_token"]').value);
    data.append("excel_form_file", document.querySelector('[name="excel_form_file"]').files[0]);
    data.append("portfolio_pdf_file", document.querySelector('[name="portfolio_pdf_file"]').files[0]);
    data.append("website_url", document.querySelector('[name="website_url"]').value);
    data.append("linkedin_url", document.querySelector('[name="linkedin_url"]').value);
    data.append("reference_one", document.querySelector('[name="reference_one"]').value);
    data.append("reference_two", document.querySelector('[name="reference_two"]').value);
    data.append("reference_three", document.querySelector('[name="reference_three"]').value);

    return data;
}

function getSubmitFormData() {
    const data = new FormData();

    data.append("_token", document.querySelector('input[name="_token"]').value);

    if (document.querySelector('[name="ethics_declaration"]').checked) {
        data.append("ethics_declaration", "1");
    }

    return data;
}

function setChecklistText(elementId, isDone) {
    const element = document.getElementById(elementId);

    if (!element) return;

    element.innerText = isDone ? "Complete" : "Missing";
    element.classList.toggle("check-complete", isDone);
    element.classList.toggle("check-missing", !isDone);
}

function updateChecklist() {
    const category = document.querySelector('[name="category_id"]');
    const excel = document.querySelector('[name="excel_form_file"]');
    const portfolio = document.querySelector('[name="portfolio_pdf_file"]');
    const refOne = document.querySelector('[name="reference_one"]');
    const refTwo = document.querySelector('[name="reference_two"]');
    const refThree = document.querySelector('[name="reference_three"]');
    const ethics = document.querySelector('[name="ethics_declaration"]');

    setChecklistText("checkCategory", category && category.value);
    setChecklistText("checkExcel", excel && excel.files.length && isAllowedFile(excel, [".xlsx", ".xls", ".csv"]));
    setChecklistText("checkPortfolio", portfolio && portfolio.files.length && isAllowedFile(portfolio, [".pdf"]));
    setChecklistText(
        "checkReferences",
        refOne && refOne.value.trim() &&
        refTwo && refTwo.value.trim() &&
        refThree && refThree.value.trim()
    );
    setChecklistText("checkEthics", ethics && ethics.checked);
}

if (nextBtn) {
    nextBtn.addEventListener("click", async function () {
        if (!validateStepFrontend()) return;

        if (currentStep === 0) {
            setButtonLoading(nextBtn, true, "SAVING...");

            const result = await postFormData(
                form.dataset.profileUrl,
                getProfileFormData()
            );

            setButtonLoading(nextBtn, false);

            if (!result) return;

            showSuccess("Profile details saved successfully. Please upload your documents.");
        }

        if (currentStep === 1) {
            setButtonLoading(nextBtn, true, "UPLOADING...");

            const result = await postFormData(
                form.dataset.documentsUrl,
                getDocumentsFormData()
            );

            setButtonLoading(nextBtn, false);

            if (!result) return;

            showSuccess("Documents saved successfully. Please review and submit your profile.");
        }

        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
            window.scrollTo({ top: form.offsetTop - 120, behavior: "smooth" });
        }
    });
}

if (prevBtn) {
    prevBtn.addEventListener("click", function () {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
            hideMessages();
        }
    });
}

stepLines.forEach((line, index) => {
    line.addEventListener("click", function () {
        if (index <= currentStep) {
            currentStep = index;
            showStep(currentStep);
            hideMessages();
        }
    });
});

if (form) {
    ["change", "keyup"].forEach(eventName => {
        form.addEventListener(eventName, function () {
            updateChecklist();
        });
    });

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        if (!validateStepFrontend()) return;

        setButtonLoading(submitBtn, true, "SUBMITTING...");

        const result = await postFormData(
            form.dataset.submitUrl,
            getSubmitFormData()
        );

        setButtonLoading(submitBtn, false);

        if (!result) return;

        showSuccess(result.message || "Vendor onboarding submitted successfully.");
        updateChecklist();

        setTimeout(() => {
       window.location.href = "/vendor-registration";
        }, 3000);
    });
}

showStep(currentStep);




// 


/*=========================================
        PREMIUM VERIFICATION TIMELINE
=========================================*/

document.addEventListener("DOMContentLoaded", function () {

    const section = document.querySelector(".verify-process-section");
    const items = document.querySelectorAll(".timeline-item");
    const progress = document.querySelector(".timeline-progress");
    const cards = document.querySelectorAll(".timeline-card");

    /*=====================================
            Scroll Reveal
    =====================================*/

    const reveal = new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

            if (entry.isIntersecting) {

                entry.target.classList.add("show");

            }

        });

    }, {
        threshold: .20
    });

    items.forEach((item) => reveal.observe(item));


    /*=====================================
            Progress Line
    =====================================*/

    function updateTimeline() {

        const rect = section.getBoundingClientRect();

        const windowHeight = window.innerHeight;

        const total = rect.height;

        let value = ((windowHeight - rect.top) / total) * 100;

        value = Math.max(0, Math.min(100, value));

        progress.style.height = value + "%";

    }

    window.addEventListener("scroll", updateTimeline);

    updateTimeline();


    /*=====================================
            Active Step
    =====================================*/

    function activateCards() {

        items.forEach((item) => {

            const top = item.getBoundingClientRect().top;

            if (top < window.innerHeight * 0.70) {

                item.classList.add("active-step");

            }

        });

    }

    window.addEventListener("scroll", activateCards);

    activateCards();



    /*=====================================
            3D Mouse Effect
    =====================================*/

    cards.forEach((card) => {

        card.addEventListener("mousemove", (e) => {

            const rect = card.getBoundingClientRect();

            const x = e.clientX - rect.left;

            const y = e.clientY - rect.top;

            const rotateY = (x - rect.width / 2) / 18;

            const rotateX = -(y - rect.height / 2) / 18;

            card.style.transform =
                `perspective(1000px)
                 rotateX(${rotateX}deg)
                 rotateY(${rotateY}deg)
                 translateY(-8px)
                 scale(1.02)`;

        });

        card.addEventListener("mouseleave", () => {

            card.style.transform =
                "perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px) scale(1)";

        });

    });


    /*=====================================
            Number Pulse
    =====================================*/

    items.forEach((item) => {

        item.addEventListener("mouseenter", () => {

            const circle = item.querySelector(".timeline-number");

            circle.animate([

                {
                    transform: "scale(1)"
                },

                {
                    transform: "scale(1.18)"
                },

                {
                    transform: "scale(1)"
                }

            ], {

                duration: 700,

                easing: "ease-out"

            });

        });

    });



    /*=====================================
            Floating Background
    =====================================*/

    document.addEventListener("mousemove", function (e) {

        const circles = document.querySelectorAll(".verify-bg-circle");

        const x = e.clientX / window.innerWidth;

        const y = e.clientY / window.innerHeight;

        circles.forEach((circle, index) => {

            const speed = (index + 1) * 15;

            circle.style.transform =
                `translate(${x * speed}px, ${y * speed}px)`;

        });

    });



    /*=====================================
            Card Glow
    =====================================*/

    cards.forEach((card) => {

        card.addEventListener("mousemove", function (e) {

            const rect = card.getBoundingClientRect();

            const x = e.clientX - rect.left;

            const y = e.clientY - rect.top;

            card.style.background =

                `radial-gradient(circle at ${x}px ${y}px,

                rgba(255,255,255,.96),

                rgba(250,247,239,.82),

                rgba(255,255,255,.68))`;

        });

        card.addEventListener("mouseleave", function () {

            card.style.background =
                "rgba(255,255,255,.72)";

        });

    });



    /*=====================================
            Number Bounce
    =====================================*/

    const numbers = document.querySelectorAll(".timeline-number");

    numbers.forEach((num) => {

        setInterval(() => {

            num.animate([

                {
                    transform: "translateY(0px)"
                },

                {
                    transform: "translateY(-5px)"
                },

                {
                    transform: "translateY(0px)"
                }

            ], {

                duration: 1800,

                easing: "ease-in-out"

            });

        }, 2500);

    });



    /*=====================================
            Parallax Heading
    =====================================*/

    const heading = document.querySelector(".verify-heading");

    window.addEventListener("scroll", () => {

        const scrolled = window.scrollY;

        heading.style.transform =
            `translateY(${scrolled * 0.08}px)`;

    });

});