<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\KategoriEventController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\TiketController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Portal Publik Kampus UMK
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/event-terlaksana', [PortalController::class, 'completed'])->name('portal.completed');
Route::get('/events/{event}', [PortalController::class, 'show'])->name('portal.show');
Route::post('/pendaftaran', [PortalController::class, 'register'])->name('portal.register');
Route::get('/cek-tiket', [PortalController::class, 'cekTiket'])->name('tiket.cek');

// Autentikasi Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Panel Admin Terproteksi (Admin & Panitia)
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori', KategoriEventController::class)->except(['show']);
        Route::resource('events', EventController::class)->except(['show']);
        Route::resource('tiket', TiketController::class)->except(['show']);

        Route::resource('pendaftaran', PendaftaranController::class)->except(['show']);
        Route::post('pendaftaran/quick-checkin', [PendaftaranController::class, 'quickCheckIn'])
            ->name('pendaftaran.quick-checkin');
        Route::patch('pendaftaran/{pendaftaran}/check-in', [PendaftaranController::class, 'checkIn'])
            ->name('pendaftaran.checkin');

        Route::resource('pembayaran', PembayaranController::class)->except(['show']);
        Route::patch('pembayaran/{pembayaran}/verify', [PembayaranController::class, 'verify'])
            ->name('pembayaran.verify');

        Route::resource('users', UserController::class)->except(['show']);
    });
});
