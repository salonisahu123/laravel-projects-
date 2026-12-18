@extends('layouts.master')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.bank-transfer-page {
    padding: 20px 25px;
    background: #fff;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}
.breadcrumb-text {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
    font-weight: 500;
}
.page-title {
    font-size: 24px;
    font-weight: 700;
    color: #133C5A;
    margin-bottom: 4px;
}
.page-subtitle {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 24px;
}
.filter-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}
.month-btn {
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #133C5A 0%, #1d567f 100%);
    color: #fff;
    cursor: pointer;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.month-input {
    width: 140px;
    height: 38px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
    background: #fff;
}
.btn-action {
    height: 38px;
    border: none;
    border-radius: 8px;
    padding: 0 18px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #fff;
    background: linear-gradient(135deg, #133C5A 0%, #1d567f 100%);
    text-decoration: none;
}
.table-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}
.summary-table {
    width: 100%;
    border-collapse: collapse;
}
.summary-table thead th {
    background: #f8fafc;
    color: #334155;
    padding: 12px 16px;
    font-size: 12px;
    font-weight: 700;
    border-bottom: 1px solid #e2e8f0;
    text-transform: uppercase;
}
.summary-table tbody td {
    padding: 12px 16px;
    font-size: 13px;
    color: #475569;
    border-bottom: 1px solid #f1f5f9;
}
.summary-table tr:hover {
    background: #f8fafc;
}
.text-end { text-align: right; }
.total-row td {
    font-weight: 700;
    background: #f1f5f9;
    color: #0f172a;
}
</style>

<div class="bank-transfer-page">
    <div class="breadcrumb-text">
        <a href="{{ route('report') }}" style="color:#64748b; text-decoration:none;">Reports</a> / Salary Reports / Bank Transfer Letter
    </div>

    <div class="page-head" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
        <div>
            <h4 class="page-title">Bank Transfer Letter</h4>
            <p class="page-subtitle">Excel summary of net payable salary for corporate bank bulk transfer</p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('bank_transfer_letter') }}" class="filter-row">
        <button type="button" class="month-btn" id="prevMonth"><i class="ri-arrow-left-s-line"></i></button>
        <input type="month" name="month" id="salaryMonth" class="month-input" value="{{ $month }}">
        <button type="button" class="month-btn" id="nextMonth"><i class="ri-arrow-right-s-line"></i></button>

        <button type="submit" class="btn-action">
            <i class="ri-eye-line"></i> View
        </button>

        <a href="{{ route('bank_transfer_letter', ['month' => $month, 'export' => 'excel']) }}" class="btn-action" style="background:#10b981;">
            <i class="ri-file-excel-2-line"></i> Export (Excel)
        </a>
    </form>

    <div class="table-card">
        <div class="table-responsive">
            <table class="summary-table">
                <thead>
                    <tr>
                        <th width="60">SN</th>
                        <th>EMPLOYEE CODE</th>
                        <th>BENEFICIARY NAME</th>
                        <th>BANK NAME</th>
                        <th>ACCOUNT NUMBER</th>
                        <th>IFSC CODE</th>
                        <th class="text-end">NET PAYABLE (INR)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sn = 1; @endphp
                    @forelse($transferList as $item)
                    <tr>
                        <td>{{ $sn++ }}</td>
                        <td><strong>{{ $item['employee_code'] }}</strong></td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['bank_name'] }}</td>
                        <td><code>{{ $item['account_number'] }}</code></td>
                        <td>{{ $item['ifsc_code'] }}</td>
                        <td class="text-end font-monospace">₹{{ number_format($item['net_salary'], 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No active employees found for this period.</td>
                    </tr>
                    @endforelse
                    @if(count($transferList) > 0)
                    <tr class="total-row">
                        <td colspan="6">Total Net Payable ({{ count($transferList) }} Employees)</td>
                        <td class="text-end font-monospace">₹{{ number_format($totalAmount, 2) }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const salaryMonth = document.getElementById('salaryMonth');
    const prevMonth = document.getElementById('prevMonth');
    const nextMonth = document.getElementById('nextMonth');

    function changeMonth(type) {
        let date = new Date((salaryMonth.value || '2026-10') + '-01');
        if (type === 'prev') date.setMonth(date.getMonth() - 1);
        else date.setMonth(date.getMonth() + 1);

        let y = date.getFullYear();
        let m = String(date.getMonth() + 1).padStart(2, '0');
        salaryMonth.value = `${y}-${m}`;
    }

    if (prevMonth) prevMonth.addEventListener('click', () => changeMonth('prev'));
    if (nextMonth) nextMonth.addEventListener('click', () => changeMonth('next'));
});
</script>
@endsection
