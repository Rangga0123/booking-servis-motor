<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\InformasiBengkelController;
use App\Http\Controllers\Admin\PesananSampahController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\InformasiBengkel;

// ==========================================
// HALAMAN UTAMA (BERANDA / WELCOME)
// Selalu tampil pertama kali saat website dibuka.
// Kalau masih ada sesi login lama (admin / pelanggan),
// sesi dihapus dulu supaya harus Login lagi dari sini.
// ==========================================
Route::get('/', function () {

    if (Auth::check()) {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    return view('welcome');

})->name('welcome');

// ==========================================
// LOGOUT
// ==========================================
Route::match(['get', 'post'], '/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    // Setelah logout kembali ke beranda
    return redirect('/');
})->name('logout');

// ==========================================
// DASHBOARD, LAYANAN, DAN BOOKING PELANGGAN
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard pelanggan
    Route::get('/dashboard', [BookingController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/home', [BookingController::class, 'dashboard'])
        ->name('home');

    // Layanan & harga pelanggan
    Route::get('/layanan', [LayananController::class, 'index'])
        ->name('layanan.index');

    // ==========================================
    // KONTAK BENGKEL PELANGGAN
    // ==========================================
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

    // ==========================================
    // NOTIFIKASI PELANGGAN (LONCENG)
    // ==========================================
    Route::post('/notifikasi/baca-semua', [BookingController::class, 'bacaSemuaNotifikasi'])
        ->name('notifikasi.baca-semua');

    Route::match(['get', 'post'], '/notifikasi/{id}', [BookingController::class, 'bacaNotifikasi'])
        ->name('notifikasi.baca');

    // ==========================================
    // BOOKING PELANGGAN
    // ==========================================
    Route::prefix('booking')->name('booking.')->group(function () {

        Route::get('/', [BookingController::class, 'index'])
            ->name('index');

        Route::get('/create', [BookingController::class, 'create'])
            ->name('create');

        Route::post('/', [BookingController::class, 'store'])
            ->name('store');

        Route::get('/{id}', [BookingController::class, 'show'])
            ->whereNumber('id')
            ->name('show');

        Route::get('/{id}/edit', [BookingController::class, 'edit'])
            ->whereNumber('id')
            ->name('edit');

        Route::put('/{id}', [BookingController::class, 'update'])
            ->whereNumber('id')
            ->name('update');

        Route::delete('/{id}/cancel', [BookingController::class, 'cancel'])
            ->name('cancel');
    });
});

// ==========================================
// ADMIN
// ==========================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [BookingController::class, 'indexAdmin'])
            ->name('dashboard');

        // Pelanggan dan pesanan
        Route::get('/pelanggan-pesanan', [AdminController::class, 'pelangganPesanan'])
            ->name('pelanggan-pesanan');

        // ==========================================
        // HAPUS PESANAN & TONG SAMPAH
        // ==========================================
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

        // Jadwal servis
        Route::get('/jadwal-servis', [BookingController::class, 'jadwal'])
            ->name('jadwal-servis');

        // Update status booking
        Route::put('/booking/{id}', [BookingController::class, 'updateStatus'])
            ->name('booking.update');

        // Tandai pesanan sudah dibayar (Lunas)
        Route::put('/booking/{id}/lunas', [BookingController::class, 'tandaiLunas'])
            ->whereNumber('id')
            ->name('booking.lunas');

        // ==========================================
        // DATA MEKANIK
        // ==========================================
        Route::get('/mekanik', [AdminController::class, 'indexMekanik'])
            ->name('mekanik.index');

        Route::get('/mekanik/tambah', [AdminController::class, 'createMekanik'])
            ->name('mekanik.create');

        Route::post('/mekanik', [AdminController::class, 'storeMekanik'])
            ->name('mekanik.store');

        Route::get('/mekanik/{id}/edit', [AdminController::class, 'editMekanik'])
            ->name('mekanik.edit');

        Route::put('/mekanik/{id}', [AdminController::class, 'updateMekanik'])
            ->name('mekanik.update');

        Route::delete('/mekanik/{id}', [AdminController::class, 'destroyMekanik'])
            ->name('mekanik.destroy');

        // ==========================================
        // INFORMASI BENGKEL
        // ==========================================
        Route::get('/informasi-bengkel', [InformasiBengkelController::class, 'index'])
            ->name('informasi-bengkel.index');

        // Simpan informasi utama dan foto
        Route::put('/informasi-bengkel', [InformasiBengkelController::class, 'update'])
            ->name('informasi-bengkel.update');

        // Simpan kontak WhatsApp saja
        Route::put('/informasi-bengkel/kontak', [InformasiBengkelController::class, 'updateKontak'])
            ->name('informasi-bengkel.kontak.update');

        // ==========================================
        // PENGUMUMAN
        // ==========================================
        Route::post('/pengumuman', [InformasiBengkelController::class, 'storePengumuman'])
            ->name('pengumuman.store');

        Route::put('/pengumuman/{id}', [InformasiBengkelController::class, 'updatePengumuman'])
            ->name('pengumuman.update');

        Route::delete('/pengumuman/{id}', [InformasiBengkelController::class, 'destroyPengumuman'])
            ->name('pengumuman.destroy');

        // ==========================================
        // KELOLA LAYANAN & HARGA ADMIN
        // ==========================================
        Route::get('/layanan', [ServiceController::class, 'index'])
            ->name('layanan.index');

        Route::get('/layanan/tambah', [ServiceController::class, 'create'])
            ->name('layanan.create');

        Route::post('/layanan', [ServiceController::class, 'store'])
            ->name('layanan.store');

        Route::get('/layanan/{id}', [ServiceController::class, 'show'])
            ->whereNumber('id')
            ->name('layanan.show');

        Route::get('/layanan/{id}/edit', [ServiceController::class, 'edit'])
            ->name('layanan.edit');

        Route::put('/layanan/{id}', [ServiceController::class, 'update'])
            ->name('layanan.update');

        Route::delete('/layanan/{id}', [ServiceController::class, 'destroy'])
            ->name('layanan.destroy');

        // ==========================================
        // PEMBAYARAN
        // ==========================================
        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        // ==========================================
        // LAPORAN
        // ==========================================
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
    });

// ==========================================
// PROFIL
// ==========================================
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

// ==========================================
// LOGIN & REGISTER
// ==========================================
Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});