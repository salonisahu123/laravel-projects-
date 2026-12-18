<?php

namespace Database\Seeders;

use App\Models\HotelCategory;
use Illuminate\Database\Seeder;

class HotelCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Budget',
            'Midscale',
            'Upscale',
            'Luxury',
            'Resort',
            'Boutique',
            'Heritage',
        ];

        foreach ($categories as $category) {
            HotelCategory::updateOrCreate(
                ['name' => $category],
                ['status' => true]
            );
        }
    }
}