<style>
.report-page-scroll{
    width:100%;
    overflow-x:auto;
    background:#fff;
}

.report-print-wrap{
    width:1120px;
    max-width:1120px;
    margin:20px auto;
    background:#fff;
    padding:0;
    font-family:Arial, Helvetica, sans-serif;
    color:#000;
    box-sizing:border-box;
    overflow:hidden;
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

.report-main-title,
.monthly-format-title{
    width:100%;
    margin:0 !important;
    padding:6px 8px;
    border:1px solid #000;
    background:#d9d9d9;
    text-align:center;
    font-size:15px;
    font-weight:700;
    color:#000;
    box-sizing:border-box;
}

.report-main-title{
    margin-top:14px !important;
}

.stock-section-title{
    width:100%;
    margin-top:14px !important;
    padding:6px 8px;
    border:1px solid #000;
    border-bottom:0;
    background:#eeeeee;
    font-size:13px;
    font-weight:700;
    color:#000;
    box-sizing:border-box;
}

.report-main-title + .stock-section-title{
    margin-top:0 !important;
}

.stock-table,
.monthly-input-table{
    width:100%;
    max-width:100%;
    margin:0;
    border:1px solid #000;
    border-collapse:collapse;
    table-layout:fixed;
    box-sizing:border-box;
}

.stock-table{
    margin-bottom:14px !important;
}

.monthly-format-title{
    margin-top:14px !important;
}

.monthly-input-table{
    margin-top:0 !important;
    margin-bottom:14px !important;
}

.stock-table th,
.stock-table td,
.monthly-input-table th,
.monthly-input-table td{
    border:1px solid #000;
    padding:5px 4px;
    text-align:center;
    vertical-align:middle;
    font-size:12px;
    line-height:1.28;
    color:#000;
    font-weight:600;
    word-break:break-word;
    overflow:hidden;
    box-sizing:border-box;
}

.stock-table th,
.monthly-input-table th{
    background:#eeeeee;
    font-weight:700;
    color:#000;
}

.stock-table th:first-child,
.stock-table td:first-child{
    width:210px;
    text-align:left;
    padding-left:8px;
}

.monthly-input-table .left{
    text-align:left;
    padding-left:6px;
}

.monthly-input-table .section-head{
    background:#d9d9d9;
    font-size:12px;
    font-weight:700;
    text-align:center;
    color:#000;
}

.monthly-input-table .dark-cell{
    background:#6f6f6f;
}

.stock-table input,
.monthly-input-table input{
    width:100%;
    height:22px;
    padding:0;
    border:0;
    outline:none;
    background:transparent;
    text-align:center;
    font-size:13px;
    font-family:Arial, Helvetica, sans-serif;
    font-weight:600;
    color:#000 !important;
    -webkit-text-fill-color:#000 !important;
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
    padding:10px 20px;
    border:none;
    border-radius:6px;
    background:#082b4d;
    color:#fff;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
}

@media print{

    @page{
        size:A4 landscape;
        margin:20px !important;
    }

    html,
    body{
        margin:0 !important;
        padding:0 !important;
        width:auto !important;
        height:auto !important;
        background:#fff !important;
        overflow:visible !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
        margin-top:-222px !important;
        margin-left:-130px !important;
    }

    body *{
        visibility:hidden !important;
    }

    #printArea,
    #printArea *{
        visibility:visible !important;
    }

    #printArea{
        position:static !important;
        display:block !important;
        width:100% !important;
        max-width:100% !important;
        height:auto !important;
        max-height:none !important;
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
        overflow:visible !important;
        color:#000 !important;
        box-sizing:border-box !important;
    }

    .report-page-scroll{
        display:block !important;
        width:100% !important;
        height:auto !important;
        max-height:none !important;
        overflow:visible !important;
        background:#fff !important;
    }

    .report-print-wrap{
        display:block !important;
        width:100% !important;
        max-width:100% !important;
        height:auto !important;
        max-height:none !important;
        margin:0 !important;
        padding:0 !important;
        overflow:visible !important;
        color:#000 !important;
        box-sizing:border-box !important;
    }

    .report-top-bar,
    .no-print,
    .print-btn,
    nav,
    aside,
    footer,
    .navbar,
    .sidebar,
    .main-header,
    .main-sidebar,
    .content-header,
    .card-header,
    .card-footer{
        display:none !important;
        visibility:hidden !important;
    }

    form{
        display:block !important;
        width:100% !important;
        height:auto !important;
        max-height:none !important;
        overflow:visible !important;
    }

    .report-header{
        width:100% !important;
        padding:4px 8px !important;
        background:#082b4d !important;
        color:#fff !important;
        box-sizing:border-box !important;
        page-break-inside:avoid !important;
        break-inside:avoid !important;
    }

    .report-header h1{
        font-size:15px !important;
        color:#fff !important;
    }

    .report-header h3{
        font-size:9px !important;
        color:#fff !important;
    }

    .report-main-title,
    .monthly-format-title{
        width:100% !important;
        max-width:100% !important;
        margin:0 !important;
        padding:2px !important;
        border:1px solid #000 !important;
        background:#d9d9d9 !important;
        font-size:11px !important;
        color:#000 !important;
        box-sizing:border-box !important;
        page-break-after:avoid !important;
        break-after:avoid !important;
    }

    .report-main-title{
        margin-top:4px !important;
    }

    .stock-section-title{
        width:100% !important;
        max-width:100% !important;
        margin-top:8px !important;
        padding:2px !important;
        border:1px solid #000 !important;
        border-bottom:0 !important;
        background:#eeeeee !important;
        font-size:10px !important;
        color:#000 !important;
        box-sizing:border-box !important;
        page-break-after:avoid !important;
        break-after:avoid !important;
    }

    .report-main-title + .stock-section-title{
        margin-top:0 !important;
    }

    .stock-table,
    .monthly-input-table{
        width:100% !important;
        max-width:100% !important;
        table-layout:fixed !important;
        border-collapse:collapse !important;
        height:auto !important;
        max-height:none !important;
        overflow:visible !important;
        page-break-inside:auto !important;
        break-inside:auto !important;
        box-sizing:border-box !important;
    }

    .stock-table{
        margin:0 0 8px 0 !important;
    }

    .monthly-format-title{
        margin-top:8px !important;
    }

    .monthly-input-table{
        margin:0 0 8px 0 !important;
    }

    thead{
        display:table-header-group !important;
    }

    tbody{
        display:table-row-group !important;
    }

    tr,
    th,
    td{
        page-break-inside:auto !important;
        break-inside:auto !important;
    }

    .stock-table th,
    .stock-table td,
    .monthly-input-table th,
    .monthly-input-table td{
        padding:3px 2px !important;
        border:1px solid #000 !important;
        background:transparent !important;
        font-size:7px !important;
        line-height:1.2 !important;
        font-weight:600 !important;
        color:#000 !important;
        word-break:break-word !important;
        overflow:visible !important;
        height:auto !important;
        max-height:none !important;
        box-sizing:border-box !important;
    }

    .stock-table th,
    .monthly-input-table th{
        background:#eeeeee !important;
        color:#000 !important;
        font-weight:700 !important;
    }

    .monthly-input-table .section-head{
        background:#d9d9d9 !important;
        color:#000 !important;
        font-size:10px !important;
        font-weight:700 !important;
    }

    .monthly-input-table .dark-cell{
        background:#6f6f6f !important;
    }

    .stock-table input,
    .monthly-input-table input,
    input,
    textarea,
    select{
        width:100% !important;
        min-height:15px !important;
        height:auto !important;
        padding:0 !important;
        border:0 !important;
        background:transparent !important;
        box-shadow:none !important;
        font-size:9px !important;
        line-height:1.2 !important;
        font-family:Arial, Helvetica, sans-serif !important;
        font-weight:600 !important;
        color:#000 !important;
        -webkit-text-fill-color:#000 !important;
        box-sizing:border-box !important;
    }

    .stock-table th:first-child,
    .stock-table td:first-child{
        width:125px !important;
        padding-left:3px !important;
    }

    .stock-table th:not(:first-child),
    .stock-table td:not(:first-child){
        width:auto !important;
    }

    .monthly-input-table th,
    .monthly-input-table td{
        width:auto !important;
    }

    .monthly-format-title{
        page-break-before:always !important;
        break-before:page !important;
    }
}


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>

@php
$user = auth()->user();

if (strtolower($user->is_admin) === 'staff') {
    $getbloodbank = \Illuminate\Support\Facades\DB::table('users')
        ->whereRaw(
            "REPLACE(LOWER(blood_bank_name), ' ', '') = ?",
            [str_replace(' ', '', strtolower($user->blood_bank_name))]
        )
        ->whereRaw("LOWER(is_admin) = 'blood_bank'")
        ->first();
} else {
    $getbloodbank = $user;
}

$bloodBankName = $getbloodbank->blood_bank_name ?? 'Parakh Voluntary Blood Bank';
$address = $getbloodbank->address ?? 'Run by Samagra Vikas Jan Kalyan Samiti, Karguvaji Road';
$licenceNo = $getbloodbank->licence_no ?? 'DR BHANU KUMAR GUPTA';
$mobile = $getbloodbank->mobile ?? '';

$heads = [
    'Estimated Requirement for the Month (Number of test)',
    'Balance at the beginning of the Month (Number of test)',
    'Number Received During the Month (Number of test)',
    'Number Used during the Month (Number of test)',
    'Number damaged/Wasted during Month (Number Of Test)',
    'total balance',
    'upar stock',
    'store stock',
];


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

            <div class="report-main-title">Consumptions of Test Kits and Consumables</div>

            <div class="stock-section-title">Stock Positions Test Kits</div>
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>Items*</th>
                        @foreach($heads as $head)
                            <th>{{ $head }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($testKits as $rowIndex => $row)
                        <tr>
                            <td>{{ $row[0] }}</td>
                            @for($i = 1; $i <= 8; $i++)
                                <td><input type="text" name="test_kits[{{ $rowIndex }}][{{ $i }}]" value="{{ $row[$i] }}"></td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="stock-section-title">Stock of Consumables</div>
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>Items*</th>
                        @foreach($heads as $head)
                            <th>{{ $head }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($consumables as $rowIndex => $row)
                        <tr>
                            <td>{{ $row[0] }}</td>
                            @for($i = 1; $i <= 8; $i++)
                                <td><input type="text" name="consumables[{{ $rowIndex }}][{{ $i }}]" value="{{ $row[$i] }}"></td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="monthly-format-title">Monthly Input Formats for Blood Banks</div>

            <table class="monthly-input-table">
                <colgroup>
                    <col style="width:10%">
                    <col style="width:10%">
                    <col style="width:8%">
                    <col style="width:8%">
                    <col style="width:8%">
                    <col style="width:8%">
                    <col style="width:9%">
                    <col style="width:8%">
                    <col style="width:8%">
                    <col style="width:8%">
                    <col style="width:15%">
                </colgroup>
                <tbody>
                    <tr>
                        <td colspan="2" class="left">Name of Blood Bank:</td>
                        <td colspan="5" class="left"><input type="text" value="{{ $bloodBankName }}"></td>
                        <td colspan="4" class="left">name of month (................)</td>
                    </tr>

                    <tr>
                        <th rowspan="2">Type of Blood Donation</th>
                        <th rowspan="2">Type of Blood Donors</th>
                        <th colspan="2">inhouse</th>
                        <th colspan="2">camp donor</th>
                        <th colspan="5">TOTAL</th>
                    </tr>

                    <tr>
                        <th>Male Donors (A)</th>
                        <th>Female Donors (B)</th>
                        <th>Male Donors (C)</th>
                        <th>Female Donors (D)</th>
                        <th>Male</th>
                        <th>%</th>
                        <th>Female</th>
                        <th>%</th>
                        <th>Total</th>
                    </tr>

                    @foreach($donorRows as $row)
                        <tr>
                            @foreach($row as $value)
                                <td><input type="text" value="{{ $value }}"></td>
                            @endforeach
                        </tr>
                    @endforeach

                    @foreach($extraRows as $row)
                        <tr>
                            <td colspan="6" class="left">{{ $row[0] }}</td>
                            <td><input type="text" value="{{ $row[1] }}"></td>
                            <td><input type="text" value="{{ $row[2] }}"></td>
                            <td><input type="text" value="{{ $row[3] }}"></td>
                            <td><input type="text" value="{{ $row[4] }}"></td>
                            <td><input type="text" value="{{ $row[5] }}"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="11" class="section-head">ii. Status of Testing : Transfusion Transmitted Infections of blood units</td>
                    </tr>

                    <tr>
                        <th rowspan="2">Tests Conducted</th>
                        <th colspan="5">Voluntary Units</th>
                        <th colspan="5">Replacement Units</th>
                    </tr>

                    <tr>
                        <th>Number Tested</th>
                        <th>Number Positive</th>
                        <th>Number Referred to ICTC</th>
                        <th>Number Referred to STI Clinic</th>
                        <th>Percent Positive</th>
                        <th>Number Tested</th>
                        <th>Number Positive</th>
                        <th>Number Referred to ICTC</th>
                        <th>Number Referred to STI Clinic</th>
                        <th>Percent Positive</th>
                    </tr>

                    @foreach($testingRows as $row)
                        <tr>
                            @foreach($row as $key => $value)
                                <td class="{{ in_array($key,[3,4,8,9]) ? 'dark-cell' : '' }}">
                                    <input type="text" value="{{ $value }}">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="11" class="section-head">iii. Blood Component Details</td>
                    </tr>

                    <tr>
                        <th colspan="3">Blood Components</th>
                        <th colspan="2">Opening Stock</th>
                        <th colspan="2">Collected/ Prepared</th>
                        <th>unit supplied</th>
                        <th>Unit Discarded</th>
                        <th colspan="2">Balance at the end of reporting month</th>
                    </tr>

                    @foreach($componentRows as $row)
                        <tr>
                            <td colspan="3" class="left">{{ $row[0] }}</td>
                            <td colspan="2"><input type="text" value="{{ $row[1] }}"></td>
                            <td colspan="2"><input type="text" value="{{ $row[2] }}"></td>
                            <td><input type="text" value="{{ $row[3] }}"></td>
                            <td><input type="text" value="{{ $row[4] }}"></td>
                            <td colspan="2"><input type="text" value="{{ $row[5] }}"></td>
                        </tr>
                    @endforeach

                    <tr>
                        <th colspan="3">Cause of Discard</th>
                        <th colspan="5">Number of unit discarded</th>
                        <th colspan="3">%</th>
                    </tr>

                    @foreach($discardRows as $row)
                    <tr>
                        <td colspan="3" class="left">{{ $row[0] }}</td>
                        <td colspan="5"><input type="text" value="{{ $row[1] }}"></td>
                        <td colspan="3"><input type="text" value="{{ $row[2] }}"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </form>
    </div>
</div>