<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cost To Company Report</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 10mm 12mm 10mm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header-box {
            text-align: center;
            border-bottom: 2px solid #133C5A;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #133C5A;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .report-title {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin: 0 0 4px 0;
        }
        .meta-text {
            font-size: 8px;
            color: #64748b;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th, td {
            border: 0.5px solid #cbd5e1;
            padding: 4px 5px;
            font-size: 7.5px;
            line-height: 1.2;
        }
        th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: bold;
            text-align: center;
        }
        td.num, th.num {
            text-align: right;
            white-space: nowrap;
        }
        td.center, th.center {
            text-align: center;
            white-space: nowrap;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .total-row td {
            background-color: #e2e8f0 !important;
            font-weight: bold;
            font-size: 8px;
            border-top: 1.5px solid #94a3b8;
            border-bottom: 1.5px solid #94a3b8;
        }
        .footer {
            margin-top: 15px;
            font-size: 7px;
            color: #94a3b8;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header-box">
        <h1 class="company-name">{{ $business->name ?? 'SOMYA AUTOCAR PVT. LTD.' }}</h1>
        <div class="report-title">Cost To Company (CTC) Statement</div>
        <p class="meta-text">Generated on: {{ date('d-M-Y h:i A') }} | Total Records: {{ count($exportData) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 45px;">CODE</th>
                <th>EMPLOYEE NAME</th>
                <th>DESIGNATION</th>
                <th>DEPARTMENT</th>
                <th style="width: 50px;">REV. DATE</th>
                <th class="num" style="width: 48px;">BASIC</th>
                <th class="num" style="width: 42px;">HRA</th>
                <th class="num" style="width: 48px;">ALLOWANCES</th>
                <th class="num" style="width: 52px;">GROSS</th>
                <th class="num" style="width: 45px;">PF (EMP)</th>
                <th class="num" style="width: 42px;">ESI (EMP)</th>
                <th class="num" style="width: 35px;">PT</th>
                <th class="num" style="width: 35px;">TDS</th>
                <th class="num" style="width: 52px;">NET SAL</th>
                <th class="num" style="width: 55px;">CTC</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exportData as $data)
                @php
                    $emp = $data['employee'];
                    $rev = $data['revision'];
                    $wp = $emp->currentWorkProfile ?: $emp->workProfiles->first();
                    $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
                    $dept = optional(optional($wp)->department)->name ?? $emp->department ?? '-';
                @endphp
                <tr>
                    <td class="center">{{ $emp->employee_code }}</td>
                    <td>{{ $emp->first_name }} {{ $emp->last_name }}</td>
                    <td>{{ $desig }}</td>
                    <td>{{ $dept }}</td>
                    <td class="center">{{ \Carbon\Carbon::parse($rev->effective_from)->format('d-M-Y') }}</td>
                    <td class="num">{{ number_format($rev->basic_salary, 2) }}</td>
                    <td class="num">{{ number_format($rev->hra, 2) }}</td>
                    <td class="num">{{ number_format($rev->allowances, 2) }}</td>
                    <td class="num" style="font-weight: bold;">{{ number_format($rev->gross_salary, 2) }}</td>
                    <td class="num">{{ number_format($rev->pf, 2) }}</td>
                    <td class="num">{{ number_format($rev->esi, 2) }}</td>
                    <td class="num">{{ number_format($rev->pt, 2) }}</td>
                    <td class="num">{{ number_format($rev->tds, 2) }}</td>
                    <td class="num" style="font-weight: bold;">{{ number_format($rev->net_salary, 2) }}</td>
                    <td class="num" style="font-weight: bold; color: #133C5A;">{{ number_format($rev->ctc, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" style="text-align: right; padding-right: 8px;">TOTAL (INR):</td>
                <td class="num">{{ number_format($totals['basic'], 2) }}</td>
                <td class="num">{{ number_format($totals['hra'], 2) }}</td>
                <td class="num">{{ number_format($totals['allowances'], 2) }}</td>
                <td class="num">{{ number_format($totals['gross'], 2) }}</td>
                <td class="num">{{ number_format($totals['pf'], 2) }}</td>
                <td class="num">{{ number_format($totals['esi'], 2) }}</td>
                <td class="num">{{ number_format($totals['pt'], 2) }}</td>
                <td class="num">{{ number_format($totals['tds'], 2) }}</td>
                <td class="num">{{ number_format($totals['net'], 2) }}</td>
                <td class="num" style="color: #133C5A;">{{ number_format($totals['ctc'], 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Confidential &bull; Runtime HRMS Generated Document
    </div>
</body>
</html>
