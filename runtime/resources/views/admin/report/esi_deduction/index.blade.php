@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/esi-deduction.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="esi-deduction-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>ESI Deduction</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">ESI Deduction</h4>
            <p class="page-subtitle">
                View or download ESI deduction for a period and ESI Monthly Contribution Report
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('esi_deduction') }}" id="esiForm">
        <div class="filter-row">
            <!-- Business Unit -->
            <div class="filter-box">
                <label>Business Unit</label>
                <select name="business_unit_id" class="form-select" onchange="this.form.submit()">
                    <option value="All">All Business Units</option>
                    @foreach($businessUnits as $bu)
                        <option value="{{ $bu->id }}" {{ request('business_unit_id') == $bu->id ? 'selected' : '' }}>
                            {{ $bu->business_name }}
                        </option>
                    @endforeach
                </select>
            </div>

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

                <div class="month-btn-text" id="esiMonth">
                    {{ strtoupper(\Carbon\Carbon::parse($month . '-01')->format('M-Y')) }}
                </div>

                <button type="button" class="month-nav-btn" id="nextMonth" title="Next Month">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>

            <button type="submit" class="action-btn">
                <i class="ri-eye-line"></i> View
            </button>

            <button type="submit" name="export" value="excel" class="action-btn">
                <i class="ri-file-excel-2-line"></i> Download
            </button>

            <button type="submit" name="export" value="esi_return" class="action-btn">
                <i class="ri-download-2-line"></i> ESI Return
            </button>
        </div>
    </form>

    <!-- Table Wrap -->
    <div class="esi-table-wrap">
        <table class="esi-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">SN</th>
                    <th>EMPLOYEE</th>
                    <th style="text-align: center;">IP NUMBER</th>
                    <th style="text-align: center;">DAYS</th>
                    <th style="text-align: right;">WAGES</th>
                    <th style="text-align: right;">EMPLOYEE</th>
                    <th style="text-align: right;">EMPLOYER</th>
                    <th style="text-align: center;">REASON FOR 0 DAYS</th>
                    <th style="text-align: center;">LAST WORKING DATE</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>
                            <div class="emp-name">{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</div>
                            <div class="emp-code">{{ $item['employee']->employee_code }}</div>
                        </td>
                        <td style="text-align: center;">{{ $item['esi_number'] }}</td>
                        <td style="text-align: center;">{{ $item['days'] }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1e293b;">{{ number_format($item['gross_salary'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #047857;">{{ number_format($item['employee_esi'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1d4ed8;">{{ number_format($item['employer_esi'], 2) }}</td>
                        <td style="text-align: center; color: #64748b;">{{ $item['reason_for_0_days'] }}</td>
                        <td style="text-align: center; color: #64748b;">{{ $item['last_working_date'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4" style="color: #64748b; padding: 30px;">
                            <i class="ri-inbox-line fs-3 d-block mb-2" style="font-size: 24px;"></i>
                            No covered employees found for the selected criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($employees) > 0)
            <tfoot>
                <tr class="table-total-row">
                    <td colspan="3" style="text-align: right; font-weight: 700; padding: 12px 10px;">TOTAL:</td>
                    <td style="text-align: center; font-weight: 700;">{{ number_format($totalDays, 0) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #1e293b;">{{ number_format($totalWages, 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #047857;">{{ number_format($totalEmployeeEsi, 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #1d4ed8;">{{ number_format($totalEmployerEsi, 2) }}</td>
                    <td colspan="2"></td>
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
    const monthDisplay = document.getElementById('esiMonth');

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
        document.getElementById('esiForm').submit();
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
        document.getElementById('esiForm').submit();
    });
});
</script>
@endsection