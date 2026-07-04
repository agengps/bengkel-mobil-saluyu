<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', Booking::STATUS_MENUNGGU)->count();
        $approvedBookings = Booking::where('status', Booking::STATUS_DISETUJUI)->count();
        $finishedBookings = Booking::where('status', Booking::STATUS_SELESAI)->count();

        $servicePopular = DB::table('bookings')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->select( 'services.id','services.name', DB::raw('COUNT(bookings.id) as total'))
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $serviceLabels = $servicePopular->pluck('name');
        $serviceTotals = $servicePopular->pluck('total');

        $sparepartPopular = DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->select( 'spareparts.id','spareparts.name', DB::raw('SUM(booking_spareparts.qty) as total')
            )
            ->groupBy('spareparts.id', 'spareparts.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $sparepartLabels = $sparepartPopular->pluck('name');
        $sparepartTotals = $sparepartPopular->pluck('total');

        return view('admin.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'finishedBookings',
            'serviceLabels',
            'serviceTotals',
            'sparepartLabels',
            'sparepartTotals'
        ));
    }
}