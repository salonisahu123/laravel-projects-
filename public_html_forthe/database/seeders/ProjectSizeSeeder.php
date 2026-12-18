<?php

namespace Database\Seeders;

use App\Models\ProjectSize;
use Illuminate\Database\Seeder;

class ProjectSizeSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = [
            'Under ₹5 Cr',
            '₹5–25 Cr',
            '₹25–75 Cr',
            '₹75 Cr+',
        ];

        foreach ($sizes as $size) {
            ProjectSize::updateOrCreate(
                ['name' => $size],
                ['status' => true]
            );
        }
    }
}