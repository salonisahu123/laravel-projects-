<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

$columns = Schema::getColumns('donors');
foreach($columns as $c) {
    echo $c['name'] . " - " . $c['type_name'] . " - Nullable: " . ($c['nullable'] ? 'Yes' : 'No') . "\n";
}
