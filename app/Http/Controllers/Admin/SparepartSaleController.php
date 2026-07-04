<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SparepartSale;
use App\Models\Sparepart;
use App\Models\BookingSparepart;

class SparepartSaleController extends Controller
{

    public function index()
    {
        $usages = BookingSparepart::latest()->get();

        $sales = SparepartSale::with('sparepart')
                    ->latest()
                    ->get();

        return view('admin.sparepart_usages.index', compact('usages', 'sales'));
    }

    public function create()
    {
        $spareparts = Sparepart::orderBy('name')->get();

        return view('admin.sparepart_sales.create', compact('spareparts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'sparepart_id' => 'required|exists:spareparts,id',
            'qty' => 'required|integer|min:1',
        ]);

        $sparepart = Sparepart::findOrFail($request->sparepart_id);

        if ($sparepart->stock < $request->qty) {

            return back()->with('error', 'Stok sparepart tidak cukup');

        }

        $total = $sparepart->price * $request->qty;

        SparepartSale::create([
            'customer_name' => $request->customer_name,
            'sparepart_id' => $request->sparepart_id,
            'qty' => $request->qty,
            'total_price' => $total,
        ]);

        $sparepart->decrement('stock', $request->qty);

        return redirect()
            ->route('admin.sparepart_sales.index')
            ->with('success', 'Penjualan sparepart berhasil ditambahkan');
    }
}