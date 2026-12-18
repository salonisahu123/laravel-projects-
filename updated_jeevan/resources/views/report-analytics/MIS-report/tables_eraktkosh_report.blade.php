<style>
.report-page-scroll{
    width:100%;
    overflow-x:auto;
    background:#fff;
}

.report-print-wrap{
    width:1120px;
    max-width:none;
    margin:20px auto;
    background:#fff;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    color:#000;
    box-sizing:border-box; 
}

.report-header{
    width:100%;
    background:#082b4d;
    color:#fff;
    text-align:center;
    padding:10px 15px;
    box-sizing:border-box;
}

.report-header h1{
    margin:0;
    font-size:22px;
    font-weight:700;
    text-transform:uppercase;
    color:#fff;
}

.report-header h3{
    margin:3px 0 0;
    font-size:12px;
    line-height:1.3;
    font-weight:500;
    color:#fff;
}

.stock-title{
    text-align:center;
    margin:14px 0 10px;
    font-size:15px;
    font-weight:700;
}

.portal-stock-table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
    border:1px solid #000;
}

.portal-stock-table th,
.portal-stock-table td{
    border:1px solid #000;
    padding:7px 4px;
    text-align:center;
    vertical-align:middle;
    font-size:12px;
    line-height:1.35;
    color:#000;
    font-weight:600;
    box-sizing:border-box;
}

.portal-stock-table th:first-child,
.portal-stock-table td:first-child{
    width:155px;
    text-align:left;
    padding-left:8px;
}

.portal-stock-table th:not(:first-child),
.portal-stock-table td:not(:first-child){
    width:96px;
}

.portal-stock-table input{
    width:42px;
    height:27px;
    border:1px solid #bdbdbd;
    background:#f7f7f7;
    text-align:right;
    padding:2px 5px;
    font-size:12px;
    color:#000;
    outline:none;
    box-sizing:border-box;
}

.report-top-bar{
    width:1120px;
    margin:15px auto;
    display:flex;
    justify-content:flex-end;
}

.print-btn{
    display:flex;
    align-items:center;
    gap:8px;
    background:#082b4d;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:6px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
}

.stock-action-row{
    margin-top:18px;
    text-align:center;
}

.stock-action-row button{
    border:1px solid #999;
    background:#f3f3f3;
    padding:6px 18px;
    font-size:13px;
    border-radius:4px;
    cursor:pointer;
}

@media print {

    @page {
        size: A4 landscape;
        margin: 5mm;
    }

    html,
    body {
        width: 100% !important;
        height: auto !important;

        margin: 0 !important;
        padding: 0 !important;

        background: #fff !important;
        overflow: visible !important;

        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }


    /*
    =========================================================
    HIDE COMPLETE ADMIN UI
    =========================================================
    */

    body * {
        visibility: hidden !important;
    }

    #printArea,
    #printArea * {
        visibility: visible !important;
    }


    /*
    =========================================================
    REMOVE ADMIN HEADER / SIDEBAR
    =========================================================
    */

    header,
    nav,
    aside,
    footer,

    .topbar,
    .navbar,
    .navbar-header,
    .navbar-collapse,

    .left-sidebar,
    .sidebar-nav,
    .sidebar,
    .main-sidebar,

    .main-header,
    .page-breadcrumb,
    .content-header,

    .footer,

    .report-top-bar,
    .no-print,
    .print-btn,
    .stock-action-row {
        display: none !important;
    }


    /*
    =========================================================
    REMOVE TEMPLATE DIMENSIONS
    =========================================================
    */

    #main-wrapper,
    .page-wrapper,
    .container-fluid,
    .card,
    .card-body,
    .report-page-scroll,
    .report-print-wrap {

        width: auto !important;
        max-width: none !important;

        height: auto !important;
        min-height: 0 !important;

        margin: 0 !important;
        margin-top: 0 !important;
        margin-left: 0 !important;

        padding: 0 !important;
        padding-top: 0 !important;
        padding-left: 0 !important;

        top: auto !important;
        left: auto !important;

        transform: none !important;

        overflow: visible !important;

        background: #fff !important;
    }


    /*
    =========================================================
    IMPORTANT FIX
    MOVE PRINT AREA TO PRINT PAGE TOP
    =========================================================
    */

    #printArea {

        position: absolute !important;

        top: 0 !important;
        left: 0 !important;

        width: 100% !important;
        max-width: 100% !important;

        height: auto !important;
        min-height: 0 !important;

        margin: 0 !important;
        padding: 0 !important;

        transform: none !important;

        overflow: visible !important;

        background: #fff !important;
    }


    /*
    =========================================================
    REPORT WRAPPER
    =========================================================
    */

    .report-page-scroll {

        display: block !important;

        width: 100% !important;

        margin: 0 !important;
        padding: 0 !important;

        position: static !important;

        overflow: visible !important;
    }


    .report-print-wrap {

        display: block !important;

        width: 100% !important;

        margin: 0 !important;
        padding: 0 !important;

        position: static !important;

        overflow: visible !important;
    }


    /*
    =========================================================
    REPORT HEADER
    =========================================================
    */

    .report-header {

        width: 100% !important;

        margin: 0 !important;
        padding: 6px 10px !important;

        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }


    .report-header h1 {

        margin: 0 !important;

        font-size: 16px !important;

        line-height: 1.1 !important;
    }


    .report-header h3 {

        margin: 1px 0 0 !important;

        font-size: 7px !important;

        line-height: 1.1 !important;
    }


    /*
    =========================================================
    TABLE
    =========================================================
    */

    .portal-stock-table {

        width: 100% !important;

        margin: 0 !important;

        table-layout: fixed !important;

        border-collapse: collapse !important;

        page-break-inside: auto !important;
    }


    /*
    TABLE HEADER REPEAT
    */

    .portal-stock-table thead {

        display: table-header-group !important;
    }


    .portal-stock-table tbody {

        display: table-row-group !important;
    }


    /*
    ROW BREAK
    */

    .portal-stock-table tr {

        page-break-inside: avoid !important;

        break-inside: avoid-page !important;
    }


    /*
    CELLS
    */

    .portal-stock-table th,
    .portal-stock-table td {

        border: 1px solid #000 !important;

        font-size: 7px !important;

        padding: 1px 2px !important;

        line-height: 1 !important;

        height: 15px !important;
    }


    /*
    FIRST COLUMN
    */

    .portal-stock-table th:first-child,
    .portal-stock-table td:first-child {

        width: 145px !important;
    }


    /*
    BLOOD GROUP COLUMNS
    */

    .portal-stock-table th:not(:first-child),
    .portal-stock-table td:not(:first-child) {

        width: auto !important;
    }

}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
@php
$user = auth()->user();

$bloodBankName = optional($user)->blood_bank_name
    ?? 'Parakh Voluntary Blood Bank';

$address = optional($user)->address
    ?? 'Run by Samagra Vikas Jan Kalyan Samiti, Karguvaji Road';

$licenceNo = optional($user)->licence_no
    ?? 'DR BHANU KUMAR GUPTA';

$mobile = optional($user)->mobile ?? '';

$bloodGroups = $stockBloodGroups ?? [
    'O+Ve',
    'O-Ve',
    'A+Ve',
    'A-Ve',
    'B+Ve',
    'B-Ve',
    'AB+Ve',
    'AB-Ve',
    'Oh+Ve',
    'Oh-Ve',
];

$stockRows = $stockRows ?? [];
@endphp

<div class="report-top-bar no-print">
    <button type="button" class="print-btn" onclick="window.print()">
        <i class="fa fa-print"></i> Print Report
    </button>
</div>

<div class="report-page-scroll">
    <div id="printArea" class="report-print-wrap">

        <div class="report-header">
            <h1>{{ $bloodBankName }}</h1>
            <h3>{{ $address }}</h3>
            <h3>License No. - {{ $licenceNo }}</h3>
            @if($mobile)
                <h3>{{ $mobile }}</h3>
            @endif
        </div>

       

        <form method="POST">
            @csrf

            <table class="portal-stock-table">
                <thead>
                    <tr>
                        <th>Blood Type</th>
                        @foreach($bloodGroups as $group)
                            <th>{{ $group }}</th>
                        @endforeach
                    </tr>
                </thead>

         <tbody>

    @php
        $columnTotals = array_fill(
            0,
            count($bloodGroups),
            0
        );
    @endphp

    @foreach($stockRows as $component => $values)

        <tr>

            <td>
                {{ $component }}
            </td>

            @foreach($values as $key => $value)

                @php
                    $columnTotals[$key] += (int) $value;
                @endphp

                <td>
                    {{ $value }}
                </td>

            @endforeach

        </tr>

    @endforeach


    {{-- =====================================================
       | TOTAL ROW
       ===================================================== --}}

    <tr>

        <td>
           Total
        </td>

        @foreach($columnTotals as $total)

            <td>
                {{ $total }}
            </td>

        @endforeach

    </tr>

</tbody>
            </table>
        </form>

    </div>
</div>