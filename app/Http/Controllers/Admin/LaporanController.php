<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter tanggal
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        // Periode laporan
        $dari = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : now()->startOfMonth();

        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : now()->endOfDay();

        // Tukar tanggal jika tanggal awal lebih besar
        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [
                $sampai->copy()->startOfDay(),
                $dari->copy()->endOfDay(),
            ];
        }

        // Ambil seluruh pesanan sesuai periode
        $semua = Booking::with(['user', 'service'])
            ->whereBetween('tanggal_booking', [
                $dari->toDateString(),
                $sampai->toDateString(),
            ])
            ->orderBy('tanggal_booking')
            ->orderBy('id')
            ->get();

        // Membaca status pesanan
        $statusOf = fn ($booking) => strtolower(
            trim($booking->status ?? '')
        );

        // Kelompokkan pesanan berdasarkan status
        $selesai = $semua
            ->filter(fn ($booking) => $statusOf($booking) === 'selesai')
            ->values();

        $jumlahBatal = $semua
            ->filter(fn ($booking) => in_array(
                $statusOf($booking),
                ['ditolak', 'dibatalkan', 'batal']
            ))
            ->count();

        $jumlahSelesai = $selesai->count();

        // Pesanan selain selesai dan ditolak/batal
        $jumlahBelum = $semua->count()
            - $jumlahSelesai
            - $jumlahBatal;

        // Variabel ini digunakan oleh Blade untuk rincian pesanan selesai
        $transaksi = $selesai;

        // Rekap layanan berdasarkan pesanan selesai
        $perLayanan = $selesai
            ->groupBy(function ($booking) {
                return $booking->service?->nama_servis
                    ?? $booking->jenis_servis
                    ?? '-';
            })
            ->map(function ($grup, $nama) {
                return [
                    'nama'   => $nama,
                    'jumlah' => $grup->count(),
                    'total'  => (float) $grup->sum('harga'),
                ];
            })
            ->sortByDesc('total')
            ->values();

        // Kirim data ke halaman laporan
        return view('admin.laporan.index', compact(
            'dari',
            'sampai',
            'transaksi',
            'jumlahSelesai',
            'jumlahBelum',
            'jumlahBatal',
            'perLayanan'
        ));
    }
}