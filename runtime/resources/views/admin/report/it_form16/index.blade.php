@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/it-form16.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="it-form16-page">

    <!-- Top Row: Breadcrumb -->
    <div class="page-top-bar" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="breadcrumb-container">
            <a href="{{ route('report') }}" class="breadcrumb-back">
                <i class="ri-arrow-left-s-line"></i> Reports
            </a>
            <span class="breadcrumb-sep">/</span>
            <span>Statutory Reports</span>
            <span class="breadcrumb-sep">/</span>
            <span>Income Tax FORM-16</span>
        </div>
        <a href="{{ route('report') }}" class="btn-back-reports"><i class="ri-arrow-left-line"></i> Back to Reports</a>
    </div>

    <!-- Header -->
    <div class="page-head">
        <h4 class="page-title">Income Tax FORM-16</h4>
        <p class="page-subtitle">
            Download income tax FORM-16 for a financial year.
        </p>
    </div>

    <!-- 2 Column Layout -->
    <div class="it-form16-layout">

        <!-- Left Column: Form & History -->
        <div class="it-form16-left">

            <form method="POST" action="{{ route('it_form16_generate') }}" id="form16Form">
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

                <!-- Filter Row 2: Financial Year & Date of Issue -->
                <div class="filter-row-2">
                    <div class="filter-group">
                        <label>Financial Year</label>
                        <div class="input-icon-group">
                            <div class="icon-addon">
                                <i class="ri-calendar-line"></i>
                            </div>
                            <select name="financial_year" class="input-field">
                                @foreach($financialYears as $fy)
                                    <option value="{{ $fy }}" {{ $selectedFy === $fy ? 'selected' : '' }}>
                                        {{ $fy }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="filter-group">
                        <label>Date of Issue</label>
                        <div class="input-icon-group">
                            <div class="icon-addon">
                                <i class="ri-calendar-line"></i>
                            </div>
                            <input type="text" name="date_of_issue" value="{{ $dateOfIssue }}" class="input-field" placeholder="DD-MM-YYYY">
                        </div>
                    </div>
                </div>

                <!-- Filter Row 3: Employee Selector & Action Buttons -->
                <div class="filter-row-3">
                    <div class="emp-select-box">
                        <select name="employee_id" class="form-select">
                            <option value="All" {{ $selectedEmployee === 'All' ? 'selected' : '' }}>All Employees</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $selectedEmployee == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-slate">
                        <i class="ri-file-chart-line"></i> Generate
                    </button>

                    <button type="submit" formaction="{{ route('it_form16_email') }}" class="btn-slate">
                        <i class="ri-at-line"></i> Send by E-Mail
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
                                        <a href="{{ route('it_form16_download', $item['id']) }}" class="btn-red-download" title="Download FORM-16">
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

        <!-- Right Column: About Income Tax FORM-16 Card -->
        <div class="it-form16-right">
            <div class="about-card">
                <h5 class="about-title">About Income Tax FORM-16</h5>

                <ul class="about-list">
                    <li>FORM-16/ 16A is the certificate of deduction of tax at source and issued on deduction of tax by the employer on behalf of the employees.</li>
                    <li>These certificates provide details of TDS / TCS for various transactions between deductor and deductee.</li>
                    <li>You can view bifurcation of salary in various heads, effect of income tax declarations (investments and others) on income tax.</li>
                    <li>This certificate should be downloaded after the payroll processing is finished for the last month of the fiscal year i.e. MARCH.</li>
                </ul>

                <div class="important-section">
                    <div class="important-header">
                        <span class="important-title">FORM-16 Generated from Runtime HRMS</span>
                        <span class="badge-important">Important</span>
                    </div>

                    <ul class="about-list">
                        <li>FORM-16 generated from Runtime HRMS is for reference purpose only.</li>
                        <li>This form/document should not be used as a legal document to apply for loans or submit as income proof.</li>
                        <li>To download actual FORM-16 based on TDS deposited, visit the <a href="https://www.tdscpc.gov.in" target="_blank" class="traces-link">TRACES website <i class="ri-external-link-line"></i></a>.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
