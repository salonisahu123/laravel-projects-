@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/it-computation.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="it-comp-page">

    <!-- Top Row: Breadcrumb -->
    <div class="page-top-bar" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="breadcrumb-container">
            <a href="{{ route('report') }}" class="breadcrumb-back">
                <i class="ri-arrow-left-s-line"></i> Reports
            </a>
            <span class="breadcrumb-sep">/</span>
            <span>Statutory Reports</span>
            <span class="breadcrumb-sep">/</span>
            <span>Income Tax Computation</span>
        </div>
        <a href="{{ route('report') }}" class="btn-back-reports"><i class="ri-arrow-left-line"></i> Back to Reports</a>
    </div>

    <!-- Header -->
    <div class="page-head">
        <h4 class="page-title">Income Tax Computation</h4>
        <p class="page-subtitle">
            Download income tax computation for employees in a given period.
        </p>
    </div>

    <!-- 2 Column Layout -->
    <div class="it-comp-layout">

        <!-- Left Column: Form & History -->
        <div class="it-comp-left">

            <form method="POST" action="{{ route('it_computation_generate') }}" id="compForm">
                @csrf

                <!-- Filter Row 1 -->
                <div class="filter-row-1">
                    <!-- Location -->
                    <div class="filter-group">
                        <label>Location</label>
                        <select name="location_id" class="form-select">
                            <option value="All" {{ $selectedLocation === 'All' ? 'selected' : '' }}>All Locations</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ $selectedLocation == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Cost Center -->
                    <div class="filter-group">
                        <label>Cost Center</label>
                        <select name="cost_center_id" class="form-select">
                            <option value="All" {{ $selectedCostCenter === 'All' ? 'selected' : '' }}>All Cost Centers</option>
                            @foreach($costCenters as $cc)
                                <option value="{{ $cc->id }}" {{ $selectedCostCenter == $cc->id ? 'selected' : '' }}>
                                    {{ $cc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Department -->
                    <div class="filter-group">
                        <label>Department</label>
                        <select name="department_id" class="form-select">
                            <option value="All" {{ $selectedDepartment === 'All' ? 'selected' : '' }}>All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ $selectedDepartment == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Filter Row 2 -->
                <div class="filter-row-2">
                    <!-- Month Selector -->
                    <div class="input-icon-group month-group">
                        <div class="icon-addon">
                            <i class="ri-calendar-line"></i>
                        </div>
                        <select name="month" class="input-field">
                            @php
                                $months = [
                                    'OCT-2026', 'SEP-2026', 'AUG-2026', 'JUL-2026',
                                    'JUN-2026', 'MAY-2026', 'APR-2026', 'MAR-2026',
                                    'FEB-2026', 'JAN-2026'
                                ];
                            @endphp
                            @foreach($months as $m)
                                <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>
                                    {{ $m }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Employee Selector -->
                    <div class="input-icon-group emp-group">
                        <div class="icon-addon">
                            <i class="ri-user-line"></i>
                        </div>
                        <select name="employee_id" class="input-field">
                            <option value="All" {{ $selectedEmployee === 'All' ? 'selected' : '' }}>All Employees</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $selectedEmployee == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Generate Button -->
                    <button type="submit" class="btn-generate">
                        <i class="ri-file-chart-line"></i> Generate
                    </button>
                </div>

            </form>

            <!-- Report History Section -->
            <div class="history-section">
                <h5 class="history-title">Report History</h5>

                <div class="table-wrap">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>DESCRIPTION</th>
                                <th style="width: 170px;">REQUESTED ON</th>
                                <th style="width: 90px; text-align: center;">DOWNLOAD</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $item)
                                <tr>
                                    <td>
                                        <span class="desc-text">{{ $item['description'] }}</span>
                                    </td>
                                    <td class="time-text">
                                        {{ $item['requested_on'] }}
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('it_computation_download', $item['id']) }}" class="btn-red-download" title="Download PDF">
                                            <i class="ri-arrow-down-line"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No recent report history found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="history-note">
                    <i class="ri-information-line"></i> Note: This history is retained for last 90 days only.
                </div>
            </div>

        </div>

        <!-- Right Column: About this report Card -->
        <div class="it-comp-right">
            <div class="about-card">
                <h5 class="about-title">About this report</h5>

                <p>
                    Income Computation Report gives you a detailed break-up of income tax calculated on an employee's salary during a month.
                </p>
                <p>
                    You can view bifurcation of salary in various heads, effect of income tax declarations (investments and others) on income tax.
                </p>
                <p>
                    This report shows total tax liability for the year. Deduction from salary in current month is based on months remaining in the current financial year.
                </p>

                <p class="mb-2">Consider this example:</p>

                <div class="example-item">
                    <div class="example-month">Month of April</div>
                    <div>Total Tax Liability: <span class="highlight-pink">INR 12,000</span></div>
                    <div>Tax to be deducted in April: 12,000 ÷ 12 = <span class="highlight-pink">INR 1,000</span></div>
                </div>

                <div class="example-item">
                    <div class="example-month">Month of May</div>
                    <div>Total Tax Liability: <span class="highlight-pink">INR 15,000</span> (Increase in salary or other income declaration)</div>
                    <div>Tax to be deducted in May: (15,000 - 1,000) ÷ 11 = <span class="highlight-pink">INR 1,273</span></div>
                </div>

                <p class="mt-3 text-muted">
                    And so on...
                </p>
            </div>
        </div>

    </div>

</div>

@endsection
