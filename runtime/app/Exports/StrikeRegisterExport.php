<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StrikeRegisterExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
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
            'Date',
            'Shift',
            'Strike',
            'Strike Count',
            'Base Amount',
            'Deduction (Type)',
            'Deduction',
        ];
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->reportData as $empGroup) {
            $emp = $empGroup['employee'];
            $empCode = $emp->employee_code ?? '-';
            $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));

            if (empty($empGroup['strikes'])) {
                $rows[] = [
                    $empCode,
                    $empName,
                    '-',
                    '-',
                    '-',
                    '-',
                    '-',
                    '-',
                    'No strikes recorded',
                ];
            } else {
                foreach ($empGroup['strikes'] as $strike) {
                    $rows[] = [
                        $empCode,
                        $empName,
                        $strike['date'] ?? '-',
                        str_replace("\n", " ", $strike['shift'] ?? '-'),
                        $strike['strike_name'] ?? '-',
                        $strike['strike_count'] ?? '-',
                        $strike['base_amount'] ?? '-',
                        $strike['deduction_type'] ?? '-',
                        $strike['deduction_amount'] ?? '-',
                    ];
                }
            }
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
