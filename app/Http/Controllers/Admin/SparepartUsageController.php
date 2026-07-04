<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Sparepart;
use App\Models\BookingSparepart;
use App\Models\SparepartSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SparepartUsageController extends Controller
{
    public function index()
    {
        $usages = BookingSparepart::with([ 'booking.user','sparepart' ])
        ->orderBy('booking_id')
        ->latest()
        ->get();

        $sales = SparepartSale::with('sparepart')
            ->latest()
            ->get();

        return view( 'admin.sparepart_usages.index', compact('usages', 'sales')
        );
    }

    public function create()
    {
        $bookings = Booking::where( 'status', Booking::STATUS_SELESAI )
            ->latest()
            ->get();

        $spareparts = Sparepart::orderBy('name','asc')
            ->get();

        return view( 'admin.sparepart_usages.create', compact( 'bookings','spareparts')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id'   => 'required|exists:bookings,id',
            'sparepart_id' => 'required|exists:spareparts,id',
            'qty'          => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $sparepart = Sparepart::lockForUpdate()
                ->findOrFail($request->sparepart_id);

            if ($sparepart->stock < $request->qty) {
                abort(400, 'Stok sparepart tidak mencukupi');
            }

            $usage = BookingSparepart::where( 'booking_id', $request->booking_id ) ->where ('sparepart_id', $request->sparepart_id) ->first();

            if ($usage) {

                $usage->qty += $request->qty;

                $usage->subtotal = $usage->qty * $usage->price;

                $usage->save();

            } else {

                BookingSparepart::create([
                    'booking_id'   => $request->booking_id,
                    'sparepart_id' => $sparepart->id,
                    'qty'          => $request->qty,
                    'price'        => $sparepart->price,
                    'subtotal'     => $sparepart->price * $request->qty,
                ]);
            }

            $sparepart->decrement( 'stock', $request->qty
            );

            $booking = Booking::with('spareparts')->findOrFail($request->booking_id);

            $sparepartTotal = $booking->spareparts ->sum('subtotal');

            $booking->update([ 'sparepart_price' => $sparepartTotal, 'grand_total'     => ($booking->service_price ?? 0)
                    + $sparepartTotal,
            ]);
        });

        return redirect()
            ->route('admin.sparepart_usages.index')
            ->with(
                'success',
                'Penggunaan sparepart berhasil dicatat'
            );
    }

    public function destroy(BookingSparepart $usage)
    {
        DB::transaction(function () use ($usage) {

            $usage->load('sparepart', 'booking' );

            $usage->sparepart->increment( 'stock', $usage->qty
            );

            $booking = $usage->booking;

            $usage->delete();

            $booking->refresh();

            $sparepartTotal = $booking->spareparts() ->sum('subtotal');

            $booking->update([ 'sparepart_price' => $sparepartTotal, 'grand_total'     => ($booking->service_price ?? 0) + $sparepartTotal,
            ]);
        });

        return redirect()
            ->route('admin.sparepart_usages.index')
            ->with( 'success','Penggunaan sparepart berhasil dihapus');
    }
}