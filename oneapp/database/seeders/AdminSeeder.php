<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('admins')->updateOrInsert(
            ['email' => 'admin@admin.com'], // unique check
            [
                'id' => 100,
                'f_name' => 'Master Admin',
                'l_name' => 'Khandakar',
                'phone' => '01759412381',
                'image' => 'def.png',
                'password' => bcrypt('123456789'),
                'remember_token' => Str::random(10),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
