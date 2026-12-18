<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_documents', function (Blueprint $table) {
            $table->id();

            // vendor_documents.auth_id -> users.id
            $table->unsignedBigInteger('auth_id')->unique();

             // vendor_documents.vendor_id -> user_vendor_details.id
            $table->unsignedBigInteger('vendor_id')->unique();

            // Required uploaded files
            $table->string('excel_form_file');
            $table->string('portfolio_pdf_file');

            // Optional profile links
            $table->string('website_url')->nullable();
            $table->string('linkedin_url')->nullable();

            // Three required client references
            $table->text('reference_one');
            $table->text('reference_two');
            $table->text('reference_three');

            // Workflow status
            $table->boolean('documents_completed')->default(false);
            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('vendor_id')
                ->references('id')
                ->on('user_vendor_details')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_documents');
    }
};