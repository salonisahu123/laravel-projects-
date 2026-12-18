document.addEventListener("DOMContentLoaded", function () {
    const salaryMonth = document.getElementById("salaryMonth");
    const prevMonth = document.getElementById("prevMonth");
    const nextMonth = document.getElementById("nextMonth");
    const salaryRegisterForm = document.getElementById("salaryRegisterForm");
    const downloadFormat = document.getElementById("downloadFormat");
    const btnDownloadPdf = document.getElementById("btnDownloadPdf");
    const btnDownloadExcel = document.getElementById("btnDownloadExcel");
    const btnSaveOptions = document.getElementById("btnSaveOptions");
    const saveToast = document.getElementById("saveToast");

    // Month Navigation
    function changeMonth(delta) {
        if (!salaryMonth) return;
        let currentValue = salaryMonth.value;
        if (!currentValue) {
            let now = new Date();
            currentValue = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, "0")}`;
        }

        let parts = currentValue.split("-");
        let year = parseInt(parts[0], 10);
        let month = parseInt(parts[1], 10) - 1; // 0-indexed

        let d = new Date(year, month + delta, 1);
        let newYear = d.getFullYear();
        let newMonth = String(d.getMonth() + 1).padStart(2, "0");

        salaryMonth.value = `${newYear}-${newMonth}`;
    }

    if (prevMonth) {
        prevMonth.addEventListener("click", function () {
            changeMonth(-1);
        });
    }

    if (nextMonth) {
        nextMonth.addEventListener("click", function () {
            changeMonth(1);
        });
    }

    // Record Type switches logic (Single selection among All, Active, Inactive)
    const allSwitch = document.getElementById("allRecordsSwitch");
    const activeSwitch = document.getElementById("activeRecordsSwitch");
    const inactiveSwitch = document.getElementById("inactiveRecordsSwitch");
    const hiddenRecordType = document.getElementById("hiddenRecordType");

    function setRecordType(type) {
        if (allSwitch) allSwitch.checked = (type === 'all');
        if (activeSwitch) activeSwitch.checked = (type === 'active');
        if (inactiveSwitch) inactiveSwitch.checked = (type === 'inactive');
        if (hiddenRecordType) hiddenRecordType.value = type;
    }

    if (allSwitch) {
        allSwitch.addEventListener("change", function () {
            if (this.checked) setRecordType('all');
            else setRecordType('active');
        });
    }

    if (activeSwitch) {
        activeSwitch.addEventListener("change", function () {
            if (this.checked) setRecordType('active');
            else setRecordType('all');
        });
    }

    if (inactiveSwitch) {
        inactiveSwitch.addEventListener("change", function () {
            if (this.checked) setRecordType('inactive');
            else setRecordType('active');
        });
    }

    // Download handlers
    if (btnDownloadPdf && salaryRegisterForm) {
        btnDownloadPdf.addEventListener("click", function () {
            if (downloadFormat) downloadFormat.value = 'pdf';
            salaryRegisterForm.submit();
        });
    }

    if (btnDownloadExcel && salaryRegisterForm) {
        btnDownloadExcel.addEventListener("click", function () {
            if (downloadFormat) downloadFormat.value = 'excel';
            salaryRegisterForm.submit();
        });
    }

    // Save Options handler (AJAX)
    if (btnSaveOptions && salaryRegisterForm) {
        btnSaveOptions.addEventListener("click", function () {
            btnSaveOptions.disabled = true;
            btnSaveOptions.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Saving...';

            const formData = new FormData(salaryRegisterForm);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });

            const saveUrl = window.SAVE_OPTIONS_URL || '/salary_register/save-options';
            const csrfToken = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(resData => {
                btnSaveOptions.disabled = false;
                btnSaveOptions.innerHTML = '<i class="ri-save-line"></i> Save';

                if (saveToast) {
                    saveToast.style.display = 'flex';
                    setTimeout(() => {
                        saveToast.style.display = 'none';
                    }, 3500);
                }
            })
            .catch(err => {
                console.error("Save options error:", err);
                btnSaveOptions.disabled = false;
                btnSaveOptions.innerHTML = '<i class="ri-save-line"></i> Save';
                alert("Failed to save report options. Please try again.");
            });
        });
    }
});