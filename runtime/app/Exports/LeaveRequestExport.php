<?php

namespace App\Exports;

use App\Models\LeaveRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LeaveRequestExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return LeaveRequest::with(['employee', 'leaveType'])->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Request #',
            'Employee Code',
            'Employee Name',
            'Biometric Code',
            'Leave Type',
            'Start Date',
            'End Date',
            'Total Days',
            'Reason',
            'Status',
            'Admin Remark',
            'Created At',
        ];
    }

    public function map($request): array
    {
        return [
            $request->id,
            $request->employee->employee_code ?? '',
            ($request->employee->first_name ?? '') . ' ' . ($request->employee->last_name ?? ''),
            $request->employee->biometric_id ?? '',
            $request->leaveType->name ?? 'N/A',
            \Carbon\Carbon::parse($request->start_date)->format('d-M-Y'),
            \Carbon\Carbon::parse($request->end_date)->format('d-M-Y'),
            $request->total_days,
            $request->reason,
            ucfirst($request->status),
            $request->admin_remark,
            \Carbon\Carbon::parse($request->created_at)->format('d-M-Y H:i:s'),
        ];
    }
}
