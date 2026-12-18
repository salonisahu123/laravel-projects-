@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/tds-return.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="tds-return-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>TDS Return</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">TDS Return</h4>
        <p class="page-subtitle">
            Download Quarterly TDS return for tax deducted during a quarter.
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('tds_return_generate') }}" id="tdsReturnForm">
        @csrf

        <!-- Section 1: TDS Return Details -->
        <div class="tds-card">
            <h5 class="section-title">TDS Return Details</h5>

            <div class="form-grid">
                <!-- Return Period -->
                <div class="form-row">
                    <label class="form-label">Return Period <span class="req">*</span></label>
                    <div class="form-inputs split-2">
                        <select name="year" id="selectYear" class="form-control" onchange="updateQuarterMonths()">
                            @foreach($years as $yr)
                                <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>

                        <select name="quarter" id="selectQuarter" class="form-control" onchange="updateQuarterMonths()">
                            @foreach($quarters as $qKey => $qName)
                                <option value="{{ $qKey }}" {{ $selectedQuarter == $qKey ? 'selected' : '' }}>{{ $qName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Regular 24Q -->
                <div class="form-row">
                    <label class="form-label">Regular 24Q for previous period <span class="req">*</span></label>
                    <div class="form-inputs">
                        <select name="regular_24q" class="form-control">
                            <option value="Yes" selected>Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>

                <!-- Token No. -->
                <div class="form-row">
                    <label class="form-label">Token No. <span class="req">*</span></label>
                    <div class="form-inputs">
                        <input type="text" name="token_no" class="form-control" placeholder="Past Previous Regular 24Q">
                    </div>
                </div>

                <!-- Change in employer Address -->
                <div class="form-row">
                    <label class="form-label">Change in employer Address <span class="req">*</span></label>
                    <div class="form-inputs">
                        <select name="change_employer_address" class="form-control">
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>

                <!-- Change in Responsible Person Address -->
                <div class="form-row">
                    <label class="form-label">Change in Responsible Person Address <span class="req">*</span></label>
                    <div class="form-inputs">
                        <select name="change_responsible_address" class="form-control">
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Challan Details -->
        <div class="tds-card">
            <h5 class="section-title">Challan Details</h5>

            <div class="challan-grid">
                <!-- Column Headers -->
                <div class="challan-row challan-head">
                    <div class="col-label"></div>
                    <div class="col-month" id="headerMonth1">Month 1</div>
                    <div class="col-month" id="headerMonth2">Month 2</div>
                    <div class="col-month" id="headerMonth3">Month 3</div>
                </div>

                <!-- Select Period -->
                <div class="challan-row">
                    <div class="col-label">Select Period <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <select name="period_{{ $m }}" class="form-control month-period-select" id="periodSelect{{ $m }}">
                                <option value="{{ $monthPeriods[$m] }}">{{ $monthPeriods[$m] }}</option>
                            </select>
                            <label class="nil-checkbox">
                                <input type="checkbox" name="nil_tax_{{ $m }}" value="1">
                                <span>Nil Tax Return <i class="ri-question-line" title="Select if no tax was deducted for this month"></i></span>
                            </label>
                        </div>
                    @endfor
                </div>

                <!-- Deposit by Book Entry -->
                <div class="challan-row">
                    <div class="col-label">Deposit by Book Entry <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <select name="book_entry_{{ $m }}" class="form-control">
                                <option value="No" selected>No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                    @endfor
                </div>

                <!-- Challan Serial No. -->
                <div class="challan-row">
                    <div class="col-label">Challan Serial No. <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="text" name="challan_serial_{{ $m }}" class="form-control" placeholder="Challan Serial No.">
                        </div>
                    @endfor
                </div>

                <!-- Minor Head of Challan -->
                <div class="challan-row">
                    <div class="col-label">Minor Head of Challan <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <select name="minor_head_{{ $m }}" class="form-control">
                                <option value="200" selected>TDS payable by taxpayer</option>
                                <option value="400">TDS regular assessment</option>
                            </select>
                        </div>
                    @endfor
                </div>

                <!-- Bank Branch Code OR Form 24G Receipt Number -->
                <div class="challan-row">
                    <div class="col-label">Bank Branch Code OR<br>Form 24G Receipt Number <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="text" name="bsr_code_{{ $m }}" class="form-control" placeholder="7 Digits BSR Code">
                        </div>
                    @endfor
                </div>

                <!-- Date of Challan / Transfer Voucher -->
                <div class="challan-row">
                    <div class="col-label">Date of Challan / Transfer Voucher <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <div class="date-icon-box">
                                <input type="text" name="challan_date_{{ $m }}" class="form-control" placeholder="dd-mm-yyyy">
                                <i class="ri-calendar-line"></i>
                            </div>
                        </div>
                    @endfor
                </div>

                <!-- Date of Payment -->
                <div class="challan-row">
                    <div class="col-label">Date of Payment <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <div class="date-icon-box">
                                <input type="text" name="payment_date_{{ $m }}" class="form-control" placeholder="dd-mm-yyyy">
                                <i class="ri-calendar-line"></i>
                            </div>
                        </div>
                    @endfor
                </div>

                <!-- Date of Tax Deduction -->
                <div class="challan-row">
                    <div class="col-label">Date of Tax Deduction <span class="req">*</span> <i class="ri-question-line" title="Date on which tax was deducted"></i></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <div class="date-icon-box">
                                <input type="text" name="deduction_date_{{ $m }}" class="form-control" placeholder="dd-mm-yyyy">
                                <i class="ri-calendar-line"></i>
                            </div>
                        </div>
                    @endfor
                </div>

                <!-- Income Tax -->
                <div class="challan-row">
                    <div class="col-label">Income Tax <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="number" step="0.01" name="income_tax_{{ $m }}" id="taxInput{{ $m }}" class="form-control" value="0">
                            <a href="javascript:void(0)" class="payroll-link" onclick="fillPayroll({{ $m }}, 'tax', {{ $payrollTds[$m]['tax'] }})">As per payroll <i class="ri-arrow-right-line"></i></a>
                        </div>
                    @endfor
                </div>

                <!-- Surcharge -->
                <div class="challan-row">
                    <div class="col-label">Surcharge <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="number" step="0.01" name="surcharge_{{ $m }}" id="surchargeInput{{ $m }}" class="form-control" value="0">
                            <a href="javascript:void(0)" class="payroll-link" onclick="fillPayroll({{ $m }}, 'surcharge', {{ $payrollTds[$m]['surcharge'] }})">As per payroll <i class="ri-arrow-right-line"></i></a>
                        </div>
                    @endfor
                </div>

                <!-- Cess -->
                <div class="challan-row">
                    <div class="col-label">Cess <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="number" step="0.01" name="cess_{{ $m }}" id="cessInput{{ $m }}" class="form-control" value="0">
                            <a href="javascript:void(0)" class="payroll-link" onclick="fillPayroll({{ $m }}, 'cess', {{ $payrollTds[$m]['cess'] }})">As per payroll <i class="ri-arrow-right-line"></i></a>
                        </div>
                    @endfor
                </div>

                <!-- Interest -->
                <div class="challan-row">
                    <div class="col-label">Interest <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="number" step="0.01" name="interest_{{ $m }}" class="form-control" value="0">
                        </div>
                    @endfor
                </div>

                <!-- Others -->
                <div class="challan-row">
                    <div class="col-label">Others <span class="req">*</span></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="number" step="0.01" name="others_{{ $m }}" class="form-control" value="0">
                        </div>
                    @endfor
                </div>

                <!-- Fee -->
                <div class="challan-row">
                    <div class="col-label">Fee <span class="req">*</span> <i class="ri-question-line" title="Late filing fee under section 234E"></i></div>
                    @for($m = 1; $m <= 3; $m++)
                        <div class="col-month">
                            <input type="number" step="0.01" name="fee_{{ $m }}" class="form-control" value="0">
                        </div>
                    @endfor
                </div>

            </div>
        </div>

        <!-- Action Button -->
        <div class="action-footer">
            <button type="submit" class="btn-generate-return">
                <i class="ri-file-download-line"></i> Generate Return
            </button>
        </div>

    </form>

</div>

<script>
function fillPayroll(monthIndex, type, value) {
    if (type === 'tax') {
        document.getElementById('taxInput' + monthIndex).value = value;
    } else if (type === 'surcharge') {
        document.getElementById('surchargeInput' + monthIndex).value = value;
    } else if (type === 'cess') {
        document.getElementById('cessInput' + monthIndex).value = value;
    }
}

function updateQuarterMonths() {
    const q = document.getElementById('selectQuarter').value;
    const y = parseInt(document.getElementById('selectYear').value) || 2026;

    const quarterMap = {
        'Q1': ['Apr', 'May', 'Jun'],
        'Q2': ['Jul', 'Aug', 'Sep'],
        'Q3': ['Oct', 'Nov', 'Dec'],
        'Q4': ['Jan', 'Feb', 'Mar']
    };

    const months = quarterMap[q] || quarterMap['Q2'];

    for (let i = 1; i <= 3; i++) {
        const yr = (q === 'Q4') ? (y + 1) : y;
        const text = months[i - 1] + '-' + yr;
        const sel = document.getElementById('periodSelect' + i);
        if (sel) {
            sel.innerHTML = '<option value="' + text + '">' + text + '</option>';
        }
    }
}
</script>

@endsection
