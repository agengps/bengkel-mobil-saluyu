<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;

class CustomerSparepartController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::active()
            ->available()
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(12);

        return view('customer.spareparts.index', compact('spareparts'));
    }
}