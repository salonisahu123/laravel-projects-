<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$query = \App\Models\Donor::with(['user', 'donorJourneys'])
    ->where('step', 'completed')
    ->where('status', '!=', 'inactive')
    ->whereNotIn('donor_type', ['CAMP', 'IMPORT DATA', 'camp', 'import data'])
    ->where(function ($q) {
        $q->whereNull('camp_id')->orWhere('camp_id', 0);
    })
    ->where(function ($q) {
        $q->whereNull('camp_excel_import_id')->orWhere('camp_excel_import_id', 0);
    })
    ->whereNotNull('unique_number')
    ->orderBy('id', 'asc')
    ->take(10)
    ->get();

foreach($query as $d) {
    echo "ID: {$d->id} | Name: {$d->first_name} | Tech: '{$d->technician_name}' | MO: '{$d->medical_officer}' | BB: '{$d->blood_bank_name}' | UserID: {$d->user_id}\n";
}

