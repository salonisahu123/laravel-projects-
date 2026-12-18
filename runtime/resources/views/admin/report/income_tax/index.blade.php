@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/income-tax.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="income-tax-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>Income Tax</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Income Tax</h4>
            <p class="page-subtitle">
                View or download details of income tax deduction for a period.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('income_tax_report') }}" id="itForm">
        <div class="filter-row">
            <!-- Location -->
            <div class="filter-box">
                <label>Location</label>
                <select name="location_id" class="form-select" onchange="this.form.submit()">
                    <option value="All">All Locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Exclude zero tax items toggle -->
            <div class="toggle-wrapper">
                <label class="switch">
                    <input type="checkbox" name="exclude_zero_tax" value="1" id="excludeZeroTax" {{ !empty($excludeZeroTax) ? 'checked' : '' }} onchange="this.form.submit()">
                    <span class="slider"></span>
                </label>
                <label for="excludeZeroTax" class="toggle-label">Exclude zero tax items</label>
            </div>
        </div>

        <!-- Month Navigation & Action Buttons Row -->
        <div class="month-action-row">
            <input type="hidden" name="month" id="monthInput" value="{{ $month }}">

            <div class="month-pill-wrap">
                <button type="button" class="month-nav-btn" id="prevMonth" title="Previous Month">
                    <i class="ri-arrow-left-s-line"></i>
                </button>

                <div class="month-btn-text" id="itMonth">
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
    <div class="it-table-wrap">
        <table class="it-table">
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>DESIGNATION</th>
                    <th style="text-align: center;">PAN NO.</th>
                    <th style="text-align: right;">FOR THE YEAR</th>
                    <th style="text-align: right;">FOR THE MONTH</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $index => $item)
                    <tr>
                        <td>
                            <div class="emp-name">{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</div>
                            <div class="emp-code">{{ $item['employee']->employee_code }}</div>
                        </td>
                        <td>{{ $item['designation'] }}</td>
                        <td style="text-align: center; color: #475569;">{{ $item['pan_number'] }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1e293b;">{{ number_format($item['for_the_year'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #b45309;">{{ number_format($item['for_the_month'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-cell-text">
                            Select a period and click on View to generate report.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($employees) > 0)
            <tfoot>
                <tr class="table-total-row">
                    <td colspan="3" style="text-align: right; font-weight: 700; padding: 12px 16px;">TOTAL:</td>
                    <td style="text-align: right; font-weight: 700; color: #1e293b;">{{ number_format($totalForYear, 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #b45309;">{{ number_format($totalForMonth, 2) }}</td>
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
    const monthDisplay = document.getElementById('itMonth');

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
        document.getElementById('itForm').submit();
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
        document.getElementById('itForm').submit();
    });
});
</script>
@endsection
