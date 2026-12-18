<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacultyDirectorySeeder extends Seeder
{
    public function run(): void
    {
        $facultyRecords = [
            ['name' => 'Dr. Vivek Tomar', 'designation' => 'Director', 'department_code' => 'PCL', 'qualification' => 'M. Pharm., PhD', 'specialization' => 'Pharmacology', 'experience_years' => 20, 'photo' => 'assets/faculty/dr_vivek_tomar.png'],
            ['name' => 'Dr. Jitendra Singh Chaudhary', 'designation' => 'HOD', 'department_code' => 'PHC', 'qualification' => 'M. Pharm., PhD', 'specialization' => 'Pharmaceutics', 'experience_years' => 19, 'photo' => 'assets/faculty/dr_jitendra_singh.jpg'],
            ['name' => 'Mr. Rohit Verma', 'designation' => 'Associate Professor & Coordinator', 'department_code' => 'PCL', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmacology', 'experience_years' => 12, 'photo' => 'assets/faculty/rohit_verma.jpg'],
            ['name' => 'Dr. Dilip Kumar Chanchal', 'designation' => 'Asso. Prof', 'department_code' => null, 'qualification' => 'M. Pharm., PhD', 'specialization' => 'Pharmacognosy', 'experience_years' => 11, 'photo' => 'assets/faculty/dr_dilip_kumar_chanchal.jpg'],
            ['name' => 'Mrs. Deepti Chourasia', 'designation' => 'Asso. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 18, 'photo' => 'assets/faculty/deepti_chourasia.jpg'],
            ['name' => 'Prathavi Chandra Shakya', 'designation' => 'Asst. Prof', 'department_code' => null, 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmacognosy', 'experience_years' => 11, 'photo' => 'assets/faculty/prathavi_shakya.jpg'],
            ['name' => 'Ankit Tiwari', 'designation' => 'Asst. Prof', 'department_code' => null, 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmachemistry', 'experience_years' => 4, 'photo' => 'assets/faculty/ankit_tiwari.jpg'],
            ['name' => 'Shivam', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 1, 'photo' => 'assets/faculty/shivam.jpg'],
            ['name' => 'Nikita Yadav', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 1, 'photo' => 'assets/faculty/nikita_yadav.jpg'],
            ['name' => 'Akash Vishwkarma', 'designation' => 'Asst. Prof', 'department_code' => 'PCL', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmacology', 'experience_years' => 1, 'photo' => 'assets/faculty/akash_vishwkarma.jpg'],
            ['name' => 'Deepika Shakya', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 5, 'photo' => 'assets/faculty/deepika_shakya.jpg'],
            ['name' => 'Dr. Simant Sharma', 'designation' => 'Professor', 'department_code' => null, 'qualification' => 'M. Pharm., PhD', 'specialization' => 'Pharmachemistry', 'experience_years' => 19, 'photo' => 'assets/faculty/dr_simant_sharma.jpg'],
            ['name' => 'Dr. Rahul Pant', 'designation' => 'Professor', 'department_code' => null, 'qualification' => 'M. Pharm., PhD', 'specialization' => 'Pharmacognosy', 'experience_years' => 15, 'photo' => 'assets/faculty/dr_rahul_pant.jpg'],
            ['name' => 'Vijay Namdev', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 4, 'photo' => 'assets/faculty/vijay_namdev.jpg'],
            ['name' => 'Neetesh Jain', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 4, 'photo' => 'assets/faculty/neetesh_jain.jpg'],
            ['name' => 'Urvarshi Khare', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 6, 'photo' => 'assets/faculty/urvarshi_khare.jpg'],
            ['name' => 'Shazadi Zehra', 'designation' => 'Asst. Prof', 'department_code' => 'PCL', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmacology', 'experience_years' => 4, 'photo' => 'assets/faculty/shazadi_zehra.jpg'],
            ['name' => 'Neha Khan', 'designation' => 'Asso. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 11, 'photo' => 'assets/faculty/neha_khan.jpg'],
            ['name' => 'Nisha Nandini Rajak', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 7, 'photo' => 'assets/faculty/nisha_rajak.jpg'],
            ['name' => 'Saurabh', 'designation' => 'Asst. Prof', 'department_code' => null, 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmacognosy', 'experience_years' => 11, 'photo' => 'assets/faculty/saurabh.jpg'],
            ['name' => 'Rashi Jain', 'designation' => 'Asso. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 11, 'photo' => 'assets/faculty/rashi_jain.jpg'],
            ['name' => 'Sakshi Tiwari', 'designation' => 'Asst. Prof', 'department_code' => 'PHC', 'qualification' => 'M. Pharm.', 'specialization' => 'Pharmaceutics', 'experience_years' => 5, 'photo' => 'assets/faculty/sakshi_tiwari.jpg'],
        ];

        DB::transaction(function () use ($facultyRecords): void {
            Employee::whereIn('employee_code', [
                'PIMR-PH-001',
                'PIMR-PH-002',
                'PIMR-PH-003',
                'PIMR-PH-004',
            ])->update(['is_active' => false]);

            $departmentIds = Department::whereIn('dept_code', ['PHC', 'PCL'])
                ->pluck('id', 'dept_code');

            foreach ($facultyRecords as $index => $faculty) {
                Employee::updateOrCreate(
                    ['employee_code' => sprintf('ACTT-PH-%03d', $index + 1)],
                    [
                        'user_id' => null,
                        'location_id' => null,
                        'department_id' => $faculty['department_code'] === null
                            ? null
                            : $departmentIds->get($faculty['department_code']),
                        'role_id' => null,
                        'name' => $faculty['name'],
                        'staff_type' => 'teaching',
                        'designation' => $faculty['designation'],
                        'qualification' => $faculty['qualification'],
                        'specialization' => $faculty['specialization'],
                        'experience_years' => $faculty['experience_years'],
                        'photo' => $faculty['photo'],
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}
