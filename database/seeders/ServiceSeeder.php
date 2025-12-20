<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        Service::create([
            'name' => 'Servis Mesin',
            'description' => 'Ganti oli, radiator, overheat',
            'start_price' => 150000,
        ]);

        Service::create([
            'name' => 'Servis AC',
            'description' => 'AC tidak dingin',
            'start_price' => 100000,
        ]);

        Service::create([
            'name' => 'Kaki-kaki',
            'description' => 'Shockbreaker, ball joint',
            'start_price' => 200000,
        ]);

        Service::create([
            'name' => 'Kelistrikan',
            'description' => 'Aki, lampu',
            'start_price' => 50000,
        ]);
    }
}
