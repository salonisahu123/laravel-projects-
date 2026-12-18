@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/variable-salary.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="salary-variable-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Salary Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>Variable Salary</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Variable Salary</h4>
        <p class="page-subtitle">
            Shows details of variable salary components during a period.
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
               placeholder="Search employee">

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
                    <th style="width: 60px;" class="text-center">SN</th>
                    <th>EMPLOYEE</th>
                    <th>DESIGNATION</th>
                    <th class="text-end" style="width: 140px;">AMOUNT</th>
                </tr>
            </thead>

            <tbody id="salaryTableBody">
                <tr>
                    <td colspan="4" class="empty-cell">No records found</td>
                </tr>
            </tbody>

            <tfoot id="salaryTableFoot" style="display: none;">
                <tr>
                    <td colspan="3" class="text-end fw-bold">TOTAL:</td>
                    <td class="text-end fw-bold" id="totalAmountText" style="color: #133C5A;">0.00</td>
                </tr>
            </tfoot>
        </table>

    </div>

</div>

@endsection

@section('script')
<script>
    window.VARIABLE_SALARY_DATA_URL = "{{ route('variable_salary.data') }}";
    window.VARIABLE_SALARY_EXPORT_URL = "{{ route('variable_salary.export') }}";
</script>
<script src="{{ asset('assets/admin/js/variable-salary.js') }}"></script>
@endsection