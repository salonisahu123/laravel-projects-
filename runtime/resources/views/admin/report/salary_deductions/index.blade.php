@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/salary-deductions.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="salary-deductions-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Salary Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>Salary Deductions</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Salary Deductions</h4>
        <p class="page-subtitle">
            Shows details of deductions applied to employee salary during a period.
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
            <label>Cost Center</label>
            <select id="costCenterSelect">
                <option value="All">All Cost Centers</option>
                @foreach($costCenters as $cc)
                    <option value="{{ $cc->id }}">{{ $cc->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-box">
            <label>Deduction</label>
            <select id="deductionSelect">
                <option value="All">- Select -</option>
                @foreach($deductionComponents as $ded)
                    <option value="{{ $ded->id }}">{{ $ded->name }}</option>
                @endforeach
            </select>
        </div>

    </div>

    <!-- Actions Row -->
    <div class="action-row">

        <div class="month-pill-container">
            <button type="button" class="month-nav-btn" id="prevMonth" title="Previous Month">
                <i class="ri-arrow-left-circle-line"></i>
            </button>

            <span class="month-pill-text" id="monthDisplay">OCT-2026</span>
            <input type="hidden" id="salaryMonth" value="{{ $month }}">

            <button type="button" class="month-nav-btn" id="nextMonth" title="Next Month">
                <i class="ri-arrow-right-circle-line"></i>
            </button>
        </div>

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
                    <th style="width: 100px;">CODE</th>
                    <th>EMPLOYEE NAME</th>
                    <th>DEPARTMENT</th>
                    <th>DESIGNATION</th>
                    <th class="text-end" style="width: 140px;">AMOUNT</th>
                </tr>
            </thead>

            <tbody id="salaryTableBody">
                <tr>
                    <td colspan="6" class="empty-cell">No records found</td>
                </tr>
            </tbody>

            <tfoot id="salaryTableFoot" style="display: none;">
                <tr>
                    <td colspan="5" class="text-end fw-bold">TOTAL:</td>
                    <td class="text-end fw-bold" id="totalAmountText" style="color: #133C5A;">0.00</td>
                </tr>
            </tfoot>
        </table>

    </div>

</div>

@endsection

@section('script')
<script>
    window.SALARY_DEDUCTIONS_DATA_URL = "{{ route('salary_deductions.data') }}";
    window.SALARY_DEDUCTIONS_EXPORT_URL = "{{ route('salary_deductions.export') }}";
</script>
<script src="{{ asset('assets/admin/js/salary-deductions.js') }}"></script>
@endsection