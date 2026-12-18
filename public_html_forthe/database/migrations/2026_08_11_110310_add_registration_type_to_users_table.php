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
        Schema::table('users', function (Blueprint $table) {
            $table->string('registration_type')->nullable()->after('login_type');
            $table->string('password')->nullable()->change();
            $table->dropUnique('users_email_unique');
            $table->unique(['email', 'registration_type'], 'users_email_registration_type_unique');
        });

        Schema::table('asset_registrations', function (Blueprint $table) {
            $table->string('registration_type', 100)->change();
        });

        Schema::table('property_registrations', function (Blueprint $table) {
            $table->string('registration_type', 100)->change();
        });

        Schema::table('user_vendor_details', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->change();
            $table->string('company_name', 150)->nullable()->change();
            $table->unsignedBigInteger('state_id')->nullable()->change();
            $table->unsignedBigInteger('service_geography_id')->nullable()->change();
            $table->unsignedBigInteger('hospitality_experience_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('registration_type');
        });
    }
};
