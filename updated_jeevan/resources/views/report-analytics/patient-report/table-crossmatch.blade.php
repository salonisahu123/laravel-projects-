<style>
#printArea,
#printArea *{
    font-family: Arial, Helvetica, sans-serif !important;
    box-sizing: border-box !important;
    text-shadow: none !important;
}

#printArea{
    width:100%;
    background:#fff;
}

/* HEADER */
.report-header{
    background:#133C5A !important;
    color:#fff !important;
    text-align:center;
    padding:15px;
    -webkit-print-color-adjust:exact !important;
    print-color-adjust:exact !important;
}

.report-header h1{
    margin:0 0 5px;
    font-size:24px !important;
    font-weight:700 !important;
    color:#fff !important;
}

.report-header h3{
    margin:3px 0;
    font-size:14px !important;
    font-weight:600 !important;
    color:#fff !important;
}

/* TITLE */
.report-title{
    text-align:center;
    margin:15px 0;
}

.report-title h3{
    margin:0;
    font-size:18px !important;
    font-weight:700 !important;
}

.report-sub{
    display:flex;
    justify-content:center;
    gap:30px;
    margin-top:5px;
    font-size:13px !important;
    font-weight:600 !important;
}

/* TABLE EXACT SS SIZE */
#printArea table{
    width:100% !important;
    border-collapse:collapse !important;
    table-layout:fixed !important;
    font-size:14px !important;
}

#printArea table th,
#printArea table td{
    border:1px solid #000 !important;
    padding:14px 8px !important;
    text-align:center !important;
    vertical-align:middle !important;
    color:#000 !important;
    font-family:Arial, Helvetica, sans-serif !important;
    font-size:14px !important;
    line-height:1.25 !important;
    word-break:normal !important;
    overflow-wrap:break-word !important;
    white-space:normal !important;
}

#printArea table th{
    font-weight:700 !important;
    background:#f5f5f5 !important;
}

#printArea table td{
    font-weight:400 !important;
}

/* COLUMN WIDTH SS JESA */
#printArea table th:nth-child(1),
#printArea table td:nth-child(1){width:40px;}

#printArea table th:nth-child(2),
#printArea table td:nth-child(2){width:80px;}

#printArea table th:nth-child(3),
#printArea table td:nth-child(3){width:120px;}

#printArea table th:nth-child(4),
#printArea table td:nth-child(4){width:130px;}

#printArea table th:nth-child(5),
#printArea table td:nth-child(5){width:110px;}

#printArea table th:nth-child(6),
#printArea table td:nth-child(6){width:160px;}

#printArea table th:nth-child(7),
#printArea table td:nth-child(7){width:95px;}

#printArea table th:nth-child(8),
#printArea table td:nth-child(8){width:95px;}

#printArea table th:nth-child(9),
#printArea table td:nth-child(9){width:120px;}

#printArea table th:nth-child(10),
#printArea table td:nth-child(10){width:90px;}

/* SIGNATURE */
.signature-section{
    margin-top:25px;
    display:flex;
    justify-content:space-between;
}

.signature-section div,
.signature-section strong{
    font-size:14px !important;
    font-weight:600 !important;
}

/* PRINT */
@media print{
    @page{
        size:A4 landscape;
        margin:8mm;
    }

    html, body{
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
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
        margin:0 !important;
        padding:0 !important;
        zoom:100% !important;
    }

    .btn,
    .btn-dark,
    button,
    .navbar,
    .sidebar,
    header,
    footer,
    .breadcrumb,
    .card-header{
        display:none !important;
    }

    .card,
    .card-body,
    .row,
    .col-12{
        border:none !important;
        box-shadow:none !important;
        margin:0 !important;
        padding:0 !important;
    }

    #printArea table{
        font-size:14px !important;
        table-layout:fixed !important;
    }

    #printArea table th,
    #printArea table td{
        font-size:14px !important;
        padding:14px 8px !important;
        line-height:1.25 !important;
    }

    #printArea table th{
        font-weight:700 !important;
    }

    #printArea table td{
        font-weight:400 !important;
    }

    thead{
        display:table-header-group !important;
    }

    tr{
        page-break-inside:avoid !important;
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

    <table>
<thead>
    <tr>
        <th>SN</th>
        <th>CM Date &amp; Time</th>
        <th>Unit No. / Tube No.</th>

        <th>Blood Group</th>
        <th>Component</th>
        <th>Qty. in ml</th>
        <th>Patient Name / Sample ID</th>
        <th>Age / Sex</th>

        <th>Hospital / Doctor</th>
        <th>Patient BG</th>
        <th>Cross Match</th>

        <th>CM Method</th>
        <th>Sign of Tech Sup/Tech</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>

<tbody>
        @if(isset($data) && count($data) > 0)

@foreach($data as $row)
@php
    $patient_name = trim($row->first_name . ' ' . ($row->middle_name ?? '') . ' ' . $row->last_name);
    $testDateTime = \Carbon\Carbon::parse($row->cross_validation_date . ' ' . $row->cross_validation_time)->format('d/M/Y h:i A');
@endphp

<tr>
    <!-- 1. SN -->
    <td>{{ $loop->iteration }}</td>

    <!-- 2. CM Date & Time -->
    <td>{{ $testDateTime }}</td>

    <!-- 3. Unit No / Tube No -->
    <td>{{ $row->unique_no }}</td>

    <!-- 4. Blood Group -->
    <td>{{ $row->blood_group ?? '-' }}</td>

    <!-- 5. Component -->
    <td>{{ $row->cross_component }}</td>

    <!-- 6. Qty ml -->
    <td>300</td>

    <!-- 7. Patient Name / Sample ID -->
    <td>{{ $patient_name }} / {{ $row->unique_no }}</td>

    <!-- 8. Age / Sex -->
    <td>{{ $row->age }}/{{ $row->age_unit }}</td>

    <!-- 9. Hospital / Doctor -->
    <td>{{ $row->hospital ?? '-' }}</td>

    <!-- 10. Patient BG -->
    <td>{{ $row->anti_ab }}</td>

    <!-- 11. Cross Match -->
    <td>Compatible</td>

    <!-- 12. CM Method -->
    <td>{{ $row->cross_method }}</td>

    <!-- 13. Done By -->
    <td>{{ $row->validated_by_name }}</td>

 
</tr>

@endforeach

        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
</table>


    <div class="signature-section">
        <div class="left-sign">
            <strong>Sign. of Tech. Sup. H:</strong> ______________________
        </div>

        <div class="right-sign">
            <strong>Sign. of MO/BTO :  </strong> ______________________
        </div>
    </div>

</div>





                                <!-- PRINT AREA END -->

                            </div>
                        </div>
                    </div>
                </div>
