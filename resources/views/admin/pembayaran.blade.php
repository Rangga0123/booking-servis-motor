@extends('admin.layouts.app')

@section('title', 'Pembayaran')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<style>
.pay-page, .pay-page * { box-sizing: border-box; }
.pay-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    display: flex; flex-direction: column; gap: 14px;
    width: 100%; min-width: 0; color: #1e293b; font-family: inherit;
}
.pay-page button, .pay-page input, .pay-page select { font-family: inherit; }

/* ---------- Ringkasan (gaya sama dengan dashboard) ---------- */
.pay-summary { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); margin: 0; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); }

.sum-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 10px 16px; text-align: center; color: #fff; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.sum-main small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; line-height: 1.45; text-transform: uppercase; }
.sum-main strong { display: block; margin-top: 1px; color: #fff; font-size: 24px; font-weight: 800; line-height: 1.15; letter-spacing: -.02em; text-shadow: 0 1px 3px rgba(0,0,0,.22); font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.sum-bar { width: 100%; max-width: 120px; height: 4px; margin-top: 5px; overflow: hidden; background: rgba(255,255,255,.3); border-radius: 99px; }
.sum-bar i { display: block; height: 100%; background: #fff; border-radius: 99px; transform-origin: left; animation: sumGrow .9s cubic-bezier(.2,.7,.2,1) .25s backwards; }
.sum-main em { margin-top: 3px; color: rgba(255,255,255,.92); font-size: 11px; font-style: normal; font-weight: 600; }
@keyframes sumGrow { from { transform: scaleX(0); } to { transform: scaleX(1); } }

.sum-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }
.sum-cell { position: relative; display: flex; align-items: center; justify-content: center; gap: 9px; min-width: 0; padding: 12px 10px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); transition: filter .2s ease; }
.sum-cell:hover { filter: brightness(1.04); }
.sum-ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.sum-ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.sum-txt { min-width: 0; text-align: center; }
.sum-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; line-height: 1.45; text-transform: uppercase; }
.sum-cell strong { display: block; margin-top: 1px; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,.28); font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.sum-cell em { display: block; margin-top: 1px; color: rgba(255,255,255,.88); font-size: 11px; font-style: normal; }
.tone-ok   { --g1: #2a8a58; --g2: #40a66f; }
.tone-warn { --g1: #c98a2a; --g2: #dda245; }
.tone-info { --g1: #3a6fb5; --g2: #548bcd; }

.sum-foot { grid-column: 1 / -1; display: flex; align-items: center; gap: 6px 12px; flex-wrap: wrap; padding: 9px 20px; background: #fdfaf7; border-top: 1px solid var(--line); }
.sum-foot-title { font-size: 11px; font-weight: 700; color: #68758a; text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
.sum-track { display: flex; flex: 1 1 180px; height: 6px; overflow: hidden; background: #f0e8de; border-radius: 99px; }
.sum-track i { display: block; height: 100%; transform-origin: left; animation: sumGrow .9s cubic-bezier(.2,.7,.2,1) .25s backwards; }
.sum-legend { display: flex; flex-wrap: wrap; gap: 3px 14px; font-size: 11px; line-height: 1.5; color: #718096; }
.sum-legend span { display: inline-flex; align-items: center; gap: 5px; }
.sum-legend b { color: #4a5568; font-weight: 700; }
.sum-legend .dot { flex: 0 0 8px; width: 8px; height: 8px; border-radius: 50%; }

/* ---------- Panel ---------- */
.panel { overflow: visible; margin: 0; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.panel-header { display: flex; flex-direction: column; gap: 10px; padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.panel-title { font-size: 16px; font-weight: 800; color: #1e293b; }

/* keterangan di bawah judul */
.pay-note { display: flex; align-items: flex-start; gap: 10px; padding: 10px 14px; background: var(--brand-soft); border: 1px solid var(--brand-border); border-left: 4px solid var(--brand); border-radius: 10px; }
.pay-note-ico { flex: 0 0 auto; width: 18px; height: 18px; margin-top: 1px; color: var(--brand); }
.pay-note-ico svg { display: block; width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.pay-note p { margin: 0; color: #6b4a2b; font-size: 12.5px; line-height: 1.65; }
.pay-note b { color: var(--brand-dark); font-weight: 700; }

/* ---------- Filter (di baris atas tabel, di samping Atur Kolom) ---------- */
.pay-filters { display: contents; }
.pay-filters[hidden] { display: none; }
.tb-field { display: inline-flex; align-items: center; gap: 6px; color: #536682; font-size: 12px; font-weight: 700; }
.filter-control { width: auto; min-height: 36px; padding: 6px 10px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; outline: none; transition: border-color .15s, box-shadow .15s; }
.tb-field .filter-control { width: 132px; }
.filter-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
.filter-reset { display: none; min-height: 36px; padding: 6px 14px; color: #b42318; background: #fff; border: 1px solid #f3c9c6; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s; }
.filter-reset.show { display: inline-flex; align-items: center; }
.filter-reset:hover { background: #fdeeee; }

/* ---------- Tabel ---------- */
.table-wrapper { padding: 16px 20px; overflow-x: auto; }
.pay-table { width: 100% !important; border-collapse: collapse !important; border: 1px solid var(--line); }
.pay-table th { position: relative; padding: 11px 10px !important; background: var(--brand-soft) !important; color: #8a4516 !important; border: 1px solid var(--brand-border) !important; font-size: 13px !important; font-weight: 700; white-space: nowrap; }
.pay-table td { padding: 10px !important; border: 1px solid #f0e8de !important; font-size: 13px; vertical-align: middle; white-space: nowrap; }
.pay-table tbody tr:hover td { background: #fffaf4 !important; }
.col-wrap { white-space: normal !important; } .col-pemesan { min-width: 145px; } .col-servis { min-width: 125px; }
.pay-strong { font-weight: 700; color: #1e293b; }
.status { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; white-space: nowrap; }
.status:before { content: ""; width: 6px; height: 6px; background: currentColor; border-radius: 50%; }
.status.waiting { color: #8a5a12; background: #fdf3e0; border: 1px solid #f3dcae; }
.status.done { color: #14653a; background: #eaf8ef; border: 1px solid #c5ebd2; }

/* ikon urut atas-bawah di judul kolom */
.pay-page table.dataTable thead th.sorting,
.pay-page table.dataTable thead th.sorting_asc,
.pay-page table.dataTable thead th.sorting_desc { padding-right: 28px !important; cursor: pointer; }
.pay-page table.dataTable thead th.sorting:hover { background: #fbe9d6 !important; }
.pay-page table.dataTable thead th.sorting::before, .pay-page table.dataTable thead th.sorting::after,
.pay-page table.dataTable thead th.sorting_asc::before, .pay-page table.dataTable thead th.sorting_asc::after,
.pay-page table.dataTable thead th.sorting_desc::before, .pay-page table.dataTable thead th.sorting_desc::after { right: 9px !important; color: #dcc3ab !important; font-size: 9px !important; opacity: 1 !important; }
.pay-page table.dataTable thead th.sorting_asc::before, .pay-page table.dataTable thead th.sorting_desc::after { color: var(--brand) !important; }

/* Tombol Aksi (Detail & Hapus) */
.pay-aksi { display: inline-flex; gap: 4px; }
.pay-icon-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; padding: 0; color: #6b7280; background: #fff; border: 1px solid #e8dfd5; border-radius: 8px; cursor: pointer; transition: background .15s, border-color .15s; }
.pay-icon-btn:hover { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand-border); }
.pay-icon-btn.is-hapus, .pay-icon-btn.is-hapus:hover { color: #dc3545; }
.pay-icon-btn.is-hapus:hover { background: #fdeeee; border-color: #f3c9c6; }
.pay-icon-btn svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

.empty-state { text-align: center; padding: 45px 15px; color: #7b879b; font-size: 13px; }

/* DataTables: cari, info, halaman (Sebelumnya / Berikutnya) */
.pay-page .dataTables_wrapper { position: relative; color: #1e293b; font-size: 13px; }
.pay-page .pay-dt-top, .pay-page .pay-dt-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.pay-page .pay-dt-top { margin-bottom: 14px; }
.pay-page .pay-dt-bottom { margin-top: 14px; }
.pay-page .pay-dt-btns { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
.pay-page .pay-dt-search { display: flex; align-items: center; justify-content: flex-end; margin-left: auto; }
.pay-page .dataTables_filter { float: none !important; margin: 0 !important; color: #1e293b !important; }
.pay-page .dataTables_filter label { position: relative; display: inline-flex; align-items: center; margin: 0; font-size: 13px; font-weight: 600; }
.pay-page .dataTables_filter label::after { content: ""; position: absolute; top: 3px; right: 3px; width: 30px; height: 30px; background: var(--brand) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") center / 15px no-repeat; border-radius: 7px; pointer-events: none; }
.pay-page .dataTables_filter input { width: 200px; height: 36px; margin-left: 8px !important; padding: 0 42px 0 12px !important; color: #243653 !important; background: #fdfaf7 !important; border: 1px solid #e8dfd5 !important; border-radius: 9px !important; font-size: 13px; outline: none; }
.pay-page .dataTables_filter input:focus { background: #fff !important; border-color: var(--brand) !important; box-shadow: 0 0 0 4px var(--brand-ring); }
.pay-page .dataTables_info { float: none !important; padding: 0 !important; color: #475569 !important; font-size: 13px; }
.pay-page .dataTables_paginate { float: none !important; padding: 0 !important; }
.pay-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; margin: 0 0 0 -1px !important; color: #495057 !important; background: #fff !important; background-image: none !important; border: 1px solid #e0d6ca !important; border-radius: 0 !important; box-shadow: none !important; font-size: 13px; font-weight: 600; }
.pay-page .dataTables_paginate .paginate_button:first-child { border-radius: 8px 0 0 8px !important; }
.pay-page .dataTables_paginate .paginate_button:last-child { border-radius: 0 8px 8px 0 !important; }
.pay-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.pay-page .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) { color: var(--brand-dark) !important; background: var(--brand-soft) !important; }
.pay-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; background: #f8f9fa !important; cursor: default; }
.pay-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current),
.pay-page .dataTables_paginate .ellipsis { display: none !important; }

.column-manager { position: relative; }
.column-manager-button { min-height: 36px; padding: 7px 16px; border: 1px solid var(--brand); border-radius: 9px; background: var(--brand); color: #fff; box-shadow: 0 5px 14px rgba(224,127,46,.28); font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s; }
.column-manager-button:hover { background: var(--brand-hover); }
.column-manager-menu { display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 30; width: 230px; max-height: 300px; overflow: auto; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 10px 26px rgba(120,70,20,.14); }
.column-manager-menu.show { display: block; }
.column-manager-title { font-size: 12px; font-weight: 700; padding: 4px 6px 8px; border-bottom: 1px solid #f0e8de; margin-bottom: 4px; }
.column-option { display: flex; align-items: center; gap: 8px; padding: 7px 6px; border-radius: 6px; font-size: 13px; cursor: pointer; }
.column-option:hover { background: var(--brand-soft); }
.column-option input { accent-color: var(--brand); }

/* ---------- Jendela detail, foto, dan konfirmasi ---------- */
.modal { display: none; position: fixed; inset: 0; z-index: 2000; background: rgba(15,23,42,.55); align-items: center; justify-content: center; padding: 16px; }
.modal.show { display: flex; }
.modal-box { width: 100%; max-width: 720px; max-height: 92vh; overflow: auto; background: #fbf7f2; border-radius: 14px; box-shadow: 0 24px 60px rgba(15,23,42,.3); }
.modal-header { position: sticky; top: 0; z-index: 2; display: flex; align-items: center; justify-content: space-between; padding: 15px 18px; background: #fff; border-bottom: 1px solid var(--line); }
.modal-header h3 { margin: 0; font-size: 17px; font-weight: 800; color: #1e293b; }
.modal-header-right { display: flex; align-items: center; gap: 10px; }
.close-modal, .photo-close { width: 34px; height: 34px; color: #536682; background: #fff; border: 1px solid var(--line); border-radius: 50%; cursor: pointer; transition: color .15s, background .15s, border-color .15s; }
.close-modal:hover, .photo-close:hover { color: #dc3545; background: #fdeeee; border-color: #f3c9c6; }
.modal-content { padding: 15px; }
.dm-hero { background: #fff; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; margin-bottom: 12px; }
.dm-person { display: flex; align-items: center; gap: 13px; padding: 17px 19px; }
.dm-avatar { width: 55px; height: 55px; border: 2px solid #fff; border-radius: 50%; padding: 0; overflow: hidden; background: #fff; box-shadow: 0 0 0 1px var(--brand-border); cursor: zoom-in; }
.dm-avatar[hidden] { display: none; }
.dm-avatar img { width: 100%; height: 100%; object-fit: cover; }
.dm-name { font-size: 17px; font-weight: 800; color: #1e293b; }
.dm-contact { font-size: 12px; color: #64748b; line-height: 1.6; } .dm-contact span { display: block; overflow-wrap: anywhere; }
.dm-facts { display: grid; grid-template-columns: 1fr 1fr; background: #fdfaf7; border-top: 1px solid #f0e8de; }
.dm-facts > div { padding: 12px 18px; border-bottom: 1px solid #f0e8de; } .dm-facts > div:nth-child(even) { border-left: 1px solid #f0e8de; }
.dm-facts > div:nth-last-child(-n+2) { border-bottom: 0; }
.dm-facts small { display: block; font-size: 10px; color: #7b879b; text-transform: uppercase; font-weight: 700; margin-bottom: 4px; letter-spacing: .05em; }
.dm-facts strong { font-size: 13px; color: #1e293b; overflow-wrap: anywhere; }
.dm-lower { display: grid; grid-template-columns: 1.1fr 1fr; gap: 12px; }
.dm-card { padding: 15px; background: #fff; border: 1px solid var(--line); border-radius: 12px; display: flex; flex-direction: column; }
.dm-card-title { font-size: 11px; color: #7b879b; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; border-bottom: 1px solid #f0e8de; padding-bottom: 10px; }
.dm-row, .dm-total { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 11px 0; border-bottom: 1px solid #f5efe8; font-size: 12px; }
.dm-row span, .dm-total span { color: #64748b; } .dm-row strong { color: #1e293b; }
.dm-total { margin-top: auto; padding: 12px; background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 10px; }
.dm-total span { color: #8a4516; font-weight: 700; } .dm-total strong { font-size: 18px; color: var(--brand-dark); }
.dm-note { padding-top: 12px; font-size: 12px; line-height: 1.7; color: #475569; flex: 1; } .dm-note.is-ok { color: #14653a; }
.photo-modal { z-index: 2300; background: rgba(15,23,42,.72); } .photo-box { position: relative; max-width: 90vw; margin: 0; text-align: center; }
.photo-box img { max-width: 100%; max-height: 78vh; object-fit: contain; border-radius: 14px; background: #fff; } .photo-box figcaption { color: #fff; margin-top: 10px; font-weight: 700; }
.photo-close { position: absolute; right: 8px; top: 8px; box-shadow: 0 3px 10px rgba(0,0,0,.2); }
.confirm-box { width: 100%; max-width: 390px; padding: 22px; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.3); }
.confirm-box h4 { margin: 0 0 8px; font-weight: 800; } .confirm-box p { font-size: 13px; line-height: 1.6; color: #667085; margin-bottom: 18px; }
.confirm-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; } .m-btn { min-height: 42px; padding: 10px; border-radius: 9px; font-weight: 700; cursor: pointer; }
.m-btn-ghost { color: #536682; border: 1px solid #e8dfd5; background: #fff; } .m-btn-ghost:hover { background: var(--brand-soft); }
.confirm-danger { border: 0; background: #dc3545; color: #fff; } .confirm-danger:hover { background: #c82333; }

/* ---------- Responsif ---------- */
@media (max-width: 900px) {
    .pay-summary { grid-template-columns: 1fr; }
    .sum-main { border-right: 0; border-bottom: 2px solid #fff; }
}
@media (max-width: 600px) {
    .sum-grid { grid-template-columns: 1fr 1fr; }
    .sum-cell { gap: 7px; padding: 12px 8px; }
    .sum-cell:nth-child(3) { grid-column: 1 / -1; }
    .sum-ico { display: none; }
    .sum-cell strong { font-size: 16px; }
    .panel-header, .table-wrapper { padding: 13px; }
    .pay-note { padding: 9px 11px; }
    .pay-page .pay-dt-search, .pay-page .dataTables_filter, .pay-page .dataTables_filter label { width: 100%; }
    .pay-page .dataTables_filter input { flex: 1; width: 100%; }
    .dm-lower { grid-template-columns: 1fr; }
    .dm-facts > div { padding: 10px; }
    .dm-person { padding: 13px; }
}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $kategoriMetode = function ($nama) {
        $m = mb_strtolower(trim((string) $nama));
        if ($m === '' || $m === '-') return 'Belum dipilih';
        if (preg_match('/tunai|kasir|cash/u', $m)) return 'Tunai';
        if (preg_match('/\bqris\b/u', $m)) return 'QRIS';
        if (preg_match('/dana|ovo|gopay|go-pay|shopeepay|linkaja|link aja|e-?wallet|dompet digital/u', $m)) return 'E-Wallet';
        if (preg_match('/transfer|bank|bca|bri|bni|mandiri|cimb|permata|danamon|btn|virtual account|\bva\b/u', $m)) return 'Transfer Bank';
        return trim((string) $nama);
    };

    $daftar = $bookings
        ->reject(fn ($b) => in_array(strtolower(trim($b->status ?? '')), ['ditolak','dibatalkan','batal']))
        ->map(function ($item) use ($rp, $kategoriMetode) {
            $status = strtolower(trim($item->status ?? ''));
            $selesai = $status === 'selesai';
            $lunas = $item->isLunas();
            $tanggalRaw = $item->tanggal_booking ? \Carbon\Carbon::parse($item->tanggal_booking) : null;
            $metode = $item->metode_pembayaran ?: '-';

            if (in_array(strtolower($metode), ['tunai','tunai / bayar di kasir','tunai (bayar di kasir)'])) {
                $metode = 'Tunai (bayar di kasir)';
            }

            $hp = (string) ($item->no_hp ?? '');

            $barang = (float) ($item->harga_barang ?? 0);
            $jasa = (float) ($item->biaya_jasa ?? 0);
            $total = (float) ($item->harga ?? 0);

            return [
                'id' => $item->id,
                'pemesan' => $item->nama_pelanggan ?? $item->user?->name ?? 'Pelanggan',
                'email' => $item->user?->email ?? 'Email tidak tersedia',
                'foto' => $item->user?->profile_photo_url ?? '',
                'hp' => $hp ?: '-',
                'servis' => $item->service?->nama_servis ?? $item->jenis_servis ?? '-',
                'tanggal' => $tanggalRaw ? $tanggalRaw->format('d M Y') : '-',
                'tanggalFilter' => $tanggalRaw ? $tanggalRaw->format('Y-m-d') : '',
                'barang' => $barang,
                'jasa' => $jasa,
                'total' => $total,
                'barangRp' => $rp($barang),
                'jasaRp' => $rp($jasa),
                'totalRp' => $rp($total),
                'metode' => $metode,
                'kategori' => $kategoriMetode($metode),
                'bayarRaw' => $lunas ? 'lunas' : ($selesai ? 'belum' : 'proses'),
                'bayarLabel' => $lunas ? 'Lunas' : ($selesai ? 'Menunggu Pembayaran' : 'Belum Dapat Ditagihkan'),
                'bayarKelas' => $lunas ? 'done' : 'waiting',
                'selesai' => $selesai,
                'paidAt' => $item->paid_at ? $item->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '',
            ];
        })->values();

    $totalData = $daftar->count();
    $lunasList = $daftar->where('bayarRaw', 'lunas');
    $belumList = $daftar->where('bayarRaw', 'belum');
    $totalTagihan = (float) $daftar->sum('total');
    $totalLunas = (float) $lunasList->sum('total');
    $totalBelum = (float) $belumList->sum('total');
    $persenLunas = $totalTagihan > 0 ? round($totalLunas / $totalTagihan * 100) : 0;
    $jumlahProses = $daftar->where('bayarRaw', 'proses')->count();

    $opsiMetode = [
        'Tunai'         => [],
        'Transfer Bank' => ['BCA', 'BRI', 'BNI', 'Mandiri', 'CIMB Niaga', 'Permata', 'Danamon', 'BTN', 'Virtual Account'],
        'E-Wallet'      => ['DANA', 'OVO', 'GoPay', 'ShopeePay', 'LinkAja'],
        'QRIS'          => [],
    ];
    $kategoriLain = $daftar->pluck('kategori')->unique()->diff(array_keys($opsiMetode))->reject(fn ($k) => $k === 'Belum dipilih');

    $warna = ['Tunai'=>'#e07f2e','Transfer Bank'=>'#9c5019','E-Wallet'=>'#f0b27a','QRIS'=>'#c9a27a'];
    $perMetode = $daftar->groupBy(fn ($d) => $d['kategori'])->map(function ($grup,$nama) use ($warna) {
        return [
            'nama'=>$nama,'jumlah'=>$grup->count(),'total'=>(float)$grup->sum('total'),
            'rincian'=>$grup->pluck('metode')->unique()->implode(', '),
            'warna'=>$warna[$nama] ?? '#94a3b8'
        ];
    })->sortByDesc('total')->values();
@endphp

@if(session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

<div class="pay-page">
    <section class="pay-summary">
        <div class="sum-main">
            <small>Total Nilai Pesanan</small>
            <strong data-count="{{ $totalTagihan }}" data-fmt="rp">{{ $rp($totalTagihan) }}</strong>
            <div class="sum-bar"><i style="width:{{ $persenLunas }}%"></i></div>
            <em>{{ $persenLunas }}% sudah lunas</em>
        </div>
        <div class="sum-grid">
            <div class="sum-cell tone-ok">
                <div class="sum-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="8 12 11 15 16 9"/></svg></div>
                <div class="sum-txt">
                    <small>Pembayaran Lunas</small>
                    <strong data-count="{{ $totalLunas }}" data-fmt="rp">{{ $rp($totalLunas) }}</strong>
                    <em>{{ $lunasList->count() }} transaksi</em>
                </div>
            </div>
            <div class="sum-cell tone-warn">
                <div class="sum-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                <div class="sum-txt">
                    <small>Menunggu Pembayaran</small>
                    <strong data-count="{{ $totalBelum }}" data-fmt="rp">{{ $rp($totalBelum) }}</strong>
                    <em>{{ $belumList->count() }} transaksi</em>
                </div>
            </div>
            <div class="sum-cell tone-info">
                <div class="sum-ico"><svg viewBox="0 0 24 24"><path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="9" y1="12" x2="15" y2="12"/></svg></div>
                <div class="sum-txt">
                    <small>Total Transaksi</small>
                    <strong data-count="{{ $totalData }}" data-fmt="int">{{ $totalData }}</strong>
                    <em>{{ $jumlahProses }} belum selesai</em>
                </div>
            </div>
        </div>
        <div class="sum-foot">
            <span class="sum-foot-title">Metode pembayaran</span>
            <div class="sum-track" aria-hidden="true">
                @foreach($perMetode as $m)
                    <i title="{{ $m['nama'] }}" style="width:{{ $totalData ? round($m['jumlah']/$totalData*100,2) : 0 }}%;background:{{ $m['warna'] }}"></i>
                @endforeach
            </div>
            <div class="sum-legend">
                @forelse($perMetode as $m)
                    <span title="{{ $m['rincian'] }}"><i class="dot" style="background:{{ $m['warna'] }}"></i><b>{{ $m['nama'] }}</b> {{ $rp($m['total']) }} · {{ $m['jumlah'] }} transaksi</span>
                @empty
                    <span>Belum ada data pembayaran.</span>
                @endforelse
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">Daftar Pembayaran Pesanan</div>

            <div class="pay-note">
                <span class="pay-note-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                </span>
                <p>
                    Pembayaran dilakukan langsung di <b>Bengkel Royal Motor</b>.
                    Konfirmasi lunas dilakukan di menu <b>Jadwal Servis</b>.
                    Halaman ini untuk memantau riwayat dan rekap pembayaran.
                </p>
            </div>
        </div>

        @if($daftar->isEmpty())
            <div class="empty-state">Belum ada data pembayaran.</div>
        @else
            <div class="table-wrapper">
                {{-- Filter: dipindah JavaScript ke baris atas tabel, di samping Atur Kolom --}}
                <div class="pay-filters" id="payFilters" hidden>
                    <select id="filterStatus" class="filter-control" aria-label="Status Pembayaran">
                        <option value="">Semua Status</option>
                        <option value="belum">Menunggu Pembayaran</option>
                        <option value="proses">Belum Dapat Ditagihkan</option>
                        <option value="lunas">Lunas</option>
                    </select>
                    <select id="filterMetode" class="filter-control" aria-label="Metode Pembayaran">
                        <option value="">Semua Metode</option>
                        @foreach($opsiMetode as $kat => $daftarMetode)
                            <optgroup label="{{ $kat }}">
                                <option value="{{ $kat }}">Semua {{ $kat }}</option>
                                @foreach($daftarMetode as $nama)<option value="{{ $nama }}">{{ $nama }}</option>@endforeach
                            </optgroup>
                        @endforeach
                        @foreach($kategoriLain as $kat)<option value="{{ $kat }}">{{ $kat }}</option>@endforeach
                    </select>
                    <label class="tb-field">Dari <input type="date" id="filterDari" class="filter-control"></label>
                    <label class="tb-field">Sampai <input type="date" id="filterSampai" class="filter-control"></label>
                    <button type="button" class="filter-reset" id="resetFilter">Reset</button>
                </div>

                <table id="tabelPembayaran" class="pay-table display">
                    <thead><tr>
                        <th>No</th><th>Pemesan</th><th>No. HP</th><th>Layanan Servis</th><th>Tanggal</th>
                        <th>Harga Barang</th><th>Biaya Jasa</th><th>Total Biaya</th><th>Metode</th><th>Status Pembayaran</th><th>Aksi</th>
                    </tr></thead>
                    <tbody>
                    @foreach($daftar as $d)
                        <tr data-bayar="{{ $d['bayarRaw'] }}" data-metode="{{ $d['metode'] }}" data-kategori="{{ $d['kategori'] }}" data-tanggal="{{ $d['tanggalFilter'] }}">
                            <td>{{ $loop->iteration }}</td>
                            <td class="col-wrap col-pemesan"><div class="pay-strong">{{ $d['pemesan'] }}</div></td>
                            <td>{{ $d['hp'] }}</td>
                            <td class="col-wrap col-servis">{{ $d['servis'] }}</td>
                            <td data-order="{{ $d['tanggalFilter'] }}">{{ $d['tanggal'] }}</td>
                            <td data-order="{{ $d['barang'] }}">{{ $d['barangRp'] }}</td>
                            <td data-order="{{ $d['jasa'] }}">{{ $d['jasaRp'] }}</td>
                            <td data-order="{{ $d['total'] }}"><div class="pay-strong">{{ $d['totalRp'] }}</div></td>
                            <td>{{ $d['metode'] }}</td>
                            <td><span class="status {{ $d['bayarKelas'] }}">{{ $d['bayarLabel'] }}</span></td>
                            <td class="text-center">
                                <div class="pay-aksi">

                                    {{-- DETAIL --}}
                                    <button type="button"
                                            class="pay-icon-btn is-detail"
                                            title="Detail"
                                            data-detail="{{ $loop->index }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>

                                    {{-- HAPUS --}}
                                    <button type="button"
                                            class="pay-icon-btn is-hapus"
                                            title="Hapus"
                                            data-hapus-id="{{ $d['id'] }}"
                                            data-hapus-nama="{{ $d['pemesan'] }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M3 6h18"/>
                                            <path d="M8 6V4h8v2"/>
                                            <path d="m19 6-1 14H6L5 6"/>
                                            <path d="M10 11v5M14 11v5"/>
                                        </svg>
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

    @if(!$daftar->isEmpty())
        {{-- Modal detail (hanya informasi) --}}
        <div id="payModal" class="modal">
            <div class="modal-box" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <h3>Detail Pembayaran</h3>
                    <div class="modal-header-right"><span id="mdStatus" class="status waiting">-</span><button type="button" class="close-modal" data-close>✕</button></div>
                </div>
                <div class="modal-content">
                    <section class="dm-hero">
                        <div class="dm-person">
                            <button type="button" class="dm-avatar" id="mdAvatar" hidden onclick="bukaFoto()"><img id="mdPhoto" alt="Foto profil"></button>
                            <div><div class="dm-name" id="mdNama">-</div><div class="dm-contact"><span id="mdHp">-</span><span id="mdEmail">-</span></div></div>
                        </div>
                        <div class="dm-facts">
                            <div><small>Tanggal</small><strong id="mdTanggal">-</strong></div>
                            <div><small>Layanan</small><strong id="mdServis">-</strong></div>
                            <div><small>Metode Pembayaran</small><strong id="mdMetode">-</strong></div>
                            <div><small>Kategori Metode</small><strong id="mdKategori">-</strong></div>
                        </div>
                    </section>
                    <div class="dm-lower">
                        <section class="dm-card">
                            <div class="dm-card-title">Rincian Biaya</div>
                            <div class="dm-row"><span>Harga Barang / Sparepart</span><strong id="mdBarang">Rp0</strong></div>
                            <div class="dm-row"><span>Biaya Jasa Servis</span><strong id="mdJasa">Rp0</strong></div>
                            <div class="dm-total"><span>Total Biaya</span><strong id="mdTotal">Rp0</strong></div>
                        </section>
                        <section class="dm-card">
                            <div class="dm-card-title">Status Pembayaran</div>
                            <div class="dm-note" id="mdNote">-</div>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        <div id="photoModal" class="modal photo-modal" onclick="if(event.target===this)tutupFoto()">
            <figure class="photo-box"><button type="button" class="photo-close" onclick="tutupFoto()">✕</button><img id="photoLarge" alt="Foto profil pelanggan"><figcaption id="photoCaption"></figcaption></figure>
        </div>

        <div id="hapusModal" class="modal" onclick="if(event.target===this)tutupHapus()">
            <div class="confirm-box">
                <h4>Pindahkan ke sampah?</h4>
                <p>Pesanan atas nama <strong id="hapusNama">-</strong> akan dipindahkan ke sampah. Kamu masih bisa memulihkannya kapan saja.</p>
                <form id="formHapus" method="POST" action="#">
                    @csrf @method('DELETE')
                    <div class="confirm-actions">
                        <button type="button" class="m-btn m-btn-ghost" onclick="tutupHapus()">Batal</button>
                        <button type="submit" class="m-btn confirm-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
/* Animasi angka ringkasan */
(function(){
    const format = new Intl.NumberFormat('id-ID');
    document.querySelectorAll('[data-count]').forEach(el=>{
        const target = Number(el.dataset.count)||0;
        const prefix = el.dataset.fmt==='rp'?'Rp':'';
        const start = performance.now();
        function step(now){
            const p=Math.min((now-start)/800,1);
            const value=Math.round(target*(1-Math.pow(1-p,3)));
            el.textContent=prefix+format.format(value);
            if(p<1)requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });
})();

@if(!$daftar->isEmpty())
const PAY_DATA = @json($daftar);
const hapusUrlBase = "{{ route('admin.pesanan.hapus', ['id' => '__ID__']) }}";

function payLepasScroll(){
    const sidebar=document.getElementById('sidebar');
    document.body.style.overflow=(window.innerWidth<=1000 && sidebar && sidebar.classList.contains('open'))?'hidden':'';
}

/* Modal detail (hanya informasi) */
(function(){
    const modal=document.getElementById('payModal');
    const $=id=>document.getElementById(id);

    function buka(id){
        const d=PAY_DATA[id];
        if(!d)return;

        $('mdStatus').textContent=d.bayarLabel;
        $('mdStatus').className='status '+d.bayarKelas;
        $('mdNama').textContent=d.pemesan;
        $('mdHp').textContent=d.hp;
        $('mdEmail').textContent=d.email;
        $('mdTanggal').textContent=d.tanggal;
        $('mdServis').textContent=d.servis;
        $('mdMetode').textContent=d.metode;
        $('mdKategori').textContent=d.kategori;
        $('mdBarang').textContent=d.barangRp;
        $('mdJasa').textContent=d.jasaRp;
        $('mdTotal').textContent=d.totalRp;

        const avatar=$('mdAvatar');
        if(d.foto){
            $('mdPhoto').src=d.foto;
            avatar.dataset.src=d.foto;
            avatar.hidden=false;
        }else{
            $('mdPhoto').removeAttribute('src');
            avatar.dataset.src='';
            avatar.hidden=true;
        }

        window.payAktif={id:d.id,nama:d.pemesan};
        const note=$('mdNote');

        if(d.bayarRaw==='lunas'){
            note.className='dm-note is-ok';
            note.textContent='Pembayaran sudah diterima'+(d.paidAt?' pada '+d.paidAt:'')+' lewat '+d.metode+'.';
        }else if(!d.selesai){
            note.className='dm-note';
            note.textContent='Servis belum selesai, jadi belum masuk tagihan pembayaran.';
        }else{
            note.className='dm-note';
            note.textContent='Servis sudah selesai dan menunggu pembayaran. Konfirmasi lunas dilakukan di menu Jadwal Servis, tab Selesai & Belum Bayar.';
        }

        modal.classList.add('show');
        document.body.style.overflow='hidden';
        modal.querySelector('.modal-box').scrollTop=0;
    }

    function tutup(){modal.classList.remove('show');payLepasScroll();}

    document.addEventListener('click',e=>{
        const detail=e.target.closest('[data-detail]');
        if(detail){buka(parseInt(detail.dataset.detail,10));return;}
        if(modal.classList.contains('show')&&(e.target===modal||e.target.closest('[data-close]')))tutup();
    });
    document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('show'))tutup();});
})();

/* Foto profil */
function bukaFoto(){
    const avatar=document.getElementById('mdAvatar');
    const url=avatar?avatar.dataset.src:'';
    if(!url)return;
    document.getElementById('photoLarge').src=url;
    document.getElementById('photoCaption').textContent=(window.payAktif&&window.payAktif.nama)||'';
    document.getElementById('photoModal').classList.add('show');
}
function tutupFoto(){document.getElementById('photoModal').classList.remove('show');}
document.addEventListener('keydown',e=>{
    const foto=document.getElementById('photoModal');
    if(e.key==='Escape'&&foto&&foto.classList.contains('show')){
        tutupFoto();e.stopImmediatePropagation();
    }
},true);

/* Hapus pesanan */
function bukaHapus(id,nama){
    document.getElementById('hapusNama').textContent=nama||'-';
    document.getElementById('formHapus').action=hapusUrlBase.replace('__ID__',id);
    document.getElementById('hapusModal').classList.add('show');
    document.body.style.overflow='hidden';
}
function tutupHapus(){
    document.getElementById('hapusModal').classList.remove('show');
    payLepasScroll();
}
document.addEventListener('click',e=>{
    const btn=e.target.closest('[data-hapus-id]');
    if(btn)bukaHapus(btn.dataset.hapusId,btn.dataset.hapusNama);
});

/* DataTables dan filter */
(function(){
    function load(src,callback){
        const s=document.createElement('script');
        s.src=src;s.onload=callback;s.onerror=()=>console.error('Gagal memuat '+src);
        document.body.appendChild(s);
    }
    function init(){
        if(!window.jQuery||!jQuery.fn.DataTable)return;

        const status=document.getElementById('filterStatus');
        const metode=document.getElementById('filterMetode');
        const dari=document.getElementById('filterDari');
        const sampai=document.getElementById('filterSampai');
        const reset=document.getElementById('resetFilter');
        const filters=[status,metode,dari,sampai];

        const table=jQuery('#tabelPembayaran').DataTable({
            dom:"<'pay-dt-top'<'pay-dt-btns'><'pay-dt-search'f>>rt<'pay-dt-bottom'<'pay-dt-info'i><'pay-dt-page'p>>",

            pagingType: 'simple_numbers',
            pageLength: 5,
            order: [],
            autoWidth: false,

            columnDefs:[
                {targets:[5,6,8],visible:false},
                {targets:0,width:'40px'},
                {targets:-1,orderable:false,searchable:false}
            ],
            language:{
                search:'Cari:',
                info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ transaksi',
                infoEmpty:'Belum ada data',
                infoFiltered:'(dari total _MAX_ data)',
                zeroRecords:'Transaksi tidak ditemukan',
                paginate:{previous:'Sebelumnya',next:'Berikutnya'}
            }
        });

        jQuery.fn.dataTable.ext.search.push(function(settings,data,index){
            if(settings.nTable.id!=='tabelPembayaran')return true;
            const row=table.row(index).node();
            if(!row)return true;
            const r=row.dataset;
            return (!status.value||r.bayar===status.value)
                &&(!metode.value||r.kategori===metode.value||new RegExp('\\b'+metode.value+'\\b','i').test(r.metode))
                &&(!dari.value||(r.tanggal&&r.tanggal>=dari.value))
                &&(!sampai.value||(r.tanggal&&r.tanggal<=sampai.value));
        });

        // Tombol Reset hanya tampil kalau ada filter yang aktif
        const cekReset=()=>reset.classList.toggle('show',filters.some(el=>el.value));
        filters.forEach(el=>el.addEventListener('change',()=>{cekReset();table.draw();}));

        // Atur Kolom
        const manager=document.createElement('div');
        manager.className='column-manager';
        const button=document.createElement('button');
        button.type='button';button.className='column-manager-button';button.textContent='Atur Kolom';
        const menu=document.createElement('div');
        menu.className='column-manager-menu';
        const title=document.createElement('div');
        title.className='column-manager-title';title.textContent='Tampilkan / Sembunyikan Kolom';
        menu.appendChild(title);

        const names=['No','Pemesan','No. HP','Layanan Servis','Tanggal','Harga Barang','Biaya Jasa','Total Biaya','Metode','Status Pembayaran'];
        names.forEach((name,index)=>{
            const label=document.createElement('label');label.className='column-option';
            const check=document.createElement('input');check.type='checkbox';check.checked=table.column(index).visible();
            check.addEventListener('change',()=>table.column(index).visible(check.checked));
            const span=document.createElement('span');span.textContent=name;
            label.append(check,span);menu.appendChild(label);
        });

        manager.append(button,menu);

        // Satu baris: Atur Kolom + filter
        const bar=document.getElementById('payFilters');
        const btns=document.querySelector('.pay-dt-btns');
        btns.appendChild(manager);
        btns.appendChild(bar);
        bar.hidden=false;

        button.addEventListener('click',e=>{e.stopPropagation();menu.classList.toggle('show');});
        menu.addEventListener('click',e=>e.stopPropagation());
        document.addEventListener('click',e=>{if(!manager.contains(e.target))menu.classList.remove('show');});

        reset.addEventListener('click',()=>{
            filters.forEach(el=>el.value='');
            cekReset();
            table.search('').columns().search('').draw();
        });
    }
    const start=()=>load('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',init);
    if(window.jQuery)start();else load('https://code.jquery.com/jquery-3.7.1.min.js',start);
})();
@endif
</script>
@endpush