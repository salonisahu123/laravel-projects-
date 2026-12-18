<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('project_member_histories')) {
            Schema::create('project_member_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('assigned_by')->nullable();
                $table->unsignedBigInteger('unassigned_by')->nullable();
                $table->timestamp('assigned_at')->nullable();
                $table->timestamp('unassigned_at')->nullable();
                $table->string('status', 20)->default('active')->index(); // active, unassigned
                $table->text('remarks')->nullable();
                $table->timestamps();
            });

            // Backfill existing active project_members so current projects immediately have baseline history
            if (Schema::hasTable('project_members') && Schema::hasTable('projects')) {
                $existing = DB::table('project_members')
                    ->join('projects', 'project_members.project_id', '=', 'projects.id')
                    ->select(
                        'project_members.project_id',
                        'project_members.member_id',
                        'project_members.created_at as pm_created_at',
                        'projects.auth_id',
                        'projects.created_at as proj_created_at'
                    )
                    ->get();

                $rows = [];
                foreach ($existing as $row) {
                    $assignedAt = $row->pm_created_at ?? $row->proj_created_at ?? now();
                    $rows[] = [
                        'project_id'    => $row->project_id,
                        'user_id'       => $row->member_id,
                        'assigned_by'   => $row->auth_id,
                        'unassigned_by' => null,
                        'assigned_at'   => $assignedAt,
                        'unassigned_at' => null,
                        'status'        => 'active',
                        'remarks'       => 'Initial project assignment',
                        'created_at'    => $assignedAt,
                        'updated_at'    => now(),
                    ];
                }

                if (!empty($rows)) {
                    foreach (array_chunk($rows, 100) as $chunk) {
                        DB::table('project_member_histories')->insert($chunk);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_member_histories');
    }
};
