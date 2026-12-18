<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Salary Register</title>
    <style>
        body { font-family: Calibri, Arial, sans-serif; font-size: 11px; margin: 0; padding: 10px; }
        .company-header { margin-bottom: 12px; }
        .company-name { font-size: 16px; font-weight: bold; color: #133C5A; }
        .report-subtitle { font-size: 12px; color: #475569; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; margin-top: 8px; }
        th { background-color: #133C5A; color: #ffffff; font-weight: bold; border: 1px solid #cccccc; padding: 6px 8px; text-align: left; vertical-align: middle; }
        td { border: 1px solid #dddddd; padding: 5px 8px; vertical-align: middle; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .total-row { font-weight: bold; background-color: #f1f5f9; border-top: 2px solid #133C5A; }
    </style>
</head>
<body>
    <div class="company-header">
        <div class="company-name">{{ $business?->business_name ?? 'Company' }}</div>
        <div class="report-subtitle">Salary Register for the period of <strong>{{ $monthDisplay }}</strong></div>
    </div>

    @php
        $amtDec = isset($options['amount_rounding']) ? (int)$options['amount_rounding'] : 0;
        $unitDec = isset($options['unit_rounding']) ? (int)$options['unit_rounding'] : 0;
        
        $showEmpCode = !empty($options['empCode']);
        $showEmpName = !empty($options['empName']);
        $showGender = !empty($options['gender']);
        $showDob = !empty($options['dob']);
        $showDoj = !empty($options['doj']);
        $showExitDate = !empty($options['exitDate']);
        $showSalaryUnits = !empty($options['salaryUnits']);
        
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

        // Calculate leading text columns count for colspan in total row
        $textCols = 1; // SN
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
    @endphp

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width:40px;">SN</th>
                @if($showEmpCode) <th>EMPLOYEE CODE</th> @endif
                @if($showEmpName) <th>EMPLOYEE NAME</th> @endif
                @if($showGender) <th>GENDER</th> @endif
                @if($showDob) <th>DOB</th> @endif
                @if($showDoj) <th>DOJ</th> @endif
                @if($showExitDate) <th>EXIT DATE</th> @endif
                @if($showLocation) <th>LOCATION</th> @endif
                @if($showCostCenter) <th>COST CENTER</th> @endif
                @if($showDepartment) <th>DEPARTMENT</th> @endif
                @if($showDesignation) <th>DESIGNATION</th> @endif
                @if($showBankName) <th>BANK NAME</th> @endif
                @if($showIfsc) <th>BANK IFSC</th> @endif
                @if($showAccount) <th>BANK ACCOUNT</th> @endif
                @if($showPan) <th>PAN</th> @endif
                @if($showAadhar) <th>AADHAR</th> @endif
                @if($showUan) <th>UAN</th> @endif
                @if($showEsi) <th>ESI IP NO</th> @endif
                @if($showMobile) <th>MOBILE</th> @endif
                @if($showEmail) <th>EMAIL</th> @endif

                {{-- Attendance headers --}}
                @if($showTotalDays) <th class="text-end">TOTAL DAYS</th> @endif
                @if($showPresents) <th class="text-end">PRESENTS</th> @endif
                @if($showAbsents) <th class="text-end">ABSENTS</th> @endif
                @if($showWeekOffs) <th class="text-end">WEEK OFFS</th> @endif
                @if($showHolidays) <th class="text-end">HOLIDAYS</th> @endif
                @if($showPaidLeaves) <th class="text-end">PAID LEAVES</th> @endif
                @if($showPayableDays) <th class="text-end">PAYABLE DAYS</th> @endif

                {{-- Salary / Earnings headers --}}
                @if(!$summarizeSalary)
                    <th class="text-end">BASIC</th>
                    <th class="text-end">HRA</th>
                @endif
                <th class="text-end">GROSS SALARY</th>

                {{-- Deductions headers --}}
                @if(!$summarizeDeduction)
                    <th class="text-end">PF</th>
                    <th class="text-end">ESI</th>
                    <th class="text-end">PT</th>
                    <th class="text-end">TDS</th>
                @endif
                <th class="text-end">TOTAL DEDUCTIONS</th>

                {{-- Net Salary --}}
                <th class="text-end">NET SALARY</th>
            </tr>
        </thead>
        <tbody>
            @php $sn = 1; @endphp
            @foreach($registerRows as $row)
            <tr>
                <td class="text-center">{{ $sn++ }}</td>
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
                @if($showAccount) <td style="mso-number-format:'\@';">{{ $row['account'] }}</td> @endif
                @if($showPan) <td>{{ $row['pan'] }}</td> @endif
                @if($showAadhar) <td style="mso-number-format:'\@';">{{ $row['aadhar'] }}</td> @endif
                @if($showUan) <td style="mso-number-format:'\@';">{{ $row['uan'] }}</td> @endif
                @if($showEsi) <td style="mso-number-format:'\@';">{{ $row['esi_no'] }}</td> @endif
                @if($showMobile) <td>{{ $row['mobile'] }}</td> @endif
                @if($showEmail) <td>{{ $row['email'] }}</td> @endif

                {{-- Attendance values --}}
                @if($showTotalDays) <td class="text-end">{{ number_format($row['total_days'], $unitDec) }}</td> @endif
                @if($showPresents) <td class="text-end">{{ number_format($row['presents'], $unitDec) }}</td> @endif
                @if($showAbsents) <td class="text-end">{{ number_format($row['absents'], $unitDec) }}</td> @endif
                @if($showWeekOffs) <td class="text-end">{{ number_format($row['week_offs'], $unitDec) }}</td> @endif
                @if($showHolidays) <td class="text-end">{{ number_format($row['holidays'], $unitDec) }}</td> @endif
                @if($showPaidLeaves) <td class="text-end">{{ number_format($row['paid_leaves'], $unitDec) }}</td> @endif
                @if($showPayableDays) <td class="text-end">{{ number_format($row['payable_days'], $unitDec) }}</td> @endif

                {{-- Salary / Earnings values --}}
                @if(!$summarizeSalary)
                    <td class="text-end">{{ number_format($row['basic'], $amtDec) }}</td>
                    <td class="text-end">{{ number_format($row['hra'], $amtDec) }}</td>
                @endif
                <td class="text-end">{{ number_format($row['gross'], $amtDec) }}</td>

                {{-- Deductions values --}}
                @if(!$summarizeDeduction)
                    <td class="text-end">{{ number_format($row['pf'], $amtDec) }}</td>
                    <td class="text-end">{{ number_format($row['esi'], $amtDec) }}</td>
                    <td class="text-end">{{ number_format($row['pt'], $amtDec) }}</td>
                    <td class="text-end">{{ number_format($row['tds'], $amtDec) }}</td>
                @endif
                <td class="text-end">{{ number_format($row['deductions'], $amtDec) }}</td>

                {{-- Net Salary value --}}
                <td class="text-end" style="font-weight:600;">{{ number_format($row['net'], $amtDec) }}</td>
            </tr>
            @endforeach

            {{-- TOTAL ROW --}}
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
        </tbody>
    </table>
</body>
</html>
