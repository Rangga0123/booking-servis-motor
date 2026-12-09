<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class PesananSampahController extends Controller
{
    // Daftar pesanan yang ada di sampah.
    public function index()
    {
        $bookings = Booking::onlyTrashed()
            ->with(['user', 'mechanic', 'service'])
            ->orderByDesc('deleted_at')
            ->get();

        return view('admin.pesanan-sampah.index', compact('bookings'));
    }

    // Pindahkan pesanan ke sampah.
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()
            ->route('admin.pelanggan-pesanan')
            ->with('success', 'Pesanan dipindahkan ke sampah.');
    }

    // Pulihkan pesanan dari sampah.
    public function restore($id)
    {
        $booking = Booking::onlyTrashed()->findOrFail($id);
        $booking->restore();

        return redirect()
            ->route('admin.pesanan.sampah')
            ->with('success', 'Pesanan berhasil dipulihkan.');
    }

    // Hapus pesanan selamanya (tidak bisa dipulihkan).
    public function forceDelete($id)
    {
        $booking = Booking::onlyTrashed()->findOrFail($id);
        $booking->forceDelete();

        return redirect()
            ->route('admin.pesanan.sampah')
            ->with('success', 'Pesanan dihapus permanen.');
    }
}