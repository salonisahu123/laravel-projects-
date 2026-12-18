<style>
/**/
.bloodbank-title{
    background:#072643;
    padding:35px 20px 30px;
    text-align:center;
    color:#fff;

}


  h1{
    font-size: 28px;
    font-weight: 700;
    margin: 0;
    letter-spacing: 1px;
    color: #fff;
}

.h3, h3 {
    font-size: 1.25rem;
    font-weight: 600;
}
/**/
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
        width: fit-content !important;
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

                    <!-- HEADER -->
                    <div class="bloodbank-title">
                 <h1 >
                    {{ $getbloodbank->blood_bank_name }}
                 </h1>
                 <h3 style="color:white">Jhansi, Uttar Pradesh 284128</h3>
               <h3 style="color:white">License No. - Super Admin</h3>
               <h3 style="color:white">9620083941</h3>
                 </div>

                    <h3 style="color:white">{{$getbloodbank->address}}</h3>
                    <h3 style="color:white">License. No.: {{ $getbloodbank->licence_no ?? '' }}</h3>
                    <h3 style="color:white">{{$getbloodbank->mobile}}</h3>

                    <h4 style="text-align:center; margin-top:-8px;">
                        Total Bags Collected From : {{ $fromDate }} To : {{ $toDate }},
                        Bag Type : {{ str_replace('_',' ', request()->bag_type) }}
                    </h4>

                    <div class="table-responsive-print">

                        <!-- ========================================================= -->
                        <!-- TABLE 1 → VOLUNTARY DONORS ONLY -->
                        <!-- ========================================================= -->
                        @if(empty($donorTypeTables))
                        <br><br>
                        <table class="table-report" border="1">
                            <thead>
                                <tr>
                                    <th colspan="4"> – {{ str_replace('_',' ', request()->bag_type) }}</th>
                                </tr>
                                <tr>
                                    <th>Date</th>
                                    <th>Female</th>
                                    <th>Male</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="4" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
                            </tbody>
                        </table>
                        @else
                        @foreach($donorTypeTables as $type => $rows)

<br><br>

<table class="table-report" border="1">
    <thead>
        <tr>
            <th colspan="4">{{ $type }} – {{ str_replace('_',' ', request()->bag_type) }}</th>
        </tr>

        <tr>
            <th>Date</th>
            <th>Female</th>
            <th>Male</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>

        @php $f=0; $m=0; $t=0; @endphp

        @foreach($rows as $date => $row)
        <tr>
            <td>{{ $date }}</td>
            <td>{{ $row['female'] }}</td>
            <td>{{ $row['male'] }}</td>
            <td>{{ $row['total'] }}</td>
        </tr>

        @php
            $f += $row['female'];
            $m += $row['male'];
            $t += $row['total'];
        @endphp
        @endforeach

        <tr style="font-weight:bold;">
            <td>Total</td>
            <td>{{ $f }}</td>
            <td>{{ $m }}</td>
            <td>{{ $t }}</td>
        </tr>

    </tbody>
</table>

@endforeach
@endif


                    </div> <!-- table-responsive-print -->

                </div><!-- printArea -->

            </div>
        </div>
    </div>
</div>


<script>
function printReport() {
    let printContent = document.getElementById("printArea").innerHTML;
    let originalContent = document.body.innerHTML;

    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = originalContent;

    location.reload();
}
</script>
