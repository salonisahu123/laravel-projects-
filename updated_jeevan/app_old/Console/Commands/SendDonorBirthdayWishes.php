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
            ->whereRaw("DATE_FORMAT(dob,'%m-%d') = ?", [$today])
            ->get();

        foreach ($donors as $donor) {

            $msg = "🎉 Happy Birthday {$donor->first_name}! 🎂\n"
                 . "Thank you for being a life saver.\n"
                 . "May God bless you with health and happiness.\n\n"
                 . "— {$donor->blood_bank_name}";

            $this->sendWhatsapp($donor->mobile, $msg);
            \Log::info("Birthday Found: {$donor->first_name} - {$donor->mobile}");

        }

        return 0;
    }

private function sendWhatsapp($mobile, $msg)
{
    $url = "http://web.cloudwhatsapp.com/wapp/api/send";

    $query = http_build_query([
        'apikey' => '132906ec45da4aadb896c2e2698fa3e2',
        'mobile' => $mobile,
        'msg'    => $msg
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url.'?'.$query);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);

    if(curl_errno($ch)){
        $error = curl_error($ch);
        curl_close($ch);
        return "Curl Error: ".$error;
    }

    curl_close($ch);
    return $response;
}


}
