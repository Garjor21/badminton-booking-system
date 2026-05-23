<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ConfirmationController;
use App\Http\Controllers\CalendarController;


// =====================
//  PUBLIC ROUTES
// =====================
Route::get('/', function () {
    return view('landing');
});

require __DIR__.'/auth.php'; // Laravel Breeze Auth

// =====================
//  ADMIN ROUTES
// =====================
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'totalFields' => \App\Models\Field::count(),
            'totalBookings' => \App\Models\Booking::count(),
            'validatedBookings' => \App\Models\Order::where('status', 'confirmed')->count(),
            'totalUsers' => \App\Models\User::where('role', 'user')->count(),
        ]);
    })->name('dashboard');

    Route::resource('fields', FieldController::class);

    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::get('/orders/{order}/validate', [OrderController::class, 'validateOrder'])->name('orders.validate');

    Route::get('/reports', [OrderController::class, 'report'])->name('reports');
    Route::get('/reports/export/pdf', [OrderController::class, 'exportReportPdf'])->name('reports.pdf');
});

// =====================
//  USER ROUTES
// =====================
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    //  AVAILABILITY (Penting!)
    Route::get('/bookings/availability', [BookingController::class, 'availability'])->name('bookings.availability');

    //  Booking dari halaman availability
    Route::get('/bookings/create/from-availability', [BookingController::class, 'createFromAvailability'])->name('bookings.create.from_availability');

    //  Export PDF Booking
    Route::get('/bookings/export/pdf', [BookingController::class, 'exportPdf'])->name('bookings.export.pdf');

    //  CRUD Booking
    Route::resource('bookings', BookingController::class);

    //  Order Pembayaran (Upload Bukti)
    Route::resource('orders', OrderController::class)->only(['edit', 'update']);

    //  Upload ulang bukti pembayaran (opsional)
    Route::resource('confirmations', ConfirmationController::class);

    // Halaman Kalender
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    //  API untuk data event JSON
    Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');
});
