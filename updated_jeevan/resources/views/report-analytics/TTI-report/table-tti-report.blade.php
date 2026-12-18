    <!-- PRINT BUTTON + TABLE -->
<style>
/* GENERAL TABLE OPTIMIZATION */
table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* forces table to fit page */
    font-size: 11px;     /* reduce size */
}

table th, table td {
    padding: 3px 4px;
    word-wrap: break-word;
}

/* FIX HEADER */
table th {
    font-weight: bold;
    white-space: nowrap;   /* prevent wrap in headings */
}

/* ===== FIXED COLUMN WIDTHS ===== */
table th:nth-child(1),  table td:nth-child(1)  { width: 35px;  }   /* SN */
table th:nth-child(2),  table td:nth-child(2)  { width: 90px;  }   /* Test Date & Time */
table th:nth-child(3),  table td:nth-child(3)  { width: 110px; }   /* Unit No */
table th:nth-child(4),  table td:nth-child(4)  { width: 70px;  }   /* HIV Result */
table th:nth-child(5),  table td:nth-child(5)  { width: 60px;  }   /* HIV Method */
table th:nth-child(6),  table td:nth-child(6)  { width: 70px;  }   /* HBsAg Result */
table th:nth-child(7),  table td:nth-child(7)  { width: 60px;  }   /* HBsAg Method */
table th:nth-child(8),  table td:nth-child(8)  { width: 70px;  }   /* HCV Result */
table th:nth-child(9),  table td:nth-child(9)  { width: 60px;  }   /* HCV Method */
table th:nth-child(10), table td:nth-child(10) { width: 70px;  }   /* VDRL Result */
table th:nth-child(11), table td:nth-child(11) { width: 60px;  }   /* VDRL Method */
table th:nth-child(12), table td:nth-child(12) { width: 70px;  }   /* MP Result */
table th:nth-child(13), table td:nth-child(13) { width: 60px;  }   /* MP Method */
table th:nth-child(14), table td:nth-child(14) { width: 80px;  }   /* Tested By */
table th:nth-child(15), table td:nth-child(15) { width: 80px;  }   /* Sign */


/* PRINT VIEW OPTIMIZATION */
@media print {

    @page {
        size: A4 landscape;   /* landscape so table fits */
        margin: 10mm;
    }

    body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    #printArea {
        width: 100%;
        zoom: 80%;   /* shrink slightly more so all columns fit */
    }

    table {
        width: 100%;
        font-size: 9.5px;  /* slightly smaller for print */
    }

    table th, table td {
        padding: 2px 2px;
    }

    .report-header h1,
    .report-title h3 {
        margin: 3px 0;
    }

    .signature-section div {
        margin-top: 10px;
        font-size: 10px;
    }

    /* Hide print button */
    .btn, .btn-dark {
        display: none !important;
    }
}

    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }

    /* ✅ Reactive/Positive result highlight in red */
    .reactive-result {
        color: red !important;
        font-weight: bold !important;
    }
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
        <h1>{{ $getbloodbank->blood_bank_name }}</h1>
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

   <table border="1" width="100%" cellspacing="0" cellpadding="4">

    <thead>
        <tr>
            <th rowspan="2">SN</th>
            <th rowspan="2">Test Date &amp; Time</th>
            <th rowspan="2">Unit No.</th>

            <th colspan="2">HIV I &amp; II</th>
            <th colspan="2">HBsAg</th>
            <th colspan="2">HCV</th>
            <th colspan="2">VDRL</th>
            <th colspan="2">MP</th>

            <th rowspan="2">Tested By</th>
            <th rowspan="2">Sign of MO/BTO</th>
        </tr>

        <tr>
            <th>Result</th>
            <th>Method</th>

            <th>Result</th>
            <th>Method</th>

            <th>Result</th>
            <th>Method</th>

            <th>Result</th>
            <th>Method</th>

            <th>Result</th>
            <th>Method</th>
        </tr>
    </thead>

    <tbody>
        @if(isset($data) && count($data) > 0)

        @foreach($data as $row)

        @php
            $testDate = (!empty($row->ttd_validation_date)
                ? \Carbon\Carbon::parse($row->ttd_validation_date)->format('d/M/Y')
                : '-')
                . (!empty($row->ttd_validation_time)
                    ? '<br><small class="text-muted">' . \Carbon\Carbon::parse($row->ttd_validation_time)->format('h:i A') . '</small>'
                    : '');

            $donorName = trim($row->first_name.' '.$row->middle_name.' '.$row->last_name);

            /**
             * ✅ REACTIVE PRIORITY HELPER
             * Controller sends two columns per test type:
             *   _reactive_result  → only Reactive/Positive entries  (or NULL)
             *   _nonreactive_result → only Non-Reactive/Negative entries (or NULL)
             *
             * We prefer the reactive one; fall back to non-reactive.
             * This ensures a Reactive result is NEVER hidden by Non-Reactive.
             */
            $getResult = function($reactiveVal, $nonReactiveVal) {
                if (!empty(trim($reactiveVal ?? ''))) return trim($reactiveVal);
                if (!empty(trim($nonReactiveVal ?? ''))) return trim($nonReactiveVal);
                return '-';
            };

            $isReactiveVal = fn($v) => in_array(strtolower(trim($v ?? '')), ['reactive', 'positive']);

            $hivResult   = $getResult($row->hiv_reactive_result   ?? null, $row->hiv_nonreactive_result   ?? null);
            $hbsagResult = $getResult($row->hbsag_reactive_result ?? null, $row->hbsag_nonreactive_result ?? null);
            $hcvResult   = $getResult($row->hcv_reactive_result   ?? null, $row->hcv_nonreactive_result   ?? null);
            $vdrlResult  = $getResult($row->vdrl_reactive_result  ?? null, $row->vdrl_nonreactive_result  ?? null);
            $mpResult    = $getResult($row->mp_reactive_result    ?? null, $row->mp_nonreactive_result    ?? null);
        @endphp

        <tr>
            <td style="text-align:center;">{{ $loop->iteration }}</td>
            <td style="text-align:center;">{!! $testDate !!}</td>
            <td style="text-align:center;">{{ $row->unique_number }}</td>

            <!-- HIV — Reactive shown in red bold -->
            <td style="text-align:center;" class="{{ $isReactiveVal($hivResult) ? 'reactive-result' : '' }}">{{ $hivResult }}</td>
            <td style="text-align:center;">{{ $row->hiv_method ?? '-' }}</td>

            <!-- HBsAg -->
            <td style="text-align:center;" class="{{ $isReactiveVal($hbsagResult) ? 'reactive-result' : '' }}">{{ $hbsagResult }}</td>
            <td style="text-align:center;">{{ $row->hbsag_method ?? '-' }}</td>

            <!-- HCV -->
            <td style="text-align:center;" class="{{ $isReactiveVal($hcvResult) ? 'reactive-result' : '' }}">{{ $hcvResult }}</td>
            <td style="text-align:center;">{{ $row->hcv_method ?? '-' }}</td>

            <!-- VDRL -->
            <td style="text-align:center;" class="{{ $isReactiveVal($vdrlResult) ? 'reactive-result' : '' }}">{{ $vdrlResult }}</td>
            <td style="text-align:center;">{{ $row->vdrl_method ?? '-' }}</td>

            <!-- MP -->
            <td style="text-align:center;" class="{{ $isReactiveVal($mpResult) ? 'reactive-result' : '' }}">{{ $mpResult }}</td>
            <td style="text-align:center;">{{ $row->mp_method ?? '-' }}</td>

            <!-- Tested By -->
            <td style="text-align:center;">{{ $row->tested_by_name ?? '-' }}</td>

            <!-- Sign -->
            <td></td>
        </tr>

        @endforeach

        @else
        <tr><td colspan="15" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
</tbody>

</table>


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
