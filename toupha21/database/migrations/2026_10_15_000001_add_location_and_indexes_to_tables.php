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
        Schema::table('inquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('inquiries', 'location')) {
                $table->string('location')->nullable()->after('email');
            }
            $table->index('status');
            $table->index('created_at');
            $table->index('category');
        });

        Schema::table('home_cards', function (Blueprint $table) {
            $table->index(['section', 'is_active', 'sort_order']);
        });

        Schema::table('diaries', function (Blueprint $table) {
            $table->index(['category', 'is_active']);
        });

        Schema::table('keychains', function (Blueprint $table) {
            $table->index(['category', 'is_active']);
        });

        Schema::table('card_holders', function (Blueprint $table) {
            $table->index(['category', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['category']);
            if (Schema::hasColumn('inquiries', 'location')) {
                $table->dropColumn('location');
            }
        });

        Schema::table('home_cards', function (Blueprint $table) {
            $table->dropIndex(['section', 'is_active', 'sort_order']);
        });

        Schema::table('diaries', function (Blueprint $table) {
            $table->dropIndex(['category', 'is_active']);
        });

        Schema::table('keychains', function (Blueprint $table) {
            $table->dropIndex(['category', 'is_active']);
        });

        Schema::table('card_holders', function (Blueprint $table) {
            $table->dropIndex(['category', 'is_active']);
        });
    }
};
