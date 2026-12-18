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
        Schema::table('user_vendor_details', function (Blueprint $table) {
            $table->string('contact_person')->nullable()->after('company_name');
            $table->string('country_code', 10)->nullable()->after('contact_person');
            $table->string('mobile_number', 20)->nullable()->after('country_code');
            $table->unsignedBigInteger('district_id')->nullable()->after('state_id');
            $table->string('city')->nullable()->after('district_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_vendor_details', function (Blueprint $table) {
            $table->dropColumn(['contact_person', 'country_code', 'mobile_number', 'district_id', 'city']);
        });
    }
};
