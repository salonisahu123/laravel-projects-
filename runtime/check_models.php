<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$models = [
    \App\Models\BusinessUnit::class,
    \App\Models\Location::class,
    \App\Models\CostCenter::class,
    \App\Models\Department::class,
    \App\Models\Designation::class,
    \App\Models\ShiftPolicy::class,
    \App\Models\WeekOffPolicy::class,
];

foreach ($models as $model) {
    $instance = new $model;
    echo class_basename($model) . ': ' . implode(', ', $instance->getFillable()) . "\n";
}
