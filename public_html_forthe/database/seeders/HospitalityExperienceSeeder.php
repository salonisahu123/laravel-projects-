<?php

namespace Database\Seeders;

use App\Models\HospitalityExperience;
use Illuminate\Database\Seeder;

class HospitalityExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            'Branded / managed hotels',
            'Independent hotels',
            'Both branded & independent',
            'No hotel projects yet',
        ];

        foreach ($experiences as $experience) {
            HospitalityExperience::updateOrCreate(
                ['name' => $experience],
                ['status' => true]
            );
        }
    }
}