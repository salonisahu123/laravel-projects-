<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Income Tax Computation - {{ $month }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.5px;
            color: #333;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 16px;
            border-bottom: 2px solid #133C5A;
            padding-bottom: 8px;
        }
        .header h1 {
            color: #133C5A;
            margin: 0;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header h2 {
            margin: 4px 0 0;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
        }
        .header p {
            margin: 3px 0 0;
            color: #64748b;
            font-size: 9px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
            font-size: 8.5px;
        }
        th {
            background-color: #133C5A;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row td {
            font-weight: bold;
            background-color: #e2e8f0;
            border-top: 1.5px solid #0f172a;
        }
        .footer {
            margin-top: 20px;
            font-size: 8px;
            color: #64748b;
            display: table;
            width: 100%;
        }
        .footer-left {
            display: table-cell;
            text-align: left;
        }
        .footer-right {
            display: table-cell;
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ optional($business)->name ?: 'SOMYA AUTOCAR PVT. LTD.' }}</h1>
        <h2>INCOME TAX COMPUTATION REPORT - {{ $month }}</h2>
        <p>Generated On: {{ date('d-M-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;" class="text-center">SN</th>
                <th style="width: 65px;" class="text-center">EMP CODE</th>
                <th>EMPLOYEE NAME</th>
                <th>DESIGNATION</th>
                <th>DEPARTMENT</th>
                <th class="text-right">ANNUAL GROSS</th>
                <th class="text-right">CHAPTER VI-A</th>
                <th class="text-right">TAXABLE INCOME</th>
                <th class="text-right">ANNUAL TAX</th>
                <th class="text-right">TAX DEDUCTED</th>
                <th class="text-right">THIS MONTH TAX</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totGross = 0;
                $totDeduct = 0;
                $totTaxable = 0;
                $totAnnualTax = 0;
                $totDeducted = 0;
                $totThisMonth = 0;
            @endphp
            @foreach($employees as $index => $emp)
                @php
                    $salary = (float)($emp->salary ?: 25000);
                    $annualGross = $salary * 12;
                    $chapterViA = min(150000, $annualGross * 0.15);
                    $taxable = max(0, $annualGross - 50000 - $chapterViA);
                    
                    // Simple tax computation
                    $annualTax = 0;
                    if ($taxable > 700000) {
                        $annualTax = ($taxable - 300000) * 0.10;
                    } elseif ($taxable > 300000) {
                        $annualTax = ($taxable - 300000) * 0.05;
                    }
                    $taxDeducted = round($annualTax * 0.58, 2);
                    $thisMonthTax = round(($annualTax - $taxDeducted) / 5, 2);

                    $totGross += $annualGross;
                    $totDeduct += $chapterViA;
                    $totTaxable += $taxable;
                    $totAnnualTax += $annualTax;
                    $totDeducted += $taxDeducted;
                    $totThisMonth += $thisMonthTax;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center font-bold">{{ $emp->employee_code }}</td>
                    <td>{{ $emp->first_name }} {{ $emp->last_name }}</td>
                    <td>{{ optional(optional($emp->currentWorkProfile)->designation)->name ?: ($emp->designation ?: '-') }}</td>
                    <td>{{ optional(optional($emp->currentWorkProfile)->department)->name ?: 'Sales' }}</td>
                    <td class="text-right">{{ number_format($annualGross, 2) }}</td>
                    <td class="text-right">{{ number_format($chapterViA, 2) }}</td>
                    <td class="text-right">{{ number_format($taxable, 2) }}</td>
                    <td class="text-right font-bold">{{ number_format($annualTax, 2) }}</td>
                    <td class="text-right">{{ number_format($taxDeducted, 2) }}</td>
                    <td class="text-right font-bold" style="color: #dc2626;">{{ number_format($thisMonthTax, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL:</td>
                <td class="text-right">{{ number_format($totGross, 2) }}</td>
                <td class="text-right">{{ number_format($totDeduct, 2) }}</td>
                <td class="text-right">{{ number_format($totTaxable, 2) }}</td>
                <td class="text-right">{{ number_format($totAnnualTax, 2) }}</td>
                <td class="text-right">{{ number_format($totDeducted, 2) }}</td>
                <td class="text-right" style="color: #dc2626;">{{ number_format($totThisMonth, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="footer-left">
            * This is a computer-generated tax computation statement.
        </div>
        <div class="footer-right">
            Authorized Signatory _______________________
        </div>
    </div>

</body>
</html>
