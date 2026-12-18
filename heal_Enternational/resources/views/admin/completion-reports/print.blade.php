
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>
        Completion Report - {{ $report->report_no ?? '-' }}
    </title>

    @php
        $project = $report->project;
        $company = $project?->company;
        $client = $project?->client;
    @endphp

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #222;
            margin: 0;
            padding: 30px;
            background: #ffffff;
        }

        .print-action {
            margin-bottom: 20px;
        }

        .print-btn {
            background: #53a92c;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
        }

        .report-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            border-bottom: 3px solid #53a92c;
            padding-bottom: 16px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left h1 {
            margin: 0;
            font-size: 24px;
            color: #1d1d1d;
        }

        .header-left p {
            margin: 6px 0 0;
            color: #666;
            font-size: 13px;
        }

        .header-right {
            text-align: right;
        }

        .header-right strong {
            display: block;
            font-size: 14px;
            color: #277a0c;
        }

        .header-right span {
            color: #666;
            font-size: 12px;
        }

        .status-box {
            border: 1px solid #53a92c;
            background: #f2fff0;
            padding: 14px 16px;
            margin-bottom: 25px;
        }

        .status-box h3 {
            margin: 0 0 6px;
            font-size: 16px;
            color: #277a0c;
        }

        .status-box p {
            margin: 0;
            color: #444;
            line-height: 1.5;
        }

        .section-title {
            background: #f3f3f3;
            border-left: 4px solid #53a92c;
            padding: 9px 12px;
            margin: 22px 0 10px;
            font-size: 15px;
            font-weight: bold;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .details-table th,
        .details-table td {
            border: 1px solid #cfcfcf;
            padding: 9px 10px;
            text-align: left;
            vertical-align: top;
        }

        .details-table th {
            width: 32%;
            background: #fafafa;
            font-weight: bold;
        }

        .remarks-box {
            border: 1px solid #d5d5d5;
            min-height: 70px;
            padding: 12px;
            line-height: 1.5;
            background: #fcfcfc;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            gap: 70px;
            margin-top: 65px;
        }

        .signature-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #222;
            padding-top: 8px;
            font-size: 13px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            font-size: 11px;
            color: #777;
            border-top: 1px solid #dedede;
            padding-top: 12px;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-action {
                display: none;
            }

            .report-container {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="report-container">

    <div class="print-action">
        <button type="button" class="print-btn" onclick="window.print()">
            Print / Save as PDF
        </button>
    </div>

    <div class="header">
        <div class="header-left">
            <h1>Project Completion Report</h1>
            <p>Heal International</p>
        </div>

        <div class="header-right">
            <strong>{{ $report->report_no ?? '-' }}</strong>
            <span>
                Generated:
                {{ $report->created_at ? $report->created_at->format('d M Y h:i A') : '-' }}
            </span>
        </div>
    </div>

    <div class="status-box">
        <h3>Project Completion Status: Approved</h3>
        <p>
            This document confirms that the project has received final approval
            and has been marked as completed in the Heal International system.
        </p>
    </div>

    <div class="section-title">Report Information</div>

    <table class="details-table">
        <tr>
            <th>Report Number</th>
            <td>{{ $report->report_no ?? '-' }}</td>
        </tr>

        <tr>
            <th>Generated By</th>
            <td>{{ $report->generatedBy?->name ?? '-' }}</td>
        </tr>

        <tr>
            <th>Generated On</th>
            <td>
                {{ $report->created_at ? $report->created_at->format('d M Y h:i A') : '-' }}
            </td>
        </tr>
    </table>

    <div class="section-title">Project Information</div>

    <table class="details-table">
        <tr>
            <th>Project Name</th>
            <td>{{ $project?->project_name ?? '-' }}</td>
        </tr>

        <tr>
            <th>Project Type</th>
            <td>{{ $project?->project_type ?? '-' }}</td>
        </tr>

        <tr>
            <th>EC Classification</th>
            <td>
                {{ $project?->ec_project_classification
                    ? ucfirst($project->ec_project_classification)
                    : '-' }}
            </td>
        </tr>

        <tr>
            <th>Final Decision</th>
            <td>{{ ucfirst($project?->final_decision ?? '-') }}</td>
        </tr>

        <tr>
            <th>Decision Date</th>
            <td>
                {{ $project?->decision_date
                    ? \Carbon\Carbon::parse($project->decision_date)->format('d M Y')
                    : '-' }}
            </td>
        </tr>

        <tr>
            <th>Application ID</th>
            <td>
                {{ $project?->application_id_parivesh
                    ?? $project?->application_id_mppcb
                    ?? '-' }}
            </td>
        </tr>

        <tr>
            <th>Submission Portal</th>
            <td>{{ $project?->submission_portal ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">Company Information</div>

    <table class="details-table">
        <tr>
            <th>Company Name</th>
            <td>{{ $company?->name ?? '-' }}</td>
        </tr>

        <tr>
            <th>Contact Person</th>
            <td>{{ $company?->contact_person ?? '-' }}</td>
        </tr>

        <tr>
            <th>Mobile</th>
            <td>{{ $company?->contact_mobile ?? '-' }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $company?->contact_email ?? '-' }}</td>
        </tr>

        <tr>
            <th>Address</th>
            <td>
                {{ $company?->address ?? '-' }}
                @if($company?->district)
                    , {{ $company->district }}
                @endif
                @if($company?->state)
                    , {{ $company->state }}
                @endif
            </td>
        </tr>
    </table>

    <div class="section-title">Client Information</div>

    <table class="details-table">
        <tr>
            <th>Client Name</th>
            <td>{{ $client?->name ?? '-' }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $client?->email ?? '-' }}</td>
        </tr>

        <tr>
            <th>Mobile</th>
            <td>{{ $client?->mobile ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">Completion Remarks</div>

    <div class="remarks-box">
        {{ $report->remarks ?? 'Project completed successfully.' }}
    </div>

    <div class="signature-section">
        <div class="signature-box">
            Prepared By
        </div>

        <div class="signature-box">
            Authorized Signatory
        </div>
    </div>

    <div class="footer">
        This is a system-generated completion report from Heal International.
    </div>

</div>

</body>
</html>

