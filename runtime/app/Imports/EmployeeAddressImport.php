<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\EmployeeAddress;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EmployeeAddressImport implements ToCollection, WithHeadingRow
{
    public $successCount = 0;
    public $errorCount = 0;
    public $errors = [];

    public function collection(Collection $rows)
    {
        $businessId = Auth::user()->active_business_id;

        foreach ($rows as $index => $row) {
            // The row keys are lowercased and spaces are replaced by underscores by WithHeadingRow
            // "Employee Code" -> "employee_code"
            
            $employeeCode = trim($row['employee_code'] ?? '');
            $type = strtolower(trim($row['type'] ?? ''));
            
            // Log missing code or type
            if (empty($employeeCode) || empty($type)) {
                // If it's a completely empty row, just skip
                if (empty(array_filter($row->toArray()))) {
                    continue;
                }
                $this->errorCount++;
                $this->errors[] = "Row " . ($index + 2) . ": Missing required fields (Employee Code or Type).";
                continue;
            }

            if (!in_array($type, ['permanent', 'current'])) {
                $this->errorCount++;
                $this->errors[] = "Row " . ($index + 2) . ": Invalid Type '$type'. Must be 'permanent' or 'current'.";
                continue;
            }

            // Check if employee exists
            $employee = Employee::where('employee_code', $employeeCode)
                ->where('business_id', $businessId)
                ->first();

            if (!$employee) {
                $this->errorCount++;
                $this->errors[] = "Row " . ($index + 2) . ": Employee code '$employeeCode' not found.";
                continue;
            }

            // 'address_line_1', 'address_line_2', 'city', 'state', 'country', 'zipcode'
            $address1 = trim($row['address_line_1'] ?? trim($row['address1'] ?? ''));
            $address2 = trim($row['address_line_2'] ?? trim($row['address2'] ?? ''));
            $city = trim($row['city'] ?? '');
            $state = trim($row['state'] ?? '');
            $country = trim($row['country'] ?? '');
            $zipcode = trim($row['zipcode'] ?? '');

            // Update or create address
            EmployeeAddress::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'type' => $type,
                ],
                [
                    'address1' => $address1,
                    'address2' => $address2,
                    'city' => $city,
                    'state' => $state,
                    'country' => $country,
                    'zipcode' => $zipcode,
                ]
            );

            $this->successCount++;
        }
    }
}
