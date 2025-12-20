<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sparepart;

class SparepartSeeder extends Seeder
{
    public function run()
    {
        Sparepart::create([
            'name' => 'Oli Mesin',
            'deskripsi' => 'Oli 1 liter',
            'harga' => 70000,
            'stok' => 50,
        ]);

        Sparepart::create([
            'name' => 'Aki',
            'deskripsi' => 'Aki Mobil 12V',
            'harga' => 600000,
            'stok' => 20,
        ]);
    }
}
