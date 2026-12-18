<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$sn = 'AEVL182760051';
$businessName = 'SOMYA VEHICLES PVT.LTD.'; // Based on the whatsapp chat name

$business = \App\Models\Business::where('business_name', 'like', '%SOMYA VEHICLE%')->first();

if (!$business) {
    echo "Business not found.\n";
    exit;
}

echo "Found Business: " . $business->business_name . " (ID: " . $business->id . ")\n";

$device = \App\Models\BiometricDevice::firstOrNew(['sync_code' => $sn]);

if ($device->exists) {
    echo "Device already exists with ID: " . $device->id . " associated with Business ID: " . $device->business_id . "\n";
} else {
    $device->business_id = $business->id;
    $device->device_name = 'Main Biometric Machine';
    $device->status = 'active';
    // Add any other required fields for BiometricDevice table
    try {
        $device->save();
        echo "Device AEVL182760051 successfully added for business: " . $business->business_name . "\n";
    } catch (\Exception $e) {
        echo "Error saving device: " . $e->getMessage() . "\n";
    }
}
