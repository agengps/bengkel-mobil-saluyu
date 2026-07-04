<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function booking()
    {
        $bookings = Booking::with(['user', 'service'])
            ->orderBy('booking_date', 'desc')
            ->get();

        return view('admin.reports.booking', compact('bookings'));
    }

    public function service()
    {
        $services = Booking::select( 'services.id', 'services.name as service_name', DB::raw('COUNT(bookings.id) as total_booking'))
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->where('bookings.status', Booking::STATUS_SELESAI)
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total_booking')
            ->get();

        return view('admin.reports.service', compact('services'));
    }

    public function sparepart()
    {
        $spareparts = DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->select( 'spareparts.name', DB::raw('SUM(booking_spareparts.qty) as total_terjual'), DB::raw('SUM(booking_spareparts.qty * booking_spareparts.price) as total_pendapatan'))
            ->groupBy('spareparts.id', 'spareparts.name')
            ->orderByDesc('total_terjual')
            ->get();

        return view('admin.reports.spareparts', compact('spareparts'));
    }

    public function sparepartSales()
    {
        $sales = DB::table('booking_spareparts')
            ->join('spareparts', 'booking_spareparts.sparepart_id', '=', 'spareparts.id')
            ->join('bookings', 'booking_spareparts.booking_id', '=', 'bookings.id')
            ->where('bookings.status', Booking::STATUS_SELESAI)
            ->select('spareparts.name', DB::raw('SUM(booking_spareparts.qty) as total_terjual'), DB::raw('SUM(booking_spareparts.qty * booking_spareparts.price) as total_pendapatan'))
            ->groupBy('spareparts.id', 'spareparts.name')
            ->orderByDesc('total_pendapatan')
            ->get();

        return view('admin.reports.sparepart-sales', compact('sales'));
    }
}