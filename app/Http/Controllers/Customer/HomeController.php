<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman utama customer
     * Hero + layanan + booking + katalog sparepart
     */
    public function index()
    {
        // Ambil data layanan
        $services = Service::all();

        // Ambil sparepart aktif & stok tersedia
        $spareparts = Sparepart::where('is_active', 1)
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        return view('customer.home', compact('services', 'spareparts'));
    }
}
