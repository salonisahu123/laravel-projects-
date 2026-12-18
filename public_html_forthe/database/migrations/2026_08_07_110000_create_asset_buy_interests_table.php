<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Master: Category Families
        if (!Schema::hasTable('ltb_category_families')) {
            Schema::create('ltb_category_families', function (Blueprint $table) {
                $table->id();
                $table->string('title', 150);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            DB::table('ltb_category_families')->insert([
                ['title' => 'Hotel Furniture', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Kitchen Equipment', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Laundry Equipment', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Spa Equipment', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Housekeeping Equipment', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'DG Set / Power Systems', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Solar & Energy Systems', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Swimming Pool Equipment', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 2. Master: Preferred Conditions
        if (!Schema::hasTable('ltb_conditions')) {
            Schema::create('ltb_conditions', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            DB::table('ltb_conditions')->insert([
                ['title' => 'New', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Refurbished', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Excellent', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Good', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Used / Fair', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Needs Repair', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 3. Master: Project Types
        if (!Schema::hasTable('ltb_project_types')) {
            Schema::create('ltb_project_types', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            DB::table('ltb_project_types')->insert([
                ['title' => 'Hotel', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Resort', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Homestay', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Villa', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Eco Resort', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Tent Resort', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 4. Master: Keys Ranges
        if (!Schema::hasTable('ltb_keys_ranges')) {
            Schema::create('ltb_keys_ranges', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            DB::table('ltb_keys_ranges')->insert([
                ['title' => '1-20 Keys', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '21-50 Keys', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '51-100 Keys', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '101-200 Keys', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '200+ Keys', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 5. Master: Budget Ranges
        if (!Schema::hasTable('ltb_budget_ranges')) {
            Schema::create('ltb_budget_ranges', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            DB::table('ltb_budget_ranges')->insert([
                ['title' => 'Below ₹ 5 Lakh', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '₹ 5 Lakh - ₹ 10 Lakh', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '₹ 10 Lakh - ₹ 25 Lakh', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '₹ 25 Lakh - ₹ 50 Lakh', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '₹ 50 Lakh+', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 6. Master: Timelines
        if (!Schema::hasTable('ltb_timelines')) {
            Schema::create('ltb_timelines', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            DB::table('ltb_timelines')->insert([
                ['title' => 'Immediate', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Within 30 Days', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Within 3 Months', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Within 6 Months', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 7. Main Interest Table: asset_buy_interests
        if (!Schema::hasTable('asset_buy_interests')) {
            Schema::create('asset_buy_interests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('auth_id')->nullable()->constrained('users')->nullOnDelete();

                // Step 1: What you need
                $table->string('category_family', 255)->nullable();
                $table->string('specific_item', 255)->nullable();
                $table->string('condition', 255)->nullable();

                // Step 2: Your project & location
                $table->string('project_type', 100)->nullable();
                $table->string('keys', 100)->nullable();
                $table->foreignId('state_id')->nullable()->constrained('states')->nullOnDelete();
                $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
                $table->string('city', 150)->nullable();

                // Step 3: Budget, contact & alerts
                $table->string('budget', 100)->nullable();
                $table->string('timeline', 100)->nullable();
                $table->string('transport', 50)->nullable();
                $table->string('alert', 100)->nullable();

                $table->string('name', 150);
                $table->string('mobile', 25);
                $table->string('email', 150);

                $table->enum('review_status', ['new', 'contacted', 'shortlisted', 'closed'])->default('new');
                $table->boolean('status')->default(true);

                $table->timestamps();

                $table->index('email');
                $table->index('mobile');
                $table->index('review_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_buy_interests');
        Schema::dropIfExists('ltb_timelines');
        Schema::dropIfExists('ltb_budget_ranges');
        Schema::dropIfExists('ltb_keys_ranges');
        Schema::dropIfExists('ltb_project_types');
        Schema::dropIfExists('ltb_conditions');
        Schema::dropIfExists('ltb_category_families');
    }
};
