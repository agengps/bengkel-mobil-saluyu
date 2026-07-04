<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Mechanic;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:customer']);
    }

    public function index()
    {
        $bookings = Booking::with(['service', 'invoice'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        

        return view('customer.bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('customer.booking.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_name' => 'required',
            'plate_number' => 'required',
            'address'      => 'required',
            'phone_number' => 'required',
            'service_id'   => 'required|exists:services,id',
            'booking_date' => 'required|date|after:today',
        ]);

        Booking::create([
            'user_id'      => Auth::id(),
            'service_id'   => $request->service_id,
            'vehicle_name' => $request->vehicle_name,
            'plate_number' => $request->plate_number,
            'address'      => $request->address,
            'complaint'    => $request->complaint,
            'phone_number' => $request->phone_number,
            'booking_date' => $request->booking_date,
            'status'       => 'menunggu',
        ]);

        return redirect()->route('customer.bookings')
            ->with('success', 'Booking berhasil dikirim');
    }

    public function show(int $id)
    {
        $booking = Booking::with([ 'service', 'mechanicAssignment.mechanic', 'spareparts.sparepart','invoice'
        ])->findOrFail($id);

        // keamanan
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }

        return view('customer.booking.show', compact('booking'));
    }

    
public function uploadBukti(Request $request, int $id)
{
    $request->validate([
        'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);

    $booking = Booking::findOrFail($id);

    if ($booking->user_id != Auth::id()) {
        abort(403);
    }

    if ($request->hasFile('bukti')) {

        if ($booking->bukti) {

            Storage::disk('public')->delete($booking->bukti);

        }

        $path = $request->file('bukti') ->store('bukti', 'public');

        $booking->bukti = $path;
        $booking->payment_status = 'pending';
        $booking->save();

        return back()->with(
            'success',
            'Bukti berhasil diupload'
        );
    }

    return back()->with(
        'error',
        'Upload gagal'
    );
}
}