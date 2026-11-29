@extends('layouts.customer')

@section('title', 'Riwayat Booking - Bengkel Royal Motor')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
.rb-page,
.rb-page * { box-sizing: border-box; }

.rb-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    width: 100%; max-width: 1200px; min-width: 0; margin: 0 auto; padding: 0 0 24px;
    color: #1e293b; font-family: inherit;
}

.rb-page button, .rb-page input, .rb-page select, .rb-page textarea,
.rb-modal button, .rb-modal select, .rb-modal textarea { font-family: inherit; }

/* ---------- Pesan ---------- */
.rb-alert { position: relative; padding: 10px 40px 10px 14px; margin-bottom: 12px; border: 1px solid transparent; border-radius: 10px; font-size: 13px; line-height: 1.6; overflow-wrap: anywhere; transition: opacity .2s ease; }
.rb-alert.success { color: #155724; background: #d4edda; border-color: #c3e6cb; }
.rb-alert.error   { color: #721c24; background: #f8d7da; border-color: #f5c6cb; }
.rb-alert ul { margin: 6px 0 0; padding-left: 20px; }
.rb-alert-close { position: absolute; top: 7px; right: 8px; width: 26px; height: 26px; padding: 0; color: inherit; background: transparent; border: 0; border-radius: 6px; font-size: 20px; line-height: 1; opacity: .6; cursor: pointer; }
.rb-alert-close:hover { opacity: 1; background: rgba(0,0,0,.08); }

/* ---------- Ringkasan (satu panel: kartu utama + kotak berwarna gradasi) ---------- */
.rb-sum { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); margin-bottom: 14px; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); animation: rbFadeUp .45s cubic-bezier(.2,.7,.2,1) backwards; }

/* kartu utama: oranye tua -> oranye muda */
.rb-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 10px 16px; text-align: center; color: #fff; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.rb-main small { display: block; color: rgba(255,255,255,.88); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.rb-main strong { display: block; margin-top: 1px; color: #fff; font-size: 26px; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.25); }
.rb-bar { width: 100%; max-width: 120px; height: 4px; margin: 5px auto 0; overflow: hidden; background: rgba(255,255,255,.28); border-radius: 99px; }
.rb-bar i { display: block; height: 100%; background: #fff; border-radius: 99px; transform-origin: left; animation: rbGrow .9s cubic-bezier(.2,.7,.2,1) .25s backwards; }
.rb-main em { margin-top: 3px; color: rgba(255,255,255,.92); font-size: 11px; font-style: normal; font-weight: 600; }

.rb-sgrid { display: grid; grid-template-columns: repeat(var(--n, 3), minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }

/* kotak status: gradasi tua (kiri) -> muda (kanan) */
.rb-cell { position: relative; display: flex; align-items: center; justify-content: center; gap: 9px; min-width: 0; padding: 12px 10px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); transition: filter .2s ease; }
.rb-cell:hover { filter: brightness(1.04); }
.rb-ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.rb-ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.rb-txt { min-width: 0; text-align: center; }
.rb-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.rb-cell strong { display: block; margin-top: 1px; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.28); }
.rb-cell.t-ok   { --g1: #2a8a58; --g2: #40a66f; }
.rb-cell.t-warn { --g1: #c98a2a; --g2: #dda245; }
.rb-cell.t-cyan { --g1: #2587a0; --g2: #3da5ba; }
.rb-cell.t-bad  { --g1: #c2474a; --g2: #d96563; }

/* ---------- Kartu utama ---------- */
.rb-card { min-width: 0; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); animation: rbFadeUp .5s cubic-bezier(.2,.7,.2,1) .06s backwards; }
.rb-card-head { padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.rb-card-title { margin: 0; color: #1e293b; font-size: 16px; font-weight: 800; line-height: 1.4; }
.rb-card-sub { margin: 2px 0 0; color: #7b879b; font-size: 12.5px; line-height: 1.5; }

.rb-btn-new { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 38px; padding: 7px 20px; color: #fff; background: var(--brand); border: 1px solid var(--brand); border-radius: 9px; font-size: 13.5px; font-weight: 800; white-space: nowrap; text-decoration: none; box-shadow: 0 6px 16px rgba(224,127,46,.32); transition: background .15s ease, transform .15s ease; }
.rb-btn-new:hover { color: #fff; background: var(--brand-hover); transform: translateY(-1px); text-decoration: none; }

/* ---------- Filter + cari ---------- */
.rb-toolbar { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.3fr) auto; align-items: end; gap: 10px; padding: 14px 20px; border-bottom: 1px solid #f3ece3; }
.rb-field { min-width: 0; }
.rb-field label { display: block; margin-bottom: 4px; color: #7b879b; font-size: 11px; font-weight: 700; }
.rb-control { display: block; width: 100%; min-width: 0; height: 38px; padding: 0 10px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; outline: none; transition: border-color .15s, box-shadow .15s; }
.rb-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
.rb-tb-actions { display: flex; align-items: center; gap: 10px; }
.rb-reset { height: 38px; padding: 0 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; font-weight: 600; white-space: nowrap; cursor: pointer; transition: background .15s ease; }
.rb-reset:hover { background: var(--brand-soft); border-color: var(--brand-border); color: var(--brand-hover); }

/* pencarian dengan ikon */
.rb-search { position: relative; }
.rb-search .rb-control { padding-right: 44px; }
.rb-search button { position: absolute; top: 4px; right: 4px; display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; padding: 0; background: var(--brand); border: 0; border-radius: 7px; cursor: pointer; transition: background .15s; }
.rb-search button:hover { background: var(--brand-hover); }
.rb-search button svg { width: 15px; height: 15px; stroke: #fff; fill: none; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }

/* ---------- Data kosong ---------- */
.rb-empty { padding: 40px 20px; text-align: center; }
.rb-empty h3 { margin: 0; color: #1e293b; font-size: 16px; font-weight: 800; }
.rb-empty p { max-width: 420px; margin: 8px auto 16px; color: #6c757d; font-size: 13px; line-height: 1.8; }

/* ---------- Tabel ---------- */
.rb-table-wrap { width: 100%; padding: 16px 20px 4px; overflow-x: auto; }
.rb-page table.rb-table { width: 100% !important; margin: 0 !important; border-collapse: collapse; border: 1px solid var(--line); background: #fff; }
.rb-page table.rb-table thead th { padding: 12px; color: #8a4516; background: var(--brand-soft); border: 1px solid var(--brand-border); border-bottom: 2px solid var(--brand-border); font-size: 13px; font-weight: 700; text-align: left; white-space: nowrap; }
.rb-page table.rb-table tbody td { padding: 12px; color: #1e293b; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; white-space: nowrap; }
.rb-page table.rb-table tbody td.rb-wrap { white-space: normal; min-width: 150px; }
.rb-page table.dataTable.no-footer { border-bottom: 1px solid var(--line); }
.rb-page table.rb-table thead th.rb-center,
.rb-page table.rb-table tbody td.rb-center { text-align: center; }

/* kolom yang sedang diurutkan tidak diberi warna abu-abu */
.rb-page table.dataTable.display tbody tr > .sorting_1,
.rb-page table.dataTable.display tbody tr > .sorting_2,
.rb-page table.dataTable.display tbody tr > .sorting_3 { background-color: transparent !important; }
.rb-page table.dataTable.display tbody tr:hover > td,
.rb-page table.dataTable.display tbody tr:hover > .sorting_1,
.rb-page table.dataTable.display tbody tr:hover > .sorting_2,
.rb-page table.dataTable.display tbody tr:hover > .sorting_3 { background-color: #fffaf4 !important; }

.rb-page table.dataTable thead .sorting,
.rb-page table.dataTable thead .sorting_asc,
.rb-page table.dataTable thead .sorting_desc { background-image: none !important; cursor: pointer; }
.rb-page table.dataTable thead .sorting_asc::after  { content: " \25B2"; font-size: 9px; color: var(--brand-dark); }
.rb-page table.dataTable thead .sorting_desc::after { content: " \25BC"; font-size: 9px; color: var(--brand-dark); }

.rb-strong { font-weight: 700; line-height: 1.5; overflow-wrap: anywhere; }
.rb-total { color: #16734a; font-weight: 800; }

/* ---------- Info dan halaman ---------- */
.rb-page .dataTables_wrapper { color: #212529; font-size: 13px; }
.rb-dt-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 20px 16px; }
.rb-page .dataTables_info { float: none !important; padding: 0 !important; color: #475569 !important; font-size: 13px; }
.rb-page .dataTables_paginate { float: none !important; padding: 0 !important; }
.rb-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; margin: 0 0 0 -1px !important; color: #495057 !important; background: #fff !important; background-image: none !important; border: 1px solid #e0d6ca !important; border-radius: 0 !important; box-shadow: none !important; font-weight: 600; }
.rb-page .dataTables_paginate .paginate_button:first-child { border-radius: 8px 0 0 8px !important; }
.rb-page .dataTables_paginate .paginate_button:last-child  { border-radius: 0 8px 8px 0 !important; }
.rb-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.rb-page .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) { color: var(--brand-dark) !important; background: var(--brand-soft) !important; }
.rb-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; cursor: default; }
.rb-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current),
.rb-page .dataTables_paginate .ellipsis { display: none !important; }

/* ---------- Label status ---------- */
.rb-status { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-width: 96px; padding: 3px 10px; border: 1px solid transparent; border-radius: 99px; font-size: 12px; font-weight: 700; line-height: 1.5; white-space: nowrap; }
.rb-status::before { content: ""; flex-shrink: 0; width: 6px; height: 6px; background: currentColor; border-radius: 50%; }
.rb-status.selesai  { color: #155724; background: #d4edda; border-color: #c3e6cb; }
.rb-status.proses   { color: #0c5460; background: #d1ecf1; border-color: #bee5eb; }
.rb-status.ditolak  { color: #721c24; background: #f8d7da; border-color: #f5c6cb; }
.rb-status.menunggu { color: #856404; background: #fff3cd; border-color: #ffeeba; }

/* ---------- Aksi ---------- */
.rb-actions { display: grid; grid-template-columns: repeat(3, 32px); gap: 4px; width: max-content; margin: 0 auto; }
.rb-icon { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; padding: 0; color: #6c757d; background: #fdfaf7; border: 1px solid #ebe3da; border-radius: 8px; text-decoration: none; cursor: pointer; transition: background .15s ease, color .15s ease; }
.rb-icon:hover { color: var(--brand-hover); background: var(--brand-soft); border-color: var(--brand-border); text-decoration: none; }
.rb-icon.is-batal, .rb-icon.is-batal:hover { color: #dc3545; }
.rb-icon svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

.rb-foot { margin-top: 14px; color: #94a3b8; font-size: 11px; text-align: center; }

/* ---------- Konfirmasi batal (dengan alasan) ---------- */
.rb-modal { display: none; position: fixed; inset: 0; z-index: 2000; align-items: center; justify-content: center; padding: 20px; background: rgba(15,23,42,.55); overflow-y: auto; }
.rb-modal.show { display: flex; }
.rb-confirm-box { width: 100%; max-width: 440px; max-height: calc(100vh - 40px); padding: 22px 22px 18px; overflow-y: auto; background: #fff; border-radius: 14px; box-shadow: 0 20px 60px rgba(0,0,0,.25); animation: rbModalIn .22s ease; }
.rb-confirm-box * { box-sizing: border-box; }
.rb-confirm-box h4 { margin: 0 0 6px; color: #1e293b; font-size: 16px; font-weight: 800; }
.rb-confirm-box p { margin: 0 0 14px; color: #6c757d; font-size: 13.5px; line-height: 1.7; }
.rb-confirm-box p strong { color: #212529; }

.rb-reason-field { margin-bottom: 12px; }
.rb-reason-field label { display: block; margin-bottom: 5px; color: #334155; font-size: 12.5px; font-weight: 700; }
.rb-reason-field label span { color: #dc3545; }
.rb-reason-field label em { color: #94a3b8; font-style: normal; font-weight: 500; }
.rb-reason-input { display: block; width: 100%; min-height: 40px; padding: 8px 12px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 14px; outline: none; transition: border-color .15s, box-shadow .15s; }
.rb-reason-input:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
.rb-reason-input.salah { border-color: #dc3545; box-shadow: 0 0 0 4px rgba(220,53,69,.12); }
textarea.rb-reason-input { resize: vertical; min-height: 78px; line-height: 1.6; }
.rb-reason-error { display: none; margin-top: 5px; color: #dc3545; font-size: 12px; }
.rb-reason-error.show { display: block; }
.rb-reason-hint { margin: 2px 0 14px !important; color: #94a3b8 !important; font-size: 12px !important; line-height: 1.5 !important; }

.rb-confirm-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.rb-confirm-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 8px 14px; border-radius: 9px; font-size: 14px; font-weight: 700; cursor: pointer; transition: filter .15s ease; }
.rb-confirm-btn:hover { filter: brightness(.94); }
.rb-confirm-btn-ghost  { color: #495057; background: #fff; border: 1px solid #ced4da; }
.rb-confirm-btn-danger { color: #fff; background: #dc3545; border: 1px solid #dc3545; }

@keyframes rbFadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
@keyframes rbGrow { from { transform: scaleX(0); } to { transform: scaleX(1); } }
@keyframes rbModalIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 900px) {
    .rb-sum { grid-template-columns: 1fr; }
    .rb-main { border-right: 0; border-bottom: 2px solid #fff; }
}
@media (max-width: 860px) {
    .rb-toolbar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .rb-field-search { grid-column: 1 / -1; }
    .rb-tb-actions { grid-column: 1 / -1; }
    .rb-tb-actions .rb-reset,
    .rb-tb-actions .rb-btn-new { flex: 1; }
}
@media (max-width: 600px) {
    .rb-sgrid { grid-template-columns: 1fr 1fr; }
    .rb-cell { gap: 7px; padding: 12px 8px; }
    .rb-cell:last-child:nth-child(odd) { grid-column: 1 / -1; }
    .rb-ico { width: 30px; height: 30px; }
    .rb-ico svg { width: 15px; height: 15px; }
    .rb-cell strong { font-size: 16px; }
}
@media (max-width: 480px) {
    .rb-confirm-box { padding: 20px 16px 16px; }
}
</style>
@endpush

@section('content')
@php
    $bookings = $bookings ?? collect();

    // Format angka jadi rupiah, contoh 150000 -> Rp150.000
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    // Status yang dianggap "sedang diproses"
    $statusProses = ['proses', 'diproses', 'sedang dikerjakan', 'dikerjakan', 'disetujui', 'diterima'];

    // Rincian lengkap (pemesan, No. HP, mekanik, pembayaran, dll) ada di halaman Detail
    $daftar = $bookings->map(function ($booking) use ($rp, $statusProses) {

        // Status dikelompokkan jadi 4: menunggu, proses, selesai, ditolak
        $statusKey = strtolower(trim($booking->status ?? ''));
        if ($statusKey === '') {
            $statusKey = 'menunggu';
        }

        if ($statusKey === 'selesai') {
            $kelas = 'selesai';
        } elseif (in_array($statusKey, ['ditolak', 'dibatalkan', 'batal'])) {
            $kelas = 'ditolak';
        } elseif (in_array($statusKey, $statusProses)) {
            $kelas = 'proses';
        } else {
            $kelas = 'menunggu';
        }

        // Tanggal dan jam (dipisah)
        $tanggalRaw = $booking->tanggal_booking
            ? \Illuminate\Support\Carbon::parse($booking->tanggal_booking)
            : null;

        $jam = $booking->jam_booking ? substr((string) $booking->jam_booking, 0, 5) : '-';

        $total = (float) ($booking->harga ?? 0);

        return [
            'kelas'         => $kelas,
            'statusLabel'   => ucfirst($statusKey),
            'motor'         => $booking->nama_motor ?: '-',
            'tanggal'       => $tanggalRaw ? $tanggalRaw->format('d M Y') : '-',
            'tanggalFilter' => $tanggalRaw ? $tanggalRaw->format('Y-m-d') : '',
            'jamRaw'        => $jam,
            'jam'           => $jam !== '-' ? $jam . ' WIB' : '-',
            'servis'        => $booking->service?->nama_servis ?? $booking->jenis_servis ?? '-',
            'total'         => $total,
            'totalRp'       => $rp($total),
            'bisaUbah'      => in_array($statusKey, ['menunggu', 'pending']),
            'urlShow'       => route('booking.show', $booking->id),
            'urlEdit'       => route('booking.edit', $booking->id),
            'urlBatal'      => route('booking.cancel', $booking->id),
        ];
    })->values();

    // Hitung jumlah per status untuk ringkasan
    $totalBooking = $daftar->count();
    $nMenunggu    = $daftar->where('kelas', 'menunggu')->count();
    $nProses      = $daftar->where('kelas', 'proses')->count();
    $nSelesai     = $daftar->where('kelas', 'selesai')->count();
    $nDitolak     = $daftar->where('kelas', 'ditolak')->count();

    // Persentase booking yang sudah selesai
    $persenSelesai = $totalBooking > 0 ? round($nSelesai / $totalBooking * 100) : 0;

    // Pilihan alasan saat membatalkan booking
    $alasanBatal = [
        'Jadwal berubah / tidak bisa datang',
        'Salah memilih layanan atau jadwal',
        'Ingin membuat booking ulang',
        'Servis dikerjakan di tempat lain',
        'Lainnya',
    ];
@endphp

<div class="rb-page">

    {{-- Pesan dari server --}}
    @if (session('success'))
        <div class="rb-alert success" role="status" data-auto="6000">
            {{ session('success') }}
            <button type="button" class="rb-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="rb-alert error" role="alert">
            {{ session('error') }}
            <button type="button" class="rb-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rb-alert error" role="alert">
            <button type="button" class="rb-alert-close" aria-label="Tutup">&times;</button>
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan jumlah booking --}}
    <section class="rb-sum">

        <div class="rb-main">
            <small>Total Booking</small>
            <strong data-count="{{ $totalBooking }}">{{ $totalBooking }}</strong>
            <div class="rb-bar"><i style="width: {{ $persenSelesai }}%"></i></div>
            <em>{{ $persenSelesai }}% selesai</em>
        </div>

        <div class="rb-sgrid" style="--n: {{ $nDitolak > 0 ? 4 : 3 }}">

            <div class="rb-cell t-warn">
                <div class="rb-ico">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="rb-txt">
                    <small>Menunggu</small>
                    <strong data-count="{{ $nMenunggu }}">{{ $nMenunggu }}</strong>
                </div>
            </div>

            <div class="rb-cell t-cyan">
                <div class="rb-ico">
                    <svg viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
                </div>
                <div class="rb-txt">
                    <small>Diproses</small>
                    <strong data-count="{{ $nProses }}">{{ $nProses }}</strong>
                </div>
            </div>

            <div class="rb-cell t-ok">
                <div class="rb-ico">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="8 12 11 15 16 9"/></svg>
                </div>
                <div class="rb-txt">
                    <small>Selesai</small>
                    <strong data-count="{{ $nSelesai }}">{{ $nSelesai }}</strong>
                </div>
            </div>

            @if ($nDitolak > 0)
                <div class="rb-cell t-bad">
                    <div class="rb-ico">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/></svg>
                    </div>
                    <div class="rb-txt">
                        <small>Ditolak</small>
                        <strong data-count="{{ $nDitolak }}">{{ $nDitolak }}</strong>
                    </div>
                </div>
            @endif

        </div>
    </section>

    {{-- Kartu riwayat --}}
    <section class="rb-card">

        <div class="rb-card-head">
            <h3 class="rb-card-title">Riwayat Booking Saya</h3>
            <p class="rb-card-sub">Pantau status booking kamu. Klik ikon mata untuk melihat rincian lengkap.</p>
        </div>

        @if ($daftar->isEmpty())
            {{-- Belum ada booking --}}
            <div class="rb-empty">
                <h3>Belum Ada Booking</h3>
                <p>
                    Kamu belum memiliki riwayat booking servis.
                    Buat booking baru untuk memilih jadwal servis motor.
                </p>
                <a href="{{ route('booking.create') }}" class="rb-btn-new">+ Booking Sekarang</a>
            </div>
        @else
            {{-- Filter dan pencarian: satu baris --}}
            <div class="rb-toolbar">
                <div class="rb-field">
                    <label for="rbFStatus">Status</label>
                    <select id="rbFStatus" class="rb-control">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="proses">Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak / Dibatalkan</option>
                    </select>
                </div>

                <div class="rb-field">
                    <label for="rbFDari">Dari tanggal</label>
                    <input type="date" id="rbFDari" class="rb-control">
                </div>

                <div class="rb-field">
                    <label for="rbFSampai">Sampai tanggal</label>
                    <input type="date" id="rbFSampai" class="rb-control">
                </div>

                <div class="rb-field rb-field-search">
                    <label for="rbSearch">Cari</label>
                    <div class="rb-search">
                        <input type="search" id="rbSearch" class="rb-control" placeholder="Motor atau layanan" autocomplete="off">
                        <button type="button" id="rbCari" aria-label="Cari">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </button>
                    </div>
                </div>

                <div class="rb-tb-actions">
                    <button type="button" class="rb-reset" id="rbReset">Reset</button>
                    <a href="{{ route('booking.create') }}" class="rb-btn-new">+ Booking Baru</a>
                </div>
            </div>

            {{-- Tabel riwayat --}}
            <div class="rb-table-wrap">
                <table id="tabelRiwayat" class="rb-table display">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kendaraan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Layanan Servis</th>
                            <th>Total Biaya</th>
                            <th class="rb-center">Status</th>
                            <th class="rb-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar as $d)
                            {{-- data-kelas dan data-tanggal dipakai untuk filter --}}
                            <tr data-kelas="{{ $d['kelas'] }}" data-tanggal="{{ $d['tanggalFilter'] }}">
                                <td>{{ $loop->iteration }}</td>

                                <td class="rb-wrap">
                                    <div class="rb-strong">{{ $d['motor'] }}</div>
                                </td>

                                {{-- data-order dipakai DataTables untuk mengurutkan --}}
                                <td data-order="{{ $d['tanggalFilter'] }}">
                                    <span class="rb-strong">{{ $d['tanggal'] }}</span>
                                </td>

                                <td data-order="{{ $d['jamRaw'] }}">{{ $d['jam'] }}</td>

                                <td class="rb-wrap">{{ $d['servis'] }}</td>

                                <td data-order="{{ $d['total'] }}">
                                    <span class="rb-total">{{ $d['totalRp'] }}</span>
                                </td>

                                <td class="rb-center">
                                    <span class="rb-status {{ $d['kelas'] }}">{{ $d['statusLabel'] }}</span>
                                </td>

                                <td class="rb-center">
                                    <div class="rb-actions">
                                        {{-- Detail: selalu ada --}}
                                        <a href="{{ $d['urlShow'] }}" class="rb-icon" title="Detail" aria-label="Lihat detail">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </a>

                                        {{-- Edit dan Batalkan hanya untuk booking yang masih menunggu --}}
                                        @if ($d['bisaUbah'])
                                            <a href="{{ $d['urlEdit'] }}" class="rb-icon is-edit" title="Edit" aria-label="Edit booking">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/>
                                                </svg>
                                            </a>

                                            <button type="button" class="rb-icon is-batal" title="Batalkan" aria-label="Batalkan booking"
                                                    data-batal="{{ $d['urlBatal'] }}"
                                                    data-batal-nama="{{ $d['servis'] }} ({{ $d['tanggal'] }})">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="m15 9-6 6M9 9l6 6"/>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <div class="rb-foot">Bengkel Royal Motor · Riwayat Booking Servis</div>

    @if (!$daftar->isEmpty())
        {{-- Kotak konfirmasi pembatalan: pelanggan wajib memberi alasan --}}
        <div id="rbConfirm" class="rb-modal">
            <div class="rb-confirm-box" role="dialog" aria-modal="true" aria-labelledby="rbConfirmTitle">
                <h4 id="rbConfirmTitle">Batalkan booking ini?</h4>
                <p>Booking <strong id="rbConfirmNama">-</strong> akan dibatalkan dan tidak bisa dikembalikan.</p>

                <form id="rbFormBatal" method="POST" action="#" novalidate>
                    @csrf
                    @method('DELETE')

                    {{-- Isian ini yang dikirim ke server (gabungan pilihan + penjelasan) --}}
                    <input type="hidden" name="alasan_pembatalan" id="rbAlasanGabung">

                    <div class="rb-reason-field">
                        <label for="rbAlasanPilih">Alasan pembatalan <span>*</span></label>
                        <select id="rbAlasanPilih" class="rb-reason-input">
                            <option value="">-- Pilih alasan --</option>
                            @foreach ($alasanBatal as $alasan)
                                <option value="{{ $alasan }}">{{ $alasan }}</option>
                            @endforeach
                        </select>
                        <small class="rb-reason-error" id="rbAlasanPilihError">Pilih alasan pembatalan terlebih dahulu.</small>
                    </div>

                    <div class="rb-reason-field">
                        <label for="rbAlasanCatatan">Penjelasan tambahan <em id="rbCatatanOpsi">(opsional)</em></label>
                        <textarea id="rbAlasanCatatan" class="rb-reason-input" rows="3" maxlength="300"
                                  placeholder="Ceritakan singkat alasan kamu membatalkan booking ini"></textarea>
                        <small class="rb-reason-error" id="rbAlasanCatatanError">Jelaskan alasan kamu pada kolom ini.</small>
                    </div>

                    <p class="rb-reason-hint">Alasan pembatalan akan diteruskan ke admin bengkel.</p>

                    <div class="rb-confirm-actions">
                        <button type="button" class="rb-confirm-btn rb-confirm-btn-ghost" id="rbConfirmTutup">Kembali</button>
                        <button type="submit" class="rb-confirm-btn rb-confirm-btn-danger" id="rbConfirmKirim">Ya, Batalkan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
/* ---------- Pesan: tombol tutup dan hilang otomatis ---------- */
(function () {
    function tutup(el) {
        el.style.opacity = '0';
        setTimeout(function () { el.remove(); }, 200);
    }

    document.querySelectorAll('.rb-alert').forEach(function (el) {
        const tombol = el.querySelector('.rb-alert-close');

        if (tombol) {
            tombol.addEventListener('click', function () { tutup(el); });
        }

        const waktu = parseInt(el.getAttribute('data-auto'), 10);

        if (waktu) {
            setTimeout(function () {
                if (el.isConnected) tutup(el);
            }, waktu);
        }
    });
})();

/* ---------- Angka ringkasan menghitung naik dari 0 ---------- */
(function () {
    document.querySelectorAll('.rb-page [data-count]').forEach(function (el) {
        const target = parseFloat(el.dataset.count) || 0;

        if (target === 0) {
            el.textContent = 0;
            return;
        }

        const durasi = 800;
        const mulai = performance.now();

        function langkah(sekarang) {
            const progres = Math.min(1, (sekarang - mulai) / durasi);

            el.textContent = Math.round(target * (1 - Math.pow(1 - progres, 3)));

            if (progres < 1) requestAnimationFrame(langkah);
        }

        el.textContent = 0;
        requestAnimationFrame(langkah);
    });
})();
</script>

@if (!$daftar->isEmpty())
<script>
/* ---------- Konfirmasi pembatalan: wajib isi alasan ---------- */
(function () {
    const kotak       = document.getElementById('rbConfirm');
    const form        = document.getElementById('rbFormBatal');
    const nama        = document.getElementById('rbConfirmNama');
    const pilih       = document.getElementById('rbAlasanPilih');
    const catatan     = document.getElementById('rbAlasanCatatan');
    const gabung      = document.getElementById('rbAlasanGabung');
    const errPilih    = document.getElementById('rbAlasanPilihError');
    const errCatatan  = document.getElementById('rbAlasanCatatanError');
    const labelOpsi   = document.getElementById('rbCatatanOpsi');
    const tombolKirim = document.getElementById('rbConfirmKirim');

    // Alasan "Lainnya" wajib dijelaskan
    function lainnya() {
        return pilih.value === 'Lainnya';
    }

    function bersihkanError() {
        errPilih.classList.remove('show');
        errCatatan.classList.remove('show');
        pilih.classList.remove('salah');
        catatan.classList.remove('salah');
    }

    // Label "(opsional)" berubah jadi "*" kalau memilih Lainnya
    function aturLabel() {
        labelOpsi.textContent = lainnya() ? '*' : '(opsional)';
        labelOpsi.style.color = lainnya() ? '#dc3545' : '';
    }

    function buka(url, label) {
        nama.textContent = label || 'ini';
        form.action = url;

        // isian dikosongkan setiap kali kotak dibuka
        pilih.value = '';
        catatan.value = '';
        gabung.value = '';
        tombolKirim.disabled = false;
        bersihkanError();
        aturLabel();

        kotak.classList.add('show');
        document.body.style.overflow = 'hidden';
        pilih.focus();
    }

    function tutup() {
        kotak.classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('click', function (event) {
        const tombol = event.target.closest('[data-batal]');

        if (tombol) {
            buka(tombol.getAttribute('data-batal'), tombol.getAttribute('data-batal-nama'));
            return;
        }

        // Klik area gelap di luar kotak = tutup
        if (event.target === kotak) tutup();
    });

    document.getElementById('rbConfirmTutup').addEventListener('click', tutup);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && kotak.classList.contains('show')) tutup();
    });

    pilih.addEventListener('change', function () {
        bersihkanError();
        aturLabel();
    });

    catatan.addEventListener('input', function () {
        catatan.classList.remove('salah');
        errCatatan.classList.remove('show');
    });

    // Cek alasan sebelum dikirim
    form.addEventListener('submit', function (event) {
        bersihkanError();

        const teks = catatan.value.trim();

        if (!pilih.value) {
            event.preventDefault();
            pilih.classList.add('salah');
            errPilih.classList.add('show');
            pilih.focus();
            return;
        }

        if (lainnya() && teks.length < 5) {
            event.preventDefault();
            catatan.classList.add('salah');
            errCatatan.textContent = 'Jelaskan alasan kamu minimal 5 huruf.';
            errCatatan.classList.add('show');
            catatan.focus();
            return;
        }

        // Gabungkan jadi satu isian: "Pilihan: penjelasan"
        gabung.value = lainnya()
            ? teks
            : pilih.value + (teks ? ': ' + teks : '');

        // Cegah klik dua kali
        tombolKirim.disabled = true;
        tombolKirim.textContent = 'Membatalkan...';
    });
})();

/* ---------- Tabel DataTables: cari, urutkan, filter ---------- */
(function () {

    function muatScript(src, callback) {
        const script = document.createElement('script');

        script.src = src;
        script.onload = callback;
        script.onerror = function () {
            console.error('Gagal memuat library:', src);
        };

        document.body.appendChild(script);
    }

    function aturTabel() {
        if (!window.jQuery || !jQuery.fn.DataTable) return;

        const filterStatus = document.getElementById('rbFStatus');
        const filterDari   = document.getElementById('rbFDari');
        const filterSampai = document.getElementById('rbFSampai');
        const kolomCari    = document.getElementById('rbSearch');

        const tabel = jQuery('#tabelRiwayat').DataTable({
            // pencarian memakai kolom cari di baris filter, jadi tidak ada "f" di sini
            dom: "rt<'rb-dt-bottom'<'rb-dt-info'i><'rb-dt-page'p>>",
            pageLength: 5,
            order: [[2, 'desc'], [3, 'desc']],   // jadwal terbaru: tanggal, lalu jam
            autoWidth: false,

            columnDefs: [
                { targets: 0, width: '40px' },
                { targets: -1, orderable: false, searchable: false }
            ],

            language: {
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ booking',
                infoEmpty: 'Belum ada data',
                infoFiltered: '(dari total _MAX_ data)',
                zeroRecords: 'Booking tidak ditemukan',
                paginate: {
                    previous: 'Sebelumnya',
                    next: 'Berikutnya'
                }
            }
        });

        // Filter status dan rentang tanggal (dicek DataTables untuk setiap baris)
        jQuery.fn.dataTable.ext.search.push(function (settings, data, indeksBaris) {
            if (settings.nTable.id !== 'tabelRiwayat') return true;

            const baris = tabel.row(indeksBaris).node();
            if (!baris) return true;

            const r = baris.dataset;

            return (!filterStatus.value || r.kelas === filterStatus.value)
                && (!filterDari.value || (r.tanggal && r.tanggal >= filterDari.value))
                && (!filterSampai.value || (r.tanggal && r.tanggal <= filterSampai.value));
        });

        [filterStatus, filterDari, filterSampai].forEach(function (el) {
            el.addEventListener('change', function () { tabel.draw(); });
        });

        // Kolom cari: mengetik langsung mencari, ikon dan Enter juga bisa
        kolomCari.addEventListener('input', function () {
            tabel.search(this.value).draw();
        });

        kolomCari.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                tabel.search(this.value).draw();
            }
        });

        document.getElementById('rbCari').addEventListener('click', function () {
            tabel.search(kolomCari.value).draw();
            kolomCari.focus();
        });

        // Tombol Reset
        document.getElementById('rbReset').addEventListener('click', function () {
            filterStatus.value = '';
            filterDari.value = '';
            filterSampai.value = '';
            kolomCari.value = '';

            tabel.search('').columns().search('').draw();
        });

        tabel.draw();
    }

    function mulai() {
        muatScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js', aturTabel);
    }

    // Pakai jQuery bawaan layout kalau sudah ada, kalau belum muat dulu
    if (window.jQuery) {
        mulai();
    } else {
        muatScript('https://code.jquery.com/jquery-3.7.1.min.js', mulai);
    }
})();
</script>
@endif
@endpush