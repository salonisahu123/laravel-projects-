@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/professional-tax.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="professional-tax-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>Professional Tax</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Professional Tax</h4>
            <p class="page-subtitle">
                View or download details of professional tax deduction for a period.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('professional_tax') }}" id="ptForm">
        <div class="filter-row">
            <!-- State -->
            <div class="filter-box">
                <label>State</label>
                <select name="state" class="form-select">
                    <option value="All" {{ $selectedState === 'All' ? 'selected' : '' }}>All States</option>
                    @foreach($states as $st)
                        <option value="{{ $st }}" {{ $selectedState === $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Business Unit -->
            <div class="filter-box">
                <label>Business Unit</label>
                <select name="business_unit_id" class="form-select" onchange="this.form.submit()">
                    <option value="All">All Business Units</option>
                    @foreach($businessUnits as $bu)
                        <option value="{{ $bu->id }}" {{ (string)request('business_unit_id', $businessUnitId) === (string)$bu->id ? 'selected' : '' }}>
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

                <div class="month-btn-text" id="ptMonth">
                    {{ strtoupper(\Carbon\Carbon::parse($month . '-01')->format('M-Y')) }}
                </div>

                <button type="button" class="month-nav-btn" id="nextMonth" title="Next Month">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>

            <button type="submit" class="action-btn">
                <i class="ri-arrow-right-circle-line"></i> View
            </button>

            <button type="submit" name="export" value="excel" class="action-btn">
                <i class="ri-file-text-line"></i> Download
            </button>
        </div>
    </form>

    <!-- Table Wrap -->
    <div class="pt-table-wrap">
        <table class="pt-table">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">SN</th>
                    <th>EMPLOYEE</th>
                    <th style="text-align: center;">DATE OF JOINING</th>
                    <th style="text-align: center;">GENDER</th>
                    <th>STATE</th>
                    <th style="text-align: right;">GROSS SALARY</th>
                    <th style="text-align: right;">TAX AMOUNT</th>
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
                        <td style="text-align: center; color: #475569;">{{ $item['date_of_joining'] }}</td>
                        <td style="text-align: center; color: #475569;">{{ $item['gender'] }}</td>
                        <td>{{ $item['state'] }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1e293b;">{{ number_format($item['gross_salary'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #b45309;">{{ number_format($item['tax_amount'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-cell-text">
                            <i class="ri-inbox-line fs-3 d-block mb-2" style="font-size: 24px;"></i>
                            Click View to generate report
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($employees) > 0)
            <tfoot>
                <tr class="table-total-row">
                    <td colspan="5" style="text-align: right; font-weight: 700; padding: 12px 10px;">TOTAL:</td>
                    <td style="text-align: right; font-weight: 700; color: #1e293b;">{{ number_format($totalGrossSalary, 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #b45309;">{{ number_format($totalTaxAmount, 2) }}</td>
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
    const monthDisplay = document.getElementById('ptMonth');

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
        document.getElementById('ptForm').submit();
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
        document.getElementById('ptForm').submit();
    });
});
</script>
@endsection
