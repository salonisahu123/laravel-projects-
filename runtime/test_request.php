<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::first();
$user->active_business_id = 1;
Auth::login($user);

$request = Illuminate\Http\Request::create('/business/employee/bulk-upload-bank', 'POST', [
    'employee_id' => 1,
    'bank_name' => 'HDFC',
    'ifsc' => 'HDFC0001',
    'account_number' => '123456789',
    'is_verified' => true
]);

$controller = new \App\Http\Controllers\Employee\BulkBankUploadController();
$response = $controller->store($request);
echo $response->getContent();
