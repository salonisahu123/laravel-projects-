<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(85); // Wait, I don't know the exact user ID the user is logged in as. 
// But the screenshot shows they saved it, let's look at `created_at` or `blood_group_test_by`.
// `blood_group_test_by` was 85!
echo "User ID: {$user->id}\n";
echo "Blood Bank Name: {$user->blood_bank_name}\n";
echo "Role ID: {$user->role_id}\n";
echo "Is Admin: {$user->is_admin}\n";

$canViewAll  = \App\Helpers\PermissionHelper::check('donor_view_all', $user) || strtolower($user->is_admin) === 'admin';
$canViewBank = \App\Helpers\PermissionHelper::check('donor_view_bank', $user) || strtolower($user->role_id) === 'admin';
$canViewOwn  = \App\Helpers\PermissionHelper::check('donor_view_own', $user);

echo "canViewAll: " . ($canViewAll ? 'true' : 'false') . "\n";
echo "canViewBank: " . ($canViewBank ? 'true' : 'false') . "\n";
echo "canViewOwn: " . ($canViewOwn ? 'true' : 'false') . "\n";
