<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Mechanic;
use App\Models\Service;
use App\Models\InformasiBengkel;
use App\Models\Pengumuman;
use App\Notifications\PembayaranBelumLunas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Status yang masih boleh diedit atau dibatalkan pelanggan.
    private const STATUS_BISA_DIUBAH = ['menunggu', 'pending'];

    // Status yang dianggap "sedang diproses" (untuk hitungan di dashboard).
    private const STATUS_DIPROSES = [
        'proses',
        'diproses',
        'sedang dikerjakan',
        'dikerjakan',
        'disetujui',
    ];

    private function bisaDiubah(Booking $booking): bool
    {
        return in_array(
            strtolower((string) $booking->status),
            self::STATUS_BISA_DIUBAH,
            true
        );
    }

    // Rapikan input jam dan nomor HP sebelum divalidasi.
    private function normalisasi(Request $request): void
    {
        if ($request->filled('jam_booking')) {
            $request->merge([
                'jam_booking' => str_replace(
                    ',',
                    ':',
                    trim($request->jam_booking)
                ),
            ]);
        }

        $request->merge([
            'no_hp' => preg_replace(
                '/[^0-9+]/',
                '',
                (string) $request->no_hp
            ),
        ]);
    }

    // Validasi data booking (dipakai oleh store dan update).
    private function validasiBooking(Request $request): array
    {
        return $request->validate([
            'service_id'        => 'required|exists:services,id',
            'no_hp'             => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'nama_motor'        => 'required|string|max:255',
            'plat_nomor'        => 'nullable|string|max:15',
            'tanggal_booking'   => 'required|date',
            'jam_booking'       => 'required|date_format:H:i',
            'keluhan'           => 'required|string',
            'mechanic_id'       => 'nullable|exists:mechanics,id',
            'metode_pembayaran' => 'nullable|string|max:100',
        ], [
            'no_hp.regex'         => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'service_id.required' => 'Silakan pilih layanan servis.',
            'service_id.exists'   => 'Layanan yang dipilih tidak ditemukan.',
        ]);
    }

    // Susun data booking dari form dan harga layanan di database.
    // Harga selalu diambil dari tabel services, bukan dari input browser.
    private function dataBooking(array $data, Service $service): array
    {
        $hargaBarang = (int) $service->harga_barang;
        $biayaJasa   = (int) $service->biaya_jasa;

        $hasil = [
            'service_id'      => $service->id,
            'nama_pelanggan'  => auth()->user()->name,
            'no_hp'           => $data['no_hp'],
            'nama_motor'      => $data['nama_motor'],
            'jenis_servis'    => $service->nama_servis,
            'tanggal_booking' => $data['tanggal_booking'],
            'jam_booking'     => $data['jam_booking'],
            'keluhan'         => $data['keluhan'],
            'harga_barang'    => $hargaBarang,
            'biaya_jasa'      => $biayaJasa,
            'harga'           => $hargaBarang + $biayaJasa,
        ];

        // Kolom opsional: hanya diisi kalau dikirim dari form.
        // Jadi saat edit, mekanik yang sudah dipilih admin tidak terhapus.
        foreach (['mechanic_id', 'metode_pembayaran'] as $kolom) {
            if (! empty($data[$kolom])) {
                $hasil[$kolom] = $data[$kolom];
            }
        }

        return $hasil;
    }

    // DASHBOARD PELANGGAN.
    public function dashboard()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $bookings = Booking::with(['mechanic', 'service'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $totalBooking = $bookings->count();

        $statusDiproses = $bookings->filter(function ($item) {
            return in_array(
                strtolower($item->status ?? ''),
                self::STATUS_DIPROSES
            );
        })->count();

        $servisSelesai = $bookings->filter(function ($item) {
            return strtolower($item->status ?? '') === 'selesai';
        })->count();

        // Pesanan yang servisnya selesai tapi belum dibayar (untuk banner).
        $tagihanBelumLunas = $bookings->filter(function ($item) {
            return strtolower($item->status ?? '') === 'selesai'
                && ! $item->isLunas();
        })->values();

        $informasiBengkel = InformasiBengkel::first();

        $namaBengkel = $informasiBengkel?->nama_bengkel
            ?? 'Bengkel Royal Motor';

        $jamOperasional = $informasiBengkel
            ? substr($informasiBengkel->jam_buka, 0, 5)
                . ' - '
                . substr($informasiBengkel->jam_tutup, 0, 5)
                . ' WIB'
            : '13.00 - 22.00 WIB';

        $pengumuman = Pengumuman::where('aktif', true)
            ->latest()
            ->get();

        $statusOperasional = 'belum diatur';

        if ($informasiBengkel) {
            $statusPengaturan = strtolower(
                $informasiBengkel->status_operasional ?? 'otomatis'
            );

            if (in_array($statusPengaturan, ['buka', 'tutup', 'libur'])) {
                $statusOperasional = $statusPengaturan;
            } else {
                $hariSekarang = strtolower(now()->locale('id')->dayName);

                $daftarHariBuka = array_map(
                    fn ($hari) => strtolower(trim($hari)),
                    explode(',', $informasiBengkel->hari_operasional ?? '')
                );

                $jamSekarang = now()->format('H:i:s');

                $hariSesuai = in_array($hariSekarang, $daftarHariBuka);

                $dalamJam = $informasiBengkel->jam_buka <= $jamSekarang
                    && $jamSekarang < $informasiBengkel->jam_tutup;

                $statusOperasional = ($hariSesuai && $dalamJam)
                    ? 'buka'
                    : 'tutup';
            }
        }

        return view('customer.dashboard', compact(
            'bookings',
            'totalBooking',
            'statusDiproses',
            'servisSelesai',
            'tagihanBelumLunas',
            'informasiBengkel',
            'namaBengkel',
            'jamOperasional',
            'statusOperasional',
            'pengumuman'
        ));
    }

    // DAFTAR BOOKING PELANGGAN.
    // Jumlah per status dihitung langsung di view riwayat.
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $bookings = Booking::with(['mechanic', 'service'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.booking.index', compact('bookings'));
    }

    // FORM BOOKING PELANGGAN.
    public function create()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $mechanics = Mechanic::whereRaw('LOWER(status) = ?', ['aktif'])
            ->orderBy('nama_mekanik')
            ->get();

        $services = Service::orderBy('nama_servis')->get();

        return view('customer.booking.create', compact('mechanics', 'services'));
    }

    // SIMPAN BOOKING BARU.
    public function store(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $this->normalisasi($request);

        $data = $this->validasiBooking($request);

        // Ambil harga asli dari database.
        $service = Service::findOrFail($data['service_id']);

        Booking::create($this->dataBooking($data, $service) + [
            'user_id'           => auth()->id(),
            'status'            => 'menunggu',
            'payment_status'    => 'belum_lunas',
            'metode_pembayaran' => $data['metode_pembayaran'] ?? 'Tunai / Bayar di Kasir',
        ]);

        return redirect()
            ->route('booking.index')
            ->with(
                'success',
                'Booking berhasil dibuat! Menunggu persetujuan Admin.'
            );
    }

    // DETAIL BOOKING.
    public function show($id)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $booking = Booking::with(['mechanic', 'service'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('customer.booking.show', compact('booking'));
    }

    // FORM EDIT BOOKING.
    public function edit($id)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $booking = Booking::with(['mechanic', 'service'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if (! $this->bisaDiubah($booking)) {
            return redirect()
                ->route('booking.show', $booking->id)
                ->with(
                    'error',
                    'Booking ini sudah diproses sehingga tidak bisa diedit.'
                );
        }

        // Mekanik aktif, ditambah mekanik yang sudah dipilih sebelumnya.
        $mechanics = Mechanic::whereRaw('LOWER(status) = ?', ['aktif'])
            ->when($booking->mechanic_id, function ($query, $mechanicId) {
                $query->orWhere('id', $mechanicId);
            })
            ->orderBy('nama_mekanik')
            ->get();

        // Daftar layanan sama dengan halaman create.
        $services = Service::orderBy('nama_servis')->get();

        return view('customer.booking.edit', compact('booking', 'mechanics', 'services'));
    }

    // UPDATE BOOKING PELANGGAN.
    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($id);

        if (! $this->bisaDiubah($booking)) {
            return redirect()
                ->route('booking.show', $booking->id)
                ->with(
                    'error',
                    'Booking ini sudah diproses sehingga tidak bisa diedit.'
                );
        }

        $this->normalisasi($request);

        $data = $this->validasiBooking($request);

        // Harga selalu mengikuti data terbaru di database.
        $service = Service::findOrFail($data['service_id']);

        $booking->update($this->dataBooking($data, $service));

        return redirect()
            ->route('booking.index')
            ->with('success', 'Data booking berhasil diperbarui!');
    }

    // BATALKAN BOOKING.
    public function cancel($id)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($id);

        if (! $this->bisaDiubah($booking)) {
            return redirect()
                ->route('booking.index')
                ->with(
                    'error',
                    'Booking ini sudah diproses sehingga tidak bisa dibatalkan.'
                );
        }

        $booking->update(['status' => 'dibatalkan']);

        return redirect()
            ->route('booking.index')
            ->with('success', 'Booking berhasil dibatalkan!');
    }

    // NOTIFIKASI PELANGGAN: BUKA SATU NOTIFIKASI.
    // Tandai sudah dibaca, lalu arahkan ke halaman tujuan notifikasi.
    public function bacaNotifikasi($id)
    {
        $notifikasi = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notifikasi->markAsRead();

        return redirect($notifikasi->data['url'] ?? route('booking.index'));
    }

    // NOTIFIKASI PELANGGAN: TANDAI SEMUA SUDAH DIBACA.
    public function bacaSemuaNotifikasi()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back();
    }

    // DASHBOARD ADMIN.
    public function indexAdmin()
    {
        $bookings = Booking::with(['mechanic', 'service'])
            ->latest()
            ->get();

        $mechanics = Mechanic::orderBy('nama_mekanik')->get();

        return view('admin.dashboard', compact('bookings', 'mechanics'));
    }

    // DETAIL PESANAN ADMIN (halaman sendiri, ada foto profil pelanggan).
    public function showAdmin($id)
    {
        $booking = Booking::with(['user', 'mechanic', 'service'])
            ->findOrFail($id);

        return view('admin.pelanggan-pesanan.show', compact('booking'));
    }

    // JADWAL SERVIS ADMIN.
    public function jadwal()
    {
        // Tampilkan: menunggu, disetujui, dan yang sudah selesai tapi belum lunas.
        $bookings = Booking::with(['user', 'mechanic', 'service'])
            ->where(function ($query) {
                $query->whereIn(DB::raw('LOWER(status)'), [
                    'menunggu',
                    'pending',
                    'disetujui',
                ])->orWhere(function ($q) {
                    $q->whereRaw('LOWER(status) = ?', ['selesai'])
                    ->where(function ($p) {
                        $p->whereNull('payment_status')
                            ->orWhere('payment_status', '!=', 'lunas');
                    });
                });
            })
            ->latest()
            ->get();

        $mechanics = Mechanic::orderBy('nama_mekanik')->get();

        return view('admin.jadwal-servis.index', compact('bookings', 'mechanics'));
    }

    // UPDATE BOOKING DARI ADMIN.
    public function updateStatus(Request $request, $id)
    {
        if ($request->filled('jam_booking')) {
            $request->merge([
                'jam_booking' => str_replace(
                    ',',
                    ':',
                    trim($request->jam_booking)
                ),
            ]);
        }

        $ditolak = strtolower((string) $request->status) === 'ditolak';

        $request->validate([
            'status'           => 'required|string',
            'mechanic_id'      => 'nullable|exists:mechanics,id',
            'tanggal_booking'  => 'nullable|date',
            'jam_booking'      => 'nullable|date_format:H:i',
            'alasan_penolakan' => $ditolak
                ? 'required|string|max:500'
                : 'nullable|string|max:500',
        ], [
            'alasan_penolakan.required' =>
                'Alasan penolakan wajib diisi supaya pelanggan tahu kenapa pesanannya ditolak.',
        ]);

        $booking = Booking::with('user')->findOrFail($id);

        // Simpan status lama untuk mengecek apakah baru saja menjadi Selesai.
        $statusLama = strtolower((string) $booking->status);

        $booking->status = $request->status;
        $booking->alasan_penolakan = $ditolak
            ? $request->alasan_penolakan
            : null;

        if ($request->filled('mechanic_id')) {
            $booking->mechanic_id = $request->mechanic_id;
        }

        if ($request->filled('tanggal_booking')) {
            $booking->tanggal_booking = $request->tanggal_booking;
        }

        if ($request->filled('jam_booking')) {
            $booking->jam_booking = $request->jam_booking;
        }

        $booking->save();

        // Servis baru selesai dan belum dibayar: kirim notifikasi otomatis.
        // Pengecekan status lama mencegah notifikasi dobel.
        $baruSelesai = strtolower((string) $request->status) === 'selesai'
            && $statusLama !== 'selesai';

        if ($baruSelesai && ! $booking->isLunas() && $booking->user) {
            $booking->user->notify(new PembayaranBelumLunas($booking));
        }

        $pesan = $ditolak
            ? 'Pesanan ditolak. Alasan sudah disimpan dan bisa dilihat pelanggan.'
            : 'Pesanan berhasil diperbarui!';

        return redirect()->back()->with('success', $pesan);
    }

    // ADMIN: TANDAI SUDAH DIBAYAR.
    public function tandaiLunas(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'nullable|string|max:100',
        ]);

        $booking = Booking::with('user')->findOrFail($id);

        if (strtolower((string) $booking->status) !== 'selesai') {
            return back()->with(
                'error',
                'Pembayaran hanya bisa ditandai lunas setelah servis selesai.'
            );
        }

        if ($booking->isLunas()) {
            return back()->with('success', 'Pesanan ini sudah berstatus lunas.');
        }

        $booking->payment_status = 'lunas';
        $booking->paid_at = now();

        // Opsional: catat metode yang benar-benar dipakai pelanggan.
        if ($request->filled('metode_pembayaran')) {
            $booking->metode_pembayaran = $request->metode_pembayaran;
        }

        $booking->save();

        // Hapus notifikasi "belum lunas" untuk pesanan ini.
        if ($booking->user) {
            $booking->user->notifications
                ->filter(fn ($n) => $n->type === PembayaranBelumLunas::class
                    && ($n->data['booking_id'] ?? null) == $booking->id)
                ->each->delete();
        }

        return back()->with('success', 'Pembayaran ditandai lunas.');
    }
}