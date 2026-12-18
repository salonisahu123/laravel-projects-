<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Overtime Register</title>
    <style>
        body { font-family: Calibri, Arial, sans-serif; font-size: 11px; margin: 0; padding: 10px; }
        .company-header { margin-bottom: 12px; }
        .company-name { font-size: 16px; font-weight: bold; color: #133C5A; }
        .report-subtitle { font-size: 12px; color: #475569; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; margin-top: 8px; }
        th { background-color: #133C5A; color: #ffffff; font-weight: bold; border: 1px solid #cccccc; padding: 6px 8px; text-align: left; }
        td { border: 1px solid #dddddd; padding: 5px 8px; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .total-row { font-weight: bold; background-color: #f1f5f9; border-top: 2px solid #133C5A; }
    </style>
</head>
<body>
    <div class="company-header">
        <div class="company-name">{{ $business?->business_name ?? 'Company Name' }}</div>
        <div class="report-subtitle">Overtime Register &mdash; {{ $monthDisplay }} {{ $isDetailed ? '(Detailed Report)' : '(Summary)' }}</div>
    </div>

    @if($isDetailed)
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width:40px;">SN</th>
                <th>DATE</th>
                <th>EMPLOYEE CODE</th>
                <th>EMPLOYEE NAME</th>
                <th>LOCATION</th>
                <th>DEPARTMENT</th>
                <th class="text-end">WORK HOURS</th>
                <th class="text-end">OT HOURS</th>
                <th class="text-end">AMOUNT (INR)</th>
            </tr>
        </thead>
        <tbody>
            @php $sn = 1; @endphp
            @forelse($rows as $row)
            <tr>
                <td class="text-center">{{ $sn++ }}</td>
                <td>{{ $row['date'] }}</td>
                <td style="mso-number-format:'\@';">{{ $row['employee_code'] }}</td>
                <td>{{ $row['employee_name'] }}</td>
                <td>{{ $row['location'] }}</td>
                <td>{{ $row['department'] }}</td>
                <td class="text-end">{{ $row['work_hours'] }}</td>
                <td class="text-end" style="font-weight:600;">{{ $row['ot_hours'] }}</td>
                <td class="text-end">{{ $row['amount'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 20px; color:#64748b;">No overtime records found for this period.</td>
            </tr>
            @endforelse
            @if(count($rows) > 0)
            <tr class="total-row">
                <td colspan="7">TOTAL ({{ count($rows) }} Entries)</td>
                <td class="text-end">{{ $totals['hours'] ?? '00:00' }}</td>
                <td class="text-end">{{ $totals['amount'] ?? '0.00' }}</td>
            </tr>
            @endif
        </tbody>
    </table>
    @else
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width:40px;">SN</th>
                <th>EMPLOYEE CODE</th>
                <th>EMPLOYEE NAME</th>
                <th>LOCATION</th>
                <th>DEPARTMENT</th>
                <th class="text-end">HRS</th>
                <th class="text-end">DAYS</th>
                <th class="text-end">AMOUNT (INR)</th>
            </tr>
        </thead>
        <tbody>
            @php $sn = 1; @endphp
            @forelse($rows as $row)
            <tr>
                <td class="text-center">{{ $sn++ }}</td>
                <td style="mso-number-format:'\@';">{{ $row['employee_code'] }}</td>
                <td>{{ $row['employee_name'] }}</td>
                <td>{{ $row['location'] }}</td>
                <td>{{ $row['department'] }}</td>
                <td class="text-end" style="font-weight:600;">{{ $row['ot_hours'] }}</td>
                <td class="text-end">{{ $row['ot_days'] }}</td>
                <td class="text-end">{{ $row['amount'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 20px; color:#64748b;">No overtime records found for this period.</td>
            </tr>
            @endforelse
            @if(count($rows) > 0)
            <tr class="total-row">
                <td colspan="5">TOTAL ({{ count($rows) }} Employees)</td>
                <td class="text-end">{{ $totals['hours'] ?? '00:00' }}</td>
                <td class="text-end">{{ $totals['days'] ?? '0.00' }}</td>
                <td class="text-end">{{ $totals['amount'] ?? '0.00' }}</td>
            </tr>
            @endif
        </tbody>
    </table>
    @endif
</body>
</html>
