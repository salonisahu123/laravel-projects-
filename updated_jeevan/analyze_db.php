<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$db = \DB::getDatabaseName();
$cols = \DB::table('information_schema.columns')
  ->where('table_schema', $db)
  ->whereIn('column_name', ['blood_bank_name', 'blood_bank_id', 'user_id', 'donor_id', 'patient_id', 'camp_id', 'fractionation_id', 'camp_duty_id', 'role_id'])
  ->select('table_name', 'column_name')
  ->get();
  
$schema = [];
foreach($cols as $c) {
    $schema[$c->column_name][] = $c->table_name;
}
echo json_encode($schema, JSON_PRETTY_PRINT);
