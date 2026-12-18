<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testings', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('testing_type')->nullable();

            // UI/UX & Planning
            $table->boolean('competitive_website_analysis')->default(0);
            $table->text('competitive_website_analysis_remark')->nullable();

            $table->boolean('create_sitemap')->default(0);
            $table->text('create_sitemap_remark')->nullable();

            $table->boolean('design_wirefram')->default(0);
            $table->text('design_wirefram_remark')->nullable();

            $table->boolean('choose_color_scheme')->default(0);
            $table->text('choose_color_scheme_remark')->nullable();

            $table->boolean('incorporate_data_visualizations')->default(0);
            $table->text('incorporate_data_visualizations_remark')->nullable();

            $table->boolean('structure_text_for_readability')->default(0);
            $table->text('structure_text_for_readability_remark')->nullable();

            // Media & Content
            $table->boolean('image_compression')->default(0);
            $table->text('image_compression_remark')->nullable();

            $table->boolean('descriptive_text')->default(0);
            $table->text('descriptive_text_remark')->nullable();

            // Functionality
            $table->boolean('feature_functionality_check')->default(0);
            $table->text('feature_functionality_check_remark')->nullable();

            $table->boolean('form_validation')->default(0);
            $table->text('form_validation_remark')->nullable();

            $table->boolean('linked_intregation')->default(0);
            $table->text('linked_intregation_remark')->nullable();

            $table->boolean('navigation')->default(0);
            $table->text('navigation_remark')->nullable();

            $table->boolean('database_intregation')->default(0);
            $table->text('database_intregation_remark')->nullable();

            $table->boolean('payment_gateway')->default(0);
            $table->text('payment_gateway_remark')->nullable();

            // Design & UI
            $table->boolean('ui_design')->default(0);
            $table->text('ui_design_remark')->nullable();

            $table->boolean('contact_verification')->default(0);
            $table->text('contact_verification_remark')->nullable();

            $table->boolean('readability')->default(0);
            $table->text('readability_remark')->nullable();

            $table->boolean('accessebility')->default(0);
            $table->text('accessebility_remark')->nullable();

            // Compatibility
            $table->boolean('os')->default(0);
            $table->text('os_remark')->nullable();

            $table->boolean('device')->default(0);
            $table->text('device_remark')->nullable();

            $table->boolean('browser')->default(0);
            $table->text('browser_remark')->nullable();

            // Security
            $table->boolean('vernabilities_reduction')->default(0);
            $table->text('vernabilities_reduction_remark')->nullable();

            $table->boolean('data_security')->default(0);
            $table->text('data_security_remark')->nullable();

            $table->boolean('authentication')->default(0);
            $table->text('authentication_remark')->nullable();

            $table->boolean('autherization')->default(0);
            $table->text('autherization_remark')->nullable();

            // SEO & Analytics
            $table->boolean('seo_health_check')->default(0);
            $table->text('seo_health_check_remark')->nullable();

            $table->boolean('anylitic_tracking')->default(0);
            $table->text('anylitic_tracking_remark')->nullable();

            // Performance
            $table->boolean('backup_recovery')->default(0);
            $table->text('backup_recovery_remark')->nullable();

            $table->boolean('loadspeed')->default(0);
            $table->text('loadspeed_remark')->nullable();

            $table->boolean('responsive')->default(0);
            $table->text('responsive_remark')->nullable();

            $table->boolean('scalibility')->default(0);
            $table->text('scalibility_remark')->nullable();

            $table->boolean('resource_utilization')->default(0);
            $table->text('resource_utilization_remark')->nullable();

            // CRM Standard
            $table->unsignedBigInteger('auth_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();

            $table->timestamps();

            // Foreign Keys (optional but recommended)
            $table->foreign('employee_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
            $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
        });
    }
  
    public function down(): void
    {
        Schema::dropIfExists('testings');
    }
};
