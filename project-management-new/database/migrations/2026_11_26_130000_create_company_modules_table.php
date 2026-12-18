<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('company_modules')) {
            Schema::create('company_modules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('company_id')->unique();
                $table->boolean('projects')->default(true);
                $table->boolean('tasks')->default(true);
                $table->boolean('planning')->default(true);
                $table->boolean('timesheets')->default(true);
                $table->boolean('testings')->default(true);
                $table->boolean('performance')->default(true);
                $table->boolean('leads')->default(true);
                $table->boolean('clients')->default(true);
                $table->boolean('quotations')->default(true);
                $table->boolean('chats')->default(true);
                $table->boolean('meetings')->default(true);
                $table->boolean('tickets')->default(true);
                $table->boolean('employees')->default(true);
                $table->boolean('departments')->default(true);
                $table->boolean('teams')->default(true);
                $table->boolean('roles_permissions')->default(true);
                $table->timestamps();

                $table->index('company_id');
            });

            // Initialize existing companies with default all-modules enabled
            $companies = DB::table('users')->where('is_admin', 'COM')->pluck('id');
            foreach ($companies as $cId) {
                DB::table('company_modules')->insertOrIgnore([
                    'company_id' => $cId,
                    'projects' => true,
                    'tasks' => true,
                    'planning' => true,
                    'timesheets' => true,
                    'testings' => true,
                    'performance' => true,
                    'leads' => true,
                    'clients' => true,
                    'quotations' => true,
                    'chats' => true,
                    'meetings' => true,
                    'tickets' => true,
                    'employees' => true,
                    'departments' => true,
                    'teams' => true,
                    'roles_permissions' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('company_modules');
    }
};
