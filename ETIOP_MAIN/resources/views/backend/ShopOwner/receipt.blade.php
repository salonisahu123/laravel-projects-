<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f5f5f5;
            padding:30px;
        }

        .receipt-container{
            max-width:900px;
            margin:auto;
            background:#fff;
            border:2px solid #000;
        }

        /* HEADER */
        .header{
            display:flex;
            align-items:center;
            border-bottom:2px solid #000;
            padding:15px;
        }

        .logo{
            width:120px;
        }

        .logo img{
            width:100px;
        }

        .company-details{
            flex:1;
            text-align:center;
        }

        .company-details h2{
            font-size:24px;
            margin-bottom:5px;
        }

        .company-details p{
            margin:2px 0;
            font-size:13px;
        }

        .receipt-title{
            background:#f1f1f1;
            text-align:center;
            padding:10px;
            font-size:22px;
            font-weight:bold;
            border-bottom:1px solid #000;
            letter-spacing:1px;
        }

        .receipt-info{
            width:100%;
            border-collapse:collapse;
        }

        .receipt-info td{
            border:1px solid #000;
            padding:10px;
            font-size:14px;
        }

        .section-title{
            background:#efefef;
            font-weight:bold;
            text-align:center;
            padding:8px;
            border-top:1px solid #000;
            border-bottom:1px solid #000;
        }

        .amount-box{
            font-size:28px;
            font-weight:bold;
            color:#0d6efd;
        }

        .footer{
            padding:30px;
        }

        .signature{
            text-align:right;
            margin-top:60px;
        }

        .signature p{
            margin-top:5px;
            font-weight:bold;
        }

        .note{
            padding:15px;
            font-size:12px;
            border-top:1px dashed #999;
            color:#555;
        }

        .btn-print{
            background:#0d6efd;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
            border-radius:5px;
        }

        .print-section{
            text-align:center;
            margin-bottom:20px;
        }

        @media print {

            .print-section{
                display:none;
            }

            body{
                background:#fff;
                padding:0;
            }

            .receipt-container{
                border:2px solid #000;
            }
        }

    </style>
</head>
<body>

<div class="print-section">
    <button onclick="window.print()" class="btn-print">
        Print Receipt
    </button>
</div>

<div class="receipt-container">

    <!-- HEADER -->
    <div class="header">

        <div class="logo">
            <img src="https://etiop.in/build/images/ETIOP-LOGO.png" alt="Logo">
        </div>

        <div class="company-details">
            <h2>ETIOP</h2>
            <p>Empowering Businesses Digitally</p>
            <p>Website: www.etiop.in</p>
            <p>Email: support@etiop.in</p>
        </div>

    </div>

    <div class="receipt-title">
        PAYMENT RECEIPT
    </div>

    <!-- RECEIPT DETAILS -->
    <table class="receipt-info">

        <tr>
            <td width="25%"><strong>Receipt No.</strong></td>
            <td>REC-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</td>

            <td width="25%"><strong>Date</strong></td>
            <td>
                {{ \Carbon\Carbon::parse($payment->created_at)->format('d-m-Y') }}
            </td>
        </tr>

        <tr>
            <td><strong>Order ID</strong></td>
            <td>{{ $payment->razorpay_order_id }}</td>

            <td><strong>Payment ID</strong></td>
            <td>{{ $payment->razorpay_payment_id ?? 'N/A' }}</td>
        </tr>

        <tr>
            <td><strong>Currency</strong></td>
            <td>{{ $payment->currency }}</td>

            <td><strong>Status</strong></td>
            <td>
                {{ strtoupper($payment->payment_status) }}
            </td>
        </tr>

    </table>

    <div class="section-title">
        PAYMENT INFORMATION
    </div>

    <table class="receipt-info">

        <tr>
            <td width="30%">
                <strong>Total Amount Paid</strong>
            </td>
            <td class="amount-box">
                ₹ {{ number_format($payment->amount,2) }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Transaction Time</strong>
            </td>
            <td>
                {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y h:i A') }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Payment Method</strong>
            </td>
            <td>
                Razorpay
            </td>
        </tr>

    </table>

    <div class="footer">

        <p>
            This is a computer-generated receipt and does not require a physical signature.
        </p>

        <div class="signature">
            <strong>For ETIOP</strong>

            <br><br><br>

            <p>Authorized Signatory</p>
        </div>

    </div>

    <div class="note">
        Note: Please retain this receipt for future reference.
        In case of any payment dispute, contact ETIOP support with
        your Receipt Number and Payment ID.
    </div>

</div>

</body>
</html>