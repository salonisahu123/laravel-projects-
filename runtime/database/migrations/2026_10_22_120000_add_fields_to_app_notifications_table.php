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
        Schema::table('app_notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('app_notifications', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id')->index();
            }
            if (!Schema::hasColumn('app_notifications', 'business_id')) {
                $table->unsignedBigInteger('business_id')->nullable()->after('user_id')->index();
            }
            if (!Schema::hasColumn('app_notifications', 'title')) {
                $table->string('title')->nullable()->after('business_id');
            }
            if (!Schema::hasColumn('app_notifications', 'message')) {
                $table->text('message')->nullable()->after('title');
            }
            if (!Schema::hasColumn('app_notifications', 'type')) {
                $table->string('type')->default('alert')->after('message'); // alert, message, request
            }
            if (!Schema::hasColumn('app_notifications', 'icon')) {
                $table->string('icon')->nullable()->after('type');
            }
            if (!Schema::hasColumn('app_notifications', 'icon_color')) {
                $table->string('icon_color')->default('info')->after('icon');
            }
            if (!Schema::hasColumn('app_notifications', 'action_url')) {
                $table->string('action_url')->nullable()->after('icon_color');
            }
            if (!Schema::hasColumn('app_notifications', 'is_read')) {
                $table->boolean('is_read')->default(0)->after('action_url');
            }
            if (!Schema::hasColumn('app_notifications', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('is_read');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_notifications', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'business_id', 'title', 'message', 'type', 'icon', 'icon_color', 'action_url', 'is_read', 'read_at']);
        });
    }
};
