document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("manualUpdatesForm");
    const selectedMonth = document.getElementById("selectedMonth");
    const prevMonthBtn = document.getElementById("prevMonth");
    const nextMonthBtn = document.getElementById("nextMonth");

    if (prevMonthBtn && selectedMonth && form) {
        prevMonthBtn.addEventListener("click", function () {
            const targetMonth = this.getAttribute("data-month");
            if (targetMonth) {
                selectedMonth.value = targetMonth;
                form.submit();
            }
        });
    }

    if (nextMonthBtn && selectedMonth && form) {
        nextMonthBtn.addEventListener("click", function () {
            const targetMonth = this.getAttribute("data-month");
            if (targetMonth) {
                selectedMonth.value = targetMonth;
                form.submit();
            }
        });
    }
});