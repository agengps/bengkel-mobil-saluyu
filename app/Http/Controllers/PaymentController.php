<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function form(int $id)
    {
        $booking = Booking::findOrFail($id);

        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = config('midtrans.isProduction');
        Config::$isSanitized = true;
        Config::$is3ds = true;

       
        if (empty($booking->order_id)) {

            $booking->order_id =
                'BOOK-' . $booking->id . '-' . time();

            $booking->save();
        }

        
        $amount = (int) $booking->grand_total;

        if ($amount <= 0) {

            return back()->with(
                'error',
                'Total pembayaran belum tersedia. Silakan hubungi admin.'
            );
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $booking->order_id,
                'gross_amount' => $amount,
            ],

            'customer_details' => [
                'first_name' => $booking->user->name ?? 'Customer',
                'phone'      => $booking->phone_number,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view(
            'customer.payment.form',
            compact('booking', 'snapToken')
        );
    }

    /**
     * Callback Midtrans
     */
    public function callback(Request $request)
    {
        Log::info('=== CALLBACK MASUK ===');
        Log::info($request->all());

        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = config('midtrans.isProduction');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {

            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $orderId = $notification->order_id;

            Log::info('MIDTRANS CALLBACK', [
                'order_id' => $orderId,
                'status'   => $transactionStatus,
            ]);

            $booking = Booking::where(
                'order_id',
                $orderId
            )->first();

            if (!$booking) {

                Log::error('Booking tidak ditemukan', [
                    'order_id' => $orderId,
                ]);

                return response()->json([
                    'message' => 'Booking tidak ditemukan'
                ], 404);
            }

            if (
                $transactionStatus === 'settlement' ||
                $transactionStatus === 'capture'
            ) {

                $booking->update([
                    'payment_status' => 'lunas'
                ]);

                Log::info('STATUS PEMBAYARAN LUNAS', [
                    'booking_id' => $booking->id
                ]);
            }

            if ($transactionStatus === 'pending') {

                $booking->update([
                    'payment_status' => 'pending'
                ]);

                Log::info('STATUS PEMBAYARAN PENDING', [
                    'booking_id' => $booking->id
                ]);
            }

            if (
                $transactionStatus === 'deny' ||
                $transactionStatus === 'cancel' ||
                $transactionStatus === 'expire'
            ) {

                $booking->update([
                    'payment_status' => 'gagal'
                ]);

                Log::info('STATUS PEMBAYARAN GAGAL', [
                    'booking_id' => $booking->id
                ]);
            }

            return response()->json([
                'message' => 'success'
            ], 200);

        } catch (\Exception $e) {

            Log::error('MIDTRANS ERROR', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}