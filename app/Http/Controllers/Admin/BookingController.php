<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Mechanic;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([

            'user',

            'service',

            'invoice',

            'spareparts.sparepart',

            'mechanicAssignment.mechanic'

        ])
        ->orderBy('created_at', 'desc')
        ->get();


        foreach ($bookings as $booking) {

            foreach ($booking->spareparts as $item) {

                if (
                    empty($item->price) || $item->price == 0
                ) {

                    $item->price = $item->sparepart->price ?? 0;
                }

                $item->subtotal = ($item->qty ?? 0) * ($item->price ?? 0);
                $item->save();
            }

            $servicePrice = $booking->service_price ?? 0;

            $sparepartPrice = $booking->spareparts->sum('subtotal');

            $grandTotal = $servicePrice + $sparepartPrice;

            $booking->update([

                'sparepart_price' => $sparepartPrice,

                'grand_total' => $grandTotal,

            ]);
        }

        $mechanics = Mechanic::all();

        return view(
            'admin.bookings.index',
            compact('bookings', 'mechanics')
        );
    }

    public function approve(Booking $booking)
    {
        $booking->update([

            'status' => Booking::STATUS_DISETUJUI,

            'rejection_reason' => null,

        ]);

        return back()->with(
            'success',
            'Booking disetujui'
        );
    }

    public function reject(Request $request, Booking $booking)
    {
        $request->validate([

            'rejection_reason' => 'required|string|max:255',

        ]);

        $booking->update([

            'status' => Booking::STATUS_DITOLAK,

            'rejection_reason' => $request->rejection_reason,

        ]);

        return back()->with(
            'success',
            'Booking ditolak'
        );
    }

    public function process(int $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([

            'status' => 'diproses'

        ]);

        return back()->with(
            'success',
            'Booking sedang diproses'
        );
    }

    public function verifyPayment(
        Request $request, int $id
    ) {
        $booking = Booking::findOrFail($id);

        $request->validate([

            'payment_status' => 'required|in:belum,pending,lunas,ditolak',

        ]);

        $booking->update([

            'payment_status' => $request->payment_status

        ]);

        return back()->with(
            'success',
            'Verifikasi pembayaran berhasil'
        );
    }

    public function finish(
        Request $request,
        int $id
    ) {
        $booking = Booking::with([

            'service',

            'spareparts.sparepart',

            'invoice'

        ])->findOrFail($id);

        $request->validate([

            'harga' => 'nullable|numeric|min:0',

            'keterangan' => 'nullable|string|max:1000',

        ]);

        foreach ($booking->spareparts as $item) {

            if (
                empty($item->price) || $item->price == 0
            ) {

                $item->price = $item->sparepart->price ?? 0;
            }

            $item->subtotal = ($item->qty ?? 0) * ($item->price ?? 0);

            $item->save();
        }

        $servicePrice = (int) ($request->harga ?? 0);

        $sparepartTotal = $booking->spareparts->sum('subtotal');

        $grandTotal = $servicePrice + $sparepartTotal;

        $booking->update([

            'status' => 'selesai',

            'service_price' => $servicePrice,

            'sparepart_price' => $sparepartTotal,

            'grand_total' => $grandTotal,

            'keterangan' => $request->keterangan,

            'finished_at' => now(),

        ]);

        $booking->invoice()->updateOrCreate(

            [
                'booking_id' => $booking->id
            ],

            [

                'invoice_number' =>  optional($booking->invoice) ->invoice_number ?? 'INV-' . time(),

                'service_price' => $servicePrice,

                'sparepart_price' => $sparepartTotal,

                'grand_total' => $grandTotal,

                'payment_status' => 'belum',

            ]
        );

        return back()->with(

            'success',
            'Booking selesai & invoice berhasil dibuat'

        );
    }

    public function assignMechanic(
        Request $request,
        Booking $booking
    ) {
        $request->validate([

            'mechanic_id' => 'required|exists:mechanics,id',

        ]);

        $booking->mechanicAssignment() ->updateOrCreate(

            [
                'booking_id' =>  $booking->id
            ],

            [
                'mechanic_id' => $request->mechanic_id,

                'assigned_at' => now()

            ]
        );

        return back()->with(
            'success',
            'Mekanik berhasil ditugaskan'
        );
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with(
                'success',
                'Booking dihapus'
            );
    }

    public function generateInvoice(int $id)
    {
        $booking = Booking::with([

            'user',

            'service',

            'spareparts.sparepart',

            'invoice'

        ])->findOrFail($id);

        return view(
            'invoice.pdf', compact('booking')
        );
    }

    public function show(int $id)
    {
        $booking = Booking::with([

            'user',

            'service',

            'invoice',

            'spareparts.sparepart',

            'mechanicAssignment.mechanic'

        ])->findOrFail($id);

        return view(
            'admin.bookings.show', compact('booking')
        );
    }

    public function updateKeterangan(
        Request $request, int $id
    ) {
        $booking = Booking::findOrFail($id);

        $request->validate([

            'keterangan' => 'nullable|string|max:1000'

        ]);

        $booking->update([

            'keterangan' => $request->keterangan

        ]);

        return back()->with(

            'success',

            'Keterangan berhasil disimpan'

        );
    }

    public function updateStatus(
        Request $request, int $id
    ) {
        $booking = Booking::findOrFail($id);

        $request->validate([

            'status' => 'required'

        ]);

        $booking->update([

            'status' => $request->status

        ]);

        return back()->with(

            'success',

            'Status berhasil diupdate'

        );
    }

    public function updatePrice(
        Request $request, int $id
    ) {
        $booking = Booking::with([
            'spareparts.sparepart'
        ])->findOrFail($id);

        $request->validate([

                'service_price' => 'required|string',

        ]);

        foreach ($booking->spareparts as $item) {

            if (
                empty($item->price) || $item->price == 0
            ) {

                $item->price = $item->sparepart->price ?? 0;
            }

            $item->subtotal = ($item->qty ?? 0) * ($item->price ?? 0);
            $item->save();
        }


        $servicePrice = str_replace(
            '.',
            '',
            $request->service_price
        );

        $servicePrice = (int) $servicePrice;
           
        $sparepartPrice = $booking->spareparts->sum('subtotal');

        $grandTotal = $servicePrice + $sparepartPrice;

        $booking->update([

            'service_price' => $servicePrice,

            'sparepart_price' => $sparepartPrice,

            'grand_total' => $grandTotal,

        ]);

        return back()->with(

            'success',

            'Biaya berhasil diupdate'

        );
    }
}

