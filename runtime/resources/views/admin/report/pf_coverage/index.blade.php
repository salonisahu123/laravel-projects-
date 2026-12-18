@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/pf-coverage.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="pf-coverage-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>PF Coverage</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">PF Dashboard</h4>
        <p class="page-subtitle">
            Review PF wages and contributions for the selected payroll period.
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Period Month Navigator Form -->
    <form method="GET" action="{{ route('pf_coverage') }}" id="pfForm">
        <input type="hidden" name="month" id="monthInput" value="{{ $month }}">

        <div class="month-pill-wrap">
            <button type="button" class="month-nav-btn" id="prevMonth" title="Previous Month">
                <i class="ri-arrow-left-s-line"></i>
            </button>

            <div class="month-btn-text" id="pfMonth">
                {{ $monthDisplay }}
            </div>

            <button type="button" class="month-nav-btn" id="nextMonth" title="Next Month">
                <i class="ri-arrow-right-s-line"></i>
            </button>
        </div>
    </form>

    <!-- 4 Summary Metric Cards -->
    <div class="metric-cards-row">
        <!-- Total PF Wages -->
        <div class="metric-card">
            <div class="metric-label">Total PF Wages</div>
            <div class="metric-value text-wages">{{ $totalPfWages > 0 ? number_format($totalPfWages, 2) : '0' }}</div>
        </div>

        <!-- No. of Employees -->
        <div class="metric-card">
            <div class="metric-label">No. of Employees</div>
            <div class="metric-value text-employees">{{ $totalEmployees }}</div>
        </div>

        <!-- Employee Contribution -->
        <div class="metric-card">
            <div class="metric-label">Employee Contribution</div>
            <div class="metric-value text-employee-contrib">{{ $totalEmployeeContrib > 0 ? number_format($totalEmployeeContrib, 2) : '0' }}</div>
        </div>

        <!-- Employer Contribution -->
        <div class="metric-card">
            <div class="metric-label">Employer Contribution</div>
            <div class="metric-value text-employer-contrib">{{ $totalEmployerContrib > 0 ? number_format($totalEmployerContrib, 2) : '0' }}</div>
        </div>
    </div>

    <!-- 2 Side-by-Side Breakdown Tables -->
    <div class="breakdown-tables-row">

        <!-- Department Wise -->
        <div class="breakdown-card">
            <div class="breakdown-header">
                <h6>Department Wise</h6>
            </div>
            <div class="table-wrap">
                <table class="breakdown-table">
                    <thead>
                        <tr>
                            <th>DEPARTMENT</th>
                            <th style="text-align: center;">EMPLOYEES</th>
                            <th style="text-align: right;">WAGES</th>
                            <th style="text-align: right;">EMPLOYEE</th>
                            <th style="text-align: right;">EMPLOYER</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departmentWise as $dept)
                            <tr>
                                <td style="font-weight: 500;">{{ $dept['name'] }}</td>
                                <td style="text-align: center;">{{ $dept['employees'] }}</td>
                                <td style="text-align: right; font-weight: 600;">{{ number_format($dept['wages'], 2) }}</td>
                                <td style="text-align: right; color: #059669; font-weight: 600;">{{ number_format($dept['employee'], 2) }}</td>
                                <td style="text-align: right; color: #d97706; font-weight: 600;">{{ number_format($dept['employer'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No PF data found for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($departmentWise) > 0)
                    <tfoot>
                        <tr class="total-row">
                            <td style="font-weight: 700;">TOTAL:</td>
                            <td style="text-align: center; font-weight: 700;">{{ $totalEmployees }}</td>
                            <td style="text-align: right; font-weight: 700;">{{ number_format($totalPfWages, 2) }}</td>
                            <td style="text-align: right; font-weight: 700; color: #059669;">{{ number_format($totalEmployeeContrib, 2) }}</td>
                            <td style="text-align: right; font-weight: 700; color: #d97706;">{{ number_format($totalEmployerContrib, 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Location Wise -->
        <div class="breakdown-card">
            <div class="breakdown-header">
                <h6>Location Wise</h6>
            </div>
            <div class="table-wrap">
                <table class="breakdown-table">
                    <thead>
                        <tr>
                            <th>LOCATION</th>
                            <th style="text-align: center;">EMPLOYEES</th>
                            <th style="text-align: right;">WAGES</th>
                            <th style="text-align: right;">EMPLOYEE</th>
                            <th style="text-align: right;">EMPLOYER</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locationWise as $loc)
                            <tr>
                                <td style="font-weight: 500;">{{ $loc['name'] }}</td>
                                <td style="text-align: center;">{{ $loc['employees'] }}</td>
                                <td style="text-align: right; font-weight: 600;">{{ number_format($loc['wages'], 2) }}</td>
                                <td style="text-align: right; color: #059669; font-weight: 600;">{{ number_format($loc['employee'], 2) }}</td>
                                <td style="text-align: right; color: #d97706; font-weight: 600;">{{ number_format($loc['employer'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No PF data found for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($locationWise) > 0)
                    <tfoot>
                        <tr class="total-row">
                            <td style="font-weight: 700;">TOTAL:</td>
                            <td style="text-align: center; font-weight: 700;">{{ $totalEmployees }}</td>
                            <td style="text-align: right; font-weight: 700;">{{ number_format($totalPfWages, 2) }}</td>
                            <td style="text-align: right; font-weight: 700; color: #059669;">{{ number_format($totalEmployeeContrib, 2) }}</td>
                            <td style="text-align: right; font-weight: 700; color: #d97706;">{{ number_format($totalEmployerContrib, 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

    </div>

</div>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthInput = document.getElementById('monthInput');
    const monthDisplay = document.getElementById('pfMonth');

    const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];

    function updateMonthDisplay() {
        if (!monthInput.value || monthInput.value.toLowerCase() === 'none') {
            monthDisplay.textContent = 'None';
            return;
        }
        const parts = monthInput.value.split('-');
        if (parts.length === 2) {
            const y = parts[0];
            const m = parseInt(parts[1], 10) - 1;
            if (m >= 0 && m < 12) {
                monthDisplay.textContent = months[m] + '-' + y;
            }
        }
    }

    document.getElementById('prevMonth').addEventListener('click', function () {
        if (!monthInput.value || monthInput.value.toLowerCase() === 'none') {
            monthInput.value = '2026-10';
        } else {
            let parts = monthInput.value.split('-');
            let y = parseInt(parts[0], 10);
            let m = parseInt(parts[1], 10);
            m--;
            if (m < 1) {
                m = 12;
                y--;
            }
            monthInput.value = y + '-' + String(m).padStart(2, '0');
        }
        updateMonthDisplay();
        document.getElementById('pfForm').submit();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        if (!monthInput.value || monthInput.value.toLowerCase() === 'none') {
            monthInput.value = '2026-10';
        } else {
            let parts = monthInput.value.split('-');
            let y = parseInt(parts[0], 10);
            let m = parseInt(parts[1], 10);
            m++;
            if (m > 12) {
                m = 1;
                y++;
            }
            monthInput.value = y + '-' + String(m).padStart(2, '0');
        }
        updateMonthDisplay();
        document.getElementById('pfForm').submit();
    });
});
</script>
@endsection
