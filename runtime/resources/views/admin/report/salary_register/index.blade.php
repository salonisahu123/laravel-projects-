@extends('layouts.master')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/css/salary-register.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<style>
    /* Styling refinements matching Runtime HRMS cloud interface */
    .save-btn {
        background: #b04337 !important;
        color: #fff !important;
        border: none !important;
        border-radius: 6px !important;
        padding: 9px 24px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        cursor: pointer;
        transition: background 0.2s;
    }
    .save-btn:hover {
        background: #96352a !important;
    }
    .view-btn {
        background: #64748b !important;
        color: #fff !important;
        border: none !important;
        border-radius: 6px !important;
        height: 36px !important;
        padding: 0 16px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        cursor: pointer;
        transition: background 0.2s;
    }
    .view-btn:hover {
        background: #475569 !important;
    }
    .filter-btn {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        width: 36px !important;
        height: 36px !important;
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
        height: 36px;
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
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        outline: none;
        cursor: pointer;
        text-transform: uppercase;
    }
    .form-switch .form-check-input:checked {
        background-color: #b04337 !important;
        border-color: #b04337 !important;
    }
    .save-toast {
        display: none;
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #10b981;
        color: #fff;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 99999;
        align-items: center;
        gap: 8px;
    }
</style>

<div class="salary-summary-page">

    <div class="breadcrumb-text">
        <a href="{{ route('report') }}" style="color: inherit; text-decoration: none;">Reports</a> / Salary Reports / Salary Register
    </div>

    <div class="page-top">
        <div>
            <h4 class="page-title">Salary Register</h4>
            <p class="page-subtitle">
                View or download salary register for organization or for selected cost center, location and/or department
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <form id="salaryRegisterForm" method="GET" action="{{ route('salary_register.download') }}">
        <input type="hidden" name="format" id="downloadFormat" value="excel">
        <input type="hidden" name="form_submitted" value="1">

        {{-- Top Dynamic Filters --}}
        <div class="top-filter-grid">
            <div class="filter-group">
                <label>Business Unit</label>
                <select name="business_unit_id" class="filter-select">
                    <option value="">All Business Units</option>
                    @if(isset($businessUnits))
                        @foreach($businessUnits as $bu)
                            <option value="{{ $bu->id }}">{{ $bu->unit_name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="filter-group">
                <label>Location</label>
                <select name="location_id" class="filter-select">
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
                <select name="cost_center_id" class="filter-select">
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
                <select name="department_id" class="filter-select">
                    <option value="">All Departments</option>
                    @if(isset($departments))
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="filter-group">
                <label>Employee Tag</label>
                <select name="employee_tag" class="filter-select">
                    <option value="">None</option>
                </select>
            </div>
        </div>

        {{-- Month Navigator, Search, and Download Action Buttons --}}
        <div class="filter-row">
            <button type="button" class="filter-btn" id="prevMonth" title="Previous Month">
                <i class="ri-arrow-left-s-line"></i>
            </button>

            <div class="month-pill-container">
                <i class="ri-time-line"></i>
                <input type="month" name="month" id="salaryMonth" value="{{ $month ?? '2026-09' }}">
            </div>

            <button type="button" class="filter-btn" id="nextMonth" title="Next Month">
                <i class="ri-arrow-right-s-line"></i>
            </button>

            <input type="text" name="search" id="searchEmployee" class="employee-input" placeholder="All Employees">

            <button type="button" class="view-btn" id="btnDownloadPdf">
                <i class="ri-download-2-line"></i> Download (PDF)
            </button>

            <button type="button" class="view-btn" id="btnDownloadExcel">
                <i class="ri-file-excel-2-line"></i> Download (EXCEL)
            </button>
        </div>

        {{-- Report Options Card --}}
        <div class="report-options-card">

            <div class="report-options-title">
                <i class="ri-filter-3-line"></i>
                Report Options
            </div>

            <hr>

            <div class="records-row">
                <div>
                    <h6>Records to Include</h6>

                    <div class="record-checks">
                        <div class="form-check form-switch">
                            <input class="form-check-input record-type-switch" type="checkbox" id="allRecordsSwitch" {{ ($savedOptions['record_type'] ?? '') == 'all' ? 'checked' : '' }}>
                            <label class="form-check-label" for="allRecordsSwitch">All Records</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input record-type-switch" type="checkbox" id="activeRecordsSwitch" {{ ($savedOptions['record_type'] ?? 'active') == 'active' ? 'checked' : '' }}>
                            <label class="form-check-label" for="activeRecordsSwitch">Active Records</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input record-type-switch" type="checkbox" id="inactiveRecordsSwitch" {{ ($savedOptions['record_type'] ?? '') == 'inactive' ? 'checked' : '' }}>
                            <label class="form-check-label" for="inactiveRecordsSwitch">Inactive Records</label>
                        </div>

                        {{-- Hidden real field --}}
                        <input type="hidden" name="record_type" id="hiddenRecordType" value="{{ $savedOptions['record_type'] ?? 'active' }}">
                    </div>
                </div>

                <div class="form-check form-switch hold-check">
                    <input class="form-check-input" type="checkbox" name="exclude_hold" id="excludeHold" value="1" {{ !empty($savedOptions['exclude_hold']) ? 'checked' : '' }}>
                    <label class="form-check-label" for="excludeHold">Exclude HOLD Salary</label>
                </div>
            </div>

            <div class="checkbox-grid">

                {{-- Column 1: Basic Details & Extra Info --}}
                <div class="check-column">
                    <h6>Basic Details</h6>

                    @php
                        $basic = [
                            ['Employee Code', 'empCode', !empty($savedOptions['empCode'])],
                            ['Employee Name', 'empName', !empty($savedOptions['empName'])],
                            ['Gender', 'gender', !empty($savedOptions['gender'])],
                            ['Date of Birth', 'dob', !empty($savedOptions['dob'])],
                            ['Date of Joining', 'doj', !empty($savedOptions['doj'])],
                            ['Date of Exit', 'exitDate', !empty($savedOptions['exitDate'])],
                            ['Salary Units', 'salaryUnits', !empty($savedOptions['salaryUnits'])],
                        ];
                    @endphp

                    @foreach($basic as $item)
                        <div class="form-check form-check-primary mb-2">
                            <input class="form-check-input" type="checkbox" name="{{ $item[1] }}" id="{{ $item[1] }}" value="1" {{ $item[2] ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $item[1] }}">{{ $item[0] }}</label>
                        </div>
                    @endforeach

                    <h6 class="mt-3">Extra Info</h6>

                    @for($i = 1; $i <= 5; $i++)
                        <div class="form-check form-check-primary mb-2">
                            <input class="form-check-input" type="checkbox" name="extra{{ $i }}" id="extra{{ $i }}" value="1" {{ !empty($savedOptions['extra'.$i]) ? 'checked' : '' }}>
                            <label class="form-check-label" for="extra{{ $i }}">Other Info {{ $i }}</label>
                        </div>
                    @endfor
                </div>

                {{-- Column 2: Personal Details --}}
                <div class="check-column">
                    <h6>Personal Details</h6>

                    @php
                        $personal = [
                            ['ESI IP Number', 'esi', !empty($savedOptions['esi'])],
                            ['PF UAN Number', 'uan', !empty($savedOptions['uan'])],
                            ['Income Tax PAN', 'pan', !empty($savedOptions['pan'])],
                            ['Aadhar Number', 'aadhar', !empty($savedOptions['aadhar'])],
                            ['Office E-Mail', 'email', !empty($savedOptions['email'])],
                            ['Mobile Phone', 'mobile', !empty($savedOptions['mobile'])],
                            ['Bank Name', 'bankName', !empty($savedOptions['bankName'])],
                            ['Bank IFSC', 'ifsc', !empty($savedOptions['ifsc'])],
                            ['Bank Account', 'account', !empty($savedOptions['account'])],
                        ];
                    @endphp

                    @foreach($personal as $item)
                        <div class="form-check form-check-primary mb-2">
                            <input class="form-check-input" type="checkbox" name="{{ $item[1] }}" id="{{ $item[1] }}" value="1" {{ $item[2] ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $item[1] }}">{{ $item[0] }}</label>
                        </div>
                    @endforeach
                </div>

                {{-- Column 3: Attendance --}}
                <div class="check-column">
                    <h6>Attendance</h6>

                    @php
                        $attendance = [
                            ['Total Days', 'totalDays', !empty($savedOptions['totalDays'])],
                            ['Presents', 'presents', !empty($savedOptions['presents'])],
                            ['Absents', 'absents', !empty($savedOptions['absents'])],
                            ['Week Offs', 'weekOffs', !empty($savedOptions['weekOffs'])],
                            ['Holidays', 'holidays', !empty($savedOptions['holidays'])],
                            ['Extra Days', 'extraDays', !empty($savedOptions['extraDays'])],
                            ['Arrear Days', 'arrearDays', !empty($savedOptions['arrearDays'])],
                            ['Overtime Days', 'overtimeDays', !empty($savedOptions['overtimeDays'])],
                            ['Leave Breakup', 'leaveBreakup', !empty($savedOptions['leaveBreakup'])],
                            ['Paid Leaves', 'paidLeaves', !empty($savedOptions['paidLeaves'])],
                            ['Unpaid Leaves', 'unpaidLeaves', !empty($savedOptions['unpaidLeaves'])],
                            ['Payable Days', 'payableDays', !empty($savedOptions['payableDays'])],
                            ['Unpaid Days', 'unpaidDays', !empty($savedOptions['unpaidDays'])],
                        ];
                    @endphp

                    @foreach($attendance as $item)
                        <div class="form-check form-check-primary mb-2">
                            <input class="form-check-input" type="checkbox" name="{{ $item[1] }}" id="{{ $item[1] }}" value="1" {{ $item[2] ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $item[1] }}">{{ $item[0] }}</label>
                        </div>
                    @endforeach
                </div>

                {{-- Column 4: Work Profile, Excel Only Info, Summarization --}}
                <div class="check-column">
                    <h6>Work Profile</h6>

                    @php
                        $work = [
                            ['Location', 'location', !empty($savedOptions['location'])],
                            ['Cost Center', 'costCenter', !empty($savedOptions['costCenter'])],
                            ['Department', 'department', !empty($savedOptions['department'])],
                            ['Designation', 'designation', !empty($savedOptions['designation'])],
                        ];
                    @endphp

                    @foreach($work as $item)
                        <div class="form-check form-check-primary mb-2">
                            <input class="form-check-input" type="checkbox" name="{{ $item[1] }}" id="{{ $item[1] }}" value="1" {{ $item[2] ? 'checked' : '' }}>
                            <label class="form-check-label" for="{{ $item[1] }}">{{ $item[0] }}</label>
                        </div>
                    @endforeach

                    <h6 class="mt-3">Excel Only Info</h6>

                    <div class="form-check form-check-primary mb-2">
                        <input class="form-check-input" type="checkbox" name="ctc" id="ctc" value="1" {{ !empty($savedOptions['ctc']) ? 'checked' : '' }}>
                        <label class="form-check-label" for="ctc">Show CTC</label>
                    </div>

                    <div class="form-check form-check-primary mb-2">
                        <input class="form-check-input" type="checkbox" name="timeStrikes" id="timeStrikes" value="1" {{ !empty($savedOptions['timeStrikes']) ? 'checked' : '' }}>
                        <label class="form-check-label" for="timeStrikes">Show Time Strikes</label>
                    </div>

                    <h6 class="mt-3">Summarization</h6>

                    <div class="form-check form-check-primary mb-2">
                        <input class="form-check-input" type="checkbox" name="summarizeSalary" id="summarizeSalary" value="1" {{ !empty($savedOptions['summarizeSalary']) ? 'checked' : '' }}>
                        <label class="form-check-label" for="summarizeSalary">Summarize Salary</label>
                    </div>

                    <div class="form-check form-check-primary mb-2">
                        <input class="form-check-input" type="checkbox" name="summarizeDeduction" id="summarizeDeduction" value="1" {{ !empty($savedOptions['summarizeDeduction']) ? 'checked' : '' }}>
                        <label class="form-check-label" for="summarizeDeduction">Summarize Deductions</label>
                    </div>
                </div>

            </div>

            {{-- Rounding & Pagination --}}
            <div class="rounding-row">
                <div class="filter-group small-filter">
                    <label>Amount Rounding</label>
                    <select name="amount_rounding" class="filter-select">
                        <option value="0" {{ ($savedOptions['amount_rounding'] ?? '0') == '0' ? 'selected' : '' }}>0 decimals</option>
                        <option value="2" {{ ($savedOptions['amount_rounding'] ?? '0') == '2' ? 'selected' : '' }}>2 decimals</option>
                    </select>
                </div>

                <div class="filter-group small-filter">
                    <label>Unit Rounding</label>
                    <select name="unit_rounding" class="filter-select">
                        <option value="0" {{ ($savedOptions['unit_rounding'] ?? '0') == '0' ? 'selected' : '' }}>0 decimals</option>
                        <option value="2" {{ ($savedOptions['unit_rounding'] ?? '0') == '2' ? 'selected' : '' }}>2 decimals</option>
                    </select>
                </div>

                <div class="filter-group small-filter">
                    <label>Records Per Page</label>
                    <input type="text" name="records_per_page" class="filter-select" value="{{ $savedOptions['records_per_page'] ?? '8' }}">
                </div>
            </div>

            {{-- Save button --}}
            <div class="save-area">
                <button type="button" class="save-btn" id="btnSaveOptions">
                    <i class="ri-save-line"></i> Save
                </button>
            </div>

        </div>
    </form>

    {{-- Toast feedback message --}}
    <div id="saveToast" class="save-toast">
        <i class="ri-checkbox-circle-fill"></i>
        <span>Report options saved successfully!</span>
    </div>

</div>

@endsection

@section('script')
<script>
    window.SAVE_OPTIONS_URL = "{{ route('salary_register.save_options') }}";
    window.CSRF_TOKEN = "{{ csrf_token() }}";
</script>
<script src="{{ asset('assets/admin/js/salary-register.js') }}"></script>
@endsection