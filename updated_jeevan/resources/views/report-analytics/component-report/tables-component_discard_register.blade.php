 <style>
.table-responsive-print {
    width: 100%;
    overflow-x: auto;
}

.table-report,
.table-report table,
#printArea table {
    width: 100%;
    border-collapse: collapse;
}

#printArea th,
#printArea td {
    text-align: center !important;
    vertical-align: middle !important;
    padding: 4px;
    font-size: 12px;
    word-wrap: break-word;
    white-space: normal !important;
    border: 1px solid #000;
}

#printArea th {
    font-weight: bold;
}

@media print {

    @page {
        size: landscape;
        margin: 10mm;
    }

    body,
    #printArea,
    #printArea table,
    #printArea thead,
    #printArea tbody,
    #printArea tr,
    #printArea th,
    #printArea td {
        text-align: center !important;
        vertical-align: middle !important;
    }

    #printArea table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    #printArea th,
    #printArea td {
        border: 1px solid #000 !important;
        padding: 4px !important;
        font-size: 11px !important;
    }

    .table-responsive-print {
        overflow: visible !important;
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
      <table>
<thead>
    <tr>
        <th>SN</th>
        <th>Discard Date</th>
        <th>Discard No.</th>
        <th>Bag Type / Mfg.</th>
        <th>Unit No.</th>
        <th>Component</th>
        <th>Collection Date</th>
        <th>Expiry Date</th>
        <th>Blood Group</th>
        <th>Reason Of Discard</th>
        <th>Discard By</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>



<tbody>
        @if(isset($data) && count($data) > 0)

    
@foreach ($data as $row)
<tr>
    <td align="center">{{ $loop->iteration }}</td>
    <td align="center">{{ optional($row->created_at)->format('d-m-Y') }}</td>
    <td align="center">{{ $loop->iteration }}</td>
    <td align="center">
        {{ $row->donor->bag_type ?? '-' }}
        /
        {{ $row->donor->manufacturer }}
    </td>
    <td align="center">{{ $row->bagbarcode }}</td>
    <td align="center">{{ $row->component_name }}</td>
    <td align="center">{{ optional($row->componentData)->collection_date }}</td>
    <td align="center">{{ optional($row->componentData)->expired_date }}</td>
    <td align="center">{{ $row->donor->blood_group ?? '-' }}</td>
    <td align="center">
        {{ $row->reason }}<br>
        <small style="color: gray;">({{ ucwords(str_replace('_', ' ', $row->discard_type)) }})</small>
    </td>
    <td align="center">{{ $row->user->name ?? '-' }}</td>
    <td align="center"></td>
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
