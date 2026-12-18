<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default Administrator
        $admin = User::updateOrCreate(
            ['email' => 'admin@etioprapido.com'],
            [
                'name' => 'Super Admin',
                'phone' => '+251 91 123 4567',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Demo Customers / Users
        $users = [
            [
                'name' => 'Abebe Bikila',
                'email' => 'abebe@example.com',
                'phone' => '+251 91 234 5678',
                'role' => 'user',
                'status' => 'active',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Almaz Ayana',
                'email' => 'almaz@example.com',
                'phone' => '+251 91 345 6789',
                'role' => 'user',
                'status' => 'active',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Haile Gebrselassie',
                'email' => 'haile@example.com',
                'phone' => '+251 91 456 7890',
                'role' => 'user',
                'status' => 'active',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Derartu Tulu',
                'email' => 'derartu@example.com',
                'phone' => '+251 91 567 8901',
                'role' => 'user',
                'status' => 'inactive',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Kenenisa Bekele',
                'email' => 'kenenisa@example.com',
                'phone' => '+251 91 678 9012',
                'role' => 'user',
                'status' => 'active',
                'password' => Hash::make('password'),
            ],
        ];

        $userModels = [];
        foreach ($users as $userData) {
            $userModels[] = User::updateOrCreate(['email' => $userData['email']], $userData);
        }

        // Demo Drivers
        $drivers = [
            [
                'name' => 'Dawit Kebede',
                'email' => 'dawit.driver@etioprapido.com',
                'phone' => '+251 92 111 2233',
                'vehicle_type' => 'Bike',
                'vehicle_model' => 'TVS Apache RTR 160',
                'vehicle_number' => 'ET-AA-2-10492',
                'license_number' => 'DL-ET-98214',
                'status' => 'active',
                'verification_status' => 'verified',
                'rating' => 4.90,
                'address' => 'Bole Subcity, Addis Ababa',
            ],
            [
                'name' => 'Selamawit Desta',
                'email' => 'selam.driver@etioprapido.com',
                'phone' => '+251 92 222 3344',
                'vehicle_type' => 'Auto',
                'vehicle_model' => 'Bajaj Compact 4S',
                'vehicle_number' => 'ET-AA-2-84729',
                'license_number' => 'DL-ET-54129',
                'status' => 'active',
                'verification_status' => 'verified',
                'rating' => 4.85,
                'address' => 'Yeka Subcity, Addis Ababa',
            ],
            [
                'name' => 'Yared Tadesse',
                'email' => 'yared.driver@etioprapido.com',
                'phone' => '+251 92 333 4455',
                'vehicle_type' => 'Car',
                'vehicle_model' => 'Toyota Vitz 2018',
                'vehicle_number' => 'ET-AA-3-99381',
                'license_number' => 'DL-ET-66401',
                'status' => 'active',
                'verification_status' => 'verified',
                'rating' => 4.95,
                'address' => 'Kirkos Subcity, Addis Ababa',
            ],
            [
                'name' => 'Meron Assefa',
                'email' => 'meron.driver@etioprapido.com',
                'phone' => '+251 92 444 5566',
                'vehicle_type' => 'Bike',
                'vehicle_model' => 'Yamaha YBR 125',
                'vehicle_number' => 'ET-AA-2-33120',
                'license_number' => 'DL-ET-33019',
                'status' => 'inactive',
                'verification_status' => 'pending',
                'rating' => 4.60,
                'address' => 'Arada Subcity, Addis Ababa',
            ],
            [
                'name' => 'Solomon Girma',
                'email' => 'solomon.driver@etioprapido.com',
                'phone' => '+251 92 555 6677',
                'vehicle_type' => 'Taxi',
                'vehicle_model' => 'Hyundai Accent 2020',
                'vehicle_number' => 'ET-AA-3-77124',
                'license_number' => 'DL-ET-88231',
                'status' => 'active',
                'verification_status' => 'verified',
                'rating' => 4.75,
                'address' => 'Nifas Silk-Lafto, Addis Ababa',
            ],
        ];

        $driverModels = [];
        foreach ($drivers as $driverData) {
            $driverModels[] = Driver::updateOrCreate(['email' => $driverData['email']], $driverData);
        }

        // Demo Rides in Addis Ababa
        $rides = [
            [
                'ride_code' => 'RAP-10491',
                'user_id' => $userModels[0]->id,
                'driver_id' => $driverModels[0]->id,
                'pickup_address' => 'Bole Medhanialem Mall, Addis Ababa',
                'dropoff_address' => 'Kazanchis Total, Addis Ababa',
                'vehicle_type' => 'Bike',
                'distance_km' => 5.40,
                'fare_amount' => 180.00,
                'status' => 'completed',
                'payment_method' => 'Telebirr',
                'payment_status' => 'paid',
            ],
            [
                'ride_code' => 'RAP-10492',
                'user_id' => $userModels[1]->id,
                'driver_id' => $driverModels[1]->id,
                'pickup_address' => 'Megenagna Square, Yeka',
                'dropoff_address' => 'Mexico Square, Kirkos',
                'vehicle_type' => 'Auto',
                'distance_km' => 8.20,
                'fare_amount' => 320.00,
                'status' => 'completed',
                'payment_method' => 'CBE Birr',
                'payment_status' => 'paid',
            ],
            [
                'ride_code' => 'RAP-10493',
                'user_id' => $userModels[2]->id,
                'driver_id' => $driverModels[2]->id,
                'pickup_address' => 'Bole Intl. Airport (Terminal 2)',
                'dropoff_address' => 'Sheraton Addis Hotel, Taitu St',
                'vehicle_type' => 'Car',
                'distance_km' => 7.50,
                'fare_amount' => 650.00,
                'status' => 'completed',
                'payment_method' => 'Telebirr',
                'payment_status' => 'paid',
            ],
            [
                'ride_code' => 'RAP-10494',
                'user_id' => $userModels[4]->id,
                'driver_id' => $driverModels[4]->id,
                'pickup_address' => 'Piassa St. George Cathedral',
                'dropoff_address' => 'Saris Abo, Nifas Silk',
                'vehicle_type' => 'Taxi',
                'distance_km' => 11.00,
                'fare_amount' => 550.00,
                'status' => 'in_progress',
                'payment_method' => 'Cash',
                'payment_status' => 'pending',
            ],
            [
                'ride_code' => 'RAP-10495',
                'user_id' => $userModels[0]->id,
                'driver_id' => $driverModels[0]->id,
                'pickup_address' => '4 Kilo Parliament Area',
                'dropoff_address' => '6 Kilo AAU Main Campus',
                'vehicle_type' => 'Bike',
                'distance_km' => 2.10,
                'fare_amount' => 95.00,
                'status' => 'completed',
                'payment_method' => 'Telebirr',
                'payment_status' => 'paid',
            ],
            [
                'ride_code' => 'RAP-10496',
                'user_id' => $userModels[3]->id,
                'driver_id' => $driverModels[3]->id,
                'pickup_address' => 'Gotera Interchange',
                'dropoff_address' => 'Kera Meat Market',
                'vehicle_type' => 'Bike',
                'distance_km' => 3.80,
                'fare_amount' => 140.00,
                'status' => 'cancelled',
                'payment_method' => 'Cash',
                'payment_status' => 'pending',
                'cancellation_reason' => 'Passenger cancelled after 5 minutes wait',
            ],
            [
                'ride_code' => 'RAP-10497',
                'user_id' => $userModels[1]->id,
                'driver_id' => $driverModels[2]->id,
                'pickup_address' => 'CMC Michael Square',
                'dropoff_address' => 'Bole Brass Clinic Area',
                'vehicle_type' => 'Car',
                'distance_km' => 6.70,
                'fare_amount' => 480.00,
                'status' => 'accepted',
                'payment_method' => 'Telebirr',
                'payment_status' => 'pending',
            ],
            [
                'ride_code' => 'RAP-10498',
                'user_id' => $userModels[2]->id,
                'driver_id' => null,
                'pickup_address' => 'Bisrate Gabriel Church',
                'dropoff_address' => 'Tor Hailoch Roundabout',
                'vehicle_type' => 'Bike',
                'distance_km' => 4.50,
                'fare_amount' => 160.00,
                'status' => 'pending',
                'payment_method' => 'Cash',
                'payment_status' => 'pending',
            ],
        ];

        foreach ($rides as $rideData) {
            Ride::updateOrCreate(['ride_code' => $rideData['ride_code']], $rideData);
        }

        // Demo Operational Notifications
        \App\Models\AppNotification::truncate();

        \App\Models\AppNotification::create([
            'type' => 'ride',
            'title' => 'Ride RAP-10494 in progress',
            'message' => 'Captain Solomon picked up passenger from Piassa to Mexico Square.',
            'icon' => 'fa-solid fa-route',
            'icon_bg' => '#fee2e2',
            'icon_color' => '#dc2626',
            'link' => route('rides.index'),
            'is_read' => false,
            'created_at' => now()->subMinutes(5),
        ]);

        \App\Models\AppNotification::create([
            'type' => 'driver',
            'title' => 'Captain Dawit Verified',
            'message' => 'Driving license DL-ET-98214 and Vehicle Bolo approved.',
            'icon' => 'fa-solid fa-circle-check',
            'icon_bg' => '#dcfce7',
            'icon_color' => '#16a34a',
            'link' => route('drivers.index'),
            'is_read' => false,
            'created_at' => now()->subMinutes(25),
        ]);

        \App\Models\AppNotification::create([
            'type' => 'user',
            'title' => 'New Customer Signup',
            'message' => 'Abebe Bikila registered on Etiop Rapido from Bole.',
            'icon' => 'fa-solid fa-user-plus',
            'icon_bg' => '#e0e7ff',
            'icon_color' => '#4f46e5',
            'link' => route('users.index'),
            'is_read' => false,
            'created_at' => now()->subHours(1),
        ]);

        \App\Models\AppNotification::create([
            'type' => 'payment',
            'title' => 'Telebirr Payment Received',
            'message' => 'ETB 320.00 settled successfully for Ride RAP-10491.',
            'icon' => 'fa-solid fa-wallet',
            'icon_bg' => '#fef3c7',
            'icon_color' => '#d97706',
            'link' => route('rides.index'),
            'is_read' => true,
            'created_at' => now()->subHours(2),
        ]);

        \App\Models\AppNotification::create([
            'type' => 'broadcast',
            'title' => 'Fleet Surge Notification',
            'message' => 'Surge pricing active around Bole Airport terminal & Kazanchis.',
            'icon' => 'fa-solid fa-bullhorn',
            'icon_bg' => '#fce7f3',
            'icon_color' => '#db2777',
            'link' => route('dashboard'),
            'is_read' => true,
            'created_at' => now()->subHours(4),
        ]);

        // Seed Milestone Incentive Tiers (Screen 22)
        \App\Models\IncentiveTier::updateOrCreate(
            ['tier_number' => 1],
            ['required_trips' => 4, 'reward_amount' => 100.00, 'is_active' => true]
        );
        \App\Models\IncentiveTier::updateOrCreate(
            ['tier_number' => 2],
            ['required_trips' => 8, 'reward_amount' => 250.00, 'is_active' => true]
        );
        \App\Models\IncentiveTier::updateOrCreate(
            ['tier_number' => 3],
            ['required_trips' => 12, 'reward_amount' => 450.00, 'is_active' => true]
        );

        // Seed Driver Helpdesk FAQs (Screen 26)
        \App\Models\SupportFaq::updateOrCreate(
            ['question' => 'How does instant bank cashout work?'],
            [
                'category' => 'Payments & Wallet',
                'answer' => 'Transfer requests are settled via IMPS/CBE direct transfer into your verified bank account within seconds.',
                'order' => 1,
                'is_active' => true,
            ]
        );
        \App\Models\SupportFaq::updateOrCreate(
            ['question' => 'What is the platform commission rate?'],
            [
                'category' => 'Payments & Wallet',
                'answer' => 'Standard platform commission is 15% and is deducted automatically upon trip completion.',
                'order' => 2,
                'is_active' => true,
            ]
        );
        \App\Models\SupportFaq::updateOrCreate(
            ['question' => 'What happens if a passenger cancels after arrival?'],
            [
                'category' => 'Duty & Trips',
                'answer' => 'A cancellation fee of 25.00 ETB is automatically credited to your wallet if the passenger cancels after 5 minutes of your arrival at the pickup point.',
                'order' => 3,
                'is_active' => true,
            ]
        );
    }
}
