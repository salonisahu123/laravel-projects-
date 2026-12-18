<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('component_testing_masters', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['component', 'testing']);
            $table->string('name');
            $table->timestamps();
        });

        $components = [
            'PRBC', 'WHB', 'WB_ALIQUOT-A', 'WB_ALIQUOT-B', 'WB_ALIQUOT-C', 'WB_ALIQUOT-D',
            'SDP', 'SDP-1', 'SDP-2', 'COV-CVP', 'COV-CVP-1', 'COV-CVP-2', 'PRP',
            'PRBC_ALIQUOT-A', 'PRBC_ALIQUOT-B', 'PRBC_ALIQUOT-C', 'PRBC_ALIQUOT-D',
            'RDP', 'RDP_ALIQUOT-A', 'RDP_ALIQUOT-B', 'FFP', 'FFP_ALIQIOT-A', 'FFP_ALIQIOT-B',
            'LD-PRBC', 'LD-PRBC_ALIQUOT-A', 'LD-PRBC_ALIQUOT-B', 'LD-PRBC_ALIQUOT-C', 'LD-PRBC_ALIQUOT-D'
        ];

        $testings = ['ELISA', 'CHEMI', 'CLIA', 'NAT', 'MIS CHARGE', 'COV ANTIBODY'];

        foreach ($components as $c) {
            \Illuminate\Support\Facades\DB::table('component_testing_masters')->insert([
                'type' => 'component',
                'name' => $c,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($testings as $t) {
            \Illuminate\Support\Facades\DB::table('component_testing_masters')->insert([
                'type' => 'testing',
                'name' => $t,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('component_testing_masters');
    }
};
