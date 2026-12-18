<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pjWithBag = DB::table('patient_journeys')->whereNotNull('bag_id')->where('bag_id', '!=', '')->count();
echo "patient_journeys with bag_id: $pjWithBag\n";

$pjSample = DB::table('patient_journeys')->whereNotNull('bag_id')->where('bag_id', '!=', '')->limit(5)->get();
foreach($pjSample as $p) {
    echo "PJ ID: {$p->id}, Patient ID: {$p->patient_id}, Bag ID: '{$p->bag_id}'\n";
}

