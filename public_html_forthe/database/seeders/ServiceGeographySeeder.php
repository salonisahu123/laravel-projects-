<?php

namespace Database\Seeders;

use App\Models\ServiceGeography;
use Illuminate\Database\Seeder;

class ServiceGeographySeeder extends Seeder
{
    public function run(): void
    {
        $geographies = [
            'Single city/district',
            'Single state',
            'Regional (2–4 states)',
            'Pan-India',
        ];

        foreach ($geographies as $geography) {
            ServiceGeography::updateOrCreate(
                ['name' => $geography],
                ['status' => true]
            );
        }
    }
}