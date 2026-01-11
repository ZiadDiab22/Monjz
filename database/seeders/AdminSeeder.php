<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = '234cc7ce-6ac1-4adf-acb7-1605323003be';

        DB::table('users')->insert([
            'id' => '234cc7ce-6ac1-4adf-acb7-1605323003be',
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'full_name' => 'Admin',
            'password' => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('user_roles')->insert([
            'user_id' => $userId,
            'role' => 'admin',
            'created_at' => now(),
        ]);

        DB::table('contracts')->insert([
            'user_id' => $userId,
            'contract_type' => 'full_time',
            'status' => 'active',
            'start_date' => Carbon::today(),
            'end_date' => Carbon::today()->addYear(),
            'base_salary' => 10000,
            'currency' => 'SAR',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
