<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            if (!Schema::hasColumn('shops', 'category_type')) {
                $table->enum('category_type', ['private', 'public', 'government'])
                      ->default('private')
                      ->after('category_id');
            }
            if (!Schema::hasColumn('shops', 'latitude')) {
                $table->decimal('latitude', 10, 8)->nullable()->after('city');
            }
            if (!Schema::hasColumn('shops', 'longitude')) {
                $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('shops', 'is_free_entry')) {
                $table->boolean('is_free_entry')->default(false)->after('shop_status');
            }
            if (!Schema::hasColumn('shops', 'payment_id')) {
                $table->string('payment_id')->nullable()->after('is_free_entry');
            }
            if (!Schema::hasColumn('shops', 'department_name')) {
                $table->string('department_name')->nullable()->after('category_type');
            }
            if (!Schema::hasColumn('shops', 'office_name')) {
                $table->string('office_name')->nullable()->after('department_name');
            }
            if (!Schema::hasColumn('shops', 'officer_name')) {
                $table->string('officer_name')->nullable()->after('office_name');
            }
            if (!Schema::hasColumn('shops', 'priority')) {
                $table->integer('priority')->default(1)->after('shop_status');
            }
            if (!Schema::hasColumn('shops', 'subcategory_id')) {
                $table->unsignedBigInteger('subcategory_id')->nullable()->after('category_id');
            }
            if (!Schema::hasColumn('shops', 'catlog_0')) {
                $table->string('catlog_0')->nullable()->after('shop_image');
            }
            if (!Schema::hasColumn('shops', 'catlog_1')) {
                $table->string('catlog_1')->nullable()->after('catlog_0');
            }
            if (!Schema::hasColumn('shops', 'catlog_2')) {
                $table->string('catlog_2')->nullable()->after('catlog_1');
            }
            if (!Schema::hasColumn('shops', 'catlog_3')) {
                $table->string('catlog_3')->nullable()->after('catlog_2');
            }
            if (!Schema::hasColumn('shops', 'catlog_4')) {
                $table->string('catlog_4')->nullable()->after('catlog_3');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['category_type', 'latitude', 'longitude', 'is_free_entry', 'payment_id'] as $col) {
                if (Schema::hasColumn('shops', $col)) {
                    $columnsToDrop[] = $col;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
