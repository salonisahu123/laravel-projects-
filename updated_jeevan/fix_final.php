<?php

$filePath = 'resources/views/report-analytics/Counter-report/daily_cash_report.blade.php';
$content = file_get_contents($filePath);

// Find the marker that signifies the end of the PHP block at the top
$marker = "\$closingBalance = \$cashReceived;\n@endphp";
$idx = strpos($content, $marker);
if ($idx === false) {
    // Try with different line endings
    $marker = "\$closingBalance = \$cashReceived;\r\n@endphp";
    $idx = strpos($content, $marker);
    if ($idx === false) {
        echo "Marker not found!\n";
        exit(1);
    }
}

$keptContent = substr($content, 0, $idx + strlen($marker));

$newHtml = <<<HTML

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
                        <h1>{{ \$bloodBankName }}</h1>
                        <h3>{{ \$address }}</h3>
                        <h3>License No. - {{ \$licenceNo }}</h3>
                        <h3>{{ \$mobile }}</h3>
                    </div>

                    <div class="report-title">
                        <h2>Daily Cash Report</h2>
                       <div class="report-sub">
                    {{ \$reportDate->format('d/M/Y') }}
                    &nbsp;&nbsp;&nbsp;
                    <!--To : {{ \$reportDate->format('d/M/Y') }}-->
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
        @foreach(\$cashRows as \$row)
    <div class="cash-line">
        <div class="cash-label">{{ \$row[0] }} :</div>

        <div class="cash-value">
            {{ number_format((float) \$row[1], 2) }}
        </div>
    </div>
@endforeach

        <table style="width: 100%; margin-top: 10px; border-collapse: collapse; border: 1px solid #000;">
            <tbody>
                <tr>
                    <td style="font-weight: bold; text-align: left; border: 1px solid #000; padding: 4px;">Total</td>
                    <td style="font-weight: bold; text-align: right; border: 1px solid #000; padding: 4px;">{{ number_format(\$reportTotal, 2) }}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold; text-align: left; border: 1px solid #000; padding: 4px;">Closing Balance</td>
                    <td style="font-weight: bold; text-align: right; border: 1px solid #000; padding: 4px;">{{ number_format(\$closingBalance, 2) }}</td>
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
                    @foreach(\$cashDetails as \$detail)
                        @php
                            \$denomStr = trim(str_replace('X', '', \$detail));
                            \$denom = (int) \$denomStr;
                        @endphp
                        <tr>
                            <td width="40" style="text-align: right; padding-right: 5px;">{{ \$detail }}</td>
                            <td width="60">
                                <input type="number" class="cash-count-input" data-denom="{{ \$denom }}" min="0" style="width: 100%; text-align: center; height: 24px; font-size: 12px; border: 1px solid #ccc; outline: none;">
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


<div class="report-section">
    <div class="section-title">1) Reservation & Bill Advance Charges Details :</div>

    <table class="detail-table reservation-table">
        <thead>
            <tr>
                <th>Invoice No.<br>Date Time</th>
                <th>Req. Type</th>
                <th>Patient Name/Hospital Name</th>
                <th>Product Details</th>
                <th>VBD<br>Disc.</th>
                <th>Sp. Disc.</th>
                <th>Sp. Disc.<br>By</th>
                <th>P. Type</th>
                <th>CM<br>Payable</th>
                <th>CM<br>Paid</th>
                <th>SVC<br>Advance</th>
                <th>Total<br>Amount</th>
                <th>Entry<br>By</th>
            </tr>
        </thead>

        <tbody>
            @foreach(\$reservationAdvanceDetails as \$row)
                <tr>
                    <td>
                        {{ \$row['invoice_no'] }}<br>
                        {{ \$row['date_time'] }}
                    </td>
                    <td>{{ \$row['req_type'] }}</td>
                    <td class="text-left">{{ \$row['patient'] }}</td>
                    <td>{{ \$row['product'] }}</td>
                    <td>{{ \$row['vbd'] }}</td>
                    <td>{{ \$row['sp_disc'] }}</td>
                    <td>{{ \$row['sp_by'] }}</td>
                    <td>{{ \$row['p_type'] }}</td>
                    <td>{{ \$row['cm_payable'] }}</td>
                    <td>{{ \$row['cm_paid'] }}</td>
                    <td>{{ \$row['svc_advance'] }}</td>
                    <td>{{ \$row['total'] }}</td>
                    <td>{{ \$row['entry_by'] }}</td>
                </tr>
            @endforeach

            <tr>
                <td colspan="8" class="text-left">
                    No. of Invoices : {{ count(\$reservationAdvanceDetails) }}
                </td>
                <td>{{ collect(\$reservationAdvanceDetails)->sum('cm_payable') }}</td>
                <td>{{ collect(\$reservationAdvanceDetails)->sum('cm_paid') }}</td>
                <td>{{ collect(\$reservationAdvanceDetails)->sum('svc_advance') }}</td>
                <td>{{ collect(\$reservationAdvanceDetails)->sum('total') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>

    <div class="report-section">
        <div class="section-title">2) Credit Details - Service Charges</div>
        <table class="detail-table">
            <thead>
                <tr>
                    <th>Invoice No.</th>
                    <th>Date Time</th>
                    <th>Req. Type</th>
                    <th>Patient Name/Hospital Name</th>
                    <th>Product Details</th>
                    <th>VID Disc.</th>
                    <th>Sp. Disc</th>
                    <th>Sp. Disc. By</th>
                    <th>P. Type</th>
                    <th>Payable</th>
                    <th>Advance Used</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Entry By</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\$creditDetails as \$row)
                    <tr>
                        <td>{{ \$row['invoice_no'] }}</td>
                        <td>{{ \$row['date_time'] }}</td>
                        <td>{{ \$row['req_type'] }}</td>
                        <td>{{ \$row['patient'] }}</td>
                        <td>{{ \$row['product'] }}</td>
                        <td>{{ \$row['vid_disc'] }}</td>
                        <td>{{ \$row['sp_disc'] }}</td>
                        <td>{{ \$row['sp_disc_by'] }}</td>
                        <td>{{ \$row['p_type'] }}</td>
                        <td>{{ \$row['payable'] }}</td>
                        <td>{{ \$row['advance'] }}</td>
                        <td>{{ \$row['paid'] }}</td>
                        <td>{{ \$row['balance'] }}</td>
                        <td>{{ \$row['entry_by'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="text-left">No. of Invoices : 0</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="report-section">
        <div class="section-title">3) Bill Refund Details :</div>
        <table class="detail-table">
            <thead>
                <tr>
                    <th>Vch. No.</th>
                    <th>Vch. Date Time</th>
                    <th>Patient Name/Hospital Name</th>
                    <th>Bill Details</th>
                    <th>Paid Amt</th>
                    <th>Tot Disc</th>
                    <th>Sp. Disc. By</th>
                    <th>Entry By</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\$billRefundDetails as \$row)
                    <tr>
                        <td>{{ \$row['voucher_no'] }}</td>
                        <td>{{ \$row['date_time'] }}</td>
                        <td>{{ \$row['patient'] }}</td>
                        <td>{{ \$row['bill'] }}</td>
                        <td>{{ \$row['paid'] }}</td>
                        <td>{{ \$row['disc'] }}</td>
                        <td>{{ \$row['sp_disc'] }}</td>
                        <td>{{ \$row['entry_by'] }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-left">No. of Voucher : {{ count(\$billRefundDetails) }}</td>
                    <td>{{ collect(\$billRefundDetails)->sum('paid') }}</td>
                    <td>{{ collect(\$billRefundDetails)->sum('disc') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
    </div>



    <div class="report-section">
        <div class="section-title">4) Receipt Payment Details</div>
        <table class="detail-table">
            <thead>
                <tr>
                    <th>Vch. No.</th>
                    <th>Vch. Date Time</th>
                    <th>Description</th>
                    <th>Receipt Amount</th>
                    <th>Payment Amount</th>
                    <th>Entry By</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\$receiptPaymentDetails as \$row)
                    <tr>
                        <td>{{ \$row['voucher_no'] }}</td>
                        <td>{{ \$row['date_time'] }}</td>
                        <td class="text-left">{{ \$row['description'] }}</td>
                        <td>{{ \$row['receipt'] }}</td>
                        <td>{{ \$row['payment'] }}</td>
                        <td>{{ \$row['entry_by'] }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-left">No. of Voucher : {{ count(\$receiptPaymentDetails) }}</td>
                    <td>{{ collect(\$receiptPaymentDetails)->sum('receipt') }}</td>
                    <td>{{ collect(\$receiptPaymentDetails)->sum('payment') }}</td>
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
HTML;

file_put_contents($filePath, $keptContent . "\n" . ltrim($newHtml));

echo "Success!\n";
