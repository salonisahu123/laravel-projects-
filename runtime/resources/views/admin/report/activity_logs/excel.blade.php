<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Activity Logs Report</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
            font-size: 11pt;
        }
        th, td {
            border: 1px solid #cccccc;
            padding: 8px 10px;
            vertical-align: middle;
        }
        th {
            background-color: #133C5A;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
        }
        .header-title {
            font-size: 16pt;
            font-weight: bold;
            color: #133C5A;
            border: none;
        }
        .header-sub {
            font-size: 11pt;
            color: #555555;
            border: none;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="7" class="header-title">{{ $business->business_name ?? 'Mahindra Showroom Bhopal' }}</td>
        </tr>
        <tr>
            <td colspan="7" class="header-sub">Report: System Activity & Audit Logs | Generated: {{ date('d-M-Y H:i') }}</td>
        </tr>
        <tr><td colspan="7" style="border:none;"></td></tr>
        <thead>
            <tr>
                <th>Log ID</th>
                <th>Timestamp</th>
                <th>Employee Code</th>
                <th>Employee Name</th>
                <th>Department</th>
                <th>Action Type</th>
                <th>Description</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                @php
                    $emp = $log->employee;
                    $dept = $emp->currentWorkProfile->department->name ?? '-';
                @endphp
                <tr>
                    <td>#{{ $log->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d-m-Y H:i:s') }}</td>
                    <td>{{ $emp->employee_code ?? '-' }}</td>
                    <td>{{ $emp ? ($emp->first_name . ' ' . $emp->last_name) : 'System' }}</td>
                    <td>{{ $dept }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->ip ?? '127.0.0.1' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
