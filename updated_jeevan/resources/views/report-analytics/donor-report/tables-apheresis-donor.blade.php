<style>
#printArea{
    width:100%;
    background:#fff;
    color:#000;
    padding:10px;
}

.report-header{
    background:#133C5A !important;
    color:#fff !important;
    text-align:center;
    padding:12px 10px;
}

.report-header h1{
    margin:0;
    font-size:24px;
    font-weight:700;
    color:#fff !important;
}

.report-header h3{
    margin:4px 0;
    font-size:13px;
    font-weight:500;
    color:#fff !important;
}

.report-title{
    text-align:center;
    margin:12px 0;
}

.report-title h3{
    margin:0;
    font-size:20px;
    font-weight:700;
}

.report-sub{
    display:flex;
    justify-content:center;
    gap:35px;
    font-size:13px;
    font-weight:600;
}

.table-responsive-print{
    width:100%;
    overflow-x:auto;
    overflow-y:hidden;
    border:1px solid #ddd;
}

.table-report{
    width:2300px;
    min-width:2300px;
    border-collapse:collapse;
    table-layout:fixed;
    background:#fff;
}

.table-report th,
.table-report td{
    border:1px solid #000 !important;
    padding:5px 4px;
    font-size:11px;
    line-height:1.25;
    text-align:center !important;
    vertical-align:middle !important;
    white-space:normal !important;
    word-break:break-word !important;
    overflow-wrap:anywhere !important;
}

.table-report th{
    font-weight:700;
    background:#f1f1f1;
}

.serology-head{
    text-align:center !important;
    vertical-align:middle !important;
    white-space:nowrap !important;
}

.serology-sub{
    width:65px !important;
    min-width:65px !important;
    white-space:nowrap !important;
    text-align:center !important;
}

.signature-section{
    margin-top:25px;
    display:flex;
    justify-content:space-between;
    font-size:13px;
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

    <div class="report-header text-center">
        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
        <h3>{{ $getbloodbank->address }}</h3>
        <h3>License No. - {{ $getbloodbank->licence_no }}</h3>
        <h3>{{ $getbloodbank->mobile }}</h3>
    </div>

    <div class="report-title text-center">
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
                    <th rowspan="2">SN</th>
                    <th rowspan="2">Date</th>
                    <th rowspan="2">Donor No.</th>
                    <th rowspan="2">Date of Procedure</th>
                    <th rowspan="2">Expiry Date of SDP</th>
                    <th rowspan="2">Donor Name & Address</th>
                    <th rowspan="2">Repeat / First Time</th>
                    <th rowspan="2">Blood Group</th>
                    <th rowspan="2">Age / Sex</th>
                    <th rowspan="2">Weight</th>
                    <th rowspan="2">Height</th>
                    <th rowspan="2">HB %</th>
                    <th rowspan="2">Platelet Count</th>
                    <th rowspan="2">WBC Count</th>

                    <th colspan="5" class="serology-head">Serology</th>

                    <th rowspan="2">Patient's Name</th>
                    <th rowspan="2">Blood Group & Issue No.</th>
                    <th rowspan="2">Diagnosis</th>
                    <th rowspan="2">Type of Set Used</th>
                    <th rowspan="2">Expiry Date of Set</th>
                    <th rowspan="2">Tech. Sign.</th>
                    <th rowspan="2">B.T.O. Sign.</th>
                    <th rowspan="2">Remarks</th>
                </tr>

                <tr>
                    <th class="serology-sub">HIV</th>
                    <th class="serology-sub">HBsAg</th>
                    <th class="serology-sub">HCV</th>
                    <th class="serology-sub">VDRL</th>
                    <th class="serology-sub">MP</th>
                </tr>
            </thead>

            <tbody>
        @if(isset($data) && count($data) > 0)

                @foreach($data as $row)

                @php
                    $val = fn($v) => ($v === null || trim((string)$v) === '') ? 'NA' : $v;

                    $donorName = trim(
                        ($row->prefix ? $row->prefix.' ' : '') .
                        $row->first_name . ' ' .
                        ($row->middle_name ?? '') . ' ' .
                        ($row->last_name ?? '')
                    );

                    $date = ($row->donation_date && $row->donation_time)
                        ? \Carbon\Carbon::parse($row->donation_date.' '.$row->donation_time)->format('d/M/Y h:i A')
                        : \Carbon\Carbon::parse($row->created_at)->format('d/M/Y h:i A');

                    $dateProcedure = $row->donation_date
                        ? \Carbon\Carbon::parse($row->donation_date)->format('d/M/Y')
                        : 'NA';

                    $repeatFirst = $row->last_donated ? 'Repeat' : 'First Time';

                    $ageSex = $val($row->age) . ' / ' . $val($row->gender);

                    $donorAddress = $val($row->address);

                    // ✅ Get latest journey (sortByDesc id) with fallback
                    $journey = ($row->donorJourneys && $row->donorJourneys->count() > 0)
                        ? $row->donorJourneys->sortByDesc('id')->first()
                        : \App\Models\DonorJourney::with(['ttdTests', 'childComponents'])->where('donor_id', $row->id)->latest('id')->first();

                    // ✅ Get SDP child bag from components.children (via parent component)
                    $childBag = null;
                    if ($journey && $journey->components && $journey->components->count() > 0) {
                        foreach ($journey->components as $comp) {
                            if ($comp->children && $comp->children->count() > 0) {
                                $sdpBag = $comp->children->first(fn($c) => strtoupper(trim($c->component ?? '')) === 'SDP');
                                if ($sdpBag) { $childBag = $sdpBag; break; }
                                $childBag = $comp->children->first(); // fallback: any first child
                            }
                        }
                    }

                    // ✅ Also try childComponents directly (hasMany through journey)
                    if (!$childBag && $journey && $journey->childComponents && $journey->childComponents->count() > 0) {
                        $childBag = $journey->childComponents->first(fn($c) => strtoupper(trim($c->component ?? '')) === 'SDP')
                                 ?? $journey->childComponents->first();
                    }

                    // SDP Expiry
                    $expirySDP = 'NA';
                    if ($childBag && $childBag->expired_date) {
                        $expirySDP = \Carbon\Carbon::parse($childBag->expired_date)->format('d/M/Y');
                    } elseif ($row->donation_date) {
                        $expirySDP = \Carbon\Carbon::parse($row->donation_date)->addDays(4)->format('d/M/Y');
                    }

                    // Blood group — from journey, then donor
                    $bloodGroup = $val($journey->blood_group ?? $row->blood_group ?? null);

                    // ✅ Platelet Count — from journey.component_plt
                    $plateletCount = $val($journey->component_plt ?? null);

                    // ✅ WBC Count — not stored currently; show NA
                    $wbcCount = 'NA';

                    // HB — from journey.component_hb, fallback to donor.hb
                    $hbValue = $val($journey->component_hb ?? $row->hb ?? null);

                    // ✅ Serology Tests — from journey.ttdTests (with robust alias matching and DB fallback)
                    $allTtd = collect();
                    if ($journey && $journey->ttdTests && $journey->ttdTests->isNotEmpty()) {
                        $allTtd = $allTtd->merge($journey->ttdTests);
                    }
                    if ($allTtd->isEmpty() && $journey) {
                        $allTtd = \App\Models\DonorJourneyTtdTest::where('donor_journey_id', $journey->id)->get();
                    }

                    $matchTest = function($aliases) use ($allTtd) {
                        if ($allTtd->isEmpty()) return null;
                        // First look for a reactive/positive result
                        foreach ($allTtd as $t) {
                            $normType = strtoupper(str_replace([' ', '-', '_', '.'], '', $t->test_type ?? ''));
                            foreach ($aliases as $alias) {
                                if ($normType === $alias || str_contains($normType, $alias)) {
                                    if (in_array(strtolower(trim($t->test_result ?? '')), ['reactive', 'positive'])) {
                                        return trim($t->test_result ?? '');
                                    }
                                }
                            }
                        }
                        // Otherwise return the first matching result
                        foreach ($allTtd as $t) {
                            $normType = strtoupper(str_replace([' ', '-', '_', '.'], '', $t->test_type ?? ''));
                            foreach ($aliases as $alias) {
                                if ($normType === $alias || str_contains($normType, $alias)) {
                                    return trim($t->test_result ?? '');
                                }
                            }
                        }
                        return null;
                    };

                    $hivResult   = $val($matchTest(['HIV']));
                    $hbsagResult = $val($matchTest(['HBSAG', 'HBV', 'HEPB']));
                    $hcvResult   = $val($matchTest(['HCV', 'HEPC']));
                    $vdrlResult  = $val($matchTest(['VDRL', 'SYPHILIS', 'SYPH']));
                    $mpResult    = $val($matchTest(['MP', 'MALARIA']));

                    // Patient Allocation — most recent
                    $allocation = ($row->patientJourneyAllocations && $row->patientJourneyAllocations->count() > 0)
                        ? $row->patientJourneyAllocations->sortByDesc('id')->first()
                        : null;

                    $patientName = 'NA';
                    $diagnosis   = 'NA';
                    $issueNo     = 'NA';

                    if ($allocation) {
                        if ($allocation->patient) {
                            $p = $allocation->patient;
                            $patientName = trim(
                                ($p->prefix ? $p->prefix.' ' : '') .
                                $p->first_name . ' ' .
                                ($p->middle_name ? $p->middle_name.' ' : '') .
                                $p->surname
                            );
                            $diagnosis = $val($p->transfusion_indication);
                        }
                        if (!empty($allocation->bag_issue_no_unique)) {
                            $issueNo = $allocation->bag_issue_no_unique;
                        }
                    }

                    // Fallback to directed donor_for if not allocated to a patient yet
                    if ($patientName === 'NA' && !empty($row->donor_for) && !in_array(strtoupper(trim($row->donor_for)), ['NO', 'APHERESIS', 'WHOLE BLOOD', 'STEM CELL', 'ALL', 'APHERESIS,WHOLE BLOOD,STEM CELL,ALL'])) {
                        $patientName = $row->donor_for;
                    }

                    $bgIssue = $bloodGroup . ' / ' . $issueNo;

                    // Set Used & Batch
                    $setUsed  = $row->manufacturer
                        ? ($row->bag_type . ' (' . $row->manufacturer . ')')
                        : ($row->bag_type ?: 'SDP_250');
                    $setBatch = $val($row->batch_number ?? null);

                    // Tech Sign & BTO Sign
                    $techSign = $val(
                        $journey->ttdTestedBy->name        ??
                        $journey->bloodGroupTestedBy->name ??
                        $row->technician_name              ??
                        null
                    );
                    $btoSign = $val(
                        $journey->ttdValidatedBy->name ??
                        $row->medical_officer          ??
                        null
                    );
                    $remarks = $journey->blood_group_remark ?? $row->deferred_reason ?? '';
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $date }}</td>
                    <td>{{ $val($row->unique_number) }}</td>
                    <td>{{ $dateProcedure }}</td>
                    <td>{{ $expirySDP }}</td>
                    <td>{{ $donorName }} <br> {{ $donorAddress }}</td>
                    <td>{{ $repeatFirst }}</td>
                    <td>{{ $bloodGroup }}</td>
                    <td>{{ $ageSex }}</td>
                    <td>{{ $val($row->weight) }}</td>
                    <td>{{ $val($row->height) }}</td>
                    <td>{{ $hbValue }}</td>
                    <td>{{ $plateletCount }}</td>
                    <td>{{ $wbcCount }}</td>

                    <td>{{ $hivResult }}</td>
                    <td>{{ $hbsagResult }}</td>
                    <td>{{ $hcvResult }}</td>
                    <td>{{ $vdrlResult }}</td>
                    <td>{{ $mpResult }}</td>

                    <td>{{ $patientName }}</td>
                    <td>{{ $bgIssue }}</td>
                    <td>{{ $diagnosis }}</td>
                    <td>{{ $setUsed }}</td>
                    <td>{{ $setBatch }}</td>
                    <td>{{ $techSign }}</td>
                    <td>{{ $btoSign }}</td>
                    <td>{{ $remarks }}</td>
                </tr>

                @endforeach
            
        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
        </table>
    </div>

    <div class="signature-section mt-4 d-flex justify-content-between">
        <div><strong>Sign. of Tech. Sup. :</strong> ______________________</div>
        <div><strong>Sign. of MO/BTO :</strong> ______________________</div>
    </div>

</div>



            </div>
        </div>
    </div>
</div>

<script>
function printReport() {
    const printContents = document.getElementById('printArea').innerHTML;

    const printWindow = window.open('', '', 'width=1400,height=900');

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Print Report</title>
            <style>
                @page{
                    size:A4 landscape;
                    margin:3mm;
                }

                html, body{
                    margin:0;
                    padding:0;
                    background:#fff;
                    font-family:Arial, sans-serif;
                    color:#000;
                }

                *{
                    box-sizing:border-box;
                    -webkit-print-color-adjust:exact !important;
                    print-color-adjust:exact !important;
                }

                .report-header{
                    background:#133C5A !important;
                    color:#fff !important;
                    text-align:center;
                    padding:6px;
                }

                .report-header h1{
                    margin:0;
                    font-size:14px;
                    color:#fff !important;
                }

                .report-header h3{
                    margin:2px 0;
                    font-size:7px;
                    color:#fff !important;
                    line-height:1.1;
                }

                .report-title{
                    text-align:center;
                    margin:4px 0;
                }

                .report-title h3{
                    margin:0;
                    font-size:11px;
                    font-weight:700;
                }

                .report-sub{
                    display:flex;
                    justify-content:center;
                    gap:25px;
                    font-size:7px;
                    font-weight:600;
                }

                .table-responsive-print{
                    width:100%;
                    overflow:visible;
                    border:0;
                }

                table{
                    width:100%;
                    border-collapse:collapse;
                    table-layout:fixed;
                }

                thead{
                    display:table-header-group;
                }

                tr{
                    page-break-inside:avoid;
                }

                th, td{
                    border:1px solid #000 !important;
                    padding:1px !important;
                    font-size:4.8px !important;
                    line-height:1.05 !important;
                    text-align:center !important;
                    vertical-align:middle !important;
                    white-space:normal !important;
                    word-break:break-word !important;
                    overflow-wrap:anywhere !important;
                }

                th{
                    background:#f1f1f1 !important;
                    font-weight:700;
                }

                .serology-head,
                .serology-sub{
                    white-space:nowrap !important;
                    text-align:center !important;
                }

                .signature-section{
                    margin-top:10px;
                    display:flex;
                    justify-content:space-between;
                    font-size:7px;
                    page-break-inside:avoid;
                }
            

    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
        </head>
        <body>
            ${printContents}
        </body>
        </html>
    `);

    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    };
}
</script>