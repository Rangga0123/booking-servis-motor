@extends('admin.layouts.app')

@section('title', 'Pelanggan & Pesanan')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
/* ---------- Dasar halaman ---------- */
.order-page,
.order-page * { box-sizing: border-box; }
.order-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    width: 100%; color: #1e293b; font-family: inherit;
}
.order-page button, .order-page input, .order-page select { font-family: inherit; }

/* ---------- Panel ---------- */
.order-page .panel { overflow: visible; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.order-page .panel-header { padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.order-page .panel-header-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.order-page .panel-title { color: #1e293b; font-size: 16px; font-weight: 800; }
.order-page .header-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.order-page .trash-link { display: inline-flex; align-items: center; gap: 7px; min-height: 36px; padding: 7px 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; font-weight: 700; white-space: nowrap; text-decoration: none; transition: background .15s, border-color .15s; }
.order-page .trash-link:hover { background: var(--brand-soft); border-color: var(--brand-border); }
.order-page .trash-link b { display: grid; place-items: center; min-width: 18px; height: 18px; padding: 0 5px; color: #fff; background: #dc3545; border-radius: 99px; font-size: 10px; font-weight: 700; }
.order-page .filter-reset { min-height: 36px; padding: 7px 16px; color: #b42318; background: #fff; border: 1px solid #f3c9c6; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s; }
.order-page .filter-reset:hover { background: #fdeeee; }

/* ---------- Filter ---------- */
.order-page .filter-section { margin-top: 16px; }
.order-page .filter-area { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; }
.order-page .filter-group { min-width: 0; }
.order-page .filter-group label { display: block; margin-bottom: 6px; color: #1e293b; font-size: 13px; font-weight: 700; }
.order-page .filter-control { width: 100%; min-height: 38px; padding: 7px 10px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; outline: none; transition: border-color .15s, box-shadow .15s; }
.order-page .filter-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }

/* ---------- Tabel ---------- */
.order-page .table-wrapper { width: 100%; padding: 16px 20px; overflow-x: auto; }
.order-page table.order-table { width: 100% !important; margin: 0 !important; border-collapse: collapse; border: 1px solid var(--line); background: #fff; }
.order-page table.order-table thead th { position: relative; padding: 11px 10px; color: #8a4516; background: var(--brand-soft); border: 1px solid var(--brand-border); border-bottom: 1px solid var(--brand-border); font-size: 13px; font-weight: 700; text-align: left; white-space: nowrap; }
.order-page table.order-table tbody td { padding: 10px; color: #1e293b; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; white-space: nowrap; }
.order-page table.order-table tbody td.col-wrap { white-space: normal; }
.order-page table.order-table tbody tr:hover > td { background: #fffaf4 !important; }
.order-page table.dataTable.no-footer { border-bottom: 1px solid var(--line); }
.order-page .ord-strong { color: #1e293b; font-size: 13px; font-weight: 700; line-height: 1.5; overflow-wrap: anywhere; }
.order-page .col-pemesan { min-width: 155px; }
.order-page .col-servis { min-width: 130px; }

/* ikon urut atas-bawah di judul kolom */
.order-page table.dataTable thead th.sorting,
.order-page table.dataTable thead th.sorting_asc,
.order-page table.dataTable thead th.sorting_desc { padding-right: 28px !important; cursor: pointer; }
.order-page table.dataTable thead th.sorting:hover { background: #fbe9d6; }
.order-page table.dataTable thead th.sorting::before, .order-page table.dataTable thead th.sorting::after,
.order-page table.dataTable thead th.sorting_asc::before, .order-page table.dataTable thead th.sorting_asc::after,
.order-page table.dataTable thead th.sorting_desc::before, .order-page table.dataTable thead th.sorting_desc::after { right: 9px !important; color: #dcc3ab !important; font-size: 9px !important; opacity: 1 !important; }
.order-page table.dataTable thead th.sorting_asc::before, .order-page table.dataTable thead th.sorting_desc::after { color: var(--brand) !important; }

/* ---------- DataTables (cari, halaman, atur kolom) ---------- */
.order-page .dataTables_wrapper { position: relative; color: #1e293b; font-size: 14px; }
.order-page .ord-dt-top,
.order-page .ord-dt-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.order-page .ord-dt-top { margin-bottom: 14px; }
.order-page .ord-dt-bottom { margin-top: 14px; }
.order-page .ord-dt-btns { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
.order-page .ord-dt-search { display: flex; align-items: center; justify-content: flex-end; }
.order-page .dataTables_filter { float: none !important; margin: 0 !important; color: #1e293b !important; }
.order-page .dataTables_filter label { position: relative; display: inline-flex; align-items: center; margin: 0; font-size: 13px; font-weight: 600; }
.order-page .dataTables_filter label::after { content: ""; position: absolute; top: 3px; right: 3px; width: 30px; height: 30px; background: var(--brand) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") center / 15px no-repeat; border-radius: 7px; pointer-events: none; }
.order-page .dataTables_filter input { width: 240px; height: 36px; margin-left: 8px !important; padding: 0 42px 0 12px; color: #243653 !important; background: #fdfaf7 !important; border: 1px solid #e8dfd5 !important; border-radius: 9px !important; font-size: 13px; outline: none; }
.order-page .dataTables_filter input:focus { background: #fff !important; border-color: var(--brand) !important; box-shadow: 0 0 0 4px var(--brand-ring); }
.order-page .dataTables_info { float: none !important; padding: 0 !important; color: #475569 !important; font-size: 13px; }
.order-page .dataTables_paginate { float: none !important; padding: 0 !important; }
.order-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; margin: 0 0 0 -1px !important; color: #495057 !important; background: #fff !important; background-image: none !important; border: 1px solid #e0d6ca !important; border-radius: 0 !important; box-shadow: none !important; font-size: 13px; font-weight: 600; }
.order-page .dataTables_paginate .paginate_button:first-child { border-radius: 8px 0 0 8px !important; }
.order-page .dataTables_paginate .paginate_button:last-child { border-radius: 0 8px 8px 0 !important; }
.order-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.order-page .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) { color: var(--brand-dark) !important; background: var(--brand-soft) !important; }
.order-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; background: #f8f9fa !important; cursor: default; }

/* Pagination ringkas: Sebelumnya, halaman aktif, Berikutnya */
.order-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current),
.order-page .dataTables_paginate .ellipsis { display: none !important; }

/* Tombol Atur Kolom */
.order-page .column-manager { position: relative; }
.order-page .column-manager-button { display: inline-flex; align-items: center; margin: 0; min-height: 36px; padding: 7px 16px; color: #fff; background: var(--brand); border: 1px solid var(--brand); border-radius: 9px; box-shadow: 0 5px 14px rgba(224,127,46,.28); font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s; }
.order-page .column-manager-button:hover { background: var(--brand-hover); }
.order-page .column-manager-menu { display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 1000; width: 230px; max-height: 330px; overflow-y: auto; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 10px 26px rgba(120,70,20,.14); }
.order-page .column-manager-menu.show { display: block; }
.order-page .column-manager-title { margin-bottom: 4px; padding: 4px 6px 8px; color: #1e293b; font-size: 12px; font-weight: 700; border-bottom: 1px solid #f0e8de; }
.order-page .column-option { display: flex; align-items: center; gap: 8px; padding: 7px 6px; color: #1e293b; border-radius: 6px; font-size: 13px; cursor: pointer; }
.order-page .column-option:hover { background: var(--brand-soft); }
.order-page .column-option input { width: 15px; height: 15px; accent-color: var(--brand); cursor: pointer; }

/* ---------- Status dan tombol aksi ---------- */
.order-page .status { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 4px 10px; border: 1px solid transparent; border-radius: 99px; font-size: 12px; font-weight: 700; line-height: 1.5; white-space: nowrap; }
.order-page .status::before { content: ""; flex-shrink: 0; width: 6px; height: 6px; background: currentColor; border-radius: 50%; }
.order-page .status.waiting { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.order-page .status.process { color: #1f4f8a; background: #eaf3fd; border-color: #c6dcf5; }
.order-page .status.done { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }
.order-page .status.rejected { color: #8f2a29; background: #fdeeee; border-color: #f6cccc; }

/* Tombol aksi: ikon terpisah dengan jarak */
.order-page .aksi-wrap { display: inline-flex; align-items: center; gap: 4px; }
.order-page .aksi-btn { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; padding: 0; color: #6b7280; background: #fff; border: 1px solid #e8dfd5; border-radius: 8px; cursor: pointer; text-decoration: none; transition: background .15s, border-color .15s; }
.order-page .aksi-btn:hover { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand-border); }
.order-page .aksi-btn svg { width: 16px; height: 16px; }
.order-page .aksi-detail { color: #6b7280; }
.order-page .aksi-hapus, .order-page .aksi-hapus:hover { color: #dc3545; }
.order-page .aksi-hapus:hover { background: #fdeeee; border-color: #f3c9c6; }

.order-page .empty-state { padding: 44px 15px; color: #7b879b; text-align: center; font-size: 13px; }

/* ---------- Modal (detail, foto, hapus) ---------- */
.order-page .modal { display: none; position: fixed; inset: 0; z-index: 2000; align-items: center; justify-content: center; padding: 20px; background: rgba(15,23,42,.55); }
.order-page .modal.show { display: flex; }
.order-page .modal-box { width: 100%; max-width: 720px; max-height: 91vh; overflow-y: auto; overscroll-behavior: contain; background: #fbf7f2; border-radius: 14px; box-shadow: 0 24px 60px rgba(15,23,42,.3); animation: orderModalIn .22s ease; }
@keyframes orderModalIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.order-page .modal-header { position: sticky; top: 0; z-index: 5; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 20px; background: #fff; border-bottom: 1px solid var(--line); }
.order-page .modal-header h3 { margin: 0; color: #1e293b; font-size: 17px; font-weight: 800; }
.order-page .modal-header-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
.order-page .close-modal { width: 34px; height: 34px; color: #536682; background: #fff; border: 1px solid var(--line); border-radius: 50%; font-size: 14px; cursor: pointer; transition: color .15s, background .15s, border-color .15s; }
.order-page .close-modal:hover { color: #dc3545; background: #fdeeee; border-color: #f3c9c6; }
.order-page .modal-content { padding: 16px; }

/* Kartu identitas di dalam detail */
.order-page .dm-hero { margin-bottom: 12px; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; }
.order-page .dm-person { display: flex; align-items: center; gap: 14px; padding: 18px 20px; }
.order-page .dm-avatar { display: block; flex: 0 0 56px; width: 56px; height: 56px; padding: 0; overflow: hidden; background: #fff; border: 2px solid #fff; border-radius: 50%; box-shadow: 0 0 0 1px var(--brand-border); cursor: zoom-in; transition: transform .2s ease, box-shadow .2s ease; }
.order-page .dm-avatar[hidden] { display: none; }
.order-page .dm-avatar:hover { transform: scale(1.05); box-shadow: 0 0 0 2px var(--brand); }
.order-page .dm-avatar img { display: block; width: 100%; height: 100%; object-fit: cover; }
.order-page .dm-person-text { min-width: 0; }
.order-page .dm-name { color: #1e293b; font-size: 18px; font-weight: 800; line-height: 1.3; overflow-wrap: anywhere; }
.order-page .dm-contact { margin-top: 3px; color: #64748b; font-size: 13px; line-height: 1.55; }
.order-page .dm-contact span { display: block; overflow-wrap: anywhere; }
.order-page .dm-facts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); background: #fdfaf7; border-top: 1px solid #f0e8de; }
.order-page .dm-facts > div { min-width: 0; padding: 13px 20px; border-bottom: 1px solid #f0e8de; }
.order-page .dm-facts > div:nth-child(even) { border-left: 1px solid #f0e8de; }
.order-page .dm-facts > div:nth-last-child(-n+2) { border-bottom: 0; }
.order-page .dm-facts small { display: block; margin-bottom: 3px; color: #7b879b; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.order-page .dm-facts strong { display: block; color: #1e293b; font-size: 14px; font-weight: 700; line-height: 1.45; overflow-wrap: anywhere; }

/* Rincian biaya dan keluhan */
.order-page .dm-lower { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 12px; align-items: start; }
.order-page .dm-card { padding: 16px 18px; background: #fff; border: 1px solid var(--line); border-radius: 12px; }
.order-page .dm-card-title { margin-bottom: 4px; padding-bottom: 10px; color: #7b879b; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; border-bottom: 1px solid #f0e8de; }
.order-page .dm-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f5efe8; }
.order-page .dm-row span { color: #64748b; font-size: 13px; }
.order-page .dm-row strong { color: #1e293b; font-size: 13px; font-weight: 700; text-align: right; overflow-wrap: anywhere; }
.order-page .dm-row.is-flat { margin-top: 4px; padding-bottom: 0; border-bottom: 0; }
.order-page .dm-total { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 12px; padding: 13px 15px; background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 10px; }
.order-page .dm-total span { color: #8a4516; font-size: 13px; font-weight: 700; }
.order-page .dm-total strong { color: var(--brand-dark); font-size: 20px; font-weight: 800; letter-spacing: -.01em; text-align: right; }
.order-page .dm-note { padding-top: 10px; color: #475569; font-size: 13px; line-height: 1.8; white-space: pre-line; overflow-wrap: anywhere; }
.order-page .dm-reason { margin-top: 12px; padding: 12px 13px; background: #fdeeee; border: 1px solid #f6cccc; border-radius: 10px; }
.order-page .dm-reason small { display: block; margin-bottom: 4px; color: #8f2a29; font-size: 11px; font-weight: 700; text-transform: uppercase; }
.order-page .dm-reason strong { color: #8f2a29; font-size: 13px; font-weight: 600; line-height: 1.6; }

/* Foto profil diperbesar */
.order-page .photo-modal { z-index: 2300; background: rgba(15,23,42,.72); }
.order-page .photo-box { position: relative; max-width: min(92vw, 460px); margin: 0; text-align: center; animation: orderModalIn .22s ease; }
.order-page .photo-box img { display: block; max-width: 100%; max-height: 78vh; margin: 0 auto; object-fit: contain; background: #fff; border-radius: 14px; box-shadow: 0 24px 60px rgba(0,0,0,.4); }
.order-page .photo-box figcaption { margin-top: 12px; color: #fff; font-size: 14px; font-weight: 700; }
.order-page .photo-close { position: absolute; top: 10px; right: 10px; width: 34px; height: 34px; color: #536682; background: #fff; border: 1px solid var(--line); border-radius: 50%; font-size: 14px; cursor: pointer; box-shadow: 0 3px 10px rgba(0,0,0,.2); transition: color .15s, background .15s; }
.order-page .photo-close:hover { color: #dc3545; background: #fdeeee; }

/* Konfirmasi hapus */
#hapusModal { z-index: 2200; }
.order-page .confirm-box { width: 100%; max-width: 390px; padding: 22px 20px 18px; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.3); }
.order-page .confirm-box h4 { margin: 0 0 8px; color: #1e293b; font-size: 16px; font-weight: 800; }
.order-page .confirm-box p { margin: 0 0 18px; color: #6c757d; font-size: 14px; line-height: 1.7; }
.order-page .confirm-box p strong { color: #1e293b; }
.order-page .confirm-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.order-page .confirm-btn { min-height: 42px; border-radius: 9px; font-size: 14px; font-weight: 700; cursor: pointer; }
.order-page .confirm-ghost { color: #536682; background: #fff; border: 1px solid #e8dfd5; }
.order-page .confirm-ghost:hover { background: var(--brand-soft); }
.order-page .confirm-danger { color: #fff; background: #dc3545; border: 1px solid #dc3545; }
.order-page .confirm-danger:hover { background: #c82333; }
</style>
@endpush

@section('content')
@php
    // Format rupiah, contoh 150000 -> Rp150.000
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    // Siapkan data tiap pesanan supaya tabel di bawah tinggal menampilkan
    $daftar = $bookings->map(function ($item) use ($rp) {
        $status = strtolower(trim($item->status ?? ''));

        $jam = $item->jam_booking
            ? substr(str_replace(',', ':', trim($item->jam_booking)), 0, 5)
            : '';

        $tanggalRaw = $item->tanggal_booking
            ? \Carbon\Carbon::parse($item->tanggal_booking)
            : null;

        $tanggal       = $tanggalRaw ? $tanggalRaw->format('d M Y') : '-';
        $tanggalFilter = $tanggalRaw ? $tanggalRaw->format('Y-m-d') : '';

        // Metode pembayaran (tulisan tunai diseragamkan)
        $metode = $item->metode_pembayaran ?: '-';

        if (in_array(strtolower($metode), ['tunai', 'tunai / bayar di kasir', 'tunai (bayar di kasir)'])) {
            $metode = 'Tunai (bayar di kasir)';
        }

        // Status dikelompokkan jadi 4 warna: waiting, process, done, rejected
        $kelasStatus = match ($status) {
            'selesai' => 'done',
            'ditolak', 'dibatalkan', 'batal' => 'rejected',
            'disetujui', 'diterima', 'proses', 'diproses', 'sedang dikerjakan', 'dikerjakan' => 'process',
            default => 'waiting',
        };

        $d = [
            'id'            => $item->id,
            'kelasStatus'   => $kelasStatus,
            'labelStatus'   => ucfirst($item->status ?? 'Menunggu'),
            'statusRaw'     => $status,
            'pemesan'       => $item->nama_pelanggan ?? $item->user?->name ?? 'Pelanggan',
            'hp'            => $item->no_hp ?: '-',
            'motor'         => $item->nama_motor ?: '-',
            'keluhan'       => $item->keluhan ?: '-',
            'tanggal'       => $tanggal,
            'tanggalFilter' => $tanggalFilter,
            'jam'           => $jam,
            'servis'        => $item->service?->nama_servis ?? $item->jenis_servis ?? '-',
            'mekanik'       => $item->mechanic?->nama_mekanik ?? 'Belum dipilih',
            'barang'        => (float) ($item->harga_barang ?? 0),
            'jasa'          => (float) ($item->biaya_jasa ?? 0),
            'total'         => (float) ($item->harga ?? 0),
            'metode'        => $metode,
        ];

        // Data yang dikirim ke modal Detail lewat atribut data-*
        $d['attrs'] = [
            'id'           => $item->id,
            'customer'     => $d['pemesan'],
            'phone'        => $d['hp'],
            'motor'        => $d['motor'],
            'service'      => $d['servis'],
            'complaint'    => $d['keluhan'],
            'date'         => $tanggal,
            'time'         => $jam,
            'status'       => $d['labelStatus'],
            'status-class' => $d['kelasStatus'],
            'mechanic'     => $d['mekanik'],
            'barang'       => $rp($d['barang']),
            'jasa'         => $rp($d['jasa']),
            'total'        => $rp($d['total']),
            'payment'      => $metode,
            'reason'       => $item->alasan_penolakan ?? '',
            'photo'        => $item->user?->profile_photo_url ?? '',
        ];

        return $d;
    });

    $totalData = $daftar->count();

    // Pilihan untuk dropdown filter diambil dari data yang ada
    $opsiLayanan    = $daftar->pluck('servis')->filter()->unique()->sort()->values();
    $opsiMekanik    = $daftar->pluck('mekanik')->filter()->unique()->sort()->values();
    $opsiPembayaran = $daftar->pluck('metode')->filter()->unique()->sort()->values();
@endphp

@if(session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

<div class="order-page">
    <section class="panel">

        {{-- Header panel --}}
        <div class="panel-header">
            <div class="panel-header-top">
                <div class="panel-title">Daftar Pesanan Servis Masuk</div>

                <div class="header-actions">

                    <a href="{{ route('admin.pesanan.sampah') }}" class="trash-link">
                        Sampah
                        @if($jumlahSampah > 0)<b>{{ $jumlahSampah }}</b>@endif
                    </a>

                    @if(! $daftar->isEmpty())
                        <button type="button" class="filter-reset" id="resetFilter">Reset Filter</button>
                    @endif
                </div>
            </div>

            @if(! $daftar->isEmpty())
                <div class="filter-section">
                    <div class="filter-area">
                        <div class="filter-group">
                            <label for="filterStatus">Status Booking</label>
                            <select id="filterStatus" class="filter-control">
                                <option value="">Semua Status</option>
                                <option value="belum">Belum selesai</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="dibatalkan">Dibatalkan</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="filterTanggal">Tanggal Booking</label>
                            <input type="date" id="filterTanggal" class="filter-control">
                        </div>

                        <div class="filter-group">
                            <label for="filterLayanan">Layanan Servis</label>
                            <select id="filterLayanan" class="filter-control">
                                <option value="">Semua Layanan</option>
                                @foreach($opsiLayanan as $layanan)
                                    <option value="{{ $layanan }}">{{ $layanan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="filterMekanik">Mekanik</label>
                            <select id="filterMekanik" class="filter-control">
                                <option value="">Semua Mekanik</option>
                                @foreach($opsiMekanik as $mekanik)
                                    <option value="{{ $mekanik }}">{{ $mekanik }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="filterPembayaran">Pembayaran</label>
                            <select id="filterPembayaran" class="filter-control">
                                <option value="">Semua Pembayaran</option>
                                @foreach($opsiPembayaran as $pembayaran)
                                    <option value="{{ $pembayaran }}">{{ $pembayaran }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        @if($daftar->isEmpty())
            <div class="empty-state">Belum ada pesanan servis.</div>
        @else
            {{-- Tabel pesanan: satu kolom = satu jenis data --}}
            <div class="table-wrapper">
                <table id="tabelPesanan" class="order-table display">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pemesan</th>
                            <th>No. HP</th>
                            <th>Kendaraan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Layanan Servis</th>
                            <th>Mekanik</th>
                            <th>Total Biaya</th>
                            <th>Pembayaran</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($daftar as $d)
                            {{-- data-* dipakai JavaScript untuk filter --}}
                            <tr data-status="{{ $d['statusRaw'] }}"
                                data-tanggal="{{ $d['tanggalFilter'] }}"
                                data-layanan="{{ $d['servis'] }}"
                                data-mekanik="{{ $d['mekanik'] }}"
                                data-pembayaran="{{ $d['metode'] }}">

                                <td>{{ $loop->iteration }}</td>

                                <td class="col-wrap col-pemesan"><div class="ord-strong">{{ $d['pemesan'] }}</div></td>

                                <td>{{ $d['hp'] }}</td>

                                <td><div class="ord-strong">{{ $d['motor'] }}</div></td>

                                {{-- data-order dipakai DataTables untuk mengurutkan --}}
                                <td data-order="{{ $d['tanggalFilter'] }}">{{ $d['tanggal'] }}</td>

                                <td data-order="{{ $d['jam'] }}">{{ $d['jam'] ? $d['jam'] . ' WIB' : '-' }}</td>

                                <td class="col-wrap col-servis">{{ $d['servis'] }}</td>
                                <td>{{ $d['mekanik'] }}</td>

                                <td data-order="{{ $d['total'] }}">
                                    <div class="ord-strong"
                                         title="Barang {{ $rp($d['barang']) }} + Jasa {{ $rp($d['jasa']) }}">{{ $rp($d['total']) }}</div>
                                </td>

                                <td>{{ $d['metode'] }}</td>
                                <td class="col-wrap">{{ $d['keluhan'] }}</td>

                                <td>
                                    <span class="status {{ $d['kelasStatus'] }}">{{ $d['labelStatus'] }}</span>
                                </td>

                                <td style="text-align:center">
                                    <div class="aksi-wrap">
                                        {{-- DETAIL --}}
                                        <button type="button" class="aksi-btn aksi-detail" onclick="openDetail(this)" title="Detail"
                                                @foreach($d['attrs'] as $k => $v)
                                                    data-{{ $k }}="{{ $v }}"
                                                @endforeach>
                                            <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/></svg>
                                        </button>

                                        {{-- HAPUS (pindah ke sampah) --}}
                                        <button type="button" class="aksi-btn aksi-hapus" title="Hapus"
                                                data-hapus-id="{{ $d['id'] }}"
                                                data-hapus-nama="{{ $d['pemesan'] }}">
                                            <svg viewBox="0 0 16 16" fill="currentColor"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/><path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- Modal detail pesanan --}}
    <div id="detailModal" class="modal" onclick="if (event.target === this) closeDetail()">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Detail Pesanan</h3>

                <div class="modal-header-right">
                    <span id="detailHeaderStatus" class="status waiting">-</span>
                    <button type="button" class="close-modal" onclick="closeDetail()" aria-label="Tutup">✕</button>
                </div>
            </div>

            <div class="modal-content">

                {{-- Pemesan, jadwal, layanan, kendaraan, mekanik --}}
                <section class="dm-hero">
                    <div class="dm-person">
                        <button type="button" class="dm-avatar" id="detailAvatar" hidden
                                aria-label="Lihat foto profil" onclick="bukaFoto()">
                            <img id="detailPhoto" alt="Foto profil">
                        </button>

                        <div class="dm-person-text">
                            <div class="dm-name" id="detailCustomer">-</div>

                            <div class="dm-contact">
                                <span id="detailPhone">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="dm-facts">
                        <div><small>Jadwal</small><strong id="detailDate">-</strong></div>
                        <div><small>Layanan</small><strong id="detailService">-</strong></div>
                        <div><small>Kendaraan</small><strong id="detailVehicle">-</strong></div>
                        <div><small>Mekanik</small><strong id="detailMechanic">-</strong></div>
                    </div>
                </section>

                <div class="dm-lower">

                    {{-- Rincian biaya --}}
                    <section class="dm-card">
                        <div class="dm-card-title">Rincian Biaya</div>

                        <div class="dm-row">
                            <span>Harga Barang / Sparepart</span>
                            <strong id="detailBarang">Rp0</strong>
                        </div>

                        <div class="dm-row">
                            <span>Biaya Jasa Servis</span>
                            <strong id="detailJasa">Rp0</strong>
                        </div>

                        <div class="dm-total">
                            <span>Total Biaya</span>
                            <strong id="detailTotal">Rp0</strong>
                        </div>

                        <div class="dm-row is-flat">
                            <span>Metode Pembayaran</span>
                            <strong id="detailPayment">-</strong>
                        </div>
                    </section>

                    {{-- Keluhan --}}
                    <section class="dm-card">
                        <div class="dm-card-title">Keluhan Pelanggan</div>

                        <div class="dm-note" id="detailComplaint">-</div>

                        <div class="dm-reason" id="reasonBox" style="display:none">
                            <small>Alasan Penolakan</small>
                            <strong id="detailReason">-</strong>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>

    {{-- Foto profil diperbesar --}}
    <div id="photoModal" class="modal photo-modal" onclick="if (event.target === this) tutupFoto()">
        <figure class="photo-box">
            <button type="button" class="photo-close" onclick="tutupFoto()" aria-label="Tutup">✕</button>
            <img id="photoLarge" alt="Foto profil pelanggan">
            <figcaption id="photoCaption"></figcaption>
        </figure>
    </div>

    {{-- Konfirmasi hapus (pindah ke sampah) --}}
    <div id="hapusModal" class="modal" onclick="if (event.target === this) tutupHapus()">
        <div class="confirm-box">
            <h4>Pindahkan ke sampah?</h4>
            <p>Pesanan atas nama <strong id="hapusNama">-</strong> akan dipindahkan ke sampah. Kamu masih bisa memulihkannya kapan saja.</p>

            <form id="formHapus" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="confirm-actions">
                    <button type="button" class="confirm-btn confirm-ghost" onclick="tutupHapus()">Batal</button>
                    <button type="submit" class="confirm-btn confirm-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
/* ---------- Modal detail pesanan ---------- */

// Isi modal dari atribut data-* pada tombol Detail yang diklik
function openDetail(tombol) {
    const d = tombol.dataset;

    // Isi teks elemen, kalau kosong tampilkan "-"
    const isi = function (id, nilai) {
        document.getElementById(id).textContent = nilai || '-';
    };

    isi('detailCustomer', d.customer);
    isi('detailPhone', d.phone);
    isi('detailDate', d.time ? d.date + ' · ' + d.time + ' WIB' : d.date);
    isi('detailService', d.service);
    isi('detailVehicle', d.motor);
    isi('detailMechanic', d.mechanic);
    isi('detailComplaint', d.complaint);
    isi('detailBarang', d.barang);
    isi('detailJasa', d.jasa);
    isi('detailTotal', d.total);
    isi('detailPayment', d.payment);
    isi('detailReason', d.reason);

    // Foto profil pelanggan (tombol foto disembunyikan kalau tidak ada)
    const avatar = document.getElementById('detailAvatar');
    const foto   = document.getElementById('detailPhoto');

    if (d.photo) {
        foto.src = d.photo;
        avatar.dataset.src = d.photo;
        avatar.hidden = false;
    } else {
        foto.removeAttribute('src');
        avatar.dataset.src = '';
        avatar.hidden = true;
    }

    // Label status di header modal
    const kelas = ['waiting', 'process', 'done', 'rejected'].includes(d.statusClass)
        ? d.statusClass
        : 'waiting';

    const labelStatus = document.getElementById('detailHeaderStatus');
    labelStatus.textContent = d.status || '-';
    labelStatus.className = 'status ' + kelas;

    // Alasan penolakan hanya tampil kalau ada
    document.getElementById('reasonBox').style.display = d.reason ? 'block' : 'none';

    const modal = document.getElementById('detailModal');
    modal.classList.add('show');
    modal.querySelector('.modal-box').scrollTop = 0;
    document.body.style.overflow = 'hidden';

    window.detailAktif = { nama: d.customer };
}

function closeDetail() {
    document.getElementById('detailModal').classList.remove('show');
    document.body.style.overflow = '';
}


/* ---------- Foto profil diperbesar ---------- */

function bukaFoto() {
    const url = document.getElementById('detailAvatar').dataset.src;

    if (!url) return;

    document.getElementById('photoLarge').src = url;
    document.getElementById('photoCaption').textContent = (window.detailAktif && window.detailAktif.nama) || '';
    document.getElementById('photoModal').classList.add('show');
}

function tutupFoto() {
    document.getElementById('photoModal').classList.remove('show');
}


/* ---------- Hapus pesanan (pindah ke sampah) ---------- */

// Alamat form hapus, __ID__ diganti dengan id pesanan
const alamatHapus = "{{ route('admin.pesanan.hapus', ['id' => '__ID__']) }}";

function bukaHapus(id, nama) {
    document.getElementById('hapusNama').textContent = nama || '-';
    document.getElementById('formHapus').action = alamatHapus.replace('__ID__', id);
    document.getElementById('hapusModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function tutupHapus() {
    document.getElementById('hapusModal').classList.remove('show');
    document.body.style.overflow = '';
}

// Klik tombol Hapus di tabel
document.addEventListener('click', function (event) {
    const tombol = event.target.closest('[data-hapus-id]');

    if (tombol) bukaHapus(tombol.dataset.hapusId, tombol.dataset.hapusNama);
});

// Tombol Esc menutup jendela yang paling atas terlebih dahulu
document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;

    if (document.getElementById('photoModal').classList.contains('show')) {
        tutupFoto();
    } else if (document.getElementById('hapusModal').classList.contains('show')) {
        tutupHapus();
    } else {
        closeDetail();
    }
});


@if(! $daftar->isEmpty())
/* ---------- Tabel DataTables: cari, urutkan, filter, atur kolom ---------- */
(function () {

    // Muat file JavaScript dari luar, lalu jalankan fungsi callback
    function muatScript(src, callback) {
        const script = document.createElement('script');

        script.src = src;
        script.onload = callback;
        script.onerror = function () {
            console.error('Gagal memuat library:', src);
        };

        document.body.appendChild(script);
    }

    // Cek apakah status sebuah baris cocok dengan pilihan filter
    function statusCocok(nilai, filter) {
        if (!filter) return true;

        const kelompok = {
            belum:      ['menunggu', 'pending', 'disetujui', 'diterima', 'proses', 'diproses', 'sedang dikerjakan', 'dikerjakan'],
            menunggu:   ['menunggu', 'pending'],
            disetujui:  ['disetujui', 'diterima'],
            diproses:   ['proses', 'diproses', 'sedang dikerjakan', 'dikerjakan'],
            dibatalkan: ['dibatalkan', 'batal']
        };

        return kelompok[filter] ? kelompok[filter].includes(nilai) : nilai === filter;
    }

    function aturTabel() {
        if (!window.jQuery || !jQuery.fn.DataTable) return;

        const filterStatus     = document.getElementById('filterStatus');
        const filterTanggal    = document.getElementById('filterTanggal');
        const filterLayanan    = document.getElementById('filterLayanan');
        const filterMekanik    = document.getElementById('filterMekanik');
        const filterPembayaran = document.getElementById('filterPembayaran');

        const tabel = jQuery('#tabelPesanan').DataTable({
            // susunan: tombol + pencarian di atas, tabel, info + halaman di bawah
            dom: "<'ord-dt-top'<'ord-dt-btns'><'ord-dt-search'f>>rt<'ord-dt-bottom'<'ord-dt-info'i><'ord-dt-page'p>>",
            pageLength: 5,
            order: [],          // urutan awal mengikuti data dari server (terbaru dulu)
            autoWidth: false,

            columnDefs: [
                // No. HP (2) dan Keluhan (10) disembunyikan dulu
                // (bisa dimunculkan lewat Atur Kolom)
                { targets: [2, 10], visible: false },
                { targets: 0, width: '40px' },
                // kolom Aksi tidak bisa diurutkan dan dicari
                { targets: -1, orderable: false, searchable: false }
            ],

            language: {
                search: 'Cari:',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ pesanan',
                infoEmpty: 'Belum ada data',
                infoFiltered: '(dari total _MAX_ data)',
                zeroRecords: 'Pesanan tidak ditemukan',
                paginate: {
                    previous: 'Sebelumnya',
                    next: 'Berikutnya'
                }
            }
        });

        // Filter 5 pilihan. Fungsi ini dicek DataTables untuk setiap baris
        // setiap kali tabel digambar ulang.
        jQuery.fn.dataTable.ext.search.push(function (settings, data, indeksBaris) {
            if (settings.nTable.id !== 'tabelPesanan') return true;

            const baris = tabel.row(indeksBaris).node();
            if (!baris) return true;

            const r = baris.dataset;

            return statusCocok((r.status || '').toLowerCase(), filterStatus.value)
                && (!filterTanggal.value    || r.tanggal    === filterTanggal.value)
                && (!filterLayanan.value    || r.layanan    === filterLayanan.value)
                && (!filterMekanik.value    || r.mekanik    === filterMekanik.value)
                && (!filterPembayaran.value || r.pembayaran === filterPembayaran.value);
        });

        [filterStatus, filterTanggal, filterLayanan, filterMekanik, filterPembayaran].forEach(function (el) {
            el.addEventListener('change', function () { tabel.draw(); });
        });


        /* Tombol Atur Kolom */
        const pengatur = document.createElement('div');
        pengatur.className = 'column-manager';

        const tombolKolom = document.createElement('button');
        tombolKolom.type = 'button';
        tombolKolom.className = 'column-manager-button';
        tombolKolom.textContent = 'Atur Kolom';

        const menu = document.createElement('div');
        menu.className = 'column-manager-menu';

        const judulMenu = document.createElement('div');
        judulMenu.className = 'column-manager-title';
        judulMenu.textContent = 'Tampilkan / Sembunyikan Kolom';
        menu.appendChild(judulMenu);

        const namaKolom = [
            'No', 'Pemesan', 'No. HP', 'Kendaraan', 'Tanggal', 'Jam',
            'Layanan Servis', 'Mekanik', 'Total Biaya', 'Pembayaran', 'Keluhan', 'Status'
        ];

        // Satu kotak centang untuk setiap kolom
        namaKolom.forEach(function (nama, indeks) {
            const label = document.createElement('label');
            label.className = 'column-option';

            const centang = document.createElement('input');
            centang.type = 'checkbox';
            centang.checked = tabel.column(indeks).visible();

            centang.addEventListener('change', function () {
                tabel.column(indeks).visible(this.checked);
            });

            const teks = document.createElement('span');
            teks.textContent = nama;

            label.appendChild(centang);
            label.appendChild(teks);
            menu.appendChild(label);
        });

        pengatur.appendChild(tombolKolom);
        pengatur.appendChild(menu);
        document.querySelector('.ord-dt-btns').appendChild(pengatur);

        tombolKolom.addEventListener('click', function (event) {
            event.stopPropagation();
            menu.classList.toggle('show');
        });

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        // Klik di luar menu = menu tertutup
        document.addEventListener('click', function (event) {
            if (!pengatur.contains(event.target)) {
                menu.classList.remove('show');
            }
        });


        /* Tombol Reset Filter */
        document.getElementById('resetFilter').addEventListener('click', function () {
            filterStatus.value = '';
            filterTanggal.value = '';
            filterLayanan.value = '';
            filterMekanik.value = '';
            filterPembayaran.value = '';

            tabel.search('').columns().search('').draw();
        });

        tabel.draw();
    }

    function mulai() {
        muatScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js', aturTabel);
    }

    // Pakai jQuery yang sudah ada kalau ada, kalau belum muat dulu
    if (window.jQuery) {
        mulai();
    } else {
        muatScript('https://code.jquery.com/jquery-3.7.1.min.js', mulai);
    }
})();
@endif
</script>
@endpush