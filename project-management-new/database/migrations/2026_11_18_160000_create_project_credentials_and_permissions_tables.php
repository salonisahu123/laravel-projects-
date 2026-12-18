<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add granular Project Workspace & Credentials permissions to `permissions` table (1 = No, 2 = Yes)
        if (Schema::hasTable('permissions')) {
            Schema::table('permissions', function (Blueprint $table) {
                $newCols = [
                    'project_full_info_view',
                    'project_credential_view',
                    'project_credential_add',
                    'project_credential_edit',
                    'project_credential_delete',
                    'project_credential_history',
                    'project_brand_edit',
                    'project_chat_access',
                    'project_history_view',
                    'performance_view_all',
                ];
                foreach ($newCols as $col) {
                    if (!Schema::hasColumn('permissions', $col)) {
                        $table->tinyInteger($col)->default(1);
                    }
                }
            });
        }

        // 2. Centralized Project Credentials Vault
        if (!Schema::hasTable('project_credentials')) {
            Schema::create('project_credentials', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('credential_type', 50)->default('other'); // mobile_app, website_user, website_admin, software, instagram, facebook, youtube_social, other
                $table->string('title');
                $table->string('login_url', 500)->nullable();
                $table->string('username', 255)->nullable();
                $table->text('password')->nullable(); // Encrypted at rest via Laravel Crypt
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 3. Complete Credential & Password Change Audit History
        if (!Schema::hasTable('project_credential_histories')) {
            Schema::create('project_credential_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('credential_id')->nullable()->index();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('changed_by')->nullable()->index();
                $table->string('credential_title')->nullable();
                $table->string('credential_type', 50)->nullable();
                $table->string('action', 30)->default('updated'); // created, updated, deleted
                $table->string('old_username', 255)->nullable();
                $table->string('new_username', 255)->nullable();
                $table->text('old_password')->nullable(); // Encrypted
                $table->text('new_password')->nullable(); // Encrypted
                $table->string('old_login_url', 500)->nullable();
                $table->string('new_login_url', 500)->nullable();
                $table->text('change_reason')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_credential_histories');
        Schema::dropIfExists('project_credentials');

        if (Schema::hasTable('permissions')) {
            Schema::table('permissions', function (Blueprint $table) {
                $cols = [
                    'project_full_info_view',
                    'project_credential_view',
                    'project_credential_add',
                    'project_credential_edit',
                    'project_credential_delete',
                    'project_credential_history',
                    'project_brand_edit',
                    'project_chat_access',
                    'project_history_view',
                    'performance_view_all',
                ];
                foreach ($cols as $c) {
                    if (Schema::hasColumn('permissions', $c)) {
                        $table->dropColumn($c);
                    }
                }
            });
        }
    }
};
