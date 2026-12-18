<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Salary Summary - {{ $sectionData['title'] }}</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; font-size: 12px; }
        th { background-color: #133C5A; color: #ffffff; font-weight: bold; border: 1px solid #cccccc; padding: 8px; text-align: left; }
        td { border: 1px solid #dddddd; padding: 6px 8px; }
        .text-end { text-align: right; }
        .total-row { font-weight: bold; background-color: #f1f5f9; }
        .header-title { font-size: 16px; font-weight: bold; margin-bottom: 5px; color: #133C5A; }
    </style>
</head>
<body>
    <div class="header-title">Salary Summary - {{ $sectionData['title'] }} ({{ $monthDisplay }})</div>
    <br>
    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>{{ $columnHeader }}</th>
                <th class="text-end">EMPLOYEES</th>
                <th class="text-end">PAY DAYS</th>
                <th class="text-end">EARNINGS</th>
                <th class="text-end">DEDUCTIONS</th>
                <th class="text-end">NET SALARY</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sectionData['rows'] as $row)
            <tr>
                <td>{{ $row['sn'] }}</td>
                <td>{{ $row['name'] }}</td>
                <td class="text-end">{{ $row['employees'] }}</td>
                <td class="text-end">{{ $row['pay_days'] }}</td>
                <td class="text-end">{{ $row['earnings'] }}</td>
                <td class="text-end">{{ $row['deductions'] }}</td>
                <td class="text-end">{{ $row['net_salary'] }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">Total</td>
                <td class="text-end">{{ $sectionData['total']['employees'] }}</td>
                <td class="text-end">{{ $sectionData['total']['pay_days'] }}</td>
                <td class="text-end">{{ $sectionData['total']['earnings'] }}</td>
                <td class="text-end">{{ $sectionData['total']['deductions'] }}</td>
                <td class="text-end">{{ $sectionData['total']['net_salary'] }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
