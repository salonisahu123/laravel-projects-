<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Mail Logs Report</title>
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
            <td colspan="7" class="header-sub">Report: Outbound System E-Mail Logs | Generated: {{ date('d-M-Y H:i') }}</td>
        </tr>
        <tr><td colspan="7" style="border:none;"></td></tr>
        <thead>
            <tr>
                <th>Log ID</th>
                <th>Sent Timestamp</th>
                <th>Recipient Name</th>
                <th>Recipient Email</th>
                <th>Email Subject</th>
                <th>Category</th>
                <th>Status</th>
                <th>Sent By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>#{{ $log->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->sent_at)->format('d-m-Y H:i:s') }}</td>
                    <td>{{ $log->recipient_name }}</td>
                    <td>{{ $log->recipient_email }}</td>
                    <td>{{ $log->subject }}</td>
                    <td>{{ $log->template_category }}</td>
                    <td>{{ $log->status }}</td>
                    <td>{{ $log->sent_by }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
