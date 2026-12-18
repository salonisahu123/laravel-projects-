<style>

/* ==========================================
   PRINT AREA
========================================== */
#printArea{
    width:100%;
    font-family:Arial, Helvetica, sans-serif !important;
}

/* ==========================================
   HEADER
========================================== */
.report-header{
    background:#133C5A !important;
    color:#fff !important;
    text-align:center;
    padding:15px;
    margin-bottom:15px;

    -webkit-print-color-adjust:exact;
    print-color-adjust:exact;
}

.report-header h1{
    margin:0;
    font-size:24px;
    font-weight:700;
    color:#fff !important;
    line-height:1.2;
}

.report-header h3{
    margin:3px 0;
    font-size:15px;
    font-weight:600;
    color:#fff !important;
    line-height:1.2;
}

/* ==========================================
   TITLE
========================================== */
.report-title{
    text-align:center;
    margin-bottom:15px;
}

.report-title h3{
    margin:0;
    font-size:20px;
    font-weight:700;
    color:#000;
}

.report-sub{
    display:flex;
    justify-content:center;
    gap:40px;
    margin-top:6px;
    font-size:13px;
    font-weight:600;
}

/* ==========================================
   TABLE
========================================== */
.table-responsive-print{
    width:100%;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}

table th,
table td{
    border:1px solid #000 !important;
    padding:4px 3px !important;

    text-align:center !important;
    vertical-align:middle !important;

    font-family:Arial, Helvetica, sans-serif !important;
    font-size:13px !important;
    color:#000 !important;

    line-height:1.15 !important;

    white-space:normal !important;
    word-break:break-word !important;
    overflow-wrap:break-word !important;
}

table th{
    background:#f3f4f6 !important;
    font-weight:700 !important;
}

table td{
    font-weight:400 !important;
}

/* ==========================================
   SIGNATURE
========================================== */
.signature-section{
    margin-top:35px;
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
}

.signature-section strong{
    font-size:11px;
    font-weight:700;
}

/* ==========================================
   PRINT CSS
========================================== */
@media print{

    @page{
        size:landscape;
        margin:8mm;
    }

    html,
    body{
        margin:0 !important;
        padding:0 !important;
        width:100% !important;

        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    body *{
        visibility:hidden !important;
    }

    #printArea,
    #printArea *{
        visibility:visible !important;
    }

    #printArea{
        position:absolute !important;
        left:0 !important;
        top:0 !important;
        width:100% !important;
    }

    .btn,
    button,
    .navbar,
    .sidebar,
    .breadcrumb,
    .card-header,
    .card-footer,
    header,
    footer{
        display:none !important;
    }

    .table-responsive-print{
        overflow:visible !important;
        width:100% !important;
    }

    table{
        width:100% !important;
        border-collapse:collapse !important;
        table-layout:fixed !important;
    }

    table th,
    table td{
        border:1px solid #000 !important;
        padding:4px 3px !important;

        text-align:center !important;
        vertical-align:middle !important;

        font-family:Arial, Helvetica, sans-serif !important;
        font-size:11px !important;
        color:#000 !important;

        line-height:1.15 !important;

        white-space:normal !important;
        word-break:break-word !important;
        overflow-wrap:break-word !important;
    }

    table th{
        background:#f3f4f6 !important;
        font-weight:700 !important;
    }

    table td{
        font-weight:400 !important;
    }

    thead{
        display:table-header-group;
    }

    tfoot{
        display:table-footer-group;
    }

    tr{
        page-break-inside:avoid !important;
        page-break-after:auto !important;
    }

    .signature-section{
        page-break-inside:avoid;
        margin-top:30px;
    }

    .signature-section strong{
        font-size:11px !important;
        font-weight:700 !important;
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
    <div id="printArea">

        <div class="report-header">
            <h1>{{$getbloodbank->blood_bank_name}}</h1>
            <h3 style="color:white">{{$getbloodbank->address}}</h3>
              <h3 style="color:white">License No. - {{ $getbloodbank->licence_no }}</h3>
             <h3 style="color:white">{{$getbloodbank->mobile}}</h3>
        </div>

        <div class="report-title">
           <h3>{{ $reportName }}</h3>
            <div class="report-sub">
                <span>From - {{ $fromDate }}</span>
                <span>To - {{ $toDate }}</span>
            </div>
        </div>

      <table>
    <thead>
        <tr>
            <th rowspan="2">SN</th>
            <th rowspan="2">Test Date & Time</th>
            <th rowspan="2">Patient Name / Sample ID</th>
            <th rowspan="2">Blood Group</th>
            <th rowspan="2">Hospital / Doctor</th>
            <th colspan="3" style="text-align:center;">Weak D Test</th>
            <th rowspan="2">Sign of Tech Sup/Tech</th>
                <th rowspan="3">Sign of MO/BTO</th>
        </tr>
        <tr>
            <th>IgG+M</th>
            <th>IgG+M(2)</th>
            <th>IgG</th>
        </tr>
    </thead>

    <tbody>
        @if(isset($data) && count($data) > 0)

        @foreach($data as $row)

        @php
            // Patient Full Name
            $patient_name = trim($row->first_name . ' ' . ($row->middle_name ?? '') . ' ' . $row->last_name);

            // Test Date & Time
            $testDateTime = \Carbon\Carbon::parse($row->date . ' ' . $row->time)
                                ->format('d/M/Y h:i A');
        @endphp
        
        <tr>
            <td style="text-align:center">{{ $loop->iteration }}</td>
            <td style="text-align:center">{{ $testDateTime }}</td>
            <td style="text-align:center">{{ $patient_name }} / {{ $row->unique_no }}</td>
            <td  style="text-align:center">{{ $bloodGroups[$row->blood_group] ?? $row->blood_group }}</td>
            <td style="text-align:center">{{ $row->hospital ?? '-' }}</td>
            <td style="text-align:center">{{ $row->igg_m1 }}</td>     <!-- IgG+M -->
            <td style="text-align:center">{{ $row->igg_m2 }}</td>     <!-- IgG+M(2) -->
            <td style="text-align:center">{{ $row->igg_m }}</td>      <!-- IgG -->
            <td  style="text-align:center">{{ $row->validated_by_name }}</td>
                         <td style="text-align:center"></td>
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
