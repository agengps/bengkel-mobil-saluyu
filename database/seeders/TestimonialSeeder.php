<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        Testimonial::create([
            'customer_name' => 'Ria Customer',
            'content' => 'Servis di bengkel ini sangat memuaskan!',
        ]);

        Testimonial::create([
            'customer_name' => 'Budi Customer',
            'content' => 'Pelayanan cepat dan profesional.',
        ]);
    }
}
