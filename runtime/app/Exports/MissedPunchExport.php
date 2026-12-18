<?php

namespace App\Exports;

use App\Models\MissingPunchRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MissedPunchExport implements FromCollection, WithHeadings, WithMapping
{
    protected $requests;

    public function __construct($requests = null)
    {
        $this->requests = $requests;
    }

    public function collection()
    {
        if ($this->requests) {
            return $this->requests;
        }
        return MissingPunchRequest::with(['employee.employee.profile'])->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Request #',
            'Employee Code',
            'Employee Name',
            'Biometric Code',
            'Request Type',
            'Attendance Date',
            'Requested Punch In',
            'Requested Punch Out',
            'Reason',
            'Status',
            'Admin Remark',
            'Created At',
        ];
    }

    public function map($request): array
    {
        $emp = $request->employee->employee ?? null;
        $empCode = $emp->employee_code ?? ($request->employee->email ?? '');
        $empName = $emp ? trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) : ($request->employee->name ?? 'N/A');
        $biometricCode = $emp->profile->biometric_code ?? ($emp->employee_code ?? 'N/A');

        return [
            $request->id,
            $empCode,
            $empName,
            $biometricCode,
            ucfirst($request->request_type ?? 'Missed Punch'),
            $request->attendance_date ? \Carbon\Carbon::parse($request->attendance_date)->format('d-M-Y') : '',
            $request->requested_punch_in ? \Carbon\Carbon::parse($request->requested_punch_in)->format('H:i:s') : '',
            $request->requested_punch_out ? \Carbon\Carbon::parse($request->requested_punch_out)->format('H:i:s') : '',
            $request->reason ?? '',
            ucfirst($request->status ?? 'Open'),
            $request->admin_remark ?? '',
            $request->created_at ? \Carbon\Carbon::parse($request->created_at)->format('d-M-Y H:i:s') : '',
        ];
    }
}
