    <!-- PRINT BUTTON + TABLE -->
<style>

/* ===========================
   REPORT AREA
=========================== */
#printArea{
    width:100%;
    font-family:Arial, Helvetica, sans-serif;
}

/* ===========================
   TABLE WRAPPER
=========================== */
.table-scroll{
    width:100%;
    overflow-x:auto;
    margin-bottom:25px;
}

/* ===========================
   TABLE
=========================== */
.table-scroll table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed !important;
    font-size:11px;
}

/* ===========================
   CELLS
=========================== */
.table-scroll th,
.table-scroll td{
    border:1px solid #000;
    padding:4px 3px;
    text-align:center !important;
    vertical-align:middle;

    /* LONG NUMBERS FIX */
    white-space:normal !important;
    word-break:break-all !important;
    overflow-wrap:anywhere !important;
}

/* ===========================
   HEADER
=========================== */
.table-scroll th{
    background:#f2f2f2;
    font-weight:700;
}

/* ===========================
   COLUMN WIDTHS
=========================== */

/* SN */
.table-scroll th:first-child,
.table-scroll td:first-child{
    width:40px !important;
}

/* EXPIRY DATE */
.table-scroll th:nth-child(2),
.table-scroll td:nth-child(2){
    width:90px !important;
}

/* TOTAL */
.table-scroll th:last-child,
.table-scroll td:last-child{
    width:60px !important;
}

/* BLOOD GROUP COLUMNS */
.table-scroll th:not(:first-child):not(:nth-child(2)):not(:last-child),
.table-scroll td:not(:first-child):not(:nth-child(2)):not(:last-child){
    width:auto !important;
}

/* ===========================
   COMPONENT TITLE
=========================== */
#printArea h4{
    margin:0 0 10px;
    font-size:14px;
    font-weight:700;
}

/* ===========================
   REPORT HEADER
=========================== */
.report-header{
    text-align:center;
    margin-bottom:15px;
}

.report-header h1{
    margin:0;
    font-size:24px;
}

.report-header h3{
    margin:3px 0;
    font-size:14px;
}

/* ===========================
   REPORT TITLE
=========================== */
.report-title{
    text-align:center;
    margin-bottom:15px;
}

.report-title h3{
    margin:0;
    font-size:18px;
}

.report-sub{
    margin-top:5px;
    display:flex;
    justify-content:center;
    gap:30px;
    font-size:13px;
}

/* ===========================
   PRINT
=========================== */
@media print{

    @page{
        size:A4 landscape;
        margin:8mm;
    }

    body{
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .btn,
    .btn-dark{
        display:none !important;
    }

    #printArea{
        width:100%;
    }

    .table-scroll{
        overflow:visible !important;
    }

    .table-scroll table{
        width:100% !important;
        table-layout:fixed !important;
        font-size:10px !important;
    }

    .table-scroll th,
    .table-scroll td{
        padding:3px 2px !important;

        white-space:normal !important;
        word-break:break-all !important;
        overflow-wrap:anywhere !important;
    }

    /* SN */
    .table-scroll th:first-child,
    .table-scroll td:first-child{
        width:35px !important;
    }

    /* Expiry Date */
    .table-scroll th:nth-child(2),
    .table-scroll td:nth-child(2){
        width:80px !important;
    }

    /* Total */
    .table-scroll th:last-child,
    .table-scroll td:last-child{
        width:50px !important;
    }

    tr{
        page-break-inside:avoid !important;
    }

    thead{
        display:table-header-group;
    }

    tfoot{
        display:table-footer-group;
    }
}



    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>



@php 
$bloodGroups = [

    "A+"    => "A+",
    "A-"    => "A-",

    "B+"    => "B+",
    "B-"    => "B-",

    "AB+"   => "AB+",
    "AB-"   => "AB-",

    "O+"    => "O+",
    "O-"    => "O-",

    "A"     => "A",
    "BomO+" => "BomO+",
    "BomO-" => "BomO-",

    "A2B+"  => "A2B+",
    "A2B-"  => "A2B-",

    "A2+"   => "A2+",
    "A2-"   => "A2-",

];

@endphp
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
@php
    $groupedData = $data->groupBy('component');
@endphp

@if($groupedData->isEmpty())

<div style="margin-top:25px;">
    <div class="table-scroll">
        <table border="1" cellspacing="0" cellpadding="4">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Expiry Date</th>
                    @foreach($bloodGroups as $code => $name)
                       <th>{{ $name }}</th>
                    @endforeach
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="{{ count($bloodGroups) + 3 }}" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
            </tbody>
        </table>
    </div>
</div>

@else
@foreach($groupedData as $componentName => $componentRows)

<div style="margin-top:25px;">

    <h4><strong>Summary For : {{ $componentName }}</strong></h4>

    <div class="table-scroll">
        <table border="1" cellspacing="0" cellpadding="4">

            <thead>
                <tr>
                    <th>SN</th>
                    <th>Expiry Date</th>

                    @foreach($bloodGroups as $code => $name)
                       <th>{{ $name }}</th>
                    @endforeach

                    <th>Total</th>
                </tr>
            </thead>


            <tbody>

                @php $componentTotal = 0; @endphp

                @foreach($componentRows as $row)

                    @php
                        $expiryDate = \Carbon\Carbon::parse($row->expired_date)
                                        ->format('d/M/Y');

                        $rowTotal = $row->total ?? 0;
                        $componentTotal += $rowTotal;
                    @endphp

                    <tr>
                        <td  style="text-align:center;">{{ $loop->iteration }}</td>

                        <td  style="text-align:center;">{{ $expiryDate }}</td>

                        @foreach($bloodGroups as $code => $name)
                            @php
                                $alias = preg_replace('/[^A-Za-z0-9]/', '_', $code);
                            @endphp

                            <td  style="text-align:center;">{{ $row->$alias ?? 0 }}</td>
                        @endforeach

                        <td  style="text-align:center;"><strong>{{ $rowTotal }}</strong></td>
                    </tr>

                @endforeach

                <!-- COMPONENT TOTAL ROW -->
                <tr>
                    <td colspan="2"  style="text-align:center;"><strong>Total</strong></td>

                    @foreach($bloodGroups as $code => $name)
                        @php
                            $alias = preg_replace('/[^A-Za-z0-9]/', '_', $code);
                            $columnTotal = $componentRows->sum($alias);
                        @endphp

                        <td  style="text-align:center;"><strong>{{ $columnTotal }}</strong></td>
                    @endforeach

                    <td ><strong>{{ $componentTotal }}</strong></td>
                </tr>

            </tbody>
        </table>

    </div>

</div>

@endforeach
@endif


    <!--<div class="signature-section">-->
    <!--    <div class="left-sign">-->
    <!--        <strong>Sign. of Tech. Sup. :</strong> ______________________-->
    <!--    </div>-->

    <!--    <div class="right-sign">-->
    <!--        <strong>Sign. of MO/BTO :</strong> ______________________-->
    <!--    </div>-->
    <!--</div>-->

</div>





                                <!-- PRINT AREA END -->

                            </div>
                        </div>
                    </div>
                </div>
