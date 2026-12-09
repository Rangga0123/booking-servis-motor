<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // LAPORAN PENDAPATAN.
    // Pendapatan = pesanan yang sudah SELESAI dan sudah DIBAYAR (lunas).
    // Periode dihitung berdasarkan tanggal servis.
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        // Periode: kalau tidak diisi, dari awal bulan ini sampai hari ini
        $dari   = $request->filled('dari')   ? Carbon::parse($request->dari)->startOfDay() : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : now()->endOfDay();

        // Kalau tanggalnya terbalik, ditukar otomatis
        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai->copy()->startOfDay(), $dari->copy()->endOfDay()];
        }

        $semua = Booking::with(['user', 'service', 'mechanic'])
            ->whereBetween('tanggal_booking', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_booking')
            ->orderBy('id')
            ->get();

        $statusOf = fn ($b) => strtolower(trim($b->status ?? ''));

        // Pengelompokan pesanan pada periode ini
        $selesai     = $semua->filter(fn ($b) => $statusOf($b) === 'selesai')->values();
        $jumlahBatal = $semua->filter(fn ($b) => in_array($statusOf($b), ['ditolak', 'dibatalkan', 'batal']))->count();
        $jumlahBelum = $semua->count() - $selesai->count() - $jumlahBatal;   // masih dikerjakan

        // Transaksi = selesai dan lunas (inilah pendapatan)
        $transaksi  = $selesai->filter(fn ($b) => $b->isLunas())->values();
        $belumBayar = $selesai->reject(fn ($b) => $b->isLunas())->values();

        $totalPendapatan = (float) $transaksi->sum('harga');
        $totalBarang     = (float) $transaksi->sum('harga_barang');
        $totalJasa       = (float) $transaksi->sum('biaya_jasa');
        $totalBelumBayar = (float) $belumBayar->sum('harga');

        $jumlahSelesai    = $selesai->count();
        $jumlahLunas      = $transaksi->count();
        $jumlahBelumBayar = $belumBayar->count();

        // Rekap pendapatan: dikelompokkan lalu diurutkan dari yang terbesar
        $rekap = function ($kunci) use ($transaksi) {
            return $transaksi->groupBy($kunci)->map(fn ($grup, $nama) => [
                'nama'   => $nama,
                'jumlah' => $grup->count(),
                'total'  => (float) $grup->sum('harga'),
            ])->sortByDesc('total')->values();
        };

        $perLayanan = $rekap(fn ($b) => $b->service?->nama_servis ?? $b->jenis_servis ?? '-');
        $perMekanik = $rekap(fn ($b) => $b->mechanic?->nama_mekanik ?? 'Belum dipilih');
        $perMetode  = $rekap(function ($b) {
            $metode = $b->metode_pembayaran ?: '-';

            return in_array(strtolower($metode), ['tunai', 'tunai / bayar di kasir', 'tunai (bayar di kasir)'])
                ? 'Tunai (bayar di kasir)'
                : $metode;
        });

        return view('admin.laporan.index', compact(
            'dari', 'sampai', 'transaksi',
            'totalPendapatan', 'totalBarang', 'totalJasa', 'totalBelumBayar',
            'jumlahSelesai', 'jumlahLunas', 'jumlahBelumBayar', 'jumlahBelum', 'jumlahBatal',
            'perLayanan', 'perMekanik', 'perMetode'
        ));
    }
}