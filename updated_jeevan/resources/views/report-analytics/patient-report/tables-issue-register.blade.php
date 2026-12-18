<style>
#printArea{
    width:100%;
    background:#fff !important;
    color:#000 !important;
}

#printArea,
#printArea *,
#printArea *::before,
#printArea *::after{
    font-family:Arial, sans-serif !important;
    text-shadow:none !important;
}

.report-header{
    background:#133C5A !important;
    color:#fff !important;
    text-align:center;
    padding:12px;
    -webkit-print-color-adjust:exact !important;
    print-color-adjust:exact !important;
}

.report-header h1{
    margin:0;
    font-size:28px !important;
    font-weight:600 !important;
    color:#fff !important;
}

.report-header h3{
    margin:3px 0;
    font-size:14px !important;
    font-weight:400 !important;
    color:#fff !important;
}

.report-title{
    text-align:center;
    margin:12px 0;
}

.report-title h3{
    margin:0;
    font-size:24px !important;
    font-weight:600 !important;
    color:#000 !important;
}

.report-sub{
    display:flex;
    justify-content:center;
    gap:80px;
    font-size:14px !important;
    font-weight:400 !important;
}

.table-responsive-print{
    width:100%;
    overflow-x:auto;
    background:#fff !important;
    border:1px solid #ddd;
}

.table-report{
    width:100%;
    min-width:1780px;
    border-collapse:collapse;
    table-layout:fixed;
    background:#fff !important;
}

.table-report,
.table-report *,
.table-report th,
.table-report td,
.table-report strong,
.table-report b,
.table-report span,
.table-report div{
    font-size:14px !important;
    font-weight:400 !important;
}

.table-report th,
.table-report td{
    border:1px solid #000 !important;
    padding:6px 5px !important;
    line-height:1.3 !important;
    text-align:center !important;
    vertical-align:middle !important;
    color:#000 !important;
    background:#fff !important;
    white-space:normal !important;
    word-break:break-word !important;
    overflow-wrap:anywhere !important;
}

.table-report th{
    background:#f2f2f2 !important;
    font-size:15px !important;
    font-weight:600 !important;
}

.nowrap{
    white-space:nowrap !important;
    word-break:normal !important;
}

.age-sex-cell{
    white-space:normal !important;
    line-height:1.3 !important;
}

.age-sex-cell span{
    display:block;
    text-align:center;
    white-space:nowrap;
    font-size:14px !important;
}

.one-word{
    white-space:nowrap !important;
    word-break:normal !important;
    text-transform:uppercase;
}

.visual-list{
    text-align:left !important;
    padding-left:6px !important;
    font-size:14px !important;
}

.signature-section{
    display:flex;
    justify-content:space-between;
    margin-top:20px;
    font-size:14px !important;
}

.signature-section,
.signature-section *,
.signature-section strong,
.signature-section b{
    font-size:14px !important;
    font-weight:400 !important;
}

/* COLUMN WIDTHS */
.table-report th:nth-child(1),
.table-report td:nth-child(1){width:45px;}

.table-report th:nth-child(2),
.table-report td:nth-child(2){width:90px;}

.table-report th:nth-child(3),
.table-report td:nth-child(3){width:135px;}

.table-report th:nth-child(4),
.table-report td:nth-child(4){width:145px;}

.table-report th:nth-child(5),
.table-report td:nth-child(5){width:120px;}

.table-report th:nth-child(6),
.table-report td:nth-child(6){width:175px;}

.table-report th:nth-child(7),
.table-report td:nth-child(7){width:105px;}

.table-report th:nth-child(8),
.table-report td:nth-child(8){width:105px;}

.table-report th:nth-child(9),
.table-report td:nth-child(9){width:135px;}

.table-report th:nth-child(10),
.table-report td:nth-child(10){width:100px;}

.table-report th:nth-child(11),
.table-report td:nth-child(11){width:120px;}

.table-report th:nth-child(12),
.table-report td:nth-child(12){width:160px;}

.table-report th:nth-child(13),
.table-report td:nth-child(13){width:100px;}

.table-report th:nth-child(14),
.table-report td:nth-child(14){width:130px;}

.table-report th:nth-child(15),
.table-report td:nth-child(15){width:155px;}

.table-report th:nth-child(16),
.table-report td:nth-child(16){width:110px;}

.table-report th:nth-child(17),
.table-report td:nth-child(17){width:100px;}

@media print{

    @page{
        size:A4 landscape;
        margin:5mm;
    }

    html,
    body{
        margin:0 !important;
        padding:0 !important;
        width:100% !important;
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
        max-width:100% !important;
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
    }

    .print-hide,
    .btn,
    button,
    .navbar,
    .sidebar,
    .main-sidebar,
    .main-header,
    .footer,
    .breadcrumb,
    .content-header{
        display:none !important;
    }

    .card,
    .card-body,
    .row,
    .col-12,
    .container,
    .container-fluid,
    .content-wrapper{
        margin:0 !important;
        padding:0 !important;
        border:none !important;
        box-shadow:none !important;
        background:#fff !important;
        width:100% !important;
        max-width:100% !important;
    }

    .table-responsive-print{
        width:100% !important;
        overflow:visible !important;
        border:none !important;
    }

    .table-report{
        width:100% !important;
        min-width:1780px !important;
        table-layout:fixed !important;
        border-collapse:collapse !important;
        page-break-inside:auto !important;
    }

    .table-report thead{
        display:table-header-group !important;
    }

    .table-report tbody{
        display:table-row-group !important;
    }

    .table-report tr{
        page-break-inside:avoid !important;
        break-inside:avoid !important;
        page-break-after:auto !important;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

$bloodGroups = [
    'A+' => 'A Rh Positive',
    'A-' => 'A Rh Negative',
    'B+' => 'B Rh Positive',
    'B-' => 'B Rh Negative',
    'AB+' => 'AB Rh Positive',
    'AB-' => 'AB Rh Negative',
    'O+' => 'O Rh Positive',
    'O-' => 'O Rh Negative',
    'A'  => 'A Rh Du Positive',
    'BomO+' => 'Bom O Rh Positive',
    'BomO-' => 'Bom O Rh Negative',
    'A2B+' => 'A2B Rh Positive',
    'A2B-' => 'A2B Rh Negative',
    'A2+' => 'A2 Rh Positive',
    'A2-' => 'A2 Rh Negative',
];

$user = Auth::user();

if(strtolower($user->is_admin) === 'staff'){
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

<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-end mb-3 print-hide">
                    <button type="button" class="btn btn-dark" onclick="printReport()">
                        <i class="fa fa-print"></i> Print Report
                    </button>
                </div>


                <div id="printArea">

                    <div class="report-header">
                        <h1>{{ $getbloodbank->blood_bank_name ?? '' }}</h1>
                        <h3>{{ $getbloodbank->address ?? '' }}</h3>
                        <h3>License No. - {{ $getbloodbank->licence_no ?? '' }}</h3>
                        <h3>{{ $getbloodbank->mobile ?? '' }}</h3>
                    </div>

                    <div class="report-title">
                        <h3>{{ $reportName ?? 'Issue Register' }}</h3>
                        <div class="report-sub">
                            <span>From - {{ $fromDate ?: '-' }}</span>
                            <span>To - {{ $toDate ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="table-responsive-print">
                        <table class="table-report">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>Issue No.</th>
                                    <th>Issue Date / Time</th>
                                    <th>Unit No. / Tube No.</th>
                                    <th>Component / Volume</th>
                                    <th>Collection Date / Expiry Date</th>
                                    <th>Bag BG</th>
                                    <th>Patient BG</th>
                                    <th>Patient Name</th>
                                    <th>Age / Sex</th>
                                    <th>Transfusion Indication</th>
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
                                    $ageSex = trim($row->age_sex ?? '-');
                                    $ageSex = str_replace([' / ', '/', ','], '|', $ageSex);
                                    $ageSexParts = array_filter(array_map('trim', explode('|', $ageSex)));
                                @endphp

                                <tr>
                                    <td class="nowrap">{{ $loop->iteration }}</td>

                                    <td class="nowrap">
                                        {{ $row->issue_no ?? 'N/A' }}
                                    </td>

                                    <td class="nowrap">
                                        @if(!empty($row->issue_date) && $row->issue_date !== '-')
                                            {{ $row->issue_date }}@if(!empty($row->issue_time)) / {{ $row->issue_time }}@endif
                                        @elseif(!empty($row->issue_datetime) && $row->issue_datetime !== '-')
                                            {{ $row->issue_datetime }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        {{ $row->unit_no ?? '-' }} / {{ $row->tube_no ?? '-' }}
                                    </td>

                                    <td>
                                        {{ str_replace('_', ' ', $row->component_name ?? '-') }}
                                        /
                                        {{ $row->volume_ml ?? '-' }}
                                    </td>

                                    <td class="nowrap">
                                        {{ !empty($row->donor->created_at)
                                            ? Carbon::parse($row->donor->created_at)->format('d-M-Y')
                                            : '-'
                                        }}
                                        /
                                        {{ !empty($row->expiry_date)
                                            ? Carbon::parse($row->expiry_date)->format('d-M-Y')
                                            : '-'
                                        }}
                                    </td>

                                    <td>
                                        {{ $bloodGroups[$row->bag_blood_group ?? ''] ?? ($row->bag_blood_group ?? '-') }}
                                    </td>

                                    <td>
                                        {{ $bloodGroups[$row->patient_blood_group ?? ''] ?? ($row->patient_blood_group ?? '-') }}
                                    </td>

                                    <td>
                                        {{ $row->patient_name ?? '-' }}
                                    </td>

                                    <td class="age-sex-cell">
                                        @if(count($ageSexParts) > 1)
                                            <span>{{ $ageSexParts[0] }}</span>
                                            <span>{{ $ageSexParts[1] }}</span>
                                        @else
                                            <span>{{ $ageSex }}</span>
                                        @endif
                                    </td>

                                    <td class="one-word">
                                        {{ strtoupper(str_replace(' ', '', $row->indication ?? '-')) }}
                                    </td>

                                    <td>
                                        {{ $row->hospital ?? '-' }}
                                        @if(!empty($row->doctor_name))
                                            / {{ $row->doctor_name }}
                                        @endif
                                    </td>

                                    <td>
                                        {{ in_array(strtolower($row->patient_cross_compatibility ?? ''), ['yes', 'compatible'])
                                            ? 'Compatible'
                                            : 'Incompatible'
                                        }}
                                    </td>

                                    <td>
    {{ ucwords(str_replace('_', ' ', $row->patient_cross_method ?? '-')) }}
</td>

                                    <td class="visual-list">
                                        @if(($row->bag_visual_inspection ?? '') === 'all')
                                            1. No Clots<br>
                                            2. No Signs of Hemolysis<br>
                                            3. No Discolouration
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        {{ $row->issued_by_name ?? '-' }}
                                    </td>

                                    <td>{{ $getbloodbank->medical_officer_incharge ?? '-' }}</td>
                                </tr>
                                @endforeach
                            
        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
                        </table>
                    </div>

                    <div class="signature-section">
                        <div>
                            <strong>Sign. of Tech. Sup. :</strong> ______________________
                            @if(!empty($user->name))
                                <div style="font-size: 11px; margin-top: 3px; font-weight: 600; color: #333;">({{ $user->name }})</div>
                            @endif
                        </div>
                        <div>
                            <strong>Sign. of MO/BTO :</strong> ______________________
                            @if(!empty($getbloodbank->medical_officer_incharge))
                                <div style="font-size: 11px; margin-top: 3px; font-weight: 600; color: #333;">({{ $getbloodbank->medical_officer_incharge }})</div>
                            @endif
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<script>
function printReport(){
    setTimeout(function(){
        window.print();
    }, 300);
}
</script>