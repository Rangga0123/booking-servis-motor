@extends('admin.layouts.app')

@section('title', 'Jadwal Servis')

@push('styles')
<style>
    .order-page, .order-page * { box-sizing: border-box; }
    .order-page {
        --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
        --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
        --line: #ebe3da;
        width: 100%; min-width: 0; color: #1e293b;
    }

    /* ---------- Panel ---------- */
    .order-page .panel { overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
    .order-page .panel-header { padding: 16px 24px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
    .order-page .panel-header-top { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
    .order-page .panel-title { font-size: 16px; font-weight: 800; }
    .order-page .panel-sub { margin-top: 3px; color: #7b879b; font-size: 12.5px; }

    /* ---------- Tanggal dan jam ---------- */
    .order-page .datetime-badge { display: inline-flex; align-items: center; gap: 9px; padding: 9px 14px; color: var(--brand-dark); background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 9px; white-space: nowrap; }
    .order-page .datetime-badge span, .order-page .datetime-badge strong, .order-page .datetime-badge small { font-size: 12px; font-weight: 700; line-height: 1.4; }
    .order-page .datetime-badge span { text-transform: uppercase; }
    .order-page .datetime-badge #today-clock { font-size: 13px; font-weight: 800; font-variant-numeric: tabular-nums; }
    .order-page .datetime-badge small { font-size: 10px; }
    .order-page .datetime-divider { width: 1px; height: 17px; background: var(--brand-border); }

    /* ---------- Tab alur ---------- */
    .order-page .flow-tabs { display: flex; flex-wrap: wrap; gap: 8px; padding: 14px 24px; border-bottom: 1px solid var(--line); background: #fff; }
    .order-page .flow-tab { display: inline-flex; align-items: center; gap: 8px; min-height: 36px; padding: 5px 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 99px; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s, border-color .15s, color .15s; }
    .order-page .flow-tab:hover { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand-border); }
    .order-page .flow-tab b { min-width: 22px; padding: 0 7px; color: #6b5a4a; background: #f0e8de; border-radius: 99px; font-size: 11px; line-height: 20px; text-align: center; }
    .order-page .flow-tab.is-active { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
    .order-page .flow-tab.is-active b { color: #fff; background: rgba(255,255,255,.25); }
    .order-page .flow-arrow { align-self: center; color: #c9b8a6; font-size: 14px; }

    /* ---------- Kartu ---------- */
    .order-page .schedule-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px; padding: 20px; background: #fdfaf7; }
    .order-page .schedule-card { display: flex; flex-direction: column; min-width: 0; padding: 18px; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 1px 3px rgba(120,70,20,.05); }
    .order-page .schedule-card[hidden] { display: none; }
    .order-page .schedule-card-top { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px solid #f0e8de; }
    .order-page .order-title { font-size: 14px; font-weight: 800; line-height: 1.5; }
    .order-page .order-title span { display: inline-block; margin-top: 2px; color: #7b879b; font-size: 12px; font-weight: 400; }

    .order-page .order-info { margin-bottom: 14px; padding: 8px 12px; background: #fdfaf7; border: 1px solid #f0e8de; border-radius: 9px; }
    .order-page .order-info div { display: flex; justify-content: space-between; gap: 12px; padding: 4px 0; font-size: 12px; }
    .order-page .order-info span { color: #7b879b; flex-shrink: 0; }
    .order-page .order-info strong { font-weight: 600; text-align: right; overflow-wrap: anywhere; }
    .order-page .order-info .info-total strong { color: var(--brand-dark); font-weight: 800; }

    /* ---------- Status ---------- */
    .order-page .status { display: inline-flex; align-items: center; padding: 4px 10px; border: 1px solid transparent; border-radius: 99px; font-size: 11px; font-weight: 700; white-space: nowrap; }
    .order-page .status.waiting { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
    .order-page .status.process { color: #1f4f8a; background: #eaf3fd; border-color: #c6dcf5; }
    .order-page .status.unpaid  { color: #8f2a29; background: #fdeeee; border-color: #f6cccc; }

    /* ---------- Form ---------- */
    .order-page .card-body { display: flex; flex-direction: column; flex: 1; }
    .order-page .form-two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .order-page .field { min-width: 0; margin-bottom: 14px; }
    .order-page .field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 700; }
    .order-page .form-control { display: block; width: 100%; min-width: 0; min-height: 42px; padding: 8px 12px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-family: inherit; font-size: 14px; outline: none; transition: border-color .15s, box-shadow .15s; }
    .order-page .form-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
    .order-page .hint { margin: -8px 0 14px; color: #7b879b; font-size: 11px; line-height: 1.6; }

    /* ---------- Tombol ---------- */
    .order-page .action-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: auto; }
    .order-page .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 9px 14px; border: 1px solid transparent; border-radius: 9px; color: #fff; font-family: inherit; font-size: 13px; font-weight: 700; text-align: center; text-decoration: none; cursor: pointer; transition: filter .15s, transform .15s, background .15s; }
    .order-page .btn:hover { filter: brightness(.93); }
    .order-page .btn:active { transform: scale(.98); }
    .order-page .btn-green { background: #28a745; border-color: #28a745; }
    .order-page .btn-red   { background: #dc3545; border-color: #dc3545; }
    .order-page .btn-blue  { background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
    .order-page .btn-dark  { background: #6b7280; border-color: #6b7280; }
    .order-page .btn-wa    { background: #25a244; border-color: #25a244; }
    .order-page .btn-wa.is-disabled { opacity: .5; pointer-events: none; }
    .order-page .btn-block { width: 100%; }
    .order-page .btn-gap { margin-top: 10px; }

    .order-page .empty-state { grid-column: 1 / -1; padding: 32px 15px; color: #7b879b; text-align: center; font-size: 13px; }

    /* ---------- Modal tolak ---------- */
    #rejectModal { display: none; position: fixed; inset: 0; z-index: 2000; align-items: center; justify-content: center; padding: 18px; background: rgba(15,23,42,.55); }
    #rejectModal.show { display: flex; }
    #rejectModal .reject-box { width: 100%; max-width: 460px; max-height: 92vh; overflow-y: auto; padding: 22px; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.3); }
    #rejectModal .reject-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    #rejectModal .reject-head h3 { margin: 0; font-size: 16px; font-weight: 800; }
    #rejectModal .reject-head button { width: 36px; height: 36px; color: #536682; background: #fff; border: 1px solid var(--line); border-radius: 50%; cursor: pointer; transition: color .15s, background .15s; }
    #rejectModal .reject-head button:hover { color: #dc3545; background: #fdeeee; border-color: #f3c9c6; }
    #rejectModal label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; line-height: 1.5; }
    #rejectModal textarea { display: block; width: 100%; min-height: 110px; margin-bottom: 14px; padding: 10px 12px; color: #243653; background: #fdfaf7; resize: vertical; border: 1px solid #e8dfd5; border-radius: 9px; font-family: inherit; font-size: 14px; outline: none; }
    #rejectModal textarea:focus { background: #fff; border-color: #e07f2e; box-shadow: 0 0 0 4px rgba(224,127,46,.16); }
    #rejectModal .btn { display: flex; width: 100%; min-height: 42px; align-items: center; justify-content: center; color: #fff; background: #dc3545; border: 1px solid #dc3545; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; }

    @media (max-width: 600px) {
        .order-page .schedule-list { grid-template-columns: 1fr; padding: 14px; }
        .order-page .flow-tabs { padding: 12px 14px; }
        .order-page .flow-arrow { display: none; }
    }
</style>
@endpush

@section('content')
@if(session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="notice notice-error">{{ $errors->first() }}</div>
@endif

@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $daftarMetode = ['Tunai / Bayar di Kasir', 'QRIS', 'DANA', 'OVO', 'GoPay', 'ShopeePay', 'Transfer Bank'];

    // Kelompokkan pesanan: menunggu, disetujui, selesai (belum bayar)
    $grupDari = function ($b) {
        $s = strtolower(trim((string) $b->status));
        if (in_array($s, ['menunggu', 'pending'])) return 'menunggu';
        if ($s === 'selesai') return 'selesai';
        return 'disetujui';
    };

    $jumlah = [
        'menunggu'  => $bookings->filter(fn ($b) => $grupDari($b) === 'menunggu')->count(),
        'disetujui' => $bookings->filter(fn ($b) => $grupDari($b) === 'disetujui')->count(),
        'selesai'   => $bookings->filter(fn ($b) => $grupDari($b) === 'selesai')->count(),
    ];

    $tabList = [
        'menunggu'  => 'Menunggu',
        'disetujui' => 'Disetujui',
        'selesai'   => 'Selesai & Belum Bayar',
    ];
@endphp

<div class="order-page">
    <section class="panel">

        {{-- Header --}}
        <div class="panel-header">
            <div class="panel-header-top">
                <div>
                    <div class="panel-title">Pengaturan Jadwal Servis</div>
                    <div class="panel-sub">Alur pesanan: Menunggu → Disetujui → Selesai → Lunas</div>
                </div>

                <div class="datetime-badge">
                    <span id="today-day">{{ now()->timezone('Asia/Jakarta')->translatedFormat('l') }}</span>
                    <strong id="today-date">{{ now()->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</strong>
                    <span class="datetime-divider"></span>
                    <strong id="today-clock">--:--:--</strong>
                    <small>WIB</small>
                </div>
            </div>
        </div>

        {{-- Tab alur --}}
        <div class="flow-tabs" id="flowTabs">
            @foreach($tabList as $kunci => $label)
                <button type="button" class="flow-tab" data-grup="{{ $kunci }}">
                    <span>{{ $label }}</span>
                    <b>{{ $jumlah[$kunci] }}</b>
                </button>
                @if(! $loop->last)<span class="flow-arrow">→</span>@endif
            @endforeach
        </div>

        {{-- Daftar kartu --}}
        <div class="schedule-list">
            @foreach($bookings as $item)
                @php
                    $grup = $grupDari($item);

                    $jamBooking = $item->jam_booking
                        ? substr(str_replace(',', ':', trim($item->jam_booking)), 0, 5)
                        : '';

                    $tanggalForm = $item->tanggal_booking
                        ? \Carbon\Carbon::parse($item->tanggal_booking)->format('Y-m-d')
                        : '';

                    $tanggalTeks = $item->tanggal_booking
                        ? \Carbon\Carbon::parse($item->tanggal_booking)->translatedFormat('d M Y')
                        : '-';

                    $namaPelanggan = $item->nama_pelanggan ?? $item->user?->name ?? 'Pelanggan';

                    // Metode untuk dropdown konfirmasi lunas
                    $metodeSimpan = $item->metode_pembayaran ?: 'Tunai / Bayar di Kasir';
                    if (str_starts_with($metodeSimpan, 'Transfer ')) $metodeSimpan = 'Transfer Bank';

                    // Nomor WhatsApp
                    $wa = preg_replace('/\D+/', '', (string) ($item->no_hp ?? ''));
                    if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
                    elseif (str_starts_with($wa, '8')) $wa = '62' . $wa;

                    $servisNama = $item->service?->nama_servis ?? $item->jenis_servis ?? '-';

                    $pesanWa = 'Halo ' . $namaPelanggan . ', kami dari Bengkel Royal Motor. Servis ' . $servisNama
                        . ' untuk motor ' . ($item->nama_motor ?: '-') . ' sudah selesai dengan total ' . $rp($item->harga)
                        . '. Silakan melakukan pembayaran langsung di bengkel. Terima kasih.';
                @endphp

                <div class="schedule-card" data-grup="{{ $grup }}">

                    <div class="schedule-card-top">
                        <div class="order-title">
                            Pesanan #{{ $item->id }}
                            <br><span>{{ $namaPelanggan }}</span>
                        </div>

                        @if($grup === 'menunggu')
                            <span class="status waiting">● Menunggu</span>
                        @elseif($grup === 'disetujui')
                            <span class="status process">● Disetujui</span>
                        @else
                            <span class="status unpaid">● Belum Bayar</span>
                        @endif
                    </div>

                    <div class="order-info">
                        <div><span>Layanan</span><strong>{{ $servisNama }}</strong></div>
                        <div><span>Motor</span><strong>{{ $item->nama_motor ?: '-' }}</strong></div>
                        <div><span>Keluhan</span><strong>{{ \Illuminate\Support\Str::limit($item->keluhan ?: '-', 60) }}</strong></div>
                        <div class="info-total"><span>Total biaya</span><strong>{{ $rp($item->harga) }}</strong></div>
                        @if($grup === 'selesai')
                            <div><span>Jadwal</span><strong>{{ $tanggalTeks }}{{ $jamBooking ? ', ' . $jamBooking . ' WIB' : '' }}</strong></div>
                            <div><span>Mekanik</span><strong>{{ $item->mechanic?->nama_mekanik ?? 'Belum dipilih' }}</strong></div>
                            <div><span>Rencana bayar</span><strong>{{ $item->metode_pembayaran ?: '-' }}</strong></div>
                        @endif
                    </div>

                    <div class="card-body">

                        {{-- MENUNGGU & DISETUJUI: atur jadwal dan mekanik --}}
                        @if($grup !== 'selesai')
                            <form action="{{ route('admin.booking.update', $item->id) }}" method="POST" class="card-body">
                                @csrf
                                @method('PUT')

                                <div class="form-two">
                                    <div class="field">
                                        <label>Tanggal Servis</label>
                                        <input class="form-control" type="date" name="tanggal_booking" required value="{{ $tanggalForm }}">
                                    </div>

                                    <div class="field">
                                        <label>Jam Servis</label>
                                        <input class="form-control jam-input" type="text" name="jam_booking"
                                               value="{{ $jamBooking }}" placeholder="09:00"
                                               maxlength="5" inputmode="numeric" required>
                                    </div>
                                </div>

                                <div class="field">
                                    <label>Mekanik</label>
                                    <select class="form-control" name="mechanic_id" required>
                                        <option value="">Pilih Mekanik</option>
                                        @foreach($mechanics as $mechanic)
                                            <option value="{{ $mechanic->id }}" {{ $item->mechanic_id == $mechanic->id ? 'selected' : '' }}>
                                                {{ $mechanic->nama_mekanik }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @if($grup === 'menunggu')
                                    <div class="action-row">
                                        <button class="btn btn-green" type="submit" name="status" value="Disetujui">✓ Setujui</button>
                                        <button class="btn btn-red" type="button" onclick="openReject({{ $item->id }})">✕ Tolak</button>
                                    </div>
                                @else
                                    <div class="action-row">
                                        <button class="btn btn-blue" type="submit" name="status" value="Disetujui">Ubah Jadwal</button>
                                        <button class="btn btn-dark" type="submit" name="status" value="Selesai"
                                                formnovalidate
                                                onclick="return confirm('Tandai servis ini selesai? Pelanggan akan otomatis menerima pemberitahuan untuk membayar di bengkel.')">
                                            ✓ Tandai Selesai
                                        </button>
                                    </div>
                                @endif
                            </form>

                        {{-- SELESAI: konfirmasi lunas --}}
                        @else
                            <form action="{{ route('admin.booking.lunas', $item->id) }}" method="POST" class="card-body"
                                  onsubmit="return confirm('Tandai pesanan atas nama {{ e($namaPelanggan) }} sudah dibayar?')">
                                @csrf
                                @method('PUT')

                                <div class="field">
                                    <label>Metode yang dipakai pelanggan</label>
                                    <select class="form-control" name="metode_pembayaran">
                                        @foreach($daftarMetode as $metode)
                                            <option value="{{ $metode }}" {{ $metodeSimpan === $metode ? 'selected' : '' }}>{{ $metode }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="hint">Isi sesuai cara bayar yang benar-benar dipakai. Data ini masuk ke Laporan.</div>

                                <div class="action-row">
                                    <a class="btn btn-wa {{ $wa ? '' : 'is-disabled' }}" target="_blank" rel="noopener"
                                       href="{{ $wa ? 'https://wa.me/' . $wa . '?text=' . rawurlencode($pesanWa) : '#' }}">
                                        Ingatkan via WA
                                    </a>
                                    <button class="btn btn-green" type="submit">✓ Konfirmasi Lunas</button>
                                </div>
                            </form>
                        @endif

                    </div>
                </div>
            @endforeach

            <div class="empty-state" id="emptyState" hidden>Belum ada pesanan di tahap ini.</div>
        </div>
    </section>

    {{-- Modal alasan penolakan --}}
    <div id="rejectModal" onclick="if (event.target === this) closeReject()">
        <div class="reject-box">
            <div class="reject-head">
                <h3>Alasan Penolakan</h3>
                <button type="button" onclick="closeReject()" aria-label="Tutup">✕</button>
            </div>

            <form id="rejectForm" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="status" value="Ditolak">

                <label for="alasan">Kenapa pesanan ini ditolak? (akan dilihat pelanggan)</label>

                <textarea id="alasan" name="alasan_penolakan" rows="4" required
                          placeholder="Contoh: Jadwal pada tanggal tersebut sudah penuh, silakan booking di tanggal lain."></textarea>

                <button type="submit" class="btn">Tolak Pesanan</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    /* ---------- Tanggal dan jam real-time (WIB) ---------- */
    function perbaruiJam() {
        const sekarang = new Date();
        const zona = { timeZone: 'Asia/Jakarta' };

        document.getElementById('today-day').textContent =
            new Intl.DateTimeFormat('id-ID', { ...zona, weekday: 'long' }).format(sekarang);

        document.getElementById('today-date').textContent =
            new Intl.DateTimeFormat('id-ID', { ...zona, day: '2-digit', month: 'short', year: 'numeric' }).format(sekarang);

        document.getElementById('today-clock').textContent =
            new Intl.DateTimeFormat('id-ID', { ...zona, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(sekarang);
    }

    perbaruiJam();
    setInterval(perbaruiJam, 1000);


    /* ---------- Tab alur: tampilkan kartu sesuai tahap ---------- */
    (function () {
        const tabs   = Array.from(document.querySelectorAll('.flow-tab'));
        const kartu  = Array.from(document.querySelectorAll('.schedule-card'));
        const kosong = document.getElementById('emptyState');
        const KEY    = 'jadwalTabAktif';

        function pilih(grup) {
            tabs.forEach(function (t) {
                t.classList.toggle('is-active', t.dataset.grup === grup);
            });

            let terlihat = 0;

            kartu.forEach(function (k) {
                const cocok = k.dataset.grup === grup;
                k.hidden = !cocok;
                if (cocok) terlihat++;
            });

            kosong.hidden = terlihat > 0;

            try { sessionStorage.setItem(KEY, grup); } catch (e) {}
        }

        tabs.forEach(function (t) {
            t.addEventListener('click', function () { pilih(t.dataset.grup); });
        });

        // Tab awal: yang terakhir dibuka, kalau tidak ada pakai tab pertama yang berisi
        let awal = null;
        try { awal = sessionStorage.getItem(KEY); } catch (e) {}

        if (!awal || !tabs.some(function (t) { return t.dataset.grup === awal; })) {
            const berisi = tabs.find(function (t) { return t.querySelector('b').textContent !== '0'; });
            awal = berisi ? berisi.dataset.grup : tabs[0].dataset.grup;
        }

        pilih(awal);
    })();


    /* ---------- Modal alasan penolakan ---------- */
    const alamatTolak = "{{ route('admin.booking.update', ':id') }}";

    function openReject(id) {
        document.getElementById('rejectForm').action = alamatTolak.replace(':id', id);
        document.getElementById('rejectModal').classList.add('show');
        document.body.style.overflow = 'hidden';

        setTimeout(function () {
            document.getElementById('alasan').focus();
        }, 100);
    }

    function closeReject() {
        document.getElementById('rejectModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeReject();
    });


    /* ---------- Format input jam otomatis: 0900 menjadi 09:00 ---------- */
    document.querySelectorAll('.jam-input').forEach(function (input) {

        input.addEventListener('input', function () {
            let nilai = this.value.replace(/[^0-9]/g, '').substring(0, 4);

            if (nilai.length >= 3) {
                nilai = nilai.substring(0, 2) + ':' + nilai.substring(2);
            }

            this.value = nilai;
        });

        input.addEventListener('blur', function () {
            if (!/^\d{2}:\d{2}$/.test(this.value)) return;

            const bagian = this.value.split(':');

            if (Number(bagian[0]) > 23 || Number(bagian[1]) > 59) {
                alert('Jam tidak valid. Gunakan format 24 jam, contoh 09:00 atau 13:45.');
                this.focus();
            }
        });

    });
</script>
@endpush