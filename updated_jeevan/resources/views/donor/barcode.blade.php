<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Donor Barcodes - {{ $donor->unique_number }}</title>
<style>
@page {
    size: A4;
    margin: 10mm;
}
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    background: #f4f6f9;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.header-area {
    text-align: center;
    margin-bottom: 20px;
}
.section-wrapper {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.section-header h3 {
    margin: 0;
    color: #333;
}
.print-btn {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
}
.print-btn:hover {
    background-color: #0056b3;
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
    border: 1px dashed #ccc; 
    background: #fff;
    box-sizing: border-box;
    page-break-inside: avoid;
    height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 15px;
    box-sizing: border-box;
    background: #fff;
    overflow: hidden;
}
.barcode-sticker svg {
    max-width: 100%;
    height: auto;
}
.donor-info {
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
    .no-print {
        display: none !important;
    }
    .hide-in-print {
        display: none !important;
    }
    .section-wrapper {
        box-shadow: none;
        padding: 0;
        margin: 0;
        background: transparent;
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
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
</head>
<body>

<div class="header-area no-print">
    <h2>Donor Barcode Management</h2>
    <p>Donor: {{ $donor->first_name }} {{ $donor->last_name }} ({{ $donor->unique_number }})</p>
</div>

<!-- Section 1: Unique Barcodes -->
<div class="section-wrapper" id="unique-section">
    <div class="section-header no-print">
        <h3>Donor Registration Barcodes</h3>
        <button class="print-btn" onclick="printSection('unique-section')">🖨 Print Registration Barcodes</button>
    </div>
    
    <div class="barcode-container">
        <!-- Barcode 1: Donor Form -->
        <div class="barcode-sticker">
            <svg id="barcode1"></svg>
            <div class="barcode-label">Donor Form</div>
        </div>
        
        <!-- Barcode 2: Blood Bag -->
        <div class="barcode-sticker">
            <svg id="barcode2"></svg>
            <div class="barcode-label">Blood Bag</div>
        </div>
        
        <!-- Barcode 3: Sample -->
        <div class="barcode-sticker">
            <svg id="barcode3"></svg>
            <div class="barcode-label">Donor Sample</div>
        </div>
    </div>
</div>

<!-- Section 2: Component Bag Barcodes -->
@if($donor->donorJourneyComponentDatas->count() > 0)
<div class="section-wrapper" id="component-section">
    <div class="section-header no-print">
        <h3>Component Bag Barcodes</h3>
        <button class="print-btn" style="background-color: #28a745;" onclick="printSection('component-section')">🖨 Print Component Barcodes</button>
    </div>

    <div class="barcode-container">
        @foreach($donor->donorJourneyComponentDatas as $index => $compData)
        <div class="barcode-sticker">
            <svg id="comp_barcode_{{ $index }}"></svg>
            <div class="barcode-label">{{ $compData->component }} Bag</div>
        </div>
        @endforeach
    </div>
</div>
@endif

<script>
document.addEventListener("DOMContentLoaded", function () {
    var barcodeValue = "{{ $donor->unique_number }}";
    var options = {
        format: "CODE128",
        width: 2,
        height: 60,
        displayValue: true,
        fontSize: 16,
        margin: 0
    };
    
    // Init Unique Barcodes
    JsBarcode("#barcode1", barcodeValue, options);
    JsBarcode("#barcode2", barcodeValue, options);
    JsBarcode("#barcode3", barcodeValue, options);

    // Init Component Barcodes
    @if($donor->donorJourneyComponentDatas->count() > 0)
        @foreach($donor->donorJourneyComponentDatas as $index => $compData)
            JsBarcode("#comp_barcode_{{ $index }}", "{{ $compData->bagbarcode ?? $donor->unique_number }}", options);
        @endforeach
    @endif
});

function printSection(sectionId) {
    // Hide all section wrappers from printing
    document.querySelectorAll('.section-wrapper').forEach(function(el) {
        if(el.id !== sectionId) {
            el.classList.add('hide-in-print');
        }
    });

    // Trigger Print
    window.print();

    // Restore visibility after printing
    setTimeout(function() {
        document.querySelectorAll('.section-wrapper').forEach(function(el) {
            el.classList.remove('hide-in-print');
        });
    }, 500);
}
</script>

</body>
</html>
