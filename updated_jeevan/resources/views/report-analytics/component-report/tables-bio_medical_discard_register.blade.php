 <style>
/* For screen view: allow horizontal scroll */
.table-responsive-print {
    width: 100%;
    overflow-x: auto;
}

/* Prevent table from breaking layout */
.table-report {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* forces equal column widths */
}

/* Make text wrap inside cells */
.table-report th,
.table-report td {
    word-wrap: break-word;
    white-space: normal !important;
    padding: 4px;
    font-size: 12px;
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
        width:fit-content !important;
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

    // Staff -> get Blood Bank admin user
    $getbloodbank = DB::table('users')
        ->whereRaw(
            "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
            [str_replace(' ', '', strtolower($user->blood_bank_name))]
        )
        ->whereRaw("LOWER(is_admin) = 'blood_bank'")
        ->first();

} else {

    // Admin / Blood Bank -> use own details
    $getbloodbank = $user;
}
?>
    <div id="printArea">

        <div class="report-header">
            <h1>{{$getbloodbank->blood_bank_name}}</h1>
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
      <table class="table-report">
<thead>
    <tr>
        <th>Sr. No.</th>
        <th>Discard No.</th>
        <th>Unit No.</th>
        <th>Component</th>
        <th>Collection Date</th>
        <th>Discard Date</th>
        <th>Method</th>
        <th>Handed Over To</th>
        <th>Reason for Discard</th>
        <th>Sign of Tech Sup</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>



<tbody>
        @if(isset($data) && count($data) > 0)

@foreach($data as $index => $row)
@php
    $rawCollDate = $row->collection_date 
        ?? optional($row->componentData)->collection_date 
        ?? optional($row->donor)->donation_date 
        ?? optional($row->donor)->created_at;
    $collDateFormatted = '-';
    if ($rawCollDate) {
        try {
            $collDateFormatted = \Carbon\Carbon::parse($rawCollDate)->format('d-m-Y');
        } catch (\Exception $e) {
            $collDateFormatted = $rawCollDate;
        }
    }
@endphp
<tr>
    <td style="text-align:center;">{{ $loop->iteration }}</td>
    <td style="text-align:center;">{{ $loop->iteration }}</td>
    <td style="text-align:center;">{{ $row->bagbarcode }}</td>
    <td style="text-align:center;">{{ $row->component_name }}</td>
    <td style="text-align:center;">{{ $collDateFormatted }}</td>
    <td style="text-align:center;">{{ optional($row->created_at)->format('d-m-Y') }}</td>
    <td style="text-align:center;">Bio-Medical</td>
    <td style="text-align:center;">{{ $row->handed_over_to_mpcc_by ?? '-' }}</td>
    <td style="text-align:center;">{{ $row->reason ?? '-' }}</td>
    <td></td>
    <td></td>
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
