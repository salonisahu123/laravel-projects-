<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="text-align: center; font-weight: bold; font-size: 16px; background-color: #133C5A; color: #ffffff;">
                {{ $business->name ?? 'Leave Encashment Report' }}
            </th>
        </tr>
        <tr>
            <th colspan="7" style="text-align: center; font-size: 11px; background-color: #f1f5f9; color: #475569;">
                Leave Encashment Details &bull; Period: {{ \Carbon\Carbon::parse($month . '-01')->format('M-Y') }} &bull; Location: {{ $locationName }} &bull; Department: {{ $departmentName }} &bull; Cost Center: {{ $costCenterName }}
            </th>
        </tr>
        <tr style="background-color: #e2e8f0; font-weight: bold; text-align: center;">
            <th style="padding: 6px; font-weight: bold; width: 40px;">SN</th>
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE CODE</th>
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE NAME</th>
            <th style="padding: 6px; font-weight: bold;">DEPARTMENT</th>
            <th style="padding: 6px; font-weight: bold;">POSITION</th>
            <th style="padding: 6px; font-weight: bold;">DESCRIPTION</th>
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
                <td>{{ $rec->position }}</td>
                <td>{{ $rec->description }}</td>
                <td style="text-align: right; font-weight: 600;">{{ number_format((float)$rec->amount, 2, '.', '') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #64748b; padding: 12px;">No records found for the selected period.</td>
            </tr>
        @endforelse
    </tbody>
    @if(count($formattedRecords) > 0)
    <tfoot>
        <tr style="font-weight: bold; background-color: #f1f5f9;">
            <td colspan="6" style="text-align: right; font-weight: bold; padding: 6px;">TOTAL:</td>
            <td style="text-align: right; font-weight: bold; color: #133C5A;">{{ number_format($totalAmount, 2, '.', '') }}</td>
        </tr>
    </tfoot>
    @endif
</table>
