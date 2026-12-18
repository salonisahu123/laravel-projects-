<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ess_permission_settings')) {
            Schema::create('ess_permission_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->nullable()->index();
                $table->boolean('geo_tagging_enabled')->default(true);
                $table->boolean('remote_punch_enabled')->default(true);
                $table->boolean('remote_punch_location_only')->default(false);
                $table->boolean('selfie_punch_enabled')->default(true);
                $table->boolean('selfie_punch_location_only')->default(false);
                $table->boolean('allow_viewing_salary_revisions')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ess_permission_settings');
    }
};
