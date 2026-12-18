document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("dailyAttendanceForm");
    const actionInput = document.getElementById("actionInput");
    const downloadBtn = document.getElementById("downloadBtn");

    if (downloadBtn && form && actionInput) {
        downloadBtn.addEventListener("click", function (e) {
            e.preventDefault();
            actionInput.value = "download";
            form.submit();
            actionInput.value = "";
        });
    }
});