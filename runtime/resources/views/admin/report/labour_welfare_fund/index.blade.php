@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/labour-welfare-fund.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="lwf-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>Labour Welfare Fund</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Labour Welfare Fund</h4>
            <p class="page-subtitle">
                View or download LWF deduction and contribution details for a month.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('labour_welfare_fund') }}" id="lwfForm">
        <div class="filter-row">
            <!-- Location -->
            <div class="filter-box">
                <label>Location</label>
                <select name="location_id" class="form-select">
                    <option value="All">All Locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Cost Center -->
            <div class="filter-box">
                <label>Cost Center</label>
                <select name="cost_center_id" class="form-select">
                    <option value="All">All Cost Centers</option>
                    @foreach($costCenters as $cc)
                        <option value="{{ $cc->id }}" {{ request('cost_center_id') == $cc->id ? 'selected' : '' }}>
                            {{ $cc->name ?? $cc->code }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Department -->
            <div class="filter-box">
                <label>Department</label>
                <select name="department_id" class="form-select">
                    <option value="All">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Month Navigation & Action Buttons Row -->
        <div class="month-action-row">
            <input type="hidden" name="month" id="monthInput" value="{{ $month }}">

            <div class="month-pill-wrap">
                <button type="button" class="month-nav-btn" id="prevMonth" title="Previous Month">
                    <i class="ri-arrow-left-s-line"></i>
                </button>

                <div class="month-btn-text" id="lwfMonth">
                    {{ strtoupper(\Carbon\Carbon::parse($month . '-01')->format('M-Y')) }}
                </div>

                <button type="button" class="month-nav-btn" id="nextMonth" title="Next Month">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>

            <button type="submit" class="action-btn">
                <i class="ri-table-line"></i> View
            </button>

            <button type="submit" name="export" value="excel" class="action-btn">
                <i class="ri-file-text-line"></i> Download
            </button>
        </div>
    </form>

    <!-- Table Wrap -->
    <div class="lwf-table-wrap">
        <table class="lwf-table">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">SN</th>
                    <th style="text-align: center;">EMPLOYEE CODE</th>
                    <th>EMPLOYEE NAME</th>
                    <th>LOCATION</th>
                    <th>STATE</th>
                    <th style="text-align: right;">SALARY</th>
                    <th style="text-align: right;">DEDUCTION</th>
                    <th style="text-align: right;">CONTRIBUTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="text-align: center;" class="emp-code">{{ $item['employee']->employee_code }}</td>
                        <td class="emp-name">{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</td>
                        <td>{{ $item['location_name'] }}</td>
                        <td>{{ $item['state_name'] }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1e293b;">{{ number_format($item['salary'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #047857;">{{ number_format($item['deduction'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1d4ed8;">{{ number_format($item['contribution'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-cell-text">
                            Select period above and click 'View' to generate report
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($employees) > 0)
            <tfoot>
                <tr class="table-total-row">
                    <td colspan="5" style="text-align: right; font-weight: 700; padding: 12px 10px;">TOTAL:</td>
                    <td style="text-align: right; font-weight: 700; color: #1e293b;">{{ number_format($totalSalary, 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #047857;">{{ number_format($totalDeduction, 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #1d4ed8;">{{ number_format($totalContribution, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

</div>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthInput = document.getElementById('monthInput');
    const monthDisplay = document.getElementById('lwfMonth');

    const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];

    function updateMonthDisplay() {
        if (!monthInput.value) return;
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
        let parts = monthInput.value.split('-');
        let y = parseInt(parts[0], 10);
        let m = parseInt(parts[1], 10);
        m--;
        if (m < 1) {
            m = 12;
            y--;
        }
        monthInput.value = y + '-' + String(m).padStart(2, '0');
        updateMonthDisplay();
        document.getElementById('lwfForm').submit();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        let parts = monthInput.value.split('-');
        let y = parseInt(parts[0], 10);
        let m = parseInt(parts[1], 10);
        m++;
        if (m > 12) {
            m = 1;
            y++;
        }
        monthInput.value = y + '-' + String(m).padStart(2, '0');
        updateMonthDisplay();
        document.getElementById('lwfForm').submit();
    });
});
</script>
@endsection
