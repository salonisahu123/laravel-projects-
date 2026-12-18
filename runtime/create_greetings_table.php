<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Schema::create('greeting_settings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('business_id')->nullable();
    $table->string('type');
    $table->boolean('is_enabled')->default(true);
    $table->boolean('send_to_managers')->default(false);
    $table->boolean('post_on_feed')->default(true);
    $table->string('subject')->nullable();
    $table->text('body')->nullable();
    $table->timestamps();
});

echo "Table created.\n";
