@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/overtime-register.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<style>
    .view-btn,
    .download-btn {
        background: #64748b !important;
        color: #fff !important;
        border: none !important;
        border-radius: 6px !important;
        height: 38px !important;
        padding: 0 16px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        cursor: pointer;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        transition: background 0.2s;
    }
    .view-btn:hover,
    .download-btn:hover {
        background: #475569 !important;
    }
    .filter-btn {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        width: 38px !important;
        height: 38px !important;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .filter-btn:hover {
        background: #e2e8f0 !important;
    }
    .month-pill-container {
        display: inline-flex;
        align-items: center;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        height: 38px;
        padding: 0 10px;
        gap: 6px;
    }
    .month-pill-container i {
        color: #64748b;
        font-size: 15px;
    }
    .month-pill-container input[type="month"] {
        border: none;
        background: transparent;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        outline: none;
        cursor: pointer;
        text-transform: uppercase;
    }
    .employee-cell {
        display: flex;
        flex-direction: column;
    }
    .employee-name {
        font-weight: 600;
        color: #0f172a;
        font-size: 13px;
        text-transform: capitalize;
    }
    .employee-code {
        font-size: 11px;
        color: #64748b;
        margin-top: 1px;
    }
    .deputation-cell {
        display: flex;
        flex-direction: column;
        gap: 2px;
        font-size: 12px;
    }
    .deputation-loc {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #1e293b;
        font-weight: 500;
    }
    .deputation-loc i {
        color: #ef4444;
        font-size: 13px;
    }
    .deputation-dept {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #64748b;
    }
    .deputation-dept i {
        color: #94a3b8;
        font-size: 13px;
    }
    .report-table tbody tr:hover {
        background: #f8fafc;
    }
    .total-row td {
        font-weight: 700 !important;
        background-color: #f1f5f9 !important;
        border-top: 2px solid #cbd5e1 !important;
        color: #0f172a !important;
    }
</style>

<div class="overtime-page">

    <div class="breadcrumb-text">
        <a href="{{ route('report') }}" style="color: inherit; text-decoration: none;">Reports</a> / Salary Reports / Overtime Register
    </div>

    <div class="page-head">
        <div>
            <h4 class="page-title">Overtime Register</h4>
            <p class="page-subtitle">
                Report showing overtime hours earned by employee(s) during a period.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    {{-- Top Filter Grid --}}
    <div class="filter-grid">
        <div class="filter-group">
            <label>Location</label>
            <select class="filter-select" id="locationFilter">
                <option value="">All Locations</option>
                @if(isset($locations))
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                    @endforeach
                @endif
            </select>
        </div>

        <div class="filter-group">
            <label>Cost Center</label>
            <select class="filter-select" id="costCenterFilter">
                <option value="">All Cost Centers</option>
                @if(isset($costCenters))
                    @foreach($costCenters as $cc)
                        <option value="{{ $cc->id }}">{{ $cc->name }}</option>
                    @endforeach
                @endif
            </select>
        </div>

        <div class="filter-group">
            <label>Department</label>
            <select class="filter-select" id="departmentFilter">
                <option value="">All Departments</option>
                @if(isset($departments))
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    {{-- Toggle Switches --}}
    <div class="toggle-row">
        <label class="switch-item">
            <input type="checkbox" id="includeInactive">
            <span class="slider"></span>
            <span>Include Inactive Employees</span>
        </label>

        <label class="switch-item">
            <input type="checkbox" id="includeZero">
            <span class="slider"></span>
            <span>Include Zero Records</span>
        </label>

        <label class="switch-item">
            <input type="checkbox" id="detailedReport">
            <span class="slider"></span>
            <span>Detailed Report</span>
        </label>
    </div>

    {{-- Month Navigator, Search, and Action Buttons --}}
    <div class="action-row">
        <button type="button" class="filter-btn" id="prevMonth" title="Previous Month">
            <i class="ri-arrow-left-s-line"></i>
        </button>

        <div class="month-pill-container">
            <i class="ri-time-line"></i>
            <input type="month" class="month-box" id="salaryMonth" value="{{ $month ?? '2026-09' }}">
        </div>

        <button type="button" class="filter-btn" id="nextMonth" title="Next Month">
            <i class="ri-arrow-right-s-line"></i>
        </button>

        <input type="text" class="employee-input" id="employeeSearch" placeholder="All Employees">

        <button type="button" class="view-btn" id="btnView">
            <i class="ri-table-line"></i> View
        </button>

        <button type="button" class="download-btn" id="btnDownload">
            <i class="ri-download-2-line"></i> Download
        </button>
    </div>

    {{-- Table Wrap --}}
    <div class="report-table-wrap">
        <table class="report-table" id="overtimeTable">
            <thead id="tableHead">
                <tr>
                    <th class="sn-col">SN</th>
                    <th>EMPLOYEE</th>
                    <th>DEPUTATION</th>
                    <th class="text-right">HRS</th>
                    <th class="text-right">DAYS</th>
                    <th class="text-right">AMOUNT</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr class="empty-row">
                    <td colspan="6" style="text-align: center; color: #94a3b8; padding: 40px 10px;">
                        Click <strong>View</strong> to load overtime records for the selected period.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

@endsection

@section('script')
<script>
    window.OVERTIME_DATA_URL = "{{ route('overtime_register.data') }}";
    window.OVERTIME_EXPORT_URL = "{{ route('overtime_register.export') }}";
</script>
<script src="{{ asset('assets/admin/js/overtime-register.js') }}"></script>
@endsection