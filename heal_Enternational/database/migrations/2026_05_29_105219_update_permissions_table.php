<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('permissions', function (Blueprint $table) {

            // NEW JSON COLUMN
            $table->json('permissions')->nullable();

        });

        Schema::table('permissions', function (Blueprint $table) {

            // REMOVE OLD COLUMNS
            $table->dropColumn([
                'view_own',
                'view_all',
                'add',
                'edit',
                'delete'
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('permissions', function (Blueprint $table) {

            // REMOVE JSON COLUMN
            $table->dropColumn('permissions');

        });

        Schema::table('permissions', function (Blueprint $table) {

            // ADD OLD COLUMNS BACK
            $table->boolean('view_own')->default(0);
            $table->boolean('view_all')->default(0);
            $table->boolean('add')->default(0);
            $table->boolean('edit')->default(0);
            $table->boolean('delete')->default(0);

        });
    }
};