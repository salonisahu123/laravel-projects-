document.addEventListener("DOMContentLoaded", function () {
    const radios = document.querySelectorAll('input[name="revision_mode"]');
    const downloadBtn = document.getElementById("downloadBtn");
    const emailBtn = document.getElementById("emailBtn");
    const exportFormat = document.getElementById("exportFormat");
    const exportType = document.getElementById("exportType");
    const ctcForm = document.getElementById("ctcForm");
    const toast = document.getElementById("ctcToast");
    const toastMsg = document.getElementById("toastMsg");
    const toastIcon = document.getElementById("toastIcon");

    // Toast helper
    function showToast(message, isSuccess = true) {
        if (!toast) return;
        if (toastMsg) toastMsg.innerText = message;
        toast.style.background = isSuccess ? '#10b981' : '#ef4444';
        if (toastIcon) {
            toastIcon.className = isSuccess ? 'ri-checkbox-circle-fill' : 'ri-error-warning-fill';
        }
        toast.style.display = 'flex';
        setTimeout(() => {
            toast.style.display = 'none';
        }, 4000);
    }

    // Radio selection toggle
    radios.forEach(radio => {
        radio.addEventListener("change", function () {
            radios.forEach(r => {
                const parent = r.closest(".radio-row");
                if (parent) parent.classList.remove("active");
            });

            const currentParent = this.closest(".radio-row");
            if (currentParent) currentParent.classList.add("active");
        });
    });

    // Download Button
    if (downloadBtn && ctcForm && exportFormat && exportType) {
        downloadBtn.addEventListener("click", function () {
            exportType.value = exportFormat.value;

            const oldHtml = downloadBtn.innerHTML;
            downloadBtn.disabled = true;
            downloadBtn.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Downloading...';

            ctcForm.submit();

            setTimeout(function () {
                downloadBtn.disabled = false;
                downloadBtn.innerHTML = oldHtml;
            }, 2500);
        });
    }

    // E-Mail Button
    if (emailBtn && ctcForm) {
        emailBtn.addEventListener("click", function () {
            const empSearch = document.getElementById("employeeSearch") ? document.getElementById("employeeSearch").value : '';
            const confirmMsg = empSearch
                ? `Send Cost to Company statement by email to matching employee(s)?`
                : `Send Cost to Company statement by email to all filtered employees?`;

            if (!confirm(confirmMsg)) {
                return;
            }

            const oldHtml = emailBtn.innerHTML;
            emailBtn.disabled = true;
            emailBtn.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Sending...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]') 
                ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                : '';

            const formData = new FormData(ctcForm);

            fetch(window.CTC_EMAIL_URL || '/cost_to_company/email', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                emailBtn.disabled = false;
                emailBtn.innerHTML = oldHtml;

                if (data.status) {
                    showToast(data.message || 'Cost to Company statements sent successfully!', true);
                } else {
                    showToast(data.message || 'Failed to send emails.', false);
                }
            })
            .catch(err => {
                console.error(err);
                emailBtn.disabled = false;
                emailBtn.innerHTML = oldHtml;
                showToast('An error occurred while sending email statements.', false);
            });
        });
    }
});