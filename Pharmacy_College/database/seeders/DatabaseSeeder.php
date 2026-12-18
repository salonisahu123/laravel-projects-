<?php

namespace Database\Seeders;

use App\Models\AdmissionEnquiry;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Group;
use App\Models\LabItem;
use App\Models\LibraryBook;
use App\Models\Location;
use App\Models\NoticeEvent;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $rolesData = [
            ['name' => 'Super Admin / Principal', 'slug' => 'super-admin'],
            ['name' => 'Head of Department (HOD)', 'slug' => 'hod'],
            ['name' => 'Faculty', 'slug' => 'faculty'],
            ['name' => 'Lab Assistant', 'slug' => 'lab-assistant'],
            ['name' => 'Admission Counselor', 'slug' => 'admission-counselor'],
            ['name' => 'Librarian', 'slug' => 'librarian'],
            ['name' => 'Student', 'slug' => 'student'],
        ];

        $roles = [];
        foreach ($rolesData as $r) {
            $roles[$r['slug']] = Role::updateOrCreate(['slug' => $r['slug']], $r);
        }

        // 2. Permissions
        $modules = ['location', 'department', 'role', 'employee', 'group', 'course', 'student', 'enquiry', 'lab', 'library', 'task', 'ticket', 'notice'];
        $actions = ['view_all', 'view_own', 'add', 'edit', 'delete'];
        $allPerms = [];
        foreach ($modules as $mod) {
            foreach ($actions as $act) {
                $slug = "{$mod}_{$act}";
                $allPerms[] = Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'module' => $mod,
                        'action' => $act,
                        'name' => ucfirst($mod).' '.ucwords(str_replace('_', ' ', $act)),
                    ]
                );
            }
        }
        $roles['super-admin']->permissions()->sync(collect($allPerms)->pluck('id'));

        // 3. Default Principal / Super Admin User (PIMR Bhopal)
        $admin = User::updateOrCreate(
            ['email' => 'admin@pimrbhopal.ac.in'],
            [
                'role_id' => $roles['super-admin']->id,
                'user_type' => 'admin',
                'name' => 'Dr. Reenu Yadav',
                'mobile' => '+91 755 2750000',
                'address' => 'Kokta Bypass Road, Raisen Road, Bhopal, MP - 462022',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // 4. PIMR Bhopal Campus & Pharmacy Lab Locations
        $mainBlock = Location::updateOrCreate(
            ['code' => 'PIMR-PHARM-BLK'],
            ['user_id' => $admin->id, 'name' => 'PIMR Pharmacy Academic Block', 'location_type' => 'campus_block', 'capacity' => 500]
        );

        $locationDefs = [
            ['code' => 'LAB-PHC-01', 'name' => 'Pharmaceutics Laboratory', 'location_type' => 'laboratory', 'capacity' => 40],
            ['code' => 'LAB-PCL-01', 'name' => 'Pharmacology Laboratory', 'location_type' => 'laboratory', 'capacity' => 35],
            ['code' => 'LAB-PCH-01', 'name' => 'Pharmaceutical Chemistry Laboratory', 'location_type' => 'laboratory', 'capacity' => 40],
            ['code' => 'LAB-PCG-01', 'name' => 'Pharmacognosy Laboratory', 'location_type' => 'laboratory', 'capacity' => 35],
            ['code' => 'LAB-ANA-01', 'name' => 'Pharmaceutical Analysis Laboratory', 'location_type' => 'laboratory', 'capacity' => 40],
            ['code' => 'LAB-HAP-01', 'name' => 'Human Anatomy and Physiology', 'location_type' => 'laboratory', 'capacity' => 35],
            ['code' => 'LAB-BCH-01', 'name' => 'Biochemistry/Biotechnology', 'location_type' => 'laboratory', 'capacity' => 35],
            ['code' => 'LAB-MCH-01', 'name' => 'Machine Room', 'location_type' => 'laboratory', 'capacity' => 30],
            ['code' => 'LAB-CIR-01', 'name' => 'Instrumentation Laboratory', 'location_type' => 'laboratory', 'capacity' => 25],
            ['code' => 'LAB-PRC-01', 'name' => 'Computer Laboratory', 'location_type' => 'laboratory', 'capacity' => 45],
            ['code' => 'LIB-DIG-01', 'name' => 'PIMR Central Digital Library', 'location_type' => 'library', 'capacity' => 150],
        ];
        $locMap = ['main' => $mainBlock];
        foreach ($locationDefs as $l) {
            $locMap[$l['code']] = Location::updateOrCreate(['code' => $l['code']], array_merge($l, ['user_id' => $admin->id]));
        }

        // 5. Pharmacy Departments
        $deptDefs = [
            ['dept_code' => 'PHC', 'dept_name' => 'Pharmaceutics', 'loc' => 'LAB-PHC-01'],
            ['dept_code' => 'PCH', 'dept_name' => 'Pharmaceutical Chemistry & Analysis', 'loc' => 'LAB-PCH-01'],
            ['dept_code' => 'PCL', 'dept_name' => 'Pharmacology', 'loc' => 'LAB-PCL-01'],
            ['dept_code' => 'PCG', 'dept_name' => 'Pharmacognosy & Biotechnology', 'loc' => 'LAB-PCG-01'],
            ['dept_code' => 'PHP', 'dept_name' => 'Pharmacy Practice', 'loc' => 'LAB-PRC-01'],
        ];
        $departments = [];
        foreach ($deptDefs as $d) {
            $departments[$d['dept_code']] = Department::updateOrCreate(
                ['dept_code' => $d['dept_code']],
                [
                    'user_id' => $admin->id,
                    'location_id' => $locMap[$d['loc']]->id,
                    'dept_name' => $d['dept_name'],
                    'status' => true,
                ]
            );
        }

        // 6. Faculty & Staff
        $facultyDefs = [
            [
                'employee_code' => 'PIMR-PH-001',
                'name' => 'Dr. Reenu Yadav',
                'email' => 'principal.pharmacy@pimrbhopal.ac.in',
                'phone' => '9826011001',
                'staff_type' => 'teaching',
                'designation' => 'Principal & Professor',
                'qualification' => 'M.Pharm, Ph.D.',
                'specialization' => 'Pharmaceutics',
                'dept' => 'PHC',
                'role' => 'super-admin',
                'pci_faculty_id' => 'PCI-MP-10421',
                'experience_years' => 16,
                'publications' => 42,
                'patents' => 4,
            ],
            [
                'employee_code' => 'PIMR-PH-002',
                'name' => 'Dr. Arvind Sharma',
                'email' => 'arvind.sharma@pimrbhopal.ac.in',
                'phone' => '9826011002',
                'staff_type' => 'teaching',
                'designation' => 'Associate Professor & HOD',
                'qualification' => 'M.Pharm, Ph.D.',
                'specialization' => 'Pharmaceutical Chemistry',
                'dept' => 'PCH',
                'role' => 'hod',
                'pci_faculty_id' => 'PCI-MP-11805',
                'experience_years' => 11,
                'publications' => 24,
                'patents' => 2,
            ],
            [
                'employee_code' => 'PIMR-PH-003',
                'name' => 'Prof. Neha Tiwari',
                'email' => 'neha.tiwari@pimrbhopal.ac.in',
                'phone' => '9826011003',
                'staff_type' => 'teaching',
                'designation' => 'Assistant Professor',
                'qualification' => 'M.Pharm',
                'specialization' => 'Pharmacology',
                'dept' => 'PCL',
                'role' => 'faculty',
                'pci_faculty_id' => 'PCI-MP-14210',
                'experience_years' => 6,
                'publications' => 11,
                'patents' => 0,
            ],
            [
                'employee_code' => 'PIMR-PH-004',
                'name' => 'Prof. Saurabh Patel',
                'email' => 'saurabh.patel@pimrbhopal.ac.in',
                'phone' => '9826011004',
                'staff_type' => 'teaching',
                'designation' => 'Assistant Professor',
                'qualification' => 'M.Pharm',
                'specialization' => 'Pharmacognosy',
                'dept' => 'PCG',
                'role' => 'faculty',
                'pci_faculty_id' => 'PCI-MP-14908',
                'experience_years' => 5,
                'publications' => 9,
                'patents' => 1,
            ],
            [
                'employee_code' => 'PIMR-PH-005',
                'name' => 'Mr. Rajesh Verma',
                'email' => 'rajesh.lab@pimrbhopal.ac.in',
                'phone' => '9826011005',
                'staff_type' => 'lab_staff',
                'designation' => 'Senior Lab Technician',
                'qualification' => 'D.Pharm / B.Sc.',
                'specialization' => 'Machine Room & Lab Calibration',
                'dept' => 'PHC',
                'role' => 'lab-assistant',
                'pci_faculty_id' => null,
                'experience_years' => 8,
                'publications' => 0,
                'patents' => 0,
            ],
        ];
        $empMap = [];
        foreach ($facultyDefs as $f) {
            $empMap[$f['employee_code']] = Employee::updateOrCreate(
                ['employee_code' => $f['employee_code']],
                [
                    'user_id' => $f['employee_code'] === 'PIMR-PH-001' ? $admin->id : null,
                    'location_id' => $departments[$f['dept']]->location_id,
                    'department_id' => $departments[$f['dept']]->id,
                    'role_id' => $roles[$f['role']]->id,
                    'name' => $f['name'],
                    'email' => $f['email'],
                    'phone' => $f['phone'],
                    'staff_type' => $f['staff_type'],
                    'designation' => $f['designation'],
                    'qualification' => $f['qualification'],
                    'specialization' => $f['specialization'],
                    'pci_faculty_id' => $f['pci_faculty_id'],
                    'experience_years' => $f['experience_years'],
                    'publications' => $f['publications'],
                    'patents' => $f['patents'],
                    'is_active' => true,
                ]
            );
        }

        // 7. Committees / Groups
        $pciGroup = Group::updateOrCreate(
            ['group_name' => 'PCI & RGPV Inspection Cell'],
            ['user_id' => $admin->id, 'location_id' => $mainBlock->id, 'department_id' => $departments['PHC']->id]
        );
        Group::updateOrCreate(
            ['group_name' => 'Anti-Ragging & Grievance Cell'],
            ['user_id' => $admin->id, 'location_id' => $mainBlock->id, 'department_id' => $departments['PCL']->id]
        );
        if ($pciGroup->employees()->count() === 0) {
            $pciGroup->employees()->attach($empMap['PIMR-PH-001']->id, ['designation_in_group' => 'Chairperson']);
            $pciGroup->employees()->attach($empMap['PIMR-PH-002']->id, ['designation_in_group' => 'Coordinator']);
        }

        // 8. Courses (PIMR Bhopal — D.Pharm & B.Pharm)
        $dpharm = Course::updateOrCreate(
            ['code' => 'DPHARM'],
            [
                'name' => 'Diploma in Pharmacy',
                'short_name' => 'D.Pharm',
                'duration_years' => 2,
                'total_semesters' => 2,
                'intake_capacity' => 60,
                'affiliation' => 'RGPV, Bhopal',
                'approval_body' => 'PCI, New Delhi',
                'eligibility' => '10+2 with Physics, Chemistry & Biology/Mathematics',
                'status' => true,
            ]
        );
        $bpharm = Course::updateOrCreate(
            ['code' => 'BPHARM'],
            [
                'name' => 'Bachelor of Pharmacy',
                'short_name' => 'B.Pharm',
                'duration_years' => 4,
                'total_semesters' => 8,
                'intake_capacity' => 100,
                'affiliation' => 'RGPV, Bhopal',
                'approval_body' => 'PCI, New Delhi',
                'eligibility' => '10+2 with Physics, Chemistry & Biology/Mathematics',
                'status' => true,
            ]
        );

        // 9. Batches & RGPV Subjects
        $bBatch = Batch::updateOrCreate(
            ['batch_name' => 'B.Pharm 2026-2030'],
            ['course_id' => $bpharm->id, 'start_year' => 2026, 'end_year' => 2030, 'is_active' => true]
        );
        $dBatch = Batch::updateOrCreate(
            ['batch_name' => 'D.Pharm 2026-2028'],
            ['course_id' => $dpharm->id, 'start_year' => 2026, 'end_year' => 2028, 'is_active' => true]
        );

        $subjectDefs = [
            ['course_id' => $bpharm->id, 'department_id' => $departments['PCL']->id, 'semester_no' => 1, 'subject_code' => 'BP101T', 'subject_name' => 'Human Anatomy and Physiology I', 'subject_type' => 'theory', 'credits' => 4],
            ['course_id' => $bpharm->id, 'department_id' => $departments['PCH']->id, 'semester_no' => 1, 'subject_code' => 'BP102T', 'subject_name' => 'Pharmaceutical Analysis I', 'subject_type' => 'theory', 'credits' => 4],
            ['course_id' => $bpharm->id, 'department_id' => $departments['PHC']->id, 'semester_no' => 1, 'subject_code' => 'BP103T', 'subject_name' => 'Pharmaceutics I', 'subject_type' => 'theory', 'credits' => 4],
            ['course_id' => $dpharm->id, 'department_id' => $departments['PHC']->id, 'semester_no' => 1, 'subject_code' => 'ER20-11T', 'subject_name' => 'Pharmaceutics (D.Pharm)', 'subject_type' => 'theory', 'credits' => 4],
            ['course_id' => $dpharm->id, 'department_id' => $departments['PCG']->id, 'semester_no' => 1, 'subject_code' => 'ER20-13T', 'subject_name' => 'Pharmacognosy', 'subject_type' => 'theory', 'credits' => 4],
        ];
        foreach ($subjectDefs as $sub) {
            Subject::updateOrCreate(['subject_code' => $sub['subject_code']], $sub);
        }

        // 10. Sample Students with Scannable Barcodes
        $studentDefs = [
            [
                'enrollment_no' => 'PIMR26BP001',
                'university_roll_no' => '0126PY261001',
                'barcode' => 'PIMR-BP-2026-001',
                'course_id' => $bpharm->id,
                'batch_id' => $bBatch->id,
                'current_semester' => 1,
                'name' => 'Ananya Mishra',
                'father_name' => 'Rajesh Mishra',
                'phone' => '9893100101',
                'email' => 'ananya.m@pimrbhopal.ac.in',
                'stream_12th' => 'PCB',
                'admission_date' => '2026-08-12',
                'status' => 'active',
            ],
            [
                'enrollment_no' => 'PIMR26BP002',
                'university_roll_no' => '0126PY261002',
                'barcode' => 'PIMR-BP-2026-002',
                'course_id' => $bpharm->id,
                'batch_id' => $bBatch->id,
                'current_semester' => 1,
                'name' => 'Rohan Chouhan',
                'father_name' => 'Mahesh Chouhan',
                'phone' => '9893100102',
                'email' => 'rohan.c@pimrbhopal.ac.in',
                'stream_12th' => 'PCM',
                'admission_date' => '2026-08-14',
                'status' => 'active',
            ],
            [
                'enrollment_no' => 'PIMR26DP001',
                'university_roll_no' => '0126DP261001',
                'barcode' => 'PIMR-DP-2026-001',
                'course_id' => $dpharm->id,
                'batch_id' => $dBatch->id,
                'current_semester' => 1,
                'name' => 'Karan Saxena',
                'father_name' => 'Dinesh Saxena',
                'phone' => '9893100103',
                'email' => 'karan.s@pimrbhopal.ac.in',
                'stream_12th' => 'PCB',
                'admission_date' => '2026-08-18',
                'status' => 'active',
            ],
        ];
        foreach ($studentDefs as $st) {
            Student::updateOrCreate(['enrollment_no' => $st['enrollment_no']], $st);
        }

        // 11. Sample Admission Enquiries
        $enquiryDefs = [
            [
                'enquiry_no' => 'PIMR-ENQ-2026-001',
                'student_name' => 'Sakshi Tiwari',
                'phone' => '9827012341',
                'email' => 'sakshi.t@gmail.com',
                'course_id' => $bpharm->id,
                'course_name' => 'B.Pharm',
                'stream_12th' => 'PCB',
                'percentage_12th' => 84.50,
                'city' => 'Bhopal',
                'source' => 'website',
                'status' => 'follow_up',
                'assigned_to' => $empMap['PIMR-PH-002']->id,
                'next_followup_date' => now()->addDay()->toDateString(),
                'remarks' => 'Interested in B.Pharm 2026 batch, documents verified.',
            ],
            [
                'enquiry_no' => 'PIMR-ENQ-2026-002',
                'student_name' => 'Harshvardhan Dubey',
                'phone' => '9827012342',
                'email' => 'harsh.d@gmail.com',
                'course_id' => $dpharm->id,
                'course_name' => 'D.Pharm',
                'stream_12th' => 'PCM',
                'percentage_12th' => 76.00,
                'city' => 'Vidisha',
                'source' => 'walk_in',
                'status' => 'new',
                'assigned_to' => $empMap['PIMR-PH-003']->id,
                'next_followup_date' => now()->toDateString(),
                'remarks' => 'Visited Kokta campus with parents.',
            ],
        ];
        foreach ($enquiryDefs as $enq) {
            AdmissionEnquiry::updateOrCreate(['enquiry_no' => $enq['enquiry_no']], $enq);
        }

        // 12. Lab Inventory Items (Equipments, Chemicals & Instruments)
        $labItemDefs = [
            [
                'location_id' => $locMap['LAB-PHC-01']->id,
                'department_id' => $departments['PHC']->id,
                'item_code' => 'EQP-PHC-001',
                'barcode' => 'LAB-EQP-001',
                'name' => 'Rotary Tablet Compression Machine (10 Station)',
                'category' => 'equipment',
                'quantity' => 2,
                'unit' => 'units',
                'min_stock_alert' => 1,
                'expiry_date' => null,
                'condition_status' => 'working',
            ],
            [
                'location_id' => $locMap['LAB-PCH-01']->id,
                'department_id' => $departments['PCH']->id,
                'item_code' => 'CHM-PCH-014',
                'barcode' => 'LAB-CHM-014',
                'name' => 'Absolute Ethanol (AR Grade)',
                'category' => 'chemical',
                'quantity' => 4,
                'unit' => 'ltr',
                'min_stock_alert' => 5,
                'expiry_date' => now()->addDays(20)->toDateString(),
                'condition_status' => 'low_stock',
            ],
            [
                'location_id' => $locMap['LAB-CIR-01']->id,
                'department_id' => $departments['PCH']->id,
                'item_code' => 'INS-CIR-003',
                'barcode' => 'LAB-INS-003',
                'name' => 'UV-Visible Double Beam Spectrophotometer',
                'category' => 'instrument',
                'quantity' => 1,
                'unit' => 'unit',
                'min_stock_alert' => 1,
                'expiry_date' => null,
                'condition_status' => 'working',
            ],
            [
                'location_id' => $locMap['LAB-PCG-01']->id,
                'department_id' => $departments['PCG']->id,
                'item_code' => 'CHM-PCG-008',
                'barcode' => 'LAB-CHM-008',
                'name' => 'Dragendorff Reagent (250ml)',
                'category' => 'chemical',
                'quantity' => 2,
                'unit' => 'bottles',
                'min_stock_alert' => 2,
                'expiry_date' => now()->subDays(5)->toDateString(),
                'condition_status' => 'expired',
            ],
        ];
        foreach ($labItemDefs as $li) {
            LabItem::updateOrCreate(['item_code' => $li['item_code']], $li);
        }

        // 13. Digital & Physical Library Books
        $bookDefs = [
            [
                'isbn' => '978-9354661234',
                'barcode' => 'LIB-PH-1001',
                'title' => 'Lachman/Lieberman’s The Theory and Practice of Industrial Pharmacy',
                'author' => 'Roop K. Khar, S.P. Vyas',
                'publisher' => 'CBS Publishers',
                'course_id' => $bpharm->id,
                'total_copies' => 25,
                'available_copies' => 18,
                'shelf_location' => 'Rack A-1',
                'is_digital' => false,
            ],
            [
                'isbn' => '978-9389949511',
                'barcode' => 'LIB-PH-1002',
                'title' => 'Essentials of Medical Pharmacology (8th Ed.)',
                'author' => 'K.D. Tripathi',
                'publisher' => 'Jaypee Brothers',
                'course_id' => $bpharm->id,
                'total_copies' => 30,
                'available_copies' => 22,
                'shelf_location' => 'Rack B-3',
                'is_digital' => true,
                'digital_url' => 'https://pimrbhopal.ac.in/pharmacy.html',
            ],
            [
                'isbn' => '978-8123924052',
                'barcode' => 'LIB-PH-1003',
                'title' => 'Textbook of Pharmacognosy',
                'author' => 'C.K. Kokate, A.P. Purohit',
                'publisher' => 'Nirali Prakashan',
                'course_id' => $dpharm->id,
                'total_copies' => 20,
                'available_copies' => 15,
                'shelf_location' => 'Rack C-2',
                'is_digital' => false,
            ],
        ];
        foreach ($bookDefs as $bk) {
            LibraryBook::updateOrCreate(['barcode' => $bk['barcode']], $bk);
        }

        // 14. Task Categories & Operational Tasks (Matching vac-barcode-task Board)
        $categories = [
            ['name' => 'Admission Follow-up', 'slug' => 'admission-follow-up', 'sort_order' => 1],
            ['name' => 'PCI / RGPV Compliance', 'slug' => 'pci-rgpv-compliance', 'sort_order' => 2],
            ['name' => 'Lab & Chemical Readiness', 'slug' => 'lab-chemical-readiness', 'sort_order' => 3],
            ['name' => 'Exam & Practical Schedule', 'slug' => 'exam-practical-schedule', 'sort_order' => 4],
            ['name' => 'Library & Digital Cell', 'slug' => 'library-digital-cell', 'sort_order' => 5],
            ['name' => 'Placement & Seminar Cell', 'slug' => 'placement-seminar-cell', 'sort_order' => 6],
        ];
        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = TaskCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        if (Task::count() === 0) {
            Task::create([
                'user_id' => $admin->id,
                'task_category_id' => $catModels['pci-rgpv-compliance']->id,
                'title' => 'PCI SIF 2026-27 Annual Faculty & Lab Affidavit',
                'location_id' => $mainBlock->id,
                'department_id' => $departments['PHC']->id,
                'priority' => 'high',
                'status' => 'pending',
                'from_date' => now()->subDays(6)->toDateString(),
                'to_date' => now()->subDays(2)->toDateString(),
                'description' => 'Pending PCI portal upload for D.Pharm & B.Pharm inspection.',
            ]);
            Task::create([
                'user_id' => $admin->id,
                'task_category_id' => $catModels['pci-rgpv-compliance']->id,
                'title' => 'RGPV Bhopal Semester Enrollment Verification',
                'location_id' => $mainBlock->id,
                'department_id' => $departments['PCH']->id,
                'priority' => 'high',
                'status' => 'in_progress',
                'from_date' => now()->subDays(5)->toDateString(),
                'to_date' => now()->subDay()->toDateString(),
                'description' => 'Cross-check 10+2 PCB/PCM marksheets on RGPV portal.',
            ]);
            Task::create([
                'user_id' => $admin->id,
                'task_category_id' => $catModels['admission-follow-up']->id,
                'title' => 'D.Pharm & B.Pharm Counseling Follow-up Batch-A',
                'location_id' => $mainBlock->id,
                'department_id' => $departments['PHC']->id,
                'priority' => 'high',
                'status' => 'pending',
                'from_date' => now()->subDay()->toDateString(),
                'to_date' => now()->toDateString(),
                'description' => 'Call prospective 10+2 PCB students for campus visit.',
            ]);
            Task::create([
                'user_id' => $admin->id,
                'task_category_id' => $catModels['lab-chemical-readiness']->id,
                'title' => 'Dissolution & UV Spectrophotometer Calibration',
                'location_id' => $locMap['LAB-CIR-01']->id,
                'department_id' => $departments['PCH']->id,
                'priority' => 'medium',
                'status' => 'in_progress',
                'from_date' => now()->toDateString(),
                'to_date' => now()->addDay()->toDateString(),
                'description' => 'Calibration certificate before RGPV practical exams.',
            ]);
            Task::create([
                'user_id' => $admin->id,
                'task_category_id' => $catModels['exam-practical-schedule']->id,
                'title' => 'B.Pharm Sessional Practical Roster Preparation',
                'location_id' => $locMap['LAB-PCL-01']->id,
                'department_id' => $departments['PCL']->id,
                'priority' => 'medium',
                'status' => 'in_progress',
                'from_date' => now()->toDateString(),
                'to_date' => now()->addDays(5)->toDateString(),
                'description' => 'Assign batch-wise lab slots for Pharmacology practicals.',
            ]);
            Task::create([
                'user_id' => $admin->id,
                'task_category_id' => $catModels['placement-seminar-cell']->id,
                'title' => 'National Pharmacy Ideathon & Pharma Workshop',
                'location_id' => $mainBlock->id,
                'department_id' => $departments['PHP']->id,
                'priority' => 'low',
                'status' => 'pending',
                'from_date' => now()->toDateString(),
                'to_date' => now()->addDays(10)->toDateString(),
                'description' => 'Coordinate guest speakers from pharmaceutical industry.',
            ]);
        }

        // 15. Sample Grievance / Lab Tickets
        Ticket::updateOrCreate(
            ['ticket_no' => 'TCK-2026-001'],
            [
                'user_id' => $admin->id,
                'title' => 'Refill Ethanol AR Grade in Pharm Chemistry Lab',
                'subject' => 'Lab Chemical Requisition',
                'description' => 'Current stock dropped below 5 litres ahead of B.Pharm practicals.',
                'ticket_type' => 'lab_issue',
                'location_id' => $locMap['LAB-PCH-01']->id,
                'department_id' => $departments['PCH']->id,
                'priority' => 'high',
                'status' => 'in_progress',
            ]
        );

        // 16. Sample Notices & Events
        $defaultNotices = [
            [
                'title' => 'SRGI College of Pharmacy Admissions Open 2026-27 (D.Pharm, B.Pharm & M.Pharm)',
                'event_type' => 'notice',
                'event_date' => now()->addDays(7)->toDateString(),
                'description' => 'PCI Approved & AKTU / BTE Affiliated admissions open for D.Pharm, B.Pharm & M.Pharm (Pharmaceutics) candidates.',
            ],
            [
                'title' => 'International Yoga Sangam 2026 Celebrated at SRGI Campus',
                'event_type' => 'seminar',
                'event_date' => now()->addDays(12)->toDateString(),
                'description' => 'Faculty members, staff, and students united for the Yoga Sangam session promoting mental wellness and healthy living.',
            ],
            [
                'title' => 'National Pharmacy Week & Clinical Formulation Workshop 2026',
                'event_type' => 'workshop',
                'event_date' => now()->addDays(18)->toDateString(),
                'description' => 'Over 120 pharmacy scholars participated in formulation workshops, herbal extraction demos, and poster presentations.',
            ],
            [
                'title' => 'Panache 2026: Annual Cultural Fest & Star Night Celebrations',
                'event_type' => 'notice',
                'event_date' => now()->addDays(25)->toDateString(),
                'description' => 'Celebrations, music, fashion runway, and celebrity star night performances at SR Group of Institutions, Jhansi.',
            ],
        ];
        foreach ($defaultNotices as $noticeSeed) {
            NoticeEvent::updateOrCreate(
                ['title' => $noticeSeed['title']],
                array_merge($noticeSeed, [
                    'user_id' => $admin->id,
                    'course_id' => $bpharm->id,
                    'department_id' => $departments['PHC']->id,
                    'is_public' => true,
                ])
            );
        }

        $this->call(WebsiteCmsSeeder::class);
        $this->call(FacultyDirectorySeeder::class);
        $this->call(ClubSeeder::class);
    }
}
