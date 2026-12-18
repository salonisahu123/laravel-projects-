document.addEventListener("DOMContentLoaded", function () {
    const salaryMonth = document.getElementById("salaryMonth");
    const prevBtn = document.getElementById("prevMonth");
    const nextBtn = document.getElementById("nextMonth");
    const locationFilter = document.getElementById("locationFilter");
    const costCenterFilter = document.getElementById("costCenterFilter");
    const departmentFilter = document.getElementById("departmentFilter");
    const includeInactive = document.getElementById("includeInactive");
    const includeZero = document.getElementById("includeZero");
    const detailedReport = document.getElementById("detailedReport");
    const employeeSearch = document.getElementById("employeeSearch");
    const btnView = document.getElementById("btnView");
    const btnDownload = document.getElementById("btnDownload");
    const tableHead = document.getElementById("tableHead");
    const tableBody = document.getElementById("tableBody");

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

    if (prevBtn) {
        prevBtn.addEventListener("click", function () {
            changeMonth(-1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", function () {
            changeMonth(1);
        });
    }

    // Build URL query params
    function getFilterParams() {
        const params = new URLSearchParams();
        if (salaryMonth && salaryMonth.value) params.append("month", salaryMonth.value);
        if (locationFilter && locationFilter.value) params.append("location_id", locationFilter.value);
        if (costCenterFilter && costCenterFilter.value) params.append("cost_center_id", costCenterFilter.value);
        if (departmentFilter && departmentFilter.value) params.append("department_id", departmentFilter.value);
        if (includeInactive && includeInactive.checked) params.append("include_inactive", "1");
        if (includeZero && includeZero.checked) params.append("include_zero", "1");
        if (detailedReport && detailedReport.checked) params.append("detailed_report", "1");
        if (employeeSearch && employeeSearch.value.trim()) params.append("search", employeeSearch.value.trim());
        return params;
    }

    // Fetch and render data
    function loadOvertimeData() {
        if (!tableBody) return;

        const isDetailed = detailedReport && detailedReport.checked;
        const colSpan = isDetailed ? 7 : 6;

        tableBody.innerHTML = `
            <tr class="loading-row">
                <td colspan="${colSpan}" style="text-align:center; padding: 40px 10px;">
                    <i class="ri-loader-4-line ri-spin" style="font-size:26px; color:#64748b;"></i>
                    <div style="color:#64748b; font-size:12px; margin-top:6px;">Loading Overtime Records...</div>
                </td>
            </tr>
        `;

        if (btnView) {
            btnView.disabled = true;
            btnView.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Loading...';
        }

        const url = (window.OVERTIME_DATA_URL || "/overtime_register/data") + "?" + getFilterParams().toString();

        fetch(url, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(res => res.json())
        .then(data => {
            if (btnView) {
                btnView.disabled = false;
                btnView.innerHTML = '<i class="ri-table-line"></i> View';
            }

            renderTable(data);
        })
        .catch(err => {
            console.error("Overtime fetch error:", err);
            if (btnView) {
                btnView.disabled = false;
                btnView.innerHTML = '<i class="ri-table-line"></i> View';
            }
            tableBody.innerHTML = `
                <tr class="empty-row">
                    <td colspan="${colSpan}" style="text-align:center; color:#ef4444; padding:30px;">
                        Error loading overtime records. Please try again.
                    </td>
                </tr>
            `;
        });
    }

    // Render Table
    function renderTable(response) {
        const isDetailed = response.is_detailed;
        const items = response.data || [];
        const totals = response.totals || {};

        if (isDetailed) {
            tableHead.innerHTML = `
                <tr>
                    <th class="sn-col">SN</th>
                    <th>DATE</th>
                    <th>EMPLOYEE</th>
                    <th>DEPUTATION</th>
                    <th class="text-right">WORK HRS</th>
                    <th class="text-right">OT HRS</th>
                    <th class="text-right">AMOUNT</th>
                </tr>
            `;
        } else {
            tableHead.innerHTML = `
                <tr>
                    <th class="sn-col">SN</th>
                    <th>EMPLOYEE</th>
                    <th>DEPUTATION</th>
                    <th class="text-right">HRS</th>
                    <th class="text-right">DAYS</th>
                    <th class="text-right">AMOUNT</th>
                </tr>
            `;
        }

        if (items.length === 0) {
            const colSpan = isDetailed ? 7 : 6;
            tableBody.innerHTML = `
                <tr class="empty-row">
                    <td colspan="${colSpan}" style="text-align:center; color:#94a3b8; padding:40px 10px;">
                        No overtime records found for the selected period.
                    </td>
                </tr>
            `;
            return;
        }

        let html = "";
        items.forEach((item, index) => {
            if (isDetailed) {
                html += `
                    <tr>
                        <td class="sn-col">${index + 1}</td>
                        <td><strong>${item.date}</strong></td>
                        <td>
                            <div class="employee-cell">
                                <span class="employee-name">${item.employee_name}</span>
                                <span class="employee-code">${item.employee_code}</span>
                            </div>
                        </td>
                        <td>
                            <div class="deputation-cell">
                                <div class="deputation-loc"><i class="ri-map-pin-2-fill"></i> ${item.location}</div>
                                <div class="deputation-dept"><i class="ri-building-line"></i> ${item.department}</div>
                            </div>
                        </td>
                        <td class="text-right">${item.work_hours}</td>
                        <td class="text-right" style="font-weight:600;">${item.ot_hours}</td>
                        <td class="text-right">${item.amount}</td>
                    </tr>
                `;
            } else {
                html += `
                    <tr>
                        <td class="sn-col">${index + 1}</td>
                        <td>
                            <div class="employee-cell">
                                <span class="employee-name">${item.employee_name}</span>
                                <span class="employee-code">${item.employee_code}</span>
                            </div>
                        </td>
                        <td>
                            <div class="deputation-cell">
                                <div class="deputation-loc"><i class="ri-map-pin-2-fill"></i> ${item.location}</div>
                                <div class="deputation-dept"><i class="ri-building-line"></i> ${item.department}</div>
                            </div>
                        </td>
                        <td class="text-right" style="font-weight:600;">${item.ot_hours}</td>
                        <td class="text-right">${item.ot_days}</td>
                        <td class="text-right">${item.amount}</td>
                    </tr>
                `;
            }
        });

        // Totals Row
        if (isDetailed) {
            html += `
                <tr class="total-row">
                    <td colspan="5">TOTAL (${items.length} Entries)</td>
                    <td class="text-right">${totals.hours || '00:00'}</td>
                    <td class="text-right">${totals.amount || '0.00'}</td>
                </tr>
            `;
        } else {
            html += `
                <tr class="total-row">
                    <td colspan="3">TOTAL (${items.length} Employees)</td>
                    <td class="text-right">${totals.hours || '00:00'}</td>
                    <td class="text-right">${totals.days || '0.00'}</td>
                    <td class="text-right">${totals.amount || '0.00'}</td>
                </tr>
            `;
        }

        tableBody.innerHTML = html;
    }

    if (btnView) {
        btnView.addEventListener("click", function () {
            loadOvertimeData();
        });
    }

    // Download handler
    if (btnDownload) {
        btnDownload.addEventListener("click", function () {
            const exportUrl = (window.OVERTIME_EXPORT_URL || "/overtime_register/export") + "?" + getFilterParams().toString();
            window.location.href = exportUrl;
        });
    }

    // Trigger on Enter in search box
    if (employeeSearch) {
        employeeSearch.addEventListener("keypress", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                loadOvertimeData();
            }
        });
    }
});