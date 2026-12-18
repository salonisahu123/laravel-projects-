

document.addEventListener("DOMContentLoaded", function () {

    /*======================================
    Move Footer to the bottom of our content
    ======================================*/
    const footer = document.querySelector('footer') || document.querySelector('.main-footer') || document.querySelector('.footer');
    const targetContainer = document.querySelector('.ht-dashboard');
    if (footer && targetContainer) {
        targetContainer.appendChild(footer);
    }

    const tabs = document.querySelectorAll(".dashboard-tab");
    const pages = document.querySelectorAll(".dashboard-page");
    const links = document.querySelectorAll(".dashboard-tab-link");

    function openPage(targetId) {

        /* remove active */

        tabs.forEach(function (tab) {

            tab.classList.remove("active");

        });

        pages.forEach(function (page) {

            page.classList.remove("active-page");

        });


        /* open page */

        const page = document.getElementById(targetId);

        if (page) {

            page.classList.add("active-page");

        }

        /* active sidebar */

        tabs.forEach(function (tab) {

            if (tab.dataset.target === targetId) {

                tab.classList.add("active");

            }

        });

        /* top scroll */

        window.scrollTo({

            top: 0,

            behavior: "smooth"

        });

    }


    /*======================================
    Sidebar Click
    ======================================*/

    tabs.forEach(function (tab) {

        tab.addEventListener("click", function () {

            openPage(this.dataset.target);

        });

    });


    /*======================================
    Other Buttons
    ======================================*/

    links.forEach(function (btn) {

        btn.addEventListener("click", function () {

            openPage(this.dataset.target);

        });

    });

});
