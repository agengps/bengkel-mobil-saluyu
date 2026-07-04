<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Invoice;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }

    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalBookings' => Booking::count(),
            'menunggu'      => Booking::where('status', Booking::STATUS_MENUNGGU)->count(),
            'diproses'      => Booking::where('status', Booking::STATUS_DIPROSES)->count(),
            'disetujui'     => Booking::where('status', Booking::STATUS_DISETUJUI)->count(),
            'ditolak'       => Booking::where('status', Booking::STATUS_DITOLAK)->count(),
            'selesai'       => Booking::where('status', Booking::STATUS_SELESAI)->count(),
        ]);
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

        return view('admin.bookings.show', compact('booking'));
    }

    public function process(int $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => Booking::STATUS_DIPROSES
        ]);

        return back()->with('success', 'Booking sedang diproses.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return back()->with('success', 'Data booking berhasil dihapus.');
    }
}