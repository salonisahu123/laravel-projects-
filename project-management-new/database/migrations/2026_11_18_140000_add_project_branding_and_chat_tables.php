<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (!Schema::hasColumn('projects', 'project_logo')) {
                    $table->string('project_logo', 500)->nullable()->after('project_file');
                }
                if (!Schema::hasColumn('projects', 'project_logo_dark')) {
                    $table->string('project_logo_dark', 500)->nullable()->after('project_logo');
                }
                if (!Schema::hasColumn('projects', 'brand_colors')) {
                    $table->longText('brand_colors')->nullable()->after('project_logo_dark');
                }
                if (!Schema::hasColumn('projects', 'brand_fonts')) {
                    $table->string('brand_fonts', 255)->nullable()->after('brand_colors');
                }
                if (!Schema::hasColumn('projects', 'brand_guidelines')) {
                    $table->longText('brand_guidelines')->nullable()->after('brand_fonts');
                }
            });
        }

        if (!Schema::hasTable('project_messages')) {
            Schema::create('project_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('sender_id')->index();
                $table->longText('message')->nullable();
                $table->string('attachment', 500)->nullable();
                $table->string('attachment_name', 255)->nullable();
                $table->string('attachment_type', 30)->nullable(); // image, video, pdf, file
                $table->longText('read_by')->nullable(); // JSON array of user IDs
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_messages');

        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                foreach (['project_logo', 'project_logo_dark', 'brand_colors', 'brand_fonts', 'brand_guidelines'] as $col) {
                    if (Schema::hasColumn('projects', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
