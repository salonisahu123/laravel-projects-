document.addEventListener("DOMContentLoaded", function () {
    const salaryMonth = document.getElementById("salaryMonth");
    const prevMonth = document.getElementById("prevMonth");
    const nextMonth = document.getElementById("nextMonth");
    const salarySlipForm = document.getElementById("salarySlipForm");
    const btnDownloadPdf = document.getElementById("btnDownloadPdf");
    const btnSendEmail = document.getElementById("btnSendEmail");
    const btnSaveOptions = document.getElementById("btnSaveOptions");
    const saveToast = document.getElementById("saveToast");
    const toastMsg = document.getElementById("toastMsg");

    function showToast(message, isSuccess = true) {
        if (!saveToast) return;
        if (toastMsg) toastMsg.innerText = message;
        saveToast.style.background = isSuccess ? '#10b981' : '#ef4444';
        saveToast.style.display = 'flex';
        setTimeout(() => {
            saveToast.style.display = 'none';
        }, 3500);
    }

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
        let month = parseInt(parts[1], 10) - 1;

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

    // Download PDF handler
    if (btnDownloadPdf && salarySlipForm) {
        btnDownloadPdf.addEventListener("click", function () {
            salarySlipForm.submit();
        });
    }

    // E-Mail Action handler
    if (btnSendEmail && salarySlipForm) {
        btnSendEmail.addEventListener("click", function () {
            const currentMonth = salaryMonth ? salaryMonth.value : 'selected month';
            if (!confirm(`Are you sure you want to email salary slips for ${currentMonth} to all eligible employees?`)) {
                return;
            }

            btnSendEmail.disabled = true;
            btnSendEmail.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Sending...';

            const emailUrl = window.SEND_EMAIL_URL || '/salary_slip/email';
            const csrfToken = window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(emailUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    month: salaryMonth ? salaryMonth.value : '',
                    record_type: hiddenRecordType ? hiddenRecordType.value : 'active'
                })
            })
            .then(res => res.json())
            .then(data => {
                btnSendEmail.disabled = false;
                btnSendEmail.innerHTML = '<i class="ri-mail-line"></i> E-Mail';
                showToast(data.message || 'Salary slips queued for email delivery!');
            })
            .catch(err => {
                console.error("Email error:", err);
                btnSendEmail.disabled = false;
                btnSendEmail.innerHTML = '<i class="ri-mail-line"></i> E-Mail';
                alert("Failed to send salary slips. Please check mail settings.");
            });
        });
    }

    // Save Options handler (AJAX)
    if (btnSaveOptions && salarySlipForm) {
        btnSaveOptions.addEventListener("click", function () {
            btnSaveOptions.disabled = true;
            btnSaveOptions.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Saving...';

            const formData = new FormData(salarySlipForm);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });

            const saveUrl = window.SAVE_OPTIONS_URL || '/salary_slip/save-options';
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
                showToast('Salary slip options saved successfully!');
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