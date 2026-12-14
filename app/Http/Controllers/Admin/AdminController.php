<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class AdminController extends Controller
{
    // DAFTAR PESANAN.
    // Semua pesanan dikirim ke view. Pencarian, filter, urutan, dan pembagian
    // halaman dikerjakan DataTables di browser.
    public function pelangganPesanan()
    {
        $bookings = Booking::with(['user', 'service'])
            ->latest()
            ->get();

        $jumlahSampah = Booking::onlyTrashed()->count();

        return view('admin.pelanggan-pesanan.index', compact('bookings', 'jumlahSampah'));
    }
}