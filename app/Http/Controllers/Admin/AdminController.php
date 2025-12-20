<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class AdminController extends Controller
{
    // Dashboard admin (statistik booking)
    public function dashboard()
    {
        $totalBookings = Booking::count();
        $menunggu = Booking::where('status', 'menunggu')->count();
        $disetujui = Booking::where('status', 'disetujui')->count();
        $ditolak = Booking::where('status', 'ditolak')->count();
        $selesai = Booking::where('status', 'selesai')->count();

        return view('admin.dashboard', compact('totalBookings', 'menunggu', 'disetujui', 'ditolak', 'selesai'));
    }
    
    public function complete(Booking $booking)
    {
        $booking->update([
        'status' => 'selesai',
        'finished_at' => now()
    ]);

        return back()->with('success', 'Booking selesai.');
    }


    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }

}
