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
            <th colspan="6">
                <strong>Income Tax Monthly & Cumulative Deduction Report</strong><br>
                <span>Period: {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }} | Generated on: {{ date('d-m-Y H:i') }}</span>
            </th>
        </tr>
        <tr class="header-row">
            <th>SN</th>
            <th>EMPLOYEE CODE</th>
            <th>EMPLOYEE NAME</th>
            <th>DESIGNATION</th>
            <th>PAN NO.</th>
            <th>FOR THE YEAR</th>
            <th>FOR THE MONTH</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ $item['employee']->employee_code }}</td>
                <td>{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</td>
                <td>{{ $item['designation'] }}</td>
                <td style="text-align: center;">{{ $item['pan_number'] }}</td>
                <td style="text-align: right; font-weight: bold; color: #1e293b;">{{ number_format($item['for_the_year'], 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: bold; color: #b45309;">{{ number_format($item['for_the_month'], 2, '.', '') }}</td>
            </tr>
        @endforeach
    </tbody>
    @if(count($employees) > 0)
    <tfoot>
        <tr class="total-row">
            <td colspan="5" style="text-align: right; font-weight: bold;">TOTAL:</td>
            <td style="text-align: right; font-weight: bold; color: #1e293b;">{{ number_format($totalForYear, 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold; color: #b45309;">{{ number_format($totalForMonth, 2, '.', '') }}</td>
        </tr>
    </tfoot>
    @endif
</table>
