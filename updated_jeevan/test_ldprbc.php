<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$patientId = 3571;
$patient = \App\Models\Patient::with('components')->find($patientId);
$PatientJourney = \App\Models\PatientJourney::where('patient_id',$patientId)->first();

$patientComponentsByBase = collect();
if ($patient && $patient->components->isNotEmpty()) {
    foreach ($patient->components as $component) {
        $componentName = strtoupper(trim($component->component)); 
        preg_match('/^[A-Z]+(?:-[A-Z]+)?/', $componentName, $m);
        $base = $m[0] ?? $componentName;
        $base = str_replace('-', '', $base);

        $patientComponentsByBase->put(
            $base,
            $patientComponentsByBase->get($base, collect())->push([
                'name' => $componentName, 
            ])
        );
    }
}

$allowedBloodGroups = [$PatientJourney->blood_group];

$stockQuery = \App\Models\DonorBloodGroupStockDetail::with([
    'componentData'=>fn($q)=>$q->whereDate('expired_date','>=',now()),
    'bloodStock:id,blood_group_name',
    'donor:id,first_name,last_name,segment,blood_bank_name,user_id'
])
->whereHas('bloodStock',function($q) use($allowedBloodGroups){
    $q->whereIn('blood_group_name',$allowedBloodGroups);
})
->where('status','available');

$stockDetails = $stockQuery->get();

$allAvailableBags = [];
if($stockDetails->isNotEmpty()){
    $allAvailableBags = $stockDetails->map(function($detail){
        $cd = $detail->componentData;
        if (!$cd) return null;
        
        $componentName = $cd->component ?? '';
        preg_match('/^[A-Z]+(?:-[A-Z]+)?/', strtoupper($componentName),$m);
        $stockBase = $m[0] ?? '';
        $stockBase = str_replace('-', '', $stockBase); 
        return [
            'component_name'=>strtoupper($componentName),
            'base'=>$stockBase,
            'available_vol'=>(float)($cd?->available_vol ?? 0),
        ];
    })
    ->filter(fn($b)=> $b !== null && $b['available_vol']>0) 
    ->values();
}

echo "LDPRBC patient components:\n";
print_r($patientComponentsByBase->get('LDPRBC'));

echo "LDPRBC available bags:\n";
print_r(collect($allAvailableBags)->filter(fn($b) => $b['base'] === 'LDPRBC')->toArray());
