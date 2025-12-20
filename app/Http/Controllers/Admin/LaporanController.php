<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Sparepart;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // =======================
    // LAPORAN BOOKING
    // =======================
    public function booking()
    {
        $bookings = Booking::with(['user', 'service'])
            ->orderBy('booking_date', 'desc')
            ->get();

        return view('admin.reports.booking', compact('bookings'));
    }

    // =======================
    // LAPORAN LAYANAN
    // =======================
    public function service()
    {
        $services = Booking::select(
                'services.name as service_name',
                DB::raw('COUNT(bookings.id) as total_booking')
            )
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->where('bookings.status', 'selesai')
            ->groupBy('services.name')
            ->orderBy('total_booking', 'desc')
            ->get();

        return view('admin.reports.service', compact('services'));
    }

    public function sparepart()
    {
        $spareparts = Sparepart::orderBy('name', 'asc')->get();

        return view('admin.reports.spareparts', compact('spareparts'));
    }

    public function sparepartSales()
    {
        $sales = DB::table('bookings')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->where('bookings.status', 'selesai')
            ->select('services.name as service_name',
            DB::raw('COUNT(bookings.id) as total_transaksi'),
            DB::raw('SUM(services.start_price) as total_pendapatan')
        )
        ->groupBy('services.name')
        ->orderBy('total_pendapatan', 'desc')
        ->get();

    return view('admin.reports.sparepart-sales', compact('sales'));
    }
}

