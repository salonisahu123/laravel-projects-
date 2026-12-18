<?php

namespace Database\Seeders;

use App\Models\LuxuryLevel;
use Illuminate\Database\Seeder;

class LuxuryLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            'Economy',
            'Premium',
            'Luxury',
            'Ultra-luxury',
        ];

        foreach ($levels as $level) {
            LuxuryLevel::updateOrCreate(
                ['name' => $level],
                ['status' => true]
            );
        }
    }
}