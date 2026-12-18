<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Salary Register - {{ $monthDisplay }}</title>
    <style>
        @page {
            margin: 12mm 8mm 12mm 8mm;
            size: a3 landscape;
        }
        body {
            font-family: DejaVu Sans, Helvetica, sans-serif;
            font-size: 8px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .page-container {
            width: 100%;
        }
        .header {
            width: 100%;
            margin-bottom: 8px;
            border-bottom: 2px solid #133C5A;
            padding-bottom: 6px;
        }
        .company-name {
            font-size: 13px;
            font-weight: bold;
            color: #133C5A;
        }
        .report-title {
            font-size: 10px;
            font-weight: bold;
            color: #475569;
            margin-top: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            table-layout: auto;
        }
        th {
            background-color: #133C5A;
            color: #ffffff;
            font-weight: bold;
            padding: 5px 3px;
            text-align: left;
            border: 0.5px solid #0d283d;
            white-space: nowrap;
        }
        td {
            padding: 4px 3px;
            border: 0.5px solid #cbd5e1;
            white-space: nowrap;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .total-row {
            background-color: #e2e8f0 !important;
            font-weight: bold;
            border-top: 1.5px solid #133C5A;
        }
    </style>
</head>
<body>
    @php
        $amtDec = isset($options['amount_rounding']) ? (int)$options['amount_rounding'] : 0;
        $unitDec = isset($options['unit_rounding']) ? (int)$options['unit_rounding'] : 0;
        $recordsPerPage = (int)($options['records_per_page'] ?? 8);
        if ($recordsPerPage < 1) $recordsPerPage = 8;
        
        $showEmpCode = !empty($options['empCode']);
        $showEmpName = !empty($options['empName']);
        $showGender = !empty($options['gender']);
        $showDob = !empty($options['dob']);
        $showDoj = !empty($options['doj']);
        $showExitDate = !empty($options['exitDate']);
        
        $showLocation = !empty($options['location']);
        $showCostCenter = !empty($options['costCenter']);
        $showDepartment = !empty($options['department']);
        $showDesignation = !empty($options['designation']);
        
        $showBankName = !empty($options['bankName']);
        $showIfsc = !empty($options['ifsc']);
        $showAccount = !empty($options['account']);
        $showPan = !empty($options['pan']);
        $showAadhar = !empty($options['aadhar']);
        $showUan = !empty($options['uan']);
        $showEsi = !empty($options['esi']);
        $showMobile = !empty($options['mobile']);
        $showEmail = !empty($options['email']);
        
        $showTotalDays = !empty($options['totalDays']);
        $showPresents = !empty($options['presents']);
        $showAbsents = !empty($options['absents']);
        $showWeekOffs = !empty($options['weekOffs']);
        $showHolidays = !empty($options['holidays']);
        $showPaidLeaves = !empty($options['paidLeaves']);
        $showPayableDays = !empty($options['payableDays']);
        
        $summarizeSalary = !empty($options['summarizeSalary']);
        $summarizeDeduction = !empty($options['summarizeDeduction']);

        $textCols = 1;
        if ($showEmpCode) $textCols++;
        if ($showEmpName) $textCols++;
        if ($showGender) $textCols++;
        if ($showDob) $textCols++;
        if ($showDoj) $textCols++;
        if ($showExitDate) $textCols++;
        if ($showLocation) $textCols++;
        if ($showCostCenter) $textCols++;
        if ($showDepartment) $textCols++;
        if ($showDesignation) $textCols++;
        if ($showBankName) $textCols++;
        if ($showIfsc) $textCols++;
        if ($showAccount) $textCols++;
        if ($showPan) $textCols++;
        if ($showAadhar) $textCols++;
        if ($showUan) $textCols++;
        if ($showEsi) $textCols++;
        if ($showMobile) $textCols++;
        if ($showEmail) $textCols++;

        $chunks = array_chunk($registerRows, $recordsPerPage);
        $totalChunks = count($chunks);
        $globalSn = 1;
    @endphp

    @foreach($chunks as $chunkIndex => $pageRows)
    <div class="page-container" style="{{ $chunkIndex < $totalChunks - 1 ? 'page-break-after: always;' : '' }}">
        <div class="header">
            <table style="border:none; width:100%;">
                <tr style="background:transparent;">
                    <td style="border:none; padding:0;">
                        <div class="company-name">{{ $business?->business_name ?? 'Company Name' }}</div>
                        <div class="report-title">Salary Register &mdash; {{ $monthDisplay }}</div>
                    </td>
                    <td style="border:none; text-align:right; font-size:8px; color:#64748b; padding:0;">
                        Page {{ $chunkIndex + 1 }} of {{ $totalChunks }}
                    </td>
                </tr>
            </table>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width:25px;">#</th>
                    @if($showEmpCode) <th>Code</th> @endif
                    @if($showEmpName) <th>Employee Name</th> @endif
                    @if($showGender) <th>Gender</th> @endif
                    @if($showDob) <th>DOB</th> @endif
                    @if($showDoj) <th>DOJ</th> @endif
                    @if($showExitDate) <th>Exit</th> @endif
                    @if($showLocation) <th>Location</th> @endif
                    @if($showCostCenter) <th>Cost Center</th> @endif
                    @if($showDepartment) <th>Dept</th> @endif
                    @if($showDesignation) <th>Designation</th> @endif
                    @if($showBankName) <th>Bank</th> @endif
                    @if($showIfsc) <th>IFSC</th> @endif
                    @if($showAccount) <th>A/C No</th> @endif
                    @if($showPan) <th>PAN</th> @endif
                    @if($showAadhar) <th>Aadhar</th> @endif
                    @if($showUan) <th>UAN</th> @endif
                    @if($showEsi) <th>ESI</th> @endif
                    @if($showMobile) <th>Mobile</th> @endif
                    @if($showEmail) <th>Email</th> @endif

                    @if($showTotalDays) <th class="text-end">Days</th> @endif
                    @if($showPresents) <th class="text-end">Pres</th> @endif
                    @if($showAbsents) <th class="text-end">Abs</th> @endif
                    @if($showWeekOffs) <th class="text-end">WO</th> @endif
                    @if($showHolidays) <th class="text-end">Hol</th> @endif
                    @if($showPaidLeaves) <th class="text-end">PL</th> @endif
                    @if($showPayableDays) <th class="text-end">Payable</th> @endif

                    @if(!$summarizeSalary)
                        <th class="text-end">Basic</th>
                        <th class="text-end">HRA</th>
                    @endif
                    <th class="text-end">Gross</th>

                    @if(!$summarizeDeduction)
                        <th class="text-end">PF</th>
                        <th class="text-end">ESI</th>
                        <th class="text-end">PT</th>
                        <th class="text-end">TDS</th>
                    @endif
                    <th class="text-end">Deductions</th>

                    <th class="text-end">Net Pay</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pageRows as $row)
                <tr>
                    <td class="text-center">{{ $globalSn++ }}</td>
                    @if($showEmpCode) <td>{{ $row['code'] }}</td> @endif
                    @if($showEmpName) <td>{{ $row['name'] }}</td> @endif
                    @if($showGender) <td>{{ $row['gender'] }}</td> @endif
                    @if($showDob) <td>{{ $row['dob'] }}</td> @endif
                    @if($showDoj) <td>{{ $row['doj'] }}</td> @endif
                    @if($showExitDate) <td>{{ $row['exit_date'] }}</td> @endif
                    @if($showLocation) <td>{{ $row['location'] }}</td> @endif
                    @if($showCostCenter) <td>{{ $row['cost_center'] }}</td> @endif
                    @if($showDepartment) <td>{{ $row['department'] }}</td> @endif
                    @if($showDesignation) <td>{{ $row['designation'] }}</td> @endif
                    @if($showBankName) <td>{{ $row['bank_name'] }}</td> @endif
                    @if($showIfsc) <td>{{ $row['ifsc'] }}</td> @endif
                    @if($showAccount) <td>{{ $row['account'] }}</td> @endif
                    @if($showPan) <td>{{ $row['pan'] }}</td> @endif
                    @if($showAadhar) <td>{{ $row['aadhar'] }}</td> @endif
                    @if($showUan) <td>{{ $row['uan'] }}</td> @endif
                    @if($showEsi) <td>{{ $row['esi_no'] }}</td> @endif
                    @if($showMobile) <td>{{ $row['mobile'] }}</td> @endif
                    @if($showEmail) <td>{{ $row['email'] }}</td> @endif

                    @if($showTotalDays) <td class="text-end">{{ number_format($row['total_days'], $unitDec) }}</td> @endif
                    @if($showPresents) <td class="text-end">{{ number_format($row['presents'], $unitDec) }}</td> @endif
                    @if($showAbsents) <td class="text-end">{{ number_format($row['absents'], $unitDec) }}</td> @endif
                    @if($showWeekOffs) <td class="text-end">{{ number_format($row['week_offs'], $unitDec) }}</td> @endif
                    @if($showHolidays) <td class="text-end">{{ number_format($row['holidays'], $unitDec) }}</td> @endif
                    @if($showPaidLeaves) <td class="text-end">{{ number_format($row['paid_leaves'], $unitDec) }}</td> @endif
                    @if($showPayableDays) <td class="text-end">{{ number_format($row['payable_days'], $unitDec) }}</td> @endif

                    @if(!$summarizeSalary)
                        <td class="text-end">{{ number_format($row['basic'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($row['hra'], $amtDec) }}</td>
                    @endif
                    <td class="text-end">{{ number_format($row['gross'], $amtDec) }}</td>

                    @if(!$summarizeDeduction)
                        <td class="text-end">{{ number_format($row['pf'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($row['esi'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($row['pt'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($row['tds'], $amtDec) }}</td>
                    @endif
                    <td class="text-end">{{ number_format($row['deductions'], $amtDec) }}</td>

                    <td class="text-end" style="font-weight:bold;">{{ number_format($row['net'], $amtDec) }}</td>
                </tr>
                @endforeach

                @if($chunkIndex === $totalChunks - 1)
                <tr class="total-row">
                    <td colspan="{{ $textCols }}">TOTAL ({{ $totals['employees'] }} Employees)</td>
                    
                    @if($showTotalDays) <td class="text-end">-</td> @endif
                    @if($showPresents) <td class="text-end">{{ number_format($totals['presents'], $unitDec) }}</td> @endif
                    @if($showAbsents) <td class="text-end">{{ number_format($totals['absents'], $unitDec) }}</td> @endif
                    @if($showWeekOffs) <td class="text-end">{{ number_format($totals['week_offs'], $unitDec) }}</td> @endif
                    @if($showHolidays) <td class="text-end">{{ number_format($totals['holidays'], $unitDec) }}</td> @endif
                    @if($showPaidLeaves) <td class="text-end">{{ number_format($totals['paid_leaves'], $unitDec) }}</td> @endif
                    @if($showPayableDays) <td class="text-end">{{ number_format($totals['payable_days'], $unitDec) }}</td> @endif

                    @if(!$summarizeSalary)
                        <td class="text-end">{{ number_format($totals['basic'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($totals['hra'], $amtDec) }}</td>
                    @endif
                    <td class="text-end">{{ number_format($totals['gross'], $amtDec) }}</td>

                    @if(!$summarizeDeduction)
                        <td class="text-end">{{ number_format($totals['pf'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($totals['esi'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($totals['pt'], $amtDec) }}</td>
                        <td class="text-end">{{ number_format($totals['tds'], $amtDec) }}</td>
                    @endif
                    <td class="text-end">{{ number_format($totals['deductions'], $amtDec) }}</td>

                    <td class="text-end">{{ number_format($totals['net'], $amtDec) }}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endforeach
</body>
</html>
