@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/rate-salary.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="rate-salary-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Salary Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>Rate Salary</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Rate Salary</h4>
        <p class="page-subtitle">
            Shows details of salary earned based on rate components.
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filters Row -->
    <div class="filter-row">

        <div class="filter-box">
            <label>Location</label>
            <select id="locationSelect">
                <option value="All">All Locations</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-box">
            <label>Department</label>
            <select id="departmentSelect">
                <option value="All">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-box">
            <label>Salary Component</label>
            <select id="componentSelect">
                <option value="All">- Select -</option>
                @foreach($salaryComponents as $comp)
                    <option value="{{ $comp->id }}">{{ $comp->name }}</option>
                @endforeach
            </select>
        </div>

    </div>

    <!-- Actions Row -->
    <div class="action-row">

        <div class="month-pill-container">
            <button type="button" class="month-nav-btn" id="prevMonth" title="Previous Month">
                <i class="ri-arrow-left-s-line"></i>
            </button>

            <span class="month-pill-text" id="monthDisplay">OCT-2026</span>
            <input type="hidden" id="salaryMonth" value="{{ $month }}">

            <button type="button" class="month-nav-btn" id="nextMonth" title="Next Month">
                <i class="ri-arrow-right-s-line"></i>
            </button>
        </div>

        <input type="text"
               id="employeeSearch"
               class="employee-search"
               placeholder="All Employees">

        <button type="button" class="view-btn" id="viewBtn">
            <i class="ri-table-line"></i>
            View
        </button>

        <button type="button" class="export-btn" id="exportBtn">
            <i class="ri-file-excel-2-line"></i>
            Export
        </button>

    </div>

    <!-- Table -->
    <div class="table-wrapper">

        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width: 50px;" class="text-center">SN</th>
                    <th>EMPLOYEE</th>
                    <th>DEPARTMENT</th>
                    <th>DESIGNATION</th>
                    <th class="text-end" style="width: 110px;">RATE</th>
                    <th class="text-end" style="width: 90px;">UNIT</th>
                    <th class="text-end" style="width: 120px;">AMOUNT</th>
                </tr>
            </thead>

            <tbody id="salaryTableBody">
                <tr>
                    <td colspan="7" class="empty-cell">No records found</td>
                </tr>
            </tbody>

            <tfoot id="salaryTableFoot" style="display: none;">
                <tr>
                    <td colspan="5" class="text-end fw-bold">TOTAL:</td>
                    <td class="text-end fw-bold" id="totalUnitsText">0.00</td>
                    <td class="text-end fw-bold" id="totalAmountText" style="color: #133C5A;">0.00</td>
                </tr>
            </tfoot>
        </table>

    </div>

</div>

@endsection

@section('script')
<script>
    window.RATE_SALARY_DATA_URL = "{{ route('rate_salary.data') }}";
    window.RATE_SALARY_EXPORT_URL = "{{ route('rate_salary.export') }}";
</script>
<script src="{{ asset('assets/admin/js/rate-salary.js') }}"></script>
@endsection