<?php

namespace Database\Seeders;

use App\Models\seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
   

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //add dummy data
        // municipal council

            $councilId = DB::table('municipal_councils')->insertGetId([
            'council_name' => 'Galle Municipal Council',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // admin
        DB::table('admins')->insert([
            'm_id' => $councilId,
            'u_name' => 'Wasana',
            'u_email' => 'wasana@gmail.com',
            'u_nic' => '123456789V',
            'u_tele' => '0771234567',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        //
        
    }
}
