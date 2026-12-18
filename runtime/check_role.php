<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = \App\Models\User::where('email', 'admin@showroom.com')->first();
echo json_encode($u ? clone $u->roles->pluck('name') : null);
