<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sparepart;

class CustomerSparepartController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::where('is_active',1)
                        ->where('stock','>',0)
                        ->get();

        return view('customer.spareparts.index', compact('spareparts'));
    }
}

