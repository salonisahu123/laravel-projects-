<style>
.table-responsive-print{
    width:100%;
    overflow-x:auto;
}

.table-report{
    width:100%;
    min-width:1200px;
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
    margin-top:25px;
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
        margin:10mm;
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
    <th>Name of Donor</th>
    <th>Contact No.</th>
    <th>Blood Group</th>
    <th>City</th>
    <th>Address</th>
</tr>
</thead>

<tbody>
        @if(isset($data) && count($data) > 0)

@foreach($data as $row)

@php
    $donor_name = trim(
        ($row->prefix ? $row->prefix.' ' : '') .
        $row->first_name.' '.
        ($row->middle_name ?? '').' '.
        ($row->last_name ?? '')
    );
@endphp

<tr>
    <td style="text-align:center;">{{ $loop->iteration }}</td>
    <td style="text-align:center;">{{ $donor_name }}</td>
    <td style="text-align:center;">{{ $row->mobile }}</td>
    <td style="text-align:center;">{{ $bloodGroups[$row->blood_group] ?? $row->blood_group }}</td>
    <td style="text-align:center;">{{ $row->district ?? 'Jhansi' }}</td>
    <td style="text-align:center;">
        {{ $row->address }}
        {{ $row->district }}
        {{ $row->state }}
    </td>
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
