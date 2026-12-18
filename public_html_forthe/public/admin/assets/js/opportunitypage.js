document.addEventListener("DOMContentLoaded", function () {
    const listSection = document.getElementById("opportunitiesListSection");
    const fitReportSection = document.getElementById("fitReportSection");
    const fitReportBtns = document.querySelectorAll(".fit-report-btn");
    const backBtn = document.getElementById("backBtn");

    function openFitReport() {
        if (listSection) {
            listSection.style.display = "none";
        }
        if (fitReportSection) {
            fitReportSection.style.display = "block";
            fitReportSection.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    }

    function closeFitReport() {
        if (fitReportSection) {
            fitReportSection.style.display = "none";
        }
        if (listSection) {
            listSection.style.display = "block";
            listSection.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    }

    fitReportBtns.forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            openFitReport();
        });
    });

    if (backBtn) {
        backBtn.addEventListener("click", function (e) {
            e.preventDefault();
            closeFitReport();
        });
    }

    // Also support any element with .back-btn
    document.querySelectorAll(".back-btn").forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            closeFitReport();
        });
    });
});
