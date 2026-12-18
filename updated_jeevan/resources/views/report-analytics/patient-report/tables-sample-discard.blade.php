<style>
@media print {

    /* Hide complete page */
    body * {
        visibility: hidden !important;
    }

    /* Show only report */
    #printArea,
    #printArea * {
        visibility: visible !important;
    }

    /* Report position */
    #printArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        background: #fff;
    }

    /* Hide print button */
    .btn,
    button,
    .card-header,
    .navbar,
    .sidebar,
    .main-header,
    .main-sidebar,
    .footer,
    .page-header,
    .breadcrumb,
    .d-flex.justify-content-end {
        display: none !important;
    }

    @page {
        size: landscape;
        margin: 8mm;
    }

    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    table th,
    table td {
        border: 1px solid #000 !important;
        padding: 4px !important;
        font-size: 11px !important;
        word-break: break-word;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>


    <!-- PRINT BUTTON + TABLE -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">

                                <!-- PRINT BUTTON -->
                                <div class="d-flex justify-content-end mb-3">
                                    <button class="btn btn-dark" onclick="printReport()">
                                        <i class="fa fa-print"></i> Print Report
                                    </button>
                                </div>

                                <!-- PRINT AREA START -->

                            <?php

$user = Auth::user();

if (strtolower($user->is_admin) === 'staff') {

    // Staff → get Blood Bank admin user
    $getbloodbank = DB::table('users')
        ->whereRaw(
            "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
            [str_replace(' ', '', strtolower($user->blood_bank_name))]
        )
        ->whereRaw("LOWER(is_admin) = 'blood_bank'")
        ->first();

} else {

    // Admin / Blood Bank → use own details
    $getbloodbank = $user;
}
?>
<div id="printArea">

    <div class="report-header">
        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
        <h3 style="color:white">{{ $getbloodbank->address }}</h3>
          <h3 style="color:white">License No. - {{ $getbloodbank->licence_no }}</h3>
        <h3 style="color:white">{{ $getbloodbank->mobile }}</h3>
    </div>

    <div class="report-title">
        <h3>{{ $reportName }}</h3>
        <div class="report-sub">
            <span>From - {{ $fromDate }}</span>
            <span>To - {{ $toDate }}</span>
        </div>
    </div>
<div class="table-responsive-print">
    <table>
<thead>
<tr>
    <th>SN</th>
    <th>Request Date Time</th>
    <th>Patient Name</th>
    <th>Hospital</th>
    <th>Patient Barcode</th>
    <th>BG</th>
    <th>Sample Discard Date</th>
</tr>
</thead>

<tbody>
        @if(isset($data) && count($data) > 0)

@foreach($data as $row)
@php
    // Patient Name
    $patient_name = trim($row->first_name . ' ' . ($row->middle_name ?? '') . ' ' . $row->last_name);

    // Raw DateTime (Use this for calculations)
    $rawIssueDateTime = $row->bag_issue_date && $row->bag_issue_time
        ? $row->bag_issue_date . ' ' . $row->bag_issue_time
        : null;

    // Display Issue Date (formatted)
    $bagIssueDateTime = $rawIssueDateTime
        ? \Carbon\Carbon::parse($rawIssueDateTime)->format('d/M/Y h:i A')
        : 'N/A';

    // Calculate Discard Date Safely
    try {
        $discardDate = $rawIssueDateTime
            ? \Carbon\Carbon::parse($rawIssueDateTime)->addDays(7)->format('d/M/Y')
            : 'N/A';
    } catch (\Exception $e) {
        $discardDate = 'Invalid Date';
    }

    // Other dates
    $collectionDate = $row->collection_date ?? 'N/A';
    $expiryDate = $row->expiry_date ?? 'N/A';
@endphp

<tr>
    <td style="text-align:center;">{{ $loop->iteration }}</td>
    <td style="text-align:center;">{{ $bagIssueDateTime }}</td>
    <td style="text-align:center;">{{ $patient_name ?: 'N/A' }}</td>
    <td style="text-align:center;">{{ $row->hospital ?? 'N/A' }}</td>
    <td style="text-align:center;">{{ $row->unique_no }}</td>
    <td style="text-align:center;">{{ $bloodGroups[$row->blood_group] ?? $row->blood_group }}</td>

    <!-- Discard Date -->
    <td style="text-align:center;">{{ $discardDate }}</td>
</tr>

@endforeach

        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>


    
    </table>
</div>
    <div class="signature-section">
        <div class="left-sign">
            <strong>Sign. of Tech. Sup. :</strong> ______________________
        </div>

        <div class="right-sign">
            <strong>Sign. of MO/BTO :</strong> ______________________
        </div>
    </div>
 
</div>





                                <!-- PRINT AREA END -->

                            </div>
                        </div>
                    </div>
                </div>
