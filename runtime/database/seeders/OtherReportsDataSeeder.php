<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\Employee;
use App\Models\SystemEmailLog;
use App\Models\SystemNotificationLog;
use App\Models\EmployeeActivityLog;
use Carbon\Carbon;

class OtherReportsDataSeeder extends Seeder
{
    public function run(): void
    {
        $businessId = 7; // Mahindra Showroom Bhopal
        $business = Business::find($businessId);
        if (!$business) {
            $business = Business::first();
            $businessId = $business ? $business->id : 1;
        }

        $employees = Employee::where('business_id', $businessId)
            ->with(['currentWorkProfile.department'])
            ->take(60)
            ->get();

        if ($employees->isEmpty()) {
            $employees = Employee::take(60)->get();
        }

        // ==========================================
        // 1. SEED EMAIL LOGS
        // ==========================================
        $emailTemplates = [
            [
                'subject' => 'Monthly Salary Slip for October 2026',
                'category' => 'Payroll / Payslip',
                'body' => 'Dear employee, your confidential salary slip for October 2026 is attached. Net pay credited to bank account.',
            ],
            [
                'subject' => 'Form 16 Tax Certificate (Part A & B) for FY 2025-26',
                'category' => 'Statutory & Tax',
                'body' => 'Your digital TDS Form 16 certificate with TRACES digital signature has been issued for annual tax filing.',
            ],
            [
                'subject' => 'Annual Performance Appraisal Letter & Revision Advice',
                'category' => 'Performance',
                'body' => 'Congratulations! Based on your annual performance appraisal rating, your revised compensation structure is attached.',
            ],
            [
                'subject' => 'Leave Request Approved - Casual Leave (2 Days)',
                'category' => 'Attendance & Leave',
                'body' => 'Your leave request for 2 days has been approved by your reporting manager. Leave balance updated.',
            ],
            [
                'subject' => 'Welcome to Mahindra Showroom Bhopal - PingHR Portal Access',
                'category' => 'Onboarding',
                'body' => 'Welcome to the team! Your employee self-service login credentials and portal links are provided inside.',
            ],
            [
                'subject' => 'Revised Weekly Shift Roster & Holiday Calendar Notification',
                'category' => 'Attendance & Leave',
                'body' => 'Please find attached the updated monthly shift roster for your service workshop department.',
            ],
            [
                'subject' => 'Confirmation of Employment & Probation Completion',
                'category' => 'HR Management',
                'body' => 'We take pleasure in confirming your services as a permanent employee with Mahindra Showroom Bhopal.',
            ],
            [
                'subject' => 'Security Alert: Login from New Device / Browser',
                'category' => 'System Alert',
                'body' => 'Your account was accessed from IP 192.168.1.105 via Chrome on Windows. If this was not you, please reset your password.',
            ],
        ];

        $statuses = ['Delivered', 'Delivered', 'Delivered', 'Opened', 'Opened', 'Sent'];
        $senders = ['Automated Payroll Cron', 'HR Mail System (info@pinghr.in)', 'Admin Notification Service'];

        foreach ($employees as $idx => $emp) {
            $tmpl = $emailTemplates[$idx % count($emailTemplates)];
            $email = $emp->email ?: ($emp->personal_email ?: (strtolower($emp->first_name) . '.' . strtolower($emp->last_name) . '@mahindrashowroom.com'));
            $name = $emp->first_name . ' ' . $emp->last_name;
            $sentAt = Carbon::now()->subDays(rand(0, 30))->subHours(rand(1, 23))->subMinutes(rand(1, 59));
            $st = $statuses[array_rand($statuses)];

            SystemEmailLog::updateOrCreate(
                [
                    'business_id' => $businessId,
                    'recipient_email' => $email,
                    'subject' => $tmpl['subject'],
                ],
                [
                    'recipient_name' => $name,
                    'template_category' => $tmpl['category'],
                    'status' => $st,
                    'sent_by' => $senders[array_rand($senders)],
                    'sent_at' => $sentAt,
                    'response_details' => '250 2.0.0 OK: message queued via hostinger.com (TLS 1.3)',
                    'body_preview' => $tmpl['body'],
                ]
            );
        }

        // ==========================================
        // 2. SEED NOTIFICATION LOGS
        // ==========================================
        $notifications = [
            [
                'title' => 'Shift Punch-Out Reminder',
                'message' => 'Your shift scheduled end time has arrived. Please remember to record your punch-out on PingHR.',
                'channel' => 'Mobile App Push',
                'target' => 'Workshop & Sales Staff',
                'count' => 52,
                'status' => 'Delivered',
                'sender' => 'Attendance Automation',
            ],
            [
                'title' => 'Salary Slip for October 2026 Ready',
                'message' => 'October 2026 salary slips have been generated and published. Check Self-Service portal.',
                'channel' => 'Mobile App Push',
                'target' => 'All Active Employees',
                'count' => 60,
                'status' => 'Delivered',
                'sender' => 'Payroll Department',
            ],
            [
                'title' => 'Holiday Announcement: Diwali Festival',
                'message' => 'The showroom and workshop will remain closed on 01-Nov-2026 on account of Diwali. Happy Diwali!',
                'channel' => 'In-App Alert',
                'target' => 'All Dealership Staff',
                'count' => 60,
                'status' => 'Delivered',
                'sender' => 'HR Operations',
            ],
            [
                'title' => 'Missing Punch Alert for Yesterday',
                'message' => 'Our system noticed a missing out-punch on your record yesterday. Please submit a regularization request.',
                'channel' => 'Mobile App Push',
                'target' => 'Selected Employees',
                'count' => 8,
                'status' => 'Delivered',
                'sender' => 'Attendance Desk',
            ],
            [
                'title' => 'Annual Performance Appraisal Reviews Open',
                'message' => 'Annual KPI evaluations are now live. Managers are requested to complete employee reviews by 30th.',
                'channel' => 'In-App Alert',
                'target' => 'Department Heads & Managers',
                'count' => 12,
                'status' => 'Delivered',
                'sender' => 'HR Management',
            ],
            [
                'title' => 'Emergency Fire & Safety Mock Drill Tomorrow',
                'message' => 'All technicians and showroom executives must assemble at Bay 3 tomorrow at 11:00 AM for safety drill.',
                'channel' => 'SMS Broadcast',
                'target' => 'Service & Workshop Staff',
                'count' => 38,
                'status' => 'Delivered',
                'sender' => 'Facility & Safety Admin',
            ],
            [
                'title' => 'Warm Birthday Greetings from PingHR Team!',
                'message' => 'Wishing our valued team member a very Happy Birthday! Have a wonderful day ahead.',
                'channel' => 'WhatsApp Broadcast',
                'target' => 'Individual Employee',
                'count' => 3,
                'status' => 'Delivered',
                'sender' => 'Greetings Engine',
            ],
            [
                'title' => 'New POSH & Workplace Safety Policy Published',
                'message' => 'Company has updated its Code of Conduct & POSH policy. Please review and acknowledge.',
                'channel' => 'In-App Alert',
                'target' => 'All Employees',
                'count' => 60,
                'status' => 'Delivered',
                'sender' => 'HR Compliance Desk',
            ],
            [
                'title' => 'Biometric Device Sync Successful',
                'message' => 'Morning attendance punches from Biometric Device #1 (Showroom Entrance) successfully synced.',
                'channel' => 'In-App Alert',
                'target' => 'System Admins',
                'count' => 3,
                'status' => 'Delivered',
                'sender' => 'Hardware Integrations',
            ],
            [
                'title' => 'Leave Request Status: Approved',
                'message' => 'Your manager approved your casual leave request. Updated leave balance available on PingHR.',
                'channel' => 'Mobile App Push',
                'target' => 'Individual Employee',
                'count' => 5,
                'status' => 'Delivered',
                'sender' => 'Leave Engine',
            ],
        ];

        foreach ($notifications as $nIdx => $n) {
            $sentAt = Carbon::now()->subDays(rand(0, 15))->subHours(rand(1, 18))->subMinutes(rand(1, 45));
            SystemNotificationLog::updateOrCreate(
                [
                    'business_id' => $businessId,
                    'title' => $n['title'],
                ],
                [
                    'message' => $n['message'],
                    'channel' => $n['channel'],
                    'target_audience' => $n['target'],
                    'recipient_count' => $n['count'],
                    'status' => $n['status'],
                    'sent_by' => $n['sender'],
                    'sent_at' => $sentAt,
                ]
            );
        }

        // ==========================================
        // 3. SEED ACTIVITY LOGS FOR BUSINESS 7
        // ==========================================
        $activityActions = [
            [
                'action' => 'Salary Structure Revision',
                'description' => 'Revised monthly CTC structure to ₹48,000 with updated Basic and HRA components.',
            ],
            [
                'action' => 'Leave Approval',
                'description' => 'Approved 2 days of Paid Leave (Casual Leave) from 24-Oct to 25-Oct.',
            ],
            [
                'action' => 'Manual Attendance Regularization',
                'description' => 'Regularized missing in-punch for 18-Oct based on biometric sync slip.',
            ],
            [
                'action' => 'Form 16 Generation',
                'description' => 'Generated digital Form 16 Part B tax certificate with computed tax deductions.',
            ],
            [
                'action' => 'Document Verification',
                'description' => 'Verified Aadhaar Card and PAN Card digital KYC documents.',
            ],
            [
                'action' => 'Work Profile Promotion',
                'description' => 'Promoted from Service Advisor to Senior Service Specialist with Grade G3.',
            ],
            [
                'action' => 'Shift Policy Assignment',
                'description' => 'Assigned General Shift (09:30 AM to 06:30 PM) with 30-min lunch grace period.',
            ],
            [
                'action' => 'Bank Account Details Update',
                'description' => 'Updated salary disbursement account number and verified IFSC branch code.',
            ],
        ];

        $userId = \App\Models\User::first()?->id ?? 1;
        $ips = ['192.168.1.10', '192.168.1.45', '127.0.0.1', '10.0.0.12'];

        foreach ($employees->take(40) as $aIdx => $emp) {
            $act = $activityActions[$aIdx % count($activityActions)];
            $createdAt = Carbon::now()->subDays(rand(0, 20))->subHours(rand(1, 20));

            EmployeeActivityLog::firstOrCreate(
                [
                    'employee_id' => $emp->id,
                    'action' => $act['action'],
                ],
                [
                    'description' => $act['description'],
                    'old_data' => json_encode(['status' => 'Pending', 'last_updated' => Carbon::now()->subMonths(2)->toDateString()]),
                    'new_data' => json_encode(['status' => 'Approved / Verified', 'updated_at' => $createdAt->toDateTimeString()]),
                    'performed_by' => $userId,
                    'ip' => $ips[array_rand($ips)],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );
        }
    }
}
