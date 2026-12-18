<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_reviews', function (Blueprint $table) {
            $table->id();

            // vendor_reviews.auth_id -> users.id
            $table->unsignedBigInteger('auth_id')->unique();

            // vendor_reviews.vendor_id -> user_vendor_details.id
            $table->unsignedBigInteger('vendor_id')->unique();

            // vendor_reviews.vendor_document_id -> vendor_documents.id
            $table->unsignedBigInteger('vendor_document_id')->nullable();

            // Submission checklist status
            $table->boolean('category_selected')->default(false);
            $table->boolean('excel_form_attached')->default(false);
            $table->boolean('portfolio_pdf_attached')->default(false);
            $table->boolean('references_added')->default(false);

            // Required ethics declaration checkbox
            $table->boolean('ethics_declaration')->default(false);

            // Vendor submits profile after completing all required fields
            $table->boolean('is_submitted')->default(false);
            $table->timestamp('submitted_at')->nullable();

            // Admin-side review status
            $table->enum('review_status', [
                'draft',
                'submitted',
                'under_review',
                'approved',
                'rejected',
            ])->default('draft');

            $table->text('admin_remark')->nullable();

            $table->timestamps();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('vendor_id')
                ->references('id')
                ->on('user_vendor_details')
                ->cascadeOnDelete();

            $table->foreign('vendor_document_id')
                ->references('id')
                ->on('vendor_documents')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_reviews');
    }
};