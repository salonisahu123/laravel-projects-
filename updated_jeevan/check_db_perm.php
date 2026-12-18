<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cols = \DB::table('information_schema.columns')
    ->where('table_schema', \DB::getDatabaseName())
    ->where('table_name', 'permissions')
    ->where('column_name', 'like', '%counter_report%')
    ->pluck('column_name');

echo json_encode($cols);
