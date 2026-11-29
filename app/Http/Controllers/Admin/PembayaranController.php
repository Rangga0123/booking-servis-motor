<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class PembayaranController extends Controller
{
    public function index()
    {
        // Pesanan yang ditolak / dibatalkan tidak punya tagihan, jadi tidak ikut ditampilkan
        $bookings = Booking::with(['user', 'service', 'mechanic'])
            ->where(function ($q) {
                $q->whereNull('status')
                  ->orWhereRaw('LOWER(TRIM(status)) NOT IN (?, ?, ?)', ['ditolak', 'dibatalkan', 'batal']);
            })
            ->orderByDesc('tanggal_booking')
            ->orderByDesc('id')
            ->get();

        return view('admin.pembayaran', compact('bookings'));
    }
}