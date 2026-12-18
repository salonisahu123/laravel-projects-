<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\EmployeeSalaryVariable;
use App\Models\SalaryComponent;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SalaryVariableImport implements ToCollection, WithHeadingRow
{
    protected $payrollMonth;
    protected $overwrite;
    protected $isArrear;
    protected $components;

    public function __construct($payrollMonth, $overwrite, $isArrear)
    {
        $this->payrollMonth = $payrollMonth;
        $this->overwrite = $overwrite;
        $this->isArrear = $isArrear;
        // Fetch components and map their lowercase name (from excel headers) to their ID
        $this->components = SalaryComponent::where('active', true)->get()->keyBy(function ($item) {
            return strtolower($item->name); // Heading row parses headers into lowercase slug/keys usually, or we match manually
        });
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $employeeCode = $row['code'] ?? null;
            if (!$employeeCode) continue;

            $employee = Employee::where('employee_code', $employeeCode)->first();
            if (!$employee) continue;

            // Iterate over all active components we mapped
            foreach ($this->components as $headerName => $component) {
                // Maatwebsite Excel by default slugifies headers: 'Employe Name' -> 'employe_name'
                // 'Bonus' -> 'bonus'. We use a slugified version for matching.
                $headerKey = \Illuminate\Support\Str::slug($headerName, '_');
                
                if (!isset($row[$headerKey])) {
                    // Try exact lowercase if slug doesn't match
                    $headerKey = strtolower($headerName);
                }

                if (isset($row[$headerKey]) && $row[$headerKey] !== '' && is_numeric($row[$headerKey])) {
                    $amount = $row[$headerKey];

                    if ($this->overwrite) {
                        EmployeeSalaryVariable::where('employee_id', $employee->id)
                            ->where('salary_component_id', $component->id)
                            ->where('payroll_month', $this->payrollMonth)
                            ->where('is_arrear', $this->isArrear)
                            ->delete();
                    }

                    $variable = EmployeeSalaryVariable::firstOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'salary_component_id' => $component->id,
                            'payroll_month' => $this->payrollMonth,
                            'is_arrear' => $this->isArrear
                        ],
                        [
                            'business_id' => $employee->business_id ?? 1,
                            'amount' => 0
                        ]
                    );

                    $variable->details()->create([
                        'amount' => $amount,
                        'comments' => 'Bulk Import'
                    ]);

                    // Recalculate parent total
                    $total = $variable->details()->sum('amount');
                    $variable->update([
                        'amount' => $total,
                        'is_arrear' => $this->isArrear
                    ]);
                }
            }
        }
    }
}
