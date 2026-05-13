<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'userId' => 'USR001',
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'role' => 'Admin',
            'password' => bcrypt('password123'),
            'isActive' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'userId' => 'USR002',
            'name' => 'Admin2',
            'email' => 'admin2@gmail.com',
            'role' => 'Admin',
            'password' => bcrypt('password123'),
            'isActive' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}


