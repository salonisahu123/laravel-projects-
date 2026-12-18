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
    table-layout: fixed;
}

/* Make text wrap inside cells */
.table-report th,
.table-report td {
    word-wrap: break-word;
    white-space: normal !important;
    padding: 4px;
    font-size: 12px;
}
.col-sn {
    width: 40px !important; /* you can reduce further */
    text-align: center;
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
        word-break: break-word;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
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

                    <div class="report-header text-center">
                        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
                        <h3 style="color:white">{{ $getbloodbank->address }}</h3>
                         <h3 style="color:white">License No. - {{ $getbloodbank->licence_no }}</h3>
                        <h3 style="color:white">{{ $getbloodbank->mobile }}</h3>
                    </div>

                    <div class="report-title text-center">
                        <h3>{{ $reportName }}</h3>
                        <div class="report-sub">
                            <span>From - {{ $fromDate }}</span>
                            <span>To - {{ $toDate }}</span>
                        </div>
                    </div>

                    <div class="table-responsive-print">
                        <table class="table-report" >
                            <thead>
                                <tr>
                                    <th class="col-sn" >SN</th>
                                    <th>CM Date &amp; Time</th>
                                    <th>Unit No. / Tube No.</th>
                                    <th>Blood Group</th>
                                    <th>Component</th>
                                    <th>Qty. in ml</th>
                                    <th>Patient Name / Sample ID</th>
                                    <th>Age / Sex</th>
                                    <th>Hospital / Doctor</th>
                                    <th>Patient BG</th>
                                    <th>Cross Match</th>
                                    <th>CM Method</th>
                                    <th>Sign of Tech Sup/Tech</th>
                                    <th>Sign of MO/BTO</th>
                                </tr>
                            </thead>

                            <tbody>
        @if(isset($data) && count($data) > 0)

                                @foreach($data as $row)
                                <tr>
                                    <td class="col-sn" style="text-align:center;">{{ $loop->iteration }}</td>

                                    <!-- CM DATE -->
                                    <td style="text-align:center;">{{ $row->cm_datetime }}</td>

                                    <!-- UNIT NO / TUBE NO -->
                                    <td style="text-align:center;">{{ $row->unit_no }}/{{ $row->segment }}</td>

                                    <!-- BAG BLOOD GROUP -->
                                    <td style="text-align:center;">{{ $row->unit_blood_group }}</td>

                                    <!-- COMPONENT -->
                                    <td style="text-align:center;">{{ $row->component }}</td>

                                    <!-- QUANTITY -->
                                     <td style="text-align:center;">{{ intval($row->qty_ml) }} ml</td>


                                    <!-- PATIENT NAME / SAMPLE ID -->
                                    <td style="text-align:center;">{{ $row->patient_name_id }}</td>

                                    <!-- AGE / SEX -->
                                    <td style="text-align:center;">{{ $row->age_sex }}</td>

                                    <!-- HOSPITAL -->
                                    <td style="text-align:center;">{{ $row->hospital_doctor }}</td>

                                    <!-- PATIENT BLOOD GROUP -->
                                    <td style="text-align:center;">
    {{ $bloodGroups[$row->patient_blood_group] ?? $row->patient_blood_group ?? '-' }}
</td>

                                    <!-- COMPATIBILITY -->
                                    <td style="text-align:center;">{{ $row->cross_match_result =
    in_array(
        strtolower($row->patient_cross_compatibility ?? ''),
        ['yes', 'compatible']
    )
        ? 'Compatible'
        : 'Incompatible' }}</td>

                                    <!-- METHOD -->
                                    <td style="text-align:center;">{{ ucwords(str_replace('_', ' ', $row->patient_cross_method ?? $row->cross_method ?? '-')) }}</td>


                                    <!-- DONE BY -->
                                    <td style="text-align:center;">{{ $row->done_by =
    optional(
        \App\Models\User::find($row->cross_match_test_by)
    )->name ?? '-' }}</td>

                                    <!-- MOIC -->
                                    <td></td>
                                </tr>
                                @endforeach
                            
        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>
                        </table>
                    </div>

                    <br>

                    <div class="signature-section" style="display:flex; justify-content:space-between;">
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
