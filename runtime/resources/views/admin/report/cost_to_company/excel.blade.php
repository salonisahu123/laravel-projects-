<table border="1">
    <thead>
        <tr>
            <th colspan="16" style="text-align: center; font-weight: bold; font-size: 16px; background-color: #133C5A; color: #ffffff;">
                {{ $business->name ?? 'Cost To Company Report' }}
            </th>
        </tr>
        <tr>
            <th colspan="16" style="text-align: center; font-size: 12px; background-color: #f1f5f9; color: #475569;">
                Cost To Company (CTC) Statement &bull; Generated on {{ date('d-M-Y H:i A') }}
            </th>
        </tr>
        <tr style="background-color: #e2e8f0; font-weight: bold; text-align: center;">
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE CODE</th>
            <th style="padding: 6px; font-weight: bold;">EMPLOYEE NAME</th>
            <th style="padding: 6px; font-weight: bold;">DESIGNATION</th>
            <th style="padding: 6px; font-weight: bold;">DEPARTMENT</th>
            <th style="padding: 6px; font-weight: bold;">LOCATION</th>
            <th style="padding: 6px; font-weight: bold;">REV. DATE</th>
            <th style="padding: 6px; font-weight: bold;">BASIC</th>
            <th style="padding: 6px; font-weight: bold;">HRA</th>
            <th style="padding: 6px; font-weight: bold;">ALLOWANCES</th>
            <th style="padding: 6px; font-weight: bold;">GROSS SALARY</th>
            <th style="padding: 6px; font-weight: bold;">PF (EMPLOYER)</th>
            <th style="padding: 6px; font-weight: bold;">ESI (EMPLOYER)</th>
            <th style="padding: 6px; font-weight: bold;">PT</th>
            <th style="padding: 6px; font-weight: bold;">TDS</th>
            <th style="padding: 6px; font-weight: bold;">NET SALARY</th>
            <th style="padding: 6px; font-weight: bold;">CTC</th>
        </tr>
    </thead>
    <tbody>
        @foreach($exportData as $data)
            @php
                $emp = $data['employee'];
                $rev = $data['revision'];
                $wp = $emp->currentWorkProfile ?: $emp->workProfiles->first();
                $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
                $dept = optional(optional($wp)->department)->name ?? $emp->department ?? '-';
                $loc = optional(optional($wp)->location)->name ?? '-';
            @endphp
            <tr>
                <td style="text-align: center;">{{ $emp->employee_code }}</td>
                <td>{{ $emp->first_name }} {{ $emp->last_name }}</td>
                <td>{{ $desig }}</td>
                <td>{{ $dept }}</td>
                <td>{{ $loc }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($rev->effective_from)->format('d-M-Y') }}</td>
                <td style="text-align: right;">{{ number_format($rev->basic_salary, 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($rev->hra, 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($rev->allowances, 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: 600;">{{ number_format($rev->gross_salary, 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($rev->pf, 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($rev->esi, 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($rev->pt, 2, '.', '') }}</td>
                <td style="text-align: right;">{{ number_format($rev->tds, 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: 600;">{{ number_format($rev->net_salary, 2, '.', '') }}</td>
                <td style="text-align: right; font-weight: 700; color: #133C5A;">{{ number_format($rev->ctc, 2, '.', '') }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="font-weight: bold; background-color: #f1f5f9;">
            <td colspan="6" style="text-align: right; font-weight: bold; padding: 6px;">TOTAL:</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['basic'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['hra'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['allowances'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['gross'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['pf'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['esi'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['pt'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['tds'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($totals['net'], 2, '.', '') }}</td>
            <td style="text-align: right; font-weight: bold; color: #133C5A;">{{ number_format($totals['ctc'], 2, '.', '') }}</td>
        </tr>
    </tfoot>
</table>
