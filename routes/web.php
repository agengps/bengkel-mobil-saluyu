<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\Admin\SparepartUsageController;
use App\Http\Controllers\Admin\BookingSparepartController;
use App\Http\Controllers\Admin\SparepartSaleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\MechanicController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Storage;



Route::get('/tes-storage', function () {

    $file = \App\Models\Sparepart::first()->image;

    return response()->json([
        'file'   => $file,
        'exists' => Storage::disk('public')->exists($file),
        'url'    => asset('storage/'.$file),
    ]);

});


Route::get('/', [CustomerController::class, 'home'])
    ->name('home');

Route::get('/cek-status', [CekStatusController::class, 'index'])
    ->name('cek-status');

Route::post('/cek-status', [CekStatusController::class, 'cek'])
    ->name('cek-status.proses');

require __DIR__ . '/auth.php';



Route::middleware(['auth', 'is_customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/services', [CustomerController::class, 'services'])
            ->name('services');

        Route::get('/spareparts', [CustomerController::class, 'spareparts'])
            ->name('spareparts');

        Route::get('/bookings', [CustomerBookingController::class, 'index'])
            ->name('bookings');

        Route::get('/booking/create', [CustomerBookingController::class, 'create'])
            ->name('booking.create');

        Route::post('/booking/store', [CustomerBookingController::class, 'store'])
            ->name('booking.store');

        Route::get('/bookings/{booking}', [CustomerBookingController::class, 'show'])
            ->name('bookings.show');

        Route::get('/riwayat-booking',
            [CustomerBookingController::class, 'index'])
            ->name('booking.riwayat');

       
    });


Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])
            ->name('bookings.show');

        Route::put('/bookings/{booking}/approve',
            [AdminBookingController::class, 'approve'])
            ->name('bookings.approve');

        Route::put('/bookings/{booking}/reject',
            [AdminBookingController::class, 'reject'])
            ->name('bookings.reject');

        Route::post('/bookings/{booking}/finish',
            [AdminBookingController::class, 'finish'])
            ->name('bookings.finish');

        Route::put('/bookings/{booking}/process',
            [AdminBookingController::class, 'process'])
            ->name('bookings.process');

        Route::delete('/bookings/{booking}',
            [AdminBookingController::class, 'destroy'])
            ->name('bookings.destroy');

        Route::post('/bookings/{booking}/assign-mechanic',
            [AdminBookingController::class, 'assignMechanic'])
            ->name('bookings.assignMechanic');

        Route::put('/bookings/{booking}/verifikasi',
            [AdminBookingController::class, 'verifikasi'])
            ->name('bookings.verifikasi');

        Route::put('/bookings/{id}/verify-payment',
            [AdminBookingController::class, 'verifyPayment'])
            ->name('bookings.verifyPayment');

        Route::put('/bookings/{id}/status',
            [AdminBookingController::class, 'updateStatus'])
            ->name('bookings.updateStatus');

        Route::put('/bookings/{id}/price',
            [AdminBookingController::class, 'updatePrice'])
            ->name('bookings.updatePrice');

        Route::put('/bookings/{id}/keterangan',
            [AdminBookingController::class, 'updateKeterangan'])
            ->name('bookings.updateKeterangan');

        Route::post('/bookings/{id}/mechanic',
            [AdminBookingController::class, 'assignMechanic'])
            ->name('bookings.assignMechanic.post');

        Route::get('/mechanic-tasks',
            [AdminBookingController::class, 'mechanicTasks'])
            ->name('mechanic.tasks');

        Route::resource('spareparts', SparepartController::class);
        Route::resource('mechanics', MechanicController::class);
        Route::resource('services', ServiceController::class);

        Route::patch('services/{service}/up',
            [ServiceController::class, 'moveUp'])
            ->name('services.up');

        Route::patch('services/{service}/down',
            [ServiceController::class, 'moveDown'])
            ->name('services.down');

        Route::patch('spareparts/{sparepart}/up',
            [SparepartController::class, 'moveUp'])
            ->name('spareparts.up');

        Route::patch('spareparts/{sparepart}/down',
            [SparepartController::class, 'moveDown'])
            ->name('spareparts.down');

        Route::get('/reports/bookings',
            [LaporanController::class, 'booking'])
            ->name('reports.bookings');

        Route::get('/reports/services',
            [LaporanController::class, 'service'])
            ->name('reports.services');

        Route::get('/reports/mechanics',
            [LaporanController::class, 'mekanik'])
            ->name('reports.mechanics');

        Route::get('/reports/spareparts',
            [LaporanController::class, 'sparepart'])
            ->name('reports.spareparts');

        Route::get('/reports/sparepart-sales',
            [LaporanController::class, 'sparepartSales'])
            ->name('reports.sparepart.sales');

        Route::get('/bookings/{booking}/spareparts/create',
            [BookingSparepartController::class, 'create'])
            ->name('booking_spareparts.create');

        Route::post('/bookings/{booking}/spareparts',
            [BookingSparepartController::class, 'store'])
            ->name('booking_spareparts.store');

        Route::get('sparepart_usages',
            [SparepartUsageController::class, 'index'])
            ->name('sparepart_usages.index');

        Route::get('sparepart_usages/create',
            [SparepartUsageController::class, 'create'])
            ->name('sparepart_usages.create');

        Route::post('sparepart_usages',
            [SparepartUsageController::class, 'store'])
            ->name('sparepart_usages.store');

        Route::delete('sparepart-usages/{id}',
            [SparepartUsageController::class, 'destroy'])
            ->name('sparepart_usages.destroy');

            

        Route::resource('sparepart_sales', SparepartSaleController::class);

    });



Route::get('/invoice/{id}/generate',
    [InvoiceController::class, 'generate'])
    ->name('invoice.pdf');

Route::get('/invoice/{id}/print',
    [InvoiceController::class, 'print'])
    ->name('invoice.print');

Route::get('/invoice/{id}/download',
    [InvoiceController::class, 'download'])
    ->name('invoice.download');

Route::post('/invoice/{id}/upload',
    [InvoiceController::class, 'upload'])
    ->name('invoice.upload');


Route::get('/payment/{id}',
    [PaymentController::class, 'form'])
    ->name('customer.payment.form');

Route::post('/midtrans/callback', [PaymentController::class, 'callback']);

Route::get('/midtrans/callback', function () {
    return 'Callback Route Aktif';
});


Route::get('/test-lunas/{id}', function ($id) {

    $booking = \App\Models\Booking::findOrFail($id);

    $booking->update([
        'payment_status' => 'lunas'
    ]);

    return $booking;
});

