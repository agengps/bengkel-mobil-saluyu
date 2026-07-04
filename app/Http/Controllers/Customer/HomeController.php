<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Sparepart;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $spareparts = Sparepart::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('customer.home', compact('services', 'spareparts'));
    }
}