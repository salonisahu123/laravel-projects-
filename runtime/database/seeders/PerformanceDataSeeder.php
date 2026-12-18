<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\Employee;
use App\Models\PerformanceAppraisalPeriod;
use App\Models\PerformanceGoal;
use App\Models\PerformanceReview;
use App\Models\PerformanceGoalScore;
use Carbon\Carbon;

class PerformanceDataSeeder extends Seeder
{
    public function run(): void
    {
        $businessId = 7; // Mahindra Showroom Bhopal
        $business = Business::find($businessId);
        if (!$business) {
            $business = Business::first();
            $businessId = $business ? $business->id : 1;
        }

        // 1. Create Appraisal Periods
        $periodsData = [
            [
                'business_id' => $businessId,
                'period_name' => 'Annual Appraisal FY 2025-26',
                'financial_year' => '2025-26',
                'start_date' => '2025-04-01',
                'end_date' => '2026-03-31',
                'status' => 'active',
                'description' => 'Comprehensive annual performance appraisal and goal evaluation for all dealership staff.',
            ],
            [
                'business_id' => $businessId,
                'period_name' => 'H1 Mid-Year Review 2025-26',
                'financial_year' => '2025-26',
                'start_date' => '2025-04-01',
                'end_date' => '2025-09-30',
                'status' => 'completed',
                'description' => 'Half-yearly performance check-in and KPI assessment.',
            ],
            [
                'business_id' => $businessId,
                'period_name' => 'Q3 Performance Review 2025-26',
                'financial_year' => '2025-26',
                'start_date' => '2025-10-01',
                'end_date' => '2025-12-31',
                'status' => 'completed',
                'description' => 'Festive season sales and workshop productivity evaluation.',
            ],
        ];

        $createdPeriods = [];
        foreach ($periodsData as $pData) {
            $createdPeriods[] = PerformanceAppraisalPeriod::updateOrCreate(
                ['business_id' => $businessId, 'period_name' => $pData['period_name']],
                $pData
            );
        }
        $mainPeriod = $createdPeriods[0];

        // 2. Create Goals Library
        $goalsData = [
            // Sales & Revenue
            [
                'title' => 'Vehicle Sales & Booking Target Achievement',
                'category' => 'Sales & Revenue',
                'description' => 'Achieve 100% of monthly vehicle sales targets and maintain high booking conversion rate.',
                'weightage' => 30,
                'target' => '100% Target (18 Units/Month)',
                'unit' => '%',
            ],
            [
                'title' => 'VAS, Insurance & Accessories Penetration',
                'category' => 'Sales & Revenue',
                'description' => 'Ensure maximum attachment of extended warranties, genuine accessories, and insurance renewals.',
                'weightage' => 15,
                'target' => '>= 80% VAS Penetration',
                'unit' => '%',
            ],
            [
                'title' => 'Enquiry Follow-Up & Test Drive Ratio',
                'category' => 'Sales & Revenue',
                'description' => 'Deliver exceptional customer experience through test drives and prompt CRM follow-ups within 2 hours.',
                'weightage' => 15,
                'target' => '>= 85% Test Drive Ratio',
                'unit' => '%',
            ],

            // Customer Service & Experience
            [
                'title' => 'Customer Satisfaction Index (CSI / CSAT)',
                'category' => 'Customer Service',
                'description' => 'Maintain top-quartile customer feedback score across delivery and service interactions.',
                'weightage' => 25,
                'target' => '>= 92% Positive Rating',
                'unit' => '%',
            ],
            [
                'title' => 'Customer Grievance Resolution TAT',
                'category' => 'Customer Service',
                'description' => 'Resolve escalated customer complaints and ensure 100% closure within SLA.',
                'weightage' => 15,
                'target' => '< 24 Hours Closure',
                'unit' => 'Hours',
            ],

            // Operations & Productivity
            [
                'title' => 'Service Bay Productivity & Same-Day Delivery TAT',
                'category' => 'Operations',
                'description' => 'Optimize bay turnaround time and ensure on-time vehicle handover to service customers.',
                'weightage' => 25,
                'target' => '>= 95% On-Time Delivery',
                'unit' => '%',
            ],
            [
                'title' => 'First Time Right (FTR) & Repeat Repair Control',
                'category' => 'Operations',
                'description' => 'Minimize rework, diagnosis errors, and repeat customer complaints in workshop.',
                'weightage' => 20,
                'target' => '< 1.5% Repeat Repairs',
                'unit' => '%',
            ],
            [
                'title' => 'Spare Parts Inventory & Spares Requisition Accuracy',
                'category' => 'Operations',
                'description' => 'Ensure zero downtime due to stockouts and maintain accurate stock audits.',
                'weightage' => 15,
                'target' => '>= 98% Inventory Accuracy',
                'unit' => '%',
            ],

            // Quality & Compliance
            [
                'title' => 'OEM Standard Operating Procedure & Audit Compliance',
                'category' => 'Quality & Compliance',
                'description' => 'Adhere strictly to Mahindra dealer standards, safety protocols, and showroom audit guidelines.',
                'weightage' => 15,
                'target' => '>= 95% Audit Score',
                'unit' => 'Score',
            ],
            [
                'title' => 'Documentation & Vehicle Delivery Checklist Accuracy',
                'category' => 'Quality & Compliance',
                'description' => 'Zero defects in RTO paperwork, billing invoices, and insurance endorsements.',
                'weightage' => 15,
                'target' => '100% Error-Free Documentation',
                'unit' => '%',
            ],

            // Learning & Leadership
            [
                'title' => 'OEM Mandatory Certifications & Upskilling Modules',
                'category' => 'Learning & Leadership',
                'description' => 'Complete all prescribed Mahindra LMS technical, product, and soft-skill courses on schedule.',
                'weightage' => 10,
                'target' => '100% Courses Completed',
                'unit' => '%',
            ],
            [
                'title' => 'Attendance Discipline, Punctuality & Team Collaboration',
                'category' => 'Learning & Leadership',
                'description' => 'Maintain punctuality, minimize unscheduled leaves, and foster proactive teamwork.',
                'weightage' => 10,
                'target' => '>= 96% Present Days',
                'unit' => '%',
            ],
        ];

        $createdGoals = [];
        foreach ($goalsData as $g) {
            $createdGoals[] = PerformanceGoal::updateOrCreate(
                ['business_id' => $businessId, 'title' => $g['title']],
                array_merge($g, ['business_id' => $businessId])
            );
        }

        // 3. Fetch Employees in Business 7
        $employees = Employee::where('business_id', $businessId)
            ->with(['currentWorkProfile.department', 'currentWorkProfile.designation'])
            ->take(65)
            ->get();

        if ($employees->isEmpty()) {
            $employees = Employee::take(65)->get();
        }

        // Reviewers pool (use managers or senior employees)
        $reviewerEmployees = $employees->take(5);

        // Predefined performance profiles to ensure realistic variance
        $profiles = [
            [
                'score_min' => 91, 'score_max' => 97,
                'self_min' => 4.4, 'self_max' => 4.9,
                'mgr_min' => 4.5, 'mgr_max' => 5.0,
                'band' => 'A+ - Outstanding',
                'recommendations' => [
                    '14% Salary Increment + Star Performer Bonus + Fast-track Promotion',
                    '12% Salary Increment + Senior Grade Elevation',
                    '15% Salary Increment + Leadership Development Nomination'
                ],
                'status' => 'Approved',
                'remarks' => 'Exceptional performance throughout the year. Consistently exceeded targets and showed strong initiative.'
            ],
            [
                'score_min' => 82, 'score_max' => 89,
                'self_min' => 4.0, 'self_max' => 4.5,
                'mgr_min' => 4.1, 'mgr_max' => 4.6,
                'band' => 'A - Exceeds Expectations',
                'recommendations' => [
                    '10% Salary Increment + Performance Bonus',
                    '11% Salary Increment + Mentorship Role',
                    '10% Salary Increment'
                ],
                'status' => 'Completed',
                'remarks' => 'Very reliable performer. Handled customer responsibilities proactively and maintained high quality standards.'
            ],
            [
                'score_min' => 74, 'score_max' => 81,
                'self_min' => 3.6, 'self_max' => 4.1,
                'mgr_min' => 3.7, 'mgr_max' => 4.1,
                'band' => 'B - Meets Expectations',
                'recommendations' => [
                    '8% Standard Annual Increment',
                    '8% Salary Increment + Nominate for Advanced OEM Training',
                    '7.5% Annual Increment'
                ],
                'status' => 'Completed',
                'remarks' => 'Good performance meeting key operational benchmarks. Recommended for specialized technical upskilling.'
            ],
            [
                'score_min' => 64, 'score_max' => 71,
                'self_min' => 3.2, 'self_max' => 3.7,
                'mgr_min' => 3.1, 'mgr_max' => 3.6,
                'band' => 'C - Needs Improvement',
                'recommendations' => [
                    'Retain in Current Grade + 30-Day PIP (Performance Improvement Plan)',
                    'Re-evaluation scheduled after 90 days with assigned supervisor mentor',
                    '5% Increment subject to meeting Q1 corrective action targets'
                ],
                'status' => 'In Review',
                'remarks' => 'Needs closer supervision on adherence to SOPs and customer turnaround times. Action plan discussed.'
            ]
        ];

        // Seed reviews and goal scores across all periods
        foreach ($createdPeriods as $periodItem) {
            foreach ($employees as $idx => $emp) {
                // Pick a performance profile based on index distribution (20% A+, 50% A, 25% B, 5% C)
                $rand = ($idx + $periodItem->id) % 10;
                if ($rand < 2) {
                    $p = $profiles[0]; // A+
                } elseif ($rand < 7) {
                    $p = $profiles[1]; // A
                } elseif ($rand < 9) {
                    $p = $profiles[2]; // B
                } else {
                    $p = $profiles[3]; // C
                }

                $finalScore = round(rand($p['score_min'] * 10, $p['score_max'] * 10) / 10, 2);
                $selfRating = round(rand($p['self_min'] * 10, $p['self_max'] * 10) / 10, 2);
                $mgrRating = round(rand($p['mgr_min'] * 10, $p['mgr_max'] * 10) / 10, 2);
                $rec = $p['recommendations'][array_rand($p['recommendations'])];
                $reviewer = $reviewerEmployees[($idx % count($reviewerEmployees))];

                $review = PerformanceReview::updateOrCreate(
                    [
                        'business_id' => $businessId,
                        'employee_id' => $emp->id,
                        'appraisal_period_id' => $periodItem->id,
                    ],
                    [
                        'reviewer_id' => $reviewer ? $reviewer->id : null,
                        'self_rating' => $selfRating,
                        'manager_rating' => $mgrRating,
                        'final_score' => $finalScore,
                        'rating_band' => $p['band'],
                        'recommendation' => $rec,
                        'status' => $periodItem->status === 'active' ? $p['status'] : 'Completed',
                        'review_date' => Carbon::now()->subDays(rand(5, 45))->format('Y-m-d'),
                        'remarks' => $p['remarks'],
                    ]
                );

            // Assign 4 to 5 goals to each employee matching their department
            $deptName = strtolower($emp->currentWorkProfile->department->name ?? '');

            if (str_contains($deptName, 'sale') || str_contains($deptName, 'market')) {
                $assignedGoals = [
                    $createdGoals[0], // Sales Target
                    $createdGoals[1], // VAS & Insurance
                    $createdGoals[2], // Follow-up
                    $createdGoals[3], // CSAT
                    $createdGoals[11], // Attendance
                ];
            } elseif (str_contains($deptName, 'service') || str_contains($deptName, 'work') || str_contains($deptName, 'body')) {
                $assignedGoals = [
                    $createdGoals[5], // Bay productivity
                    $createdGoals[6], // FTR
                    $createdGoals[3], // CSAT
                    $createdGoals[9], // Audit compliance
                    $createdGoals[10], // OEM certification
                ];
            } elseif (str_contains($deptName, 'spare') || str_contains($deptName, 'invent') || str_contains($deptName, 'store')) {
                $assignedGoals = [
                    $createdGoals[7], // Spare parts inventory
                    $createdGoals[9], // Audit compliance
                    $createdGoals[4], // Grievance TAT
                    $createdGoals[10], // OEM certification
                    $createdGoals[11], // Attendance
                ];
            } else {
                // Corporate / HR / Accounts / General
                $assignedGoals = [
                    $createdGoals[3], // CSAT / Internal satisfaction
                    $createdGoals[8], // SOP & Compliance
                    $createdGoals[9], // Documentation accuracy
                    $createdGoals[10], // OEM Certifications
                    $createdGoals[11], // Attendance & Collaboration
                ];
            }

            // Normalise weightages so they sum to 100%
            $totalGoalCount = count($assignedGoals);
            $weightagePerGoal = (int) floor(100 / $totalGoalCount);
            $extraWeight = 100 - ($weightagePerGoal * $totalGoalCount);

            foreach ($assignedGoals as $gIdx => $g) {
                $w = $weightagePerGoal + ($gIdx === 0 ? $extraWeight : 0);

                // Calculate realistic score around finalScore with some natural variance
                $variance = rand(-6, 6);
                $goalScore = max(50, min(100, round($finalScore + $variance, 1)));
                $weightedScore = round(($goalScore * $w) / 100, 2);

                if ($goalScore >= 90) {
                    $level = 'Exceeded Target';
                    $achieved = '105% Achieved';
                    $feedback = 'Outstanding execution and initiative demonstrated.';
                } elseif ($goalScore >= 80) {
                    $level = 'Achieved Target';
                    $achieved = '100% Achieved';
                    $feedback = 'Met all operational parameters successfully.';
                } elseif ($goalScore >= 70) {
                    $level = 'Partially Achieved';
                    $achieved = '88% Achieved';
                    $feedback = 'Satisfactory output; needs focused push to cross 90%.';
                } else {
                    $level = 'Below Target';
                    $achieved = '72% Achieved';
                    $feedback = 'Lagged behind monthly benchmarks; supervisor coaching recommended.';
                }

                PerformanceGoalScore::updateOrCreate(
                    [
                        'business_id' => $businessId,
                        'performance_review_id' => $review->id,
                        'goal_id' => $g->id,
                    ],
                    [
                        'employee_id' => $emp->id,
                        'goal_title' => $g->title,
                        'category' => $g->category,
                        'weightage' => $w,
                        'target' => $g->target,
                        'achieved' => $achieved,
                        'score' => $goalScore,
                        'weighted_score' => $weightedScore,
                        'achievement_level' => $level,
                        'reviewer_feedback' => $feedback,
                    ]
                );
            }
        }
    }
}
}
