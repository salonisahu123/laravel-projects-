<style>

/* ==========================================
   DONOR REGISTER FONT FIX - EXACT 12PX
========================================== */

#printArea,
#printArea *,
#printArea *::before,
#printArea *::after{
    font-family: Arial, Helvetica, sans-serif !important;
    box-sizing: border-box;
}

/* TABLE WRAPPER */
.table-responsive-print{
    width:100%;
    overflow-x:auto;
}

/* TABLE */
.table-responsive-print table{
    width:100%;
    min-width:1700px;
    border-collapse:collapse;
    table-layout:auto;
}

/* FORCE 12PX ON ALL TH & TD */
#printArea table th,
#printArea table td,
.table-responsive-print th,
.table-responsive-print td{
    font-size:12px !important;
    text-align:center;
    vertical-align:middle;
    padding:4px 5px !important;
    line-height:1.3 !important;
    white-space:normal !important;
    word-break:break-word !important;
    overflow-wrap:break-word !important;
}

/* HEADER */
.table-responsive-print th{
    font-weight:700 !important;
}

/* BODY */
.table-responsive-print td{
    font-weight:400 !important;
}

/* ==========================================
   COLUMN WIDTHS
========================================== */

/* SN */
.table-responsive-print th:nth-child(1),
.table-responsive-print td:nth-child(1){
    width:50px;
}

/* Unit No */
.table-responsive-print th:nth-child(2),
.table-responsive-print td:nth-child(2){
    min-width:110px;
}

/* Bag Type */
.table-responsive-print th:nth-child(3),
.table-responsive-print td:nth-child(3){
    min-width:140px;
}

/* Collection Date */
.table-responsive-print th:nth-child(4),
.table-responsive-print td:nth-child(4){
    min-width:120px;
}

/* Donor Name */
.table-responsive-print th:nth-child(5),
.table-responsive-print td:nth-child(5){
    min-width:220px;
}

/* Age/Gender */
.table-responsive-print th:nth-child(6),
.table-responsive-print td:nth-child(6){
    min-width:90px;
}

/* Vitals & Measurements (WT, HB, BP, Pulse, Temp, BG, Qty) */
.table-responsive-print th:nth-child(7),
.table-responsive-print td:nth-child(7),
.table-responsive-print th:nth-child(8),
.table-responsive-print td:nth-child(8),
.table-responsive-print th:nth-child(9),
.table-responsive-print td:nth-child(9),
.table-responsive-print th:nth-child(10),
.table-responsive-print td:nth-child(10),
.table-responsive-print th:nth-child(11),
.table-responsive-print td:nth-child(11),
.table-responsive-print th:nth-child(12),
.table-responsive-print td:nth-child(12),
.table-responsive-print th:nth-child(13),
.table-responsive-print td:nth-child(13) {
    min-width: 45px;
    word-break: normal !important;
}

/* Donor Type - EXTRA WIDTH */
.table-responsive-print th:nth-child(14),
.table-responsive-print td:nth-child(14){
    width:140px !important;
    min-width:140px !important;
    white-space:nowrap !important;
    word-break:normal !important;
    overflow-wrap:normal !important;
}

/* Patient Name */
.table-responsive-print th:nth-child(15),
.table-responsive-print td:nth-child(15){
    min-width:180px;
}

/* Tech Sign */
.table-responsive-print th:nth-child(16),
.table-responsive-print td:nth-child(16){
    min-width:120px;
}

/* MOIC */
.table-responsive-print th:nth-child(17),
.table-responsive-print td:nth-child(17){
    min-width:120px;
}

/* ==========================================
   REPORT TITLE
========================================== */

.report-title h3{
    font-size:18px !important;
    font-weight:700 !important;
}

.report-sub{
    font-size:12px !important;
    font-weight:600 !important;
}

/* ==========================================
   BLOOD BANK HEADER
========================================== */

.report-header h1{
    font-size:24px !important;
    font-weight:700 !important;
}

.report-header h3{
    font-size:14px !important;
    font-weight:500 !important;
    line-height:1.4 !important;
}

/* ==========================================
   SIGNATURE
========================================== */

.signature-section{
    margin-top:20px;
    display:flex;
    justify-content:space-between;
}

.signature-section,
.signature-section strong{
    font-size:12px !important;
    font-weight:600 !important;
}

/* ==========================================
   PRINT
========================================== */

@media print{

    @page{
        size:landscape;
        margin:8mm;
    }

    .table-responsive-print{
        overflow:visible !important;
        width:100% !important;
    }

    .table-responsive-print table{
        width:100% !important;
        min-width:100% !important;
        table-layout:fixed !important;
    }

    #printArea table th,
    #printArea table td,
    .table-responsive-print th,
    .table-responsive-print td{
        font-size:12px !important;
        padding:3px !important;
        line-height:1.3 !important;
    }

    /* Donor Type Print Width */
    .table-responsive-print th:nth-child(14),
    .table-responsive-print td:nth-child(14){
        width:140px !important;
        min-width:140px !important;
        white-space:nowrap !important;
    }

    .signature-section,
    .signature-section strong{
        font-size:12px !important;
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

// Pre-load all blood banks MOIC for reliable fallback lookup
$allBloodBanksMOIC = DB::table('users')
    ->whereRaw("LOWER(is_admin) = 'blood_bank'")
    ->whereNotNull('medical_officer_incharge')
    ->where('medical_officer_incharge', '!=', '')
    ->pluck('medical_officer_incharge', 'blood_bank_name')
    ->mapWithKeys(function($val, $key) {
        return [strtolower(preg_replace('/\s+/', '', $key)) => trim($val)];
    });

// Pre-load MOIC by user ID and staff blood banks
$allUserMOICById = DB::table('users')->whereNotNull('medical_officer_incharge')->where('medical_officer_incharge', '!=', '')->pluck('medical_officer_incharge', 'id');
$allStaffBB = DB::table('users')->whereNotNull('blood_bank_name')->where('blood_bank_name', '!=', '')->pluck('blood_bank_name', 'id');

// Pre-load user staff names
$allUserNames = DB::table('users')->pluck('name', 'id');

// Pre-load patient allocations for donors in the current dataset
$donorPatientAllocations = [];
if (!empty($data) && count($data) > 0) {
    $donorIds = collect($data)->pluck('id')->filter()->all();
    if (!empty($donorIds)) {
        // 1. Primary allocation from patient_journeys_allocations
        $allocRows = DB::table('patient_journeys_allocations as pja')
            ->join('patients as p', 'pja.patient_id', '=', 'p.id')
            ->whereIn('pja.donor_id', $donorIds)
            ->select(
                'pja.donor_id',
                'p.prefix',
                'p.first_name',
                'p.middle_name',
                'p.surname',
                'p.age',
                'p.age_unit'
            )
            ->get();

        foreach ($allocRows as $ar) {
            $pName = trim(($ar->prefix ? $ar->prefix . ' ' : '') . $ar->first_name . ($ar->middle_name ? ' ' . $ar->middle_name : '') . ($ar->surname ? ' ' . $ar->surname : ''));
            $pAge = trim(($ar->age ?? '') . ' ' . ($ar->age_unit ?? ''));
            $formatted = $pName . ($pAge !== '' ? ' / ' . $pAge : '');
            if ($formatted !== '') {
                $donorPatientAllocations[$ar->donor_id][] = $formatted;
            }
        }

        // 2. Secondary allocation check from blood_group_bag_sub_components
        $subCompRows = DB::table('blood_group_bag_sub_components as bgsc')
            ->join('patients as p', 'bgsc.patient_id', '=', 'p.id')
            ->whereIn('bgsc.donor_id', $donorIds)
            ->select(
                'bgsc.donor_id',
                'p.prefix',
                'p.first_name',
                'p.middle_name',
                'p.surname',
                'p.age',
                'p.age_unit'
            )
            ->get();

        foreach ($subCompRows as $sr) {
            $pName = trim(($sr->prefix ? $sr->prefix . ' ' : '') . $sr->first_name . ($sr->middle_name ? ' ' . $sr->middle_name : '') . ($sr->surname ? ' ' . $sr->surname : ''));
            $pAge = trim(($sr->age ?? '') . ' ' . ($sr->age_unit ?? ''));
            $formatted = $pName . ($pAge !== '' ? ' / ' . $pAge : '');
            if ($formatted !== '') {
                $donorPatientAllocations[$sr->donor_id][] = $formatted;
            }
        }
    }
}

// Default MOIC and Tech Sup
$defaultMOIC = (!empty($getbloodbank->medical_officer_incharge))
    ? trim($getbloodbank->medical_officer_incharge)
    : ($allBloodBanksMOIC->first() ?: 'Dr. MO/BTO');
$defaultTechSup = (strtolower($user->is_admin) === 'staff') ? $user->name : '';
?>
                                <!-- PRINT AREA START -->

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
      <table>
<thead>
    <tr>
        <th>SN</th>
        <th>Unit no / Tube no</th>
          <th>Bag Type / Mfg. by</th>
          
        <th>Collection Date</th>
        
        <th>Donor Name / Address</th>
         <th>Age / Gender</th>
           <th>WT</th>
        <th>HB (gm%)</th>
        <th>BP</th>
        <th>Pulse</th>
        <th>Temp.</th>
           <th>Donor BG</th>
            <th>Qty colle.</th>
        
        <th> Donor Type</th>
        <!--<th>Mobile No.</th>-->
       
      
     
       
        <!--<th>Deferral Reason</th>-->
        <th>Patient Name Whom Donated / Age</th>
        <th>Sign of Technician</th>
        <th>Sign of MO/BTO</th>
    </tr>
</thead>

<tbody>
        @if(isset($data) && count($data) > 0)

@foreach($data as $row)

    @php
        // Unique Number / Segment
        $unique_number = !empty($row->unique_number) ? $row->unique_number : 'NA';
        $segment = !empty($row->segment) ? $row->segment : 'NA';

        // Bag Type / Manufacturer
        $bag_type = !empty($row->bag_type) ? $row->bag_type : 'NA';
        $manufacturer = !empty($row->manufacturer) ? $row->manufacturer : 'NA';

        // Full Donor Name
        $donor_name = trim(($row->prefix ? $row->prefix . ' ' : '') .
                           $row->first_name . ' ' . 
                           ($row->middle_name ?? '') . ' ' . 
                           $row->last_name);
        
        $clean_donor = strtolower(str_replace(' ', '', $donor_name));
        if ($clean_donor === 'nana' || $clean_donor === 'na' || empty($clean_donor)) {
            $donor_name = 'NA';
        }

        // Address
        $address = trim($row->address . ' ' . $row->district . ' ' . $row->state);
        $address = !empty($address) ? $address : 'NA';

        // Date (donation_date + donation_time)
        $donationDateTime = \Carbon\Carbon::parse(
            $row->donation_date . ' ' . $row->donation_time
        )->format('d/M/Y h:i A');

        // Age + Gender
        $age = !empty($row->age) ? $row->age : 'NA';
        $gender = !empty($row->gender) ? $row->gender : 'NA';
        $ageGender = $age . ' / ' . $gender;

        // Vitals & Measurements
        $weight = !empty($row->weight) ? $row->weight : 'NA';
        $hb = !empty($row->hb) ? $row->hb : 'NA';
        $bp = !empty($row->bp) ? $row->bp : 'NA';
        $pulse = !empty($row->pulse) ? $row->pulse : 'NA';
        $body_temp = !empty($row->body_temp) ? $row->body_temp : 'NA';
        
        $bg = !empty($row->blood_group) ? $row->blood_group : 'NA';
        $ml = !empty($row->ml) ? $row->ml : 'NA';

        // Donor Type
        $donorType = !empty($row->donor_type) ? $row->donor_type : 'NA';

        // Technician and MO/BTO robust resolution
        $cleanRowBB = strtolower(preg_replace('/\s+/', '', $row->blood_bank_name ?? ''));
        $fallbackMO = (!empty($cleanRowBB) && !empty($allBloodBanksMOIC[$cleanRowBB]))
            ? $allBloodBanksMOIC[$cleanRowBB]
            : $defaultMOIC;

        $rawTech = trim($row->technician_name ?? '');
        $cleanTech = strtolower(str_replace([' ', '.', '/', '-'], '', $rawTech));
        $invalidTechs = ['', 'na', 'n/a', 'null', 'none', 'asdasd', 'dsg', 'jjhh', 'test'];
        
        $resolvedTech = '';
        // 1. Direct technician_name on donor record
        if ($rawTech !== '' && !in_array($cleanTech, $invalidTechs) && strlen($cleanTech) > 2) {
            $resolvedTech = $rawTech;
        }
        // 2. Journey technician / tester from eager-loaded donorJourneys
        elseif (isset($row->donorJourneys) && $row->donorJourneys->count() > 0) {
            $j = $row->donorJourneys->first();
            $candidates = [
                $j->blood_group_test_by ?? '',
                $j->ttd_test_by ?? '',
                $j->blood_group_validated_by ?? '',
                $j->ttd_validated_by ?? ''
            ];
            foreach ($candidates as $cand) {
                $cTrim = trim($cand);
                $cClean = strtolower(str_replace([' ', '.', '/', '-'], '', $cTrim));
                if ($cTrim !== '' && !in_array($cClean, $invalidTechs) && strlen($cClean) > 2) {
                    if (is_numeric($cTrim) && isset($allUserNames[$cTrim])) {
                        $resolvedTech = $allUserNames[$cTrim];
                        break;
                    } elseif (!is_numeric($cTrim)) {
                        $resolvedTech = $cTrim;
                        break;
                    }
                }
            }
        }
        // 3. Eager-loaded user relation (staff who registered donor)
        if (empty($resolvedTech) && !empty($row->user->name)) {
            $uName = trim($row->user->name);
            $uClean = strtolower(str_replace([' ', '.', '/', '-'], '', $uName));
            if (!in_array($uClean, $invalidTechs)) {
                $resolvedTech = $uName;
            }
        }
        // 4. Counselling By
        if (empty($resolvedTech) && !empty($row->counselling_by)) {
            $cName = trim($row->counselling_by);
            $cClean = strtolower(str_replace([' ', '.', '/', '-'], '', $cName));
            if (!in_array($cClean, $invalidTechs)) {
                $resolvedTech = $cName;
            }
        }
        // 5. User ID lookup from all staff users
        if (empty($resolvedTech) && !empty($row->user_id) && isset($allUserNames[$row->user_id])) {
            $resolvedTech = $allUserNames[$row->user_id];
        }
        // 6. Logged-in staff name or fallback
        if (empty($resolvedTech)) {
            $resolvedTech = !empty($defaultTechSup) ? $defaultTechSup : ($user->name ?? 'Technician');
        }
        $technician = $resolvedTech;

        // Particular Donor Medical Officer resolution
        $rawMO = trim($row->medical_officer ?? '');
        $cleanMO = strtolower(str_replace([' ', '.', '/', '-'], '', $rawMO));
        $invalidMOs = ['', 'na', 'n/a', 'null', 'none', 'asdasd', 'dsg', 'jjhh', 'dr', 'n', 'test'];

        $resolvedMO = '';
        // 1. Direct medical_officer on donor record
        if ($rawMO !== '' && !in_array($cleanMO, $invalidMOs) && strlen($cleanMO) > 2) {
            $resolvedMO = $rawMO;
        }
        // 2. Lookup by this particular donor's blood bank name
        if (empty($resolvedMO) && !empty($cleanRowBB) && !empty($allBloodBanksMOIC[$cleanRowBB])) {
            $resolvedMO = $allBloodBanksMOIC[$cleanRowBB];
        }
        // 3. Lookup by donor's creator user / staff
        if (empty($resolvedMO) && !empty($row->user_id)) {
            if (isset($allUserMOICById[$row->user_id])) {
                $resolvedMO = $allUserMOICById[$row->user_id];
            } elseif (isset($allStaffBB[$row->user_id])) {
                $staffBB = strtolower(preg_replace('/\s+/', '', $allStaffBB[$row->user_id]));
                if (!empty($allBloodBanksMOIC[$staffBB])) {
                    $resolvedMO = $allBloodBanksMOIC[$staffBB];
                }
            }
        }
        // 4. Fallback to default MOIC or first blood bank's MOIC
        if (empty($resolvedMO)) {
            $resolvedMO = $defaultMOIC ?: 'Dr. MO/BTO';
        }
        $mo = $resolvedMO;

        // Patient Name Whom Donated / Age resolution
        if (!empty($donorPatientAllocations[$row->id])) {
            $patientWhomDonated = implode('<br>', array_unique($donorPatientAllocations[$row->id]));
        } else {
            $rawDonorFor = trim($row->donor_for ?? '');
            $cleanDonorFor = strtolower(str_replace([' ', ',', '-', '_'], '', $rawDonorFor));
            $ignoredCategories = ['no', 'all', 'na', 'n/a', 'apheresis', 'wholeblood', 'stemcell', 'apheresiswholebloodstemcellall', 'apheresiswholebloodstemcell'];

            if ($rawDonorFor !== '' && !in_array($cleanDonorFor, $ignoredCategories) && strlen($cleanDonorFor) > 2) {
                $patientWhomDonated = $rawDonorFor;
            } else {
                $dType = strtoupper(trim($row->donor_type ?? ''));
                if ($dType === 'REPLACEMENT') {
                    $patientWhomDonated = 'Replacement / NA';
                } elseif ($dType === 'CAMP') {
                    $patientWhomDonated = 'Voluntary / Camp';
                } elseif ($dType === 'INHOUSE') {
                    $patientWhomDonated = 'Inhouse / Self';
                } elseif ($dType === 'WALK-IN') {
                    $patientWhomDonated = 'Walk-In / Self';
                } else {
                    $patientWhomDonated = 'Voluntary / Self';
                }
            }
        }

        if (empty($patientWhomDonated) || trim($patientWhomDonated) === '' || trim($patientWhomDonated) === '/') {
            $patientWhomDonated = 'Voluntary / Self';
        }
    @endphp

    <tr>
        <td style="text-align:center;">{{ $loop->iteration }}</td>
        <td style="text-align:center;">{{ $unique_number }} / {{ $segment }}</td>
        <td style="text-align:center;">{{ $bag_type }} / {{ $manufacturer }}</td>
        <td style="text-align:center;">{{ $donationDateTime }}</td>
        <td style="text-align:center;">{{ $donor_name }} / {{ $address }}</td>
        <td style="text-align:center;">{{ $ageGender }}</td>
        <td style="text-align:center;">{{ $weight }}</td>
        <td style="text-align:center;">{{ $hb }}</td>
        <td style="text-align:center;">{{ $bp }}</td>
        <td style="text-align:center;">{{ $pulse }}</td>
        <td style="text-align:center;">{{ $body_temp }}</td>
        <td style="text-align:center;">{{ $bg }}</td>
        <td style="text-align:center;">{{ $ml }}</td>
        <td style="text-align:center;">{{ $donorType }}</td>
        
        <td style="text-align:center;">{!! $patientWhomDonated !!}</td>
        <td style="text-align:center;">{{ $technician }}</td>
        <td style="text-align:center;">{{ $mo }}</td>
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
        <strong>Sign. of Tech. Sup. :</strong> ______________________
        @if(!empty($technician))
            <div style="font-size: 11px; margin-top: 3px; font-weight: 600; color: #333;">({{ $technician }})</div>
        @endif
    </div>

    <div class="right-sign">
        <strong>Sign. of MO/BTO :</strong> ______________________
        @if(!empty($defaultMOIC) || !empty($mo))
            <div style="font-size: 11px; margin-top: 3px; font-weight: 600; color: #333;">({{ !empty($defaultMOIC) ? $defaultMOIC : $mo }})</div>
        @endif
    </div>
</div>
    </div>




                                <!-- PRINT AREA END -->

                            </div>
                        </div>
                    </div>
                </div>
