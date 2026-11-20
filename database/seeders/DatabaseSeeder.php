<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Municipal Council with Coordinates
        $councilId = DB::table('municipal_councils')->insertGetId([
            'council_name' => 'Galle Municipal Council',
            'latitude' => 6.0367,
            'longitude' => 80.2170,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Create System Admin
        DB::table('admins')->insert([
            'm_id' => $councilId,
            'u_name' => 'Wasana',
            'u_email' => 'wasana@gmail.com',
            'u_password' => Hash::make('wasana123'),
            'u_nic' => '123456789V',
            'u_tele' => '0771234567',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Create Municipal Operational Areas with Coordinates
        $galleFortId = DB::table('areas')->insertGetId([
            'm_id' => $councilId,
            'area_name' => 'Galle Fort',
            'latitude' => 6.0300,
            'longitude' => 80.2170,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $karapitiyaId = DB::table('areas')->insertGetId([
            'm_id' => $councilId,
            'area_name' => 'Karapitiya',
            'latitude' => 6.0650,
            'longitude' => 80.2280,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        //create citizen with hashed password

       $citizenId = DB::table('citizens')->insertGetId([
            'a_id' => $galleFortId,
            'c_name' => 'Thilini',
            'c_nic' => '987654321V',
            'c_tele' => '0779876543',
            'c_passward' => Hash::make('thilini123'), 
            'c_address' => 'No 42, Church Street, Galle Fort',
            'c_email' => 'thilini@gmail.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Create Complaint Categories
        $catId1 = DB::table('categories')->insertGetId([
            'cat_name' => 'Missed Waste Collection',
            'cat_description' => 'Garbage truck did not arrive on scheduled time',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catId2 = DB::table('categories')->insertGetId([
            'cat_name' => 'Overflowing Public Bin',
            'cat_description' => 'Public bin is completely full and spilling',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Register Waste Collection Vehicle
        $vehicleId = DB::table('vehicles')->insertGetId([
            'v_number' => 'SP-GA-4592',
            'v_type' => 'Compactor Truck (5T)',
            'v_model' => 'Yamaha',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. Define Vehicle Route Coordinates for Map Simulation
        $routePoints = [
            ['lat' => 6.0270, 'lng' => 80.2170],
            ['lat' => 6.0285, 'lng' => 80.2175],
            ['lat' => 6.0300, 'lng' => 80.2160],
            ['lat' => 6.0315, 'lng' => 80.2150],
            ['lat' => 6.0330, 'lng' => 80.2165],
            ['lat' => 6.0320, 'lng' => 80.2185],
            ['lat' => 6.0305, 'lng' => 80.2195],
            ['lat' => 6.0280, 'lng' => 80.2185],
        ];

        DB::table('routes')->insert([
            'v_id' => $vehicleId,
            'r_name' => 'Galle Fort Standard Loop',
            'route_points' => json_encode($routePoints),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 8. Create Waste Collection Schedule
        DB::table('schedules')->insert([
            'a_id' => $galleFortId,
            'v_id' => $vehicleId,
            'she_date' => now()->toDateString(),
            'start_time' => '08:00:00',
            'end_time' => '11:00:00',
            'status' => 'Scheduled',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 9. Initial Simulated Vehicle Tracking Point
        DB::table('trackings')->insert([
            'v_id' => $vehicleId,
            'latitude' => 6.0270,
            'longitude' => 80.2170,
            't_date' => now()->toDateString(),
            't_time' => now()->toTimeString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    
        // 10. Create Sample Citizen Complaint
        DB::table('complaints')->insert([
            'c_id' => $citizenId,
            'a_id' => $galleFortId,
            'cat_id' => $catId2,
            'co_description' => 'Garbage pile spilled onto road near church gate.',
            'co_image' => null,
            'co_latitude' => 6.0315,
            'co_longitude' => 80.2150,
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}