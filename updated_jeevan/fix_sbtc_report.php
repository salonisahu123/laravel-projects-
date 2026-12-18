<?php
$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\MIS-report\tables_sbtc_report.blade.php';
$content = file_get_contents($file);

$find = '    html body table th { white-space: normal !important; }
    \'Number Used during the Month (Number of test)\',
    \'Number damaged/Wasted during Month (Number Of Test)\',
    \'total balance\',
    \'upar stock\',
    \'store stock\',
];';

$replace = '    html body table th { white-space: normal !important; }
</style>

@php
$user = Auth::user();

if (strtolower($user->is_admin) === \'staff\') {
    // Staff → get Blood Bank admin user
    $getbloodbank = DB::table(\'users\')
        ->whereRaw(
            "REPLACE(LOWER(blood_bank_name), \' \', \'\') = ?",
            [str_replace(\' \', \'\', strtolower($user->blood_bank_name))]
        )
        ->whereRaw("LOWER(is_admin) = \'blood_bank\'")
        ->first();
} else {
    // Admin / Blood Bank → use own details
    $getbloodbank = $user;
}

$bloodBankName = optional($getbloodbank)->blood_bank_name ?? \'Parakh Voluntary Blood Bank\';
$address = optional($getbloodbank)->address ?? \'Run by Samagra Vikas Jan Kalyan Samiti, Karguvaji Road\';
$licenceNo = optional($getbloodbank)->licence_no ?? \'DR BHANU KUMAR GUPTA\';
$mobile = optional($getbloodbank)->mobile ?? \'\';

$heads = [
    \'Estimated Requirement for the Month (Number of test)\',
    \'Balance at the beginning of the Month (Number of test)\',
    \'Number Received During the Month (Number of test)\',
    \'Number Used during the Month (Number of test)\',
    \'Number damaged/Wasted during Month (Number Of Test)\',
    \'total balance\',
    \'upar stock\',
    \'store stock\',
];';

$content = str_replace($find, $replace, $content);
file_put_contents($file, $content);
echo "Restored SBTC report permission logic!";
