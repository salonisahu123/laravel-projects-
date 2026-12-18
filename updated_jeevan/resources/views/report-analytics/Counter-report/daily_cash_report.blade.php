<style>
.report-print-wrap{
    width:100%;
    max-width:1200px;
    margin:20px auto;
    background:#fff;
    padding:20px;
    font-family:Arial, Helvetica, sans-serif;
    color:#000;
    box-sizing:border-box;
    overflow-x:auto;
}

/* SAME NORMAL TABLE FONT */
.cash-table th,
.cash-table td,
.total-table td,
.detail-table th,
.detail-table td,
.reservation-table th,
.reservation-table td{
    font-size:10.5px;
    line-height:1.25;
    font-weight:400;
    word-break:break-word;
}

.cash-table th,
.detail-table th{
    font-weight:700;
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

.report-title{
    text-align:center;
    padding:8px 0;
}

.report-title h2{
    margin:0;
    font-size:18px;
    font-weight:700;
}

.report-sub{
    margin-top:4px;
    font-size:13px;
    font-weight:600;
}

.cash-layout{
    display:grid;
    grid-template-columns:1fr 320px;
    gap:30px;
    font-size:12px;
}

.cash-line{
    display:grid;
    grid-template-columns:1fr 100px;
    min-height:20px;
    align-items:center;
}

.cash-label{
    font-weight:700;
}

.cash-value{
    text-align:right;
}

.cash-table,
.total-table,
.detail-table{
    width:100%;
    border-collapse:collapse;
}

.cash-table th,
.cash-table td,
.total-table td,
.detail-table th,
.detail-table td{
    border:1px solid #000;
    padding:5px;
    text-align:center;
    vertical-align:middle;
}

.total-table{
    width:430px;
    margin-top:25px;
}

.total-table td{
    padding:6px 8px;
    font-weight:700;
}

.total-table td:first-child{
    width:280px;
    text-align:left;
}

.total-table td:last-child{
    width:150px;
    text-align:right;
}

.report-section{
    margin-top:18px;
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
}

.section-title{
    font-size:13px;
    font-weight:700;
    margin:0 0 4px;
}

.detail-table th{
    background:#fff;
}

.text-left{
    text-align:left !important;
}

.text-right{
    text-align:right !important;
}

.reservation-table{
    table-layout:fixed;
}

.reservation-table th:nth-child(1),
.reservation-table td:nth-child(1){ width:95px; }

.reservation-table th:nth-child(2),
.reservation-table td:nth-child(2){ width:95px; }

.reservation-table th:nth-child(3),
.reservation-table td:nth-child(3){ width:190px; }

.reservation-table th:nth-child(4),
.reservation-table td:nth-child(4){ width:110px; }

.reservation-table th:nth-child(8),
.reservation-table td:nth-child(8){ width:75px; }

.reservation-table th:nth-child(13),
.reservation-table td:nth-child(13){ width:65px; }

.report-top-bar{
    width:1200px;
    max-width:100%;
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
    transition:.3s;
}

.print-btn i{
    font-size:16px;
}

.print-btn:hover{
    background:#0d4679;
}

/* TABLET VIEW */
@media screen and (max-width:991px){
    .report-print-wrap{
        max-width:100%;
        margin:12px auto;
        padding:14px;
    }

    .report-header h1{ font-size:18px; }
    .report-header h3{ font-size:11px; }
    .report-title h2{ font-size:16px; }
    .report-sub{ font-size:12px; }

    .cash-layout{
        grid-template-columns:1fr;
        gap:16px;
    }

    .total-table{
        width:100%;
        margin-top:16px;
    }

    .detail-table,
    .reservation-table{
        min-width:950px;
    }

    .cash-table th,
    .cash-table td,
    .total-table td,
    .detail-table th,
    .detail-table td,
    .reservation-table th,
    .reservation-table td{
        font-size:10px;
        padding:4px;
    }
}

/* MOBILE VIEW */
@media screen and (max-width:575px){
    .report-print-wrap{
        width:100%;
        margin:8px 0;
        padding:10px;
    }

    .report-header h1{ font-size:15px; }
    .report-header h3{ font-size:10px; }
    .report-title h2{ font-size:14px; }
    .report-sub{ font-size:11px; }

    .cash-layout{
        grid-template-columns:1fr;
        gap:12px;
        font-size:11px;
    }

    .total-table{
        width:100%;
        margin-top:12px;
    }

    .detail-table,
    .reservation-table{
        min-width:900px;
    }

    .cash-table th,
    .cash-table td,
    .total-table td,
    .detail-table th,
    .detail-table td,
    .reservation-table th,
    .reservation-table td{
        font-size:9.5px;
        padding:3px;
        line-height:1.2;
    }
}

/* PRINT VIEW - SAME AS YOUR CURRENT PRINT */
@media print{
    @page{
        size:A4 landscape;
        margin:20px !important;
    }

    html,
    body{
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
        overflow:visible !important;
        height:auto !important;
        margin-top:-225px !important;
        margin-left:-125px !important;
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
        width:100% !important;
        max-width:none !important;
        margin:0 !important;
        padding:0 !important;
        box-sizing:border-box !important;
        background:#fff !important;
        box-shadow:none !important;
        border-radius:0 !important;
        overflow:visible !important;
    }

    .report-print-wrap{
        width:100% !important;
        max-width:none !important;
        margin:0 !important;
        padding:0 !important;
        overflow:visible !important;
    }

    .report-header{
        width:100% !important;
        margin:0 !important;
        padding:9px 12px !important;
        background:#082b4d !important;
        color:#fff !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .report-header h1{ font-size:25px !important; }
    .report-header h3{ font-size:15px !important; }
    .report-title h2{ font-size:20px !important; }
    .report-sub{ font-size:16px !important; }

    .cash-layout{
        width:100% !important;
        display:grid !important;
        grid-template-columns:1fr 300px !important;
        gap:25px !important;
        font-size:15px !important;
        page-break-inside:avoid !important;
    }

    .cash-table,
    .total-table,
    .detail-table{
        width:100% !important;
        font-size:15px !important;
        border-collapse:collapse !important;
        page-break-inside:auto !important;
    }

    .cash-table th,
    .cash-table td,
    .total-table td,
    .detail-table th,
    .detail-table td{
        font-size:15px !important;
        padding:4px !important;
        border:1px solid #000 !important;
    }

    .total-table{
        width:430px !important;
        margin-top:20px !important;
    }

    .report-section{
        margin-top:20px !important;
        overflow:visible !important;
    }

    .section-title{
        font-size:16px !important;
        margin-top:13px !important;
    }

    .reservation-table{
        table-layout:fixed !important;
    }

    .reservation-table th,
    .reservation-table td{
        font-size:15px !important;
        padding:3px !important;
        line-height:1.2 !important;
        word-break:break-word !important;
    }

    thead{
        display:table-header-group !important;
    }

    tfoot{
        display:table-footer-group !important;
    }

    tr{
        page-break-inside:avoid !important;
        break-inside:avoid !important;
    }

    .report-top-bar,
    .print-btn{
        display:none !important;
    }
}
    @media print {
        .cash-count-input {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            -moz-appearance: textfield;
        }
        .cash-count-input::-webkit-outer-spin-button,
        .cash-count-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    }


    /* Fix overlapping/collapsing columns when there is no data */
    html body table { table-layout: auto !important; }
    html body table th { white-space: normal !important; }
</style>
@php
$user = auth()->user();

/* =====================================================
 | BLOOD BANK HEADER
 ===================================================== */

$bloodBankName = optional($user)->blood_bank_name
    ?? 'SUPER ADMIN';

$address = optional($user)->address
    ?? 'Run By : S.V.J.K.S. Jhansi';

$licenceNo = optional($user)->licence_no
    ?? 'Super Admin';

$mobile = optional($user)->mobile
    ?? '9820083941';

/* =====================================================
 | REPORT DATE
 ===================================================== */

$reportDate = !empty($fromDate)
    ? \Carbon\Carbon::parse($fromDate)
    : now();

/* =====================================================
 | BASIC TOTALS
 ===================================================== */

$totalComponentAmount = $data->sum(function ($row) {
    return (float) ($row->component_amount ?? 0);
});

$totalTestingAmount = $data->sum(function ($row) {
    return (float) ($row->testing_amount ?? 0);
});

$totalDiscount = $data->sum(function ($row) {
    return (float) ($row->discount ?? 0);
});

$totalAmount = $data->sum(function ($row) {
    return (float) ($row->total_amount ?? 0);
});

/* =====================================================
 | PAYMENT MODE TOTALS
 ===================================================== */

$cashReceived = $data
    ->filter(function ($row) {

        return strtolower(
            trim($row->payment_mode ?? '')
        ) === 'cash';

    })
    ->sum(function ($row) {

        return (float) ($row->total_amount ?? 0);

    });

$creditCardAmount = $data
    ->filter(function ($row) {

        return in_array(
            strtolower(trim($row->payment_mode ?? '')),
            [
                'credit card',
                'creditcard',
                'card'
            ]
        );

    })
    ->sum(function ($row) {

        return (float) ($row->total_amount ?? 0);

    });

$debitCardAmount = $data
    ->filter(function ($row) {

        return in_array(
            strtolower(trim($row->payment_mode ?? '')),
            [
                'debit card',
                'debitcard'
            ]
        );

    })
    ->sum(function ($row) {

        return (float) ($row->total_amount ?? 0);

    });

$onlineAmount = $data
    ->filter(function ($row) {

        return in_array(
            strtolower(trim($row->payment_mode ?? '')),
            [
                'online',
                'upi',
                'phonepe',
                'phone pe',
                'gpay',
                'google pay',
                'paytm',
                'net banking'
            ]
        );

    })
    ->sum(function ($row) {
        return (float) ($row->total_amount ?? 0);

    });

/* =====================================================
 | DAILY CASH SUMMARY
 ===================================================== */

$openingBalance = 0;

$reservationAdvanceCharges = $totalAmount;

$serviceCharge = (isset($totalTestingAmount) ? $totalTestingAmount : 0);

$creditReservation = 0;

$creditServiceCharge = 0;

$deletedBillAmount = 0;

$refundAmount = 0;

// Dynamic Bill Refund Details
$billRefundDetails = [];
if (isset($patientRefunds)) {
    $billRefundDetails = $patientRefunds->map(function($refund) {
        $patient = $refund->patient;
        $patientName = trim(
            ($patient->prefix ?? '') . ' ' .
            ($patient->first_name ?? '') . ' ' .
            ($patient->middle_name ?? '') . ' ' .
            ($patient->surname ?? '')
        );
        if(!empty($patient->hospital)) {
            $patientName .= ' / ' . $patient->hospital;
        }

        return [
            'voucher_no' => 'REF-' . $refund->id,
            'date_time'  => \Carbon\Carbon::parse($refund->created_at)->format('d/M/Y h:i A'),
            'patient'    => $patientName,
            'bill'       => 'Refund against Patient ' . ($patient->unique_no ?? ''),
            'paid'       => $refund->refund_amount,
            'disc'       => 0,
            'sp_disc'    => '-',
            'entry_by'   => $refund->user->name ?? 'System',
        ];
    })->toArray();
}
$billRefundAmount = collect($billRefundDetails)->sum('paid');

$expenseDetails = [];
if (isset($expenses)) {
    $expenseDetails = $expenses->map(function($expense) {
        return [
            'voucher_no' => 'EXP-' . $expense->id,
            'date_time'  => \Carbon\Carbon::parse($expense->expense_date)->format('d/M/Y'),
            'patient'    => '-',
            'bill'       => 'Expense: ' . $expense->expense_name,
            'paid'       => $expense->amount,
            'disc'       => 0,
            'sp_disc'    => '-',
            'entry_by'   => $expense->user_name ?? 'System',
        ];
    })->toArray();
}
$expenseAmount = collect($expenseDetails)->sum('paid');

$vidRefundAmount = 0;

$totalBalanceByVoucher = 0;

$debitCardServiceCharge = 0;

$debitCardCharges = (isset($debitCardAmount) ? $debitCardAmount : 0);

$creditCardCharges = (isset($creditCardAmount) ? $creditCardAmount : 0);

$creditCardServiceCharge = 0;

$otherBilling = 0;

$creditPayOtherBilling = 0;

$onlineBillingRecovery = (isset($onlineAmount) ? $onlineAmount : 0);

$cashPayOtherBillingRecovery = 0;

/* =====================================================
 | SAME CASH ROW FORMAT
 ===================================================== */

$cashRows = [
    [
        'Opening Balance',
        $openingBalance
    ],
    [
        '1. Reservation Charges',
        $totalComponentAmount
    ],
    [
        '2. Service Charge',
        $totalTestingAmount
    ],
    [
        '3. Refund Amount',
        $billRefundAmount
    ],
    [
        '4. Expense Voucher Amount',
        $expenseAmount
    ],
    [
        '5. Credit Amount (Service Charge)',
        $creditServiceCharge
    ],
    [
        '6. Credit Amount (Reservation)',
        $creditReservation
    ],
    [
        '7. Debit Card Service Charge',
        $debitCardServiceCharge
    ],
    [
        '8. Debit Card Charges',
        $debitCardCharges
    ],
    [
        '9. Credit Card Charges',
        $creditCardCharges
    ],
    [
        '10. Online Payment',
        $onlineAmount
    ],
    [
        '11. Cash Payment',
        $cashReceived
    ],
];

/* =====================================================
 | CASH DETAILS
 ===================================================== */

$cashDetails = [
    '1 X',
    '2 X',
    '5 X',
    '10 X',
    '20 X',
    '50 X',
    '100 X',
    '200 X',
    '500 X'
];

/* =====================================================
 | EMPTY DATA
 | NO RELATED TABLE/COLUMNS AVAILABLE
 ===================================================== */

$creditDetails = [];

$deletedBillDetails = [];

$recoveryDetails = [];

$vidRefundDetails = [];

$receiptPaymentDetails = [];

/* =====================================================
 | RESERVATION ADVANCE DETAILS
 | DYNAMIC FROM PATIENTS TABLE
 ===================================================== */

$reservationAdvanceDetails = $data
    ->map(function ($patient) {

        $patientName = trim(
            ($patient->prefix ?? '') . ' ' .
            ($patient->first_name ?? '') . ' ' .
            ($patient->middle_name ?? '') . ' ' .
            ($patient->surname ?? '')
        );

        $patientName = preg_replace(
            '/\s+/',
            ' ',
            $patientName
        );

        $patientHospital = trim(
            $patientName .
            (
                !empty($patient->hospital)
                    ? ' / ' . $patient->hospital
                    : ''
            )
        );

        $componentAmount = (float) (
            $patient->component_amount ?? 0
        );

        $testingAmount = (float) (
            $patient->testing_amount ?? 0
        );

        $discount = (float) (
            $patient->discount ?? 0
        );

        $totalAmount = (float) (
            $patient->total_amount ?? 0
        );

        return [

            'invoice_no' => $patient->unique_no
                ?? '-',

            'date_time' => !empty($patient->created_at)
                ? \Carbon\Carbon::parse(
                    $patient->created_at
                )->format('d/M/Y h:i A')
                : '-',

            'req_type' => $patient->request_type
                ?? '-',

            'patient' => $patientHospital
                ?: '-',

            /*
             | fetch component names from patient_components
             */
            'product' => \Illuminate\Support\Facades\DB::table('patient_components')
                ->where('patient_id', $patient->id)
                ->pluck('component')
                ->implode(', ') ?: '-',

            'sp_disc' => $discount,

            'sp_by' => '',

            'p_type' => $patient->payment_mode
                ?? '-',

            'cm_payable' => $componentAmount,

            'cm_paid' => $componentAmount,

            'svc' => $testingAmount,

            'total' => $totalAmount,

            /*
             | patients table only has user_id.
             | Without loading User relation,
             | show user id.
             */

            'entry_by' => $patient->entry_by_name
    ?? '-',
        ];

    })
    ->values()
    ->toArray();

/* =====================================================
 | FINAL TOTAL / CLOSING BALANCE
 ===================================================== */

$reportTotal = $cashReceived - $billRefundAmount - $expenseAmount;

$closingBalance = $cashReceived - $billRefundAmount - $expenseAmount;
@endphp
<div class="report-top-bar no-print">
    <button type="button" class="print-btn" onclick="window.print()">
        <i class="fa fa-print"></i> Print Report
    </button>
</div>

<div id="printArea" class="report-print-wrap">
    <table style="width: 100%; border: none; margin: 0; padding: 0;">
        <thead class="print-header" style="border: none;">
            <tr>
                <td style="border: none; padding: 0;">
                    <div class="report-header">
                        <h1>{{ $bloodBankName }}</h1>
                        <h3>{{ $address }}</h3>
                        <h3>License No. - {{ $licenceNo }}</h3>
                        <h3>{{ $mobile }}</h3>
                    </div>

                    <div class="report-title">
                        <h2>Daily Cash Report</h2>
                        <div class="report-sub">
                            {{ $reportDate->format('d/M/Y') }}
                            <br><small>(Time Window: 12:00 AM to 11:59 PM)</small>
                        </div>
                    </div>
                </td>
            </tr>
        </thead>
        <tbody style="border: none;">
            <tr>
                <td style="border: none; padding: 0;">

    <div class="cash-layout">
        <div>
        @foreach($cashRows as $row)
    <div class="cash-line">
        <div class="cash-label">{{ $row[0] }} :</div>

        <div class="cash-value">
            {{ number_format((float) $row[1], 2) }}
        </div>
    </div>
@endforeach

        <table style="width: 100%; margin-top: 10px; border-collapse: collapse; border: 1px solid #000;">
            <tbody>
                <tr>
                    <td style="font-weight: bold; text-align: left; border: 1px solid #000; padding: 4px;">Total</td>
                    <td style="font-weight: bold; text-align: right; border: 1px solid #000; padding: 4px;">{{ number_format($reportTotal, 2) }}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; text-align: left; border: 1px solid #000; padding: 4px;">Closing Balance</td>
                    <td style="font-weight: bold; text-align: right; border: 1px solid #000; padding: 4px;">{{ number_format($closingBalance, 2) }}</td>
                </tr>
            </tbody>
        </table>

        </div>

        <div>
            <table class="cash-table">
                <thead>
                    <tr>
                        <th colspan="4">Cash Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cashDetails as $detail)
                        @php
                            $denomStr = trim(str_replace('X', '', $detail));
                            $denom = (int) $denomStr;
                        @endphp
                        <tr>
                            <td width="40" style="text-align: right; padding-right: 5px;">{{ $detail }}</td>
                            <td width="60">
                                <input type="number" class="cash-count-input" data-denom="{{ $denom }}" min="0" style="width: 100%; text-align: center; height: 24px; font-size: 12px; border: 1px solid #ccc; outline: none;">
                            </td>
                            <td width="20" style="text-align: center;">=</td>
                            <td width="70" style="text-align: right; padding-right: 5px;"><span class="cash-row-total"></span></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align: right; padding-right: 5px;">Total =</th>
                        <th style="text-align: right; padding-right: 5px;"><span id="cash-grand-total">0.00</span></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>


    <div style="page-break-before: always; break-before: page;"></div>

<div class="report-section">
    <div class="section-title">1. Reservation & Service Charges Details :</div>

    <table class="detail-table reservation-table">
        <thead>
            <tr>
                <th>Invoice No.<br>Date Time</th>
                <th style="white-space:nowrap;">Request Type</th>
                <th>Patient Name/Hospital Name</th>
                <th>Product Details</th>
                <th>Discount</th>
                <th>Discount<br>By</th>
                <th>P. Type</th>
                <th>CM<br>Payable</th>
                <th>CM<br>Paid</th>
                <th>SVC</th>
                <th>Total<br>Amount</th>
                <th>Entry<br>By</th>
            </tr>
        </thead>

        <tbody>
            @foreach($reservationAdvanceDetails as $row)
                <tr>
                    <td>
                        {{ $row['invoice_no'] }}<br>
                        {{ $row['date_time'] }}
                    </td>
                    <td>{{ $row['req_type'] }}</td>
                    <td class="text-left">{{ $row['patient'] }}</td>
                    <td>{{ $row['product'] }}</td>
                    <td>{{ $row['sp_disc'] }}</td>
                    <td>{{ $row['sp_by'] }}</td>
                    <td>{{ $row['p_type'] }}</td>
                    <td>{{ $row['cm_payable'] }}</td>
                    <td>{{ $row['cm_paid'] }}</td>
                    <td>{{ $row['svc'] }}</td>
                    <td>{{ $row['total'] }}</td>
                    <td>{{ $row['entry_by'] }}</td>
                </tr>
            @endforeach

            <tr>
                <td colspan="4" class="text-left">
                    No. of Invoices : {{ count($reservationAdvanceDetails) }}
                </td>
                <td>{{ collect($reservationAdvanceDetails)->sum('sp_disc') }}</td>
                <td colspan="2"></td>
                <td>{{ collect($reservationAdvanceDetails)->sum('cm_payable') }}</td>
                <td>{{ collect($reservationAdvanceDetails)->sum('cm_paid') }}</td>
                <td>{{ collect($reservationAdvanceDetails)->sum('svc') }}</td>
                <td>{{ collect($reservationAdvanceDetails)->sum('total') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="report-section">
    <div class="section-title">2. Bill Refund Details :</div>
    <table class="detail-table">
        <thead>
            <tr>
                <th>Vch. No.</th>
                <th>Vch. Date Time</th>
                <th>Patient Name/Hospital Name</th>
                <th>Bill Details</th>
                <th>Paid Amt</th>
                <th>Tot Disc</th>
                <th>Discount By</th>
                <th>Entry By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($billRefundDetails as $row)
                <tr>
                    <td>{{ $row['voucher_no'] }}</td>
                    <td>{{ $row['date_time'] }}</td>
                    <td>{{ $row['patient'] }}</td>
                    <td>{{ $row['bill'] }}</td>
                    <td>{{ $row['paid'] }}</td>
                    <td>{{ $row['disc'] }}</td>
                    <td>{{ $row['sp_disc'] }}</td>
                    <td>{{ $row['entry_by'] }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-left">No. of Voucher : {{ count($billRefundDetails) }}</td>
                <td>{{ collect($billRefundDetails)->sum('paid') }}</td>
                <td>{{ collect($billRefundDetails)->sum('disc') }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="report-section">
    <div class="section-title">3. Expense Voucher Details</div>
    <table class="detail-table">
        <thead>
            <tr>
                <th>Vch. No.</th>
                <th>Vch. Date</th>
                <th>Description</th>
                <th>Expense Amount</th>
                <th>Entry By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenseDetails as $row)
                <tr>
                    <td>{{ $row['voucher_no'] }}</td>
                    <td>{{ $row['date_time'] }}</td>
                    <td class="text-left">{{ $row['bill'] }}</td>
                    <td>{{ $row['paid'] }}</td>
                    <td>{{ $row['entry_by'] }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-left">No. of Voucher : {{ count($expenseDetails) }}</td>
                <td>{{ collect($expenseDetails)->sum('paid') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>
    
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.cash-count-input');
    const grandTotalSpan = document.getElementById('cash-grand-total');

    function calculateCash() {
        let grandTotal = 0;
        inputs.forEach(input => {
            const denom = parseInt(input.getAttribute('data-denom')) || 0;
            const count = parseInt(input.value) || 0;
            const rowTotal = denom * count;
            
            const rowTotalSpan = input.closest('tr').querySelector('.cash-row-total');
            if(rowTotalSpan) {
                rowTotalSpan.textContent = rowTotal > 0 ? rowTotal.toFixed(2) : '';
            }
            
            grandTotal += rowTotal;
        });
        
        if(grandTotalSpan) {
            grandTotalSpan.textContent = grandTotal.toFixed(2);
        }
    }

    inputs.forEach(input => {
        input.addEventListener('input', calculateCash);
    });
});
</script>
