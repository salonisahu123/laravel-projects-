<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\User;
use App\Models\LetterTemplate;
use App\Models\DocumentType;
use App\Models\HelpdeskCategory;
use App\Models\VisitType;
use App\Models\ExitReason;
use App\Models\UserPreference;

class SetupDemoSeeder extends Seeder
{
    public function run(): void
    {
        $business = Business::first();
        $user = User::where('email', 'admin@showroom.com')->first();
        
        if (!$business || !$user) {
            return;
        }

        $business_id = $business->id;
        $user_id = $user->id;

        // 1. Document Types
        $documentTypes = [
            'Aadhar Card', 'PAN Card', 'Driving License', 'Passport', 
            '10th Marksheet', '12th Marksheet', 'Graduation Certificate', 
            'Previous Experience Letter', 'Relieving Letter'
        ];
        foreach ($documentTypes as $doc) {
            DocumentType::updateOrCreate(
                ['business_id' => $business_id, 'name' => $doc],
                ['is_default' => true, 'user_id' => $user_id]
            );
        }

        // 2. Letter Templates
        LetterTemplate::updateOrCreate(
            ['business_id' => $business_id, 'type' => 'Offer Letter'],
            [
                'user_id' => $user_id,
                'title' => 'Standard Offer Letter',
                'content' => '<p>Dear {employee_name},</p><p>We are pleased to offer you the position at our showroom.</p>',
                'is_active' => true,
            ]
        );
        LetterTemplate::updateOrCreate(
            ['business_id' => $business_id, 'type' => 'Relieving Letter'],
            [
                'user_id' => $user_id,
                'title' => 'Standard Relieving Letter',
                'content' => '<p>Dear {employee_name},</p><p>This is to certify that you are relieved from your duties.</p>',
                'is_active' => true,
            ]
        );

        // 3. Helpdesk Categories
        HelpdeskCategory::updateOrCreate(
            ['business_id' => $business_id, 'category_name' => 'IT Support'],
            ['user_id' => $user_id, 'primary_approver' => $user_id, 'is_active' => true]
        );
        HelpdeskCategory::updateOrCreate(
            ['business_id' => $business_id, 'category_name' => 'HR Operations'],
            ['user_id' => $user_id, 'primary_approver' => $user_id, 'is_active' => true]
        );
        HelpdeskCategory::updateOrCreate(
            ['business_id' => $business_id, 'category_name' => 'Payroll Issue'],
            ['user_id' => $user_id, 'primary_approver' => $user_id, 'is_active' => true]
        );

        // 4. Visit Types
        $visitTypes = ['Client Meeting', 'Site Visit', 'Vendor Meeting', 'Bank Work', 'Training'];
        foreach ($visitTypes as $visit) {
            VisitType::updateOrCreate(
                ['business_id' => $business_id, 'name' => $visit],
                ['user_id' => $user_id]
            );
        }

        // 5. Exit Reasons
        $exitReasons = [
            ['reason' => 'Resignation - Better Opportunity', 'esi' => 'Others'],
            ['reason' => 'Health Issues', 'esi' => 'Retirement/Ill Health'],
            ['reason' => 'Relocation', 'esi' => 'Others'],
            ['reason' => 'Terminated', 'esi' => 'Others'],
            ['reason' => 'Absconding', 'esi' => 'Others'],
        ];
        foreach ($exitReasons as $exit) {
            ExitReason::updateOrCreate(
                ['business_id' => $business_id, 'reason_name' => $exit['reason']],
                ['user_id' => $user_id, 'esi_mapping' => $exit['esi']]
            );
        }

    }
}
