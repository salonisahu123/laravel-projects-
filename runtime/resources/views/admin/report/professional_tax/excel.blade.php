<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-family: Arial, sans-serif;
    }
    th, td {
        border: 1px solid #000000;
        padding: 6px 8px;
        font-size: 11px;
    }
    .header-row th {
        background-color: #133C5A;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
    }
    .info-header th {
        background-color: #f1f5f9;
        color: #0f172a;
        font-size: 13px;
        text-align: left;
    }
    .total-row td {
        font-weight: bold;
        background-color: #e2e8f0;
    }
</style>

<table>
    <thead>
        <tr class="info-header">
            <th colspan="8">
                <strong>Professional Tax Monthly Deduction Report</strong><br>
                <span>State: {{ $selectedState }} | Period: {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }} | Generated on: {{ date('d-m-Y H:i') }}</span>
            </th>
        </tr>
        <tr class="header-row">
            <th>SN</th>
            <th>EMPLOYEE CODE</th>
            <th>EMPLOYEE NAME</th>
            <th>DATE OF JOINING</th>
            <th>GENDER</th>
            <th>STATE</th>
            <th>GROSS SALARY</th>
            <th>TAX AMOUNT</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ $item['employee']->employee_code }}</td>
                <td>{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</td>
                <td style="text-align: center;">{{ $item['date_of_joining'] }}</td>
                <td style="text-align: center;">{{ $item['gender'] }}</td>
                <td style="text-align: center;">{{ $item['state'] }}</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($item['gross_salary'], 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: bold; color: #b45309;">{{ number_format($item['tax_amount'], 2, '.', '') }}</td>
            </tr>
        @endforeach
    </tbody>
    @if(count($employees) > 0)
    <tfoot>
        <tr class="total-row">
            <td colspan="6" style="text-align: right; font-weight: bold;">TOTAL:</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totalGrossSalary, 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold; color: #b45309;">{{ number_format($totalTaxAmount, 2, '.', '') }}</td>
        </tr>
    </tfoot>
    @endif
</table>
