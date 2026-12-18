<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // 1. add role_id column
            $table->foreignId('role_id')
                ->nullable()
                ->after('id')
                ->constrained('roles')
                ->onDelete('cascade');

        });

        // 2. migrate old role data to role_id
        if (DB::getDriverName() === 'sqlite') {
            DB::statement("
                UPDATE users 
                SET role_id = (SELECT id FROM roles WHERE roles.slug = users.role)
            ");
        } else {
            DB::statement("
                UPDATE users 
                JOIN roles ON users.role = roles.slug
                SET users.role_id = roles.id
            ");
        }

        // 3. drop old role column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // restore role column
            $table->string('role')->nullable()->after('id');

        });

        // rollback data
        DB::statement("
            UPDATE users 
            JOIN roles ON users.role_id = roles.id
            SET users.role = roles.slug
        ");

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};