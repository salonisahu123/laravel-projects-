<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bank Transfer Letter</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; font-size: 11px; }
        th { background-color: #133C5A; color: #ffffff; font-weight: bold; border: 1px solid #cccccc; padding: 8px; text-align: left; }
        td { border: 1px solid #dddddd; padding: 6px 8px; }
        .text-end { text-align: right; }
        .total-row { font-weight: bold; background-color: #f1f5f9; }
        .header-title { font-size: 16px; font-weight: bold; color: #133C5A; }
    </style>
</head>
<body>
    <div class="header-title">{{ $business?->business_name ?? 'Company' }} - Bank Transfer Summary ({{ $monthDisplay }})</div>
    <br>
    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>EMPLOYEE CODE</th>
                <th>BENEFICIARY NAME</th>
                <th>BANK NAME</th>
                <th>ACCOUNT NUMBER</th>
                <th>IFSC CODE</th>
                <th class="text-end">NET PAYABLE (INR)</th>
            </tr>
        </thead>
        <tbody>
            @php $sn = 1; @endphp
            @foreach($transferList as $item)
            <tr>
                <td>{{ $sn++ }}</td>
                <td>{{ $item['employee_code'] }}</td>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['bank_name'] }}</td>
                <td style="mso-number-format:'\@';">{{ $item['account_number'] }}</td>
                <td>{{ $item['ifsc_code'] }}</td>
                <td class="text-end">{{ number_format($item['net_salary'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="6">Total Payable Amount</td>
                <td class="text-end">{{ number_format($totalAmount, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
