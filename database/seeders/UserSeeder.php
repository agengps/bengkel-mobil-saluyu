<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone_number' => '081234567890',
        ]);

        // Customer dummy
        User::create([
            'name' => 'Ria Customer',
            'email' => 'ria@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone_number' => '081298765432',
        ]);

        User::create([
            'name' => 'Budi Customer',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone_number' => '081211122233',
        ]);
    }
}
