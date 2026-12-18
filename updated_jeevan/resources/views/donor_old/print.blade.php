<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Certificate of Appreciation</title>

<style>
@page {
    size: A4;
    margin: 0;
}

html, body {
    height: 100%;
}

body {
    margin: 0;
    background: #1f1f1f;
    font-family: "Times New Roman", serif;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}

/* ================= CERTIFICATE PAGE ================= */
.paper {
    width: 210mm;
    height: 297mm;
    margin: auto;
    background: #fff;
    padding: 28mm 24mm;
    box-sizing: border-box;
    position: relative;
    box-shadow: 0 0 0 10px rgba(0,0,0,.65);
}

/* Decorative frame */
.paper::before {
    content: "";
    position: absolute;
    inset: 12mm;
    border: 2px solid #b00000;
}

/* ================= HEADER ================= */
.header {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    position: relative;
}

.brand-img1 {
    width: 120px;
}

.header-QR {
    width: 100px;
    height: 100px;
}

.header-right {
    text-align: right;
    font-size: 13px;
}

.header-right img {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.title-blood-bank {
    color: #b00000;
    font-weight: 800;
    font-size: 15px;
    margin-top: 0px;
}

/* ================= TITLE ================= */
.title {
    margin-top: 30px;
    text-align: center;
    font-size: 44px;
    font-weight: 800;
    color: #b00000;
    letter-spacing: 1px;
}

/* subtitle line */
.subtitle {
    text-align: center;
    font-size: 18px;
    letter-spacing: 3px;
    margin-bottom: 30px;
}

/* ================= CONTENT ================= */
.content {
    text-align: center;
    font-size: 24px;
    line-height: 1.9;
}

.name {
    font-size: 34px;
    font-weight: 800;
    margin: 20px 0;
    letter-spacing: 1.5px;
    color: #000;
}

.underline {
    width: 65%;
    height: 2px;
    background: #000;
    margin: 6px auto 18px;
}

.info-row {
    font-size: 22px;
    margin-top: 14px;
}

/* ================= HIGHLIGHT BOX ================= */
/*.highlight {*/
/*    margin: 26px auto;*/
/*    max-width: 520px;*/
/*    font-size: 22px;*/
/*    padding: 1px 20px;*/
/*    border-left: 4px solid #b00000;*/
/*}*/

/* ================= HIGHLIGHT BOX ================= */
.highlight {
    position: relative;
    margin: 26px auto;
    max-width: 520px;
    font-size: 22px;
    padding: 10px 28px;
}

/* LEFT SIDE – 2 vertical lines */
.highlight::before,
.highlight::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #b00000;
}

.highlight::before {
    left: 0;
}

.highlight::after {
    left: 6px;
}

/* RIGHT SIDE – 2 vertical lines */
.highlight span::before,
.highlight span::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #b00000;
}

.highlight span::before {
    right: 6px;
}

.highlight span::after {
    right: 0;
}


/* ================= FOOTER ================= */
.footer {
    position: absolute;
    bottom: 32mm;
    left: 24mm;
    right: 24mm;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.signature {
    text-align: right;
    font-size: 20px;
    font-weight: 700;
}

/* ================= PRINT ================= */
@media print {
    body {
        background: #fff;
    }
    .paper {
        margin: 0;
        box-shadow: none;
    }
}
</style>
</head>

<?php

$donorBank = strtolower(
    str_replace([' ', '_'], '', $donor->blood_bank_name)
);

$getbloodbank = DB::table('users')
    ->whereIn(DB::raw('LOWER(is_admin)'), ['blood_bank', 'admin'])
    ->whereRaw(
        "REPLACE(REPLACE(LOWER(blood_bank_name), ' ', ''), '_', '') = ?",
        [$donorBank]
    )
    ->first();

?>


<body>

<div class="paper">

    <!-- ================= HEADER ================= -->
    <div class="header">
        <img src="{{ asset('doCARD.png') }}" class="brand-img1" alt="Donor">

       
<div class="header-QR"></div>
        <div class="header-right">
            <img src="{{ asset($getbloodbank->logo ?? '') }}">
            <div class="title-blood-bank">{{ $getbloodbank->blood_bank_name }}</div>
     <div style="font-size:13px; line-height:1.2;">
  {{ $getbloodbank->address ?? '' }}<br>
  License No: {{ $getbloodbank->licence_no }}<br>
  Ph: {{ $getbloodbank->mobile }}
</div>

        </div>
    </div>

    <!-- ================= TITLE ================= -->
    <div class="title">Certificate of Appreciation</div>
    <div class="subtitle">VOLUNTARY BLOOD DONATION</div>

    <!-- ================= CONTENT ================= -->
    <div class="content">
        This certificate is proudly presented to

        <div class="name">
            {{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}
        </div>
        <div class="underline"></div>

        for their voluntary act of blood donation

        <div class="info-row">
            on {{ \Carbon\Carbon::parse($donor->created_at)->format('d M Y, h:i A') }}
        </div>

        <div class="info-row">
            Bag ID: <strong>{{ $donor->unique_number }}</strong>
        </div>

        <div class="highlight">
    <span>
      We gratefully acknowledge
       this noble gesture and his / her
       help is saving a precious life.
    </span>
</div>

    </div>

    <!-- ================= FOOTER ================= -->
    <div class="footer">
         <div class="header-QR" id="issueQr"></div>
        <div class="signature">
            {{ $getbloodbank->blood_bank_name }}
        </div>
    </div>

</div>

<!-- ================= QR ================= -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    new QRCode(document.getElementById("issueQr"), {
        text: "{{ route('donorPrintqr', ['company' => $company, 'id' => $donor->id]) }}",
        width: 100,
        height: 100,
        correctLevel: QRCode.CorrectLevel.H
    });
});
</script>


<script>
    window.onload = function () {
        setTimeout(function () {
            window.print();
        }, 500); // small delay ensures QR & images are rendered
    };
</script>
</body>
</html>
