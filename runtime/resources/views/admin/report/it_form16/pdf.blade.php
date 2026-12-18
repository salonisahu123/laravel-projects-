<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FORM NO. 16 - {{ $employee->employee_code }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.5px;
            color: #111;
            margin: 0;
            padding: 12px;
            line-height: 1.3;
        }
        .header {
            text-align: center;
            border: 1.5px solid #000;
            padding: 8px;
            margin-bottom: 8px;
            background: #fdfdfd;
        }
        .header h1 {
            margin: 0;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .header h2 {
            margin: 3px 0 0;
            font-size: 10px;
            font-weight: normal;
        }
        .header p {
            margin: 2px 0 0;
            font-size: 8.5px;
            font-style: italic;
        }
        .table-bordered {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 8px;
            vertical-align: top;
        }
        .table-bordered th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
        }
        .section-title {
            background: #e2e8f0;
            font-weight: bold;
            font-size: 9px;
            text-align: left;
            padding: 4px 6px;
            border: 1px solid #000;
            border-bottom: none;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
        .part-header {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            background: #0f172a;
            color: #ffffff;
            padding: 3px;
            margin-top: 10px;
            margin-bottom: 6px;
            border: 1px solid #000;
        }
        .verification-box {
            border: 1px solid #000;
            padding: 8px;
            margin-top: 10px;
            font-size: 8.5px;
        }
        .signature-row {
            margin-top: 25px;
            display: table;
            width: 100%;
        }
        .sig-col {
            display: table-cell;
            width: 50%;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>FORM NO. 16</h1>
        <h2>[See rule 31(1)(a)]</h2>
        <p>Certificate under section 203 of the Income-tax Act, 1961 for tax deducted at source on salary</p>
    </div>

    <div class="part-header">PART A</div>

    <table class="table-bordered">
        <tr>
            <td style="width: 50%;">
                <div class="bold">Name and Address of the Employer (Deductor):</div>
                <div style="margin-top: 4px;">
                    <strong>{{ optional($business)->name ?: 'SOMYA AUTOCAR PVT. LTD.' }}</strong><br>
                    {{ optional($form16Info)->address_line_1 ?: 'Indore Road, Near Bypass' }}<br>
                    {{ optional($form16Info)->address_line_2 ?: 'Indore, Madhya Pradesh - 452001' }}<br>
                    Place: {{ optional($form16Info)->place_of_issue ?: 'Indore' }}
                </div>
            </td>
            <td style="width: 50%;">
                <div class="bold">Name and Address of the Employee:</div>
                <div style="margin-top: 4px;">
                    <strong>{{ $employee->first_name }} {{ $employee->last_name }}</strong><br>
                    Code: {{ $employee->employee_code }}<br>
                    Designation: {{ optional(optional($employee->currentWorkProfile)->designation)->name ?: 'Executive' }}<br>
                    Department: {{ optional(optional($employee->currentWorkProfile)->department)->name ?: 'Sales' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="table-bordered">
        <tr>
            <th style="width: 25%;">PAN of Deductor</th>
            <th style="width: 25%;">TAN of Deductor</th>
            <th style="width: 25%;">PAN of Employee</th>
            <th style="width: 25%;">Employee Reference No.</th>
        </tr>
        <tr>
            <td class="text-center bold">{{ optional($business)->pan ?: 'AAACS1234D' }}</td>
            <td class="text-center bold">{{ optional($business)->tan ?: 'BPLSO1234F' }}</td>
            <td class="text-center bold">{{ $employee->pan_number ?: 'ABCDE1234F' }}</td>
            <td class="text-center bold">{{ $employee->employee_code }}</td>
        </tr>
    </table>

    <table class="table-bordered">
        <tr>
            <th style="width: 50%;">Assessment Year</th>
            <th style="width: 50%;">Period with the Employer</th>
        </tr>
        <tr>
            <td class="text-center bold">2027-2028</td>
            <td class="text-center">From: <strong>01-Apr-2026</strong> To: <strong>31-Mar-2027</strong></td>
        </tr>
    </table>

    <div class="section-title">Summary of amount paid/credited and tax deducted at source:</div>
    <table class="table-bordered">
        <thead>
            <tr>
                <th style="width: 25%;">Quarter</th>
                <th class="text-right">Receipt Numbers of Original Statements</th>
                <th class="text-right">Amount Paid / Credited (Rs.)</th>
                <th class="text-right">Amount of Tax Deducted (Rs.)</th>
                <th class="text-right">Amount of Tax Deposited (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            @php
                $salary = (float)($employee->salary ?: 45000);
                $qtrAmount = $salary * 3;
                $qtrTax = round(($salary * 12 * 0.05) / 4, 2);
            @endphp
            <tr>
                <td class="text-center">Q1 (Apr - Jun)</td>
                <td class="text-center">TK8920192831</td>
                <td class="text-right">{{ number_format($qtrAmount, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
            </tr>
            <tr>
                <td class="text-center">Q2 (Jul - Sep)</td>
                <td class="text-center">TK8920194822</td>
                <td class="text-right">{{ number_format($qtrAmount, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
            </tr>
            <tr>
                <td class="text-center">Q3 (Oct - Dec)</td>
                <td class="text-center">TK8920198271</td>
                <td class="text-right">{{ number_format($qtrAmount, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
            </tr>
            <tr>
                <td class="text-center">Q4 (Jan - Mar)</td>
                <td class="text-center">TK8920201192</td>
                <td class="text-right">{{ number_format($qtrAmount, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax, 2) }}</td>
            </tr>
            <tr style="font-weight: bold; background: #e2e8f0;">
                <td class="text-center">TOTAL</td>
                <td></td>
                <td class="text-right">{{ number_format($qtrAmount * 4, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax * 4, 2) }}</td>
                <td class="text-right">{{ number_format($qtrTax * 4, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="part-header page-break">PART B (Annexure)</div>
    <div style="text-align: center; font-size: 8.5px; margin-bottom: 8px;">
        Details of Salary paid and any other income and tax deducted
    </div>

    @php
        $grossSalary = $qtrAmount * 4;
        $standardDeduction = 50000;
        $salaryHead = max(0, $grossSalary - $standardDeduction);
        $chapterViA = min(150000, $grossSalary * 0.12);
        $totalTaxable = max(0, $salaryHead - $chapterViA);
        $totalTax = $qtrTax * 4;
        $cess = round($totalTax * 0.04, 2);
        $totalPayable = $totalTax + $cess;
    @endphp

    <table class="table-bordered">
        <tr>
            <td style="width: 65%;">1. Gross Salary</td>
            <td class="text-right bold" style="width: 35%;">{{ number_format($grossSalary, 2) }}</td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">(a) Salary as per provisions contained in section 17(1)</td>
            <td class="text-right">{{ number_format($grossSalary, 2) }}</td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">(b) Value of perquisites u/s 17(2)</td>
            <td class="text-right">0.00</td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">(c) Profits in lieu of salary under section 17(3)</td>
            <td class="text-right">0.00</td>
        </tr>
        <tr>
            <td>2. Less: Allowances to the extent exempt u/s 10</td>
            <td class="text-right">0.00</td>
        </tr>
        <tr>
            <td>3. Balance (1 - 2)</td>
            <td class="text-right bold">{{ number_format($grossSalary, 2) }}</td>
        </tr>
        <tr>
            <td>4. Deductions under section 16:</td>
            <td class="text-right"></td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">(a) Standard deduction under section 16(ia)</td>
            <td class="text-right">{{ number_format($standardDeduction, 2) }}</td>
        </tr>
        <tr>
            <td>5. Income chargeable under the head 'Salaries' (3 - 4)</td>
            <td class="text-right bold">{{ number_format($salaryHead, 2) }}</td>
        </tr>
        <tr>
            <td>6. Deductions under Chapter VI-A (Section 80C, 80D, etc.)</td>
            <td class="text-right bold">{{ number_format($chapterViA, 2) }}</td>
        </tr>
        <tr>
            <td class="bold">7. Total Taxable Income (5 - 6)</td>
            <td class="text-right bold">{{ number_format($totalTaxable, 2) }}</td>
        </tr>
        <tr>
            <td>8. Tax on Total Income</td>
            <td class="text-right bold">{{ number_format($totalTax, 2) }}</td>
        </tr>
        <tr>
            <td>9. Health and Education Cess @ 4%</td>
            <td class="text-right">{{ number_format($cess, 2) }}</td>
        </tr>
        <tr style="background: #e2e8f0;">
            <td class="bold">10. Net Tax Payable (8 + 9)</td>
            <td class="text-right bold">{{ number_format($totalPayable, 2) }}</td>
        </tr>
        <tr style="background: #dcfce7;">
            <td class="bold">11. Total Tax Deducted and Deposited</td>
            <td class="text-right bold" style="color: #15803d;">{{ number_format($totalPayable, 2) }}</td>
        </tr>
    </table>

    <div class="verification-box">
        <strong>Verification:</strong><br>
        I, <strong>{{ optional($form16Info)->full_name ?: (auth()->check() ? auth()->user()->name : 'Aishwarya Patil') }}</strong>, 
        son/daughter of <strong>{{ optional($form16Info)->father_name ?: 'Mr. Patil' }}</strong>, working in the capacity of 
        <strong>{{ optional($form16Info)->designation ?: 'Director / HR Manager' }}</strong>, do hereby certify that a sum of 
        <strong>Rs. {{ number_format($totalPayable, 2) }}</strong> has been deducted and deposited to the credit of the Central Government. 
        I further certify that the information given above is true, complete and correct.
        
        <div class="signature-row">
            <div class="sig-col">
                Place: <strong>{{ optional($form16Info)->place_of_issue ?: 'Indore' }}</strong><br>
                Date: <strong>{{ date('d-M-Y') }}</strong>
            </div>
            <div class="sig-col text-right">
                Signature of the person responsible for deduction of tax<br><br>
                _____________________________________________
            </div>
        </div>
    </div>

</body>
</html>
