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
        Schema::table('permissions', function (Blueprint $table) {
            $table->boolean('test_links_add')->default(0);
            $table->boolean('test_links_edit')->default(0);
            $table->boolean('test_links_delete')->default(0);
            $table->boolean('test_links_view')->default(0);
            $table->boolean('test_links_view_all')->default(0);

            $table->boolean('study_materials_add')->default(0);
            $table->boolean('study_materials_edit')->default(0);
            $table->boolean('study_materials_delete')->default(0);
            $table->boolean('study_materials_view')->default(0);
            $table->boolean('study_materials_view_all')->default(0);

            $table->boolean('progress_tracker_view')->default(0);
            $table->boolean('progress_tracker_view_all')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn([
                'test_links_add', 'test_links_edit', 'test_links_delete', 'test_links_view', 'test_links_view_all',
                'study_materials_add', 'study_materials_edit', 'study_materials_delete', 'study_materials_view', 'study_materials_view_all',
                'progress_tracker_view', 'progress_tracker_view_all'
            ]);
        });
    }
};
