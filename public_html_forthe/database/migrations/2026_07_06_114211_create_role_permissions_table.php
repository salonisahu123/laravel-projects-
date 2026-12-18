<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();

            // role_permissions.role_id -> roles.id
            $table->unsignedBigInteger('role_id');

            // role_permissions.permission_id -> permissions.id
            $table->unsignedBigInteger('permission_id');

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->foreign('role_id')
                ->references('id')
                ->on('roles')
                ->cascadeOnDelete();

            $table->foreign('permission_id')
                ->references('id')
                ->on('permissions')
                ->cascadeOnDelete();

            // Same permission same role ko dobara assign nahi hogi
            $table->unique(['role_id', 'permission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};