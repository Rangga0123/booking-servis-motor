<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\InformasiBengkel;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    private const STATUS_BISA_DIUBAH = [
        'menunggu',
        'pending',
    ];

    private const STATUS_DIPROSES = [
        'disetujui',
    ];

    private function bisaDiubah(Booking $booking): bool
    {
        return in_array(
            strtolower(trim((string) $booking->status)),
            self::STATUS_BISA_DIUBAH,
            true
        );
    }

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

        if ($request->filled('no_hp')) {
            $request->merge([
                'no_hp' => preg_replace(
                    '/[^0-9+]/',
                    '',
                    (string) $request->no_hp
                ),
            ]);
        }
    }

    private function validasiBooking(Request $request): array
    {
        return $request->validate([
            'service_id' => 'required|exists:services,id',
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => [
                'required',
                'regex:/^(\+62|62|0)8[0-9]{7,13}$/',
            ],
            'nama_motor' => 'required|string|max:255',
            'tanggal_booking' => 'required|date',
            'jam_booking' => 'required|date_format:H:i',
            'keluhan' => 'required|string',
        ], [
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'no_hp.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'service_id.required' => 'Silakan pilih layanan servis.',
            'service_id.exists' => 'Layanan yang dipilih tidak ditemukan.',
        ]);
    }

    private function dataBooking(array $data, Service $service): array
    {
        $hargaBarang = (int) $service->harga_barang;
        $biayaJasa = (int) $service->biaya_jasa;

        return [
            'service_id' => $service->id,
            'nama_pelanggan' => trim(
                (string) ($data['nama_pelanggan'] ?? '')
            ) ?: auth()->user()->name,
            'no_hp' => $data['no_hp'],
            'nama_motor' => $data['nama_motor'],
            'jenis_servis' => $service->nama_servis,
            'tanggal_booking' => $data['tanggal_booking'],
            'jam_booking' => $data['jam_booking'],
            'keluhan' => $data['keluhan'],
            'harga_barang' => $hargaBarang,
            'biaya_jasa' => $biayaJasa,
            'harga' => $hargaBarang + $biayaJasa,
        ];
    }

    // DASHBOARD PELANGGAN
    public function dashboard()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $bookings = Booking::with('service')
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
                    explode(
                        ',',
                        $informasiBengkel->hari_operasional ?? ''
                    )
                );

                $jamSekarang = now()->format('H:i:s');

                $hariSesuai = in_array(
                    $hariSekarang,
                    $daftarHariBuka
                );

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
            'informasiBengkel',
            'namaBengkel',
            'jamOperasional',
            'statusOperasional',
            'pengumuman'
        ));
    }

    // DAFTAR BOOKING PELANGGAN
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $bookings = Booking::with('service')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.booking.index', compact('bookings'));
    }

    // FORM BOOKING
    public function create()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $services = Service::orderBy('nama_servis')->get();

        return view('customer.booking.create', compact('services'));
    }

    // SIMPAN BOOKING
    public function store(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $this->normalisasi($request);

        $data = $this->validasiBooking($request);

        $service = Service::findOrFail($data['service_id']);

        Booking::create(
            $this->dataBooking($data, $service) + [
                'user_id' => auth()->id(),
                'status' => 'menunggu',
            ]
        );

        return redirect()
            ->route('booking.index')
            ->with(
                'success',
                'Booking berhasil dibuat! Menunggu persetujuan Admin.'
            );
    }

    // DETAIL BOOKING PELANGGAN
    public function show($id)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $booking = Booking::with('service')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('customer.booking.show', compact('booking'));
    }

    // FORM EDIT BOOKING
    public function edit($id)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $booking = Booking::with('service')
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

        $services = Service::orderBy('nama_servis')->get();

        return view('customer.booking.edit', compact(
            'booking',
            'services'
        ));
    }

    // UPDATE BOOKING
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

        $service = Service::findOrFail($data['service_id']);

        $booking->update(
            $this->dataBooking($data, $service)
        );

        return redirect()
            ->route('booking.index')
            ->with('success', 'Data booking berhasil diperbarui!');
    }

    // BATALKAN BOOKING
    public function cancel(Request $request, $id)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Validasi pilihan alasan dan catatan dari form
        $data = $request->validate([
            'pilihan_alasan' => 'required|string|max:100',
            'catatan_alasan' => 'nullable|string|max:300',
        ], [
            'pilihan_alasan.required' => 'Silakan pilih alasan pembatalan.',
            'catatan_alasan.max' => 'Catatan maksimal 300 karakter.',
        ]);

        $pilihan = trim($data['pilihan_alasan']);
        $catatan = trim($data['catatan_alasan'] ?? '');

        // Jika memilih Lainnya, catatan wajib diisi
        if ($pilihan === 'Lainnya' && mb_strlen($catatan) < 5) {
            return redirect()
                ->back()
                ->withErrors([
                    'catatan_alasan' => 'Tuliskan alasan pembatalan minimal 5 karakter.',
                ])
                ->withInput();
        }

        // Gabungkan pilihan dan catatan
        if ($pilihan === 'Lainnya') {
            $alasan = $catatan;
        } else {
            $alasan = $pilihan;

            if ($catatan !== '') {
                $alasan .= ': ' . $catatan;
            }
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

        // Simpan status dan alasan pembatalan
        $booking->status = 'dibatalkan';
        $booking->alasan_pembatalan = $alasan;
        $booking->save();

        return redirect()
            ->route('booking.index')
            ->with('success', 'Booking berhasil dibatalkan!');
    }

    // DASHBOARD ADMIN
    public function indexAdmin()
    {
        $bookings = Booking::with('service')
            ->latest()
            ->get();

        return view('admin.dashboard', compact('bookings'));
    }

    // DETAIL PESANAN ADMIN
    public function showAdmin($id)
    {
        $booking = Booking::with(['user', 'service'])
            ->findOrFail($id);

        return view('admin.pelanggan-pesanan.show', compact('booking'));
    }

    // JADWAL SERVIS ADMIN
    public function jadwal()
    {
        $bookings = Booking::with(['user', 'service'])
            ->whereIn(DB::raw('LOWER(status)'), [
                'menunggu',
                'pending',
                'disetujui',
            ])
            ->latest()
            ->get();

        return view('admin.jadwal-servis.index', compact('bookings'));
    }

    // UPDATE STATUS BOOKING OLEH ADMIN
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

        $ditolak = strtolower(
            trim((string) $request->status)
        ) === 'ditolak';

        $request->validate([
            'status' => 'required|string',
            'tanggal_booking' => 'nullable|date',
            'jam_booking' => 'nullable|date_format:H:i',
            'alasan_penolakan' => $ditolak
                ? 'required|string|max:500'
                : 'nullable|string|max:500',
        ], [
            'alasan_penolakan.required' =>
                'Alasan penolakan wajib diisi supaya pelanggan tahu kenapa pesanannya ditolak.',
        ]);

        $booking = Booking::with('user')->findOrFail($id);

        $booking->status = $request->status;

        $booking->alasan_penolakan = $ditolak
            ? trim($request->alasan_penolakan)
            : null;

        if ($request->filled('tanggal_booking')) {
            $booking->tanggal_booking = $request->tanggal_booking;
        }

        if ($request->filled('jam_booking')) {
            $booking->jam_booking = $request->jam_booking;
        }

        $booking->save();

        $pesan = $ditolak
            ? 'Pesanan ditolak. Alasan sudah disimpan dan bisa dilihat pelanggan.'
            : 'Pesanan berhasil diperbarui!';

        return redirect()
            ->back()
            ->with('success', $pesan);
    }
}