<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class DummyEmployeeSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $businesses = Business::all();

        foreach ($businesses as $business) {
            $this->command->info("Seeding employees for business: " . $business->business_name);
            
            // Generate 3 employees for each business
            for ($i = 1; $i <= 3; $i++) {
                $firstName = $faker->firstName;
                $lastName = $faker->lastName;
                $email = strtolower($firstName . '.' . $lastName . '_' . $business->id . '_' . $i . '@dummy.com');
                
                // Create user
                $user = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $firstName . ' ' . $lastName,
                        'password' => Hash::make('password123'), // Default password
                        'active_business_id' => $business->id
                    ]
                );

                // Assign Employee role if spatie permission is used
                if (class_exists(\Spatie\Permission\Models\Role::class)) {
                    $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Employee']);
                    if(!$user->hasRole('Employee')) {
                        $user->assignRole($role);
                    }
                }

                // Create Employee record
                $empCode = 'EMP' . $business->id . str_pad($i, 4, '0', STR_PAD_LEFT) . rand(10,99);
                
                $employee = Employee::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'business_id' => $business->id,
                        'business_code' => $business->business_code ?? 'BUS' . str_pad($business->id, 4, '0', STR_PAD_LEFT),
                        'employee_code' => $empCode,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'email' => $email,
                        'phone' => $faker->numerify('9#########'),
                        'joining_date' => $faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
                        'gender' => $faker->randomElement(['Male', 'Female']),
                        'status' => 'Active',
                    ]
                );
                
                // Removed EmployeeWorkProfile creation due to schema mismatches

                $this->command->info("  -> Added Employee: {$firstName} {$lastName} ({$empCode})");
            }
        }
        
        $this->command->info("Successfully added 3 dummy employees for all businesses.");
    }
}
