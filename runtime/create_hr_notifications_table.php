<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Schema::create('hr_notifications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('business_id')->nullable();
    $table->string('subject');
    $table->text('message');
    $table->string('attachment_path')->nullable();
    $table->string('sent_to_type')->default('multiple'); // 'single', 'multiple'
    $table->json('sent_to_details')->nullable(); 
    $table->dateTime('send_date')->nullable();
    $table->string('status')->default('sent'); // 'sent', 'scheduled'
    $table->timestamps();
});

echo "Table created.\n";
