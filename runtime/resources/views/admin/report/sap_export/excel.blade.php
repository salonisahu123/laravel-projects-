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
    .debit {
        color: #1e3a8a;
    }
    .credit {
        color: #b91c1c;
    }
    .total-row td {
        font-weight: bold;
        background-color: #e2e8f0;
    }
</style>

<table>
    <thead>
        <tr class="info-header">
            <th colspan="13">
                <strong>SAP Salary Details Export - {{ $business->business_name ?? 'Business' }}</strong><br>
                <span>Period: {{ $monthDisplay }} | Generated on: {{ date('d-m-Y H:i') }}</span>
            </th>
        </tr>
        <tr class="header-row">
            <th>SN</th>
            <th>Posting Date</th>
            <th>Doc Date</th>
            <th>Period</th>
            <th>Company Code</th>
            <th>Cost Center</th>
            <th>Employee Code</th>
            <th>Employee Name</th>
            <th>Component / Wage Type</th>
            <th>Category</th>
            <th>Dr / Cr</th>
            <th>Amount (INR)</th>
            <th>Item Text</th>
        </tr>
    </thead>
    <tbody>
        @if(count($rows) > 0)
            @foreach($rows as $idx => $r)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td style="text-align: center;">{{ $r['posting_date'] }}</td>
                <td style="text-align: center;">{{ $r['doc_date'] }}</td>
                <td style="text-align: center;">{{ $r['period'] }}</td>
                <td style="text-align: center;">{{ $r['company_code'] }}</td>
                <td>{{ $r['cost_center'] }} - {{ $r['cost_center_name'] }}</td>
                <td style="text-align: center;">{{ $r['employee_code'] }}</td>
                <td>{{ $r['employee_name'] }}</td>
                <td>{{ $r['component_name'] }}</td>
                <td>{{ $r['category'] }}</td>
                <td style="text-align: center;" class="{{ strtolower($r['dr_cr']) }}">{{ $r['dr_cr'] }}</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($r['amount'], 2, '.', '') }}</td>
                <td>{{ $r['text'] }}</td>
            </tr>
            @endforeach
        @else
            <tr>
                <td colspan="13" style="text-align: center; padding: 15px;">No records found for the selected components and period.</td>
            </tr>
        @endif
    </tbody>
    @if(count($rows) > 0)
    <tfoot>
        <tr class="total-row">
            <td colspan="11" style="text-align: right; font-weight: bold;">TOTAL DEBITS (Earnings):</td>
            <td style="text-align: right; font-weight: bold; color: #1e3a8a;">{{ number_format($totalDebits, 2, '.', '') }}</td>
            <td></td>
        </tr>
        <tr class="total-row">
            <td colspan="11" style="text-align: right; font-weight: bold;">TOTAL CREDITS (Deductions):</td>
            <td style="text-align: right; font-weight: bold; color: #b91c1c;">{{ number_format($totalCredits, 2, '.', '') }}</td>
            <td></td>
        </tr>
        <tr class="total-row" style="background-color: #cbd5e1;">
            <td colspan="11" style="text-align: right; font-weight: bold;">NET PAYABLE (Bank Transfer Balancing):</td>
            <td style="text-align: right; font-weight: bold; color: #047857;">{{ number_format($netPayable, 2, '.', '') }}</td>
            <td>Balancing Credit</td>
        </tr>
    </tfoot>
    @endif
</table>
