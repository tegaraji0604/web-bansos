<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'Admin Dinsos',
            'email' => 'admindinsos@gmail.com',
            'password' => Hash::make('admindinsos111'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
