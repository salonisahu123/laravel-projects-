<style>
/* For screen view: allow horizontal scroll */
.table-responsive-print {
    width: 100%;
    overflow-x: auto;
}

/* Prevent table from breaking layout */
.table-responsive-print table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
    table-layout: auto;
}

/* Make text wrap inside cells */
.table-responsive-print th,
.table-responsive-print td {
    word-wrap: break-word;
    white-space: normal !important;
    padding: 6px 4px;
    font-size: 12px;
    border: 1px solid #dee2e6;
    text-align: center;
    vertical-align: middle;
}

.table-responsive-print th {
    background: #f3f4f6;
    font-weight: bold;
}

/* Ensure empty signature columns have enough width */
.table-responsive-print th:nth-child(10),
.table-responsive-print td:nth-child(10),
.table-responsive-print th:nth-child(11),
.table-responsive-print td:nth-child(11) {
    width: 100px !important;
    min-width: 100px !important;
}

/* PRINT MODE FIX */
@media print {
    @page {
        size: landscape;
        margin: 8mm;
    }

    .table-responsive-print {
        overflow: visible !important;
        width: 100% !important;
    }

    .table-responsive-print table {
        width: 100% !important;
        min-width: 100% !important;
        table-layout: fixed !important;
    }

    .table-responsive-print th,
    .table-responsive-print td {
        padding: 4px !important;
        font-size: 11px !important;
        width: auto !important;
    }
}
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
        <th>Autoclave Date</th>
        <th>Autoclave Start Time</th>
        <th>Autoclave Stop Time</th>
        <th>Method</th>
        <th>Reason for Discard</th>
        <th>Sign of Tech Sup</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>



<tbody>
        @if(isset($data) && count($data) > 0)

@foreach($data as $index => $row)
<tr>
    <td style="text-align:center;">{{ $loop->iteration }}</td>
    <td style="text-align:center;">{{ $loop->iteration }}</td>
    <td style="text-align:center;">{{ $row->bagbarcode }}</td>
    <td style="text-align:center;">{{ $row->component_name }}</td>
    <td style="text-align:center;">{{ optional($row->created_at)->format('d-m-Y') }}</td>
    <td style="text-align:center;">{{ $row->auto_clave_start ? \Carbon\Carbon::createFromFormat('H:i', $row->auto_clave_start)->format('h:i A') : '-' }}</td>
    <td style="text-align:center;">{{ $row->auto_clave_end ? \Carbon\Carbon::createFromFormat('H:i', $row->auto_clave_end)->format('h:i A') : '-' }}</td>
    <td style="text-align:center;">Autoclave</td>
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
