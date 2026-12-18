<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

if (!Schema::hasTable('face_registration_requests')) {
    Schema::create('face_registration_requests', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('business_id')->nullable();
        $table->unsignedBigInteger('employee_id');
        $table->longText('face_image');
        $table->string('status', 20)->default('Pending');
        $table->unsignedBigInteger('approved_by')->nullable();
        $table->string('admin_remark')->nullable();
        $table->timestamp('approved_at')->nullable();
        $table->timestamps();
    });
    echo "Table created successfully\n";
} else {
    echo "Table already exists\n";
}
