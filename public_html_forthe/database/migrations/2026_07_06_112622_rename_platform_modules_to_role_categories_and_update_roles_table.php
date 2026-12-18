<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove old roles.module_id foreign key first
        Schema::table('roles', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
        });

        // Rename roles.module_id -> roles.role_category_id
        Schema::table('roles', function (Blueprint $table) {
            $table->renameColumn('module_id', 'role_category_id');
        });

        // Rename platform_modules table -> role_categories
        Schema::rename('platform_modules', 'role_categories');

        // Add new foreign key
        Schema::table('roles', function (Blueprint $table) {
            $table->foreign('role_category_id')
                ->references('id')
                ->on('role_categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Remove new foreign key
        Schema::table('roles', function (Blueprint $table) {
            $table->dropForeign(['role_category_id']);
        });

        // Rename role_categories -> platform_modules
        Schema::rename('role_categories', 'platform_modules');

        // Rename roles.role_category_id -> roles.module_id
        Schema::table('roles', function (Blueprint $table) {
            $table->renameColumn('role_category_id', 'module_id');
        });

        // Restore old foreign key
        Schema::table('roles', function (Blueprint $table) {
            $table->foreign('module_id')
                ->references('id')
                ->on('platform_modules')
                ->nullOnDelete();
        });
    }
};