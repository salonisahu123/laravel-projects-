<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change status and cancelled_by_user_type to VARCHAR to support admin_cancelled and admin
        DB::statement("ALTER TABLE `schedules` MODIFY COLUMN `status` VARCHAR(50) DEFAULT 'pending'");
        DB::statement("ALTER TABLE `schedules` MODIFY COLUMN `cancelled_by_user_type` VARCHAR(50) NULL DEFAULT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `schedules` MODIFY COLUMN `status` ENUM('pending','completed','cancelled_by_coach','cancelled_by_student') DEFAULT 'pending'");
        DB::statement("ALTER TABLE `schedules` MODIFY COLUMN `cancelled_by_user_type` ENUM('coach','student') NULL DEFAULT NULL");
    }
};
