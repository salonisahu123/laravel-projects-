<?php

namespace Database\Seeders;

use App\Models\State;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            'Madhya Pradesh',
            'Maharashtra',
            'Rajasthan',
            'Gujarat',
            'Uttar Pradesh',
            'Karnataka',
            'Tamil Nadu',
            'Goa',
            'Uttarakhand',
            'Himachal Pradesh',
            'Other State',
            'Pan-India',
        ];

        foreach ($states as $state) {
            State::updateOrCreate(
                ['name' => $state],
                ['status' => true]
            );
        }
    }
}