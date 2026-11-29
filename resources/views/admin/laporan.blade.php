@extends('admin.layouts.app')

@section('title', 'Laporan')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
/* ===== DASAR ===== */
.lap-page,
.lap-page * { box-sizing: border-box; }
.lap-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    display: flex; flex-direction: column; gap: 14px;
    width: 100%; min-width: 0; color: #1e293b; font-family: inherit;
}
.lap-page button, .lap-page input, .lap-page select { font-family: inherit; }
.lap-page [hidden] { display: none !important; }
.lap-page > section { min-width: 0; max-width: 100%; }

/* ===== PANEL ===== */
.lap-page .panel { width: 100%; min-width: 0; margin: 0; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.lap-page .panel-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px 14px; padding: 13px 18px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.lap-page .panel-title { color: #1e293b; font-size: 16px; font-weight: 800; }
.lap-page .panel-tag { padding: 5px 12px; color: var(--brand-dark); background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 99px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.lap-page .empty-state { padding: 34px 15px; color: #7b879b; text-align: center; font-size: 13px; }

/* ===== TOMBOL ===== */
.lap-page .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; padding: 7px 18px; border: 1px solid transparent; border-radius: 9px; font-size: 13px; font-weight: 700; white-space: nowrap; text-decoration: none; cursor: pointer; transition: transform .15s ease, background .15s ease, border-color .15s ease; }
.lap-page .btn:disabled { opacity: .65; cursor: wait; }
.lap-page .btn-primary { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
.lap-page .btn-primary:hover { background: var(--brand-hover); transform: translateY(-1px); }
.lap-page .btn-light { color: #536682; background: #fff; border-color: #e8dfd5; }
.lap-page .btn-light:hover { background: var(--brand-soft); border-color: var(--brand-border); }

/* ===== PERIODE LAPORAN ===== */
.lap-page .period-body { display: flex; flex-direction: column; gap: 14px; padding: 16px 18px 18px; }
.lap-page .period-label { margin-bottom: 8px; color: #68758a; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.lap-page .period-presets { display: flex; gap: 8px; width: 100%; min-width: 0; padding-bottom: 2px; overflow-x: auto; overscroll-behavior-x: contain; scrollbar-width: thin; -webkit-overflow-scrolling: touch; touch-action: pan-x pan-y; }
.lap-page .chip { display: inline-flex; align-items: center; flex: 0 0 auto; min-height: 34px; padding: 5px 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 99px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease, color .15s ease; }
.lap-page .chip:hover { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand-border); transform: translateY(-1px); }
.lap-page .chip.is-active { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }

.lap-page .period-bar { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 14px 20px; padding: 14px 16px; background: #fdfaf7; border: 1px dashed var(--brand-border); border-radius: 10px; }
.lap-page .period-form { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px; }
.lap-page .period-group { min-width: 0; }
.lap-page .period-group label { display: block; margin-bottom: 4px; color: #1e293b; font-size: 12px; font-weight: 700; }
.lap-page .filter-control { display: block; width: 150px; min-height: 38px; padding: 6px 10px; color: #243653; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; outline: none; transition: border-color .15s, box-shadow .15s; }
.lap-page .filter-control:focus { border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
.lap-page .period-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
.lap-page .opt-check { display: inline-flex; align-items: center; gap: 7px; min-height: 38px; padding: 0 12px; color: #475569; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 12px; font-weight: 600; cursor: pointer; }
.lap-page .opt-check:hover { border-color: var(--brand-border); background: var(--brand-soft); }
.lap-page .opt-check input { width: 16px; height: 16px; accent-color: var(--brand); cursor: pointer; }

/* ===== RINGKASAN (gaya sama dengan dashboard) ===== */
.lap-page .lap-summary { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); margin: 0; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); }

.lap-page .sum-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 10px 16px; text-align: center; color: #fff; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.lap-page .sum-main small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; line-height: 1.45; text-transform: uppercase; }
.lap-page .sum-main strong { display: block; margin-top: 1px; color: #fff; font-size: 24px; font-weight: 800; line-height: 1.15; letter-spacing: -.02em; text-shadow: 0 1px 3px rgba(0,0,0,.22); font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.lap-page .sum-bar { width: 100%; max-width: 120px; height: 4px; margin-top: 5px; overflow: hidden; background: rgba(255,255,255,.3); border-radius: 99px; }
.lap-page .sum-bar i { display: block; height: 100%; background: #fff; border-radius: 99px; transform-origin: left; animation: lapGrowX .9s cubic-bezier(.2,.7,.2,1) .25s backwards; }
.lap-page .sum-main em { margin-top: 3px; color: rgba(255,255,255,.92); font-size: 11px; font-style: normal; font-weight: 600; }

.lap-page .sum-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }
.lap-page .sum-cell { position: relative; display: flex; align-items: center; justify-content: center; gap: 9px; min-width: 0; padding: 12px 10px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); transition: filter .2s ease; }
.lap-page .sum-cell:hover { filter: brightness(1.04); }
.lap-page .sum-ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.lap-page .sum-ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.lap-page .sum-txt { min-width: 0; text-align: center; }
.lap-page .sum-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; line-height: 1.45; text-transform: uppercase; }
.lap-page .sum-cell strong { display: block; margin-top: 1px; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,.28); font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
.lap-page .sum-cell em { display: block; margin-top: 1px; color: rgba(255,255,255,.88); font-size: 11px; font-style: normal; }
.lap-page .tone-ok   { --g1: #2a8a58; --g2: #40a66f; }
.lap-page .tone-warn { --g1: #c98a2a; --g2: #dda245; }
.lap-page .tone-bad  { --g1: #c0392f; --g2: #dc5a4d; }
.lap-page .tone-info { --g1: #3a6fb5; --g2: #548bcd; }

.lap-page .s-barang { background: var(--brand); }
.lap-page .s-jasa { background: #f0c49a; }
.lap-page .seg-ok { background: #28a745; }
.lap-page .seg-warn { background: #e0a23a; }
.lap-page .seg-bad { background: #dc3545; }

/* Baris bawah: komposisi pendapatan + perbandingan pesanan */
.lap-page .sum-foot { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 28px; grid-column: 1 / -1; padding: 9px 20px; background: #fdfaf7; border-top: 1px solid var(--line); }
.lap-page .foot-group { display: flex; flex: 1 1 380px; flex-wrap: wrap; align-items: center; gap: 4px 12px; min-width: 0; }
.lap-page .sum-foot-title { color: #68758a; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; white-space: nowrap; }
.lap-page .sum-track { display: flex; flex: 1 1 70px; height: 6px; overflow: hidden; background: #f0e8de; border-radius: 99px; }
.lap-page .sum-track i { display: block; height: 100%; transform-origin: left; animation: lapGrowX .9s cubic-bezier(.2,.7,.2,1) .25s backwards; }
.lap-page .sum-legend { display: flex; flex-wrap: wrap; gap: 3px 12px; color: #718096; font-size: 11px; line-height: 1.5; }
.lap-page .sum-legend span { display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
.lap-page .sum-legend b { color: #4a5568; font-weight: 700; }
.lap-page .sum-legend .dot { flex: 0 0 8px; width: 8px; height: 8px; border-radius: 50%; }

/* ===== REKAP (SATU TABEL, TAB PER KATEGORI) ===== */
.lap-page .rekap-wrap { overflow: hidden; }
.lap-page .rekap-tabs { display: flex; flex-wrap: wrap; gap: 8px; padding: 14px 18px; }
.lap-page .rekap-tab { display: inline-flex; align-items: center; gap: 8px; min-height: 36px; padding: 5px 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 99px; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer; transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease, color .15s ease; }
.lap-page .rekap-tab:hover { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand-border); transform: translateY(-1px); }
.lap-page .rekap-tab b { padding: 0 7px; color: #6b5a4a; background: #f0e8de; border-radius: 99px; font-size: 11px; line-height: 19px; }
.lap-page .rekap-tab::after { content: ""; width: 6px; height: 6px; margin: -3px 2px 0 0; border-right: 2px solid currentColor; border-bottom: 2px solid currentColor; transform: rotate(45deg); transition: transform .2s ease; }
.lap-page .rekap-tab.is-active { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
.lap-page .rekap-tab.is-active b { color: #fff; background: rgba(255,255,255,.25); }
.lap-page .rekap-tab.is-active::after { margin-top: 3px; transform: rotate(-135deg); }
.lap-page .rekap-pane { border-top: 1px solid var(--line); }
.lap-page .rekap-pane:not([hidden]) { animation: lapFadeDown .25s ease; }
.lap-page .rekap-tablewrap { width: 100%; padding: 16px 18px; overflow-x: auto; -webkit-overflow-scrolling: touch; }
.lap-page table.rekap-table { width: 100%; margin: 0; border-collapse: collapse; border: 1px solid var(--line); background: #fff; }
.lap-page table.rekap-table > thead > tr > th { padding: 11px 12px; color: #8a4516; background: var(--brand-soft); border: 1px solid var(--brand-border); font-size: 13px; font-weight: 700; text-align: left; white-space: nowrap; }
.lap-page table.rekap-table > tbody > tr > td { padding: 11px 12px; color: #1e293b; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; }
.lap-page table.rekap-table .num { text-align: right; white-space: nowrap; }
.lap-page table.rekap-table .c-no { width: 50px; }
.lap-page table.rekap-table .c-arrow { width: 42px; text-align: center; }
.lap-page table.rekap-table .c-total { color: var(--brand-dark); font-weight: 800; }
.lap-page table.rekap-table tr.rk-row { cursor: pointer; }
.lap-page table.rekap-table tr.rk-row:hover > td { background: #fffaf4; }
.lap-page table.rekap-table tr.rk-row.is-open > td { background: var(--brand-soft); }
.lap-page table.rekap-table tr.rk-row:focus-visible { outline: 2px solid var(--brand); outline-offset: -2px; }
.lap-page table.rekap-table:not(.show-all) tr.is-extra { display: none; }
.lap-page table.rekap-table td.rk-detail-cell { padding: 12px; background: #fdfaf7; }
.lap-page .rr-arrow { display: inline-block; width: 7px; height: 7px; margin-top: -3px; border-right: 2px solid #b99a7c; border-bottom: 2px solid #b99a7c; transform: rotate(45deg); transition: transform .15s ease; }
.lap-page .rk-row.is-open .rr-arrow { margin-top: 3px; transform: rotate(-135deg); }
.lap-page .rekap-more { display: block; width: calc(100% - 36px); min-height: 38px; margin: 0 18px 16px; color: var(--brand-dark); background: #fff; border: 1px solid var(--brand-border); border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s; }
.lap-page .rekap-more:hover { background: var(--brand-soft); }

/* Rincian transaksi di dalam baris rekap */
.lap-page .rd-wrap { max-height: 300px; overflow: auto; -webkit-overflow-scrolling: touch; }
.lap-page table.rd-table { width: 100%; margin: 0; border-collapse: collapse; border: 1px solid var(--line); background: #fff; }
.lap-page table.rd-table th { padding: 8px 10px; color: #8a4516; background: var(--brand-soft); border: 1px solid var(--brand-border); font-size: 12px; font-weight: 700; text-align: left; white-space: nowrap; }
.lap-page table.rd-table td { padding: 8px 10px; color: #1e293b; border: 1px solid #f0e8de; font-size: 12px; vertical-align: middle; }
.lap-page table.rd-table .num { text-align: right; white-space: nowrap; }
.lap-page table.rd-table .rd-total { color: var(--brand-dark); font-weight: 800; }
.lap-page .rd-empty { padding: 6px 2px; color: #7b879b; font-size: 12px; line-height: 1.5; }

/* ===== TABEL RINCIAN ===== */
.lap-page .table-wrapper { width: 100%; padding: 16px 18px; overflow-x: auto; -webkit-overflow-scrolling: touch; }
.lap-page table.lap-table { width: 100% !important; margin: 0 !important; border-collapse: collapse; border: 1px solid var(--line); background: #fff; }
.lap-page table.lap-table thead th { position: relative; padding: 11px 10px; color: #8a4516; background: var(--brand-soft); border: 1px solid var(--brand-border); font-size: 13px; font-weight: 700; text-align: left; white-space: nowrap; }
.lap-page table.lap-table tbody td { padding: 10px; color: #1e293b; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; white-space: nowrap; }
.lap-page table.lap-table tbody td.col-wrap { min-width: 140px; white-space: normal; }
.lap-page table.lap-table tbody tr:hover > td { background: #fffaf4 !important; }
.lap-page table.dataTable.no-footer { border-bottom: 1px solid var(--line); }
.lap-page .lap-total { color: var(--brand-dark); font-weight: 800; }

/* ikon urut atas-bawah di judul kolom */
.lap-page table.dataTable thead th.sorting,
.lap-page table.dataTable thead th.sorting_asc,
.lap-page table.dataTable thead th.sorting_desc { padding-right: 28px !important; cursor: pointer; }
.lap-page table.dataTable thead th.sorting:hover { background: #fbe9d6; }
.lap-page table.dataTable thead th.sorting::before, .lap-page table.dataTable thead th.sorting::after,
.lap-page table.dataTable thead th.sorting_asc::before, .lap-page table.dataTable thead th.sorting_asc::after,
.lap-page table.dataTable thead th.sorting_desc::before, .lap-page table.dataTable thead th.sorting_desc::after { right: 9px !important; color: #dcc3ab !important; font-size: 9px !important; opacity: 1 !important; }
.lap-page table.dataTable thead th.sorting_asc::before, .lap-page table.dataTable thead th.sorting_desc::after { color: var(--brand) !important; }

/* ===== DATATABLES ===== */
.lap-page .dataTables_wrapper { position: relative; color: #1e293b; font-size: 14px; }
.lap-page .lap-dt-top,
.lap-page .lap-dt-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.lap-page .lap-dt-top { margin-bottom: 12px; }
.lap-page .lap-dt-bottom { margin-top: 12px; }
.lap-page .lap-dt-btns { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; float: none; margin: 0; }
.lap-page .column-manager-button { display: inline-flex; align-items: center; min-height: 36px; margin: 0 !important; padding: 7px 16px !important; color: #fff !important; background: var(--brand) !important; background-image: none !important; border: 1px solid var(--brand) !important; border-radius: 9px !important; font-family: inherit !important; font-size: 13px !important; font-weight: 700 !important; box-shadow: 0 5px 14px rgba(224,127,46,.28) !important; cursor: pointer !important; }
.lap-page .column-manager-button:hover { background: var(--brand-hover) !important; }
.lap-page .column-manager { position: relative; }
.lap-page .column-manager-menu { display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 1000; width: 230px; max-height: 330px; overflow-y: auto; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 10px 26px rgba(120,70,20,.14); }
.lap-page .column-manager-menu.show { display: block; }
.lap-page .column-manager-title { margin-bottom: 4px; padding: 4px 6px 8px; color: #1e293b; font-size: 12px; font-weight: 700; border-bottom: 1px solid #f0e8de; }
.lap-page .column-option { display: flex; align-items: center; gap: 8px; padding: 7px 6px; color: #1e293b; border-radius: 6px; font-size: 13px; cursor: pointer; }
.lap-page .column-option:hover { background: var(--brand-soft); }
.lap-page .column-option input { width: 15px; height: 15px; accent-color: var(--brand); cursor: pointer; }
.lap-page .dataTables_filter { float: none !important; margin: 0 !important; color: #1e293b !important; }
.lap-page .dataTables_filter label { position: relative; display: inline-flex; align-items: center; margin: 0; font-size: 13px; font-weight: 600; }
.lap-page .dataTables_filter label::after { content: ""; position: absolute; top: 3px; right: 3px; width: 30px; height: 30px; background: var(--brand) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") center / 15px no-repeat; border-radius: 7px; pointer-events: none; }
.lap-page .dataTables_filter input { width: 240px; height: 36px; margin-left: 8px !important; padding: 0 42px 0 12px; color: #243653 !important; background: #fdfaf7 !important; border: 1px solid #e8dfd5 !important; border-radius: 9px !important; font-size: 13px; outline: none; }
.lap-page .dataTables_filter input:focus { background: #fff !important; border-color: var(--brand) !important; box-shadow: 0 0 0 4px var(--brand-ring); }
.lap-page .dataTables_info { float: none !important; padding: 0 !important; color: #475569 !important; font-size: 13px; }
.lap-page .dataTables_paginate { float: none !important; padding: 0 !important; }
.lap-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; margin: 0 0 0 -1px !important; color: #495057 !important; background: #fff !important; background-image: none !important; border: 1px solid #e0d6ca !important; border-radius: 0 !important; box-shadow: none !important; font-size: 13px; font-weight: 600; }
.lap-page .dataTables_paginate .paginate_button:first-child { border-radius: 8px 0 0 8px !important; }
.lap-page .dataTables_paginate .paginate_button:last-child { border-radius: 0 8px 8px 0 !important; }
.lap-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.lap-page .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) { color: var(--brand-dark) !important; background: var(--brand-soft) !important; }
.lap-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; background: #f8f9fa !important; cursor: default; }
.lap-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current) { display: none !important; }
.lap-page .dataTables_paginate .ellipsis { display: none !important; }
.lap-page .dataTables_paginate .paginate_button.current { border-radius: 0 !important; }

/* ===== ANIMASI ===== */
@keyframes lapFadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
@keyframes lapFadeDown { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: none; } }
@keyframes lapGrowX { from { transform: scaleX(0); } to { transform: scaleX(1); } }
.lap-page > section:nth-child(1),
.lap-page > section:nth-child(2),
.lap-page > section:nth-child(3),
.lap-page > section:nth-child(4) { animation: lapFadeUp .55s cubic-bezier(.2,.7,.2,1) backwards; }
.lap-page > section:nth-child(2) { animation-delay: .06s; }
.lap-page > section:nth-child(3) { animation-delay: .12s; }
.lap-page > section:nth-child(4) { animation-delay: .18s; }
@media (prefers-reduced-motion: reduce) {
    .lap-page *, .lap-page *::before { animation: none !important; transition: none !important; }
}

/* ===== RESPONSIF ===== */
@media (max-width: 900px) {
    .lap-page .lap-summary { grid-template-columns: 1fr; }
    .lap-page .sum-main { border-right: 0; border-bottom: 2px solid #fff; }
    .lap-page .period-bar { flex-direction: column; align-items: stretch; }
    .lap-page .period-actions { justify-content: flex-start; }
}
@media (max-width: 600px) {
    .lap-page .sum-grid { grid-template-columns: 1fr 1fr; }
    .lap-page .sum-cell { gap: 7px; padding: 12px 8px; }
    .lap-page .sum-cell:nth-child(3) { grid-column: 1 / -1; }
    .lap-page .sum-ico { display: none; }
    .lap-page .sum-cell strong { font-size: 16px; }
    .lap-page .period-form, .lap-page .period-group, .lap-page .filter-control { width: 100%; }
    .lap-page .period-form .btn { width: 100%; }
    .lap-page .period-actions .btn, .lap-page .opt-check { flex: 1 1 100%; justify-content: center; }
    .lap-page .period-body, .lap-page .table-wrapper, .lap-page .rekap-tablewrap { padding-left: 13px; padding-right: 13px; }
}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $dariStr = $dari->format('Y-m-d');
    $sampaiStr = $sampai->format('Y-m-d');

    $presets = [
        'Hari ini'   => [now()->format('Y-m-d'), now()->format('Y-m-d')],
        '7 hari'     => [now()->subDays(6)->format('Y-m-d'), now()->format('Y-m-d')],
        '30 hari'    => [now()->subDays(29)->format('Y-m-d'), now()->format('Y-m-d')],
        'Bulan ini'  => [now()->startOfMonth()->format('Y-m-d'), now()->format('Y-m-d')],
        'Bulan lalu' => [now()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'), now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')],
        '3 bulan'    => [now()->subMonthsNoOverflow(2)->startOfMonth()->format('Y-m-d'), now()->format('Y-m-d')],
        'Tahun ini'  => [now()->startOfYear()->format('Y-m-d'), now()->format('Y-m-d')],
        'Tahun lalu' => [now()->subYearNoOverflow()->startOfYear()->format('Y-m-d'), now()->subYearNoOverflow()->endOfYear()->format('Y-m-d')],
    ];

    // Hanya satu pilihan cepat yang menyala. Kalau rentangnya sama, pilih yang paling spesifik.
    $urutanAktif = ['Hari ini', 'Bulan ini', 'Bulan lalu', 'Tahun ini', 'Tahun lalu', '3 bulan', '30 hari', '7 hari'];
    $presetAktif = null;
    foreach ($urutanAktif as $namaPreset) {
        if ($dariStr === $presets[$namaPreset][0] && $sampaiStr === $presets[$namaPreset][1]) {
            $presetAktif = $namaPreset;
            break;
        }
    }

    $labelPeriode = $dari->format('d M Y') . ' – ' . $sampai->format('d M Y');

    $rekapList = [
        ['judul' => 'Per Layanan Servis', 'kolom' => 'Layanan', 'data' => $perLayanan],
        ['judul' => 'Per Mekanik', 'kolom' => 'Mekanik', 'data' => $perMekanik],
        ['judul' => 'Per Metode Pembayaran', 'kolom' => 'Metode', 'data' => $perMetode],
    ];

    $rincianRows = $selesai->values()->map(function ($b, $i) use ($rp) {
        $tgl = $b->tanggal_booking
            ? \Carbon\Carbon::parse($b->tanggal_booking)
            : null;

        $metode = $b->metode_pembayaran ?: '-';

        if (in_array(strtolower($metode), [
            'tunai',
            'tunai / bayar di kasir',
            'tunai (bayar di kasir)'
        ])) {
            $metode = 'Tunai (bayar di kasir)';
        }

        return [
            $i + 1,
            $tgl ? $tgl->format('d M Y') : '-',
            $b->nama_pelanggan ?? $b->user?->name ?? 'Pelanggan',
            $b->service?->nama_servis ?? $b->jenis_servis ?? '-',
            $b->mechanic?->nama_mekanik ?? 'Belum dipilih',
            $metode,
            $rp($b->harga_barang ?? 0),
            $rp($b->biaya_jasa ?? 0),
            $rp($b->harga ?? 0),
        ];
    });

    /*
     * Rincian per item rekap (dipakai saat item diklik).
     * Dikelompokkan dari transaksi selesai, berdasarkan nama layanan / mekanik / metode.
     * Urutan kolom di $rincianRows: 3 = layanan, 4 = mekanik, 5 = metode.
     */
    $rekapKunci = fn ($s) => mb_strtolower(trim((string) $s));
    $rekapIndeksKolom = [0 => 3, 1 => 4, 2 => 5];
    $rincianPerRekap = [];

    foreach ($rekapList as $ri => $rr) {
        $idxKolom = $rekapIndeksKolom[$ri];
        $kelompok = [];

        foreach ($rincianRows as $rw) {
            $kelompok[$rekapKunci($rw[$idxKolom])][] = $rw;
        }

        $rincianPerRekap[$ri] = $kelompok;
    }

    $pdfData = [
        'periode' => $labelPeriode,
        'dicetak' => now()->locale('id')->translatedFormat('j F Y'),
        'oleh' => auth()->user()->name ?? 'Admin',

        'ringkasan' => [
            ['Total Pendapatan', $rp($totalPendapatan)],
            ['Pendapatan Layanan', $rp($totalBarang)],
            ['Pendapatan Jasa', $rp($totalJasa)],
            ['Pesanan Selesai', (string) $jumlahSelesai],
            ['Pesanan Masih Dikerjakan', (string) $jumlahBelum],
            ['Pesanan Ditolak / Dibatalkan', (string) $jumlahBatal],
        ],

        'rekap' => collect($rekapList)->map(fn ($r) => [
            'judul' => $r['judul'],
            'kolom' => $r['kolom'],
            'rows' => $r['data']->map(fn ($x) => [
                $x['nama'],
                (string) $x['jumlah'],
                $rp($x['total'])
            ])->values(),
        ])->values(),

        'rincian' => $rincianRows,
    ];
@endphp

@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

<div class="lap-page">

    {{-- PERIODE LAPORAN --}}
    <section class="panel period-panel">
        <div class="panel-header">
            <div class="panel-title">Periode Laporan</div>
            <span class="panel-tag">{{ $labelPeriode }}</span>
        </div>

        <div class="period-body">
            <div>
                <div class="period-label">Pilih cepat</div>
                <div class="period-presets" id="periodPresets">
                    @foreach($presets as $nama => [$d1, $d2])
                        <a href="{{ route('admin.laporan.index', ['dari' => $d1, 'sampai' => $d2]) }}"
                           class="chip {{ $presetAktif === $nama ? 'is-active' : '' }}">{{ $nama }}</a>
                    @endforeach
                </div>
            </div>

            <div class="period-bar">
                <form method="GET" action="{{ route('admin.laporan.index') }}" class="period-form">
                    <div class="period-group">
                        <label for="dari">Dari Tanggal</label>
                        <input type="date" id="dari" name="dari" class="filter-control" value="{{ $dariStr }}">
                    </div>
                    <div class="period-group">
                        <label for="sampai">Sampai Tanggal</label>
                        <input type="date" id="sampai" name="sampai" class="filter-control" value="{{ $sampaiStr }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </form>

                <div class="period-actions">
                    <label class="opt-check" title="Kosongkan centang untuk rekap ringkas">
                        <input type="checkbox" id="optRincian">
                        Sertakan rincian transaksi
                    </label>
                    <button type="button" class="btn btn-light" id="cetakRekap">Cetak Laporan</button>
                    <button type="button" class="btn btn-primary" id="unduhPdf">Unduh PDF</button>
                </div>
            </div>
        </div>
    </section>

    {{-- RINGKASAN --}}
    @php
        $semuaPesanan = (float) $jumlahSelesai + (float) $jumlahBelum + (float) $jumlahBatal;
        $wSelesai = $semuaPesanan > 0 ? round(((float) $jumlahSelesai / $semuaPesanan) * 100, 2) : 0;
        $wBelum = $semuaPesanan > 0 ? round(((float) $jumlahBelum / $semuaPesanan) * 100, 2) : 0;
        $wBatal = $semuaPesanan > 0 ? round(((float) $jumlahBatal / $semuaPesanan) * 100, 2) : 0;
        $wBarang = (float) $totalPendapatan > 0 ? round(((float) $totalBarang / (float) $totalPendapatan) * 100, 2) : 0;
        $wJasa = (float) $totalPendapatan > 0 ? round(((float) $totalJasa / (float) $totalPendapatan) * 100, 2) : 0;
    @endphp

    <section class="lap-summary">
        <div class="sum-main">
            <small>Total Pendapatan</small>
            <strong data-count="{{ (float) $totalPendapatan }}" data-fmt="rp">{{ $rp($totalPendapatan) }}</strong>
            <div class="sum-bar"><i style="width: {{ $wSelesai }}%"></i></div>
            <em>{{ $jumlahSelesai }} dari {{ (int) $semuaPesanan }} pesanan selesai</em>
        </div>

        <div class="sum-grid">
            <div class="sum-cell tone-ok">
                <div class="sum-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="8 12 11 15 16 9"/></svg></div>
                <div class="sum-txt">
                    <small>Pesanan Selesai</small>
                    <strong data-count="{{ (int) $jumlahSelesai }}" data-fmt="int">{{ $jumlahSelesai }}</strong>
                    <em>{{ round($wSelesai) }}% dari semua pesanan</em>
                </div>
            </div>

            <div class="sum-cell tone-warn">
                <div class="sum-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                <div class="sum-txt">
                    <small>Masih Dikerjakan</small>
                    <strong data-count="{{ (int) $jumlahBelum }}" data-fmt="int">{{ $jumlahBelum }}</strong>
                    <em>{{ round($wBelum) }}% dari semua pesanan</em>
                </div>
            </div>

            <div class="sum-cell tone-bad">
                <div class="sum-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
                <div class="sum-txt">
                    <small>Dibatalkan</small>
                    <strong data-count="{{ (int) $jumlahBatal }}" data-fmt="int">{{ $jumlahBatal }}</strong>
                    <em>{{ round($wBatal) }}% dari semua pesanan</em>
                </div>
            </div>
        </div>

        <div class="sum-foot">
            {{-- Komposisi pendapatan --}}
            <div class="foot-group">
                <span class="sum-foot-title">Komposisi pendapatan</span>

                <div class="sum-track" aria-hidden="true">
                    <i class="s-barang" style="width: {{ $wBarang }}%"></i>
                    <i class="s-jasa" style="width: {{ $wJasa }}%"></i>
                </div>

                <div class="sum-legend">
                    <span><i class="dot s-barang"></i><b>Layanan</b> {{ $rp($totalBarang) }}</span>
                    <span><i class="dot s-jasa"></i><b>Jasa</b> {{ $rp($totalJasa) }}</span>
                </div>
            </div>

            {{-- Perbandingan pesanan --}}
            <div class="foot-group">
                <span class="sum-foot-title">Perbandingan pesanan</span>

                <div class="sum-track" aria-hidden="true">
                    <i class="seg-ok" style="width: {{ $wSelesai }}%"></i>
                    <i class="seg-warn" style="width: {{ $wBelum }}%"></i>
                    <i class="seg-bad" style="width: {{ $wBatal }}%"></i>
                </div>

                <div class="sum-legend">
                    @if($semuaPesanan > 0)
                        <span><i class="dot seg-ok"></i><b>Selesai</b> {{ $jumlahSelesai }}</span>
                        <span><i class="dot seg-warn"></i><b>Dikerjakan</b> {{ $jumlahBelum }}</span>
                        <span><i class="dot seg-bad"></i><b>Batal</b> {{ $jumlahBatal }}</span>
                    @else
                        <span>Belum ada pesanan pada periode ini.</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- REKAP PENDAPATAN --}}
    <section class="panel rekap-wrap">
        <div class="panel-header">
            <div class="panel-title">Rekap Pendapatan</div>
        </div>

        <div class="rekap-tabs">
            @foreach($rekapList as $i => $r)
                <button type="button" class="rekap-tab" aria-expanded="false" aria-controls="rekap-pane-{{ $i }}">
                    <span>{{ $r['judul'] }}</span>
                    <b>{{ $r['data']->count() }}</b>
                </button>
            @endforeach
        </div>

        @foreach($rekapList as $i => $r)
            <div class="rekap-pane" id="rekap-pane-{{ $i }}" hidden>
                @if($r['data']->isEmpty())
                    <div class="empty-state">Belum ada data pada periode ini.</div>
                @else
                    @php
                        $infoIdx = [0 => [4, 5], 1 => [3, 5], 2 => [3, 4]][$i];
                        $infoLbl = [0 => ['Mekanik', 'Metode'], 1 => ['Layanan', 'Metode'], 2 => ['Layanan', 'Mekanik']][$i];
                        $kolDikerjakan = $i === 1 && $r['data']->contains(fn ($x) => isset($x['dikerjakan']));
                        $kolDibatalkan = $i === 1 && $r['data']->contains(fn ($x) => isset($x['dibatalkan']));
                        $kolSpan = 5 + ($i === 1 ? 2 + ($kolDikerjakan ? 1 : 0) + ($kolDibatalkan ? 1 : 0) : 0);

                        // Hitung sekali untuk setiap baris rekap
                        $rkInfo = [];

                        foreach ($r['data'] as $k => $row) {
                            $transaksiItem = $rincianPerRekap[$i][$rekapKunci($row['nama'])] ?? [];
                            $jml = count($transaksiItem);
                            $terbanyak = null;

                            if ($i === 1 && $jml > 0) {
                                $hitung = collect($transaksiItem)->countBy(fn ($t) => $t[3])->sortDesc();
                                $nilai = $hitung->values();
                                $terbanyak = ($nilai->count() > 1 && $nilai[0] === $nilai[1])
                                    ? 'Beberapa layanan'
                                    : $hitung->keys()->first() . ' (' . $nilai[0] . 'x)';
                            }

                            $rkInfo[$k] = ['trx' => $transaksiItem, 'jml' => $jml, 'terbanyak' => $terbanyak];
                        }
                    @endphp

                    <div class="rekap-tablewrap">
                        <table class="rekap-table">
                            <thead>
                                <tr>
                                    <th class="c-no">No</th>
                                    <th>{{ $r['kolom'] }}</th>
                                    <th class="num">Pesanan</th>
                                    @if($i === 1)
                                        <th class="num">Selesai</th>
                                        @if($kolDikerjakan)<th class="num">Dikerjakan</th>@endif
                                        @if($kolDibatalkan)<th class="num">Dibatalkan</th>@endif
                                        <th>Layanan Terbanyak</th>
                                    @endif
                                    <th class="num">Total</th>
                                    <th class="c-arrow"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($r['data'] as $k => $row)
                                    @php $inf = $rkInfo[$k]; @endphp

                                    <tr class="rk-row {{ $k >= 5 ? 'is-extra' : '' }}" tabindex="0" aria-expanded="false">
                                        <td class="c-no">{{ $k + 1 }}</td>
                                        <td class="c-name">{{ $row['nama'] }}</td>
                                        <td class="num c-pesanan">{{ number_format($row['jumlah']) }}</td>
                                        @if($i === 1)
                                            <td class="num">{{ $inf['jml'] }}</td>
                                            @if($kolDikerjakan)<td class="num">{{ (int) ($row['dikerjakan'] ?? 0) }}</td>@endif
                                            @if($kolDibatalkan)<td class="num">{{ (int) ($row['dibatalkan'] ?? 0) }}</td>@endif
                                            <td>{{ $inf['terbanyak'] ?? '-' }}</td>
                                        @endif
                                        <td class="num c-total">{{ $rp($row['total']) }}</td>
                                        <td class="c-arrow"><span class="rr-arrow" aria-hidden="true"></span></td>
                                    </tr>

                                    <tr class="rk-detail {{ $k >= 5 ? 'is-extra' : '' }}" hidden>
                                        <td colspan="{{ $kolSpan }}" class="rk-detail-cell">
                                            @if($inf['jml'] === 0)
                                                <div class="rd-empty">Belum ada transaksi selesai untuk {{ $row['nama'] }} pada periode ini.</div>
                                            @else
                                                <div class="rd-wrap">
                                                    <table class="rd-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Tanggal</th>
                                                                <th>Pelanggan</th>
                                                                <th>{{ $infoLbl[0] }}</th>
                                                                <th>{{ $infoLbl[1] }}</th>
                                                                <th class="num">Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($inf['trx'] as $t)
                                                                <tr>
                                                                    <td>{{ $t[1] }}</td>
                                                                    <td>{{ $t[2] }}</td>
                                                                    <td>{{ $t[$infoIdx[0]] }}</td>
                                                                    <td>{{ $t[$infoIdx[1]] }}</td>
                                                                    <td class="num rd-total">{{ $t[8] }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($r['data']->count() > 5)
                        <button type="button" class="rekap-more" data-total="{{ $r['data']->count() }}">Lihat semua ({{ $r['data']->count() }})</button>
                    @endif
                @endif
            </div>
        @endforeach
    </section>

    {{-- RINCIAN TRANSAKSI --}}
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">Rincian Transaksi Selesai</div>

            <span class="panel-tag">{{ $selesai->count() }} Transaksi</span>
        </div>

        @if($selesai->isEmpty())
            <div class="empty-state">Belum ada pesanan selesai pada periode ini.</div>
        @else
            <div class="table-wrapper">
                <table id="tabelLaporan" class="lap-table display">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Layanan Servis</th>
                            <th>Mekanik</th>
                            <th>Metode</th>
                            <th>Biaya Layanan</th>
                            <th>Biaya Jasa</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($selesai as $b)
                            @php
                                $tgl = $b->tanggal_booking
                                    ? \Carbon\Carbon::parse($b->tanggal_booking)
                                    : null;

                                $metode = $b->metode_pembayaran ?: '-';

                                if (in_array(strtolower($metode), [
                                    'tunai',
                                    'tunai / bayar di kasir',
                                    'tunai (bayar di kasir)'
                                ])) {
                                    $metode = 'Tunai (bayar di kasir)';
                                }
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td data-order="{{ $tgl?->format('Y-m-d') }}">
                                    {{ $tgl?->format('d M Y') ?? '-' }}
                                </td>

                                <td class="col-wrap">
                                    {{ $b->nama_pelanggan ?? $b->user?->name ?? 'Pelanggan' }}
                                </td>

                                <td class="col-wrap">
                                    {{ $b->service?->nama_servis ?? $b->jenis_servis ?? '-' }}
                                </td>

                                <td>{{ $b->mechanic?->nama_mekanik ?? 'Belum dipilih' }}</td>

                                <td>{{ $metode }}</td>

                                <td data-order="{{ (float) ($b->harga_barang ?? 0) }}">
                                    {{ $rp($b->harga_barang ?? 0) }}
                                </td>

                                <td data-order="{{ (float) ($b->biaya_jasa ?? 0) }}">
                                    {{ $rp($b->biaya_jasa ?? 0) }}
                                </td>

                                <td data-order="{{ (float) ($b->harga ?? 0) }}">
                                    <span class="lap-total">{{ $rp($b->harga ?? 0) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- LEMBAR REKAP CETAK --}}
    <template id="tplRekap">
        <div class="sheet">
            <div class="kop">
                <h1>Bengkel Royal Motor</h1>
                <p>Servis Motor, Solusi Perjalananmu</p>
            </div>

            <h2>Laporan Pendapatan Servis</h2>

            <p class="sub">
                Periode {{ $labelPeriode }}
                &middot;
                Dicetak {{ now()->locale('id')->translatedFormat('j F Y') }}
            </p>

            <h3>Ringkasan</h3>

            <table>
                <tbody>
                    <tr>
                        <td>Total Pendapatan</td>
                        <td class="num"><strong>{{ $rp($totalPendapatan) }}</strong></td>
                    </tr>
                    <tr>
                        <td>Pendapatan Layanan</td>
                        <td class="num">{{ $rp($totalBarang) }}</td>
                    </tr>
                    <tr>
                        <td>Pendapatan Jasa</td>
                        <td class="num">{{ $rp($totalJasa) }}</td>
                    </tr>
                    <tr>
                        <td>Pesanan Selesai</td>
                        <td class="num">{{ $jumlahSelesai }}</td>
                    </tr>
                    <tr>
                        <td>Pesanan Masih Dikerjakan</td>
                        <td class="num">{{ $jumlahBelum }}</td>
                    </tr>
                    <tr>
                        <td>Pesanan Ditolak / Dibatalkan</td>
                        <td class="num">{{ $jumlahBatal }}</td>
                    </tr>
                </tbody>
            </table>

            @foreach($rekapList as $r)
                <h3>{{ $r['judul'] }}</h3>

                @if($r['data']->isEmpty())
                    <p class="kosong">Belum ada data pada periode ini.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>{{ $r['kolom'] }}</th>
                                <th class="num">Pesanan</th>
                                <th class="num">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($r['data'] as $row)
                                <tr>
                                    <td>{{ $row['nama'] }}</td>
                                    <td class="num">{{ $row['jumlah'] }}</td>
                                    <td class="num">{{ $rp($row['total']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endforeach

            <div class="rincian-block">
                <h3>Rincian Transaksi Selesai</h3>

                @if($rincianRows->isEmpty())
                    <p class="kosong">Belum ada pesanan selesai pada periode ini.</p>
                @else
                    <table class="kecil">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Mekanik</th>
                                <th>Metode</th>
                                <th class="num">Biaya Layanan</th>
                                <th class="num">Biaya Jasa</th>
                                <th class="num">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rincianRows as $row)
                                <tr>
                                    @foreach($row as $i => $cell)
                                        <td class="{{ $i >= 6 ? 'num' : '' }}">
                                            {{ $cell }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="ttd">
                <div>
                    <p>Pemilik Bengkel</p>
                    <div class="garis"></div>
                </div>
            </div>

            <p class="catatan">
                Pendapatan dihitung dari pesanan berstatus Selesai.
                Dicetak oleh {{ auth()->user()->name ?? 'Admin' }}.
            </p>
        </div>
    </template>

</div>
@endsection

@push('scripts')
<script>
/* Chip periode: geser otomatis ke yang aktif */
(function () {
    const box = document.getElementById('periodPresets');
    if (!box) return;

    const aktif = box.querySelector('.chip.is-active');
    if (!aktif) return;

    box.scrollLeft = aktif.offsetLeft - (box.clientWidth - aktif.offsetWidth) / 2;
})();

/* Animasi angka ringkasan */
(function () {
    const els = document.querySelectorAll('[data-count]');
    if (!els.length) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fmt = new Intl.NumberFormat('id-ID');

    function tampil(el, v) {
        const t = fmt.format(Math.round(v));
        el.textContent = el.dataset.fmt === 'rp' ? 'Rp' + t : t;
    }

    els.forEach(function (el) {
        const target = parseFloat(el.dataset.count) || 0;

        if (reduce || target === 0) {
            tampil(el, target);
            return;
        }

        const dur = 900;
        const t0 = performance.now();

        function step(now) {
            const p = Math.min(1, (now - t0) / dur);
            tampil(el, target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        }

        tampil(el, 0);
        requestAnimationFrame(step);
    });
})();

/* Data laporan */
const LAP_DATA = @json($pdfData);

(function () {
    function loadScript(src, callback) {
        const script = document.createElement('script');

        script.src = src;
        script.onload = callback;

        script.onerror = function () {
            console.error('Gagal memuat:', src);
        };

        document.body.appendChild(script);
    }

    function chain(list, done) {
        if (!list.length) {
            done();
            return;
        }

        loadScript(list[0], function () {
            chain(list.slice(1), done);
        });
    }

    const optRincian = document.getElementById('optRincian');

    function sertakanRincian() {
        return !!(optRincian && optRincian.checked);
    }

    /* ---------- Cetak ---------- */
    const cssCetak =
        '@@page { size: A4; margin: 16mm; }' +
        '* { box-sizing: border-box; }' +
        'body { margin: 0; color: #111; font-family: Arial, Helvetica, sans-serif; font-size: 12px; }' +
        '.kop { padding-bottom: 8px; border-bottom: 3px double #111; text-align: center; }' +
        '.kop h1 { margin: 0; font-size: 20px; }' +
        '.kop p { margin: 3px 0 0; color: #444; font-size: 11px; }' +
        'h2 { margin: 14px 0 2px; font-size: 15px; text-align: center; }' +
        '.sub { margin: 0 0 12px; color: #444; text-align: center; }' +
        'h3 { margin: 14px 0 5px; font-size: 12px; text-transform: uppercase; letter-spacing: .4px; }' +
        'table { width: 100%; border-collapse: collapse; }' +
        'th, td { padding: 5px 8px; border: 1px solid #999; text-align: left; font-size: 12px; }' +
        'th { background: #e9edf5; }' +
        'table.kecil th, table.kecil td { padding: 3px 5px; font-size: 10px; }' +
        '.num { text-align: right; white-space: nowrap; }' +
        '.kosong { margin: 0; color: #666; font-style: italic; }' +
        '.rincian-block { page-break-before: always; }' +
        '.ttd { display: flex; justify-content: flex-end; margin-top: 28px; page-break-inside: avoid; }' +
        '.ttd > div { width: 200px; text-align: center; }' +
        '.ttd p { margin: 0 0 56px; }' +
        '.garis { border-top: 1px solid #111; }' +
        '.catatan { margin-top: 18px; color: #666; font-size: 10px; }';

    document.getElementById('cetakRekap').addEventListener('click', function () {
        const tpl = document.getElementById('tplRekap');
        const wrap = document.createElement('div');

        wrap.innerHTML = tpl.innerHTML;

        if (!sertakanRincian()) {
            wrap.querySelectorAll('.rincian-block').forEach(function (el) {
                el.remove();
            });
        }

        const w = window.open('', '_blank', 'width=900,height=1000');

        if (!w) {
            alert('Izinkan pop-up di browser untuk mencetak laporan.');
            return;
        }

        w.document.write(
            '<!DOCTYPE html><html lang="id"><head>' +
            '<meta charset="UTF-8">' +
            '<title>Laporan Bengkel Royal Motor</title>' +
            '<style>' + cssCetak + '</style>' +
            '</head><body>' +
            wrap.innerHTML +
            '</body></html>'
        );

        w.document.close();
        w.focus();

        setTimeout(function () {
            w.print();
        }, 300);
    });

    /* ---------- PDF ---------- */
    function bangunPdf(denganRincian) {
        const D = LAP_DATA;

        const garis = {
            hLineColor: function () { return '#C9D3E6'; },
            vLineColor: function () { return '#C9D3E6'; },
            hLineWidth: function () { return 0.5; },
            vLineWidth: function () { return 0.5; },
            paddingTop: function () { return 4; },
            paddingBottom: function () { return 4; }
        };

        function tabel(kepala, baris, lebar, kanan, ukuran) {
            ukuran = ukuran || 9;

            const head = kepala.map(function (h, i) {
                return {
                    text: h,
                    bold: true,
                    color: '#20345C',
                    fillColor: '#E8EDF8',
                    fontSize: ukuran,
                    alignment: kanan.indexOf(i) > -1 ? 'right' : 'left'
                };
            });

            const body = baris.map(function (row) {
                return row.map(function (cell, i) {
                    return {
                        text: String(cell),
                        fontSize: ukuran,
                        alignment: kanan.indexOf(i) > -1 ? 'right' : 'left'
                    };
                });
            });

            return {
                table: {
                    headerRows: 1,
                    widths: lebar,
                    body: [head].concat(body)
                },
                layout: garis,
                margin: [0, 0, 0, 4]
            };
        }

        function bagian(teks) {
            return {
                text: teks.toUpperCase(),
                bold: true,
                fontSize: 10,
                color: '#20345C',
                margin: [0, 12, 0, 5]
            };
        }

        const isi = [
            { text: 'Bengkel Royal Motor', alignment: 'center', bold: true, fontSize: 18 },
            { text: 'Servis Motor, Solusi Perjalananmu', alignment: 'center', fontSize: 9, color: '#555555', margin: [0, 2, 0, 6] },
            {
                canvas: [
                    { type: 'line', x1: 0, y1: 0, x2: 515, y2: 0, lineWidth: 2 },
                    { type: 'line', x1: 0, y1: 3, x2: 515, y2: 3, lineWidth: 0.7 }
                ]
            },
            { text: 'Laporan Pendapatan Servis', alignment: 'center', bold: true, fontSize: 13, margin: [0, 12, 0, 2] },
            { text: 'Periode ' + D.periode + ' | Dicetak ' + D.dicetak, alignment: 'center', fontSize: 9, color: '#555555', margin: [0, 0, 0, 4] },
            bagian('Ringkasan'),
            tabel(['Keterangan', 'Nilai'], D.ringkasan, ['*', 'auto'], [1])
        ];

        D.rekap.forEach(function (r) {
            isi.push(bagian(r.judul));

            if (!r.rows.length) {
                isi.push({ text: 'Belum ada data pada periode ini.', italics: true, fontSize: 9, color: '#777777' });
            } else {
                isi.push(tabel([r.kolom, 'Pesanan', 'Total'], r.rows, ['*', 60, 100], [1, 2]));
            }
        });

        if (denganRincian) {
            const judulRincian = bagian('Rincian Transaksi Selesai');

            judulRincian.pageBreak = 'before';
            judulRincian.margin = [0, 0, 0, 5];

            isi.push(judulRincian);

            if (!D.rincian.length) {
                isi.push({ text: 'Belum ada pesanan selesai pada periode ini.', italics: true, fontSize: 9, color: '#777777' });
            } else {
                isi.push(
                    tabel(
                        ['No', 'Tanggal', 'Pelanggan', 'Layanan', 'Mekanik', 'Metode', 'Biaya Layanan', 'Biaya Jasa', 'Total'],
                        D.rincian,
                        [18, 52, 56, '*', 50, 58, 46, 42, 50],
                        [6, 7, 8],
                        7.5
                    )
                );
            }
        }

        isi.push({
            columns: [
                { width: '*', text: '' },
                {
                    width: 170,
                    stack: [
                        { text: 'Pemilik Bengkel', alignment: 'center', fontSize: 10 },
                        {
                            canvas: [{ type: 'line', x1: 0, y1: 0, x2: 170, y2: 0, lineWidth: 0.8 }],
                            margin: [0, 60, 0, 0]
                        }
                    ]
                }
            ],
            margin: [0, 30, 0, 0],
            unbreakable: true
        });

        return {
            pageSize: 'A4',
            pageMargins: [40, 40, 40, 50],
            content: isi,

            footer: function (page, pages) {
                return {
                    columns: [
                        { text: 'Dicetak oleh ' + D.oleh, fontSize: 8, color: '#777777', margin: [40, 0, 0, 0] },
                        { text: 'Halaman ' + page + ' dari ' + pages, alignment: 'right', fontSize: 8, color: '#777777', margin: [0, 0, 40, 0] }
                    ]
                };
            }
        };
    }

    function pastikanPdf(callback) {
        if (window.pdfMake && window.pdfMake.vfs) {
            callback();
            return;
        }

        chain([
            'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js',
            'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js'
        ], callback);
    }

    document.getElementById('unduhPdf').addEventListener('click', function () {
        const tombol = this;

        tombol.disabled = true;
        tombol.textContent = 'Menyiapkan...';

        pastikanPdf(function () {
            window.pdfMake
                .createPdf(bangunPdf(sertakanRincian()))
                .download('Laporan Bengkel Royal Motor (' + LAP_DATA.periode + ').pdf');

            tombol.disabled = false;
            tombol.textContent = 'Unduh PDF';
        });
    });

    /* ---------- Rekap: tab kategori (klik lagi untuk menutup) ---------- */
    (function () {
        const tabs = Array.from(document.querySelectorAll('.rekap-tab'));
        const panes = Array.from(document.querySelectorAll('.rekap-pane'));

        if (!tabs.length) return;

        function setAktif(idx) {
            tabs.forEach(function (t, i) {
                const on = i === idx;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-expanded', on ? 'true' : 'false');
            });

            panes.forEach(function (p, i) { p.hidden = i !== idx; });
        }

        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () {
                setAktif(tab.classList.contains('is-active') ? -1 : i);
            });
        });

        setAktif(0);
    })();

    /* ---------- Rekap: klik baris untuk buka / tutup rincian ---------- */
    document.querySelectorAll('.rk-row').forEach(function (row) {
        const detail = row.nextElementSibling;

        if (!detail || !detail.classList.contains('rk-detail')) return;

        function toggle() {
            const buka = detail.hidden;

            detail.hidden = !buka;
            row.classList.toggle('is-open', buka);
            row.setAttribute('aria-expanded', buka ? 'true' : 'false');
        }

        row.addEventListener('click', toggle);

        row.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggle();
            }
        });
    });

    /* ---------- Rekap: tampilkan semua baris ---------- */
    document.querySelectorAll('.rekap-more').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const pane = tombol.closest('.rekap-pane');
            const tabel = pane ? pane.querySelector('.rekap-table') : null;

            if (!tabel) return;

            const terbuka = tabel.classList.toggle('show-all');

            tombol.textContent = terbuka
                ? 'Tampilkan lebih sedikit'
                : 'Lihat semua (' + tombol.dataset.total + ')';
        });
    });

@if(!$selesai->isEmpty())
    /* ---------- DataTables: Atur Kolom ---------- */
    function initTable() {
        if (!window.jQuery || !jQuery.fn.DataTable) {
            return;
        }

        const table = jQuery('#tabelLaporan').DataTable({
            dom:
                "<'lap-dt-top'<'lap-dt-btns'><'lap-dt-search'f>>" +
                "rt" +
                "<'lap-dt-bottom'<'lap-dt-info'i><'lap-dt-page'p>>",

            stateSave: false,
            pageLength: 5,
            pagingType: 'simple_numbers',
            order: [],
            autoWidth: false,

            columnDefs: [
                { targets: 0, width: '40px' }
            ],

            language: {
                search: 'Cari:',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ transaksi',
                infoEmpty: 'Belum ada data',
                infoFiltered: '(dari total _MAX_ data)',
                zeroRecords: 'Transaksi tidak ditemukan',
                paginate: {
                    previous: 'Sebelumnya',
                    next: 'Berikutnya'
                }
            }
        });

        const manager = document.createElement('div');
        manager.className = 'column-manager';

        const managerButton = document.createElement('button');
        managerButton.type = 'button';
        managerButton.className = 'column-manager-button';
        managerButton.textContent = 'Atur Kolom';

        const menu = document.createElement('div');
        menu.className = 'column-manager-menu';

        const menuTitle = document.createElement('div');
        menuTitle.className = 'column-manager-title';
        menuTitle.textContent = 'Tampilkan / Sembunyikan Kolom';

        menu.appendChild(menuTitle);

        [
            'No', 'Tanggal', 'Pelanggan', 'Layanan Servis', 'Mekanik',
            'Metode', 'Biaya Layanan', 'Biaya Jasa', 'Total'
        ].forEach(function (name, index) {
            const label = document.createElement('label');
            label.className = 'column-option';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.checked = table.column(index).visible();

            checkbox.addEventListener('change', function () {
                table.column(index).visible(this.checked);
            });

            const text = document.createElement('span');
            text.textContent = name;

            label.appendChild(checkbox);
            label.appendChild(text);

            menu.appendChild(label);
        });

        manager.appendChild(managerButton);
        manager.appendChild(menu);

        document.querySelector('.lap-dt-btns').appendChild(manager);

        managerButton.addEventListener('click', function (event) {
            event.stopPropagation();
            menu.classList.toggle('show');
        });

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function (event) {
            if (!manager.contains(event.target)) {
                menu.classList.remove('show');
            }
        });
    }

    function start() {
        chain([
            'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js'
        ], initTable);
    }

    if (window.jQuery) {
        start();
    } else {
        loadScript('https://code.jquery.com/jquery-3.7.1.min.js', start);
    }
@endif
})();
</script>
@endpush