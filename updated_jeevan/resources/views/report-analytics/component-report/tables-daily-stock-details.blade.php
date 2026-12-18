@php

use Carbon\Carbon;

$user = Auth::user();

/*
|--------------------------------------------------------------------------
| BLOOD BANK DETAILS
|--------------------------------------------------------------------------
*/

if(strtolower($user->is_admin) === 'staff'){

    $bloodBank = DB::table('users')
        ->whereRaw(
            "REPLACE(LOWER(blood_bank_name),' ','') = ?",
            [str_replace(' ','', strtolower($user->blood_bank_name))]
        )
        ->whereRaw("LOWER(is_admin) = 'blood_bank'")
        ->first();

}else{

    $bloodBank = $user;
}

/*
|--------------------------------------------------------------------------
| GROUP DATA
|--------------------------------------------------------------------------
*/

$groupedData = $data->groupBy('component');

@endphp

<!DOCTYPE html>
<html>
<head>

    <title>Daily Stock Report</title>

<style>

/* =========================================================
| RESET
========================================================= */

*{
    box-sizing:border-box;
}

html,
body{

    margin:0;
    padding:0;

    font-family:Arial,sans-serif;
    background:#f5f5f5;
    color:#000;
}

/* =========================================================
| MAIN CONTAINER
========================================================= */

.report-container{

    background:#fff;

    margin:20px;
    padding:20px;

    border-radius:5px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

/* =========================================================
| TOOLBAR
========================================================= */

.toolbar{

    text-align:right;
    margin-bottom:20px;
}

.print-btn{

    background:#000;
    color:#fff;

    border:none;
    padding:10px 20px;

    cursor:pointer;
    border-radius:4px;

    font-size:14px;
}

/* =========================================================
| HEADER
========================================================= */

.report-header{

    text-align:center;
    margin-bottom:20px;
}

.report-header h2{

    margin:0;
    font-size:28px;
}

.report-header h3{

    margin:6px 0;
    font-size:20px;
}

.report-header h4{

    margin:3px 0;
    font-size:14px;
    font-weight:normal;
}

/* =========================================================
| COMPONENT SECTION
========================================================= */

.component-section{

    margin-bottom:25px;
}

.component-header{

    display:flex;
    justify-content:space-between;

    border-top:2px solid #000;
    border-bottom:2px solid #000;

    padding:8px 0;
    margin-bottom:10px;

    font-weight:bold;
    font-size:14px;
}

/* =========================================================
| BLOOD GROUP TITLE
========================================================= */

.blood-group-title{

    margin:10px 0 5px;

    font-size:13px;
    font-weight:bold;
}

/* =========================================================
| TABLE
========================================================= */

.table-responsive-print{

    width:100%;
    overflow-x:auto;
}

.report-table{

    width:100%;
    border-collapse:collapse;
    margin-bottom:15px;
}

.report-table th,
.report-table td{

    border:1px solid #000;

    padding:6px;
    text-align:center;

    font-size:13px;

    word-break:break-word;
}

.report-table th{

    background:#efefef;
    font-weight:bold;
}

/* =========================================================
| PRINT CSS
========================================================= */

@media print{

    @page{

        size:A4 portrait;
        margin:8mm;
    }

    html,
    body{

        margin:0 !important;
        padding:0 !important;

        background:#fff !important;

        overflow:visible !important;

        -webkit-print-color-adjust:exact;
        print-color-adjust:exact;
    }

    /* =========================================================
    | HIDE EVERYTHING
    ========================================================= */

    body *{

        visibility:hidden;
    }

    /* =========================================================
    | SHOW ONLY PRINT AREA
    ========================================================= */

    #printArea,
    #printArea *{

        visibility:visible;
    }

    #printArea{

        position:absolute;
        left:0;
        top:0;

        width:100%;

        margin:0;
        padding:0;
    }

    /* =========================================================
    | HIDE UI
    ========================================================= */

    .toolbar,
    .print-btn,
    .sidebar,
    .main-sidebar,
    .main-header,
    .main-footer,
    .navbar,
    .content-header,
    nav,
    aside,
    footer,
    .btn{

        display:none !important;
    }

    /* =========================================================
    | REMOVE BOOTSTRAP SPACE
    ========================================================= */

    .container,
    .container-fluid,
    .row,
    .col,
    .col-12,
    .card,
    .card-body,
    .wrapper,
    .content-wrapper,
    .content{

        margin:0 !important;
        padding:0 !important;

        width:100% !important;
        max-width:100% !important;

        border:none !important;
        box-shadow:none !important;
    }

    /* =========================================================
    | REPORT CONTAINER
    ========================================================= */

    .report-container{

        margin:0 !important;
        padding:0 !important;

        border:none !important;
        border-radius:0 !important;
        box-shadow:none !important;
    }

    /* =========================================================
    | HEADER
    ========================================================= */

    .report-header{

        margin-bottom:10px;
    }

    .report-header h2{

        font-size:20px;
    }

    .report-header h3{

        font-size:16px;
    }

    .report-header h4{

        font-size:11px;
    }

    /* =========================================================
    | COMPONENT
    ========================================================= */

    .component-section{

        margin-bottom:15px;

        page-break-inside:auto;
        break-inside:auto;
    }

    .component-header{

        font-size:12px;
        padding:5px 0;
    }

    .blood-group-title{

        font-size:11px;
    }

    /* =========================================================
    | TABLE
    ========================================================= */

    .table-responsive-print{

        overflow:visible !important;
    }

    .report-table{

        width:100%;
    }

    .report-table thead{

        display:table-header-group;
    }

    .report-table tr{

        page-break-inside:avoid;
    }

    .report-table th,
    .report-table td{

        border:1px solid #000 !important;

        padding:4px;
        font-size:10px;
    }

    .report-table th{

        background:#efefef !important;
    }

}

.report-header h2,
.report-header h3,
.report-header h4,
.report-header p,
.report-header span{

    color:#fff !important;
}



    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

</head>

<body>

<div class="report-container">

    {{-- =========================================================
    | TOOLBAR
    ========================================================= --}}
    <div class="toolbar">

        <button
            onclick="printReport()"
            class="print-btn"
        >
            Print Report
        </button>

    </div>

    {{-- =========================================================
    | PRINT AREA
    ========================================================= --}}
    <div id="printArea">

        {{-- =========================================================
        | HEADER
        ========================================================= --}}
        <div class="report-header">

            <h2>
                {{ $bloodBank->blood_bank_name }}
            </h2>

            <h4>
                {{ $bloodBank->address }}
            </h4>

            <h4>
                {{ $bloodBank->mobile }}
            </h4>

            <h3>
                {{ $reportName }}
            </h3>

            @if(!empty($fromDate) && !empty($toDate))

                <h4>

                    From :
                    {{ Carbon::parse($fromDate)->format('d/M/Y') }}

                    &nbsp;&nbsp;

                    To :
                    {{ Carbon::parse($toDate)->format('d/M/Y') }}

                </h4>

            @endif

        </div>

        {{-- =========================================================
        | COMPONENT LOOP
        ========================================================= --}}
        @if($groupedData->isEmpty())
            <div class="table-responsive-print">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th width="40%">Unit ID</th>
                            <th width="30%">Collection Date</th>
                            <th width="30%">Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" style="text-align:center; font-weight:bold;">No data available for the selected dates.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
        @foreach($groupedData as $component => $componentRows)

            <div class="component-section">

                {{-- COMPONENT HEADER --}}
                <div class="component-header">

                    <div>

                        COMPONENT :
                        {{ $component }}

                    </div>

                    <div>

                        TOTAL :
                        {{ $componentRows->count() }}

                    </div>

                </div>

                {{-- =========================================================
                | BLOOD GROUP LOOP
                ========================================================= --}}
                @foreach($componentRows->groupBy('blood_group') as $bloodGroup => $rows)

                    {{-- BLOOD GROUP TITLE --}}
                    <div class="blood-group-title">

                        {{ $bloodGroup }}
                        ({{ $rows->count() }})

                    </div>

                    {{-- TABLE --}}
                    <div class="table-responsive-print">

                        <table class="report-table">

                            <thead>

                                <tr>

                                    <th width="40%">
                                        Unit ID
                                    </th>

                                    <th width="30%">
                                        Collection Date
                                    </th>

                                    <th width="30%">
                                        Expiry Date
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($rows as $row)

                                    <tr>

                                        <td>
                                            {{ $row->unit_id }}
                                        </td>

                                        <td>
                                            {{ Carbon::parse($row->collection_date)->format('d/M/Y') }}
                                        </td>

                                        <td>
                                            {{ Carbon::parse($row->expired_date)->format('d/M/Y') }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endforeach

            </div>

        @endforeach
        @endif

    </div>

</div>

{{-- =========================================================
| PRINT SCRIPT
========================================================= --}}
<script>

function printReport(){

    window.print();
}

</script>

</body>
</html>
