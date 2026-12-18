<style>
.table-responsive-print{
    width:100%;
    overflow-x:auto;
}

.table-report{
    width:100%;
    min-width:1400px;
    border-collapse:collapse;
    table-layout:auto;
}

.table-report th,
.table-report td{
    border:1px solid #000;
    padding:4px 5px;
    font-size:12px !important;
    text-align:center;
    vertical-align:middle;
    white-space:normal !important;
    word-break:normal;
    overflow-wrap:break-word;
    line-height:1.25;
    font-weight:400;
}

.table-report th{
    font-weight:700;
    background:#f3f4f6;
}

.signature-section{
    margin-top:50px;
    display:flex;
    justify-content:space-between;
    font-size:11px !important;
}

.signature-section strong{
    font-size:11px !important;
}

@media print{
    @page{
        size:landscape;
        margin:8mm;
    }

    .table-responsive-print{
        overflow:visible !important;
    }

    .table-report{
        width:100% !important;
        min-width:100% !important;
        table-layout:fixed;
    }

    .table-report th,
    .table-report td{
        font-size:11px !important;
        padding:3px !important;
        line-height:1.15 !important;
        word-break:break-word;
        overflow-wrap:break-word;
    }

    .signature-section,
    .signature-section strong{
        font-size:11px !important;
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

<!-- PRINT BUTTON -->
<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-dark" onclick="printReport()">
        <i class="fa fa-print"></i> Print Report
    </button>
</div>

@php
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

$bloodGroups = [
    'A+' => 'A Rh Positive',
    'A-' => 'A Rh Negative',
    'B+' => 'B Rh Positive',
    'B-' => 'B Rh Negative',
    'AB+' => 'AB Rh Positive',
    'AB-' => 'AB Rh Negative',
    'O+' => 'O Rh Positive',
    'O-' => 'O Rh Negative',
];
@endphp


<div id="printArea">

<!-- HEADER -->
<div class="report-header">
    <h1 style="color:#fff;">{{ $getbloodbank->blood_bank_name }}</h1>
    <h3 style="color:#fff;">{{ $getbloodbank->address }}</h3>
    <h3 style="color:#fff;">License No. - {{ $getbloodbank->licence_no }}</h3>
    <h3 style="color:#fff;">{{ $getbloodbank->mobile }}</h3>
</div>

<!-- TITLE -->
<div class="text-center mt-2 mb-2">
    <h3>{{ $reportName }}</h3>
    <div>From - {{ $fromDate }} To - {{ $toDate }}</div>
</div>

<!-- TABLE -->
<div class="table-responsive-print">
<table class="table-report">

<thead>
<tr>
    <th rowspan="2">SN</th>
    <th rowspan="2">Test Date & Time</th>
    <th rowspan="2">Unit No.</th>

    <th colspan="4">Forward Group</th>
    <th rowspan="2">DU Test</th>

    <th colspan="3">Reverse Group</th>

    <th rowspan="2">Blood Group</th>
    <th rowspan="2">Absent</th>
    <th rowspan="2">Sign of Tech Sup/Tech</th>
</tr>

<tr>
    <th>Anti-A</th>
    <th>Anti-B</th>
    <th>Anti-AB</th>
    <th>Anti-D</th>

    <th>A Cells</th>
    <th>B Cells</th>
    <th>O Cells</th>
</tr>
</thead>

<tbody>
        @if(isset($data) && count($data) > 0)

@foreach($data as $row)

@php
$donor = $row->donor;

$dateTime = $row->created_at
    ? \Carbon\Carbon::parse($row->created_at)->format('d/M/Y h:i A')
    : '-';

$doneBy = $row->bloodGroupValidatedBy->name ?? '-';

$bg = $row->blood_group ?? '';
$duTest = 'NA';
if (strpos($bg, '+') !== false) {
    $duTest = 'NA';
} elseif (strpos($bg, '-') !== false) {
    $duTest = '-';
} else {
    $duTest = $row->anti_d2 ?? 'NA';
}

$isPositiveAb = function($val) {
    if (empty($val)) return false;
    $v = strtolower(trim((string)$val));
    return in_array($v, ['1', '2', '3', '4', '1+', '2+', '3+', '4+', '+', 'positive', 'pos', 'present']);
};

$hasAntibody = $isPositiveAb($row->antibody_1 ?? '') ||
               $isPositiveAb($row->antibody_2 ?? '') ||
               $isPositiveAb($row->antibody_3 ?? '');
$absStatus = $hasAntibody ? 'Present' : 'Absent';
@endphp

<tr>
    <td style="text-align:center;">{{ $loop->iteration }}</td>

    <td  style="text-align:center;">{{ $dateTime }}</td>

    <td  style="text-align:center;">{{ $row->donor->unique_number ?? '-' }}</td>

    <!-- FORWARD GROUP -->
    <td  style="text-align:center;">{{ $row->anti_a ?? '-' }}</td>
    <td  style="text-align:center;">{{ $row->anti_b ?? '-' }}</td>
    <td  style="text-align:center;">{{ $row->anti_ab ?? '-' }}</td>
    <td  style="text-align:center;">{{ $row->anti_d1 ?? '-' }}</td>

    <!-- DU TEST -->
    <td  style="text-align:center;">{{ $duTest }}</td>

    <!-- REVERSE GROUP -->
    <td  style="text-align:center;">{{ $row->a_cell ?? '-' }}</td>
    <td  style="text-align:center;">{{ $row->b_cell ?? '-' }}</td>
    <td  style="text-align:center;">{{ $row->o_cell ?? '-' }}</td>

    <!-- FINAL BLOOD GROUP -->
    <td  style="text-align:center;">{{ $bloodGroups[$bg] ?? ($bg ?: '-') }}</td>

    <!-- ABS -->
    <td  style="text-align:center;">{{ $absStatus }}</td>

    <!-- DONE BY -->
    <td  style="text-align:center;">{{ $doneBy }}</td>
</tr>

@endforeach

        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>

</table>
</div>

<!-- SIGN -->
<div style="margin-top:50px; display:flex; justify-content:space-between;">
    <div><strong>Sign. of Tech. Sup. :</strong> ____________________</div>
    <div><strong>Sign. of MO/BTO :</strong> ____________________</div>
</div>

</div>


</div>
</div>
</div>
</div>

<!-- PRINT SCRIPT -->
<script>
function printReport() {
    var printContents = document.getElementById('printArea').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
</script>