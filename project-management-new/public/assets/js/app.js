// ===== SIDEBAR TOGGLE =====
if (typeof window.toggleSidebar !== 'function') {
    window.toggleSidebar = function() {
        const sidebar = document.getElementById("sidebar");
        if (!sidebar) return;
        sidebar.classList.toggle("closed");
        try {
            localStorage.setItem("pm_sidebar_closed", sidebar.classList.contains("closed") ? "1" : "0");
        } catch (e) {}
    };
}


// ===== ACTIVE MENU (ONLY MAIN ITEMS) =====
const menuItems = document.querySelectorAll(".menu > li");

menuItems.forEach(item => {
    item.addEventListener("click", function (e) {

        // ❌ submenu click ignore
        if (e.target.closest(".submenu")) return;

        // sabse active remove
        menuItems.forEach(i => i.classList.remove("active"));

        // current active
        this.classList.add("active");
    });
});


// ===== DROPDOWN (OPEN + CLOSE PERFECT) =====
const dropdowns = document.querySelectorAll(".dropdown");

dropdowns.forEach(drop => {
    const toggle = drop.querySelector(".dropdown-toggle");

    toggle.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();

        // 👉 sirf ek dropdown open rahe
        dropdowns.forEach(d => {
            if (d !== drop) d.classList.remove("open");
        });

        // toggle current
        drop.classList.toggle("open");
    });
});


// ===== CLICK OUTSIDE → CLOSE ALL DROPDOWN =====
document.addEventListener("click", function (e) {
    dropdowns.forEach(drop => {
        if (!drop.contains(e.target)) {
            drop.classList.remove("open");
        }
    });
});


// ===== SUBMENU CLICK (NO ACTIVE CHANGE) =====
document.querySelectorAll(".submenu li").forEach(item => {
    item.addEventListener("click", function (e) {
        e.stopPropagation();
    });
});

function toggleProfileDropdown() {
    const dropdown = document.getElementById("profileDropdown");
    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function (e) {
    const wrapper = document.querySelector(".profile-dropdown-wrapper");
    const dropdown = document.getElementById("profileDropdown");

    if (!wrapper.contains(e.target)) {
        dropdown.style.display = "none";
    }
});

document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
    tab.addEventListener('click', function () {
        document.querySelectorAll('.tab-pane').forEach(pane => {
            pane.classList.remove('show', 'active');
        });

        let target = this.getAttribute('data-bs-target');
        document.querySelector(target).classList.add('show', 'active');
    });
});

   // ==========================================
    // 🖼️ Image Preview on File Select
    // ==========================================
 $('#imageInput').on('change', function () {

    const file = this.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function (e) {
            $('#imagePreview')
                .attr('src', e.target.result)
                .show();

            // 🔥 Hide old image
            $('#currentImage').hide();
        };

        reader.readAsDataURL(file);

    } else {
        $('#imagePreview').hide();
        $('#currentImage').show();
    }
});


