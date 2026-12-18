<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('short_name', 50);
            $table->string('code', 30)->unique();
            $table->unsignedTinyInteger('duration_years');
            $table->unsignedTinyInteger('total_semesters');
            $table->unsignedInteger('intake_capacity')->default(60);
            $table->string('affiliation', 150)->default('AKTU / BTE Lucknow');
            $table->string('approval_body', 150)->default('PCI New Delhi');
            $table->text('eligibility')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('batch_name', 100);
            $table->year('start_year');
            $table->year('end_year');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->unsignedTinyInteger('semester_no');
            $table->string('subject_code', 50);
            $table->string('subject_name');
            $table->enum('subject_type', ['theory', 'practical', 'both'])->default('theory');
            $table->unsignedTinyInteger('credits')->default(4);
            $table->timestamps();
        });

        Schema::create('admission_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('enquiry_no', 50)->unique();
            $table->string('student_name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('course_name', 120)->nullable();
            $table->enum('stream_12th', ['PCB', 'PCM', 'PCMB', 'Other'])->nullable();
            $table->decimal('percentage_12th', 5, 2)->nullable();
            $table->string('city', 100)->nullable();
            $table->enum('source', ['website', 'walk_in', 'phone', 'referral', 'camp'])->default('website');
            $table->enum('status', ['new', 'follow_up', 'docs_pending', 'eligible', 'admitted', 'closed'])->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('employees')->nullOnDelete();
            $table->date('next_followup_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('enquiry_id')->nullable()->constrained('admission_enquiries')->nullOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->unsignedTinyInteger('current_semester')->default(1);
            $table->string('enrollment_no', 100)->unique();
            $table->string('university_roll_no', 100)->nullable()->unique();
            $table->string('barcode', 100)->unique();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('phone', 20);
            $table->string('parent_phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('stream_12th', 20)->nullable();
            $table->date('admission_date');
            $table->string('photo')->nullable();
            $table->enum('status', ['active', 'passed_out', 'dropped', 'suspended'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('admission_enquiries');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('batches');
        Schema::dropIfExists('courses');
    }
};
