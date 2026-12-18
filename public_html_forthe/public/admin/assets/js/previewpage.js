

document.addEventListener("DOMContentLoaded", function () {

    /*==============================
      TAB SWITCH
    ==============================*/

    const tabs = document.querySelectorAll(".visibility-tab");
    const pages = document.querySelectorAll(".visibility-tab-content");

    tabs.forEach((tab) => {

        tab.addEventListener("click", function () {

            const target = this.getAttribute("data-tab");

            /* Remove Active */

            tabs.forEach((btn) => {

                btn.classList.remove("active");

            });

            pages.forEach((page) => {

                page.classList.remove("active");

            });

            /* Add Active */

            this.classList.add("active");

            document
                .getElementById(target)
                .classList.add("active");

        });

    });




    /*==============================
      BUTTON RIPPLE EFFECT
    ==============================*/

    document.querySelectorAll("button").forEach(function (button) {

        button.addEventListener("mouseenter", function () {

            button.style.transition = ".25s";

        });

    });









    /*==============================
      EDIT PRIVACY & ADJUST SHARE BUTTONS
    ==============================*/

    function openPrivacyTab() {
        const sharingTab = document.querySelector('.dashboard-tab[data-target="sharingPage"]');
        if (sharingTab) {
            sharingTab.click();
        } else {
            const sharingPage = document.getElementById('sharingPage');
            if (sharingPage) {
                document.querySelectorAll('.dashboard-page').forEach(p => p.classList.remove('active-page'));
                sharingPage.classList.add('active-page');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    }

    const editBtn = document.querySelector(".visibility-edit-btn");
    if (editBtn) {
        editBtn.addEventListener("click", function (e) {
            e.preventDefault();
            openPrivacyTab();
        });
    }

    const adjustBtn = document.querySelector(".adjust-share-btn");
    if (adjustBtn) {
        adjustBtn.addEventListener("click", function (e) {
            e.preventDefault();
            openPrivacyTab();
        });
    }
});
