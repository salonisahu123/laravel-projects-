<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Issue Report - {{ $patientJourney->patient->first_name ?? '' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <style>
        /* =========================
           PAGE / PRINT SETUP
        ========================== */
        @page {
            size: A4;
            margin: 2mm;
        }

        html, body {
            margin: 0;
            padding: 10px;
            background: #fff;
            font-family: "Poppins", "Segoe UI", system-ui, sans-serif;
            font-size: 11px;
            line-height: 1.25;
            color: #000;
        }

        body {
            display: flex;
            justify-content: center;
        }

        .sheet {
            width: 190mm; /* A4 width (210) - 2*10mm approx */
            box-sizing: border-box;
       border: 1px solid #000;
padding: 15px 20px;      /* andar se gap */
box-sizing: border-box; /* border + padding width ke andar rahe */


        }

        @media print {
            body {
                justify-content: flex-start;
            }
            .sheet {
                width: 100%;
            }
        }

        .page-break {
            page-break-before: always;
        }
        
        /**/
        
        .details-row-3 {
    display: grid;
    grid-template-columns: 33% 33% 33%;
    gap: 1mm;
    font-size: 10.5px;
    margin-bottom: 1mm;
}

.details-row-2 {
    display: grid;
    grid-template-columns: 50% 50%;
    gap: 1mm;
    font-size: 10.5px;
    margin-bottom: 1mm;
}

        
        
        /**/

        /* =========================
           UTILITIES
        ========================== */
        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .text-left   { text-align: left; }
        .fw-bold     { font-weight: 700; }
        .fw-semi     { font-weight: 600; }
        .mt-2        { margin-top: 2mm; }
        .mt-3        { margin-top: 3mm; }
        .mt-4        { margin-top: 4mm; }
        .mb-2        { margin-bottom: 2mm; }
        .mb-3        { margin-bottom: 3mm; }
        .mb-4        { margin-bottom: 4mm; }
        .small-text  { font-size: 10px; }

        /* =========================
           HEADER
        ========================== */
        .header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 1px solid #000;
            padding-bottom: 2mm;
            margin-bottom: 1mm;
            margin-top:-6px;
        }

        .header-left img {
            width: 150px;
    height: 70px;
            display: block;
        }

        .header-center {
            flex: 1;
            text-align: center;
            padding: 0 8mm;
        }

        .header-center .bb-name {
            font-size: 15px;
            font-weight: 700;
        }

        .header-center .bb-address {
            font-size: 10px;
            margin-top: 1mm;
        }

        .header-center .bb-phone {
            font-size: 10px;
            margin-top: 1mm;
            font-weight: 600;
        }

        .header-right {
            text-align: right;
            font-size: 10px;
            margin-right:50px;
        }

        .header-right .line {
            font-weight: 600;
        }

        /* =========================
           ISSUE REPORT TITLE / INFO
        ========================== */
        .issue-title {
            text-align: center;
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 2mm;
            margin-top:-4px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
              margin-top:-4px;
        }

        .info-table td {
            padding: 1mm 1.5mm;
            vertical-align: top;
        }

        .info-label {
            font-weight: 600;
            white-space: nowrap;
                font-size: 11px;
        }

        .info-value {
            font-weight: 700;
            font-size: 12px;
        }

        /* =========================
           PRODUCT TABLE
        ========================== */
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2mm;
            font-size: 10.5px;
        }

        .product-table th,
        .product-table td {
            border: 1px solid #000;
            padding: 1.3mm;
            text-align: center;
            vertical-align: middle;
        }

        .product-table th {
            font-weight: 700;
            background: #f5f5f5;
        }

        .crossmatch-header {
            padding: 0;
        }

        .crossmatch-header-top {
            font-weight: 700;
            padding: 1mm;
            border-bottom: 1px solid #000;
        }

        .crossmatch-header-sub {
            display: flex;
            justify-content: center;
            font-size: 9.5px;
        }

        .crossmatch-header-sub span {
            flex: 1;
            padding: 0.5mm 1mm;
        }

        .crossmatch-header-sub span:first-child {
            border-right: 1px solid #000;
        }

        .crossmatch-inner {
            width: 100%;
            border-collapse: collapse;
        }

        .crossmatch-inner td {
            padding: 1mm;
            border: 0;
        }

        .crossmatch-inner td:first-child {
            border-right: 1px solid #000;
        }
        
        .cross-issue-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
   
    font-size: 11px;
    font-weight: 600;
}


        /* =========================
           NOTES / CONDITIONS / TEXT
        ========================== */
        .note-block {
            margin-top: 2mm;
            font-size: 10px;
            text-align: justify;
        }

     .note-block p{
    margin: 0 0 1mm 0;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 400;
    line-height: 1.7;
    color: #222;
}

        .note-title {
            font-weight: 700;
            margin-bottom: 1mm;
        }

        .signature-line-title {
            margin-top: 1mm;
            font-size: 10.5px;
            font-weight: 700;
        }

        .red-instruction {
            color: #c00;
            text-align: center;
            font-weight: 700;
            margin-top: 1mm;
            font-size: 10.5px;
        }

        .abbr-title {
            font-weight: 700;
            margin-top: 1mm;
            margin-bottom: 1mm;
        }

        .abbr-list {
            font-size: 10px;
            line-height: 1.25;
            counter-reset: abbr-item;
        }

        .abbr-list p {
            margin: 0 0 1.8mm 0;
            text-align: justify;
        }

        .abbr-list p::before {
            counter-increment: abbr-item;
            content: counter(abbr-item, upper-roman) ". ";
            font-weight: 700;
            margin-right: 2mm;
        }

        /* =========================
           TRANSFUSION RECORD FORM
        ========================== */
        .record-form {
            font-size: 10.5px;
        }

        .record-title {
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 2mm;
        }

        .record-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1mm;
        }

        .record-row span {
            display: inline-block;
        }

        .record-section-title {
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 2mm;
            margin-bottom: 1mm;
            font-size: 10.5px;
        }

        .monitor-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2mm;
            font-size: 10px;
        }

        .monitor-table th,
        .monitor-table td {
            border: 1px solid #000;
            padding: 1mm;
            text-align: center;
        }

        .monitor-table th {
            background: #f5f5f5;
            font-weight: 700;
        }

        .record-small-text {
            font-size: 10px;
        }

        /* =========================
           REACTION / WORK UP FORM
        ========================== */
        .reaction-title {
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 4mm;
            margin-bottom: 2mm;
            font-size: 11.5px;
        }

        .reaction-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1mm;
            font-size: 10.5px;
        }

        .reaction-section-title {
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 3mm;
            margin-bottom: 1mm;
            font-size: 10.5px;
        }

        .reaction-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-top: 1mm;
        }

        .reaction-table th,
        .reaction-table td {
            border: 1px solid #000;
            padding: 1mm;
            text-align: center;
        }

        .reaction-table th {
            background: #f5f5f5;
            font-weight: 700;
        }

        .reaction-checklist td {
            text-align: left;
        }

        .bottom-signatures {
            margin-top: 3mm;
            font-size: 10px;
        }

        .bottom-signatures div {
            margin-bottom: 1mm;
        }

    </style>
    <style>
.header-QR {
    width: 70px;
    height: 70px;
}



/**/

.abbr-list{
    counter-reset: item;
}

.abbr-list p{
    position: relative;
    padding-left: 30px;   /* sab text ek line me start hoga */
    margin-bottom: 2px;
    line-height: 1.7;
}

.abbr-list p::before{
    counter-increment: item;
    content: counter(item, upper-roman) ".";
    position: absolute;
    left: 0;
    top: 0;
    width: 0px;          /* fixed width for equal alignment */
    text-align: right;
    font-weight: 600;
}
</style>

</head>

@php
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
        'BomO+'  => 'Bom O Rh Positive',
        'BomO-'  => 'Bom O Rh Negative',
        'A2B+'  => 'A2B Rh Positive',
        'A2B-'  => 'A2B Rh Negative',
        'A2+'  => 'A2 Rh Positive',
        'A2-'  => 'A2 Rh Negative',
    ];

   
@endphp

<?php

$donorBank = strtolower(
    str_replace([' ', '_'], '', $patientJourney->patient->blood_bank_name)
);

$getbloodbank = DB::table('users')
    ->whereIn(DB::raw('LOWER(is_admin)'), ['blood_bank', 'admin'])
    ->whereRaw(
        "REPLACE(REPLACE(LOWER(blood_bank_name), ' ', ''), '_', '') = ?",
        [$donorBank]
    )
    ->first();

$issueDateValue = $patientJourney->bag_issue_date;
$issueTimeValue = $patientJourney->bag_issue_time;

$latestIssuedAlloc = null;
if (!empty($patientJourney->allocations)) {
    $latestIssuedAlloc = $patientJourney->allocations
        ->where('allocation_status', 'issued')
        ->sortByDesc('bag_issue_at')
        ->first()
        ?? $patientJourney->allocations
            ->whereNotNull('bag_issue_at')
            ->sortByDesc('bag_issue_at')
            ->first();
}

if ($latestIssuedAlloc && $latestIssuedAlloc->bag_issue_at) {
    $allocIssueCarbon = \Carbon\Carbon::parse($latestIssuedAlloc->bag_issue_at);
    if (empty($issueDateValue) || $allocIssueCarbon->format('Y-m-d') !== $issueDateValue) {
        $issueDateValue = $allocIssueCarbon->format('Y-m-d');
        $issueTimeValue = $allocIssueCarbon->format('H:i:s');
    }
}

?>
<body>
<div class="sheet">

    {{-- =========================
         PAGE 1 – ISSUE REPORT
    ========================== --}}
    <section>

        {{-- HEADER --}}
        <header class="header">
            <div class="header-left">
                <img src="{{ asset('images/jeevan-setu.png') }}" alt="Logo">
            </div>

            <div class="header-center">
                <div class="bb-name">
                    {{ $getbloodbank->blood_bank_name ?? ($company ?? 'Blood Bank') }}
                </div>
                <div class="bb-address">
                    {{ $getbloodbank->address ?? '' }}
                </div>
                <div class="bb-phone">
                    Phone No.: {{ $getbloodbank->mobile ?? '' }}
                </div>
            </div>
           

            <div class="header-right">
                <div class="line">Lic. No.: {{ $getbloodbank->licence_no ?? '' }}</div>
                <div class="line">SBTC No.: {{ $getbloodbank->sbtc_no ?? '—' }}</div>
            </div>
             <div class="header-QR" id="issueQr" style="margin-left:5px;"></div>
        </header>

        {{-- ISSUE REPORT TITLE --}}
        <div class="issue-title">ISSUE REPORT</div>

        {{-- PATIENT / ISSUE INFO --}}
        <table class="info-table">
            <tr>
                <td>
                    <span class="info-label">Patient Name:</span>
                    <span class="info-value">
                        {{ $patientJourney->patient->prefix }}
                        {{ $patientJourney->patient->first_name }}
                        {{ $patientJourney->patient->middle_name }}
                        {{ $patientJourney->patient->surname }}
                    </span>
                </td>
                <td>
                    <span class="info-label">Age / Sex:</span>
                    <span class="info-value">
                        {{ $patientJourney->patient->age }} {{ $patientJourney->patient->age_unit }}/{{ $patientJourney->patient->gender }}
                    </span>
                </td>
                <td>
                    <span class="info-label">Patient Barcode:</span>
                    <span class="info-value">
                        {{ $patientJourney->patient->unique_no ?? '—' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="info-label">Hospital Name:</span>
                    <span class="info-value">
                        {{ $patientJourney->patient->hospital ?? '—' }}
                    </span>
                </td>
                <td></td>
                <td>
                    <span class="info-label">Issue Date:</span>
                    <span class="info-value">
                        {{ $issueDateValue
                            ? \Carbon\Carbon::parse($issueDateValue)->format('d/M/Y')
                            : '—' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="info-label">Doctor Name:</span>
                    <span class="info-value">
                        {{ $patientJourney->patient->dr_name ?? '________________' }}
                    </span>
                </td>
                <td></td>
                <td>
                    <span class="info-label">Issue Time:</span>
                    <span class="info-value">
                        {{ $issueTimeValue
                            ? \Carbon\Carbon::parse($issueTimeValue)->format('g:i A')
                            : '—' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="info-label">Blood Group:</span>
                    <span class="info-value">
                        {{ $bloodGroups[$patientJourney->blood_group] ?? $patientJourney->blood_group }}
                    </span>
                </td>
                <td>
                    <span class="info-label">Mother BG:</span>
                    <span class="info-value">
                        {{$bloodGroups[$patientJourney->mother_blood_group] ?? $patientJourney->mother_blood_group}}
                    </span>
                </td>
                <td>
                    <span class="info-label">Issue No.:</span>
                    <span class="info-value">
                        {{ $patientJourney->report_unique_issue_no ?? '—' }}
                    </span>
                </td>
            </tr>
        </table>

        {{-- PRODUCT TABLE --}}
        <table class="product-table">
            <thead>
            <tr>
                <th>Product (Vol. ml.)</th>
                <th>Unit No. / Seg No.</th>
                <th>Collection Date</th>
                <th>Expiry Date</th>
                <th>Blood Group</th>
                <th class="crossmatch-header">
                    <div class="crossmatch-header-top">Crossmatch Compatibility</div>
                    <div class="crossmatch-header-sub">
                        <span>Major</span>
                        <span>Minor</span>
                    </div>
                </th>
                <th>NAT</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($subComponents as $sub)
                @php
                    $compData   = $sub->componentData;
                    $donor      = $sub->donor;
                    $ttd        = $sub->ttd_tests_result ?? collect([]);
                    $natResult  = $ttd->count()
                        ? $ttd->pluck('result')->unique()->join(', ')
                        : '-';
                       
                    $compatText = $sub->patient_cross_compatibility == 'Yes' ? 'Compatible' : 'Incompatible';
                @endphp
                <tr>
                    <td style="font-weight:700;">
                        {{ $compData->component ?? 'N/A' }}
                        ({{ $sub->volume ?? 'N/A' }} ml)
                    </td>
                    <td style="font-weight:700;">
                     {{ $sub->component_name ?? '' }} /  {{ $donor->segment ?? 'N/A' }}
                    </td>
                    <td>
                        {{ $donor && $donor->created_at
                            ? \Carbon\Carbon::parse($donor->created_at)->format('d/M/Y h:i A')
                            : '--' }}
                    </td>
                    <td>
                       {{ $compData && $compData->expired_date
    ? \Carbon\Carbon::parse($compData->expired_date)->format('d/M/Y h:i A')
    : '--'
}}

                    </td>
                    <td style="font-weight:700;">
                        {{ $bloodGroups[$donor->blood_group ?? ''] ?? ($donor->blood_group ?? 'N/A') }}
                    </td>
                    <td>
                        <table class="crossmatch-inner">
                            <tr>
                                <td>{{ $compatText }}</td>
                                <td>{{ $compatText }}</td>
                            </tr>
                        </table>
                    </td>
                    <td>{{ !empty($natResult) ? $natResult : '-' }}
</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{-- NOTES & CONDITIONS --}}
        <div class="note-block">
            <p class="note-title">
                All products are NON-REACTIVE for HIV I &amp; II, HBsAg, HCV, VDRL &amp; free from Malarial Parasite.
            </p>
            <p class="note-title">
                Visual inspection: No leakage, no haemolysis, no change of colour, no unusual turbidity.
            </p>
            <p class="note-title">
                <div class="cross-issue-row">
    <div>
        Crossmatch By:
        <span>{{ $patientJourney->crossValidatedByUser->name ?? '____________________' }}</span>
    </div>

    <div>
        
        Issued By:
        <span>{{ $patientJourney->issuedByUser->name  ?? '____________________' }}</span>
    </div>
</div>

                <!--Crossmatch By:-->
                <!--<span>{{ $patientJourney->crossmatch_by ?? '________________' }}</span>-->
                <!--&nbsp;&nbsp;&nbsp;-->
                <!--Issued By:-->
                <!--<span>{{ $patientJourney->issued_by ?? '________________' }}</span>-->
            </p>
        </div>

        <div class="note-block">
            <p class="note-title">
                Once a unit of blood or blood component is issued (taken out of ideal storage condition) it shall not be taken back.
            </p>
            <p>
                <strong>Conditions of supply of blood and blood components:</strong>
                Blood &amp; blood component transfusion therapy is a life-saving medical procedure. However, it is not without
                some associated risk. Blood collection, testing, grouping &amp; cross matching are done as per national
                regulations. There is still a small chance that adverse reactions may occur such as fever, chills and rigors,
                itching, urticaria etc., which are treatable &amp; reversible. Rarely, an unpredictable life-threatening reaction
                can also occur. Adverse effects may occur weeks to months after transfusion.
            </p>
            <p>
                Despite mandatory screening of blood for transmissible infections such as HIV I &amp; II, Hepatitis B,
                Hepatitis C, Syphilis and Malaria, the risk of acquiring these infections by transfusion is not totally
                eliminated due to the “window period”, when the donor is infectious but tests may still be negative.
                Some infections, especially Hepatitis B subtypes, may be occult and not detected. NAT testing can reduce
                the window period but cannot fully eliminate it. Other infections like CMV can also be transmitted.
                Some infections not yet identified may also be transmitted.
            </p>
            <p>
                It is presumed that the treating consultant who has prescribed blood / blood component therapy has carefully
                assessed the risk–benefit ratio and has taken informed consent from the patient and/or relatives. Taking consent
                before transfusion is mandatory as per NABH and NACO guidelines.
            </p>
        </div>

        <div class="signature-line-title">
            SIGNATURE OF PERSON RECEIVING BLOOD / BLOOD COMPONENT UNIT:
            ________________________________________________
        </div>

        <div class="red-instruction">
            TRANSFUSE ONLY AFTER READING THE TRANSFUSION INSTRUCTIONS / GUIDELINES GIVEN BELOW
        </div>

        <div class="note-block">
            <p class="note-title">Abbreviations Used:</p>
            <p>Tx = Transfusion, WB = Whole Blood, PRC / PCV = Packed Red Cells, PC = Platelet Concentrate, FFP = Fresh Frozen Plasma.</p>
        </div>

        <div class="abbr-title">Instructions:</div>
        <div class="abbr-list">
            <p>Please read &amp; follow the instructions given below before issue of blood / blood components.</p>
            <p>If there is delay in transfusion keep the unit at 2–6&nbsp;°C.</p>
            <p>Use normal saline before and after transfusion only.</p>
            <p>Transfuse through a transfusion set with a proper filter.</p>
            <p>Ideal temperature at the time of transfusion should be around 25&nbsp;°C (room temperature).</p>
            <p>Ensure patient’s identity and details on the bag label. Also check blood grouping of recipient &amp; of bag.</p>
            <p>Do not delay starting transfusion. Start within 30 minutes of issue from blood bank.</p>
            <p>If transfusion is delayed, return the unit immediately to proper storage with recommended temperature.</p>
            <p>Do not store blood bags in unmonitored refrigerators.</p>
            <p>Platelet bags should be stored at 20–24&nbsp;°C with gentle agitation, not in a refrigerator.</p>
            <p>Take written informed consent before transfusion as per NACO / NABH guidelines.</p>
            <p>Fill up the Transfusion Record Form completely. Record vital parameters (TPR / BP) before, during &amp; 4 hours after transfusion.</p>
            <p>Use a fresh sterile BT set with filter (one BT set for one bag of WB/PRC or 4–6 FFP). For PC, prime the set with normal saline and transfuse each unit (≈50&nbsp;ml) in 10–15 minutes.</p>
            <p>Rate of transfusion should be slow in the first 30 minutes. Monitor the patient closely for early signs of reactions.</p>
            <p>Ideal duration: one unit of WB/PRC in up to 4 hours in a haemodynamically stable patient; one unit of FFP or PC in 15–20 minutes.</p>
            <p>Do not warm the bag before transfusion. Use a blood warmer when indicated (neonates, massive transfusion, cold agglutinins, central line etc.).</p>
            <p>Therapeutic dose (WHO guideline): minimum two units of RBCs and one unit of PC/FFP per 10&nbsp;kg body weight (where clinically indicated).</p>
            <p>Avoid routine pre-transfusion medications like antihistaminics / steroids as they may mask early reaction signs.</p>
            <p>Do not add any medicine into the blood bag.</p>
            <p>Transfusion must be supervised by competent, trained and qualified medical personnel with close monitoring of the recipient.</p>
            <p>Diagnose &amp; treat any transfusion reaction appropriately. Fill the Transfusion Reaction Work-Up Form and send it to the blood bank with all required samples.</p>
        </div>

    </section>

    {{-- =========================
         PAGE 2 – RECORD + REACTION FORMS
    ========================== --}}
    <section class="page-break">

        {{-- TRANSFUSION RECORD FORM --}}
        <div class="record-form">
            <div class="record-title">TRANSFUSION RECORD FORM</div>

            {{-- Patient details --}}
            <div class="record-row">
                <span>
                    Patient Name –
                    {{ $patientJourney->patient->prefix }}
                    {{ $patientJourney->patient->first_name }}
                    {{ $patientJourney->patient->middle_name }}
                    {{ $patientJourney->patient->surname }}
                </span>
                <span>
                    Age/Sex –
                    {{ $patientJourney->patient->age }} {{ $patientJourney->patient->age_unit }}/{{ $patientJourney->patient->gender }}
                </span>
                <span>
                    Regd. No. –
                    {{ $patientJourney->patient->unique_no ?? '____________________' }}
                </span>
            </div>

            <div class="record-row">
                <span>Hospital – {{ $patientJourney->patient->hospital ?? '____________________' }}</span>
                <span>Ward/Bed – {{ $patientJourney->patient->ward_bed ?? '____________________' }}</span>
                <span></span>
            </div>

            <div class="record-row">
                <span>
                    Tx Advised By –
                    {{ $patientJourney->patient->doctor_name ?? '_________________________________________ Tx' }}
                </span>
            </div>

            <div class="record-row">
                <span>
                    Indication –
                    {{ $patientJourney->indication ?? '__________________________________________' }}
                </span>
            </div>

            {{-- Blood Unit Details --}}
            
            {{-- Blood Unit Details --}}
<div class="record-section-title">Blood Unit Details</div>

<div class="details-row-3">
    <span>
        Blood / Component –
        {{ $patientJourney->component_name ?? '_________' }}
        ({{ $patientJourney->sub_vol ?? $patientJourney->volume ?? '___' }} ml)
    </span>

    <span>
        Blood Group of Unit –
        {{ $bloodGroups[$patientJourney->subComponent->donor->blood_group ?? ''] 
            ?? ($patientJourney->subComponent->donor->blood_group ?? '___________') }}
    </span>

    <span>
        Blood Group of Patient –
        {{ $bloodGroups[$patientJourney->blood_group] ?? $patientJourney->blood_group }}
    </span>
</div>

<div class="details-row-3">
    <span>Unit Number – {{ $patientJourney->bagbarcode ?? $patientJourney->sub_component_name ?? '___________' }}</span>

    <span>Issue Number – {{ $patientJourney->bagbarcode ?? '___________' }}</span>

    <span>
        Date &amp; Time of Issue –
        {{ $issueDateValue
            ? \Carbon\Carbon::parse($issueDateValue)->format('d/M/Y')
            : '__________' }}
        {{ $issueTimeValue
            ? \Carbon\Carbon::parse($issueTimeValue)->format('g:i A')
            : '' }}
    </span>
</div>

<div class="details-row-2">
    <span>
        Expiry Date of Unit –
        {{ optional($patientJourney->componentData)->expired_date
            ? \Carbon\Carbon::parse($patientJourney->componentData->expired_date)->format('d/M/Y h:i A')
            : '__________' }}
    </span>
    <span></span>
</div>

            

            <p class="record-small-text fw-bold mt-2">
                Please take WRITTEN CONSENT before starting the transfusion as per mandatory NABH &amp; NACO guidelines.
            </p>

            <p class="record-small-text">
                <strong>TRANSFUSION MONITORING:</strong>
                Date of Transfusion: ______________________
                &nbsp;&nbsp;&nbsp;
                Time of starting transfusion: ______________________
            </p>

            {{-- Monitoring table --}}
            <table class="monitor-table">
                <thead>
                <tr>
                    <th>Time</th>
                    <th>Temperature</th>
                    <th>Pulse Rate</th>
                    <th>Resp Rate</th>
                    <th>Blood Pressure</th>
                    <th>Sign/Symptoms</th>
                    <th>Action Taken</th>
                    <th>Signature</th>
                </tr>
                </thead>
                <tbody>
                @foreach (['Pre Tx','15 Min','30 Min','1 Hour','2 Hour','3 Hour','4 Hour','4 Hour PoTx'] as $timeLabel)
                    <tr>
                        <td>{{ $timeLabel }}</td>
                        <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="record-row mt-2">
                <span>Tx Completion Time – ______________________</span>
                <span>Sign of Transfusionist – ______________________</span>
            </div>
            <div class="record-row">
                <span>Volume of blood / component transfused – ____________ ml</span>
            </div>
        </div>

        {{-- TRANSFUSION REACTION / WORK UP FORM --}}
        <div class="reaction-title">TRANSFUSION REACTION / WORK UP FORM</div>

        {{-- Patient / unit details --}}
        <div class="reaction-row">
            <span>
                Patient Name –
                {{ $patientJourney->patient->prefix }}
                {{ $patientJourney->patient->first_name }}
                {{ $patientJourney->patient->middle_name }}
                {{ $patientJourney->patient->surname }}
            </span>
            <span>
                Age/Sex –
                {{ $patientJourney->patient->age }} {{ $patientJourney->patient->age_unit }}/{{ $patientJourney->patient->gender }}
            </span>
        </div>
        <div class="reaction-row">
            <span>Hospital – {{ $patientJourney->patient->hospital ?? '__________' }}</span>
            <span>Regd. No. – {{ $patientJourney->patient->registration_no ?? '__________' }}</span>
        </div>
        <div class="reaction-row">
            <span>
                Tx Advised By –
                {{ $patientJourney->patient->doctor_name ?? '____________________________________________ Tx' }}
            </span>
            <span>
                Ward/Bed – {{ $patientJourney->patient->ward_bed ?? '__________' }}
            </span>
        </div>
        <div class="reaction-row">
            <span>Indication – {{ $patientJourney->indication ?? '____________________________________________' }}</span>
        </div>

        <div class="reaction-section-title">Blood Unit Details</div>

        <div class="details-row-3">
    <span>
        Blood / Component –
        {{ $patientJourney->component_name ?? '__________' }}
        ({{ $patientJourney->sub_vol ?? $patientJourney->volume ?? '___' }} ml)
    </span>

    <span>
        Blood Group of Unit –
        {{ $bloodGroups[$patientJourney->subComponent->donor->blood_group ?? ''] 
            ?? ($patientJourney->subComponent->donor->blood_group ?? '__________') }}
    </span>

    <span>
        Blood Group of Patient –
        {{ $bloodGroups[$patientJourney->blood_group] ?? $patientJourney->blood_group }}
    </span>
</div>

<div class="details-row-3">
    <span>Unit Number – {{ $patientJourney->bagbarcode ?? $patientJourney->sub_component_name ?? '__________' }}</span>
    <span>Issue Number – {{ $patientJourney->bagbarcode ?? '__________' }}</span>
    <span>
        Date &amp; Time of Issue –
        {{ $issueDateValue
            ? \Carbon\Carbon::parse($issueDateValue)->format('d/M/Y')
            : '__________' }}
        {{ $issueTimeValue
            ? \Carbon\Carbon::parse($issueTimeValue)->format('g:i A')
            : '' }}
    </span>
</div>

<div class="details-row-2">
    <span>
        Expiry Date of Unit –
        {{ optional($patientJourney->componentData)->expired_date
            ? \Carbon\Carbon::parse($patientJourney->componentData->expired_date)->format('d/M/Y h:i A')
            : '__________' }}
    </span>
    <span></span>
</div>


        <div class="reaction-section-title">Transfusion Details</div>
        <div class="record-small-text">
            <div>Was the unit warmed by immersion in warm water? ____________________________________________</div>
            <div>Was the bag pierced for adding medication or for any purpose other than starting transfusion? _____________</div>
            <div>Any visible sign of haemolysis, clot, bacterial contamination: Yes / No</div>
            <div>Date &amp; time of starting transfusion: ____________________ &nbsp;&nbsp; Time of detecting reaction: ____________________</div>
            <div>Approximate volume transfused before reaction: __________________________________________</div>
        </div>

        {{-- Clinical presentation --}}
        <div class="reaction-section-title">
            Clinical Presentation of Transfusion Reaction (Signs / Symptoms): Please Tick
        </div>

        <table class="reaction-table">
            <tr>
                <th>Fever</th>
                <th>Chills</th>
                <th>Urticaria</th>
                <th>Rash</th>
                <th>Dyspnoea</th>
                <th>Nausea</th>
                <th>Hypotension</th>
                <th>Shock</th>
            </tr>
            <tr>
                <th>Chest Pain</th>
                <th>Back Pain</th>
                <th>Hemoglobinuria</th>
                <th>Oliguria</th>
                <th>Anuria</th>
                <th>Bleeding</th>
                <th>Anaphylaxis</th>
                <th>Any Other</th>
            </tr>
        </table>

        <table class="reaction-table">
            <tr>
                <th>Vital Sign Record</th>
                <th>Time</th>
                <th>General Condition</th>
                <th>Pulse Rate</th>
                <th>BP</th>
                <th>Temperature</th>
                <th>Respiration Rate</th>
            </tr>
            <tr>
                <td>Pre Transfusion</td>
                <td></td><td></td><td></td><td></td><td></td><td></td>
            </tr>
            <tr>
                <td>During Transfusion</td>
                <td></td><td></td><td></td><td></td><td></td><td></td>
            </tr>
            <tr>
                <td>At Present</td>
                <td></td><td></td><td></td><td></td><td></td><td></td>
            </tr>
        </table>

        {{-- Checklist --}}
        <table class="reaction-table reaction-checklist">
            <tr>
                <td><strong>Medications Given:</strong></td>
                <td colspan="6" class="text-center">Kindly send the following to the Blood Bank at the earliest</td>
                <td class="text-center" style="width: 18mm;"><strong>Pl Tick</strong></td>
            </tr>
            <tr>
                <td colspan="7">Transfusion Reaction form (completely filled)</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="7">Remaining blood / component bag along with BT set</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="7">Post-transfusion blood sample in plain &amp; EDTA tube</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="7" class="text-center">First voided urine sample after reaction (if available)</td>
                <td></td>
            </tr>
        </table>

        <div class="bottom-signatures">
            <div>Date &amp; Time – ____________________________</div>
            <div>
                Mobile No(s). – ____________________________
                &nbsp;&nbsp;&nbsp;
                Sign of Transfusionist – ____________________
                &nbsp;&nbsp;&nbsp;
                Sign of Consultant Doctor – ____________________
            </div>
        </div>

    </section>

</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
// <script>
//     document.addEventListener("DOMContentLoaded", function () {

//         const issueNo = @json($patientJourney->report_unique_issue_no ?? '');

//         if (issueNo) {
//             new QRCode(document.getElementById("issueQr"), {
//                 text: issueNo,
//                 width: 70,
//                 height: 70,
//                 correctLevel: QRCode.CorrectLevel.H
//             });
//         }

//     });
// </script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const qrUrl = @json(
            route('patientIndex.isssue-report-qr', [
                'company' => $company,
                'id'      => $patientJourney->id
            ])
        );

        if (qrUrl) {
            new QRCode(document.getElementById("issueQr"), {
                text: qrUrl,   // ✅ FULL URL
                width: 70,
                height: 70,
                correctLevel: QRCode.CorrectLevel.H
            });
        }

    });
</script>

<script>
    window.onload = function () {
        window.print();
    };
</script>
</body>
</html>
