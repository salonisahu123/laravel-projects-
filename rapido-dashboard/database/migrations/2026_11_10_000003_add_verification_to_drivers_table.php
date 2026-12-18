<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('verification_status')->default('verified')->after('status'); // verified, pending, rejected
            $table->string('license_document')->nullable()->after('license_number');
            $table->string('vehicle_document')->nullable()->after('license_document');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn(['verification_status', 'license_document', 'vehicle_document']);
        });
    }
};

