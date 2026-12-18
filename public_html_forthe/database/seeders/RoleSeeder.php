<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'user_type' => 'super-admin',
                'role_name' => 'Super Admin',
                'role_slug' => 'super-admin',
            ],
            [
                'name' => 'Vendor User',
                'email' => 'vendor@example.com',
                'user_type' => 'vendor',
                'role_name' => 'Vendor',
                'role_slug' => 'vendor',
            ],
            [
                'name' => 'Job Seeker User',
                'email' => 'jobseeker@example.com',
                'user_type' => 'job-seeker',
                'role_name' => 'Job Seeker',
                'role_slug' => 'job-seeker',
            ],
            [
                'name' => 'Job Recruiter User',
                'email' => 'recruiter@example.com',
                'user_type' => 'job-recruiter',
                'role_name' => 'Job Recruiter',
                'role_slug' => 'job-recruiter',
            ],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                [
                    'email' => $data['email'],
                ],
                [
                    'name' => $data['name'],
                    'user_type' => $data['user_type'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('12345678'),
                ]
            );

            Role::updateOrCreate(
                [
                    'auth_id' => $user->id,
                ],
                [
                    'role_name' => $data['role_name'],
                    'role_slug' => $data['role_slug'],
                    'status' => true,
                ]
            );
        }
    }
}