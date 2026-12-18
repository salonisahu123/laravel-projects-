<?php

namespace App\Exports;

use App\Models\Employee;
use App\Models\SalaryComponent;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalaryVariableExport implements FromCollection, WithHeadings
{
    protected $components;

    public function __construct()
    {
        $this->components = SalaryComponent::where('active', true)->get();
    }

    public function collection()
    {
        $employees = Employee::with('currentWorkProfile.designation')->get();
        
        $data = collect();
        $sn = 1;
        foreach ($employees as $emp) {
            $row = [
                'sn' => $sn++,
                'employee_code' => $emp->employee_code,
                'employee_name' => $emp->first_name . ' ' . $emp->last_name,
                'designation' => $emp->currentWorkProfile->designation->name ?? '',
            ];
            
            // Add an empty column for each component
            foreach ($this->components as $comp) {
                $row[$comp->name] = '';
            }

            $data->push($row);
        }
        
        return $data;
    }

    public function headings(): array
    {
        $headings = [
            'SN',
            'Code',
            'Employe Name',
            'Designation'
        ];

        foreach ($this->components as $comp) {
            $headings[] = $comp->name;
        }

        return $headings;
    }
}
