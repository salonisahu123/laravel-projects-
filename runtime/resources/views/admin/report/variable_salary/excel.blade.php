<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="text-align: center; font-weight: bold; font-size: 16px; background-color: #133C5A; color: #ffffff;">
                {{ $business->name ?? 'Variable Salary Report' }}
            </th>
        </tr>
        <tr>
            <th colspan="7" style="text-align: center; font-size: 11px; background-color: #f1f5f9; color: #475569;">
                Variable Salary Details &bull; Period: {{ \Carbon\Carbon::parse($month . '-01')->format('M-Y') }} &bull; Component: {{ $componentName }} &bull; Location: {{ $locationName }} &bull; Department: {{ $departmentName }}
            </th>
        </tr>
        <tr style="background-color: #e2e8f0; font-weight: bold; text-align: center;">
            <th style="padding: 6px; font-weight: bold; width: 40px;">SN</th>
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE CODE</th>
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE NAME</th>
            <th style="padding: 6px; font-weight: bold;">DEPARTMENT</th>
            <th style="padding: 6px; font-weight: bold;">DESIGNATION</th>
            <th style="padding: 6px; font-weight: bold;">COMPONENT</th>
            <th style="padding: 6px; font-weight: bold; text-align: right;">AMOUNT (INR)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($records as $index => $rec)
            @php
                $emp = $rec->employee;
                $wp = optional($emp)->currentWorkProfile;
                $desig = optional(optional($wp)->designation)->name ?? optional($emp)->designation ?? '-';
                $dept = optional(optional($wp)->department)->name ?? optional($emp)->department ?? '-';
            @endphp
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ optional($emp)->employee_code }}</td>
                <td>{{ optional($emp)->first_name }} {{ optional($emp)->last_name }}</td>
                <td>{{ $dept }}</td>
                <td>{{ $desig }}</td>
                <td>{{ optional($rec->salaryComponent)->name ?? 'Variable' }}</td>
                <td style="text-align: right; font-weight: 600;">{{ number_format((float)$rec->amount, 2, '.', '') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #64748b; padding: 12px;">No records found for the selected period.</td>
            </tr>
        @endforelse
    </tbody>
    @if(count($records) > 0)
    <tfoot>
        <tr style="font-weight: bold; background-color: #f1f5f9;">
            <td colspan="6" style="text-align: right; font-weight: bold; padding: 6px;">TOTAL:</td>
            <td style="text-align: right; font-weight: bold; color: #133C5A;">{{ number_format($totalAmount, 2, '.', '') }}</td>
        </tr>
    </tfoot>
    @endif
</table>
