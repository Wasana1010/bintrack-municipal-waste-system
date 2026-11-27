<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with authentic Galle Municipal Council data.
     */
    public function run(): void
    {
        // 1. Galle Municipal Council (Kadawath Sathara Division)
        $councilId = DB::table('municipal_councils')->insertGetId([
            'council_name' => 'Galle Municipal Council (Kadawath Sathara)',
            'latitude' => 6.0367,
            'longitude' => 80.2170,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. System Admin Officer
        DB::table('admins')->insert([
            'm_id' => $councilId,
            'u_name' => 'Wasana',
            'u_email' => 'wasana@gmail.com',
            'u_nic' => '123456789V',
            'u_tele' => '0771234567',
            'u_password' => Hash::make('wasana123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Real Municipal Operational Areas under Galle Kadawath Sathara
        $centralAreaId = DB::table('areas')->insertGetId([
            'm_id' => $councilId,
            'area_name' => 'Galle Central (Kadawath Sathara)',
            'latitude' => 6.0367,
            'longitude' => 80.2170,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $karapitiyaId = DB::table('areas')->insertGetId([
            'm_id' => $councilId,
            'area_name' => 'Karapitiya Urban Sector',
            'latitude' => 6.0650,
            'longitude' => 80.2280,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $dadallaId = DB::table('areas')->insertGetId([
            'm_id' => $councilId,
            'area_name' => 'Dadalla Coastal Sector',
            'latitude' => 6.0520,
            'longitude' => 80.1980,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $magalleId = DB::table('areas')->insertGetId([
            'm_id' => $councilId,
            'area_name' => 'Magalle - Katugoda Sector',
            'latitude' => 6.0310,
            'longitude' => 80.2350,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Sample Registered Citizen in Galle Central
        $citizenId = DB::table('citizens')->insertGetId([
            'a_id' => $centralAreaId,
            'c_name' => 'Thilini',
            'c_nic' => '987654321V',
            'c_tele' => '0779876543',
            'c_passward' => Hash::make('thilini123'),
            'c_address' => 'No 54, Main Street, Galle Central',
            'c_email' => 'thilini@gmail.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Complaint Categories
        $catId1 = DB::table('categories')->insertGetId([
            'cat_name' => 'Missed Waste Collection',
            'cat_description' => 'Garbage compactor truck did not arrive on scheduled round',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catId2 = DB::table('categories')->insertGetId([
            'cat_name' => 'Overflowing Public Bin',
            'cat_description' => 'Commercial waste bin is overflowing onto public road',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Registered Compactor Truck
        $vehicleId = DB::table('vehicles')->insertGetId([
            'vehicle_number' => 'SP-GA-4592',
            'type' => 'Compactor Truck (5T)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. Authentic Galle Kadawath Sathara Main Route GPS Points
        $galleCityRoute = [
            ['lat' => 6.0360, 'lng' => 80.2140], // Galle Central Depot / Colombo Road
            ['lat' => 6.0380, 'lng' => 80.2165], // Near Galle Bus Stand
            ['lat' => 6.0395, 'lng' => 80.2190], // Main Street Commercial Strip
            ['lat' => 6.0420, 'lng' => 80.2215], // Wakwella Road Junction
            ['lat' => 6.0450, 'lng' => 80.2240], // Towards Kaluwella
            ['lat' => 6.0425, 'lng' => 80.2260], // Weliwatta Road
            ['lat' => 6.0385, 'lng' => 80.2230], // Hospital Junction
            ['lat' => 6.0360, 'lng' => 80.2140], // Return to Depot
        ];

        DB::table('routes')->insert([
            'v_id' => $vehicleId,
            'route_name' => 'Galle Kadawath Sathara City Loop',
            'route_points' => json_encode($galleCityRoute),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 8. Waste Collection Schedule
        DB::table('schedules')->insert([
            'a_id' => $centralAreaId,
            'v_id' => $vehicleId,
            'date' => now()->toDateString(),
            'start_time' => '07:30:00',
            'end_time' => '11:00:00',
            'status' => 'Scheduled',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 9. Initial Tracking Point
        DB::table('trackings')->insert([
            'v_id' => $vehicleId,
            'latitude' => 6.0360,
            'longitude' => 80.2140,
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    
        // 10. Real-world Sample Complaint
        DB::table('complaints')->insert([
            'c_id' => $citizenId,
            'a_id' => $centralAreaId,
            'cat_id' => $catId2,
            'description' => 'Public bin overflow near Galle Main Market road.',
            'image' => null,
            'latitude' => 6.0385,
            'longitude' => 80.2190,
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}