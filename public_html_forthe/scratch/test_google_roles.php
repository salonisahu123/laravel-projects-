<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Role;
use App\Models\JobSeeker;
use App\Models\JobRecruiter;
use App\Models\PropertyRegistration;
use App\Models\AssetSeller;
use App\Models\AssetBuyer;
use App\Models\AssetRegistration;

echo "--- Testing Google Login Auto-Registration Logic ---\n";

$testRoles = [
    'job-seeker' => 'job_seekers',
    'recruiter' => 'job_recruiters',
    'property-owner' => 'property_registrations',
    'property-buyer' => 'property_registrations',
    'asset-seller' => 'asset_sellers & asset_registrations',
    'asset-buyer' => 'asset_buyers & asset_registrations',
];

foreach ($testRoles as $roleSlug => $targetTable) {
    echo "Testing role: {$roleSlug} (Target: {$targetTable})... ";
    $role = Role::where('slug', $roleSlug)->first();
    if ($role) {
        echo "ROLE FOUND (ID: {$role->id}). SUCCESS.\n";
    } else {
        echo "ROLE NOT FOUND! FAILED.\n";
    }
}
