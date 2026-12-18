 <style>
/* For screen view: allow horizontal scroll */
.table-responsive-print {
    width: 100%;
    overflow-x: auto;
}

/* Prevent table from breaking layout */
.table-report {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* forces equal column widths */
}

/* Make text wrap inside cells */
.table-report th,
.table-report td {
    word-wrap: break-word;
    white-space: normal !important;
    padding: 4px;
    font-size: 12px;
}

/* PRINT MODE FIX */
@media print {
    @page {
        size: landscape;
        margin: 10mm;
    }

    .table-responsive-print {
        overflow: visible !important;
    }

    .table-report {
        width: 100% !important;
        font-size: 11px;
    }

    .table-report th,
    .table-report td {
        padding: 3px;
        width:fit-content !important;
        word-break: break-word;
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
<table class="table-report" border="1">
<thead>
    <tr>
        <th>Sr. No.</th>
        <th>Collection Date</th>
        <th>Unit No. / Tube No.</th>
        <th>Bag Type / Mfg.</th>
        <th>Donor Name / Address & Contact No.</th>
        <th>BG</th>

        <th>HIV I & II</th>
        <th>HBsAg</th>
        <th>HCV</th>
        <th>VDRL</th>
        <th>MP</th>
        <th>Irregular Antibodies </th>

        <th>Component / Qty ml.</th>
        <th>Expiry Date</th>
        <th>Utilisation No.</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>

<tbody>
        @if(isset($data) && count($data) > 0)


@php 
    $sr = 1; 
    $bankIssueMap = [];
    $issueCounter = 1;
    $formatIssueNo = function($rawNo) use (&$bankIssueMap, &$issueCounter) {
        if (empty($rawNo)) return '';
        if (preg_match('/(\d+)/', $rawNo, $m)) {
            $num = (int)$m[1];
            // If number is from global legacy sequence (> 1000), map to sequential per-bank number starting from 1
            if ($num > 1000) {
                if (!isset($bankIssueMap[$rawNo])) {
                    $bankIssueMap[$rawNo] = 'I-' . str_pad($issueCounter++, 5, '0', STR_PAD_LEFT);
                }
                return $bankIssueMap[$rawNo];
            }
        }
        return $rawNo;
    };
@endphp

@foreach($data as $journey)

    @php
        $donor = $journey->donor;
        $components = $journey->componentsData;

        if ($components->count() == 0) continue;

        $rowspan = $components->count();

        $formatTestResult = function($res, $default = 'Non-Reactive') {
            if (empty($res)) return $default;
            $r = trim($res);
            $lr = strtolower($r);
            if ($lr === 'nr' || $lr === 'non-reactive' || $lr === 'non reactive') return 'Non-Reactive';
            if ($lr === 'r' || $lr === 'reactive') return 'Reactive';
            if ($lr === 'neg' || $lr === 'negative') return 'Negative';
            if ($lr === 'pos' || $lr === 'positive') return 'Positive';
            return $r;
        };

        $tests = [
            'HIV' => 'Non-Reactive', 'HBSAG' => 'Non-Reactive', 'HCV' => 'Non-Reactive', 'VDRL' => 'Non-Reactive', 'MP' => 'Negative'
        ];

        foreach ($journey->ttdTests as $test) {
            $key = strtoupper($test->test_type);
            if (isset($tests[$key])) {
                $tests[$key] = $formatTestResult($test->test_result, ($key === 'MP' ? 'Negative' : 'Non-Reactive'));
            }
        }

        $collectionDate = $donor->donation_date
            ? \Carbon\Carbon::parse($donor->donation_date)->format('d/M/Y')
            : ($journey->created_at ? \Carbon\Carbon::parse($journey->created_at)->format('d/M/Y') : 'NA');

        $rawBarcode = $components[0]->bagbarcode ?? '';
        $unitBagNumber = $rawBarcode ? preg_replace('/-\w+-/', '-', $rawBarcode) : 'NA';
        $tubeNo = trim($donor->segment ?? '');
        $unitNumber = $unitBagNumber . '/' . ($tubeNo !== '' ? $tubeNo : 'NA');

        // Bag Type / Mfg.
        $rawBagType = trim($donor->bag_type ?? '');
        $bagType = (!empty($rawBagType) && strtolower($rawBagType) !== 'na' && strtolower($rawBagType) !== 'n/a') ? $rawBagType : 'NA';
        $rawMfg = trim($donor->manufacturer ?? '');
        $mfg = (!empty($rawMfg) && strtolower($rawMfg) !== 'na' && strtolower($rawMfg) !== 'n/a') ? $rawMfg : 'NA';
        $bagTypeMfg = ($bagType === 'NA' && $mfg === 'NA') ? 'NA' : ($bagType . ' / ' . $mfg);

        // Donor Name / Address & Contact No.
        $rawDonorName = trim(($donor->prefix ? $donor->prefix . ' ' : '') . ($donor->first_name ?? '') . ' ' . ($donor->middle_name ? $donor->middle_name . ' ' : '') . ($donor->last_name ?? ''));
        $cleanDonorName = strtolower(str_replace(' ', '', $rawDonorName));
        if ($rawDonorName === '' || $cleanDonorName === 'nana' || $cleanDonorName === 'na' || $cleanDonorName === 'n/a') {
            $donorName = 'NA';
        } else {
            $donorName = $rawDonorName;
        }

        $addressParts = array_filter([
            trim($donor->address ?? ''),
            trim($donor->district ?? ''),
            trim($donor->state ?? '')
        ]);
        $addressStr = implode(', ', $addressParts);
        $contactStr = trim($donor->mobile ?? '');

        $hasAddress = ($addressStr !== '' && strtolower($addressStr) !== 'na' && strtolower($addressStr) !== 'n/a');
        $hasContact = ($contactStr !== '' && strtolower($contactStr) !== 'na' && strtolower($contactStr) !== 'n/a');

        if ($hasAddress && $hasContact) {
            $donorAddrContact = $addressStr . '<br>' . $contactStr;
        } elseif ($hasAddress) {
            $donorAddrContact = $addressStr;
        } elseif ($hasContact) {
            $donorAddrContact = $contactStr;
        } else {
            $donorAddrContact = 'NA';
        }

        if ($donorName !== 'NA' && $donorAddrContact !== 'NA') {
            $donorCellContent = $donorName . ' /<br>' . $donorAddrContact;
        } elseif ($donorName !== 'NA') {
            $donorCellContent = $donorName . ' / NA';
        } elseif ($donorAddrContact !== 'NA') {
            $donorCellContent = 'NA /<br>' . $donorAddrContact;
        } else {
            $donorCellContent = 'NA';
        }

        // Blood Group
        $bloodGroupDisplay = !empty(trim($donor->blood_group ?? '')) ? trim($donor->blood_group) : 'NA';

        $irregularAntibodies = 'Absent';
    @endphp


    {{-- FIRST ROW --}}
    @php
        $component = $components[0];
        $utilisationText = '';

        if ($component->patientAllocations->count() > 0) {
            $alloc = $component->patientAllocations->first();
            $rawIssueNo = $alloc->patientJourney->report_unique_issue_no 
                ?? $alloc->bag_issue_no_unique 
                ?? ($alloc->patientJourney->bag_issue_number ?? '');
            $issueNo = $formatIssueNo($rawIssueNo);

            if (!empty($alloc->patientJourney) && !is_null($alloc->patientJourney->issued_by)) {
                $issueDate = $alloc->patientJourney->bag_issue_date
                    ? \Carbon\Carbon::parse($alloc->patientJourney->bag_issue_date)->format('d/M/Y')
                    : '';
                $issueTime = $alloc->patientJourney->bag_issue_time ?? '';
                $utilisationText = "Issue $issueNo<br>$issueDate $issueTime";
            } else {
                $utilisationText = $issueNo ? "Issue $issueNo" : '';
            }
        } elseif ($component->discardRegister) {
            $disc = $component->discardRegister;
            $discDate = $disc->created_at ? \Carbon\Carbon::parse($disc->created_at)->format('d/M/Y') : '';
            $discNo = $disc->discard_no ?? '';
            $reason = $disc->reason ?? '';
            $utilisationText = "Discard" . ($discNo ? " #$discNo" : '') . ($reason ? "<br>$reason" : '') . ($discDate ? "<br>$discDate" : '');
        }
    @endphp

    <tr>
        <td align="center" rowspan="{{ $rowspan }}">{{ $sr++ }}</td>
        <td align="center" rowspan="{{ $rowspan }}">{!! $collectionDate !!}</td>
        <td align="center" rowspan="{{ $rowspan }}">{!! $unitNumber !!}</td>
        <td align="center" rowspan="{{ $rowspan }}">{{ $bagTypeMfg }}</td>
        <td align="center" rowspan="{{ $rowspan }}">{!! $donorCellContent !!}</td>
        <td align="center" rowspan="{{ $rowspan }}">{{ $bloodGroupDisplay }}</td>

        <td align="center" rowspan="{{ $rowspan }}">{{ $tests['HIV'] }}</td>
        <td align="center" rowspan="{{ $rowspan }}">{{ $tests['HBSAG'] }}</td>
        <td align="center" rowspan="{{ $rowspan }}">{{ $tests['HCV'] }}</td>
        <td align="center" rowspan="{{ $rowspan }}">{{ $tests['VDRL'] }}</td>
        <td align="center" rowspan="{{ $rowspan }}">{{ $tests['MP'] }}</td>

        <td align="center" rowspan="{{ $rowspan }}">{{ $irregularAntibodies }}</td>

        {{-- Component #1 --}}
        @php
            $c1Name = !empty(trim($component->component ?? '')) ? trim($component->component) : 'NA';
            $c1Vol = !empty($component->mb_vol) ? ($component->mb_vol . ' ml') : 'NA';
            $c1Qty = ($c1Name === 'NA' && $c1Vol === 'NA') ? 'NA' : ($c1Name . ' / ' . $c1Vol);
        @endphp
        <td align="center">{{ $c1Qty }}</td>

        <td align="center">
            {{ $component->expired_date ? \Carbon\Carbon::parse($component->expired_date)->format('d/M/Y') : 'NA' }}
        </td>

        <td align="center">{!! $utilisationText ?: 'NA' !!}</td>

        {{-- Sign of MO/BTO (separate per component) --}}
        <td></td>
    </tr>


    {{-- REMAINING COMPONENT ROWS --}}
    @foreach($components->skip(1) as $component)

        @php
            $utilisationText = '';

            if ($component->patientAllocations->count() > 0) {
                $alloc = $component->patientAllocations->first();
                $rawIssueNo = $alloc->patientJourney->report_unique_issue_no 
                    ?? $alloc->bag_issue_no_unique 
                    ?? ($alloc->patientJourney->bag_issue_number ?? '');
                $issueNo = $formatIssueNo($rawIssueNo);

                if (!empty($alloc->patientJourney) && !is_null($alloc->patientJourney->issued_by)) {
                    $issueDate = $alloc->patientJourney->bag_issue_date
                        ? \Carbon\Carbon::parse($alloc->patientJourney->bag_issue_date)->format('d/M/Y')
                        : '';
                    $issueTime = $alloc->patientJourney->bag_issue_time ?? '';
                    $utilisationText = "Issue $issueNo<br>$issueDate $issueTime";
                } else {
                    $utilisationText = $issueNo ? "Issue $issueNo" : '';
                }
            } elseif ($component->discardRegister) {
                $disc = $component->discardRegister;
                $discDate = $disc->created_at ? \Carbon\Carbon::parse($disc->created_at)->format('d/M/Y') : '';
                $discNo = $disc->discard_no ?? '';
                $reason = $disc->reason ?? '';
                $utilisationText = "Discard" . ($discNo ? " #$discNo" : '') . ($reason ? "<br>$reason" : '') . ($discDate ? "<br>$discDate" : '');
            }

            $cRemName = !empty(trim($component->component ?? '')) ? trim($component->component) : 'NA';
            $cRemVol = !empty($component->mb_vol) ? ($component->mb_vol . ' ml') : 'NA';
            $cRemQty = ($cRemName === 'NA' && $cRemVol === 'NA') ? 'NA' : ($cRemName . ' / ' . $cRemVol);
        @endphp

        <tr>
            <td style="text-align:center;">{{ $cRemQty }}</td>

            <td style="text-align:center;">
                {{ $component->expired_date ? \Carbon\Carbon::parse($component->expired_date)->format('d/M/Y') : 'NA' }}
            </td>

            <td style="text-align:center;">{!! $utilisationText ?: 'NA' !!}</td>

            {{-- Sign of MO/BTO FOR EACH COMPONENT --}}
            <td></td>
        </tr>

    @endforeach

@endforeach


        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>


</table>

</div>

<!--<div class="table-responsive-print">-->
<!--      <table>-->
<!--<thead>-->
<!--    <tr>-->
<!--        <th>Sr. No.</th>-->
<!--        <th>Collection Date</th>-->
<!--        <th>Unit No. / Tube No.</th>-->
<!--        <th>Bag Type / Mfg.</th>-->
<!--        <th>Donor Name / Address & Contact No.</th>-->
<!--        <th>BG</th>-->

<!--        <th>HIV I & II</th>-->
<!--        <th>HBsAg</th>-->
<!--        <th>HCV</th>-->
<!--        <th>VDRL</th>-->
<!--        <th>MP</th>-->
<!--        <th>Irregular Antibodies</th>-->

<!--        <th>Component / Qty ml.</th>-->
<!--        <th>Expiry Date</th>-->
<!--        <th>Utilisation No.</th>-->
<!--        <th>Sign of MO/BTO</th>-->
<!--    </tr>-->
<!--</thead>-->




<!--<tbody>-->

<!--</tbody>-->



<!--</table>-->
<!--</div>-->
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
