<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('inhouse_prefix')->nullable()->default('I');
            $table->string('camp_prefix')->nullable()->default('C');
            $table->string('apheresis_prefix')->nullable()->default('A');
            $table->string('import_prefix')->nullable()->default('L');
            $table->boolean('apheresis_independent_sequence')->default(false);
            $table->unsignedInteger('apheresis_start_number')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'inhouse_prefix',
                'camp_prefix',
                'apheresis_prefix',
                'import_prefix',
                'apheresis_independent_sequence',
                'apheresis_start_number',
            ]);
        });
    }
};
?>
