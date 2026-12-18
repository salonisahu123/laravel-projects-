<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donor;
use Carbon\Carbon;

class SendDonorBirthdayWishes extends Command
{
    protected $signature = 'donor:birthday-wishes';
    protected $description = 'Send automatic birthday wishes to donors via WhatsApp';

    public function handle()
    {
        $today = Carbon::today()->format('m-d');

        $donors = Donor::whereNotNull('dob')
            ->where('status', '!=', 'inactive')
            ->whereRaw("DATE_FORMAT(dob,'%m-%d') = ?", [$today])
            ->get();

        $template = \App\Helpers\WhatsAppHelper::getTemplates()['birthday']['text'];

        foreach ($donors as $donor) {
            if (!$donor->mobile) {
                continue;
            }

            // Resolve donor's blood bank
            $normalizedName = str_replace(' ', '', strtolower($donor->blood_bank_name ?? ''));
            $bloodBank = \App\Models\User::whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$normalizedName])
                ->whereRaw("LOWER(is_admin) = 'blood_bank'")
                ->first();

            $bankName = $bloodBank ? ($bloodBank->blood_bank_name ?: $donor->blood_bank_name) : ($donor->blood_bank_name ?: 'Blood Bank');

            // Format message
            $msg = \App\Helpers\WhatsAppHelper::formatDonorMessage($template, $donor, $bankName);

            // Send via helper checking wa_birthday_msg permission and quota
            $result = \App\Helpers\WhatsAppHelper::send($donor->mobile, $msg, null, $bloodBank, 'wa_birthday_msg');
            \Log::info("Birthday Wish sent for {$donor->first_name} ({$donor->mobile}): " . json_encode($result));
        }

        return 0;
    }


}
