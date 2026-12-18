<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TravelRegisterExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    protected array $reportData;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
    }

    public function headings(): array
    {
        return [
            'Employee Code',
            'Employee Name',
            'Business Unit',
            'Location',
            'Department',
            'Visits',
            'Travels',
            'Submitted Distance / Exp',
            'Approved Distance / Exp',
            'Amount',
        ];
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->reportData as $row) {
            $emp = $row['employee'];
            $wp = $emp->workProfiles->first() ?? $emp->currentWorkProfile;

            $rows[] = [
                $emp->employee_code ?? '-',
                trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')),
                $wp && $wp->businessUnit ? $wp->businessUnit->unit_name : '-',
                $wp && $wp->location ? $wp->location->name : '-',
                $wp && $wp->department ? $wp->department->name : '-',
                $row['visits'] ?? 0,
                $row['travels'] ?? '0.00 km',
                $row['submitted'] ?? '0.00 km',
                $row['approved'] ?? '0.00 km',
                $row['amount'] ?? '₹ 0.00',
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
