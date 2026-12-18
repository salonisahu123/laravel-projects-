<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Donor;
use App\Models\User;

try {
    $user = User::first();
    $d = Donor::create([
        'prefix' => 'Mr.',
        'first_name' => 'ATUL',
        'mobile' => '9500014905',
        'age' => 42,
        'gender' => 'Male',
        'address' => 'Mehkar',
        'state' => 'Maharastra',
        'district' => 'Buldhana',
        'donor_type' => 'Camp',
        'counselling_by' => 'Akash',
        'user_id' => $user->id,
        'blood_bank_name' => 'Some Bank',
        'unique_number' => 'PVB26-00001',
        
        'blood_group' => 'A+',
        'weight' => '58',
        'hb' => '>12.5',
        'technician_name' => 'Akash',
        'bp' => '130/80',
        'pulse' => '80',
        
        'donation_date' => '0026-09-20',
        'donation_time' => '09:41',
        
        'created_at' => '0026-09-20 23:59:00',
        'updated_at' => '0026-09-20 23:59:00',
    ]);
    echo "Success!\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
