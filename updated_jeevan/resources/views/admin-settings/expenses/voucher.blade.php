<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Expense Voucher - {{ $getBloodBank->blood_bank_name ?? 'Blood Bank' }}</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
.report-print-wrap{
    width:100%;
    max-width:900px;
    margin:20px auto;
    background:#fff;
    padding:20px;
    font-family:Arial, Helvetica, sans-serif;
    color:#000;
    box-sizing:border-box;
}

.report-header{
    width:100%;
    background:#082b4d;
    color:#fff;
    text-align:center;
    padding:15px;
    box-sizing:border-box;
}

.report-header h1{
    margin:0;
    font-size:24px;
    font-weight:700;
    text-transform:uppercase;
    color:#fff;
}

.report-header h3{
    margin:5px 0 0;
    font-size:14px;
    line-height:1.4;
    font-weight:500;
    color:#fff;
}

.report-title{
    text-align:center;
    padding:15px 0;
}

.report-title h2{
    margin:0;
    font-size:20px;
    font-weight:700;
    text-transform:uppercase;
}

.report-sub{
    margin-top:8px;
    font-size:14px;
    font-weight:600;
}

.detail-table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    font-size: 13px;
}

.detail-table th, .detail-table td{
    border:1px solid #000;
    padding:10px;
    text-align:center;
    vertical-align:middle;
}

.detail-table th{
    font-weight:700;
    background:#f0f0f0;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 10px;
    margin-bottom: 20px;
    border: 1px solid #000;
    padding: 15px;
    font-size: 13px;
}

.info-grid div {
    display: flex;
    justify-content: space-between;
}

.info-grid strong {
    width: 40%;
}

.total-section {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

.total-box {
    border: 1.5px solid #111;
    padding: 12px 20px;
    font-size: 15px;
    font-weight: 700;
    background: #f9f9f9;
}

.signature-section {
    margin-top: 60px;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    font-weight: bold;
}

.report-top-bar{
    width:900px;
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

.print-btn:hover{
    background:#0d4679;
}

@media print{
    @page{
        size:A4 portrait;
        margin:20px !important;
    }
    html, body{
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
    }
    body *{
        visibility:hidden !important;
    }
    #printArea, #printArea *{
        visibility:visible !important;
    }
    #printArea{
        position:absolute !important;
        left:0 !important;
        top:0 !important;
        width:100% !important;
        max-width:none !important;
        margin:0 !important;
        padding:0 !important;
    }
    .report-top-bar, .print-btn{
        display:none !important;
    }
    .report-header{
        background:#082b4d !important;
        color:#fff !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }
    .detail-table th {
        background:#f0f0f0 !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }
    .total-box {
        background: #f9f9f9 !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }
}
</style>
</head>
<body>

@php
$bloodBankName = $getBloodBank->blood_bank_name ?? 'SUPER ADMIN';
$address = $getBloodBank->address ?? 'Run By : S.V.J.K.S. Jhansi';
$licenceNo = $getBloodBank->licence_no ?? 'N/A';
$mobile = $getBloodBank->mobile ?? '9820083941';
@endphp

<div class="report-top-bar no-print">
    <button type="button" class="print-btn" onclick="window.print()">
        <i class="fa fa-print"></i> Print Voucher
    </button>
</div>

<div id="printArea" class="report-print-wrap">
    
    <div class="report-header">
        <h1>{{ $bloodBankName }}</h1>
        <h3>{{ $address }}</h3>
        <h3>License No. - {{ $licenceNo }}</h3>
        <h3>{{ $mobile }}</h3>
    </div>

    <div class="report-title">
        <h2>Expense Voucher</h2>
        <div class="report-sub">Voucher No. EXP-{{ $expense->id }}</div>
    </div>

    <div class="info-grid">
        <div><strong>Date:</strong> <span>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y') }}</span></div>
        <div><strong>Time:</strong> <span>{{ \Carbon\Carbon::parse($expense->created_at)->format('H:i') }}</span></div>
        <div><strong>Added By:</strong> <span>{{ $expense->user_name }}</span></div>
        <div><strong>Blood Bank:</strong> <span>{{ $expense->blood_bank_name }}</span></div>
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th width="10%">Sr. No.</th>
                <th width="50%" style="text-align: left;">Particulars (Expense Name)</th>
                <th width="20%">Date</th>
                <th width="20%" style="text-align: right;">Amount (INR)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td style="text-align: left;">{{ $expense->expense_name }}</td>
                <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y') }}</td>
                <td style="text-align: right;">{{ number_format($expense->amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-box">
            Grand Total: Rs. {{ number_format($expense->amount, 2) }}
        </div>
    </div>

    <div class="signature-section">
        <div>Prepared By: ____________________</div>
        <div>Authorized Signatory: ____________________</div>
    </div>

</div>

</body>
</html>
