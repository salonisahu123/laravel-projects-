<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Receipt - {{ $getBloodBank->blood_bank_name }}</title>
<style>
@page {
  size: A4 portrait;
  margin: 10mm;
}
body {
  font-family: "Times New Roman", Times, serif;
  background: #f6f6f6;
  padding: 30px;
  -webkit-print-color-adjust: exact;
  print-color-adjust: exact;
}

.wrapper {
  background: #fff;
  padding: 20px;
  border: 2px solid #000;
  max-width: 780px; /* ✅ fits perfectly on A4 */
  margin: 0 auto;
  box-sizing: border-box;
}

/* Outer receipt header box */
.receipt-header {
  width: 100%;
  box-sizing: border-box;
  margin: 0 auto;
  border: 2px solid #111;
  padding: 8px;
}

/* top row: left logo, center title block, right small boxes */
.top-row {
  display: grid;
  grid-template-columns: 90px 1.5fr 300px; /* kam width for title */
  gap: 8px;
  align-items: start;
}

.logo-box {
  border: 1.5px solid #111;
  height: 72px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  text-align: center;
  padding: 4px;
}

.title-area {
  border: 1.2px solid #111;
  padding: 6px 10px;
}

.title-line {
  text-align: center;
  font-weight: 700;
  font-size: 20px;
  text-transform: uppercase;
}

.subtitle {
  text-align: center;
  font-size: 11.5px;
  margin-top: 6px;
}

.subaddress {
  text-align: center;
  font-size: 10.5px;
  margin-top: 4px;
}

.right-boxes {
  display: grid;
  grid-template-columns: 1fr 1fr; /* ek row me 2 box */
  gap: 8px;
  width: 93%;
  font-size: 11px;
}

.small-box {
  border: 1.2px solid #111;
  padding: 6px;
  font-size: 11px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  overflow: hidden;
}

.small-box.center {
  justify-content: center;
  font-weight: 700;
  text-align: center;
}

.small-box .label {
  font-weight: 700;
  font-size: 11px;
  white-space: nowrap;
}

.small-box .value {
  font-size: 10px;
  text-align: right;
  max-width: 65%;
  word-wrap: break-word;
  word-break: break-all;
  line-height: 1.2;
}

.info-row {
  margin-top: 10px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px;
}

.info-box {
  border: 1.2px solid #111;
  padding: 8px;
  font-size: 12px;
  display: flex;
  align-items: center;
}

.info-box strong {
  margin-right: 8px;
}

.thin-line {
  border-top: none;
}

.tiny {
  font-size: 9px;
}

@media (max-width: 100%) {
  .top-row {
    grid-template-columns: 70px 1fr 180px;
  }
}

table {
  border-collapse: collapse;
  width: 100%;
  box-sizing: border-box;
  font-size: 12px;
}

th,
td {
  border: 1px solid #000;
  padding: 6px 8px;
}

th {
  background: #fff;
  font-weight: 700;
  text-align: center;
}

td {
  vertical-align: middle;
}

.sr {
  width: 7%;
  text-align: center;
}

.desc {
  width: 28%;
}

.product {
  width: 20%;
}

.qty {
  width: 10%;
  text-align: center;
}

.charges {
  width: 15%;
  text-align: right;
}

.total {
  width: 20%;
  text-align: right;
}

.right {
  text-align: right;
}

.bold {
  font-weight: bold;
}

.terms {
  margin-top: 12px;
  font-size: 11px;
  line-height: 1.25;
}

.signature-row {
  margin-top: 18px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.signature {
  font-size: 12px;
  width: 200px;
  text-align: center;
  border-top: 1px solid #000;
  padding-top: 6px;
}

.smallprint {
  font-size: 10px;
  margin-top: 6px;
}

/* Print styles */
@media print {
  body {
    background: #fff !important;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    margin: 0;
    padding: 0;
  }

  .wrapper {
    max-width: 100%;
    margin: 0;
    padding: 15px;
    border: 2px solid #000;
    box-shadow: none;
  }

  .receipt-header,
  .small-box,
  .info-box,
  table,
  th,
  td {
    border-color: #000 !important;
  }

  th {
    background: #fff !important;
  }

  .title-line {
    font-size: 18px;
  }
}


</style>
</head>
<body>
  <div class="wrapper">
  <div class="sheet">
    <div class="outer-border">
      <!-- Header -->
      <div class="receipt-header" aria-label="Receipt header replica">
        <div class="top-row">
          <!-- Left logo -->
          <div class="logo-box">
            <div>
                
              <img src="" alt="" style="max-width:74px; max-height:66px; display:block;">
              <div class="tiny"><img src="{{asset(  $getBloodBank->logo )}}" alt="Logo" style="max-width:74px; max-height:66px;">
</div>
            </div>
          </div>

          <!-- Center title -->
          <div class="title-area">
            <div class="title-line">{{ $getBloodBank->blood_bank_name }}</div>
            <div class="subaddress">
              {{$getBloodBank->address ?? ''}} <br>
              <span class="tiny">{{$getBloodBank->mobile ?? ''}} </span>
            </div>
          </div>

          <!-- Right four boxes -->
          <div class="right-boxes">
            <div class="small-box center">NON REFUNDABLE</div>
            <div class="small-box">
              <div class="label">Receipt No.:</div>
              <div class="value">{{$receiptNo}}</div>
            </div>
            <div class="small-box">
              <div class="label">BB. Lic. No.:</div>
              <div class="value">{{ $getBloodBank->licence_no ?? '' }}</div>
            </div>
            <div class="small-box">
              <div class="label">Date:</div>
              <div class="value">{{ \Carbon\Carbon::parse($patient->created_at)->format('d-m-Y') }}</div>
            </div>
          </div>
        </div>

        <div class="thin-line"></div>

        <div class="info-row">
          <div class="info-box">
            <strong>Patient's Name :</strong>
           {{ $patient->prefix }} {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->surname }}
          </div>
          <div class="info-box">
            <strong>Hospital / Dr. :</strong> {{ $patient->hospital }}
          </div>
        </div>
      </div>

      <!-- Table -->
    <table>
    <thead>
        <tr>
            <th class="sr">Sr. No.</th>
            <th class="desc">Description</th>
            <th class="product">Product</th>
            <th class="qty">Quantity</th>
            <th class="charges">Charges</th>
            <th class="total">Total Amount</th>
        </tr>
    </thead>

    <tbody>
        @php
            $grossTotal = 0;
            $extraTesting = 0;
            
        @endphp

        @foreach($patientComponent as $key => $temp)
            @php
                $rowTotal = $temp->component_price * $temp->quantity;
                $grossTotal += $rowTotal;
                $extraTesting += $temp->testing_price ?? 0;
            @endphp
            <tr>
                <td class="sr">{{ $loop->iteration }}</td>
                <td class="desc"><i>Crossmatch Reservation Charges</i></td>
                <td class="product" style="text-align: center;">{{ $temp->component }}</td>
                <td class="qty">{{ $temp->quantity }}</td>
                <td class="charges">{{ number_format($temp->component_price, 2) }}</td>
                <td class="total">{{ number_format($rowTotal, 2) }}</td>
            </tr>
        @endforeach

        @php
            // ADD DISCOUNT IN RUPEES
            $discount = $patient->discount ?? 0;

            $netTotal = $grossTotal + $extraTesting;
            $payableAmount = $netTotal - $discount;

            $paidAmount = $patient->total_amount ?? 0;
            $balance = $paidAmount - $payableAmount;
        @endphp

        {{-- Safe Words Function --}}
        @if (!function_exists('numberToWords'))
            @php
                function numberToWords($number) {
                    $words = ["Zero","One","Two","Three","Four","Five","Six","Seven","Eight","Nine","Ten",
                        "Eleven","Twelve","Thirteen","Fourteen","Fifteen","Sixteen","Seventeen","Eighteen","Nineteen"];
                    $tens = ["","","Twenty","Thirty","Forty","Fifty","Sixty","Seventy","Eighty","Ninety"];

                    if ($number < 20) return $words[$number];
                    if ($number < 100) return $tens[intval($number/10)] . ($number%10>0 ? " " . $words[$number%10] : "");
                    if ($number < 1000) return $words[intval($number/100)] . " Hundred" . ($number%100>0 ? " " . numberToWords($number%100) : "");
                    if ($number < 1000000) return numberToWords(intval($number/1000)) . " Thousand" . ($number%1000>0 ? " " . numberToWords($number%1000) : "");
                    return $number;
                }
            @endphp
        @endif

        <tr>
            <td colspan="5" class="bold">Gross Total</td>
            <td class="total bold">{{ number_format($grossTotal, 2) }}</td>
        </tr>

        <tr>
            <td colspan="5" class="bold">Testing Charges</td>
            <td class="total">{{ number_format($extraTesting, 2) }}</td>
        </tr>
            {{-- NEW ROW BEFORE DISCOUNT --}}
            <tr>
                <td colspan="5" class="bold">Total Before Discount</td>
                <td class="total bold">{{ number_format($netTotal, 2) }}</td>
            </tr>

        <tr>
            <td colspan="5" class="bold">Discount (₹)</td>
            <td class="total">{{ number_format($discount, 2) }}</td>
        </tr>

                 <tr>
                <td colspan="5" class="right bold">Total</td>
                <td class="total bold">{{ number_format($netTotal - $discount, 2) }}</td>
            </tr>


        <!--<tr>-->
        <!--    <td colspan="5" class="right bold">Paid</td>-->
        <!--    <td class="total bold">{{ number_format($paidAmount, 2) }}</td>-->
        <!--</tr>-->

        <!--<tr>-->
        <!--    <td colspan="5" class="right bold">Balance</td>-->
        <!--    <td class="total bold">{{ number_format($paidAmount, 2) }}</td>-->
        <!--</tr>-->

    </tbody>
</table>


      <div style="margin-top:10px; font-weight:700;">
        Received Rs. : RUPEES {{ strtoupper(numberToWords($payableAmount)) }} ONLY
      </div>

      <div class="terms">
        <strong>Terms &amp; Conditions :</strong>
        <div class="smallprint">
          These charges are non refundable. Blood component will be kept reserved for 3 days only.
          After 3 days it may be issued to another patient (No refund will be given back).
        </div>
      </div>

      <div class="signature-row">
        <div style="width:50%; font-size:12px; margin-top:20px;">Payee's Signature</div>
        <div style="width:40%; text-align:right; font-size:12px; margin-top:20px;">
          For : {{ $getBloodBank->blood_bank_name }}
        </div>
      </div>

    </div>
  </div>
</div>

</body>
<script>
    window.onload = function() {
        window.print();
    };
</script>
</html>
