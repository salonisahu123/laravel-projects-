<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // One company per client user
            $table->foreignId('client_user_id')
                  ->unique()
                  ->constrained('users')
                  ->onDelete('cascade');

            // Company Details
            $table->string('name', 255);

            $table->string('cin', 21)->nullable()->unique();

            $table->string('gstin', 15)->nullable()->unique();

            $table->text('address')->nullable();

            $table->string('district', 100)->nullable();

            $table->string('state', 100)->default('Madhya Pradesh');

            $table->string('industry_type', 255)->nullable();

            // Contact Info
            $table->string('contact_person', 255)->nullable();

            $table->string('contact_mobile', 15)->nullable();

            $table->string('contact_email', 255)->nullable();

            // Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};