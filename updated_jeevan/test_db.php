<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$bags = \App\Models\DonorBloodGroupStockDetail::whereHas('bloodStock', function($q) {
    $q->where('blood_group_name', 'O+');
})
->whereHas('componentData', function($q) {
    $q->where('component', 'LDPRBC');
})
->where('status', 'available')
->with('componentData')
->get();

echo json_encode($bags->toArray(), JSON_PRETTY_PRINT);
