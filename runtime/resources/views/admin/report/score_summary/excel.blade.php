<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Goal Score Summary Report</title>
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
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="11" class="header-title">{{ $business->business_name ?? 'Mahindra Showroom Bhopal' }}</td>
        </tr>
        <tr>
            <td colspan="11" class="header-sub">Report: Goal Score Summary | Period: {{ $periodTitle }} | Generated: {{ date('d-M-Y H:i') }}</td>
        </tr>
        <tr><td colspan="11" style="border:none;"></td></tr>
        <thead>
            <tr>
                <th>Emp Code</th>
                <th>Employee Name</th>
                <th>Department</th>
                <th>Location</th>
                <th>Goal / KPI Title</th>
                <th>Category</th>
                <th>Weightage (%)</th>
                <th>Target</th>
                <th>Achieved</th>
                <th>Score (100)</th>
                <th>Weighted Score (%)</th>
                <th>Achievement Level</th>
                <th>Supervisor Feedback</th>
            </tr>
        </thead>
        <tbody>
            @foreach($goalScores as $gs)
                @php
                    $emp = $gs->employee;
                    $dept = $emp->currentWorkProfile->department->name ?? 'General';
                    $loc = $emp->currentWorkProfile->location->name ?? '';
                @endphp
                <tr>
                    <td>{{ $emp->employee_code ?? '' }}</td>
                    <td>{{ $emp->first_name ?? '' }} {{ $emp->last_name ?? '' }}</td>
                    <td>{{ $dept }}</td>
                    <td>{{ $loc }}</td>
                    <td>{{ $gs->goal_title }}</td>
                    <td>{{ $gs->category }}</td>
                    <td class="num">{{ $gs->weightage }}%</td>
                    <td>{{ $gs->target }}</td>
                    <td>{{ $gs->achieved }}</td>
                    <td class="num">{{ number_format($gs->score, 1) }}</td>
                    <td class="num">{{ number_format($gs->weighted_score, 2) }}%</td>
                    <td>{{ $gs->achievement_level }}</td>
                    <td>{{ $gs->reviewer_feedback }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
