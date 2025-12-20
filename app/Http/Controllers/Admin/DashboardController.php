<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings   = Booking::count();
        $pendingBookings = Booking::where('status', 'menunggu')->count();
        $approvedBookings = Booking::where('status', 'disetujui')->count();
        $finishedBookings = Booking::where('status', 'selesai')->count();

        return view('admin.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'finishedBookings'
        ));
    }
}
