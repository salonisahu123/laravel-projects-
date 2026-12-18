<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Patient Barcodes - {{ $patient->unique_no }}</title>
<style>
@page {
    size: A4;
    margin: 10mm;
}
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    background: #fff;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.barcode-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    justify-content: center;
}
.barcode-sticker {
    text-align: center;
    padding: 15px;
    border: 1px dashed #ccc; /* dashed line to indicate cut/sticker edge */
    background: #fff;
    box-sizing: border-box;
    page-break-inside: avoid;
    height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 10px;
    box-sizing: border-box;
    overflow: hidden;
}
.barcode-sticker svg {
    max-width: 100%;
    height: auto;
}
.patient-info {
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 5px;
    text-align: center;
}
.barcode-label {
    font-size: 10px;
    margin-top: 2px;
}
@media print {
    body {
        background: #fff;
        padding: 0;
    }
    .barcode-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-template-rows: repeat(4, auto);
        gap: 15mm 10mm;
        padding: 0;
    }
    .barcode-sticker {
        border: 1px dashed #ddd; 
        height: auto;
        min-height: 110px;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
}
</style>
<!-- Include JsBarcode -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
</head>
<body>

<div class="barcode-container">
    <!-- Barcode 1: Prescription -->
    <div class="barcode-sticker">
        <div class="patient-info">{{ $patient->first_name }} {{ $patient->surname }}</div>
        <svg id="barcode1"></svg>
        <div class="barcode-label">Prescription</div>
    </div>
    
    <!-- Barcode 2: Sample -->
    <div class="barcode-sticker">
        <div class="patient-info">{{ $patient->first_name }} {{ $patient->surname }}</div>
        <svg id="barcode2"></svg>
        <div class="barcode-label">Sample</div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var barcodeValue = "{{ $patient->unique_no }}";
    var options = {
        format: "CODE128",
        width: 1.5,
        height: 40,
        displayValue: true,
        fontSize: 14,
        margin: 0
    };
    
    JsBarcode("#barcode1", barcodeValue, options);
    JsBarcode("#barcode2", barcodeValue, options);
    
    setTimeout(function () {
        window.print();
    }, 500);
});
</script>

</body>
</html>
