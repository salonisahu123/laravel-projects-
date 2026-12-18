<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class AttendanceRegisterExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    protected array $reportData;
    protected array $dates;
    protected bool $showSummary;
    protected bool $showPunches;
    protected bool $showStrikes;

    public function __construct(array $reportData, array $dates, bool $showSummary = true, bool $showPunches = false, bool $showStrikes = false)
    {
        $this->reportData = $reportData;
        $this->dates = $dates;
        $this->showSummary = $showSummary;
        $this->showPunches = $showPunches;
        $this->showStrikes = $showStrikes;
    }

    public function headings(): array
    {
        $headers = [
            'SN',
            'EMPLOYEE',
            'EMP CODE',
            'LOCATION',
            'DEPARTMENT',
            'DESIGNATION',
        ];

        foreach ($this->dates as $date) {
            $cDate = Carbon::parse($date);
            $headers[] = strtoupper($cDate->format('d-M-Y')) . ' (' . strtoupper($cDate->format('D')) . ')';
        }

        if ($this->showSummary) {
            $headers[] = 'PRESENTS';
            $headers[] = 'ABSENTS';
            $headers[] = 'WEEK OFFS';
            $headers[] = 'HOLIDAYS';
            $headers[] = 'COMP OFF';
            $headers[] = 'CASUAL LEAVE';
            $headers[] = 'UNPAID LEAVE';
            $headers[] = 'TOUR / TRAINING';
            $headers[] = 'PAID DAYS';
        }

        return $headers;
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->reportData as $index => $row) {
            $emp = $row['employee'];
            $empName = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
            $empCode = $emp->employee_code ?? '';
            $loc = $emp->workProfiles->first()?->location?->name ?? '-';
            $dep = $emp->workProfiles->first()?->department?->name ?? ($emp->department ?? '-');
            $desig = $emp->workProfiles->first()?->designation?->name ?? ($emp->designation ?? '-');

            $rowData = [
                $index + 1,
                strtoupper($empName),
                $empCode,
                strtoupper($loc),
                $dep,
                strtoupper($desig),
            ];

            foreach ($this->dates as $date) {
                $dayData = $row['attendance'][$date] ?? null;
                if (!$dayData) {
                    $rowData[] = '-';
                    continue;
                }

                $cell = $dayData['status'];
                if ($dayData['is_late']) {
                    $cell .= ' (LC)';
                }

                if ($this->showPunches && !empty($dayData['punches'])) {
                    $cell .= ' [' . implode(', ', $dayData['punches']) . ']';
                }

                if ($this->showStrikes && $dayData['has_strike']) {
                    $cell .= ' [STRIKE]';
                }

                $rowData[] = $cell;
            }

            if ($this->showSummary) {
                $rowData[] = number_format($row['summary']['present'] ?? 0, 1);
                $rowData[] = number_format($row['summary']['absent'] ?? 0, 1);
                $rowData[] = number_format($row['summary']['week_off'] ?? 0, 1);
                $rowData[] = number_format($row['summary']['holiday'] ?? 0, 1);
                $rowData[] = $row['summary']['comp_off'] ?? 0;
                $rowData[] = $row['summary']['casual_leave'] ?? 0;
                $rowData[] = $row['summary']['unpaid_leave'] ?? 0;
                $rowData[] = $row['summary']['tour_training'] ?? 0;
                $rowData[] = number_format($row['summary']['paid_days'] ?? 0, 2);
            }

            $rows[] = $rowData;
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
                    'startColor' => ['rgb' => '1E293B']
                ],
            ],
        ];
    }
}
