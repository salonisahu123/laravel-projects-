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

    $bagTypes = $bagTypes ?? [];
    $reportData = $reportData ?? [];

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
        @if(empty($reportData))
        <table class="table-report" style="margin-top:10px;">
            <thead>
                <tr>
                    <th>Date</th>
                    @foreach($bagTypes as $type)
                        <th>{{ $type }}</th>
                    @endforeach
                    <th style="text-align:center; font-weight:800 !important;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="{{ count($bagTypes) + 2 }}" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td>
                </tr>
            </tbody>
        </table>
        @else
        @foreach($reportData as $donorType => $dates)
       <table class="table-report" style="margin-top:10px;">
           
    <thead>
        <tr>
        <td colspan="{{ count($bagTypes) + 2 }}" style="background:#eee; font-weight:bold;">
            Donor Type : {{ $donorType }}
        </td>
    </tr>
        <tr>
            <th>Date</th>

            @foreach($bagTypes as $type)
                <th>{{ $type }}</th>
            @endforeach

            <th  style="text-align:center; font-weight:800 !important;">Total</th>
        </tr>
    </thead>

    <tbody>



    <!-- Donor Type Header Row -->
    

    @php
        $grandTotal = 0;
        $columnTotals = array_fill_keys($bagTypes, 0);
    @endphp

    @foreach($dates as $date => $bags)
        @php $rowTotal = 0; @endphp

        <tr>
            <td  style="text-align:center;">{{ \Carbon\Carbon::parse($date)->format('d/M/Y') }}</td>

            @foreach($bagTypes as $type)
                @php
                    $count = $bags[$type] ?? 0;
                    $rowTotal += $count;
                    $columnTotals[$type] += $count;
                @endphp

                <td style="text-align:center;">
                    {{ $count }}
                </td>
            @endforeach

            <td style="text-align:center;">
                <strong style="text-align:center; font-weight:800 !important;">{{ $rowTotal }}</strong>
            </td>
        </tr>

        @php $grandTotal += $rowTotal; @endphp
    @endforeach

    <!-- Donor Type Total Row -->
    <tr>
        <td style=" font-weight:800 !important;"><strong>Total</strong></td>

        @foreach($bagTypes as $type)
            <td style="text-align:center; font-weight:800 !important;">
                <strong style="text-align:center; font-weight:800 !important;">{{ $columnTotals[$type] }}</strong>
            </td>
        @endforeach

        <td style="text-align:center; font-weight:800 !important;">
            <strong style="text-align:center; font-weight:800 !important;">{{ $grandTotal }}</strong>
        </td>
    </tr>



</tbody>
</table>
@endforeach
@endif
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
