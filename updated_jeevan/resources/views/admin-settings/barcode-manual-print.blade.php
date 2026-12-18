<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Manual Barcode</title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        .page-container {
            max-width: 210mm;
            margin: 0 auto;
            background: #fff;
            padding: 10mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .barcode-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            justify-content: center;
        }

        .barcode-item {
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
        }

        .barcode-item svg {
            max-width: 100%;
            height: auto;
        }

        .label {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .page-container {
                max-width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            .no-print {
                display: none;
            }
            .barcode-item {
                border: 1px dashed #ddd;
                height: auto;
                min-height: 110px;
            }
            /* Force exactly 8 per page (4 rows of 2) */
            .barcode-container {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(4, auto);
                gap: 15mm 10mm; /* Space between rows and columns */
            }
        }

        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            z-index: 1000;
        }
        .print-btn:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">Print Barcodes</button>

    <div class="page-container">
        <div class="barcode-container">
            @for($i = 0; $i < $copies; $i++)
                <div class="barcode-item">
                    <div class="label">{{ ucfirst($type) }} Label {{ $i + 1 }}</div>
                    <svg class="barcode" 
                         jsbarcode-value="{{ $barcodeId }}" 
                         jsbarcode-width="2" 
                         jsbarcode-height="60" 
                         jsbarcode-fontsize="16" 
                         jsbarcode-textmargin="4">
                    </svg>
                </div>
            @endfor
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            JsBarcode(".barcode").init();
            
            // Auto-trigger print
            setTimeout(function() {
                window.print();
            }, 1000);
        });
    </script>
</body>
</html>
