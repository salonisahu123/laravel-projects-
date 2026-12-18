<style>
/* For screen view: allow horizontal scroll */
.table-responsive-print {
    width: 100%;
    overflow-x: auto;
}

.table-report {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.table-report th,
.table-report td {
    word-wrap: break-word;
    white-space: normal !important;
    padding: 4px;
    font-size: 12px;
    border: 1px solid #000;
}

/* PRINT MODE FIX */
@media print {
    @page {
        size: landscape;
        margin: 10mm;
    }

    .table-responsive-print {
        overflow: visible !important;
    }

    .table-report {
        width: 100% !important;
        font-size: 11px;
    }

    .table-report th,
    .table-report td {
        padding: 3px;
        word-break: break-word;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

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
$bloodGroups = [
    'A+' => 'A Rh Positive',
    'A-' => 'A Rh Negative',
    'B+' => 'B Rh Positive',
    'B-' => 'B Rh Negative',
    'AB+' => 'AB Rh Positive',
    'AB-' => 'AB Rh Negative',
    'O+' => 'O Rh Positive',
    'O-' => 'O Rh Negative',
    'A'  => 'A Rh Du Positive',
    'BomO+'  => 'Bom O Rh Positive',
    'BomO-'  => 'Bom O Rh Negative',
    'A2B+'  => 'A2B Rh Positive',
    'A2B-'  => 'A2B Rh Negative',
    'A2+'  => 'A2 Rh Positive',
    'A2-'  => 'A2 Rh Negative',
];
?>

<div id="printArea">

    <div class="report-header text-center">
        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
        <h3 style="color:white">{{ $getbloodbank->address }}</h3>
            <h3 style="color:white">License No. - {{ $getbloodbank->licence_no }}</h3>
        <h3 style="color:white">{{ $getbloodbank->mobile }}</h3>
    </div>

    <div class="report-title text-center">
        <h3>{{ $reportName }}</h3>
        <div class="report-sub">
            <span>From - {{ $fromDate }}</span>
            <span>To - {{ $toDate }}</span>
        </div>
    </div>

    <div class="table-responsive-print">
    <table class="table-report">
        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>Collection Date</th>
                <th>Bag No.</th>
                <th>Name of Donor</th>
                <th>Blood Group</th>
                <th>Mobile No.</th>
                <th>Address</th>
                <th>City</th>
            </tr>
        </thead>

        <tbody>
        @if(isset($data) && count($data) > 0)

        @foreach($data as $row)

        @php
            $key = $row->mobile . '|' . $row->dob . '|' . $row->gender;

            $donorName = trim(
                ($row->prefix ? $row->prefix.' ' : '') .
                $row->first_name.' '.
                ($row->middle_name ?? '').' '.
                ($row->last_name ?? '')
            );
        @endphp

        <tr>
            <td  style="text-align:center;">{{ $loop->iteration }}</td>

            <td  style="text-align:center;">
                {{ \Carbon\Carbon::parse($row->created_at)->format('d/M/Y') }}
            </td>

            <td  style="text-align:center;">{{ $row->unique_number }}</td>

            <td  style="text-align:center;">
                {{ $donorName }}
                ({{ $donationCounts[$key] ?? 1 }})
            </td>

            <td  style="text-align:center;">
                {{ $bloodGroups[$row->blood_group] ?? $row->blood_group }}
            </td>

            <td  style="text-align:center;">{{ $row->mobile }}</td>

            <td  style="text-align:center;">{{ $row->address }}</td>

            <td  style="text-align:center;">{{ $row->district }}</td>
        </tr>

        @endforeach
        
        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
    </table>
</div>

    <div class="signature-section mt-4 d-flex justify-content-between">
        <div><strong>Sign. of Tech. Sup. :</strong> ______________________</div>
        <div><strong>Sign. of MO/BTO :</strong> ______________________</div>
    </div>

</div>

                

            </div>
        </div>
    </div>
</div>