<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('app_settings')) {
            Schema::create('app_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }

        // Seed default configuration if not already seeded
        $defaultConfig = [
            'shop_pricing_rules' => json_encode([
                'private' => [
                    'is_free' => false,
                    'fee' => 999,
                    'subscription_required' => true,
                ],
                'public' => [
                    'is_free' => true,
                    'fee' => 0,
                    'subscription_required' => false,
                ],
                'government' => [
                    'is_free' => true,
                    'fee' => 0,
                    'subscription_required' => false,
                ],
            ]),
            'free_trial_enabled' => 'false',
            'max_free_shops_per_user' => '1',
        ];

        foreach ($defaultConfig as $key => $value) {
            $exists = DB::table('app_settings')->where('key', $key)->exists();
            if (!$exists) {
                DB::table('app_settings')->insert([
                    'key' => $key,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
