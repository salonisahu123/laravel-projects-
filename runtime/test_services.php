<?php 
require 'vendor/autoload.php'; 
$app = require_once 'bootstrap/app.php'; 
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class); 
$kernel->bootstrap(); 

try {
    $response = Illuminate\Support\Facades\Http::get('http://web.cloudwhatsapp.com/wapp/api/send', [
        'apikey' => '132906ec45da4aacb896c2e2698fa3c2', 
        'number' => '7223903303', 
        'mobile' => '7223903303', 
        'msg' => 'test'
    ]); 
    echo "WhatsApp Status: " . $response->status() . "\n";
    echo "WhatsApp Body: " . $response->body() . "\n";
} catch (\Exception $e) {
    echo "WhatsApp Error: " . $e->getMessage() . "\n";
}

try {
    Illuminate\Support\Facades\Mail::to('patilaishwarya318@gmail.com')->send(new \App\Mail\MobileLoginDetailsMail(
        'Aishwarya',
        'BUS0001',
        'EMP008',
        '123456',
        'SOMYA AUTOCAR'
    ));
    echo "Email template sent successfully.\n";
} catch (\Exception $e) {
    echo "Email template Error: " . $e->getMessage() . "\n";
}
