<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Sparepart;

class CustomerController extends Controller
{
    public function home()
    {
        $services = Service::active()
            ->orderBy('sort_order', 'asc')
            ->get();

        $spareparts = Sparepart::active()
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('customer.home', compact('services', 'spareparts'));
    }

    public function services()
    {
        $services = Service::active()
            ->orderBy('sort_order', 'asc')
            ->paginate(10);

        return view('customer.services', compact('services'));
    }

    public function spareparts()
    {
        $spareparts = Sparepart::active()
            ->orderBy('sort_order', 'asc')
            ->paginate(10);

        return view('customer.spareparts', compact('spareparts'));
    }
}