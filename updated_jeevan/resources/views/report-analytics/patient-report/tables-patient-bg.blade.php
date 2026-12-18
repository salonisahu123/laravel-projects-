<style>
#printArea{
    width:100%;
    font-family:Arial, Helvetica, sans-serif;
}

/* HEADER */
.report-header{
    background:#133C5A !important;
    color:#fff;
    text-align:center;
    padding:15px;
    margin-bottom:15px;
}

.report-header h1{
    margin:0;
    font-size:24px;
    font-weight:700;
    color:#fff !important;
}

.report-header h3{
    margin:3px 0;
    font-size:15px;
    font-weight:600;
    color:#fff !important;
}

/* TITLE */
.report-title{
    text-align:center;
    margin-bottom:15px;
}

.report-title h3{
    margin:0;
    font-size:20px;
    font-weight:700;
}

.report-sub{
    display:flex;
    justify-content:center;
    gap:40px;
    margin-top:6px;
    font-size:13px;
    font-weight:600;
}

/* TABLE */
.table-responsive-print{
    width:100%;
    overflow-x:auto;
}

.print-table-only{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}

.print-table-only th,
.print-table-only td{
    border:1px solid #000;
    padding:9px 6px;
    text-align:center;
    vertical-align:middle;
    font-family:Arial, Helvetica, sans-serif !important;
    font-size:13px !important;
    font-weight:400 !important;
    line-height:1.25;
    color:#000 !important;
    white-space:normal !important;
    word-break:break-word;
    overflow-wrap:break-word;
}

.print-table-only th{
    background:#f3f4f6 !important;
    font-size:13px !important;
    font-weight:700 !important;
    line-height:1.2;
}

/* SIGN */
.signature-section{
    margin-top:35px;
    display:flex;
    justify-content:space-between;
    font-size:13px;
}

.signature-section strong{
    font-size:13px;
    font-weight:700;
}

/* PRINT */
@media print{

    @page{
        size:landscape;
        margin:8mm;
    }

    body *{
        visibility:hidden;
    }

    #printArea,
    #printArea *{
        visibility:visible;
    }

    #printArea{
        position:absolute;
        left:0;
        top:0;
        width:100%;
        font-family:Arial, Helvetica, sans-serif !important;
    }

    .btn,
    .card-header,
    .card-footer,
    .navbar,
    .sidebar{
        display:none !important;
    }

    .table-responsive-print{
        overflow:visible !important;
        width:100% !important;
    }

    .print-table-only{
        width:100% !important;
        border-collapse:collapse !important;
        table-layout:fixed !important;
    }

    .print-table-only th,
    .print-table-only td{
        font-family:Arial, Helvetica, sans-serif !important;
        font-size:10px !important;
        font-weight:400 !important;
        padding:4px 3px !important;
        line-height:1.15 !important;
        text-align:center !important;
        vertical-align:middle !important;
        color:#000 !important;
        border:1px solid #000 !important;
        white-space:normal !important;
        word-break:break-word !important;
        overflow-wrap:break-word !important;
    }

    .print-table-only th{
        background:#f3f4f6 !important;
        font-size:10px !important;
        font-weight:700 !important;
    }

    thead{
        display:table-header-group;
    }

    tfoot{
        display:table-footer-group;
    }

    tr{
        page-break-inside:avoid;
        page-break-after:auto;
    }

    .signature-section{
        page-break-inside:avoid;
        font-size:11px !important;
    }

    .signature-section strong{
        font-size:11px !important;
    }

    *{
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .report-header{
        background:#133C5A !important;
    }

    .report-header h1,
    .report-header h3{
        color:#fff !important;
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
<div id="printArea" >

    <div class="report-header" style="background-color:#133C5A !important;">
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

   <table class="print-table-only">
    <thead>
        <tr>
            <th rowspan="2">SN</th>
            <th rowspan="2">BG Date & Time</th>
            <th rowspan="2">Patient / Sample ID</th>
            <th rowspan="2">Hospital / Doctor</th>
            <th colspan="4">Cell Grouping</th>
            <th rowspan="2">DU Test</th>
            <th colspan="3">Serum Grouping</th>
            <th rowspan="2">Blood Group</th>
            <th rowspan="2">Sign of Tech Sup/Tech</th>
            <th rowspan="2">Sign of MO/BTO</th>
        </tr>
        <tr>
            <th>Anti-A</th>
            <th>Anti-B</th>
            <th>Anti-D</th>
            <th>Anti-AB</th>

            <th>A Cells</th>
            <th>B Cells</th>
            <th>O Cells</th>
        </tr>
    </thead>

    <tbody>
        @if(isset($data) && count($data) > 0)

        @foreach($data as $row)
        @php
            $patient_name = trim($row->first_name . ' ' . ($row->middle_name ?? '') . ' ' . $row->last_name);
            $testDateTime = \Carbon\Carbon::parse($row->date . ' ' . $row->time)->format('d/M/Y h:i A');
        @endphp

        <tr>
    <td style="text-align:center; vertical-align:middle;">{{ $loop->iteration }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $testDateTime }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $patient_name }} / {{ $row->unique_no }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $row->hospital ?? '-' }}</td>

    <td style="text-align:center; vertical-align:middle;">{{ $row->anti_a ?? '-' }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $row->anti_b ?? '-' }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $row->anti_d1 ?? '-' }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $row->anti_ab ?? '-' }}</td>

    <td style="text-align:center; vertical-align:middle;">{{ $row->igg_m ?? '-' }}</td>

    <td style="text-align:center; vertical-align:middle;">{{ $row->a_cell ?? '-' }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $row->b_cell ?? '-' }}</td>
    <td style="text-align:center; vertical-align:middle;">{{ $row->o_cell ?? '-' }}</td>

    <td style="text-align:center; vertical-align:middle;">
        {{ $bloodGroups[$row->blood_group] ?? $row->blood_group }}
    </td>

    <td style="text-align:center; vertical-align:middle;">{{ $row->validated_by_name }}</td>

    <td style="text-align:center; vertical-align:middle;"></td>
</tr>
        @endforeach
    
        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
</table>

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
<script>
function printReport() {
    window.print();
}
</script>