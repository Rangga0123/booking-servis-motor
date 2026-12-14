<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\InformasiBengkel;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\InformasiBengkelController;
use App\Http\Controllers\Admin\PesananSampahController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Customer\LayananController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordController;


// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    if (Auth::check()) {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    return view('welcome');
})->name('welcome');


// ==================================================
// LOGOUT
// ==================================================

Route::match(['get', 'post'], '/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');


// ==================================================
// AREA PELANGGAN
// ==================================================

Route::middleware(['auth'])->group(function () {

    // Dashboard Pelanggan
    Route::get('/dashboard', [BookingController::class, 'dashboard'])
        ->name('dashboard');

    // Layanan
    Route::get('/layanan', [LayananController::class, 'index'])
        ->name('layanan.index');

    // Kontak Bengkel
    Route::get('/kontak', function () {
        $adminBengkel = User::where('role', 'admin')
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->first();

        $informasiBengkel = InformasiBengkel::first();

        return view('customer.kontak', compact(
            'adminBengkel',
            'informasiBengkel'
        ));
    })->name('kontak');


    // ==================================================
    // BOOKING SERVIS
    // ==================================================

    Route::prefix('booking')
        ->name('booking.')
        ->controller(BookingController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{id}', 'show')
                ->whereNumber('id')
                ->name('show');

            Route::get('/{id}/edit', 'edit')
                ->whereNumber('id')
                ->name('edit');

            Route::put('/{id}', 'update')
                ->whereNumber('id')
                ->name('update');

            // Batalkan Booking
            Route::delete('/{id}/batalkan', 'cancel')
                ->whereNumber('id')
                ->name('batalkan');
        });
});


// ==================================================
// AREA ADMIN
// ==================================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [BookingController::class, 'indexAdmin'])
            ->name('dashboard');


        // Pelanggan dan Pesanan
        Route::get('/pelanggan-pesanan', [AdminController::class, 'pelangganPesanan'])
            ->name('pelanggan-pesanan');


        // Detail Pesanan
        Route::get('/pesanan/{id}', [BookingController::class, 'showAdmin'])
            ->whereNumber('id')
            ->name('pesanan.show');


        // Jadwal Servis
        Route::get('/jadwal-servis', [BookingController::class, 'jadwal'])
            ->name('jadwal-servis');


        // Konfirmasi dan Perubahan Status Booking
        Route::put('/booking/{id}', [BookingController::class, 'updateStatus'])
            ->name('booking.update');


        // ==================================================
        // PESANAN DIHAPUS
        // ==================================================

        Route::get('/pesanan-sampah', [PesananSampahController::class, 'index'])
            ->name('pesanan.sampah');

        Route::delete('/pesanan/{id}', [PesananSampahController::class, 'destroy'])
            ->whereNumber('id')
            ->name('pesanan.hapus');

        Route::patch('/pesanan-sampah/{id}/pulihkan', [PesananSampahController::class, 'restore'])
            ->whereNumber('id')
            ->name('pesanan.pulihkan');

        Route::delete('/pesanan-sampah/{id}', [PesananSampahController::class, 'forceDelete'])
            ->whereNumber('id')
            ->name('pesanan.hapus-permanen');


        // ==================================================
        // INFORMASI BENGKEL
        // ==================================================

        Route::get('/informasi-bengkel', [InformasiBengkelController::class, 'index'])
            ->name('informasi-bengkel.index');

        Route::put('/informasi-bengkel', [InformasiBengkelController::class, 'update'])
            ->name('informasi-bengkel.update');

        Route::put('/informasi-bengkel/kontak', [InformasiBengkelController::class, 'updateKontak'])
            ->name('informasi-bengkel.kontak.update');


        // ==================================================
        // PENGUMUMAN
        // ==================================================

        Route::post('/pengumuman', [InformasiBengkelController::class, 'storePengumuman'])
            ->name('pengumuman.store');

        Route::put('/pengumuman/{id}', [InformasiBengkelController::class, 'updatePengumuman'])
            ->name('pengumuman.update');

        Route::delete('/pengumuman/{id}', [InformasiBengkelController::class, 'destroyPengumuman'])
            ->name('pengumuman.destroy');


        // ==================================================
        // KELOLA LAYANAN
        // ==================================================

        Route::resource('layanan', ServiceController::class)
            ->parameters(['layanan' => 'id'])
            ->except(['create', 'store', 'show', 'edit', 'update', 'destroy']);

        Route::get('/layanan/tambah', [ServiceController::class, 'create'])
            ->name('layanan.create');

        Route::post('/layanan', [ServiceController::class, 'store'])
            ->name('layanan.store');

        Route::get('/layanan/{id}', [ServiceController::class, 'show'])
            ->whereNumber('id')
            ->name('layanan.show');

        Route::get('/layanan/{id}/edit', [ServiceController::class, 'edit'])
            ->whereNumber('id')
            ->name('layanan.edit');

        Route::put('/layanan/{id}', [ServiceController::class, 'update'])
            ->name('layanan.update');

        Route::delete('/layanan/{id}', [ServiceController::class, 'destroy'])
            ->name('layanan.destroy');


        // ==================================================
        // LAPORAN
        // ==================================================

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
});


// ==================================================
// PROFIL PENGGUNA
// ==================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])
        ->name('profile.photo.destroy');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::put('/password', [PasswordController::class, 'update'])
        ->name('password.update');
});


// ==================================================
// LOGIN DAN REGISTER
// ==================================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});