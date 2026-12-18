<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('permissions', function (Blueprint $table) {

            $table->json('permissions')
                  ->nullable()
                  ->after('module_name')
                  ->change();

        });
    }

    public function down()
    {
        Schema::table('permissions', function (Blueprint $table) {

            $table->json('permissions')
                  ->nullable()
                  ->after('updated_at')
                  ->change();

        });
    }
};