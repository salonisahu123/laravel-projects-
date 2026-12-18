@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/salary-summary.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.salary-summary-page {
    font-family: 'Poppins', sans-serif;
    padding: 24px;
    background: #fff;
    min-height: 100vh;
}
.salary-summary-page .filter-btn,
.salary-summary-page .export-btn,
.salary-summary-page .view-btn {
    background: linear-gradient(135deg, #133C5A 0%, #1d567f 100%) !important;
    background-color: #133C5A !important;
    color: #fff !important;
    border: 0 !important;
    box-shadow: none !important;
    cursor: pointer;
    border-radius: 6px;
}

.salary-summary-page .filter-btn:hover,
.salary-summary-page .export-btn:hover,
.salary-summary-page .view-btn:hover {
    background: linear-gradient(135deg, #0f2d44 0%, #174567 100%) !important;
    color: #fff !important;
}

.salary-summary-page .month-box {
    width: 140px;
    height: 38px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
    background: #fff;
}

.total-row td {
    font-weight: 700 !important;
    background-color: #f8fafc !important;
    color: #0f172a !important;
    border-top: 2px solid #cbd5e1 !important;
    border-bottom: 2px solid #cbd5e1 !important;
}

.loading-spinner {
    display: inline-block;
    width: 16px;
    height: 16px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 0.8s linear infinite;
    vertical-align: middle;
    margin-right: 5px;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

.summary-table th {
    font-size: 12px;
    letter-spacing: 0.5px;
}

.summary-table td {
    font-size: 13px;
    color: #334155;
}

.text-end {
    text-align: right !important;
}
</style>

<div class="salary-summary-page">

    <div class="breadcrumb-text">
        <a href="{{ route('report') }}" style="color: #64748b; text-decoration: none;">Reports</a> / Salary Reports / Salary Summary
    </div>

    <div class="page-head" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
        <div>
            <h4 class="page-title">Salary Summary</h4>
            <p class="page-subtitle">
                View salary summary by cost center, location and department
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-row">
        <button type="button" class="filter-btn" id="prevMonth" title="Previous Month">
            <i class="ri-arrow-left-s-line"></i>
        </button>

        <input type="month" class="month-box" id="salaryMonth" value="{{ $month ?? '2026-10' }}">

        <button type="button" class="filter-btn" id="nextMonth" title="Next Month">
            <i class="ri-arrow-right-s-line"></i>
        </button>

        <button type="button" class="view-btn" id="viewReport">
            <i class="ri-eye-line"></i> View
        </button>
    </div>

    @php
        $sections = [
            ['key' => 'cost_centers', 'title' => 'Cost Centers', 'column' => 'COST CENTER'],
            ['key' => 'locations', 'title' => 'Locations', 'column' => 'LOCATION'],
            ['key' => 'departments', 'title' => 'Departments', 'column' => 'DEPARTMENT'],
            ['key' => 'grades', 'title' => 'Grades', 'column' => 'GRADE'],
        ];
    @endphp

    @foreach($sections as $sec)
        @php
            $secKey = $sec['key'];
            $secData = $sectionsData[$secKey] ?? null;
        @endphp
        <div class="report-section" id="section-{{ $secKey }}">
            <div class="section-header">
                <h5 class="section-title">{{ $sec['title'] }}</h5>

                <div class="action-buttons">
                    <button type="button" class="export-btn export-summary"
                        data-section="{{ $sec['title'] }}">
                        <i class="ri-file-list-3-line"></i>
                        Export Summary
                    </button>

                    <button type="button" class="export-btn export-detail"
                        data-section="{{ $sec['title'] }}">
                        <i class="ri-file-text-line"></i>
                        Export Detail
                    </button>
                </div>
            </div>

            <div class="table-responsive table-card">
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th width="60">SN</th>
                            <th>{{ $sec['column'] }}</th>
                            <th class="text-end">EMPLOYEES</th>
                            <th class="text-end">PAY DAYS</th>
                            <th class="text-end">EARNINGS</th>
                            <th class="text-end">DEDUCTIONS</th>
                            <th class="text-end">NET SALARY</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-{{ $secKey }}">
                        @if(!empty($secData) && !empty($secData['rows']))
                            @foreach($secData['rows'] as $row)
                                <tr>
                                    <td>{{ $row['sn'] }}</td>
                                    <td>{{ $row['name'] }}</td>
                                    <td class="text-end">{{ $row['employees'] }}</td>
                                    <td class="text-end font-monospace">{{ $row['pay_days'] }}</td>
                                    <td class="text-end font-monospace">{{ $row['earnings'] }}</td>
                                    <td class="text-end font-monospace">{{ $row['deductions'] }}</td>
                                    <td class="text-end font-monospace">{{ $row['net_salary'] }}</td>
                                </tr>
                            @endforeach
                            <tr class="total-row">
                                <td colspan="2">Total</td>
                                <td class="text-end">{{ $secData['total']['employees'] }}</td>
                                <td class="text-end font-monospace">{{ $secData['total']['pay_days'] }}</td>
                                <td class="text-end font-monospace">{{ $secData['total']['earnings'] }}</td>
                                <td class="text-end font-monospace">{{ $secData['total']['deductions'] }}</td>
                                <td class="text-end font-monospace">{{ $secData['total']['net_salary'] }}</td>
                            </tr>
                        @else
                            <tr class="empty-row">
                                <td colspan="7" class="text-muted text-center py-4">Click 'View' to generate report</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

</div>

@endsection

@section('script')
<script src="{{ asset('assets/admin/js/salary-summary.js') }}"></script>
@endsection