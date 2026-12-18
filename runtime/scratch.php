<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$device = \App\Models\BiometricDevice::first();
if (!$device) {
    echo "No device found.\n";
    exit;
}

$business_id = $device->business_id;

$employee = \App\Models\Employee::where('business_id', $business_id)->first();
if (!$employee) {
    echo "No employee found.\n";
    exit;
}

$profile = \App\Models\EmployeeProfile::firstOrCreate(['employee_id' => $employee->id]);
$profile->biometric_code = 'TEST101';
$profile->save();

$request = Illuminate\Http\Request::create('/api/biometric/sync', 'POST', [
    'sync_code' => $device->sync_code,
    'sync_pin' => $device->sync_pin,
    'logs' => [
        [
            'biometric_code' => 'TEST101',
            'punch_time' => now()->subHours(8)->format('Y-m-d H:i:s'),
        ],
        [
            'biometric_code' => 'TEST101',
            'punch_time' => now()->format('Y-m-d H:i:s'),
        ]
    ]
]);

$response = app()->handle($request);
echo "Response: " . $response->getContent() . "\n";
