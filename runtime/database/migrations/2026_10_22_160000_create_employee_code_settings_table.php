<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('employee_code_settings')) {
            Schema::create('employee_code_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->nullable()->index();
                $table->boolean('auto_generate')->default(true);
                $table->string('prefix', 50)->nullable()->default('SOM');
                $table->integer('length')->default(3);
                $table->string('suffix', 50)->nullable();
                $table->integer('next_number')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_code_settings');
    }
};
