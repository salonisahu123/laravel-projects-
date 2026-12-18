<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'user_slug')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('user_slug', 100)
                    ->nullable()
                    ->after('avatar');
            });
        }

        // Identify Super Admin user (id = 1 or user having super-admin role) and assign unique slug
        $superAdminUser = DB::table('users')->where('id', 1)->first();
        if ($superAdminUser) {
            DB::table('users')
                ->where('id', 1)
                ->update(['user_slug' => 'super-admin']);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'user_slug')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('user_slug');
            });
        }
    }
};
