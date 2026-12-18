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
/**/
.table-responsive-print {
    width: 100%;
    overflow-x: auto;
}

.table-report {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.table-report th,
.table-report td {
    padding: 4px;
    font-size: 12px;
    white-space: normal !important;
    word-wrap: break-word;
    text-align: center;
}

@media print {
    @page {
        size: landscape;
        margin: 10mm;
    }
    .table-responsive-print {
        overflow: visible !important;
    }
    .table-report {
        font-size: 11px;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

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

                <!-- PRINT AREA -->
                <div id="printArea">

                    <!-- UNIFIED HEADER -->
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
                        Total Component Prepared From : {{ $fromDate }}
                        To : {{ $toDate }},
                        Component : {{ $componentName ?? '-' }}
                    </h4>

                    <div class="table-responsive-print">

                        <table class="table-report" border="1">
                            <thead>
                                <tr>
                                    <th rowspan="2">Date</th>
                                    <th colspan="1">Component</th>
                                    <th rowspan="2">Total</th>
                                </tr>
                                <tr>
                                    <th>{{ $componentName ?? '-' }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $grandTotal = 0; @endphp

                                @foreach($componentData as $date => $row)
                                <tr>
                                    <td>{{ $date }}</td>
                                    <td>{{ $row['total'] }}</td>
                                    <td>{{ $row['total'] }}</td>
                                </tr>

                                @php $grandTotal += $row['total']; @endphp
                                @endforeach

                                <tr style="font-weight:bold;">
                                    <td>Total</td>
                                    <td>{{ $grandTotal }}</td>
                                    <td>{{ $grandTotal }}</td>
                                </tr>
                            </tbody>
                        </table>

                    </div> <!-- table-responsive-print -->

                </div> <!-- printArea -->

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
