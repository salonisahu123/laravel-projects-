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
        Schema::create('insurance_claims', function (Blueprint $table) {
            $table->id();
            $table->string('claim_code', 50)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parcel_id')->nullable()->constrained('parcels')->nullOnDelete();
            $table->string('order_id', 50)->index();
            $table->string('claim_type', 50)->default('Damage');
            $table->decimal('claimed_amount', 10, 2);
            $table->decimal('approved_amount', 10, 2)->nullable();
            $table->text('incident_description');
            $table->json('photo_urls')->nullable();
            $table->string('status', 50)->default('Under Review');
            $table->unsignedInteger('expected_review_hours')->default(24);
            $table->decimal('max_coverage_amount', 10, 2)->default(5000.00);
            $table->string('reimbursement_mode', 50)->default('Wallet Credit');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_claims');
    }
};
