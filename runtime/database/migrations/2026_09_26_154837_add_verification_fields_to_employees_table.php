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
        Schema::table('employees', function (Blueprint $table) {
            $table->boolean('is_face_verified')->default(false)->after('face_registered');
            $table->timestamp('face_verified_at')->nullable()->after('is_face_verified');
            $table->unsignedBigInteger('face_verified_by')->nullable()->after('face_verified_at');
            $table->boolean('is_details_verified')->default(false)->after('face_verified_by');
            $table->timestamp('details_verified_at')->nullable()->after('is_details_verified');
            $table->unsignedBigInteger('details_verified_by')->nullable()->after('details_verified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'is_face_verified', 'face_verified_at', 'face_verified_by',
                'is_details_verified', 'details_verified_at', 'details_verified_by'
            ]);
        });
    }
};
