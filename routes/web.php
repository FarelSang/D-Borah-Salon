<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogLayananController;
use App\Http\Controllers\KatalogBusanaController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\BusanaController as AdminBusanaController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/katalog', [KatalogLayananController::class, 'index'])
    ->name('katalog.index');

Route::get('/katalog/{jenis}/{id}', [KatalogLayananController::class, 'detail'])
    ->name('katalog.show');

Route::get('/layanan', [KatalogLayananController::class, 'index'])
    ->name('layanan.index');

Route::get('/layanan/{id}', [KatalogLayananController::class, 'show'])
    ->name('layanan.show');

Route::get('/busana', [KatalogBusanaController::class, 'index'])
    ->name('busana.index');

Route::get('/busana/{id}', [KatalogBusanaController::class, 'show'])
    ->name('busana.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/reservasi', [ReservasiController::class, 'index'])
        ->name('reservasi.index');

    Route::get('/reservasi/create', [ReservasiController::class, 'create'])
        ->name('reservasi.create');

    Route::post('/reservasi', [ReservasiController::class, 'store'])
        ->name('reservasi.store');

    Route::get('/reservasi/{id}', [ReservasiController::class, 'show'])
        ->name('reservasi.show');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('kategori', AdminKategoriController::class)->except(['create', 'show', 'edit']);

        Route::resource('layanan', AdminLayananController::class)
            ->except(['show']);

        Route::resource('busana', AdminBusanaController::class)->except(['show']);

        Route::get('/reservasi', [AdminReservasiController::class, 'index'])
            ->name('reservasi.index');

        Route::get('/reservasi/export', [AdminReservasiController::class, 'export'])
            ->name('reservasi.export');

        Route::get('/reservasi/{id}', [AdminReservasiController::class, 'show'])
            ->name('reservasi.show');

        Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::get('/jadwal', [AdminJadwalController::class, 'index'])
            ->name('jadwal.index');

        Route::post('/jadwal/blokir', [AdminJadwalController::class, 'storeBlokir'])
            ->name('jadwal.blokir.store');

        Route::delete('/jadwal/blokir/{id}', [AdminJadwalController::class, 'destroyBlokir'])
            ->name('jadwal.blokir.destroy');

        Route::post('/jadwal/ketersediaan', [AdminJadwalController::class, 'storeKetersediaan'])
            ->name('jadwal.ketersediaan.store');

        Route::delete('/jadwal/ketersediaan/{id}', [AdminJadwalController::class, 'destroyKetersediaan'])
            ->name('jadwal.ketersediaan.destroy');

        Route::put('/jadwal/ketersediaan/{id}', [AdminJadwalController::class, 'updateKetersediaan'])
            ->name('jadwal.ketersediaan.update');



        Route::get('/profil', function () {
            return view('admin.profil');
        })
            ->name('profil');
    });
