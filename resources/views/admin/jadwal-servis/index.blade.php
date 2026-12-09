@extends('admin.layouts.app')

@section('title', 'Jadwal Servis')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<style>
.order-page { --brand: #e07f2e; --brand-hover: #cc6f20; --soft: #fef5ec; --border: #f7d8bb; --line: #ebe3da; --brand-dark: #9c5019; --ring: rgba(224,127,46,.16); color: #1e293b; }
.order-page, .order-page * { box-sizing: border-box; }
.order-page [hidden] { display: none !important; }
.order-page button, .order-page input, .order-page select, .order-page textarea { font-family: inherit; }

/* Panel */
.order-page .panel { overflow: visible; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.order-page .panel-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px 16px; padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.order-page .panel-title { font-size: 16px; font-weight: 800; }
.order-page .empty-state { padding: 44px 15px; color: #7b879b; text-align: center; font-size: 13px; }

/* Tanggal dan jam */
.order-page .datetime-badge { display: inline-flex; align-items: center; gap: 9px; padding: 8px 14px; color: var(--brand-dark); background: var(--soft); border: 1px solid var(--border); border-radius: 9px; white-space: nowrap; }
.order-page .datetime-badge span, .order-page .datetime-badge strong, .order-page .datetime-badge small { font-size: 12px; font-weight: 700; line-height: 1.4; }
.order-page .datetime-badge span { text-transform: uppercase; }
.order-page .datetime-badge #today-clock { font-size: 13px; font-weight: 800; font-variant-numeric: tabular-nums; }
.order-page .datetime-badge small { font-size: 10px; }
.order-page .datetime-divider { width: 1px; height: 17px; background: var(--border); }

/* Ringkasan tahap (tanpa ikon, isi rata tengah seperti menu lain) */
.order-page .panduan { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); margin: 16px 20px 0; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); }
.order-page .panduan-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 14px 16px; color: #fff; text-align: center; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.order-page .panduan-main small { display: block; color: rgba(255,255,255,.88); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.order-page .panduan-main strong { display: block; margin-top: 1px; font-size: 26px; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.25); }
.order-page .panduan-main em { margin-top: 2px; color: rgba(255,255,255,.9); font-size: 11px; font-style: normal; font-weight: 600; }
.order-page .panduan-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }
.order-page .panduan-item { display: flex; align-items: center; justify-content: center; gap: 10px; min-width: 0; padding: 14px 12px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); }
.order-page .p-ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.order-page .p-ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.order-page .p-txt { min-width: 0; text-align: center; }
.order-page .panduan-item small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; line-height: 1.45; text-transform: uppercase; }
.order-page .panduan-item strong { display: block; margin-top: 1px; font-size: 22px; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.28); }
.order-page .panduan-item em { display: block; margin-top: 2px; color: rgba(255,255,255,.9); font-size: 11.5px; font-style: normal; line-height: 1.45; }
.order-page .tone-warn { --g1: #c98a2a; --g2: #dda245; }
.order-page .tone-info { --g1: #3a6fb5; --g2: #548bcd; }
.order-page .tone-red  { --g1: #b8423f; --g2: #d4605d; }

/* Kontrol filter (tinggi 36px, sama seperti halaman mekanik) */
.order-page .kontrol { height: 36px; padding: 0 12px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; font-weight: 600; outline: none; }
.order-page .kontrol:focus { border-color: var(--brand); box-shadow: 0 0 0 4px var(--ring); }
.order-page select.kontrol { min-width: 150px; padding-right: 30px; cursor: pointer; }
.order-page .btn-reset { display: none; align-items: center; padding: 0 16px; color: #b42318; background: #fff; border: 1px solid #f3c9c6; font-weight: 700; cursor: pointer; }
.order-page .btn-reset.show { display: inline-flex; }
.order-page .btn-reset:hover { background: #fdeeee; }

/* Tabel */
.order-page .isi-tabel { padding: 16px 20px; }
.order-page .tabel-scroll { width: 100%; overflow-x: auto; }
.order-page table.order-table { width: 100% !important; min-width: 0; margin: 0 !important; border-collapse: collapse; }
.order-page .order-table th { position: relative; padding: 11px 10px; color: #8a4516; background: var(--soft); border: 1px solid var(--border); font-size: 13px; text-align: left; white-space: nowrap; }
.order-page .order-table td { padding: 10px; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; }
.order-page .order-table tbody tr:hover > td { background: #fffaf4; }
.order-page .tebal { font-weight: 700; }

/* Ikon urut di judul kolom */
.order-page table.dataTable thead th.sorting,
.order-page table.dataTable thead th.sorting_asc,
.order-page table.dataTable thead th.sorting_desc { padding-right: 28px !important; cursor: pointer; }
.order-page table.dataTable thead th.sorting:hover { background: #fbe9d6; }
.order-page table.dataTable thead th.sorting::before, .order-page table.dataTable thead th.sorting::after,
.order-page table.dataTable thead th.sorting_asc::before, .order-page table.dataTable thead th.sorting_asc::after,
.order-page table.dataTable thead th.sorting_desc::before, .order-page table.dataTable thead th.sorting_desc::after { right: 9px !important; color: #dcc3ab !important; font-size: 9px !important; opacity: 1 !important; }
.order-page table.dataTable thead th.sorting_asc::before, .order-page table.dataTable thead th.sorting_desc::after { color: var(--brand) !important; }

/* DataTables: toolbar atas (filter kiri, cari kanan) dan bawah (sama seperti mekanik) */
.order-page .dataTables_wrapper { color: #1e293b; font-size: 14px; }
.order-page .tbl-top, .order-page .tabel-bawah { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.order-page .tbl-top { margin-bottom: 14px; }
.order-page .tabel-bawah { margin-top: 14px; }
.order-page .tbl-filters { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
.order-page .dataTables_filter, .order-page .dataTables_info, .order-page .dataTables_paginate { float: none !important; margin: 0 !important; padding: 0 !important; color: #475569 !important; }
.order-page .dataTables_info { font-size: 13px; }
.order-page .dataTables_filter label { position: relative; display: block; margin: 0; }
.order-page .dataTables_filter label::after { content: ""; position: absolute; top: 3px; right: 3px; width: 30px; height: 30px; background: var(--brand) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") center / 15px no-repeat; border-radius: 7px; pointer-events: none; }
.order-page .dataTables_filter input { display: block; width: 260px; max-width: 100%; height: 36px; margin: 0 !important; padding: 0 42px 0 12px; color: #243653 !important; background: #fdfaf7 !important; border: 1px solid #e8dfd5 !important; border-radius: 9px !important; font-size: 13px; outline: none; }
.order-page .dataTables_filter input:focus { background: #fff !important; border-color: var(--brand) !important; box-shadow: 0 0 0 4px var(--ring); }
.order-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; margin: 0 0 0 -1px !important; color: #495057 !important; background: #fff !important; background-image: none !important; border: 1px solid #e0d6ca !important; border-radius: 0 !important; box-shadow: none !important; font-size: 13px; font-weight: 600; }
.order-page .dataTables_paginate .paginate_button.previous { border-radius: 8px 0 0 8px !important; }
.order-page .dataTables_paginate .paginate_button.next { border-radius: 0 8px 8px 0 !important; }
.order-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.order-page .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) { color: var(--brand-dark) !important; background: var(--soft) !important; }
.order-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; background: #f8f9fa !important; cursor: default; }
.order-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current),
.order-page .dataTables_paginate .ellipsis { display: none !important; }

/* Status */
.order-page .status { display: inline-block; padding: 4px 10px; border: 1px solid; border-radius: 99px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.order-page .status.waiting { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.order-page .status.process { color: #1f4f8a; background: #eaf3fd; border-color: #c6dcf5; }
.order-page .status.unpaid  { color: #8f2a29; background: #fdeeee; border-color: #f6cccc; }

/* Tombol aksi di tabel */
.order-page .aksi { display: inline-flex; align-items: center; gap: 6px; }
.order-page .aksi-teks { display: inline-flex; align-items: center; height: 32px; padding: 0 14px; color: #fff; background: var(--brand); border: 1px solid var(--brand); border-radius: 8px; font-size: 12px; font-weight: 700; white-space: nowrap; cursor: pointer; }
.order-page .aksi-teks:hover { background: var(--brand-hover); }
.order-page .aksi-teks.hijau { background: #28a745; border-color: #28a745; }
.order-page .aksi-teks.hijau:hover { background: #218838; }
.order-page .aksi-btn { display: grid; place-items: center; width: 32px; height: 32px; padding: 0; color: #dc3545; background: #fff; border: 1px solid #e8dfd5; border-radius: 8px; cursor: pointer; }
.order-page .aksi-btn:hover { background: #fdeeee; }
.order-page .aksi-btn svg { width: 15px; height: 15px; }
.order-page .aksi-teks svg { width: 13px; height: 13px; margin-right: 5px; }

/* Tombol umum (di dalam modal) */
.order-page .btn { display: inline-flex; align-items: center; justify-content: center; min-width: 120px; min-height: 38px; padding: 7px 16px; border: 1px solid transparent; border-radius: 9px; color: #fff; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; transition: filter .15s, transform .15s; }
.order-page .btn:hover { filter: brightness(.93); }
.order-page .btn:active { transform: scale(.98); }
.order-page .btn svg { width: 15px; height: 15px; margin-right: 6px; }
.order-page .btn-green { background: #28a745; border-color: #28a745; }
.order-page .btn-red   { background: #dc3545; border-color: #dc3545; }
.order-page .btn-blue  { background: var(--brand); border-color: var(--brand); }
.order-page .btn-dark  { background: #6b7280; border-color: #6b7280; }
.order-page .btn-wa    { background: #25a244; border-color: #25a244; }
.order-page .btn-wa.is-disabled { opacity: .5; pointer-events: none; }
.order-page .action-row { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 10px; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--line); }

/* Modal (melebar dua kolom supaya tidak memanjang ke bawah) */
.order-page .modal { display: none; position: fixed; inset: 0; z-index: 2000; align-items: center; justify-content: center; padding: 18px; background: rgba(15,23,42,.55); }
.order-page .modal.show { display: flex; }
.order-page .modal-box { width: 100%; max-width: 720px; max-height: 92vh; overflow-y: auto; padding: 18px 22px 20px; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.3); animation: popIn .22s ease; }
@keyframes popIn { from { opacity: 0; transform: translateY(14px) scale(.97); } to { opacity: 1; transform: none; } }
.order-page .modal-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 12px; margin-bottom: 14px; border-bottom: 1px solid var(--line); }
.order-page .modal-head h3 { margin: 0; font-size: 16px; font-weight: 800; }
.order-page .modal-judul { display: flex; align-items: center; gap: 12px; }
.order-page .modal-ico { display: grid; place-items: center; flex-shrink: 0; width: 40px; height: 40px; border-radius: 10px; }
.order-page .modal-ico svg { width: 20px; height: 20px; }
.order-page .ico-orange { color: var(--brand-dark); background: var(--soft); border: 1px solid var(--border); }
.order-page .ico-red { color: #dc3545; background: #fdeeee; border: 1px solid #f6cccc; }
.order-page .ico-green { color: #14653a; background: #eaf8ef; border: 1px solid #c5ebd2; }
.order-page .modal-sub { margin: 2px 0 0; color: #7b879b; font-size: 12px; }
.order-page .modal-x { flex-shrink: 0; width: 32px; height: 32px; color: #536682; background: #fff; border: 1px solid var(--line); border-radius: 50%; cursor: pointer; }
.order-page .modal-x:hover { color: #dc3545; background: #fdeeee; border-color: #f3c9c6; }

.order-page .modal-grid { display: grid; grid-template-columns: 1fr 1.1fr; gap: 18px; align-items: start; }
.order-page .kolom-kiri, .order-page .kolom-kanan { min-width: 0; }

/* Alur tahap pesanan (ringkas) */
.order-page .stepper { display: flex; margin: 0 0 14px; padding: 0; list-style: none; }
.order-page .stepper li { position: relative; flex: 1; color: #9aa5b5; font-size: 11px; font-weight: 700; text-align: center; }
.order-page .stepper li::before { content: attr(data-n); position: relative; z-index: 1; display: grid; place-items: center; width: 22px; height: 22px; margin: 0 auto 4px; color: #9aa5b5; background: #f1ece6; border-radius: 50%; font-size: 11px; }
.order-page .stepper li:not(:first-child)::after { content: ""; position: absolute; top: 10px; right: 50%; width: 100%; height: 2px; background: #f1ece6; }
.order-page .stepper li.done, .order-page .stepper li.active { color: #1e293b; }
.order-page .stepper li.done::before { content: "✓"; color: #fff; background: #28a745; }
.order-page .stepper li.done::after, .order-page .stepper li.active::after { background: #28a745; }
.order-page .stepper li.active::before { color: #fff; background: var(--brand); box-shadow: 0 0 0 4px var(--ring); }

/* Ringkasan pesanan */
.order-page .ringkas { padding: 8px 12px; background: #fdfaf7; border: 1px solid #f0e8de; border-left: 4px solid var(--brand); border-radius: 9px; }
.order-page .ringkas div { display: flex; justify-content: space-between; gap: 12px; padding: 3px 0; font-size: 12px; }
.order-page .ringkas span { flex-shrink: 0; color: #7b879b; }
.order-page .ringkas strong { font-weight: 600; text-align: right; overflow-wrap: anywhere; }
.order-page .ringkas .r-total { margin-top: 3px; padding-top: 6px; border-top: 1px dashed var(--border); }
.order-page .ringkas .r-total strong { color: var(--brand-dark); font-weight: 800; }

/* Keluhan */
.order-page .keluhan-box { margin-top: 10px; overflow: hidden; background: #fff; border: 1px solid var(--border); border-radius: 9px; }
.order-page .keluhan-head { display: flex; align-items: center; gap: 7px; padding: 6px 12px; color: var(--brand-dark); background: var(--soft); border-bottom: 1px solid var(--border); font-size: 12px; font-weight: 800; }
.order-page .keluhan-head svg { flex-shrink: 0; width: 14px; height: 14px; }
.order-page .keluhan-isi { max-height: 84px; overflow-y: auto; padding: 8px 12px; color: #243653; font-size: 12.5px; line-height: 1.6; white-space: pre-line; overflow-wrap: anywhere; }
.order-page .keluhan-isi.kosong { color: #9aa5b5; font-style: italic; }
.order-page .keluhan-isi::-webkit-scrollbar { width: 6px; }
.order-page .keluhan-isi::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }

/* Kotak info (satu baris kecil) */
.order-page .info-box { display: flex; gap: 8px; margin-bottom: 12px; padding: 8px 10px; color: var(--brand-dark); background: var(--soft); border: 1px solid var(--border); border-radius: 9px; font-size: 12px; line-height: 1.5; }
.order-page .info-box svg { flex-shrink: 0; width: 16px; height: 16px; margin-top: 1px; }
.order-page .info-box.merah { color: #8f2a29; background: #fdeeee; border-color: #f6cccc; }

/* Form */
.order-page .form-dua { display: grid; grid-template-columns: 1.2fr .8fr; gap: 10px; }
.order-page .field { min-width: 0; margin-bottom: 10px; }
.order-page .field label { display: block; margin-bottom: 4px; font-size: 12px; font-weight: 700; }
.order-page .form-control { display: block; width: 100%; min-width: 0; min-height: 38px; padding: 6px 10px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; outline: none; }
.order-page .form-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--ring); }
.order-page textarea.form-control { min-height: 84px; resize: vertical; }
.order-page .hint { margin: 0; color: #7b879b; font-size: 11px; line-height: 1.6; }

/* Alasan cepat */
.order-page .chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
.order-page .chip { padding: 5px 11px; color: var(--brand-dark); background: var(--soft); border: 1px solid var(--border); border-radius: 99px; font-size: 12px; font-weight: 700; cursor: pointer; }
.order-page .chip:hover { color: #fff; background: var(--brand); border-color: var(--brand); }

@media (max-width: 700px) {
    .order-page .modal-grid { grid-template-columns: 1fr; gap: 14px; }
}
@media (max-width: 760px) {
    .order-page .panduan, .order-page .panduan-grid { grid-template-columns: 1fr; }
    .order-page .panduan-main { border-right: 0; border-bottom: 2px solid #fff; }
}
@media (max-width: 600px) {
    .order-page .dataTables_filter, .order-page .dataTables_filter input { width: 100%; }
    .order-page .tbl-search { width: 100%; }
    .order-page .action-row { display: grid; grid-template-columns: 1fr 1fr; }
    .order-page .btn { min-width: 0; }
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

    // Hitung jumlah pesanan per tahap, contoh: ['menunggu' => 1, 'disetujui' => 0]
    $jumlah = $bookings->countBy($grupDari);

    $labelGrup = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'selesai' => 'Belum Bayar'];

    // Kartu ringkasan: tahap => [warna, ikon, keterangan singkat]
    $kartuTahap = [
        'menunggu'  => ['tone-warn', '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>', 'Setujui atau tolak pesanan'],
        'disetujui' => ['tone-info', '<path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/><polyline points="22 4 12 14 9 11"/>', 'Atur jadwal atau tandai selesai'],
        'selesai'   => ['tone-red',  '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>', 'Ingatkan via WA, lalu konfirmasi lunas'],
    ];
@endphp

<div class="order-page">
    <section class="panel">

        {{-- Header: judul dan jam --}}
        <div class="panel-header">
            <div class="panel-title">Pengaturan Jadwal Servis</div>

            <div class="datetime-badge">
                <span id="today-day">{{ now()->timezone('Asia/Jakarta')->translatedFormat('l') }}</span>
                <strong id="today-date">{{ now()->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</strong>
                <span class="datetime-divider"></span>
                <strong id="today-clock">--:--:--</strong>
                <small>WIB</small>
            </div>
        </div>

        {{-- Ringkasan tahap: nama tahap, jumlah, keterangan --}}
        <div class="panduan">
            <div class="panduan-main">
                <small>Total Pesanan</small>
                <strong>{{ $bookings->count() }}</strong>
                <em>semua pesanan servis</em>
            </div>

            <div class="panduan-grid">
                @foreach($kartuTahap as $kunci => [$warna, $ikon, $keterangan])
                    <div class="panduan-item {{ $warna }}">
                        <div class="p-ico"><svg viewBox="0 0 24 24">{!! $ikon !!}</svg></div>
                        <div class="p-txt">
                            <small>{{ $labelGrup[$kunci] }}</small>
                            <strong>{{ $jumlah[$kunci] ?? 0 }}</strong>
                            <em>{{ $keterangan }}</em>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if($bookings->isEmpty())
            <div class="empty-state">Belum ada pesanan servis.</div>
        @else
            <div class="isi-tabel">

                {{-- Filter: nanti dipindah JavaScript ke sebelah kolom cari (sama seperti halaman Mekanik) --}}
                <div id="jadwalTools" style="display:none">
                    <select id="filterTahap" class="kontrol filter" aria-label="Tahap pesanan">
                        <option value="">Semua Tahap</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="selesai">Selesai / Belum Bayar</option>
                    </select>

                    <input type="date" id="filterTanggal" class="kontrol filter" title="Tanggal servis">

                    <select id="filterMekanik" class="kontrol filter" aria-label="Mekanik">
                        <option value="">Semua Mekanik</option>
                        @foreach($mechanics as $mechanic)
                            <option value="{{ $mechanic->id }}">{{ $mechanic->nama_mekanik }}</option>
                        @endforeach
                    </select>

                    <button type="button" id="resetFilter" class="kontrol btn-reset">Reset Filter</button>
                </div>

                <div class="tabel-scroll">
                    <table id="tabelJadwal" class="order-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pemesan</th>
                                <th>Kendaraan</th>
                                <th>Layanan Servis</th>
                                <th>Mekanik</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $item)
                                @php
                                    $grup = $grupDari($item);

                                    $jamBooking = $item->jam_booking
                                        ? substr(str_replace(',', ':', trim($item->jam_booking)), 0, 5)
                                        : '';

                                    $tgl = $item->tanggal_booking ? \Carbon\Carbon::parse($item->tanggal_booking) : null;

                                    $namaPelanggan = $item->nama_pelanggan ?? $item->user?->name ?? 'Pelanggan';
                                    $servisNama = $item->service?->nama_servis ?? $item->jenis_servis ?? '-';

                                    // Metode untuk dropdown konfirmasi lunas
                                    $metodeSimpan = $item->metode_pembayaran ?: 'Tunai / Bayar di Kasir';
                                    if (str_starts_with($metodeSimpan, 'Transfer ')) $metodeSimpan = 'Transfer Bank';

                                    // Nomor WhatsApp
                                    $wa = preg_replace('/\D+/', '', (string) ($item->no_hp ?? ''));
                                    if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
                                    elseif (str_starts_with($wa, '8')) $wa = '62' . $wa;

                                    $pesanWa = 'Halo ' . $namaPelanggan . ', kami dari Bengkel Royal Motor. Servis ' . $servisNama
                                        . ' untuk motor ' . ($item->nama_motor ?: '-') . ' sudah selesai dengan total ' . $rp($item->harga)
                                        . '. Silakan melakukan pembayaran langsung di bengkel. Terima kasih.';
                                    $waUrl = $wa ? 'https://wa.me/' . $wa . '?text=' . rawurlencode($pesanWa) : '';
                                @endphp

                                {{-- data-* dipakai untuk filter dan untuk mengisi jendela Atur / Bayar --}}
                                <tr data-grup="{{ $grup }}"
                                    data-id="{{ $item->id }}"
                                    data-nama="{{ $namaPelanggan }}"
                                    data-layanan="{{ $servisNama }}"
                                    data-motor="{{ $item->nama_motor ?: '-' }}"
                                    data-keluhan="{{ $item->keluhan ?: '-' }}"
                                    data-total="{{ $rp($item->harga) }}"
                                    data-tanggal="{{ $tgl?->format('Y-m-d') }}"
                                    data-jam="{{ $jamBooking }}"
                                    data-mekanik="{{ $item->mechanic_id }}"
                                    data-metode="{{ $metodeSimpan }}"
                                    data-wa="{{ $waUrl }}">

                                    <td>{{ $loop->iteration }}</td>
                                    <td class="tebal">{{ $namaPelanggan }}</td>
                                    <td>{{ $item->nama_motor ?: '-' }}</td>
                                    <td>{{ $servisNama }}</td>
                                    <td>{{ $item->mechanic?->nama_mekanik ?? 'Belum dipilih' }}</td>
                                    <td data-order="{{ $tgl?->format('Y-m-d') }}">{{ $tgl ? $tgl->translatedFormat('d M Y') : '-' }}</td>
                                    <td>{{ $jamBooking ? $jamBooking . ' WIB' : '-' }}</td>

                                    <td>
                                        <span class="status {{ ['menunggu' => 'waiting', 'disetujui' => 'process', 'selesai' => 'unpaid'][$grup] }}">{{ $labelGrup[$grup] }}</span>
                                    </td>

                                    <td>
                                        <div class="aksi">
                                            @if($grup === 'menunggu')
                                                <button type="button" class="aksi-teks" data-aksi="atur">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polygon points="6 4 20 12 6 20 6 4"/></svg>Proses
                                                </button>
                                                <button type="button" class="aksi-btn" data-aksi="tolak" title="Tolak pesanan">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                                </button>
                                            @elseif($grup === 'disetujui')
                                                <button type="button" class="aksi-teks" data-aksi="atur">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Atur
                                                </button>
                                            @else
                                                <button type="button" class="aksi-teks hijau" data-aksi="lunas">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>Bayar
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>

    {{-- Jendela: proses / atur jadwal (menunggu & disetujui) --}}
    <div id="jadwalModal" class="modal">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-judul">
                    <div class="modal-ico ico-orange">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <h3 id="jJudul">Atur Jadwal Servis</h3>
                        <p class="modal-sub" id="jSub"></p>
                    </div>
                </div>
                <button type="button" class="modal-x" data-tutup aria-label="Tutup">✕</button>
            </div>

            <ol class="stepper" id="jStepper">
                <li data-n="1">Menunggu</li>
                <li data-n="2">Disetujui</li>
                <li data-n="3">Selesai</li>
                <li data-n="4">Lunas</li>
            </ol>

            <form id="jadwalForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-grid">
                    <div class="kolom-kiri">
                        <div class="ringkas" id="jRingkas"></div>
                    </div>

                    <div class="kolom-kanan">
                        <div class="info-box">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span id="jInfo"></span>
                        </div>

                        <div class="form-dua">
                            <div class="field">
                                <label for="jTanggal">Tanggal Servis</label>
                                <input class="form-control" type="date" id="jTanggal" name="tanggal_booking" required>
                            </div>
                            <div class="field">
                                <label for="jJam">Jam (WIB)</label>
                                <input class="form-control jam-input" type="text" id="jJam" name="jam_booking"
                                       placeholder="09:00" maxlength="5" inputmode="numeric" required>
                            </div>
                        </div>

                        <div class="field" style="margin-bottom:0">
                            <label for="jMekanik">Mekanik</label>
                            <select class="form-control" id="jMekanik" name="mechanic_id" required>
                                <option value="">Pilih Mekanik</option>
                                @foreach($mechanics as $mechanic)
                                    <option value="{{ $mechanic->id }}">{{ $mechanic->nama_mekanik }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="action-row">
                    {{-- Tahap Menunggu --}}
                    <button type="button" class="btn btn-red" data-btn="menunggu" id="jTolak">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Tolak
                    </button>
                    <button type="submit" class="btn btn-green" data-btn="menunggu" name="status" value="Disetujui">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Setujui
                    </button>

                    {{-- Tahap Disetujui --}}
                    <button type="submit" class="btn btn-blue" data-btn="disetujui" name="status" value="Disetujui">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7"/><polyline points="21 3 21 9 15 9"/></svg>Ubah Jadwal
                    </button>
                    <button type="submit" class="btn btn-dark" data-btn="disetujui" name="status" value="Selesai" formnovalidate
                            onclick="return confirm('Tandai servis ini selesai? Pelanggan akan otomatis menerima pemberitahuan untuk membayar di bengkel.')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>Tandai Selesai
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Jendela: konfirmasi lunas (selesai) --}}
    <div id="lunasModal" class="modal">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-judul">
                    <div class="modal-ico ico-green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    </div>
                    <div>
                        <h3>Konfirmasi Pembayaran</h3>
                        <p class="modal-sub" id="lSub"></p>
                    </div>
                </div>
                <button type="button" class="modal-x" data-tutup aria-label="Tutup">✕</button>
            </div>

            <form id="lunasForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-grid">
                    <div class="kolom-kiri">
                        <div class="ringkas" id="lRingkas"></div>
                    </div>

                    <div class="kolom-kanan">
                        <div class="field">
                            <label for="lMetode">Metode yang dipakai pelanggan</label>
                            <select class="form-control" id="lMetode" name="metode_pembayaran">
                                @foreach($daftarMetode as $metode)
                                    <option value="{{ $metode }}">{{ $metode }}</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="hint">Isi sesuai cara bayar yang benar-benar dipakai. Data ini masuk ke Laporan.</p>
                    </div>
                </div>

                <div class="action-row">
                    <a id="lWa" class="btn btn-wa" target="_blank" rel="noopener" href="#">Ingatkan via WA</a>
                    <button type="submit" class="btn btn-green">✓ Konfirmasi Lunas</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Jendela: alasan penolakan --}}
    <div id="rejectModal" class="modal">
        <div class="modal-box">
            <div class="modal-head">
                <div class="modal-judul">
                    <div class="modal-ico ico-red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <div>
                        <h3>Tolak Pesanan</h3>
                        <p class="modal-sub" id="tSub"></p>
                    </div>
                </div>
                <button type="button" class="modal-x" data-tutup aria-label="Tutup">✕</button>
            </div>

            <form id="rejectForm" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="status" value="Ditolak">

                <div class="modal-grid">
                    <div class="kolom-kiri">
                        <div class="ringkas" id="tRingkas"></div>
                    </div>

                    <div class="kolom-kanan">
                        <div class="info-box merah">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span>Alasan penolakan akan dilihat langsung oleh pelanggan. Tulis dengan sopan dan jelas.</span>
                        </div>

                        <div class="chips">
                            <button type="button" class="chip" data-alasan="Jadwal pada tanggal tersebut sudah penuh, silakan booking di tanggal lain.">Jadwal penuh</button>
                            <button type="button" class="chip" data-alasan="Mekanik tidak tersedia pada jam tersebut, silakan pilih jam lain.">Mekanik tidak ada</button>
                            <button type="button" class="chip" data-alasan="Sparepart yang dibutuhkan sedang kosong, silakan hubungi bengkel.">Sparepart kosong</button>
                            <button type="button" class="chip" data-alasan="Layanan ini belum bisa kami kerjakan untuk jenis motor tersebut.">Layanan tidak tersedia</button>
                        </div>

                        <div class="field" style="margin-bottom:0">
                            <label for="alasan">Alasan penolakan</label>
                            <textarea class="form-control" id="alasan" name="alasan_penolakan" rows="3" required
                                      placeholder="Pilih alasan cepat di atas, atau tulis sendiri..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="action-row">
                    <button type="button" class="btn btn-dark" data-tutup>Batal</button>
                    <button type="submit" class="btn btn-red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>Tolak Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
$(function () {

    /* ---------- Tanggal dan jam real-time (WIB) ---------- */
    function perbaruiJam() {
        const sekarang = new Date();
        const zona = { timeZone: 'Asia/Jakarta' };

        $('#today-day').text(new Intl.DateTimeFormat('id-ID', { ...zona, weekday: 'long' }).format(sekarang));
        $('#today-date').text(new Intl.DateTimeFormat('id-ID', { ...zona, day: '2-digit', month: 'short', year: 'numeric' }).format(sekarang));
        $('#today-clock').text(new Intl.DateTimeFormat('id-ID', { ...zona, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(sekarang));
    }
    perbaruiJam();
    setInterval(perbaruiJam, 1000);


    /* ---------- Jendela (modal) ---------- */
    function buka(id) { $(id).addClass('show'); $('body').css('overflow', 'hidden'); }
    function tutupSemua() { $('.order-page .modal').removeClass('show'); $('body').css('overflow', ''); }

    $('.order-page .modal').on('click', function (e) {
        if (e.target === this || $(e.target).closest('[data-tutup]').length) tutupSemua();
    });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') tutupSemua(); });

    // 2026-12-10 menjadi 10 Des 2026
    function formatTanggal(t) {
        if (!t) return '-';
        const p = t.split('-');
        return new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })
            .format(new Date(p[0], p[1] - 1, p[2]));
    }

    const ikonKeluhan = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';

    // Ringkasan pesanan di dalam jendela
    function isiRingkas(el, d, denganJadwal) {
        const baris = [
            ['Pesanan', '#' + d.id + ' · ' + d.nama],
            ['Layanan', d.layanan],
            ['Motor', d.motor]
        ];
        if (denganJadwal) baris.push(['Jadwal', formatTanggal(d.tanggal) + (d.jam ? ', ' + d.jam + ' WIB' : '')]);
        baris.push(['Total biaya', d.total]);

        el.empty();
        baris.forEach(function (b) {
            const row = $('<div>').append($('<span>').text(b[0]), $('<strong>').text(b[1]));
            if (b[0] === 'Total biaya') row.addClass('r-total');
            el.append(row);
        });

        // Keluhan ditampilkan di kotak sendiri di bawah ringkasan
        el.next('.keluhan-box').remove();
        const ada = d.keluhan && d.keluhan !== '-';
        const box = $('<div class="keluhan-box">').append(
            $('<div class="keluhan-head">').html(ikonKeluhan + '<span>Keluhan Pelanggan</span>'),
            $('<div class="keluhan-isi">').toggleClass('kosong', !ada).text(ada ? d.keluhan : 'Pelanggan tidak menuliskan keluhan.')
        );
        el.after(box);
    }

    const alamatUpdate = "{{ route('admin.booking.update', ':id') }}";
    const alamatLunas  = "{{ route('admin.booking.lunas', ':id') }}";
    let dataAktif = null;

    function bukaTolak(d) {
        $('#rejectForm').attr('action', alamatUpdate.replace(':id', d.id));
        $('#tSub').text('Pesanan #' + d.id + ' · ' + d.nama);
        isiRingkas($('#tRingkas'), d, true);
        $('#alasan').val('');
        tutupSemua();
        buka('#rejectModal');
        setTimeout(function () { $('#alasan').trigger('focus'); }, 100);
    }

    // Alasan cepat: klik langsung terisi ke kotak teks
    $(document).on('click', '.chip', function () {
        $('#alasan').val(this.dataset.alasan).trigger('focus');
    });

    // Tahap pesanan (stepper)
    function isiStepper(grup) {
        const aktif = { menunggu: 0, disetujui: 1, selesai: 2 }[grup] ?? 0;
        $('#jStepper li').each(function (i) {
            $(this).toggleClass('done', i < aktif).toggleClass('active', i === aktif);
        });
    }

    // Klik tombol di kolom Aksi
    $(document).on('click', '[data-aksi]', function () {
        const d = Object.assign({}, $(this).closest('tr')[0].dataset);
        const aksi = this.dataset.aksi;

        if (aksi === 'tolak') {
            bukaTolak(d);
        }

        if (aksi === 'atur') {
            const menunggu = d.grup === 'menunggu';
            dataAktif = d;
            $('#jadwalForm').attr('action', alamatUpdate.replace(':id', d.id));
            $('#jJudul').text(menunggu ? 'Proses Pesanan' : 'Atur Jadwal Servis');
            $('#jSub').text('Pesanan #' + d.id + ' · ' + d.nama);
            $('#jInfo').text(menunggu
                ? 'Tentukan tanggal, jam, dan mekanik, lalu klik Setujui. Pelanggan bisa melihat jadwalnya di aplikasi.'
                : 'Ubah jadwal bila perlu, atau klik Tandai Selesai jika servis sudah dikerjakan.');
            $('#jTanggal').val(d.tanggal);
            $('#jJam').val(d.jam);
            $('#jMekanik').val(d.mekanik || '');
            $('#jadwalForm [data-btn]').each(function () { this.hidden = this.dataset.btn !== d.grup; });
            isiStepper(d.grup);
            isiRingkas($('#jRingkas'), d, false);
            buka('#jadwalModal');
        }

        if (aksi === 'lunas') {
            $('#lunasForm').attr('action', alamatLunas.replace(':id', d.id)).data('nama', d.nama);
            $('#lSub').text('Pesanan #' + d.id + ' · ' + d.nama);
            $('#lMetode').val(d.metode);
            $('#lWa').attr('href', d.wa || '#').toggleClass('is-disabled', !d.wa);
            isiRingkas($('#lRingkas'), d, true);
            buka('#lunasModal');
        }
    });

    $('#jTolak').on('click', function () { bukaTolak(dataAktif); });

    $('#lunasForm').on('submit', function () {
        return confirm('Tandai pesanan atas nama ' + $(this).data('nama') + ' sudah dibayar?');
    });


    /* ---------- Format input jam otomatis: 0900 menjadi 09:00 ---------- */
    $('.jam-input').on('input', function () {
        let nilai = this.value.replace(/[^0-9]/g, '').substring(0, 4);
        if (nilai.length >= 3) nilai = nilai.substring(0, 2) + ':' + nilai.substring(2);
        this.value = nilai;
    }).on('blur', function () {
        if (!/^\d{2}:\d{2}$/.test(this.value)) return;
        const bagian = this.value.split(':');
        if (Number(bagian[0]) > 23 || Number(bagian[1]) > 59) {
            alert('Jam tidak valid. Gunakan format 24 jam, contoh 09:00 atau 13:45.');
            this.focus();
        }
    });


    /* ---------- Tabel DataTables ---------- */
    if (!$('#tabelJadwal').length) return;

    const tabel = $('#tabelJadwal').DataTable({
        // susunan: filter (kiri) + cari (kanan) di atas, tabel, info + halaman di bawah
        dom: "<'tbl-top'<'tbl-filters'><'tbl-search'f>>rt<'tabel-bawah'ip>",
        pageLength: 5,
        order: [],                     // urutan awal mengikuti data dari server
        autoWidth: false,
        columnDefs: [
            { targets: -1, orderable: false, searchable: false }        // kolom Aksi
        ],
        language: {
            search: '',
            searchPlaceholder: 'Cari pesanan',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ pesanan',
            infoEmpty: 'Belum ada data',
            infoFiltered: '(dari total _MAX_ data)',
            zeroRecords: 'Pesanan tidak ditemukan',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });

    // pindahkan filter dan tombol Reset ke toolbar di atas tabel
    $('.tbl-filters').append($('#jadwalTools').children());
    $('#jadwalTools').remove();

    /* ---------- Filter Tahap, Tanggal, Mekanik ---------- */
    $.fn.dataTable.ext.search.push(function (settings, data, i) {
        if (settings.nTable.id !== 'tabelJadwal') return true;

        const baris   = tabel.row(i).node().dataset;
        const tahap   = $('#filterTahap').val();
        const tanggal = $('#filterTanggal').val();
        const mekanik = $('#filterMekanik').val();

        return (!tahap || baris.grup === tahap)
            && (!tanggal || baris.tanggal === tanggal)
            && (!mekanik || baris.mekanik === mekanik);
    });

    $('.filter').on('change', () => tabel.draw());

    // tombol Reset muncul kalau ada filter atau pencarian aktif
    tabel.on('draw', function () {
        const aktif = $('.filter').toArray().some(el => el.value) || tabel.search();
        $('#resetFilter').toggleClass('show', !!aktif);
    });

    $('#resetFilter').on('click', function () {
        $('.filter').val('');
        tabel.search('').draw();
    });
});
</script>
@endpush