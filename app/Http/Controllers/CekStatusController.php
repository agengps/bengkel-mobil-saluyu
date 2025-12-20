<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class CekStatusController extends Controller
{
    public function index()
    {
        return view('cek_status.index');
    }

    public function cek(Request $request)
    {
        $request->validate([
            'plate_number' => 'required',
        ]);

        $booking = Booking::with('service','user')
            ->where('plate_number', $request->plate_number)
            ->latest()
            ->first();

        return view('cek_status.index', compact('booking'));
    }
}
