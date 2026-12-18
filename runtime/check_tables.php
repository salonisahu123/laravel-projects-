<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$mp = \App\Models\MissingPunchRequest::find(1);
if ($mp && $mp->employee_id == 27) {
    $mp->employee_id = 29; // Satish Koshta's user_id
    $mp->save();
    echo "Updated MissingPunch 1 employee_id to 29 (Satish Koshta's user_id)\n";
} else {
    echo "MissingPunch 1: " . ($mp ? "current employee_id is {$mp->employee_id}" : "not found") . "\n";
}
