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
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        // Periode: default dari awal bulan ini sampai hari ini
        $dari   = $request->filled('dari')   ? Carbon::parse($request->dari)->startOfDay()   : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay()   : now()->endOfDay();

        // Kalau terbalik, tukar otomatis
        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai->copy()->startOfDay(), $dari->copy()->endOfDay()];
        }

        $semua = Booking::with(['user', 'service', 'mechanic'])
            ->whereBetween('tanggal_booking', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_booking')
            ->orderBy('id')
            ->get();

        $statusOf = fn ($b) => strtolower(trim($b->status ?? ''));

        // Pendapatan hanya dihitung dari pesanan yang sudah selesai
        $selesai = $semua->filter(fn ($b) => $statusOf($b) === 'selesai')->values();
        $jumlahBatal = $semua->filter(fn ($b) => in_array($statusOf($b), ['ditolak', 'dibatalkan', 'batal']))->count();
        $jumlahBelum = $semua->count() - $selesai->count() - $jumlahBatal;

        $totalPendapatan = (float) $selesai->sum(fn ($b) => (float) ($b->harga ?? 0));
        $totalBarang     = (float) $selesai->sum(fn ($b) => (float) ($b->harga_barang ?? 0));
        $totalJasa       = (float) $selesai->sum(fn ($b) => (float) ($b->biaya_jasa ?? 0));
        $jumlahSelesai   = $selesai->count();
        $rataRata        = $jumlahSelesai ? $totalPendapatan / $jumlahSelesai : 0;

        $rekap = function ($keyFn) use ($selesai) {
            return $selesai->groupBy($keyFn)->map(fn ($g, $nama) => [
                'nama'   => $nama,
                'jumlah' => $g->count(),
                'total'  => (float) $g->sum(fn ($b) => (float) ($b->harga ?? 0)),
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

        return view('admin.laporan', compact(
            'dari', 'sampai', 'selesai',
            'totalPendapatan', 'totalBarang', 'totalJasa', 'jumlahSelesai', 'rataRata',
            'jumlahBatal', 'jumlahBelum',
            'perLayanan', 'perMekanik', 'perMetode'
        ));
    }
}