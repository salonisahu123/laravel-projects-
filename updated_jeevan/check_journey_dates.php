<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$journeys = App\Models\DonorJourney::with('donor')
    ->where(function($q) {
        $q->whereNull('ttd_validation_date')
          ->orWhereNull('ttd_validation_time');
    })
    ->orderBy('id', 'desc')
    ->limit(10)
    ->get();

echo "Incomplete journeys count: " . $journeys->count() . "\n";
foreach($journeys as $j) {
    echo "Journey ID {$j->id} | Donor {$j->donor_id} ({$j->donor->unique_number}):\n";
    echo "  BG Date: '{$j->blood_group_date}' Time: '{$j->blood_group_time}'\n";
    echo "  Validate Date: '{$j->blood_group_validate_date}' Time: '{$j->blood_group_validate_time}'\n";
    echo "  Comp Date: '{$j->component_processing_date}' Time: '{$j->component_processing_time}'\n";
    echo "  TTD Proc Date: '{$j->ttd_processing_date}' Time: '{$j->ttd_processing_time}'\n";
    echo "  TTD Val Date: '{$j->ttd_validation_date}' Time: '{$j->ttd_validation_time}'\n\n";
}
