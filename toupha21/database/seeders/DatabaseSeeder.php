<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default admin if needed
        if (!User::where('email', 'admin@taupha.com')->exists()) {
            User::create([
                'name'     => 'Jatin Modi (Admin)',
                'email'    => 'admin@taupha.com',
                'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            ]);
        }

        $this->call([
            HomeCardSeeder::class,
            DiarySeeder::class,
            KeychainSeeder::class,
            CardHolderSeeder::class,
        ]);
    }
}
