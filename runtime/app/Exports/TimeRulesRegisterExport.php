<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TimeRulesRegisterExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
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
            'Shift Timing',
            'Actual Timing',
            'Rule #',
            'Hit #',
            'Description',
        ];
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->reportData as $empGroup) {
            $emp = $empGroup['employee'];
            $empCode = $emp->employee_code ?? '-';
            $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));

            if (empty($empGroup['hits'])) {
                $rows[] = [
                    $empCode,
                    $empName,
                    '-',
                    '-',
                    '-',
                    '-',
                    '-',
                    'No hits',
                ];
            } else {
                foreach ($empGroup['hits'] as $hit) {
                    $rows[] = [
                        $empCode,
                        $empName,
                        $hit['date'] ?? '-',
                        str_replace("\n", " ", $hit['shift'] ?? '-'),
                        $hit['actual'] ?? '-',
                        $hit['rule_id'] ?? '-',
                        $hit['hit'] ?? '-',
                        $hit['desc'] ?? '-',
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
