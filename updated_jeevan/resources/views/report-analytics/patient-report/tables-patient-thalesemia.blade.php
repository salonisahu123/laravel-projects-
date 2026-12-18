<style>
.report-print-wrapper{
    width:100%;
    overflow-x:auto;
    background:#fff;
}

#printArea{
    background:#fff;
    padding:12px;
}

.report-header{
    background:#1c2d41;
    color:#fff;
    text-align:center;
    padding:10px;
}

.report-header h1{
    margin:0;
    font-size:22px;
    font-weight:700;
    color:#fff;
}

.report-header h3{
    margin:2px 0;
    font-size:13px;
    color:#fff;
}

.report-title{
    text-align:center;
    margin:10px 0;
}

.report-title h3{
    margin:0;
    font-size:18px;
    font-weight:700;
}

.report-sub{
    display:flex;
    justify-content:center;
    gap:25px;
    font-size:13px;
    font-weight:600;
    margin-top:5px;
}

.issue-report-table{
    width:100%;
    min-width:1600px;
    border-collapse:collapse;
    table-layout:fixed;
}

.issue-report-table th,
.issue-report-table td{
    border:1px solid #000;
    padding:5px 4px;
    font-size:12px;
    text-align:center;
    vertical-align:middle;
    line-height:1.25;
    word-break:break-word;
    overflow-wrap:break-word;
    white-space:normal;
}

.issue-report-table th{
    background:#e5e7eb;
    font-weight:700;
}

.visual-text{
    text-align:left !important;
    font-size:11px;
}

/* SUMMARY TABLE */
.summary-section{
    width:100%;
    margin-top:18px;
}

.summary-heading{
    background:#1c2d41;
    color:#fff;
    text-align:center;
    padding:9px;
    font-size:16px;
    font-weight:700;
    border:1px solid #1c2d41;
}

.summary-table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
    border:2px solid #1c2d41;
}

.summary-table th,
.summary-table td{
    border:1px solid #000;
    padding:8px;
    text-align:center;
    vertical-align:middle;
    font-size:13px;
}

.summary-table th{
    background:#e8edf3;
    font-weight:700;
}

.summary-table .row-title{
    background:#f3f6f9;
    font-weight:700;
}

.summary-table .grand-total{
    background:#dbeafe;
    font-weight:700;
}

.summary-table .total-row td{
    background:#fafafa;
    font-weight:700;
}

.signature-section{
    display:flex;
    justify-content:space-between;
    margin-top:18px;
    font-size:13px;
    font-weight:600;
}

/* COLUMN WIDTH */
.issue-report-table th:nth-child(1),
.issue-report-table td:nth-child(1){width:45px;}

.issue-report-table th:nth-child(2),
.issue-report-table td:nth-child(2){width:100px;}

.issue-report-table th:nth-child(3),
.issue-report-table td:nth-child(3){width:145px;}

.issue-report-table th:nth-child(4),
.issue-report-table td:nth-child(4){width:125px;}

.issue-report-table th:nth-child(5),
.issue-report-table td:nth-child(5){width:130px;}

.issue-report-table th:nth-child(6),
.issue-report-table td:nth-child(6){width:145px;}

.issue-report-table th:nth-child(7),
.issue-report-table td:nth-child(7){width:95px;}

.issue-report-table th:nth-child(8),
.issue-report-table td:nth-child(8){width:95px;}

.issue-report-table th:nth-child(9),
.issue-report-table td:nth-child(9){width:130px;}

.issue-report-table th:nth-child(10),
.issue-report-table td:nth-child(10){width:85px;}

.issue-report-table th:nth-child(11),
.issue-report-table td:nth-child(11){width:125px;}

.issue-report-table th:nth-child(12),
.issue-report-table td:nth-child(12){width:135px;}

.issue-report-table th:nth-child(13),
.issue-report-table td:nth-child(13){width:90px;}

.issue-report-table th:nth-child(14),
.issue-report-table td:nth-child(14){width:120px;}

.issue-report-table th:nth-child(15),
.issue-report-table td:nth-child(15){width:175px;}

.issue-report-table th:nth-child(16),
.issue-report-table td:nth-child(16){width:95px;}

.issue-report-table th:nth-child(17),
.issue-report-table td:nth-child(17){width:95px;}

@media print {

    @page{
        size:A4 landscape;
        margin:4mm;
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
        padding:0 !important;
        margin:0 !important;
        background:#fff !important;
    }

    .no-print,
    .btn,
    button,
    nav,
    aside,
    header,
    footer,
    .sidebar,
    .navbar,
    .main-sidebar,
    .main-header,
    .card,
    .card-body{
        display:none !important;
        visibility:hidden !important;
    }

    .report-print-wrapper{
        overflow:visible !important;
        width:100% !important;
    }

    .report-header{
        background:#1c2d41 !important;
        color:#fff !important;
        padding:6px !important;
        text-align:center !important;
    }

    .report-header h1{
        font-size:13px !important;
        margin:0 !important;
        color:#fff !important;
    }

    .report-header h3{
        font-size:8px !important;
        margin:1px 0 !important;
        color:#fff !important;
    }

    .report-title{
        margin:4px 0 !important;
    }

    .report-title h3{
        font-size:11px !important;
        margin:0 !important;
    }

    .report-sub{
        font-size:8px !important;
        gap:18px !important;
        margin-top:2px !important;
    }

    .issue-report-table{
        width:100% !important;
        min-width:0 !important;
        table-layout:fixed !important;
        border-collapse:collapse !important;
        page-break-inside:auto !important;
    }

    .issue-report-table thead{
        display:table-header-group !important;
    }

    .issue-report-table tr{
        page-break-inside:avoid !important;
        break-inside:avoid !important;
    }

    .issue-report-table th,
    .issue-report-table td{
        border:1px solid #000 !important;
        padding:1px !important;
        font-size:5px !important;
        line-height:1.1 !important;
        text-align:center !important;
        vertical-align:middle !important;
        word-break:break-word !important;
        overflow-wrap:break-word !important;
        white-space:normal !important;
        overflow:hidden !important;
    }

    .issue-report-table th{
        background:#d9d9d9 !important;
        color:#000 !important;
        font-weight:700 !important;
    }

    .issue-report-table th:nth-child(3),
    .issue-report-table td:nth-child(3){
        width:9% !important;
    }

    .issue-report-table th:nth-child(6),
    .issue-report-table td:nth-child(6){
        width:9% !important;
    }

    .visual-text{
        text-align:left !important;
        font-size:4.8px !important;
    }

    .summary-section{
        width:100% !important;
        margin-top:8px !important;
        page-break-inside:avoid !important;
    }

    .summary-heading{
        background:#1c2d41 !important;
        color:#fff !important;
        font-size:8px !important;
        padding:4px !important;
        border:1px solid #000 !important;
    }

    .summary-table{
        width:100% !important;
        border-collapse:collapse !important;
        table-layout:fixed !important;
    }

    .summary-table th,
    .summary-table td{
        border:1px solid #000 !important;
        padding:2px !important;
        font-size:6px !important;
        text-align:center !important;
        vertical-align:middle !important;
    }

    .summary-table th{
        background:#d9d9d9 !important;
        color:#000 !important;
        font-weight:700 !important;
    }

    .summary-table .row-title,
    .summary-table .grand-total{
        font-weight:700 !important;
    }

    .signature-section{
        margin-top:8px !important;
        font-size:8px !important;
        display:flex !important;
        justify-content:space-between !important;
        page-break-inside:avoid !important;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

<script>
function printReport(){
    window.print();
}
</script>

<div class="row mt-4 no-print">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-end mb-3">
                    <button type="button" class="btn btn-dark" onclick="printReport()">
                        <i class="fa fa-print"></i> Print Report
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


@php
$bloodGroupNames = [
    'A+'  => 'A Rh Positive',
    'A-'  => 'A Rh Negative',
    'B+'  => 'B Rh Positive',
    'B-'  => 'B Rh Negative',
    'AB+' => 'AB Rh Positive',
    'AB-' => 'AB Rh Negative',
    'O+'  => 'O Rh Positive',
    'O-'  => 'O Rh Negative',
    'BomO+' => 'Bom O Rh Positive',
    'BomO-' => 'Bom O Rh Negative',
    'A2B+' => 'A2B Rh Positive',
    'A2B-' => 'A2B Rh Negative',
    'A2+' => 'A2 Rh Positive',
    'A2-' => 'A2 Rh Negative',
];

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
@endphp

<div id="printArea">

    <div class="report-header">
        <h1>{{ strtoupper($getbloodbank->blood_bank_name ?? '') }}</h1>
        <h3>{{ $getbloodbank->address ?? '' }}</h3>
        <h3>License No. - {{ $getbloodbank->licence_no ?? '' }}</h3>
        <h3>{{ $getbloodbank->mobile ?? '' }}</h3>
    </div>

    <div class="report-title">
        <h3>{{ $reportName }}</h3>
        <div class="report-sub">
            <span>From - {{ $fromDate }}</span>
            <span>To - {{ $toDate }}</span>
        </div>
    </div>

    <div class="report-print-wrapper">
        <table class="issue-report-table">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Issue No.</th>
                    <th>Issue Date<br>Time</th>
                    <th>Unit No. / Tube No.</th>
                    <th>Component / Volume</th>
                    <th>Collection / Expiry</th>
                    <th>Bag BG</th>
                    <th>Patient BG</th>
                    <th>Patient Name</th>
                    <th>Age / Sex</th>
                    <th>Transfusion</th>
                    <th>Hospital / Doctor</th>
                    <th>Cross Match</th>
                    <th>Cross Match Method</th>
                    <th>Visual Inspection</th>
                    <th>Issued By/Sign of Tech Sup/Tech</th>
                    <th>Sign of MO/BTO</th>
                </tr>
            </thead>

            <tbody>
        @if(isset($data) && count($data) > 0)

                @foreach($data as $row)

                @php
                    $patient_name = trim(
                        ($row->first_name ?? '') . ' ' .
                        ($row->middle_name ?? '') . ' ' .
                        ($row->last_name ?? '')
                    );

                    $collectionDate = !empty($row->collection_date)
                        ? \Carbon\Carbon::parse($row->collection_date)->format('d-m-Y')
                        : '-';

                    $expiryDate = !empty($row->expired_date)
                        ? \Carbon\Carbon::parse($row->expired_date)->format('d-m-Y')
                        : '-';

                    $ageSex = trim(($row->age ?? '-') . ' ' . ($row->age_unit ?? '')) . ' / ' . ($row->gender ?? '-');

                    $crossMatch = ($row->patient_cross_compatibility ?? '') == 'Yes'
                        ? 'Compatible'
                        : 'Incompatible';

                    $method = trim($row->patient_cross_method ?? '-');

                    $visualInspection = ($row->bag_visual_inspection ?? '') == 'all'
                        ? '1. No clots 2. No Hemolysis 3. No Discolouration'
                        : ($row->bag_visual_inspection ?? '-');

                    $componentVolume = trim(($row->component_name ?? '-') . ' / ' . ($row->volume ?? '-') . ' ml');

                    $unitTube = trim(($row->bagbarcode ?? '-') . ' / ' . ($row->donor_segment ?? '-'));
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $row->bag_issue_no_unique ?? '-' }}</td>

                    <td>
                        @if(!empty($row->bag_issue_at))
                            {{ \Carbon\Carbon::parse($row->bag_issue_at)->format('d-m-Y') }}
                           /
                            {{ \Carbon\Carbon::parse($row->bag_issue_at)->format('h:i A') }}
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $unitTube }}</td>

                    <td>{{ $componentVolume }}</td>

                    <td>
                        {{ $collectionDate }}
                        /
                        {{ $expiryDate }}
                    </td>

                    <td>
                        {{ $bloodGroupNames[$row->bag_blood_group] ?? $row->bag_blood_group ?? '-' }}
                    </td>

                    <td>
                        {{ $bloodGroupNames[$row->patient_blood_group] ?? $row->patient_blood_group ?? '-' }}
                    </td>

                    <td>{{ strtoupper($patient_name ?: '-') }}</td>

                    <td>{{ $ageSex }}</td>

                    <td>
                        {{ strtoupper(str_replace(' ', '', $row->transfusion_indication ?? '-')) }}
                    </td>

                    <td>{{ strtoupper($row->hospital ?? '-') }}</td>

                    <td>{{ $crossMatch }}</td>

                    <td>{{ ucfirst($method) }}</td>

                    <td class="visual-text">{{ $visualInspection }}</td>

                    <td>{{ $row->issue_by_name ?? '-' }}</td>

                    <td></td>
                </tr>

                @endforeach
            
        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
        </table>
    </div>

    @if(isset($bloodGroupSummary) && count($bloodGroupSummary) > 0)

    <div class="summary-section">

        <div class="summary-heading">
            Blood Group Summary Report
        </div>

        <table class="summary-table">

            <thead>
                <tr>
                    <th>Component</th>

                    @foreach($bloodGroupSummary as $bloodGroup => $count)
                        <th>
                            {{ $bloodGroupNames[$bloodGroup] ?? $bloodGroup ?? '-' }}
                        </th>
                    @endforeach

                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td class="row-title">PRBC</td>

                    @foreach($bloodGroupSummary as $count)
                        <td>{{ $count }}</td>
                    @endforeach

                    <td class="grand-total">{{ $totalBags }}</td>
                </tr>

                <tr class="total-row">
                    <td class="row-title">Total</td>

                    @foreach($bloodGroupSummary as $count)
                        <td>{{ $count }}</td>
                    @endforeach

                    <td class="grand-total">{{ $totalBags }}</td>
                </tr>
            </tbody>

        </table>

    </div>

    @endif

    <div class="signature-section">
        <div><strong>Sign. of Tech. Sup. :</strong> ______________________</div>
        <div><strong>Sign. of MO/BTO :</strong> ______________________</div>
    </div>

</div>

