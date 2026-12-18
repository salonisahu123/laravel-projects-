<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Label Print</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Roboto", sans-serif;
}

@page {
  size: 100mm 100mm;
  margin: 0;
}

@media print {
  html, body {
    margin: 0;
    padding: 0;
    background: #fff;
    width: 100mm;
    height: 100mm;
  }
  
  .container {
    width: 100mm;
    height: 100mm;
    margin: 0;
    padding: 2mm;
    page-break-after: always;
    page-break-inside: avoid !important;
    box-sizing: border-box;
    box-shadow: none;
    border: none !important;
  }
  
  .container:last-child {
    page-break-after: auto;
  }

  .content {
    page-break-inside: avoid !important;
    margin-bottom: 0;
    height: 100%;
    box-sizing: border-box;
  }
}

body {
  background: #fff;
  -webkit-print-color-adjust: exact;
  print-color-adjust: exact;
  display: flex;
  flex-direction: column;
  align-items: center;
}

@media screen {
  body { background: #f2f2f2; padding: 10px; }
  .container { margin-top:40px; box-shadow: 0 0 4px rgba(0,0,0,0.2); margin: 10px auto; padding: 5px; background: #fff;}
}

.content {
  width: 98mm;
  height: 98mm;
  border: 1px solid #000;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.section {}

.section1 {
  text-align: center;
  border: 0px solid #000;
}
.section1 h1 { font-size: 11pt; text-transform: uppercase; }
.section1 p { font-size: 8pt; line-height: 1.2; }

.section2 {
  display: flex;
  align-items: stretch;
  height:40mm;
}

.box2 {
  flex: 1;
  border: 0px solid #000;
  display: flex;
  justify-content: center;
  align-items: center;
}

.box2 p {
  font-size: 26pt;
  font-weight: bold;
}

.right {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.box3, .box4 {
  border: 1px solid #000;
  padding: 1mm;
  height: 29mm;
}

.box3 p, .box4 p {
  font-size: 8pt;
}

.section3 { padding: 10px; }

.section3 p {
  font-size: 12px;
  text-align: justify;
  line-height: 1.3;
  padding:2px 2px;
  font-weight:450;
  font-family: 'Poppins', sans-serif;
  margin-top:-10px;
}
.section3 .instructions {
    line-height: 1.1;
    font-size: 10px;
    text-align: justify;
}
@media screen {
  body { background: #f2f2f2; padding: 10px; }
}


.instructions {
  font-family: 'Courier New', monospace;
  font-size: 11px;
  line-height: 1.2;

  text-align: left;
  letter-spacing: 0;
  word-spacing: 0;

  white-space: normal;
}

/**/
</style>
</head>

<body onload="window.print()">

@foreach($subComponents as $sub)
<div class="container">

@php
$bloodGroups = [
    'A+' => 'A Rh Positive', 'A-' => 'A Rh Negative',
    'B+' => 'B Rh Positive', 'B-' => 'B Rh Negative',
    'AB+' => 'AB Rh Positive', 'AB-' => 'AB Rh Negative',
    'O+' => 'O Rh Positive', 'O-' => 'O Rh Negative',
    'A' => 'A Rh Du Positive',
    'Bom O+' => 'Bom O Rh Positive', 'Bom O-' => 'Bom O Rh Negative',
    'A2B+' => 'A2B Rh Positive', 'A2B-' => 'A2B Rh Negative',
    'A2+' => 'A2 Rh Positive', 'A2-' => 'A2 Rh Negative',
];

$bloodComponents = [
    'WB' => 'Whole Blood', 'WHB' => 'Whole Human Blood',
    'PRBC' => 'Packed Red Blood Cells', 'RBC' => 'Red Blood Cells',
    'FFP' => 'Fresh Frozen Plasma', 'FP' => 'Frozen Plasma',
    'PC' => 'Platelet Concentrate', 'RDP' => 'Random Donor Platelet',
    'SDP' => 'Single Donor Platelet', 'CRYO' => 'Cryoprecipitate',
    'PRP' => 'Platelet-Rich Plasma', 'PPP' => 'Platelet-Poor Plasma',
    'LEU PRBC' => 'Leucoreduced Packed Red Blood Cells',
    'LEU SDP' => 'Leucoreduced Single Donor Platelets',
];
@endphp
@php
$neonateCompatibility = [
    'O+' => ['O+'=>'O+','A+'=>'O+','B+'=>'O+','AB+'=>'O+','O-'=>'O-','A-'=>'O-','B-'=>'O-','AB-'=>'O-'],
    'O-' => ['O+'=>'O-','A+'=>'O-','B+'=>'O-','AB+'=>'O-','O-'=>'O-','A-'=>'O-','B-'=>'O-','AB-'=>'O-'],
    'A+' => ['A+'=>'A+','O+'=>'O+','B+'=>'O+','AB+'=>'A+','A-'=>'A-','O-'=>'O-','B-'=>'O-','AB-'=>'A-'],
    'A-' => ['A+'=>'A-','O+'=>'O-','B+'=>'O-','AB+'=>'A-','A-'=>'A-','O-'=>'O-','B-'=>'O-','AB-'=>'A-'],
    'B+' => ['B+'=>'B+','O+'=>'O+','A+'=>'O+','AB+'=>'B+','B-'=>'B-','O-'=>'O-','A-'=>'O-','AB-'=>'B-'],
    'B-' => ['B+'=>'B-','O+'=>'O-','A+'=>'O-','AB+'=>'B-','B-'=>'B-','O-'=>'O-','A-'=>'O-','AB-'=>'B-'],
    'AB+' => ['A+'=>'A+','B+'=>'B+','O+'=>'O+','AB+'=>'AB+','A-'=>'A-','B-'=>'B-','O-'=>'O-','AB-'=>'AB-'],
    'AB-' => ['A+'=>'A-','B+'=>'B-','O+'=>'O-','AB+'=>'AB-','A-'=>'A-','B-'=>'B-','O-'=>'O-','AB-'=>'AB-'],
];
@endphp


@php
$donor = $sub->donor;
$componentData = $sub->componentData;
$tests = $sub->ttd_tests_result;

$collectionDate = \Carbon\Carbon::parse($donor->created_at)->format('d M/Y');
$expiryDate = \Carbon\Carbon::parse($componentData->expired_date)->format('d M/Y');

$finalBloodGroup = $patientJourney->blood_group;

if (
    $patientJourney->patient->request_type === 'NEONATE' &&
    $patientJourney->mother_blood_group &&
    isset($neonateCompatibility[$patientJourney->mother_blood_group][$patientJourney->blood_group])
) {
    $finalBloodGroup = $neonateCompatibility[$patientJourney->mother_blood_group][$patientJourney->blood_group];
}

$bloodGroupFull = $bloodGroups[$finalBloodGroup] ?? $finalBloodGroup;
$bgSymbol = strtoupper($finalBloodGroup);

@endphp

@php
/* -------------------------
   NORMALIZE COMPONENT NAME
--------------------------*/

$raw = strtoupper(trim($componentData->component));
$clean = preg_replace('/\s*ALIQ(UOT)?|ALIQOUT|ALIQ/i', '', $raw);
$clean = trim($clean);

if (str_contains($clean, 'LEU PRBC')) $clean = 'LEU PRBC';
elseif (str_contains($clean, 'PRBC')) $clean = 'PRBC';
elseif (str_contains($clean, 'RBC')) $clean = 'RBC';
elseif (str_contains($clean, 'LEU SDP')) $clean = 'LEU SDP';
elseif (str_contains($clean, 'SDP')) $clean = 'SDP';

$componentFull = $bloodComponents[$clean] ?? $clean;
@endphp
@php
$volume = $sub->volume ? "{$sub->volume} ml" : '';

/*
|--------------------------------------------------------------------------
| Determine anticoagulant volume based on donor bag_type
|--------------------------------------------------------------------------
| DS_450 → 63 ml
| DS_350 / SDP_250 / NA / others → 49 ml
*/
$anticoagulantMl = '';

$bagType = $sub->donor->bag_type ?? '';

if ($bagType) {
    if (preg_match('/450$/', $bagType)) {
        $anticoagulantMl = '63 ml';
    } else {
        $anticoagulantMl = '49 ml';
    }
}


switch ($clean) {

    case 'WB':
    case 'WHB':
        $qtyLine = "Qty. {$volume} Prepared from Whole human blood collected in  {$anticoagulantMl} . of C.P.D.A Solution.";
        break;

    case 'PRBC':
    case 'RBC':
    case 'LEU PRBC':
        $qtyLine = "Qty. {$volume} Prepared from Whole human blood collected in  {$anticoagulantMl} . of C.P.D./SAGM Solution. PRBC with Additive Solution SAGM.";
        break;
        
      case 'RDP':
  
        $qtyLine = "Qty. {$volume} Prepared from Whole human blood collected in  {$anticoagulantMl} . of C.P.D./SAGM Solution.";
        break;

    case 'FFP':
    case 'FP':
        $qtyLine = "Qty. {$volume} Prepared from Whole human blood collected in  {$anticoagulantMl} . of C.P.D./SAGM Solution.";
        break;

    case 'PC':
    case 'RDP':
        $qtyLine = "Qty. {$volume} Prepared from Whole human blood collected in  {$anticoagulantMl} . of C.P.D./SAGM Solution.";
        break;

    case 'SDP':
    case 'LEU SDP':
        $qtyLine = "Qty: {$volume} Contents are prepared from Human Whole Blood by Apheresis using Cell Separator (Qty 250 ml + 20 ml.)";
        break;

    case 'CRYO':
        $qtyLine = "Cryoprecipitate prepared from Fresh Frozen Plasma obtained from Whole human blood.";
        break;

    case 'PRP':
        $qtyLine = "Platelet Rich Plasma prepared from centrifuged Whole human blood.";
        break;

    case 'PPP':
        $qtyLine = "Platelet Poor Plasma prepared from centrifuged Whole human blood.";
        break;

    default:
        $qtyLine = "Prepared from Whole human blood collected in 49 ml. of anticoagulant solution.";
}
@endphp




@php
/* -----------------------------
   FORMAT TEST RESULTS (OPTION A)
------------------------------*/

$hiv = $tests->whereIn('test_type', ['HIV', 'HIV I & II'])->where('test_result', 'Non-Reactive')->count() > 0;
$hbs = $tests->whereIn('test_type', ['HBsAg', 'HB&AG'])->where('test_result', 'Non-Reactive')->count() > 0;
$hcv = $tests->where('test_type', 'HCV')->where('test_result', 'Non-Reactive')->count() > 0;

$vdr = $tests->where('test_type', 'VDRL')->first();
$mp  = $tests->where('test_type', 'MP')->first();

$testLines = [];

if ($hiv || $hbs || $hcv) {
    $testLines[] = "HIV I & II / HBsAG / HCV – Non Reactive";
}

if ($vdr) {
    $testLines[] = "VDRL – " . ($vdr->test_result == 'Non-Reactive' ? 'Non Reactive' : $vdr->test_result);
}

if ($mp) {
    $testLines[] = "MP – " . ($mp->test_result == 'Negative' ? 'Negative' : $mp->test_result);
}

@endphp


@php
$base = $clean;

switch ($base) {

    case 'WB':
    case 'WHB':
        $instructions = "1) Store at 2–6 degrees centigrade. 
        2) Check labels and forms before use. Mix gently before use. 
        3) Use a fresh sterile transfusion set with filter. Do not transfuse if the seal is broken. 
        4) Do not use if there is any visible evidence of deterioration, haemolysis, clotting, or discoloration. 
        5) Do not add medicine to the blood or blood product. 
        6) Once the blood bag is punctured, use immediately. 
        7) Appropriate compatible cross-matched blood without atypical antibodies in the patient should be used.";
        break;

    case 'PRBC':
    case 'RBC':
    case 'LEU PRBC':
        $instructions = "1) Store at 2–6 degrees centigrade. 
        2) Check labels and forms before use. Mix gently before use. 
        3) Use a fresh sterile transfusion set with filter. Do not transfuse if the seal is broken. 
        4) Do not use if there is any visible evidence of deterioration, haemolysis, clotting, or discoloration. 
        5) Do not add medicine to the blood or blood product. 
        6) Once the blood bag is punctured, use immediately. 
        7) Appropriate compatible cross-matched blood without atypical antibodies in the patient should be used.";
        break;

    case 'FFP':
    case 'FP':
    case 'CRYO':
        $instructions = "1) Store at 30–40 degrees centigrade. 
        2) Check labels and forms before use. Mix gently before use. 
        3) Use a fresh sterile transfusion set with filter. Do not transfuse if the seal is broken. 
        4) Do not use if there is any visible evidence of deterioration, haemolysis, clotting, or discoloration. 
        5) Do not add medicine to the blood or blood product. 
        6) Once the blood bag is punctured, use immediately. 
        7) Appropriate compatible cross-matched blood without atypical antibodies in the patient should be used.";
        break;

    case 'PC':
    case 'RDP':
    case 'SDP':
    case 'LEU SDP':
        $instructions = "1) Store at 22–24 degrees centigrade. 
        2) Check labels and forms before use. Mix gently before use. 
        3) Use a fresh sterile transfusion set with filter. Do not transfuse if the seal is broken. 
        4) Do not use if there is any visible evidence of deterioration, haemolysis, clotting, or discoloration. 
        5) Do not add medicine to the blood or blood product. 
        6) Once the blood bag is punctured, use immediately. 
        7) Appropriate compatible cross-matched blood without atypical antibodies in the patient should be used.";
        break;

    case 'PRP':
    case 'PPP':
        $instructions = "1) Store at 2–6 degrees centigrade. 
        2) Check labels and forms before use. Mix gently before use. 
        3) Use a fresh sterile transfusion set with filter. Do not transfuse if the seal is broken. 
        4) Do not use if there is any visible evidence of deterioration, haemolysis, clotting, or discoloration. 
        5) Do not add medicine to the blood or blood product. 
        6) Once the blood bag is punctured, use immediately. 
        7) Appropriate compatible cross-matched blood without atypical antibodies in the patient should be used.";
        break;
}

@endphp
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

<div class="content">

    <!-- HEADER -->
    <div class="section section1" style="border-bottom:2px solid #000;">
        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
        <p style="font-weight:600; font-size:15px;">{{ $getbloodbank->address }}</p>
        <p>Phone: {{ $getbloodbank->mobile }} | Lic. No : {{ $getbloodbank->licence_no }}</p>

        <h1 style="margin-top:2mm;">
    {{ strtoupper($componentFull) }} 
    {{ in_array($clean, ['FFP', 'FP']) ? 'B.P.' : 'I.P.' }}
</h1>

        <p>{{ $qtyLine }}</p>
    </div>

    <!-- MIDDLE -->
    <div class="section section2">
        <div class="box2" style="border-bottom:2px solid #000;">
            <p>{{ $bgSymbol }}</p>
        </div>

        <div class="right">

            <div class="box3">
                @foreach($testLines as $line)
                <p style="font-weight:650; font-family:'Poppins',sans-serif;">{{ $line }}</p>
                @endforeach

                <p style="font-weight:600; margin-top:10px">Donor Type: {{ ucfirst($donor->donor_type) }}</p>
            </div>

            <div class="box4" style="border-bottom:3px solid #000;">
                <p style="font-weight:600;">Unit No.: {{ $componentData->bagbarcode }}</p>
                <p style="font-weight:600;">Blood Group: {{ $bloodGroupFull }}</p>
                <p style="font-weight:600;">Collection Date: {{ $collectionDate }}</p>
                <p style="font-weight:600;">Expiry Date: {{ $expiryDate }}</p>
            </div>

        </div>
    </div>


    <!-- FOOTER -->
    <div class="section section3">
        <p class="instructions">{{ $instructions }}</p>
    </div>

</div>

</div>
@endforeach
</body>
</html>
