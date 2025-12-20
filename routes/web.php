<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\Admin\MechanicController;
use App\Http\Controllers\Admin\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// HALAMAN UMUM
Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/services', [CustomerController::class, 'services'])->name('customer.services');
Route::get('/spareparts', [CustomerController::class, 'spareparts'])->name('customer.spareparts');
Route::get('/testimonials', [CustomerController::class, 'testimonials'])->name('customer.testimonials');

// AUTH
require __DIR__.'/auth.php';

// ================= CUSTOMER =================
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

    Route::get('/bookings', [CustomerBookingController::class, 'index'])
        ->name('bookings');

    Route::get('/booking/create', [CustomerBookingController::class, 'create'])
        ->name('booking.create');

    Route::post('/booking/store', [CustomerBookingController::class, 'store'])
        ->name('booking.store');
});



Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/bookings', [AdminBookingController::class, 'index'])
        ->name('bookings.index');

    Route::post('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])
        ->name('bookings.approve');

    Route::post('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])
        ->name('bookings.reject');

    Route::post('/bookings/{booking}/finish', [AdminBookingController::class, 'finish'])
        ->name('bookings.finish');

    Route::post('/bookings/{booking}/assign-mechanic',
        [AdminBookingController::class, 'assignMechanic']
    )->name('bookings.assignMechanic');

    Route::get('/mechanic-tasks', 
    [AdminBookingController::class, 'mechanicTasks']
    )->name('mechanic.tasks');

        
    Route::resource('spareparts', SparepartController::class);
    Route::resource('mechanics', MechanicController::class);

    Route::resource('services', ServiceController::class);

    // Route::get('/laporan/layanan', [LaporanController::class, 'layanan'])
    //     ->name('laporan.layanan');

    // Route::get('/reports/bookings', [LaporanController::class, 'booking'])
    //     ->name('reports.booking');
    
    // Route::get('/reports/bookings', [LaporanController::class, 'service'])
    //     ->name('admin.reports.services');

    // Route::get('/laporan/mekanik', [LaporanController::class, 'mekanik'])
    //     ->name('laporan.mekanik');

    // Route::get('/laporan/sparepart', [LaporanController::class, 'sparepart'])
    //     ->name('laporan.sparepart');

    // ===== LAPORAN =====
    Route::get('/reports/bookings', [LaporanController::class, 'booking'])
        ->name('reports.bookings');

    Route::get('/reports/services', [LaporanController::class, 'service'])
        ->name('reports.services');

    Route::get('/reports/mechanics', [LaporanController::class, 'mekanik'])
        ->name('reports.mechanics');

    Route::get('/reports/spareparts', [LaporanController::class, 'sparepart'])
        ->name('reports.spareparts');

    Route::get('/reports/sparepart-sales', [LaporanController::class, 'sparepartSales'])
        ->name('reports.sparepart.sales');


    
});

Route::get('/cek-status', [CekStatusController::class, 'index'])->name('cek-status');
Route::post('/cek-status', [CekStatusController::class, 'cek'])->name('cek-status.proses');