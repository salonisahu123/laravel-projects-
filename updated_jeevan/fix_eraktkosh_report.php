<?php
$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\MIS-report\tables_eraktkosh_report.blade.php';
$content = file_get_contents($file);

$find = '@php
$user = auth()->user();

$bloodBankName = optional($user)->blood_bank_name
    ?? \'Parakh Voluntary Blood Bank\';

$address = optional($user)->address
    ?? \'Run by Samagra Vikas Jan Kalyan Samiti, Karguvaji Road\';

$licenceNo = optional($user)->licence_no
    ?? \'DR BHANU KUMAR GUPTA\';

$mobile = optional($user)->mobile ?? \'\';';

$replace = '@php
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
$mobile = optional($getbloodbank)->mobile ?? \'\';';

$content = str_replace($find, $replace, $content);
file_put_contents($file, $content);
echo "Fixed ERAKTKOSH report permission check!";
