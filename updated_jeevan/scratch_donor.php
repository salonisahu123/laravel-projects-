<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$donor = App\Models\Donor::find(1);
if ($donor) {
    echo "Donor Step: " . $donor->step . "\n";
    echo "donorJourneyComponentDatas:\n";
    print_r($donor->donorJourneyComponentDatas->toArray());
    echo "\nbloodBagSubComponents:\n";
    print_r($donor->bloodBagSubComponents->toArray());
}
