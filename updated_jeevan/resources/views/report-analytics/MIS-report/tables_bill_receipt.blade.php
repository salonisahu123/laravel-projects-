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

    <div id="printArea">

        <div class="report-header">
            <h1>{{$getbloodbank->blood_bank_name}}</h1>
            <h3 style="color:white">{{$getbloodbank->address}}</h3>
             <h3 style="color:white">License. No.: {{ $getbloodbank->licence_no ?? '' }}</h3>
             <h3 style="color:white">{{$getbloodbank->mobile}}</h3>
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
        <th>Sr. No.</th>
        <th>Collection Date</th>
        <th>Unit No. / Tube No.</th>
        <th>Bag Type / Mfg.</th>
        <th>Donor Name / Address & Contact No.</th>
        <th>BG</th>

        <th>HIV I & II</th>
        <th>HBsAg</th>
        <th>HCV</th>
        <th>VDRL</th>
        <th>MP</th>
        <th>Irregular Antibodies</th>

        <th>Component / Qty ml.</th>
        <th>Expiry Date</th>
        <th>Utilisation No.</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>




<tbody>
        @if(isset($data) && count($data) > 0)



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
