document.addEventListener("DOMContentLoaded", function () {
    const monthText = document.getElementById("monthText");
    const monthInput = document.getElementById("monthInput");
    const prevMonth = document.getElementById("prevMonth");
    const nextMonth = document.getElementById("nextMonth");
    const filterForm = document.getElementById("strikeFilterForm");

    // Initialize Select2 if available
    if (window.jQuery && jQuery().select2) {
        $('.select2-employee').select2({
            placeholder: "All Employees",
            allowClear: true
        });
    }

    if (!monthInput || !monthText) return;

    // Helper: Parse current YYYY-MM
    function getCurrentDate() {
        const val = monthInput.value;
        if (val) {
            const parts = val.split("-");
            if (parts.length === 2) {
                return new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, 1);
            }
        }
        return new Date(2026, 8, 1); // Defaults to Sep 2026
    }

    let currentDate = getCurrentDate();

    function updateMonth(date, submit = true) {
        const monthNames = ["JAN", "FEB", "MAR", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"];
        const month = monthNames[date.getMonth()];
        const year = date.getFullYear();
        const formattedMonth = `${year}-${String(date.getMonth() + 1).padStart(2, '0')}`;

        monthText.textContent = `${month}-${year}`;
        monthInput.value = formattedMonth;

        if (submit && filterForm) {
            filterForm.submit();
        }
    }

    if (prevMonth) {
        prevMonth.addEventListener("click", function () {
            currentDate.setMonth(currentDate.getMonth() - 1);
            updateMonth(currentDate, true);
        });
    }

    if (nextMonth) {
        nextMonth.addEventListener("click", function () {
            currentDate.setMonth(currentDate.getMonth() + 1);
            updateMonth(currentDate, true);
        });
    }
});