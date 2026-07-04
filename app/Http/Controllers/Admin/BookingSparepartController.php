<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Sparepart;
use App\Models\BookingSparepart;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingSparepartController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        $request->validate([

            'sparepart_id' => 'required|exists:spareparts,id',

            'qty' => 'required|integer|min:1'

        ]);

        DB::transaction(function () use ($request, $booking) {

            $sparepart = Sparepart::lockForUpdate() ->findOrFail($request->sparepart_id);

            if ($sparepart->stock < $request->qty) {

                throw ValidationException::withMessages([

                    'qty' => 'Stok tidak cukup'

                ]);
            }
            $price = $sparepart->harga;

            BookingSparepart::create([

                'booking_id'   => $booking->id,

                'sparepart_id' => $sparepart->id,

                'qty'          => $request->qty,

                'price'        => $price,

                'subtotal'     => $price * $request->qty,

            ]);

            $sparepart->decrement(

                'stock', $request->qty

            );
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with( 'success', 'Sparepart berhasil ditambahkan');
    }
}