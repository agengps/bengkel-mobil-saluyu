<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\MechanicAssignment;
use App\Models\Mechanic;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
                'user',
                'service',
                'mechanicAssignment.mechanic'
            ])
            ->orderBy('booking_date', 'desc')
            ->get();

        $mechanics = Mechanic::where('is_active', true)->get();

        return view('admin.bookings.index', compact('bookings', 'mechanics'));
    }

    public function approve(Booking $booking)
    {
        $booking->update([
            'status' => 'disetujui',
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Booking berhasil disetujui');
    }

    public function reject(Request $request, Booking $booking)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:255',
        ]);

        $booking->update([
            'status' => 'ditolak',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Booking berhasil ditolak');
    }

    public function finish(Booking $booking)
    {
        $booking->update([
            'status' => 'selesai',
            'finished_at' => now(),
        ]);

        return back()->with('success', 'Booking ditandai selesai');
    }

    public function assignMechanic(Request $request, Booking $booking)
    {
        $request->validate([
            'mechanic_id' => 'required|exists:mechanics,id',
        ]);

        MechanicAssignment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'mechanic_id' => $request->mechanic_id,
                'assigned_at' => now(),
            ]
        );

        return back()->with('success', 'Mekanik berhasil ditugaskan');
    }

    public function mechanicTasks()
{
    $tasks = Booking::with([
            'user',
            'mechanicAssignment.mechanic'
        ])
        ->whereIn('status', ['menunggu', 'disetujui'])
        ->orderBy('booking_date', 'asc')
        ->get();

    return view('admin.mechanic_tasks.index', compact('tasks'));
}

}
