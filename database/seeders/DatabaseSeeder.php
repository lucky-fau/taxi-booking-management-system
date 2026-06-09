<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Driver;
use App\Models\Customer;
use App\Models\Ride;
use App\Models\RideRating;
use App\Models\AppNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'System Admin',
            'username' => 'admin',
            'email' => 'admin@smarttaxi.rw',
            'phone' => '+250 788 000 000',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create 10 Drivers
        $driverNames = [
            ['Jean Baptiste', 'Mugisha', '+250 788 100 001', 'Toyota Corolla', 'RAC 001 A', 'Sedan', 'Blue', 2019],
            ['Patrick', 'Habarurema', '+250 788 100 002', 'Honda Fit', 'RAC 002 B', 'Hatchback', 'White', 2020],
            ['Emmanuel', 'Niyonzima', '+250 788 100 003', 'Toyota RAV4', 'RAC 003 C', 'SUV', 'Black', 2021],
            ['David', 'Uwimana', '+250 788 100 004', 'Nissan Note', 'RAC 004 D', 'Hatchback', 'Silver', 2022],
            ['Samuel', 'Hakizimana', '+250 788 100 005', 'Toyota Vitz', 'RAC 005 E', 'Hatchback', 'Red', 2018],
            ['Eric', 'Nkurunziza', '+250 788 100 006', 'Mercedes Benz', 'RAC 006 F', 'Sedan', 'Black', 2023],
            ['Olivier', 'Mbonigaba', '+250 788 100 007', 'Nissan X-Trail', 'RAC 007 G', 'SUV', 'White', 2022],
            ['Fabrice', 'Imanishimwe', '+250 788 100 008', 'Toyota Hiace', 'RAC 008 H', 'Van', 'White', 2020],
            ['Alain', 'Niyibizi', '+250 788 100 009', 'Honda CR-V', 'RAC 009 I', 'SUV', 'Gray', 2021],
            ['Christian', 'Rugamba', '+250 788 100 010', 'Suzuki Swift', 'RAC 010 J', 'Hatchback', 'Blue', 2023],
        ];

        $drivers = [];
        foreach ($driverNames as $i => $data) {
            $user = User::create([
                'name' => $data[0] . ' ' . $data[1],
                'username' => 'DRV' . strtoupper(Str::random(6)),
                'email' => strtolower($data[0]) . '.' . strtolower($data[1]) . '@smarttaxi.rw',
                'phone' => $data[2],
                'password' => bcrypt('password'),
                'role' => 'driver',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            $drivers[] = Driver::create([
                'user_id' => $user->id,
                'driver_code' => 'DRV-' . strtoupper(Str::random(8)),
                'full_name' => $data[0] . ' ' . $data[1],
                'phone' => $data[2],
                'license_number' => 'LIC-' . strtoupper(Str::random(8)),
                'vehicle_type' => $data[5],
                'vehicle_plate' => $data[4],
                'vehicle_color' => $data[6],
                'vehicle_year' => $data[7],
                'availability_status' => ['available', 'busy', 'offline'][array_rand(['available', 'busy', 'offline'])],
                'rating' => round(3.5 + mt_rand() / mt_getrandmax() * 1.5, 2),
                'total_rides' => rand(10, 100),
                'total_earnings' => rand(50000, 500000),
                'is_verified' => true,
            ]);
        }

        // Create 10 Customers
        $customerNames = [
            ['Alice', 'Mukamana', '+250 788 200 001', 'alice.mukamana@email.com', 'KG 123 St', 'Kigali'],
            ['Grace', 'Uwase', '+250 788 200 002', 'grace.uwase@email.com', 'KN 456 Ave', 'Kigali'],
            ['Diana', 'Ishimwe', '+250 788 200 003', 'diana.ishimwe@email.com', 'KK 789 Rd', 'Kicukiro'],
            ['Sarah', 'Mahoro', '+250 788 200 004', 'sarah.mahoro@email.com', 'NY 101 Blvd', 'Nyarugenge'],
            ['Esther', 'Niyomwungere', '+250 788 200 005', 'esther.n@email.com', 'GE 202 Ave', 'Gasabo'],
            ['Peter', 'Kamali', '+250 788 200 006', 'peter.kamali@email.com', 'KG 303 St', 'Kigali'],
            ['John', 'Rukundo', '+250 788 200 007', 'john.rukundo@email.com', 'KN 404 Rd', 'Kicukiro'],
            ['Paul', 'Habimana', '+250 788 200 008', 'paul.habimana@email.com', 'KK 505 Ave', 'Nyarugenge'],
            ['Mary', 'Uwimana', '+250 788 200 009', 'mary.uwimana@email.com', 'NY 606 Blvd', 'Gasabo'],
            ['Ange', 'Muhire', '+250 788 200 010', 'ange.muhire@email.com', 'KG 707 St', 'Kigali'],
        ];

        $customers = [];
        foreach ($customerNames as $data) {
            $user = User::create([
                'name' => $data[0] . ' ' . $data[1],
                'username' => 'CUS' . strtoupper(Str::random(6)),
                'email' => $data[3],
                'phone' => $data[2],
                'address' => $data[4],
                'password' => bcrypt('password'),
                'role' => 'customer',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            $customers[] = Customer::create([
                'user_id' => $user->id,
                'full_name' => $data[0] . ' ' . $data[1],
                'phone' => $data[2],
                'email' => $data[3],
                'address' => $data[4],
                'city' => $data[5],
                'total_rides' => rand(1, 20),
            ]);
        }

        // Create 30 Rides
        $locations = [
            ['Kigali International Airport', 'Kimironko Market', 8.2, 2500],
            ['Downtown Kigali', 'KG 123 St, Kacyiru', 4.5, 1500],
            ['Rwandex', 'Kicukiro Center', 6.0, 1800],
            ['Nyarutarama', 'Remera', 3.2, 1200],
            ['Gikondo', 'Nyabugogo', 5.5, 2000],
            ['Kimihurura', 'Kanombe', 10.0, 3500],
            ['Kacyiru', 'Gisozi', 2.5, 1000],
            ['Nyamirambo', 'CBD', 4.0, 1500],
            ['Gatsata', 'Kicukiro', 7.0, 2500],
            ['Butare Road', 'Kicukiro', 12.0, 4000],
        ];

        $statuses = ['completed', 'completed', 'completed', 'completed', 'completed', 'completed', 'completed', 'cancelled', 'pending'];

        for ($i = 0; $i < 30; $i++) {
            $loc = $locations[array_rand($locations)];
            $driver = $drivers[array_rand($drivers)];
            $customer = $customers[array_rand($customers)];
            $status = $statuses[array_rand($statuses)];
            $daysAgo = rand(0, 30);
            $isCompleted = $status === 'completed';

            $ride = Ride::create([
                'ride_code' => 'RIDE-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'driver_id' => $isCompleted ? $driver->id : ($status === 'pending' ? null : $driver->id),
                'pickup_location' => $loc[0],
                'destination' => $loc[1],
                'pickup_latitude' => -1.968 + (mt_rand() / mt_getrandmax() * 0.1),
                'pickup_longitude' => 30.044 + (mt_rand() / mt_getrandmax() * 0.1),
                'destination_latitude' => -1.968 + (mt_rand() / mt_getrandmax() * 0.1),
                'destination_longitude' => 30.044 + (mt_rand() / mt_getrandmax() * 0.1),
                'ride_date' => now()->subDays($daysAgo),
                'ride_time' => sprintf('%02d:%02d', rand(6, 22), rand(0, 59)),
                'estimated_fare' => $loc[3],
                'actual_fare' => $isCompleted ? $loc[3] + rand(-200, 500) : null,
                'distance_km' => $loc[2],
                'ride_status' => $status,
                'accepted_at' => $isCompleted ? now()->subDays($daysAgo)->addMinutes(rand(1, 5)) : null,
                'started_at' => $isCompleted ? now()->subDays($daysAgo)->addMinutes(rand(6, 10)) : null,
                'completed_at' => $isCompleted ? now()->subDays($daysAgo)->addMinutes(rand(15, 45)) : null,
                'created_at' => now()->subDays($daysAgo)->subHours(rand(1, 5)),
                'updated_at' => now()->subDays($daysAgo),
            ]);

            // Add ratings for completed rides
            if ($isCompleted && rand(0, 1)) {
                RideRating::create([
                    'ride_id' => $ride->id,
                    'customer_id' => $customer->id,
                    'rating' => rand(3, 5),
                    'comment' => ['Great ride!', 'Very professional driver', 'Smooth trip', 'On time and clean car', 'Excellent service!', 'Good experience'][array_rand(['Great ride!', 'Very professional driver', 'Smooth trip', 'On time and clean car', 'Excellent service!', 'Good experience'])],
                    'created_at' => $ride->created_at->addHours(1),
                ]);
            }
        }

        // Create notifications
        $notifications = [
            ['Welcome to SmartTaxi!', 'Thank you for joining SmartTaxi. Book your first ride today!', 'system'],
            ['Profile Setup Complete', 'Your profile has been created successfully.', 'system'],
            ['New Feature Available', 'You can now track your rides in real-time.', 'system'],
            ['Safety Tips', 'Always verify your driver and vehicle before starting your ride.', 'system'],
        ];

        foreach ([$admin] as $user) {
            foreach ($notifications as $notif) {
                AppNotification::create([
                    'user_id' => $user->id,
                    'title' => $notif[0],
                    'message' => $notif[1],
                    'type' => $notif[2],
                    'created_at' => now()->subDays(rand(0, 7)),
                ]);
            }
        }

        // Notifications for drivers
        foreach ($drivers as $driver) {
            AppNotification::create([
                'user_id' => $driver->user_id,
                'title' => 'Welcome to SmartTaxi!',
                'message' => 'Your driver account is active. Start accepting rides now!',
                'type' => 'system',
                'created_at' => now()->subDays(rand(0, 7)),
            ]);

            if (rand(0, 1)) {
                AppNotification::create([
                    'user_id' => $driver->user_id,
                    'title' => 'New Ride Request',
                    'message' => 'You have a new ride request nearby.',
                    'type' => 'ride_update',
                    'created_at' => now()->subHours(rand(1, 24)),
                ]);
            }
        }

        // Notifications for customers
        foreach ($customers as $customer) {
            AppNotification::create([
                'user_id' => $customer->user_id,
                'title' => 'Welcome to SmartTaxi!',
                'message' => 'Book your first ride and enjoy safe travels around Kigali!',
                'type' => 'system',
                'created_at' => now()->subDays(rand(0, 7)),
            ]);
        }

        echo "Database seeded successfully!\n";
        echo "Admin: admin@smarttaxi.rw / password\n";
        echo "Drivers: [first].[last]@smarttaxi.rw / password\n";
        echo "Customers: [first].[last]@email.com / password\n";
    }
}
