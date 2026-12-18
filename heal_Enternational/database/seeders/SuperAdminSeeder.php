<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([

            [
                'role' => 'super_admin',
                'name' => 'Super Admin',
                'email' => 'superadmin@heal.com',
                'mobile' => '9876543210',
                'password_hash' => Hash::make('12345678'),
                'otp_hash' => null,
                'otp_expires_at' => null,
                'is_active' => 1,
                'failed_login_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role' => 'admin',
                'name' => 'Admin User',
                'email' => 'admin@heal.com',
                'mobile' => '9876543211',
                'password_hash' => Hash::make('12345678'),
                'otp_hash' => null,
                'otp_expires_at' => null,
                'is_active' => 1,
                'failed_login_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role' => 'consultant',
                'name' => 'Consultant User',
                'email' => 'consultant@heal.com',
                'mobile' => '9876543212',
                'password_hash' => Hash::make('12345678'),
                'otp_hash' => null,
                'otp_expires_at' => null,
                'is_active' => 1,
                'failed_login_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role' => 'client',
                'name' => 'Client User',
                'email' => 'client@heal.com',
                'mobile' => '9876543213',
                'password_hash' => Hash::make('12345678'),
                'otp_hash' => null,
                'otp_expires_at' => null,
                'is_active' => 1,
                'failed_login_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}