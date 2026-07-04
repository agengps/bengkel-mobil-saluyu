<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    private function getBooking(int $id)
    {
        return Booking::with([
            'user',
            'service',
            'spareparts.sparepart',
            'mechanicAssignment.mechanic',
            'invoice'
        ])->findOrFail($id);
    }
    public function generate(int $id)
    {
        $booking = $this->getBooking($id);
        return view('invoice.pdf', compact('booking'));
    }

    public function upload(Request $request, int $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $booking = Booking::findOrFail($id);

        $invoice = Invoice::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'invoice_number'   => 'INV-' . time(),
                'service_total'    => $booking->service_total ?? 0,
                'sparepart_total'  => $booking->sparepart_total ?? 0,
                'grand_total'      => $booking->grand_total ?? 0,
                'payment_status'   => 'belum_bayar'
            ]
        );

        $path = $request->file('payment_proof') ->store('payment_proofs', 'public');

        $invoice->update(['payment_proof' => $path,'payment_status' => 'menunggu_verifikasi']);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim');
    }

    public function print(int $id)
    {
        $booking = $this->getBooking($id);
        return view('invoice.pdf', compact('booking'));
    }

    public function download(int $id)
    {
        $booking = $this->getBooking($id);
        return view('invoice.show', compact('booking'));
    }

    public function createInvoice(Request $request, int $id)
    {
        $booking = Booking::findOrFail($id);

        Invoice::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'invoice_number'   => 'INV-' . time(),
                'service_total'    => $booking->service_total ?? 0,
                'sparepart_total'  => $booking->sparepart_total ?? 0,
                'grand_total'      => $booking->grand_total ?? $request->harga ?? 0,
                'payment_status'   => 'belum_bayar'
            ]
        );

        return back()->with('success', 'Invoice berhasil dibuat / diperbarui');
    }
}