@extends('customer.layouts.app')

@section('title', 'Dashboard Pelanggan - Bengkel Royal Motor')

@push('styles')
<style>
.cd-page,
.cd-page * {
    box-sizing: border-box;
}

.cd-page {
    --brand: #e07f2e;
    --brand-dark: #9c5019;
    --brand-border: #f7d8bb;
    --line: #ebe3da;
    --muted: #6b778c;

    width: 100%;
    max-width: 1500px;
    margin: auto;
    padding-bottom: 10px;
    color: #1e293b;
    font-family: inherit;
}

/* HEADER */
.cd-header {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 14px;
    padding: 18px 22px;
    overflow: hidden;
    color: #fff;
    background: linear-gradient(120deg, #d4772c, #e58f3f);
    border-radius: 13px;
    box-shadow: 0 5px 18px rgba(120, 70, 20, .10);
}

.cd-header::after {
    content: "";
    position: absolute;
    right: -35px;
    top: -65px;
    width: 170px;
    height: 170px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 50%;
    box-shadow: 0 0 0 25px rgba(255,255,255,.05);
    pointer-events: none;
}

.cd-header-main {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.cd-header-icon {
    display: flex;
    flex: 0 0 44px;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    background: rgba(255,255,255,.2);
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 11px;
}

.cd-header-icon svg {
    width: 22px;
    height: 22px;
    fill: none;
    stroke: #fff;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.cd-eyebrow {
    display: block;
    margin-bottom: 2px;
    color: rgba(255,255,255,.88);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .13em;
    text-transform: uppercase;
}

.cd-title {
    margin: 0;
    color: #fff;
    font-size: 20px;
    font-weight: 800;
    line-height: 1.3;
}

.cd-subtitle {
    margin: 3px 0 0;
    color: rgba(255,255,255,.92);
    font-size: 12px;
}

.cd-header-info {
    position: relative;
    z-index: 1;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
}

.cd-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    color: #fff;
    background: rgba(255,255,255,.17);
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 99px;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}

.cd-chip svg {
    width: 14px;
    height: 14px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* STATUS BENGKEL */
.cd-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border: 1px solid transparent;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.cd-status::before {
    content: "";
    width: 6px;
    height: 6px;
    background: currentColor;
    border-radius: 50%;
}

.cd-status.open {
    color: #155724;
    background: #d4edda;
    border-color: #c3e6cb;
}

.cd-status.closed {
    color: #721c24;
    background: #f8d7da;
    border-color: #f5c6cb;
}

.cd-status.unknown {
    color: #856404;
    background: #fff3cd;
    border-color: #ffeeba;
}

/* LAYOUT */
.cd-content {
    display: grid;
    grid-template-columns: minmax(0, 1.12fr) minmax(0, .88fr);
    gap: 14px;
    align-items: start;
}

.cd-column {
    display: flex;
    flex-direction: column;
    gap: 14px;
    min-width: 0;
}

/* PANEL */
.cd-panel {
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 11px;
    box-shadow: 0 3px 14px rgba(120,70,20,.04);
}

.cd-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 15px;
    background: linear-gradient(
        90deg,
        rgba(224,127,46,.16),
        rgba(224,127,46,.04)
    );
    border-bottom: 1px solid var(--brand-border);
}

.cd-panel-title {
    color: var(--brand-dark);
    font-size: 13px;
    font-weight: 800;
}

.cd-panel-tag {
    padding: 4px 9px;
    color: var(--brand-dark);
    background: #fff;
    border: 1px solid var(--brand-border);
    border-radius: 99px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.cd-empty {
    padding: 18px 14px;
    color: var(--muted);
    text-align: center;
    font-size: 12px;
    line-height: 1.6;
}

/* PENGUMUMAN */
.cd-announcement {
    padding: 13px 15px;
}

/* Garis pemisah di bawah tanggal */
.cd-ann-date {
    display: block;
    margin-bottom: 8px;
    padding-bottom: 8px;
    color: #94a3b8;
    border-bottom: 1px solid #f1ece6;
    font-size: 10.5px;
    font-weight: 600;
}

/* Garis pemisah di bawah judul (sebelum penjelasan) */
.cd-ann-title {
    margin: 0 0 8px;
    padding-bottom: 8px;
    color: #1e293b;
    border-bottom: 1px solid #f1ece6;
    font-size: 13px;
    font-weight: 800;
}

.cd-ann-text {
    display: -webkit-box;
    margin: 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.6;
    white-space: pre-line;
    overflow-wrap: anywhere;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* BOOKING TERAKHIR */
.cd-booking-wrap {
    padding: 5px 14px 8px;
}

.cd-booking-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.cd-booking-table th {
    padding: 9px 10px;
    color: #94a3b8;
    background: #fcfaf8;
    border-bottom: 1px solid #eee7df;
    font-size: 10px;
    font-weight: 700;
    text-align: left;
    white-space: nowrap;
}

.cd-booking-table td {
    padding: 11px 10px;
    border-bottom: 1px solid #f1ece6;
    vertical-align: middle;
}

.cd-booking-table tbody tr:last-child td {
    border-bottom: none;
}

.cd-booking-table tbody tr:hover {
    background: #fffaf5;
}

.cd-booking-table th:nth-child(1),
.cd-booking-table td:nth-child(1) {
    width: 25%;
}

.cd-booking-table th:nth-child(2),
.cd-booking-table td:nth-child(2) {
    width: 43%;
}

.cd-booking-table th:nth-child(3),
.cd-booking-table td:nth-child(3) {
    width: 32%;
}

.cd-booking-date {
    display: block;
    color: #334155;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.cd-booking-time {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 500;
    white-space: nowrap;
}

.cd-booking-service {
    display: block;
    color: #1e293b;
    font-size: 11.5px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.cd-booking-motor {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
    font-size: 10.5px;
    overflow-wrap: anywhere;
}

.cd-booking-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 9px;
    border: 1px solid transparent;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.cd-booking-status.waiting {
    color: #946200;
    background: #fff7df;
    border-color: #f3e4b7;
}

.cd-booking-status.process {
    color: #176477;
    background: #e9f6f8;
    border-color: #cce8ed;
}

.cd-booking-status.done {
    color: #247044;
    background: #eaf6ed;
    border-color: #d1ead7;
}

.cd-booking-status.cancel {
    color: #a33c43;
    background: #fff0f0;
    border-color: #f2d5d5;
}

/* PANDUAN BOOKING */
.cd-guide-body {
    padding: 13px 15px;
}

.cd-guide-intro {
    margin: 0 0 9px;
    color: #64748b;
    font-size: 11.5px;
    line-height: 1.5;
}

.cd-guide-step {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 10px 0;
}

.cd-guide-step + .cd-guide-step {
    border-top: 1px solid #f1ece6;
}

.cd-step-number {
    display: flex;
    flex: 0 0 26px;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    color: #fff;
    background: var(--brand);
    border-radius: 8px;
    font-size: 10px;
    font-weight: 800;
}

.cd-step-content {
    min-width: 0;
}

.cd-step-content strong {
    display: block;
    margin-bottom: 3px;
    color: #1e293b;
    font-size: 11.8px;
}

.cd-step-content p {
    margin: 0;
    color: #64748b;
    font-size: 11px;
    line-height: 1.5;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .cd-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .cd-header-info {
        justify-content: flex-start;
    }

    .cd-content {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 520px) {
    .cd-header {
        padding: 15px;
    }

    .cd-title {
        font-size: 18px;
    }

    .cd-booking-wrap {
        padding: 4px 8px 7px;
    }

    .cd-booking-table th,
    .cd-booking-table td {
        padding: 9px 6px;
    }

    .cd-booking-status {
        padding: 4px 6px;
        font-size: 9px;
    }
}
</style>
@endpush

@section('content')

@php
    $namaPelanggan = auth()->user()->name ?? 'Pelanggan';

    $info = $informasiBengkel ?? null;

    $namaBengkel = $info?->nama_bengkel ?? 'Bengkel Royal Motor';

    $jamBuka = $info?->jam_buka
        ? substr($info->jam_buka, 0, 5)
        : '13:00';

    $jamTutup = $info?->jam_tutup
        ? substr($info->jam_tutup, 0, 5)
        : '22:00';

    $jamOperasional = $jamBuka . ' - ' . $jamTutup . ' WIB';

    $status = strtolower(trim(
        $statusOperasional ?? $info?->status_operasional ?? 'belum diatur'
    ));

    [$kelasStatus, $teksStatus] = match ($status) {
        'buka' => ['open', 'Sedang Buka'],
        'tutup' => ['closed', 'Sedang Tutup'],
        'libur' => ['closed', 'Sedang Libur'],
        default => ['unknown', 'Belum Diatur'],
    };

    $hariOperasional = trim(
        (string) ($info?->hari_operasional ?? ''),
        ' ,'
    );

    $hariTampil = $hariOperasional ?: 'Senin–Minggu';

    $daftarHari = collect(
        preg_split('/\s*[,;]\s*/u', $hariTampil, -1, PREG_SPLIT_NO_EMPTY)
    );

    if ($daftarHari->count() === 7) {
        $hariTampil = 'Setiap hari';
    }

    $pengumumanList = collect($pengumuman ?? []);
    $pengumumanUtama = $pengumumanList->first();

    $bookings = collect($bookings ?? []);

    $bookingTerakhir = $bookings
        ->sortByDesc(function ($b) {
            $tanggal = $b->tanggal_booking
                ? \Carbon\Carbon::parse($b->tanggal_booking)->format('Y-m-d')
                : '';

            return $tanggal . ' ' . str_replace(',', ':', (string) ($b->jam_booking ?? ''));
        })
        ->take(3)
        ->values();

    $kelasBooking = fn ($status) => match (strtolower(trim((string) $status))) {
        'selesai' => 'done',
        'disetujui',
        'diterima',
        'proses',
        'diproses',
        'sedang dikerjakan',
        'dikerjakan' => 'process',
        'ditolak',
        'dibatalkan',
        'batal' => 'cancel',
        default => 'waiting',
    };
@endphp

<div class="cd-page">

    {{-- HEADER BENGKEL --}}
    <section class="cd-header">

        <div class="cd-header-main">

            <div class="cd-header-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M3 11 12 4l9 7"/>
                    <path d="M5 10v10h14V10"/>
                    <path d="M9 20v-6h6v6"/>
                </svg>
            </div>

            <div>
                <span class="cd-eyebrow">Selamat Datang</span>

                <h1 class="cd-title">
                    {{ $namaPelanggan }}!
                </h1>

                <p class="cd-subtitle">
                    Selamat datang di {{ $namaBengkel }}.
                </p>
            </div>

        </div>

        <div class="cd-header-info">

            <span class="cd-status {{ $kelasStatus }}">
                {{ $teksStatus }}
            </span>

            <span class="cd-chip">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
                {{ $jamOperasional }}
            </span>

            <span class="cd-chip">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                {{ $hariTampil }}
            </span>

        </div>

    </section>


    {{-- KONTEN DASHBOARD --}}
    <div class="cd-content">

        {{-- KOLOM KIRI --}}
        <div class="cd-column">

            {{-- PENGUMUMAN --}}
            <section class="cd-panel">

                <div class="cd-panel-header">

                    <span class="cd-panel-title">
                        Pengumuman Bengkel
                    </span>

                    <span class="cd-panel-tag">
                        {{ $pengumumanUtama ? 'Informasi Terbaru' : 'Informasi Bengkel' }}
                    </span>

                </div>

                @if($pengumumanUtama)

                    <div class="cd-announcement">

                        @if($pengumumanUtama->created_at)
                            <span class="cd-ann-date">
                                {{ $pengumumanUtama->created_at->format('d M Y') }}
                            </span>
                        @endif

                        <h3 class="cd-ann-title">
                            {{ $pengumumanUtama->judul }}
                        </h3>

                        <p class="cd-ann-text">
                            {{ $pengumumanUtama->isi }}
                        </p>

                    </div>

                @else

                    <div class="cd-empty">
                        Belum ada pengumuman dari bengkel.
                    </div>

                @endif

            </section>


            {{-- BOOKING TERAKHIR --}}
            <section class="cd-panel">

                <div class="cd-panel-header">

                    <span class="cd-panel-title">
                        Booking Terakhir
                    </span>

                    <span class="cd-panel-tag">
                        {{ $bookingTerakhir->count() }} Booking
                    </span>

                </div>

                @if($bookingTerakhir->isNotEmpty())

                    <div class="cd-booking-wrap">

                        <table class="cd-booking-table">

                            <thead>
                                <tr>
                                    <th>Jadwal</th>
                                    <th>Pesanan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($bookingTerakhir as $b)

                                    @php
                                        $tanggal = $b->tanggal_booking
                                            ? \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y')
                                            : '-';

                                        $jam = substr(
                                            str_replace(',', ':', (string) ($b->jam_booking ?? '')),
                                            0,
                                            5
                                        );

                                        $layanan = $b->service?->nama_servis
                                            ?? $b->jenis_servis
                                            ?? 'Servis';

                                        $motor = $b->nama_motor ?: '-';
                                    @endphp

                                    <tr>

                                        <td>
                                            <span class="cd-booking-date">
                                                {{ $tanggal }}
                                            </span>

                                            @if($jam)
                                                <span class="cd-booking-time">
                                                    {{ $jam }} WIB
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="cd-booking-service">
                                                {{ $layanan }}
                                            </span>

                                            <span class="cd-booking-motor">
                                                {{ $motor }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="cd-booking-status {{ $kelasBooking($b->status) }}">
                                                {{ ucfirst($b->status ?? 'Menunggu') }}
                                            </span>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="cd-empty">
                        Anda belum memiliki booking servis.
                    </div>

                @endif

            </section>

        </div>


        {{-- KOLOM KANAN --}}
        <div class="cd-column">

            {{-- PANDUAN BOOKING --}}
            <section class="cd-panel">

                <div class="cd-panel-header">

                    <span class="cd-panel-title">
                        Panduan Booking
                    </span>

                    <span class="cd-panel-tag">
                        3 Langkah Mudah
                    </span>

                </div>

                <div class="cd-guide-body">

                    <p class="cd-guide-intro">
                        Ikuti langkah berikut untuk melakukan booking servis motor.
                    </p>

                    <div class="cd-guide-step">

                        <span class="cd-step-number">1</span>

                        <div class="cd-step-content">

                            <strong>Isi data dan pilih layanan</strong>

                            <p>
                                Masukkan data pelanggan dan kendaraan,
                                lalu pilih layanan servis yang dibutuhkan.
                            </p>

                        </div>

                    </div>

                    <div class="cd-guide-step">

                        <span class="cd-step-number">2</span>

                        <div class="cd-step-content">

                            <strong>Tentukan jadwal servis</strong>

                            <p>
                                Pilih tanggal dan jam kedatangan,
                                kemudian kirim pesanan booking.
                            </p>

                        </div>

                    </div>

                    <div class="cd-guide-step">

                        <span class="cd-step-number">3</span>

                        <div class="cd-step-content">

                            <strong>Tunggu konfirmasi admin</strong>

                            <p>
                                Pantau status melalui Riwayat Booking.
                                Datang sesuai jadwal yang disetujui dan
                                lakukan pembayaran langsung di bengkel.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

@endsection