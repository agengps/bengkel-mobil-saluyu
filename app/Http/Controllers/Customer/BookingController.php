<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Mechanic;
use App\Models\MechanicAssignment;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.bookings.index', compact('bookings'));
    }

    
    public function __construct()
    {
        $this->middleware(['auth', 'role:customer']);
    }

    // form booking
    public function create()
    {
        return view('customer.booking.create');
    }

    // simpan booking
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_name' => 'required|string',
            'plate_number' => 'required|string',
            'phone_number' => 'required|string',
            'service_id'   => 'required|exists:services,id',
            'booking_date' => 'required|date',
            'complaint'    => 'nullable|string',
        ]);

        Booking::create([
            'user_id'      => Auth::id(),
            'service_id'   => $request->service_id,
            'vehicle_name' => $request->vehicle_name,
            'plate_number' => $request->plate_number,
            'phone_number' => $request->phone_number,
            'booking_date' => $request->booking_date,
            'complaint'    => $request->complaint,
            'status'       => 'menunggu',
        ]);
        

        return redirect()->back()->with('success', 'Booking berhasil dikirim');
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
            'assigned_at' => now()
        ]
    );

    return back()->with('success', 'Mekanik berhasil ditugaskan');
}
}
