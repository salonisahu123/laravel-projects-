@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/pf-deduction.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="pf-deduction-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>PF Deduction</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">PF Deduction</h4>
            <p class="page-subtitle">
                View or download PF deduction for a period and PF ECR File.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('pf_deduction') }}" id="pfForm">
        <div class="filter-row">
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

            <!-- Ignore NCP Days Checkbox -->
            <div class="checkbox-box">
                <label class="ncp-checkbox-label">
                    <input type="checkbox" name="ignore_ncp_days" value="1" {{ !empty($ignoreNcpDays) ? 'checked' : '' }} onchange="this.form.submit()">
                    <span>Ignore NCP Days</span>
                    <i class="ri-information-fill ncp-info-icon" title="If checked, Non-Contributing Period (NCP) days will be reported as 0 in ECR."></i>
                </label>
            </div>
        </div>

        <!-- Month Navigation & Action Buttons Row -->
        <div class="month-action-row">
            <input type="hidden" name="month" id="monthInput" value="{{ $month }}">

            <div class="month-pill-wrap">
                <button type="button" class="month-nav-btn" id="prevMonth" title="Previous Month">
                    <i class="ri-arrow-left-s-line"></i>
                </button>

                <div class="month-btn-text" id="pfMonth">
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

            <button type="submit" name="export" value="ecr" class="action-btn">
                <i class="ri-download-2-line"></i> PF Return (ECR)
            </button>
        </div>
    </form>

    <!-- Table Wrap -->
    <div class="pf-table-wrap">
        <table class="pf-table">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">SN</th>
                    <th>EMPLOYEE</th>
                    <th style="text-align: center;">UAN</th>
                    <th style="text-align: right;">GROSS WAGES</th>
                    <th style="text-align: right;">PF WAGES</th>
                    <th style="text-align: right;">PENSION WAGES</th>
                    <th style="text-align: right;">EDLI WAGES</th>
                    <th style="text-align: right;">EMPLOYEE CONT.</th>
                    <th style="text-align: right;">PENSION CONT.</th>
                    <th style="text-align: right;">EMPLOYER CONT.</th>
                    <th style="text-align: center;">NCP DAYS</th>
                    <th style="text-align: right;">REFUND OF ADV.</th>
                    <th style="text-align: right;">VPF</th>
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
                        <td style="text-align: center; color: #475569;">{{ $item['uan'] }}</td>
                        <td style="text-align: right; color: #1e293b;">{{ number_format($item['gross_wages'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1e293b;">{{ number_format($item['pf_wages'], 2) }}</td>
                        <td style="text-align: right; color: #475569;">{{ number_format($item['pension_wages'], 2) }}</td>
                        <td style="text-align: right; color: #475569;">{{ number_format($item['edli_wages'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #047857;">{{ number_format($item['employee_cont'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #b45309;">{{ number_format($item['pension_cont'], 2) }}</td>
                        <td style="text-align: right; font-weight: 600; color: #1d4ed8;">{{ number_format($item['employer_cont'], 2) }}</td>
                        <td style="text-align: center; color: #64748b;">{{ $item['ncp_days'] }}</td>
                        <td style="text-align: right; color: #64748b;">{{ number_format($item['refund_adv'], 2) }}</td>
                        <td style="text-align: right; color: #64748b;">{{ number_format($item['vpf'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center py-4" style="color: #64748b; padding: 30px; text-align: center;">
                            <i class="ri-inbox-line fs-3 d-block mb-2" style="font-size: 24px;"></i>
                            No PF deduction records found for the selected criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($employees) > 0)
            <tfoot>
                <tr class="table-total-row">
                    <td colspan="3" style="text-align: right; font-weight: 700; padding: 12px 10px;">TOTAL:</td>
                    <td style="text-align: right; font-weight: 700; color: #1e293b;">{{ number_format($totals['gross_wages'], 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #1e293b;">{{ number_format($totals['pf_wages'], 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #475569;">{{ number_format($totals['pension_wages'], 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #475569;">{{ number_format($totals['edli_wages'], 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #047857;">{{ number_format($totals['employee_cont'], 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #b45309;">{{ number_format($totals['pension_cont'], 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #1d4ed8;">{{ number_format($totals['employer_cont'], 2) }}</td>
                    <td style="text-align: center; font-weight: 700; color: #64748b;">{{ number_format($totals['ncp_days'], 0) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #64748b;">{{ number_format($totals['refund_adv'], 2) }}</td>
                    <td style="text-align: right; font-weight: 700; color: #64748b;">{{ number_format($totals['vpf'], 2) }}</td>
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
    const monthDisplay = document.getElementById('pfMonth');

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
        document.getElementById('pfForm').submit();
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
        document.getElementById('pfForm').submit();
    });
});
</script>
@endsection