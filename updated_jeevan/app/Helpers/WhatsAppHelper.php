<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class WhatsAppHelper
{
    const API_URL = 'http://web.cloudwhatsapp.com/wapp/api/send';
    const API_KEY = '132906ec45da4aadb896c2e2698fa3e2';
    const SENDER_ID = '919277478335:6';

    /**
     * Resolve the parent blood bank user for quota and permissions.
     */
    public static function resolveBloodBankUser($user = null)
    {
        $user = $user ?: Auth::user();

        if (!$user) {
            return null;
        }

        if (strtolower($user->is_admin) === 'admin') {
            return $user;
        }

        if (strtolower($user->is_admin) === 'staff') {
            $normalizedName = str_replace(' ', '', strtolower($user->blood_bank_name ?? ''));
            $parentBank = User::whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$normalizedName])
                ->whereRaw("LOWER(is_admin) = 'blood_bank'")
                ->first();

            return $parentBank ?: $user;
        }

        return $user;
    }

    /**
     * Get remaining allocated quota for user or blood bank.
     */
    public static function getQuota($user = null)
    {
        $bb = self::resolveBloodBankUser($user);

        if (!$bb) {
            return 0;
        }

        if (strtolower($bb->is_admin) === 'admin') {
            return 99999999;
        }

        return (int) ($bb->whatsapp_quota ?? 0);
    }

    /**
     * Check if WhatsApp message can be sent.
     */
    public static function canSend($permissionKey = null, $user = null)
    {
        $bb = self::resolveBloodBankUser($user);

        if (!$bb) {
            return false;
        }

        if (strtolower($bb->is_admin) === 'admin') {
            return true;
        }

        if (!$bb->is_whatsapp_allowed) {
            return false;
        }

        if (($bb->whatsapp_quota ?? 0) < 1) {
            return false;
        }

        if ($permissionKey && !$bb->{$permissionKey}) {
            return false;
        }

        return true;
    }

    /**
     * Send WhatsApp message via cloud gateway.
     */
    public static function send($mobile, $message, $mediaUrl = null, $user = null, $permissionKey = null)
    {
        $cleanMobile = preg_replace('/\D/', '', $mobile);

        // Extract last 10 digits if country code is prepended
        if (strlen($cleanMobile) > 10) {
            $cleanMobile = substr($cleanMobile, -10);
        }

        if (strlen($cleanMobile) !== 10) {
            return [
                'success' => false,
                'message' => "Invalid mobile number: {$mobile}"
            ];
        }

        $bb = self::resolveBloodBankUser($user);

        if (!self::canSend($permissionKey, $user)) {
            $reason = "Permission denied or insufficient quota.";
            if ($bb && ($bb->whatsapp_quota ?? 0) < 1 && strtolower($bb->is_admin) !== 'admin') {
                $reason = "Insufficient WhatsApp quota (0 remaining).";
            }
            return [
                'success' => false,
                'message' => $reason
            ];
        }

        $payload = [
            'apikey'      => self::API_KEY,
            'mobile'      => $cleanMobile,
            'msg'         => $message,
            'client_id'   => self::SENDER_ID,
            'instance_id' => self::SENDER_ID,
            'device_id'   => self::SENDER_ID,
            'sender'      => self::SENDER_ID,
        ];

        if ($mediaUrl) {
            $payload['img1'] = $mediaUrl;
        }

        try {
            $response = Http::timeout(15)->get(self::API_URL, $payload);

            if ($response->successful()) {
                if ($bb && strtolower($bb->is_admin) !== 'admin') {
                    $bb->decrement('whatsapp_quota', 1);
                }

                return [
                    'success' => true,
                    'message' => 'Message sent successfully.'
                ];
            } else {
                Log::warning("WhatsApp API responded with status {$response->status()}: " . $response->body());
                return [
                    'success' => false,
                    'message' => 'WhatsApp gateway error: ' . $response->body()
                ];
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp Sending Exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Exception occurred: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Standard Templates
     */
    public static function getTemplates($bloodBankName = 'Blood Bank')
    {
        return [
            'thankyou_cert' => [
                'name' => 'Thank You Donor with attached Donation Certificate',
                'description' => 'Send appreciation note and donation certificate to donors after blood donation.',
                'text' => "Dear <Donor Name>, Your blood donation is a priceless gift that can save someone's life. Thank you for your kindness and generosity. We look forward to welcoming you again after 3 months. Together, let's build a culture of voluntary blood donation, Please find Your Blood Donation Certificate attached —{$bloodBankName}"
            ],
            'thankyou_bg_test_cert' => [
                'name' => 'Thank You Donor with attached BG & Test Report & Donation Certificate',
                'description' => 'Send complete test report, blood group report, and donation certificate.',
                'text' => "Dear {{Donor Name}},\nThank you for your noble act of donating blood and helping save a life.\nPlease find attached your Blood Group Report, Blood Test Report, and Blood Donation Certificate.\nYou will be eligible to donate blood again after 3 months. We encourage you to continue this life-saving act and inspire others to become voluntary blood donors.\nThank you once again for your generosity. —{$bloodBankName}"
            ],
            'birthday' => [
                'name' => 'Blood Donor Birthday',
                'description' => 'Wish donors on their special day and encourage a celebratory blood donation.',
                'text' => "Dear {{1}},\n\n{$bloodBankName} wishes you a very Happy Birthday! 🎉\nCelebrate your special day in a truly meaningful way by donating blood and giving someone the gift of a second chance at life.\nYour kindness can make this birthday unforgettable—not just for you, but for someone whose life you help save.\nHave a wonderful year ahead!\n\nRegards,\n{$bloodBankName}"
            ],
            'eligible' => [
                'name' => 'Eligible Blood Donor',
                'description' => 'Notify voluntary donors who have completed 90+ days since their last donation.',
                'text' => "Dear {Donor Name},\nIt has been {{X}} days since your last blood donation, and you are now eligible to donate blood again.\nYour generous donation can help save lives. If you are willing to donate, please let us know your preferred date and time. We would be delighted to welcome you.\nThank you for being a valued blood donor.\nRegards,\n{$bloodBankName}"
            ],
            'custom' => [
                'name' => 'Custom WhatsApp Message',
                'description' => 'Write your own custom message to selected donors.',
                'text' => ""
            ],
        ];
    }

    /**
     * Format message template for a specific donor
     */
    public static function formatDonorMessage($template, $donor, $bloodBankName)
    {
        $donorName = trim(($donor->prefix ?? '') . ' ' . ($donor->first_name ?? '') . ' ' . ($donor->middle_name ?? '') . ' ' . ($donor->last_name ?? ''));
        if (empty($donorName)) {
            $donorName = $donor->first_name ?? 'Valued Donor';
        }

        // Calculate days since last donation
        $lastDonatedDate = $donor->donation_date ?: ($donor->last_donated ?: $donor->created_at);
        $days = 90;
        if ($lastDonatedDate) {
            try {
                $days = Carbon::parse($lastDonatedDate)->diffInDays(now());
            } catch (\Exception $e) {
                $days = 90;
            }
        }

        $search = [
            '<Donor Name>',
            '{{Donor Name}}',
            '{Donor Name}',
            '{{1}}',
            '<Blood bank name>',
            '<Blood Bank Name>',
            'Blood bank Name',
            'Blood Bank Name',
            '{{X}}',
            '{X}'
        ];

        $replace = [
            $donorName,
            $donorName,
            $donorName,
            $donorName,
            $bloodBankName,
            $bloodBankName,
            $bloodBankName,
            $bloodBankName,
            $days,
            $days
        ];

        return str_replace($search, $replace, $template);
    }
}
