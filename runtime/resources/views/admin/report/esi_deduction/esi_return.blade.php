<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-family: Arial, sans-serif;
    }
    th, td {
        border: 1px solid #000000;
        padding: 5px 8px;
        font-size: 11px;
    }
    th {
        background-color: #f1f5f9;
        font-weight: bold;
        text-align: center;
    }
</style>

<table>
    <thead>
        <tr>
            <th>IP Number</th>
            <th>IP Name</th>
            <th>No of Days for which wages paid/payable during the month</th>
            <th>Total Monthly Wages</th>
            <th>Reason Code for Zero workings days(if any)</th>
            <th>Last Working Day( if any)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $item)
            <tr>
                <td style="text-align: center;">{{ $item['esi_number'] !== '-' ? $item['esi_number'] : '' }}</td>
                <td>{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</td>
                <td style="text-align: center;">{{ $item['days'] }}</td>
                <td style="text-align: right;">{{ number_format($item['gross_salary'], 2, '.', '') }}</td>
                <td style="text-align: center;">{{ $item['days'] == 0 ? $item['reason_for_0_days'] : '' }}</td>
                <td style="text-align: center;">{{ $item['last_working_date'] !== '-' ? $item['last_working_date'] : '' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
