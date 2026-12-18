<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Salary Slips - {{ $monthDisplay }}</title>
    <style>
        @page {
            margin: 10mm 12mm 10mm 12mm;
            size: a4 portrait;
        }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 8.5px;
            color: #1e293b;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .payslip-wrapper {
            width: 100%;
            border: 1px solid #94a3b8;
            padding: 12px;
            box-sizing: border-box;
            background: #fff;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #133C5A;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .company-title {
            font-size: 15px;
            font-weight: bold;
            color: #133C5A;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .payslip-title {
            font-size: 11px;
            font-weight: bold;
            color: #334155;
            margin-top: 3px;
        }
        .provisional-badge {
            display: inline-block;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 8px;
            font-weight: bold;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid #f87171;
            margin-top: 4px;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .info-table td {
            padding: 3px 5px;
            font-size: 8.5px;
            vertical-align: top;
            border-bottom: 1px dotted #e2e8f0;
        }
        .label {
            color: #64748b;
            font-weight: 600;
            width: 23%;
        }
        .val {
            color: #0f172a;
            font-weight: 500;
            width: 27%;
        }
        .section-header {
            background-color: #133C5A;
            color: #ffffff;
            font-weight: bold;
            font-size: 8.5px;
            padding: 4px 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .att-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            text-align: center;
        }
        .att-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            border: 1px solid #cbd5e1;
            padding: 4px 2px;
            font-size: 8px;
        }
        .att-table td {
            border: 1px solid #cbd5e1;
            padding: 4px 2px;
            font-size: 8.5px;
        }
        .sal-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .sal-table th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: bold;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            font-size: 8.5px;
        }
        .sal-table td {
            padding: 4px 6px;
            border: 1px solid #cbd5e1;
            font-size: 8.5px;
        }
        .total-row td {
            background-color: #f8fafc;
            font-weight: bold;
            border-top: 1.5px solid #133C5A;
        }
        .net-pay-box {
            background-color: #f8fafc;
            border: 1.5px solid #133C5A;
            padding: 8px 12px;
            margin-bottom: 10px;
        }
        .net-pay-amount {
            font-size: 12px;
            font-weight: bold;
            color: #133C5A;
        }
        .net-pay-words {
            font-size: 8.5px;
            color: #334155;
            margin-top: 2px;
            font-style: italic;
        }
        .disclaimer-box {
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
            margin-top: 8px;
            font-size: 7.5px;
            color: #64748b;
        }
        .footer-note {
            text-align: center;
            font-size: 7.5px;
            color: #94a3b8;
            margin-top: 10px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    @php
        $count = count($slipList);
        $amtDec = isset($options['amount_rounding']) ? (int)$options['amount_rounding'] : 0;
        $unitDec = isset($options['unit_rounding']) ? (int)$options['unit_rounding'] : 0;
        $disclaimerText = !empty($options['disclaimer']) ? $options['disclaimer'] : 'This text will be printed at the bottom of each salary slip';
    @endphp

    @foreach($slipList as $index => $slip)
    <div class="payslip-wrapper" style="{{ $index < $count - 1 ? 'page-break-after: always;' : '' }}">
        
        {{-- Company Header --}}
        <table class="header-table" style="border:none;">
            <tr style="border:none;">
                <td style="border:none; width:70%; vertical-align:middle;">
                    <div class="company-title">{{ $business?->business_name ?? 'Company Name' }}</div>
                    <div class="payslip-title">Payslip for the month of <strong>{{ $monthDisplay }}</strong></div>
                    <div class="provisional-badge">Provisional Payslip</div>
                </td>
                <td style="border:none; width:30%; text-align:right; vertical-align:middle;">
                    <div style="font-size: 8px; color: #64748b;">
                        Generated: {{ date('d-M-Y') }}<br>
                        Ref: {{ $slip['code'] }}
                    </div>
                </td>
            </tr>
        </table>

        {{-- Employee Details --}}
        <div class="section-header">Employee Information</div>
        <table class="info-table">
            <tr>
                <td class="label">Employee Code</td>
                <td class="val">: <strong>{{ $slip['code'] }}</strong></td>
                <td class="label">Designation</td>
                <td class="val">: {{ $slip['designation'] }}</td>
            </tr>
            <tr>
                <td class="label">Employee Name</td>
                <td class="val">: <strong>{{ $slip['name'] }}</strong></td>
                <td class="label">Department</td>
                <td class="val">: {{ $slip['department'] }}</td>
            </tr>
            <tr>
                <td class="label">Date of Joining</td>
                <td class="val">: {{ $slip['doj'] }}</td>
                <td class="label">Location</td>
                <td class="val">: {{ $slip['location'] }}</td>
            </tr>
            @if(!empty($options['dob']))
            <tr>
                <td class="label">Date of Birth</td>
                <td class="val">: {{ $slip['dob'] }}</td>
                <td class="label">Cost Center</td>
                <td class="val">: {{ $slip['cost_center'] }}</td>
            </tr>
            @endif
            @if(!empty($options['account']) || !empty($options['pan']) || !empty($options['bankName']))
            <tr>
                <td class="label">Bank Name</td>
                <td class="val">: {{ $slip['bank_name'] }}</td>
                <td class="label">Bank A/C No.</td>
                <td class="val">: {{ $slip['account'] }}</td>
            </tr>
            <tr>
                <td class="label">Bank IFSC</td>
                <td class="val">: {{ $slip['ifsc'] }}</td>
                <td class="label">Income Tax PAN</td>
                <td class="val">: {{ $slip['pan'] }}</td>
            </tr>
            @endif
            @if(!empty($options['uan']) || !empty($options['esi']))
            <tr>
                <td class="label">PF UAN</td>
                <td class="val">: {{ $slip['uan'] }}</td>
                <td class="label">ESI IP No.</td>
                <td class="val">: {{ $slip['esi_no'] }}</td>
            </tr>
            @endif
        </table>

        {{-- Attendance Summary --}}
        <div class="section-header">Attendance Summary</div>
        <table class="att-table">
            <thead>
                <tr>
                    <th>Total Days</th>
                    <th>Presents</th>
                    <th>Absents</th>
                    <th>Week Offs</th>
                    <th>Holidays</th>
                    <th>Paid Leaves</th>
                    <th>Payable Days</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ number_format($slip['total_days'], $unitDec) }}</td>
                    <td>{{ number_format($slip['presents'], $unitDec) }}</td>
                    <td>{{ number_format($slip['absents'], $unitDec) }}</td>
                    <td>{{ number_format($slip['week_offs'], $unitDec) }}</td>
                    <td>{{ number_format($slip['holidays'], $unitDec) }}</td>
                    <td>{{ number_format($slip['paid_leaves'], $unitDec) }}</td>
                    <td><strong>{{ number_format($slip['payable_days'], $unitDec) }}</strong></td>
                </tr>
            </tbody>
        </table>

        {{-- Earnings & Deductions --}}
        <div class="section-header">Salary & Deduction Breakdown</div>
        <table class="sal-table">
            <thead>
                <tr>
                    <th style="width:36%;">Earnings</th>
                    <th style="width:14%;" class="text-right">Amount (₹)</th>
                    <th style="width:36%;">Deductions</th>
                    <th style="width:14%;" class="text-right">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary</td>
                    <td class="text-right">{{ number_format($slip['basic'], $amtDec) }}</td>
                    <td>Provident Fund (PF)</td>
                    <td class="text-right">{{ number_format($slip['pf'], $amtDec) }}</td>
                </tr>
                <tr>
                    <td>House Rent Allowance (HRA)</td>
                    <td class="text-right">{{ number_format($slip['hra'], $amtDec) }}</td>
                    <td>Employee State Insurance (ESI)</td>
                    <td class="text-right">{{ number_format($slip['esi'], $amtDec) }}</td>
                </tr>
                <tr>
                    <td>Other / Special Allowance</td>
                    <td class="text-right">{{ number_format($slip['other_allowances'], $amtDec) }}</td>
                    <td>Professional Tax (PT)</td>
                    <td class="text-right">{{ number_format($slip['pt'], $amtDec) }}</td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td class="text-right">&nbsp;</td>
                    <td>TDS / Income Tax</td>
                    <td class="text-right">{{ number_format($slip['tds'], $amtDec) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Total Gross Earnings</td>
                    <td class="text-right">₹ {{ number_format($slip['gross'], $amtDec) }}</td>
                    <td>Total Deductions</td>
                    <td class="text-right">₹ {{ number_format($slip['deductions'], $amtDec) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Net Pay Highlight Box --}}
        <div class="net-pay-box">
            <table style="width:100%; border:none;">
                <tr style="border:none;">
                    <td style="border:none; width:40%;">
                        <span style="font-size:9px; color:#475569; font-weight:bold; text-transform:uppercase;">Net Salary Payable:</span><br>
                        <span class="net-pay-amount">₹ {{ number_format($slip['net'], $amtDec) }}</span>
                    </td>
                    <td style="border:none; width:60%; text-align:right;">
                        <span style="font-size:8px; color:#475569; font-weight:bold;">Amount in Words:</span><br>
                        <span class="net-pay-words">{{ $slip['net_in_words'] }}</span>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Loan / Additional Summary (if enabled) --}}
        @if(!empty($options['loanSummary']))
        <table class="sal-table" style="margin-bottom:8px;">
            <thead>
                <tr>
                    <th colspan="4" style="background:#f8fafc; color:#334155; font-size:8px; text-align:left;">
                        Employee Loan & Advance Summary: Active Balance ₹ 0.00 | EMI Deducted ₹ 0.00
                    </th>
                </tr>
            </thead>
        </table>
        @endif

        {{-- Disclaimer Box --}}
        <div class="disclaimer-box">
            <strong>Disclaimer:</strong> {{ $disclaimerText }}
        </div>

        <div class="footer-note">
            This is a system generated payslip from Runtime HRMS and does not require a physical signature.
        </div>

    </div>
    @endforeach
</body>
</html>
