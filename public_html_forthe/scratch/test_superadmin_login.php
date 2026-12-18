<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Request;

echo "--- Testing Super Admin Login Bypass Logic ---\n";

$superAdmin = User::where('user_slug', 'super-admin')->first();
if ($superAdmin) {
    echo "Super Admin Found: {$superAdmin->name} ({$superAdmin->email}), user_slug: {$superAdmin->user_slug}\n";
    $isSuperAdmin = ($superAdmin->user_slug === 'super-admin') || $superAdmin->roles()->where('roles.slug', 'super-admin')->exists();
    echo "Bypass Portal Role Check for Super Admin? " . ($isSuperAdmin ? 'YES (Passed)' : 'NO (Failed)') . "\n";
} else {
    echo "Super Admin NOT found!\n";
}

$normalUser = User::where('email', 'anjali.dev2708@gmail.com')->first();
if ($normalUser) {
    echo "Normal User Found: {$normalUser->name} ({$normalUser->email}), user_slug: " . var_export($normalUser->user_slug, true) . "\n";
    $isSuperAdmin = ($normalUser->user_slug === 'super-admin') || $normalUser->roles()->where('roles.slug', 'super-admin')->exists();
    echo "Bypass Portal Role Check for Normal User? " . ($isSuperAdmin ? 'YES (Failed)' : 'NO (Passed - Mandatory Role Check active)') . "\n";
}
