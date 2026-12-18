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
            <th colspan="14">
                <strong>PF Monthly Deduction & Contribution Summary</strong><br>
                <span>Period: {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }} | Generated on: {{ date('d-m-Y H:i') }}</span>
            </th>
        </tr>
        <tr class="header-row">
            <th>SN</th>
            <th>EMPLOYEE CODE</th>
            <th>EMPLOYEE NAME</th>
            <th>UAN</th>
            <th>GROSS WAGES</th>
            <th>PF WAGES</th>
            <th>PENSION WAGES</th>
            <th>EDLI WAGES</th>
            <th>EMPLOYEE CONT.</th>
            <th>PENSION CONT.</th>
            <th>EMPLOYER CONT.</th>
            <th>NCP DAYS</th>
            <th>REFUND OF ADV.</th>
            <th>VPF</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ $item['employee']->employee_code }}</td>
                <td>{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</td>
                <td style="text-align: center;">{{ $item['uan'] ?? '-' }}</td>
                <td style="text-align: right;">{{ number_format($item['gross_wages'], 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($item['pf_wages'], 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($item['pension_wages'], 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($item['edli_wages'], 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: bold; color: #047857;">{{ number_format($item['employee_cont'], 2, '.', '') }}</td>
                <td style="text-align: right; color: #b45309;">{{ number_format($item['pension_cont'], 2, '.', '') }}</td>
                <td style="text-align: right; color: #1d4ed8;">{{ number_format($item['employer_cont'], 2, '.', '') }}</td>
                <td style="text-align: center;">{{ $item['ncp_days'] }}</td>
                <td style="text-align: right;">{{ number_format($item['refund_adv'], 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($item['vpf'], 2, '.', '') }}</td>
            </tr>
        @endforeach
    </tbody>
    @if(count($employees) > 0)
    <tfoot>
        <tr class="total-row">
            <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL:</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['gross_wages'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['pf_wages'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['pension_wages'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['edli_wages'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold; color: #047857;">{{ number_format($totals['employee_cont'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold; color: #b45309;">{{ number_format($totals['pension_cont'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold; color: #1d4ed8;">{{ number_format($totals['employer_cont'], 2, '.', '') }}</td>
            <td style="text-align: center; font-weight: bold;">{{ number_format($totals['ncp_days'], 0) }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['refund_adv'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['vpf'], 2, '.', '') }}</td>
        </tr>
    </tfoot>
    @endif
</table>
