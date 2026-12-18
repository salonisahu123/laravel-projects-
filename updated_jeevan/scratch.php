<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$company = 'acttconnectbloodbank';
$priceQuery = \DB::table('component_testing_prices')
    ->whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$company]);

$componentPrices = (clone $priceQuery)
    ->whereRaw("LOWER(type) = 'component'")
    ->pluck('price', 'name');

echo "componentPrices output:\n";
print_r($componentPrices->toArray());

$patient = \App\Models\Patient::find(3572); // the one in the screenshot
if ($patient) {
    echo "\npatient components:\n";
    foreach ($patient->components as $comp) {
        echo $comp->component . "\n";
    }
}
