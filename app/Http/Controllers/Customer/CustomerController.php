<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\Testimonial;

class CustomerController extends Controller
{
    // Halaman Beranda
    public function home()
    {
        $services = Service::where('is_active', 1)->get();
        $spareparts = Sparepart::where('is_active', 1)->get();

        return view('customer.home', compact('services', 'spareparts'));
    }

    // Halaman Layanan
    public function services()
    {
        $services = Service::where('is_active', 1)->get();
        return view('customer.services', compact('services'));
    }

    // Halaman Sparepart
    public function spareparts()
    {
        $spareparts = Sparepart::where('is_active', 1)->get();
        return view('customer.spareparts', compact('spareparts'));
    }

    // Halaman Testimoni
    public function testimonials()
    {
        $testimonials = Testimonial::where('is_active', 1)->get();
        return view('customer.testimonials', compact('testimonials'));
    }
}
