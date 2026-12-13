<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// === AREA PELANGGAN (PUBLIC / GUEST) ===
Route::get('/', [BookingController::class, 'index'])->name('booking.index');
Route::get('/booking', [BookingController::class, 'reservasi'])->name('booking.reservasi');
Route::get('/reservasi', function (\Illuminate\Http\Request $request) {
    return redirect()->route('booking.reservasi', $request->query());
});
Route::get('/cek-booking', [BookingController::class, 'cekBooking'])->name('booking.cek');
Route::get('/cek-slot', [BookingController::class, 'cekSlot'])->name('booking.cekSlot');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/bill/{kode}', [BookingController::class, 'bill'])->name('booking.bill');
Route::post('/booking/batalkan', [BookingController::class, 'batalkan'])->name('booking.batalkan');
Route::get('/booking/cek-pesanan', [BookingController::class, 'cekPesanan'])->name('booking.cekPesanan');
Route::post('/booking/batal', [BookingController::class, 'batalBooking'])->name('booking.batal');

// === AUTENTIKASI ADMIN ===
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('cache.headers:no_store;private');

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login')
    ->middleware('cache.headers:no_store;private');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/admin/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register')
    ->middleware('cache.headers:no_store;private');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// === AREA ADMIN (WAJIB LOGIN) ===
Route::middleware('auth')->group(function () {
    Route::post('/booking/{id}/reschedule', [AdminController::class, 'rescheduleBooking'])->name('admin.booking.reschedule');
    Route::put('/admin/capster/{id}', [AdminController::class, 'updateCapster'])->name('admin.capster.update');
    Route::put('/admin/layanan/{id}', [AdminController::class, 'updateLayanan'])->name('admin.layanan.update');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/capster', [AdminController::class, 'capster'])->name('capster');
        Route::get('/layanan', [AdminController::class, 'layanan'])->name('layanan');
        Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('jadwal');
        Route::get('/riwayat', [AdminController::class, 'riwayat'])->name('riwayat');

        // CRUD Capster
        Route::post('/capster', [AdminController::class, 'storeCapster'])->name('capster.store');
        Route::post('/capster/{id}/toggle', [AdminController::class, 'toggleCapster'])->name('capster.toggle');

        // CRUD Layanan
        Route::post('/layanan', [AdminController::class, 'storeLayanan'])->name('layanan.store');
        Route::delete('/layanan/{id}', [AdminController::class, 'destroyLayanan'])->name('layanan.destroy');

        // Kelola Jadwal Libur Capster
        Route::post('/jadwal', [AdminController::class, 'storeJadwal'])->name('jadwal.store');
        Route::post('/jadwal/{id}/toggle', [AdminController::class, 'toggleJadwal'])->name('jadwal.toggle');
        Route::delete('/jadwal/{id}', [AdminController::class, 'destroyJadwal'])->name('jadwal.destroy');

        // Kelola Pesanan Booking (ACC / Selesai / Batalkan)
        Route::post('/booking/{id}/status', [AdminController::class, 'updateStatusBooking'])->name('booking.status');
    });
});