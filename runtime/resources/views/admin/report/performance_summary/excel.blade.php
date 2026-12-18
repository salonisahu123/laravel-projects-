<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Performance Summary Report</title>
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
        .num {
            text-align: right;
            mso-number-format: "0\.0";
        }
        .pct {
            text-align: right;
            mso-number-format: "0\.0%";
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="10" class="header-title">{{ $business->business_name ?? 'Mahindra Showroom Bhopal' }}</td>
        </tr>
        <tr>
            <td colspan="10" class="header-sub">Report: Employee Performance Summary | Period: {{ $periodTitle }} | Generated: {{ date('d-M-Y H:i') }}</td>
        </tr>
        <tr><td colspan="10" style="border:none;"></td></tr>
        <thead>
            <tr>
                <th>Emp Code</th>
                <th>Employee Name</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Location</th>
                <th>Self Rating (/5)</th>
                <th>Manager Rating (/5)</th>
                <th>Final Score (%)</th>
                <th>Performance Band</th>
                <th>Recommendation / Increment</th>
                <th>Status</th>
                <th>Review Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $rev)
                @php
                    $emp = $rev->employee;
                    $dept = $emp->currentWorkProfile->department->name ?? 'General';
                    $desig = $emp->currentWorkProfile->designation->name ?? 'Executive';
                    $loc = $emp->currentWorkProfile->location->name ?? '';
                @endphp
                <tr>
                    <td>{{ $emp->employee_code ?? '' }}</td>
                    <td>{{ $emp->first_name ?? '' }} {{ $emp->last_name ?? '' }}</td>
                    <td>{{ $dept }}</td>
                    <td>{{ $desig }}</td>
                    <td>{{ $loc }}</td>
                    <td class="num">{{ number_format($rev->self_rating, 1) }}</td>
                    <td class="num">{{ number_format($rev->manager_rating, 1) }}</td>
                    <td class="num">{{ number_format($rev->final_score, 1) }}%</td>
                    <td>{{ $rev->rating_band }}</td>
                    <td>{{ $rev->recommendation }}</td>
                    <td>{{ $rev->status }}</td>
                    <td>{{ $rev->review_date ? \Carbon\Carbon::parse($rev->review_date)->format('d-m-Y') : '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
