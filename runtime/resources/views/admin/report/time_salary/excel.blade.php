<table border="1">
    <thead>
        <tr>
            <th colspan="9" style="text-align: center; font-weight: bold; font-size: 16px; background-color: #133C5A; color: #ffffff;">
                {{ $business->name ?? 'Time Salary Report' }}
            </th>
        </tr>
        <tr>
            <th colspan="9" style="text-align: center; font-size: 11px; background-color: #f1f5f9; color: #475569;">
                Time-Based Salary Details &bull; Period: {{ \Carbon\Carbon::parse($month . '-01')->format('M-Y') }} &bull; Component: {{ $componentName }} &bull; Location: {{ $locationName }} &bull; Department: {{ $departmentName }}
            </th>
        </tr>
        <tr style="background-color: #e2e8f0; font-weight: bold; text-align: center;">
            <th style="padding: 6px; font-weight: bold; width: 40px;">SN</th>
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE CODE</th>
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE NAME</th>
            <th style="padding: 6px; font-weight: bold;">DEPARTMENT</th>
            <th style="padding: 6px; font-weight: bold;">DESIGNATION</th>
            <th style="padding: 6px; font-weight: bold;">TYPE OF PAYMENT</th>
            <th style="padding: 6px; font-weight: bold; text-align: right;">RATE (INR)</th>
            <th style="padding: 6px; font-weight: bold; text-align: right;">HOURS</th>
            <th style="padding: 6px; font-weight: bold; text-align: right;">AMOUNT (INR)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($formattedRecords as $index => $rec)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ $rec->employee_code }}</td>
                <td>{{ $rec->employee_name }}</td>
                <td>{{ $rec->department }}</td>
                <td>{{ $rec->designation }}</td>
                <td>{{ $rec->type_of_payment }}</td>
                <td style="text-align: right;">{{ number_format((float)$rec->rate, 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format((float)$rec->hours, 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: 600;">{{ number_format((float)$rec->amount, 2, '.', '') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center; color: #64748b; padding: 12px;">No records found for the selected period.</td>
            </tr>
        @endforelse
    </tbody>
    @if(count($formattedRecords) > 0)
    <tfoot>
        <tr style="font-weight: bold; background-color: #f1f5f9;">
            <td colspan="7" style="text-align: right; font-weight: bold; padding: 6px;">TOTAL:</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totalHours, 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold; color: #133C5A;">{{ number_format($totalAmount, 2, '.', '') }}</td>
        </tr>
    </tfoot>
    @endif
</table>
