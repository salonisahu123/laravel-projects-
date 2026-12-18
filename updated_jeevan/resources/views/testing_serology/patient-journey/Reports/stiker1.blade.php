<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report</title>

<style>
/* === BASE === */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Roboto", sans-serif;
}

body {
  background: #fff;
}

/* === PRINT SETTINGS === */
@page {
  size: 100mm 100mm;
  margin: 0;
}

@media print {
  html, body {
    margin: 0;
    padding: 0;
    background: #fff;
    width: 100%;
    height: 100%;
    overflow: hidden;
  }
  

  .container {
    width: 100%;
    height: 98vh;
    max-height: 98vh;
    margin: 0;
    padding: 1mm;
    page-break-after: always;
    page-break-inside: avoid !important;
    box-sizing: border-box;
    box-shadow: none;
    overflow: hidden;
  }
  
  .container:last-of-type {
    page-break-after: auto;
  }

  .main-box {
    page-break-inside: avoid !important;
    margin-bottom: 0;
    height: 100%;
    max-height: 100%;
    box-sizing: border-box;
    overflow: hidden;
  }

  .container *:not(h1) {
    font-size: 13px !important;
    line-height: 1.15;
  }

  .section1 h1 {
    font-size: 18px !important;
  }
}


/* === SCREEN PREVIEW === */
.container {
  width: 100mm;
  height: 100mm;
  margin: 10px auto;
  padding: 5px;
  background: #fff;
  box-shadow: 0 0 4px rgba(0,0,0,0.2);
  box-sizing: border-box;
}

/* === MAIN BOX === */
.main-box {
  border: 1px solid #000;
  height: 100%;
  display: flex;
  flex-direction: column;
}

/* Each section inside the main box */
.section {
  border-bottom: 1px solid #000;
  padding: 4px;
}

.section:last-child {
  border-bottom: none;
}

.section1 {
  min-height: 25px;
  border-bottom: 1px solid #000;
  padding: 2px;
  display: flex;
  justify-content: center;
  align-items: center;
}
.section1 h1 {
  font-size: 16px;
  text-align: center;
  margin: 0;
}

.section2 {
  flex: 1;
  border-bottom: 1px solid #000;
  padding: 2px 4px;
  display: flex;
  flex-direction: column;
  justify-content: center; /* vertically center text within 40px */
}

.section2 p {
  font-size: 12px;
  margin: 1px 0;
  line-height: 1.1;
}

/* Product + Issue details grid */
.section3 {
  flex: 1;
  display: flex;
  justify-content: space-between;
  gap: 5px;
}

.section3 ul {
  list-style: none;
  margin: 0;
  padding: 0;
  font-size: 12px;
}

.section4 {
  min-height: 54px;
  border-top: 1px solid #000;
  display: flex;
  align-items: center;
  justify-content: center;

  text-align: center;
  padding: 6px 8px;
  box-sizing: border-box;

  overflow: hidden;       /* ❌ no scroll */
}

.section4 .footer-inner{
  width:100%;
}

/* TITLE */
.section4 h1 {
  font-size: 14px;
  margin: 0;
  line-height: 1.2;
  font-weight: 600;
  word-break: break-word;
  margin-top:8px;
}

/* SUB TEXT */
.section4 p {
  font-size: 12px;
  margin: 0;
  line-height: 1.25;
  word-break: break-word;
  white-space: normal;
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


<body onload="window.print()">
@foreach ($subComponents as $sub)
<div class="container">
@php
  $pj = $sub->patientJourney;
$issuedBy = optional($sub->issuedByUser)->name ?? 'N/A';
$crossValidatedBy = optional($sub->crossMatchValidateBy)->name ?? 'N/A';
$crossMatchBy = optional($sub->crossMatchTestBy)->name ?? 'N/A';
@endphp

@php
$finalBloodGroup = $pj->blood_group;

if (
    $pj->patient->request_type == 'NEONATE' &&
    $pj->mother_blood_group &&
    $pj->blood_group &&
    isset($neonateCompatibility[$pj->mother_blood_group][$pj->blood_group])
) {
    $finalBloodGroup = $neonateCompatibility[$pj->mother_blood_group][$pj->blood_group];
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

$patientBloodGroup = $patientJourney->blood_group;
?>
  <div class="main-box">

    <!-- 1️⃣ Header -->
    <div class="section section1" style="margin-top:0px;">
      <h1>Issue Label / Cross Matching Report</h1>
    </div>

    <!-- 2️⃣ Patient Info -->
    <div class="section section2">
      <p><strong>Patient:</strong> {{ $patientJourney->patient->prefix }} {{ $patientJourney->patient->first_name }} {{ $patientJourney->patient->middle_name }} {{ $patientJourney->patient->surname }}</p>
      <p><strong>Patient’s Blood Group:</strong> {{ $bloodGroups[$patientBloodGroup] ?? $patientBloodGroup }}</p>
      <p><strong>Hosp Dr:</strong> {{ $patientJourney->patient->hospital }}</p>
      <p><strong>Pt Hosp Reg. No.:</strong> ____________ &nbsp;&nbsp; <strong>Wd-Bed No.:</strong> ____________</p>
    </div>

    <!-- 3️⃣ Product & Issue Details -->
    <div class="section section3" style="margin-top:-4px;">
      <ul>
        <li><strong>Product:</strong> {{ $sub->componentData->component ?? 'N/A' }}</li>
        <li><strong>Blood Group:</strong> {{ $bloodGroups[$finalBloodGroup] ?? $finalBloodGroup }}</li>
        <li><strong>Barcode:</strong> {{ $sub->component_name ?? 'N/A' }}</li>
       <li><strong>X-Matching:</strong> {{ $sub->patient_cross_compatibility == 'Yes' ? 'Compatible' : 'Incompatible' }}</li>

    <li><strong>X-Validated by:</strong> {{ $crossValidatedBy }}</li>
      </ul>

      <ul>
       <li><strong>Issue No.:</strong> {{ $patientJourney->report_unique_issue_no ?? 'N/A' }}</li>

<li><strong>Issue Dt:</strong>
{{ $sub->bag_issue_at 
    ? \Carbon\Carbon::parse($sub->bag_issue_at)->format('d M Y') 
    : 'N/A' }}
</li>
        <li><strong>Exp. Dt:</strong> {{ \Carbon\Carbon::parse($sub->componentData->expired_date)->format('d M Y') ?? 'N/A' }}</li>
        <li><strong>Colln. Dt:</strong>{{ \Carbon\Carbon::parse($sub->donor->created_at)->format('d M Y') }}</li>
       <li><strong>Issued By:</strong> {{ $issuedBy }}</li>
      </ul>
    </div>

    <!-- 4️⃣ Footer -->
<div class="section section4">
  <div class="footer-inner">
    <h1>{{ $getbloodbank->blood_bank_name ?? '' }}</h1>
    <p>
      {{ $getbloodbank->address ?? '' }} <br>
      Lic No. : {{ $getbloodbank->licence_no ?? '' }}
    </p>
  </div>
</div>

  </div> <!-- /.main-box -->
</div>
@endforeach
<script>
function fitFooterText() {
    const sections = document.querySelectorAll('.section4');
    sections.forEach(section => {
        const title = section.querySelector('h1');
        const para = section.querySelector('p');

        let hSize = 12;
        let pSize = 10;

        title.style.fontSize = hSize + 'px';
        para.style.fontSize = pSize + 'px';

        while (section.scrollHeight > section.clientHeight && hSize > 7 && pSize > 6) {
            hSize -= 0.3;
            pSize -= 0.3;
            title.style.fontSize = hSize + 'px';
            para.style.fontSize = pSize + 'px';
        }
    });
}

window.addEventListener('load', fitFooterText);
window.addEventListener('resize', fitFooterText);
</script>

</body>
</html>
