<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyAttendanceExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    protected array $reportData;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Employee Code',
            'Employee Name',
            'Department',
            'Location',
            'Shift',
            'Status',
            'First In Time',
            'First In Source',
            'First In Location',
            'Last Out Time',
            'Last Out Source',
            'Last Out Location',
            'Total Work Time',
            'Late By',
            'Punch Logs',
        ];
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->reportData as $row) {
            $emp = $row['employee'];
            $wp = $emp->workProfiles->first() ?? $emp->currentWorkProfile;

            $rows[] = [
                $row['date'] ?? '-',
                $emp->employee_code ?? '-',
                trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')),
                $wp && $wp->department ? $wp->department->name : '-',
                $wp && $wp->location ? $wp->location->name : '-',
                $row['shift'] ?? 'Morning Shift (09:30 - 18:30)',
                $row['status'] ?? 'Absent',
                $row['first_in_time'] ?? '-',
                $row['first_in_type'] ?? '-',
                $row['first_in_location'] ?? '-',
                $row['last_out_time'] ?? '-',
                $row['last_out_type'] ?? '-',
                $row['last_out_location'] ?? '-',
                $row['total_work_time'] ?? '-',
                $row['late_by'] ?? '-',
                $row['punches_log'] ?? '-',
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '133C5A']
                ],
            ],
        ];
    }
}
