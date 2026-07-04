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
            'plate_number' => 'required|string|max:20',
        ]);

        $plate = strtoupper(trim($request->plate_number));

        $booking = Booking::with(['service', 'user', 'mechanicAssignment.mechanic','invoice' ])
            ->where('plate_number', $plate)
            ->latest()
            ->first();

        if (!$booking) {
            return back()
                ->withInput()
                ->with('error', 'Data tidak ditemukan');
        }
        return view('cek_status.index', compact('booking'));
    }
}