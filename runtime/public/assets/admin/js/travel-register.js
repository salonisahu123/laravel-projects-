document.addEventListener("DOMContentLoaded", function () {
    const filterForm = document.getElementById("travelFilterForm");
    const actionInput = document.getElementById("actionInput");
    const exportExcelBtn = document.getElementById("exportExcelBtn");
    const exportPdfBtn = document.getElementById("exportPdfBtn");
    const readHelpBtn = document.getElementById("readHelpBtn");
    const helpModal = document.getElementById("travelHelpModal");

    if (exportExcelBtn && filterForm && actionInput) {
        exportExcelBtn.addEventListener("click", function (e) {
            e.preventDefault();
            actionInput.value = "export_excel";
            filterForm.submit();
            actionInput.value = "";
        });
    }

    if (exportPdfBtn) {
        exportPdfBtn.addEventListener("click", function (e) {
            e.preventDefault();
            window.print();
        });
    }

    // Read Help modal
    if (readHelpBtn && helpModal) {
        readHelpBtn.addEventListener("click", function (e) {
            e.preventDefault();
            if (window.bootstrap && bootstrap.Modal) {
                const modal = new bootstrap.Modal(helpModal);
                modal.show();
            } else {
                $(helpModal).modal('show');
            }
        });
    }
});
