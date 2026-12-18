document.addEventListener('DOMContentLoaded', function () {
    const salaryMonth = document.getElementById('salaryMonth');
    const prevMonth = document.getElementById('prevMonth');
    const nextMonth = document.getElementById('nextMonth');
    const viewReport = document.getElementById('viewReport');

    function changeMonth(type) {
        if (!salaryMonth) return;
        let currentValue = salaryMonth.value || '2026-10';
        let date = new Date(currentValue + '-01');

        if (type === 'prev') {
            date.setMonth(date.getMonth() - 1);
        } else {
            date.setMonth(date.getMonth() + 1);
        }

        let year = date.getFullYear();
        let month = String(date.getMonth() + 1).padStart(2, '0');
        salaryMonth.value = `${year}-${month}`;

        // Auto reload data if already generated
        fetchReportData();
    }

    if (prevMonth) {
        prevMonth.addEventListener('click', function () {
            changeMonth('prev');
        });
    }

    if (nextMonth) {
        nextMonth.addEventListener('click', function () {
            changeMonth('next');
        });
    }

    if (salaryMonth) {
        salaryMonth.addEventListener('change', function () {
            fetchReportData();
        });
    }

    function fetchReportData() {
        if (!salaryMonth) return;
        const monthVal = salaryMonth.value;

        // Show loading state
        const originalBtnHtml = viewReport.innerHTML;
        viewReport.innerHTML = '<span class="loading-spinner"></span> Loading...';
        viewReport.disabled = true;

        fetch(`/salary_summary/data?month=${encodeURIComponent(monthVal)}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(res => {
            viewReport.innerHTML = originalBtnHtml;
            viewReport.disabled = false;

            if (res.status && res.sections) {
                renderSection('cost_centers', res.sections.cost_centers);
                renderSection('locations', res.sections.locations);
                renderSection('departments', res.sections.departments);
                renderSection('grades', res.sections.grades);
            }
        })
        .catch(err => {
            console.error('Error fetching salary summary:', err);
            viewReport.innerHTML = originalBtnHtml;
            viewReport.disabled = false;
        });
    }

    function renderSection(secKey, secData) {
        const tbody = document.getElementById(`tbody-${secKey}`);
        if (!tbody || !secData) return;

        let html = '';

        if (!secData.rows || secData.rows.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted">No records found for this period</td></tr>`;
            return;
        }

        secData.rows.forEach(row => {
            html += `
                <tr>
                    <td>${row.sn}</td>
                    <td><strong>${escapeHtml(row.name)}</strong></td>
                    <td class="text-end">${row.employees}</td>
                    <td class="text-end font-monospace">${row.pay_days}</td>
                    <td class="text-end font-monospace">${row.earnings}</td>
                    <td class="text-end font-monospace">${row.deductions}</td>
                    <td class="text-end font-monospace">${row.net_salary}</td>
                </tr>
            `;
        });

        // Add Total Row
        if (secData.total) {
            html += `
                <tr class="total-row">
                    <td colspan="2">Total</td>
                    <td class="text-end">${secData.total.employees}</td>
                    <td class="text-end font-monospace">${secData.total.pay_days}</td>
                    <td class="text-end font-monospace">${secData.total.earnings}</td>
                    <td class="text-end font-monospace">${secData.total.deductions}</td>
                    <td class="text-end font-monospace">${secData.total.net_salary}</td>
                </tr>
            `;
        }

        tbody.innerHTML = html;
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    if (viewReport) {
        viewReport.addEventListener('click', function () {
            fetchReportData();
        });
    }

    // Export Summary Action
    document.querySelectorAll('.export-summary').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const section = this.dataset.section || 'Cost Centers';
            const monthVal = salaryMonth ? salaryMonth.value : '2026-10';
            window.location.href = `/salary_summary/export-summary?month=${encodeURIComponent(monthVal)}&section=${encodeURIComponent(section)}`;
        });
    });

    // Export Detail Action
    document.querySelectorAll('.export-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const section = this.dataset.section || 'Cost Centers';
            const monthVal = salaryMonth ? salaryMonth.value : '2026-10';
            window.location.href = `/salary_summary/export-detail?month=${encodeURIComponent(monthVal)}&section=${encodeURIComponent(section)}`;
        });
    });
});