<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('states')) {
            Schema::create('states', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('lgd_code')->nullable()->unique();
                $table->string('name', 150)->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            return;
        }

        Schema::table('states', function (Blueprint $table) {
            if (!Schema::hasColumn('states', 'lgd_code')) {
                $table->unsignedInteger('lgd_code')
                    ->nullable()
                    ->unique()
                    ->after('id');
            }

            if (!Schema::hasColumn('states', 'name')) {
                $table->string('name', 150)
                    ->nullable()
                    ->after('lgd_code');
            }

            if (!Schema::hasColumn('states', 'status')) {
                $table->boolean('status')
                    ->default(true)
                    ->after('name');
            }

            if (!Schema::hasColumn('states', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }

            if (!Schema::hasColumn('states', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Existing states table ko delete nahi karenge.
    }
};