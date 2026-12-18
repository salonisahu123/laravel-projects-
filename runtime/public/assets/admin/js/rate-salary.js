document.addEventListener('DOMContentLoaded', function () {
    const monthInput = document.getElementById('salaryMonth');
    const monthDisplay = document.getElementById('monthDisplay');
    const prevMonth = document.getElementById('prevMonth');
    const nextMonth = document.getElementById('nextMonth');
    const locationSelect = document.getElementById('locationSelect');
    const departmentSelect = document.getElementById('departmentSelect');
    const componentSelect = document.getElementById('componentSelect');
    const employeeSearch = document.getElementById('employeeSearch');
    const viewBtn = document.getElementById('viewBtn');
    const exportBtn = document.getElementById('exportBtn');
    const tableBody = document.getElementById('salaryTableBody');
    const tableFoot = document.getElementById('salaryTableFoot');
    const totalUnitsText = document.getElementById('totalUnitsText');
    const totalAmountText = document.getElementById('totalAmountText');

    const monthNames = ["JAN", "FEB", "MAR", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"];

    function updateMonthDisplay(ymString) {
        if (!ymString) return;
        const parts = ymString.split("-");
        const y = parseInt(parts[0], 10);
        const m = parseInt(parts[1], 10) - 1;
        if (monthDisplay) {
            monthDisplay.innerText = `${monthNames[m]}-${y}`;
        }
    }

    // Initialize month display
    if (monthInput && monthInput.value) {
        updateMonthDisplay(monthInput.value);
    }

    function changeMonth(delta) {
        if (!monthInput) return;
        let [year, month] = monthInput.value.split('-').map(Number);
        let date = new Date(year, month - 1 + delta, 1);
        let newYear = date.getFullYear();
        let newMonth = String(date.getMonth() + 1).padStart(2, '0');
        monthInput.value = `${newYear}-${newMonth}`;
        updateMonthDisplay(monthInput.value);
        fetchData();
    }

    if (prevMonth) {
        prevMonth.addEventListener('click', () => changeMonth(-1));
    }

    if (nextMonth) {
        nextMonth.addEventListener('click', () => changeMonth(1));
    }

    // Fetch data from backend
    function fetchData() {
        if (!tableBody) return;

        const params = new URLSearchParams({
            month: monthInput ? monthInput.value : '2026-10',
            location_id: locationSelect ? locationSelect.value : 'All',
            department_id: departmentSelect ? departmentSelect.value : 'All',
            salary_component_id: componentSelect ? componentSelect.value : 'All',
            search: employeeSearch ? employeeSearch.value.trim() : ''
        });

        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="empty-cell">
                    <i class="ri-loader-4-line ri-spin" style="margin-right: 6px;"></i> Loading records...
                </td>
            </tr>
        `;

        fetch(`${window.RATE_SALARY_DATA_URL}?${params.toString()}`)
            .then(res => res.json())
            .then(data => {
                if (data.status && data.records && data.records.length > 0) {
                    let html = '';
                    data.records.forEach(rec => {
                        html += `
                            <tr>
                                <td class="text-center">${rec.sn}</td>
                                <td>
                                    <span style="font-weight: 600; color: #1e293b;">${rec.employee_name}</span>
                                    <span style="font-size: 11px; color: #64748b; margin-left: 4px;">(${rec.employee_code})</span>
                                </td>
                                <td>${rec.department}</td>
                                <td>${rec.designation}</td>
                                <td class="text-end">${rec.rate}</td>
                                <td class="text-end fw-bold">${rec.unit}</td>
                                <td class="text-end fw-bold" style="color: #0f172a;">${rec.amount}</td>
                            </tr>
                        `;
                    });

                    tableBody.innerHTML = html;

                    if (tableFoot && totalUnitsText && totalAmountText) {
                        totalUnitsText.innerText = data.total_units;
                        totalAmountText.innerText = data.total_amount;
                        tableFoot.style.display = '';
                    }
                } else {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="empty-cell">No records found</td>
                        </tr>
                    `;
                    if (tableFoot) {
                        tableFoot.style.display = 'none';
                    }
                }
            })
            .catch(err => {
                console.error(err);
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="empty-cell" style="color: #ef4444;">
                            Failed to load records. Please try again.
                        </td>
                    </tr>
                `;
                if (tableFoot) {
                    tableFoot.style.display = 'none';
                }
            });
    }

    // View button
    if (viewBtn) {
        viewBtn.addEventListener('click', fetchData);
    }

    // Filter event listeners
    if (locationSelect) locationSelect.addEventListener('change', fetchData);
    if (departmentSelect) departmentSelect.addEventListener('change', fetchData);
    if (componentSelect) componentSelect.addEventListener('change', fetchData);

    // Debounced search
    let searchTimeout = null;
    if (employeeSearch) {
        employeeSearch.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(fetchData, 300);
        });
    }

    // Export handler
    if (exportBtn) {
        exportBtn.addEventListener('click', function () {
            const params = new URLSearchParams({
                month: monthInput ? monthInput.value : '2026-10',
                location_id: locationSelect ? locationSelect.value : 'All',
                department_id: departmentSelect ? departmentSelect.value : 'All',
                salary_component_id: componentSelect ? componentSelect.value : 'All',
                search: employeeSearch ? employeeSearch.value.trim() : ''
            });

            window.location.href = `${window.RATE_SALARY_EXPORT_URL}?${params.toString()}`;
        });
    }

    // Initial load
    fetchData();
});