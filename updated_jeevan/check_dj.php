<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(85);
Auth::login($user);

$donorID = 2968;
$canViewAll  = \App\Helpers\PermissionHelper::check('donor_view_all')
                || strtolower($user->is_admin) === 'admin';

$canViewBank = \App\Helpers\PermissionHelper::check('donor_view_bank')
                || strtolower($user->role_id) === 'admin';

$canViewOwn  = \App\Helpers\PermissionHelper::check('donor_view_own');
$userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

$donorPermissionScope = function ($query) use (
    $canViewAll,
    $canViewBank,
    $canViewOwn,
    $user,
    $userBank
) {
    if ($canViewAll) {
        return;
    }
    if ($canViewBank) {
        $query->whereRaw(
            "LOWER(REPLACE(blood_bank_name,' ','')) = ?",
            [$userBank]
        );
    } elseif ($canViewOwn) {
        $query->where('user_id', $user->id);
    } else {
        $query->whereRaw('1 = 0');
    }
};

$donorJourney = \App\Models\DonorJourney::where('donor_id', $donorID)
    ->whereNull('ttd_validation_date')
    ->whereNull('ttd_validation_time')
    ->whereHas('donor', $donorPermissionScope)
    ->first();

echo "donorJourney: " . ($donorJourney ? $donorJourney->id : "NULL") . "\n";
