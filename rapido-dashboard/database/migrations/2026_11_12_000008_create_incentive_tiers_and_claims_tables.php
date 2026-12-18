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
        Schema::create('incentive_tiers', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('tier_number')->unique(); // 1, 2, 3
            $table->integer('required_trips'); // 4, 8, 12
            $table->decimal('reward_amount', 10, 2); // 100, 250, 450
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('driver_incentive_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->cascadeOnDelete();
            $table->foreignId('incentive_tier_id')->constrained()->cascadeOnDelete();
            $table->date('claim_date');
            $table->decimal('reward_amount', 10, 2);
            $table->string('status')->default('claimed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_incentive_claims');
        Schema::dropIfExists('incentive_tiers');
    }
};

