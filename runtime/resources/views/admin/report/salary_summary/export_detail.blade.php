<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Salary Detail - {{ $section }}</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; font-size: 11px; }
        th { background-color: #133C5A; color: #ffffff; font-weight: bold; border: 1px solid #cccccc; padding: 8px; text-align: left; }
        td { border: 1px solid #dddddd; padding: 6px 8px; }
        .text-end { text-align: right; }
        .header-title { font-size: 16px; font-weight: bold; margin-bottom: 5px; color: #133C5A; }
    </style>
</head>
<body>
    <div class="header-title">Employee Salary Detail - {{ $section }} ({{ $monthDisplay }})</div>
    <br>
    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>EMP CODE</th>
                <th>EMPLOYEE NAME</th>
                <th>DESIGNATION</th>
                <th>DEPARTMENT</th>
                <th>LOCATION</th>
                <th>COST CENTER</th>
                <th>GRADE</th>
                <th class="text-end">PAY DAYS</th>
                <th class="text-end">EARNINGS</th>
                <th class="text-end">DEDUCTIONS</th>
                <th class="text-end">NET SALARY</th>
            </tr>
        </thead>
        <tbody>
            @php $sn = 1; @endphp
            @foreach($detailRows as $row)
            <tr>
                <td>{{ $sn++ }}</td>
                <td>{{ $row['employee_code'] }}</td>
                <td>{{ $row['name'] }}</td>
                <td>{{ $row['designation'] }}</td>
                <td>{{ $row['department'] }}</td>
                <td>{{ $row['location'] }}</td>
                <td>{{ $row['cost_center'] }}</td>
                <td>{{ $row['grade'] }}</td>
                <td class="text-end">{{ $row['pay_days'] }}</td>
                <td class="text-end">{{ $row['earnings'] }}</td>
                <td class="text-end">{{ $row['deductions'] }}</td>
                <td class="text-end">{{ $row['net_salary'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
