<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\Department;
use App\Models\MaternityLeavePolicy;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BusinessSetupSeeder extends Seeder
{
    public function run()
    {
        $filePath = base_path('COMAPNY.xlsx');
        if (!file_exists($filePath)) {
            $this->command->error("Excel file not found at: {$filePath}");
            return;
        }

        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        array_shift($rows); // Skip header

        // Find a default user (Admin)
        $user = User::first();
        if (!$user) {
            $this->command->error("No users found in database to assign businesses to.");
            return;
        }

        foreach ($rows as $row) {
            if (empty($row[1])) continue;

            $businessName = trim($row[1]);
            $brand = trim($row[2]);
            $departmentName = trim($row[3]);
            $salaryCreateBy = trim($row[4]);
            $gstin = trim($row[5]);
            $mobileNo = trim($row[6]);

            // Create or Get Business
            $business = Business::firstOrCreate(
                ['business_name' => $businessName],
                [
                    'user_id' => $user->id,
                    'pan_number' => "", // PAN is max 10 chars, GSTIN is 15.
                    'address' => "",
                    'city' => "",
                    'pincode' => "",
                    'state' => "",
                    'district' => 'Indore', // Default
                    'business_constitution' => "",
                    'current_step' => 1,
                    'is_completed' => 0,
                    'status' => 'draft',
                ]
            );

            if ($business->wasRecentlyCreated) {
                $this->command->info("Created Business: {$businessName}");
                
                // Seed default maternity leave policies
                $childTypes = array_keys(MaternityLeavePolicy::CHILD_TYPES ?? [
                    'Single Child' => 'Single Child', 
                    'Twins/Multiple' => 'Twins/Multiple',
                    'Adoption (Below 3 months)' => 'Adoption (Below 3 months)',
                    'Commissioning Mother' => 'Commissioning Mother',
                    'Miscarriage' => 'Miscarriage',
                    'Tubectomy' => 'Tubectomy',
                    'Illness arising out of Pregnancy' => 'Illness arising out of Pregnancy'
                ]);
                foreach ($childTypes as $type) {
                    MaternityLeavePolicy::firstOrCreate([
                        'business_id' => $business->id,
                        'child_type'  => $type,
                    ], [
                        'user_id'     => $user->id,
                        'created_by'  => $user->id,
                    ]);
                }
            }

            // Process Departments. If it contains "&", split it.
            $departments = explode('&', $departmentName);
            foreach ($departments as $dept) {
                $dept = trim($dept);
                if (empty($dept)) continue;

                $department = Department::firstOrCreate(
                    [
                        'business_id' => $business->id,
                        'name' => $dept
                    ],
                    [
                        'user_id' => $user->id,
                        'is_default' => 0
                    ]
                );
                
                if ($department->wasRecentlyCreated) {
                    $this->command->info("Created Department: {$dept} for {$businessName}");
                }
            }
        }
        $this->command->info("Business Setup Seeder Completed successfully.");
    }
}
