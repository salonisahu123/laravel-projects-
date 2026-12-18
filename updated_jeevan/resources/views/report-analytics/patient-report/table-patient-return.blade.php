<!-- PRINT BUTTON + TABLE -->
<style>
#printArea{
    width:100%;
    background:#fff;
    color:#000;
}

/* HEADER */
.report-header{
    background:#133C5A !important;
    color:#fff !important;
    text-align:center;
    padding:14px 10px;
}

.report-header h1{
    margin:0;
    font-size:26px;
    font-weight:700;
    color:#fff !important;
}

.report-header h3{
    margin:4px 0;
    font-size:14px;
    font-weight:500;
    color:#fff !important;
}

/* TITLE */
.report-title{
    text-align:center;
    margin:15px 0;
}

.report-title h3{
    margin:0;
    font-size:20px;
    font-weight:700;
    letter-spacing:1px;
}

.report-sub{
    display:flex;
    justify-content:center;
    gap:90px;
    font-size:14px;
    font-weight:700;
    margin-top:8px;
}

/* TABLE */
.table-wrap{
    width:100%;
    overflow-x:auto;
}

.report-table{
    width:100%;
    min-width:100%;
    border-collapse:collapse;
    table-layout:fixed;
    border:2px solid #000 !important;
}

.report-table th,
.report-table td{
    border:1px solid #000 !important;
    padding:5px 4px;
    font-size:11px;
    line-height:1.3;
    text-align:center !important;
    vertical-align:middle !important;
    word-break:break-word;
    overflow-wrap:anywhere;
}

.report-table th{
    background:#e2e6ea !important;
    color:#000;
    font-weight:700;
}

/* RIGHT / LEFT BORDER FIX */
.report-table th:first-child,
.report-table td:first-child{
    border-left:2px solid #000 !important;
}

.report-table th:last-child,
.report-table td:last-child{
    border-right:2px solid #000 !important;
}

.report-table thead tr:first-child th{
    border-top:2px solid #000 !important;
}

.report-table tbody tr:last-child td{
    border-bottom:2px solid #000 !important;
}

/* COLUMN WIDTHS */
.report-table th:nth-child(1),
.report-table td:nth-child(1){ width:42px; }

.report-table th:nth-child(2),
.report-table td:nth-child(2){ width:90px; }

.report-table th:nth-child(3),
.report-table td:nth-child(3){ width:105px; }

.report-table th:nth-child(4),
.report-table td:nth-child(4){ width:105px; }

.report-table th:nth-child(5),
.report-table td:nth-child(5){ width:90px; }

.report-table th:nth-child(6),
.report-table td:nth-child(6){ width:105px; }

.report-table th:nth-child(7),
.report-table td:nth-child(7){ width:150px; }

.report-table th:nth-child(8),
.report-table td:nth-child(8){
    width:175px;
    text-align:center !important;
    vertical-align:middle !important;
}

.report-table th:nth-child(9),
.report-table td:nth-child(9){ width:120px; }

.report-table th:nth-child(10),
.report-table td:nth-child(10){ width:95px; }

/* VISUAL INSPECTION CENTER */
.visual-inspection-cell,
.visual-inspection-cell div{
    text-align:center !important;
    vertical-align:middle !important;
}

/* SIGNATURE */
.signature-section{
    width:100%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:25px;
    font-size:14px;
    font-weight:700;
    page-break-inside:avoid;
}

.left-sign,
.right-sign{
    width:48%;
}

.right-sign{
    text-align:right;
}

/* PRINT */
@media print{
    @page{
        size:A4 landscape;
        margin:8mm;
    }

    html,
    body{
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
    }

    body *{
        visibility:hidden !important;
    }

    #printArea,
    #printArea *{
        visibility:visible !important;
    }

    #printArea{
        position:absolute;
        left:0;
        top:0;
        width:100% !important;
        background:#fff !important;
        zoom:82%;
    }

    .btn,
    .btn-dark,
    button,
    .navbar,
    .sidebar,
    .footer,
    header,
    aside{
        display:none !important;
    }

    .row,
    .col-12,
    .card,
    .card-body{
        padding:0 !important;
        margin:0 !important;
        border:none !important;
        box-shadow:none !important;
    }

    .table-wrap{
        width:100% !important;
        overflow:visible !important;
    }

    .report-table{
        width:100% !important;
        border:2px solid #000 !important;
        border-collapse:collapse !important;
        table-layout:fixed !important;
    }

    .report-table th,
    .report-table td{
        border:1px solid #000 !important;
        font-size:9px;
        padding:3px 2px;
        text-align:center !important;
        vertical-align:middle !important;
    }

    .report-table th:last-child,
    .report-table td:last-child{
        border-right:2px solid #000 !important;
    }

    .report-table th:first-child,
    .report-table td:first-child{
        border-left:2px solid #000 !important;
    }

    .report-table thead tr:first-child th{
        border-top:2px solid #000 !important;
    }

    .report-table tbody tr:last-child td{
        border-bottom:2px solid #000 !important;
    }

    .report-table tr{
        page-break-inside:avoid;
        page-break-after:auto;
    }

    .report-header,
    .report-table th{
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .report-title{
        margin:12px 0;
    }

    .signature-section{
        margin-top:18px;
        font-size:11px;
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

                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-dark" onclick="printReport()">
                        <i class="fa fa-print"></i> Print Report
                    </button>
                </div>

                <?php
                    $user = Auth::user();

                    if (strtolower($user->is_admin) === 'staff') {
                        $getbloodbank = DB::table('users')
                            ->whereRaw(
                                "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
                                [str_replace(' ', '', strtolower($user->blood_bank_name))]
                            )
                            ->whereRaw("LOWER(is_admin) = 'blood_bank'")
                            ->first();
                    } else {
                        $getbloodbank = $user;
                    }
                ?>

                <div id="printArea">

                    <div class="report-header">
                        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
                        <h3>{{ $getbloodbank->address }}</h3>
                        <h3>License No. - {{ $getbloodbank->licence_no }}</h3>
                        <h3>{{ $getbloodbank->mobile }}</h3>
                    </div>

                    <div class="report-title">
                        <h3>{{ $reportName }}</h3>
                        <div class="report-sub">
                            <span>From - {{ $fromDate }}</span>
                            <span>To - {{ $toDate }}</span>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Issue No.</th>
                                    <th>Issue Date<br>& Time</th>
                                    <th>Return Date<br>& Time</th>
                                    <th>Bag ID</th>
                                    <th>Component</th>
                                    <th>Issued To /<br>Patient ID</th>
                                    <th>Visual Inspection</th>
                                    <th>Received By</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>

                            <tbody>
        @if(isset($data) && count($data) > 0)

                                @foreach($data as $row)
                                @php
                                    $patientName = trim(
                                        ($row->first_name ?? '') . ' ' .
                                        ($row->middle_name ?? '') . ' ' .
                                        ($row->last_name ?? '')
                                    );

                                    $issueDate = $row->bag_issue_at
                                        ? \Carbon\Carbon::parse($row->bag_issue_at)->format('d/M/Y h:i A')
                                        : '-';

                                    $returnDate = $row->return_time
                                        ? \Carbon\Carbon::parse($row->return_time)->format('d/M/Y h:i A')
                                        : '-';
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $row->bag_issue_no_unique ?? '-' }}</td>

                                    <td>{{ $issueDate }}</td>

                                    <td>{{ $returnDate }}</td>

                                    <td>{{ $row->bagbarcode ?? '-' }}</td>

                                    <td>{{ $row->component_name ?? '-' }}</td>

                                    <td>
                                        {{ $patientName ?: '-' }}<br>
                                        {{ $row->unique_no ?? '-' }}
                                    </td>

                                    <td class="visual-inspection-cell">
                                        @if($row->bag_visual_inspection == 'all')
                                            <div>1. No clots.</div>
                                            <div>2. No signs of Hemolysis.</div>
                                            <div>3. No Discolouration.</div>
                                        @else
                                            {{ $row->bag_visual_inspection ?? '-' }}
                                        @endif
                                    </td>

                                    <td>{{ $row->validated_by_name ?? '-' }}</td>

                                    <td>{{ $row->remark ?? '' }}</td>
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
                            Sign. of Tech. Sup. H: ______________________
                        </div>

                        <div class="right-sign">
                            Sign. of MO/BTO: ______________________
                        </div>
                    </div>

                </div>
                

            </div>
        </div>
    </div>
</div>

<script>
function printReport(){
    window.print();
}
</script>