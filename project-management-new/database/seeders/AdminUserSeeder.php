<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'tarun.d@acttconnect.com'
            ],
            [
                'name' => 'Admin User',
                'password' => Hash::make('12345678'), 
                'password_word' => '12345678', 
                'is_admin' => 1,
                'mobile_no' => '9999999999',
            ]
        );
    }
}
