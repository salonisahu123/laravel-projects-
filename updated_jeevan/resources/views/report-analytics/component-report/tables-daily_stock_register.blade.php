<style>
#printArea{
    width:100%;
    max-width:100%;
    margin:0 auto;
    font-family:Arial, Helvetica, sans-serif !important;
}

.report-header{
    background:#082b4d !important;
    color:#fff !important;
    text-align:center;
    padding:18px 12px;
    margin-bottom:18px;
    -webkit-print-color-adjust:exact;
    print-color-adjust:exact;
}

.report-header h1{
    font-size:24px !important;
    margin:0 0 6px;
    color:#fff !important;
}

.report-header h3{
    font-size:14px !important;
    margin:4px 0;
    color:#fff !important;
}

.report-title{
    text-align:center;
    margin-bottom:16px;
}

.report-title h3{
    font-size:18px !important;
    margin:0 0 6px;
}

.report-sub{
    font-size:13px !important;
    font-weight:600;
}

.table-responsive-print{
    width:100%;
    overflow-x:auto;
    margin-bottom:24px;
}

.table-report{
    width:100%;
    border-collapse:collapse;
    table-layout:auto !important;
    font-size:12px !important;
}

.table-report th,
.table-report td{
    border:1px solid #000;
    padding:5px;
    text-align:center;
    vertical-align:middle;
    font-size:12px !important;
    line-height:1.25;
    white-space:normal;
}

.table-report th{
    background:#f2f2f2;
    font-weight:700;
}

@media print{

    @page{
        size:A4 portrait;
        margin:8mm;
    }

    html,
    body{
        margin:0 !important;
        padding:0 !important;
        width:auto !important;
        height:auto !important;
        zoom:1 !important;
        transform:none !important;
    }

    body *{
        visibility:hidden !important;
    }

    #printArea,
    #printArea *{
        visibility:visible !important;
    }

    #printArea{
        position:fixed !important;
        left:0 !important;
        top:0 !important;
        right:0 !important;
        width:100% !important;
        max-width:none !important;
        margin:0 !important;
        padding:0 !important;
        zoom:1 !important;
        transform:none !important;
        box-sizing:border-box !important;
    }

    .row,
    .col-12,
    .card,
    .card-body{
        display:block !important;
        width:100% !important;
        max-width:100% !important;
        margin:0 !important;
        padding:0 !important;
        border:0 !important;
        box-shadow:none !important;
    }

    .btn,
    button,
    header,
    footer,
    nav,
    aside,
    .sidebar,
    .navbar,
    .topbar,
    .breadcrumb,
    .card-header,
    .no-print,
    .d-flex.justify-content-end{
        display:none !important;
    }

    .report-header{
        width:100% !important;
        padding:16px 10px !important;
        margin:0 0 14px !important;
        background:#082b4d !important;
        color:#fff !important;
    }

    .report-header h1{
        font-size:22px !important;
    }

    .report-header h3{
        font-size:13px !important;
    }

    .table-responsive-print{
        overflow:visible !important;
        width:100% !important;
        margin-bottom:18px !important;
    }

    .table-report{
        width:100% !important;
        table-layout:auto !important;
        font-size:12px !important;
        page-break-inside:auto !important;
    }

    .table-report thead{
        display:table-header-group !important;
    }

    .table-report tr{
        page-break-inside:avoid !important;
    }

    .table-report th,
    .table-report td{
        font-size:12px !important;
        padding:4px !important;
        line-height:1.2 !important;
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
                    <button class="btn btn-dark" onclick="window.print()">
                        Print Report
                    </button>
                </div>

@php
$bloodCols = [
    'A+'  => 'A Rh Positive',
    'B+'  => 'B Rh Positive',
    'O+'  => 'O Rh Positive',
    'AB+' => 'AB Rh Positive',
    'A-'  => 'A Rh Negative',
    'B-'  => 'B Rh Negative',
    'O-'  => 'O Rh Negative',
    'AB-' => 'AB Rh Negative',
];

$bgMap = [
    'A+'              => 'A+',
    'A RH POSITIVE'   => 'A+',
    'A POSITIVE'      => 'A+',
    'A-'              => 'A-',
    'A RH NEGATIVE'   => 'A-',
    'A NEGATIVE'      => 'A-',
    'B+'              => 'B+',
    'B RH POSITIVE'   => 'B+',
    'B POSITIVE'      => 'B+',
    'B-'              => 'B-',
    'B RH NEGATIVE'   => 'B-',
    'B NEGATIVE'      => 'B-',
    'O+'              => 'O+',
    'O RH POSITIVE'   => 'O+',
    'O POSITIVE'      => 'O+',
    'O-'              => 'O-',
    'O RH NEGATIVE'   => 'O-',
    'O NEGATIVE'      => 'O-',
    'AB+'             => 'AB+',
    'AB RH POSITIVE'  => 'AB+',
    'AB POSITIVE'     => 'AB+',
    'AB-'             => 'AB-',
    'AB RH NEGATIVE'  => 'AB-',
    'AB NEGATIVE'     => 'AB-',
    'A2B+'            => 'AB+',
    'A2B RH POSITIVE' => 'AB+',
    'A2B-'            => 'AB-',
    'A2B RH NEGATIVE' => 'AB-',
];

$testedGroups   = [];
$untestedGroups = [];

foreach($data as $row){

    $component = strtoupper($row->component ?? '-');
    $rawBg = strtoupper(trim(preg_replace('/[\x{00A0}\s]+/u', ' ', (string)($row->blood_group ?? ''))));
    $rawBg = trim(preg_replace('/\s+/', ' ', $rawBg));
    $blood = $bgMap[$rawBg] ?? $rawBg;

    if($row->test_status == 'TESTED'){
        $testedGroups[$component][$blood] =
            ($testedGroups[$component][$blood] ?? 0) + (int)$row->total_units;
    } else {
        $untestedGroups[$component][$blood] =
            ($untestedGroups[$component][$blood] ?? 0) + (int)$row->total_units;
    }
}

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
        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
        <h3>{{ $getbloodbank->address }}</h3>
        <h3>License No. - {{ $getbloodbank->licence_no }}</h3>
        <h3>{{ $getbloodbank->mobile }}</h3>
    </div>

    <div class="report-title">
        <h3>DAILY STOCK REPORT SUMMARY</h3>

        <div class="report-sub">
            <span>From - {{ !empty($fromDate) ? \Carbon\Carbon::parse($fromDate)->format('d/M/Y') : 'All' }}</span>
            &nbsp;&nbsp;&nbsp;&nbsp;
            <span>To - {{ !empty($toDate) ? \Carbon\Carbon::parse($toDate)->format('d/M/Y') : 'All' }}</span>
        </div>
    </div>

    <div class="table-responsive-print">
        <h4 class="table-section-title">TESTED STOCK SUMMARY</h4>

        <table class="table-report">
            <thead>
                <tr>
                    <th>Component</th>
                    @foreach($bloodCols as $label)
                        <th>{{ $label }}</th>
                    @endforeach
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @php $grandTotal = 0; @endphp

                @if(empty($testedGroups))
                    <tr>
                        <td colspan="{{ count($bloodCols) + 2 }}" class="text-center font-weight-bold" style="text-align:center;">
                            No tested stock available for the selected dates.
                        </td>
                    </tr>
                @else
                @foreach($testedGroups as $component => $bloodData)
                    @php $rowTotal = 0; @endphp

                    <tr>
                        <td>{{ $component }}</td>

                        @foreach($bloodCols as $bgKey => $bgLabel)
                            @php
                                $count = $bloodData[$bgKey] ?? 0;
                                $rowTotal += $count;
                            @endphp

                            <td>{{ $count }}</td>
                        @endforeach

                        <td><strong>{{ $rowTotal }}</strong></td>
                    </tr>

                    @php $grandTotal += $rowTotal; @endphp
                @endforeach

                <tr>
                    <th>Total</th>

                    @foreach($bloodCols as $bgKey => $bgLabel)
                        @php
                            $colTotal = 0;

                            foreach($testedGroups as $component => $bloodData){
                                $colTotal += $bloodData[$bgKey] ?? 0;
                            }
                        @endphp

                        <th>{{ $colTotal }}</th>
                    @endforeach

                    <th>{{ $grandTotal }}</th>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="table-responsive-print">
        <h4 class="table-section-title">UNTESTED STOCK SUMMARY</h4>

        <table class="table-report">
            <thead>
                <tr>
                    <th>Component</th>
                    @foreach($bloodCols as $label)
                        <th>{{ $label }}</th>
                    @endforeach
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @php $grandUntestedTotal = 0; @endphp

                @if(empty($untestedGroups))
                    <tr>
                        <td colspan="{{ count($bloodCols) + 2 }}" class="text-center font-weight-bold" style="text-align:center;">
                            No untested stock available for the selected dates.
                        </td>
                    </tr>
                @else
                @foreach($untestedGroups as $component => $bloodData)
                    @php $rowTotal = 0; @endphp

                    <tr>
                        <td>{{ $component }}</td>

                        @foreach($bloodCols as $bgKey => $bgLabel)
                            @php
                                $count = $bloodData[$bgKey] ?? 0;
                                $rowTotal += $count;
                            @endphp

                            <td>{{ $count }}</td>
                        @endforeach

                        <td><strong>{{ $rowTotal }}</strong></td>
                    </tr>

                    @php $grandUntestedTotal += $rowTotal; @endphp
                @endforeach

                <tr>
                    <th>Total</th>

                    @foreach($bloodCols as $bgKey => $bgLabel)
                        @php
                            $colTotal = 0;

                            foreach($untestedGroups as $component => $bloodData){
                                $colTotal += $bloodData[$bgKey] ?? 0;
                            }
                        @endphp

                        <th>{{ $colTotal }}</th>
                    @endforeach

                    <th>{{ $grandUntestedTotal }}</th>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    @foreach(['TESTED','UNTESTED'] as $status)

        <h3 class="detail-heading">{{ $status }} STOCK DETAILS</h3>

        @if(empty($detailGroups[$status]))
            <div class="table-responsive-print">
                <table class="table-report">
                    <thead>
                        <tr>
                            <th>Unit ID</th>
                            <th>Collection Date</th>
                            <th>Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" style="text-align:center; font-weight:bold;">No data available for the selected dates.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
        @foreach(($detailGroups[$status] ?? []) as $component => $bloodGroups)

            <h4 class="component-heading">
                COMPONENT : {{ $component }}
                <br>
                TOTAL : {{ $bloodGroups->flatten()->count() }}
            </h4>

            @foreach($bloodGroups as $bloodGroup => $units)

                <h5 class="blood-heading">
                    {{ $bloodGroup }} ({{ $units->count() }})
                </h5>

                <div class="table-responsive-print">
                    <table class="table-report">
                        <thead>
                            <tr>
                                <th>Unit ID</th>
                                <th>Collection Date</th>
                                <th>Expiry Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($units as $unit)
                                <tr>
                                    <td>{{ $unit->unit_id }}</td>

                                    <td>
                                        {{ !empty($unit->collection_date) ? \Carbon\Carbon::parse($unit->collection_date)->format('d/M/Y') : 'N/A' }}
                                    </td>

                                    <td>
                                        {{ !empty($unit->expired_date) ? \Carbon\Carbon::parse($unit->expired_date)->format('d/M/Y') : 'N/A' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endforeach

        @endforeach
        @endif

    @endforeach

    <div class="signature-section">
        <div>
            <strong>Sign. of Tech. Sup.</strong>
            <br><br>
            ____________________
        </div>

        <div>
            <strong>Sign. of Medical Officer</strong>
            <br><br>
            ____________________
        </div>
    </div>

</div>

            </div>
        </div>
    </div>
</div>