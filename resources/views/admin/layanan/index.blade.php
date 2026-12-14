@extends('admin.layouts.app')

@section('title', 'Kelola Layanan & Harga')

@push('styles')
<style>
.svc-page, .svc-page * { box-sizing: border-box; }

.svc-page {
    --brand: #e07f2e;
    --brand-hover: #cc6f20;
    --brand-dark: #9c5019;
    --brand-soft: #fef5ec;
    --brand-border: #f7d8bb;
    --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    width: 100%;
    min-width: 0;
    color: #1e293b;
}

.svc-page button,
.svc-page input,
.svc-page select { font-family: inherit; }

/* Kartu */
.svc-panel {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(120,70,20,.05);
}

.svc-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 14px 20px;
    background: #fdfaf7;
    border-bottom: 1px solid var(--line);
    border-radius: 12px 12px 0 0;
}

.svc-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
}

.svc-sub {
    margin: 2px 0 0;
    color: #7b879b;
    font-size: 12.5px;
}

/* Tombol */
.svc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 36px;
    padding: 7px 16px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: transform .15s ease, background .15s ease, border-color .15s ease;
}

.svc-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.svc-btn-main {
    color: #fff;
    background: var(--brand);
    border-color: var(--brand);
    box-shadow: 0 5px 14px rgba(224,127,46,.28);
}

.svc-btn-main:hover {
    color: #fff;
    background: var(--brand-hover);
    transform: translateY(-1px);
}

.svc-btn-reset {
    display: inline-flex;
    color: #b42318;
    background: #fff;
    border-color: #f3c9c6;
}

.svc-btn-reset:hover {
    background: #fdeeee;
}

/* Toolbar */
.svc-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 14px 20px 0;
}

.svc-select {
    height: 36px;
    padding: 0 30px 0 12px;
    color: #536682;
    background: #fff;
    border: 1px solid #e8dfd5;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    outline: none;
    cursor: pointer;
    transition: border-color .15s, box-shadow .15s;
}

.svc-select:focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 4px var(--brand-ring);
}

.svc-select.aktif {
    color: var(--brand-dark);
    background-color: var(--brand-soft);
    border-color: var(--brand);
}

/* Pencarian */
.svc-search {
    position: relative;
    width: 260px;
    max-width: 100%;
    margin-left: auto;
}

.svc-search input {
    display: block;
    width: 100%;
    height: 36px;
    padding: 0 42px 0 12px;
    color: #243653;
    background: #fdfaf7;
    border: 1px solid #e8dfd5;
    border-radius: 9px;
    font-size: 13px;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
}

.svc-search input:focus {
    background: #fff;
    border-color: var(--brand);
    box-shadow: 0 0 0 4px var(--brand-ring);
}

.svc-search button {
    position: absolute;
    top: 3px;
    right: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    padding: 0;
    background: var(--brand);
    border: 0;
    border-radius: 7px;
    cursor: pointer;
}

.svc-search button:hover { background: var(--brand-hover); }

.svc-search svg {
    width: 15px;
    height: 15px;
    stroke: #fff;
    fill: none;
    stroke-width: 2.4;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Atur kolom */
.svc-col { position: relative; }

.svc-col-menu {
    display: none;
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    z-index: 1000;
    width: 230px;
    padding: 6px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 10px;
    box-shadow: 0 10px 26px rgba(120,70,20,.14);
}

.svc-col-menu.show { display: block; }

.svc-col-menu b {
    display: block;
    padding: 4px 6px 8px;
    border-bottom: 1px solid #f0e8de;
    font-size: 12px;
}

.svc-col-menu label {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 6px;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
}

.svc-col-menu label:hover { background: var(--brand-soft); }
.svc-col-menu input { accent-color: var(--brand); }

/* Tabel */
.svc-wrap {
    padding: 14px 20px 0;
    overflow-x: auto;
}

.svc-table {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid var(--line);
}

.svc-table th {
    padding: 11px 10px;
    color: #8a4516;
    background: var(--brand-soft);
    border: 1px solid var(--brand-border);
    font-size: 13px;
    font-weight: 700;
    text-align: left;
    white-space: nowrap;
}

.svc-table td {
    padding: 10px;
    border: 1px solid #f0e8de;
    font-size: 13px;
    vertical-align: middle;
    white-space: nowrap;
}

.svc-table tbody tr:hover td { background: #fffaf4; }

.svc-table .wrap {
    min-width: 150px;
    white-space: normal;
}

.svc-table .desk {
    min-width: 200px;
    color: #475569;
}

.svc-table .center { text-align: center; }
.svc-table .num { text-align: right; }
.svc-table td b { display: block; }

.svc-table td small {
    color: #7b879b;
    font-size: 11px;
}

.svc-total {
    color: var(--brand-dark);
    font-weight: 700;
}

.svc-table .svc-empty {
    padding: 30px;
    color: #64748b;
    text-align: center;
    white-space: normal;
}

/* Pengurutan */
.svc-table th.urut {
    position: relative;
    padding-right: 26px;
    cursor: pointer;
    user-select: none;
    transition: background .15s;
}

.svc-table th.urut:hover { background: #fbe9d6; }

.svc-table th.urut:focus-visible {
    outline: 0;
    box-shadow: inset 0 0 0 2px var(--brand);
}

.svc-table th .arr {
    position: absolute;
    top: 50%;
    right: 9px;
    display: flex;
    flex-direction: column;
    gap: 1px;
    transform: translateY(-50%);
    line-height: 1;
    pointer-events: none;
}

.svc-table th .arr i {
    font-style: normal;
    font-size: 9px;
    color: #dcc3ab;
}

.svc-table th[aria-sort="ascending"] .arr .up,
.svc-table th[aria-sort="descending"] .arr .dn {
    color: var(--brand);
}

/* Kolom aksi */
.svc-table th.aksi,
.svc-table td.aksi {
    position: sticky;
    right: 0;
    z-index: 1;
    box-shadow: -6px 0 8px -6px rgba(120,70,20,.15);
}

.svc-table td.aksi { background: #fff; }

.svc-table tbody tr:hover td.aksi { background: #fffaf4; }

.svc-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    color: #1f4f8a;
    background: #eaf3fd;
    border: 1px solid #c6dcf5;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.svc-pill::before {
    content: "";
    width: 6px;
    height: 6px;
    background: currentColor;
    border-radius: 50%;
}

/* Foto */
.svc-thumb {
    display: block;
    width: 56px;
    height: 42px;
    margin: 0 auto;
    object-fit: cover;
    border: 1px solid var(--brand-border);
    border-radius: 8px;
    cursor: zoom-in;
}

.svc-thumb-kosong {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #d9a877;
    background: #fdf3e8;
    cursor: default;
}

/* Tombol aksi */
.svc-aksi {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.svc-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
    color: #6b7280;
    background: #fff;
    border: 1px solid #e8dfd5;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    transition: background .15s, border-color .15s;
}

.svc-icon:hover {
    color: var(--brand-dark);
    background: var(--brand-soft);
    border-color: var(--brand-border);
}

.svc-icon.is-hapus,
.svc-icon.is-hapus:hover { color: #dc3545; }

.svc-icon.is-hapus:hover {
    background: #fdeeee;
    border-color: #f3c9c6;
}

.svc-icon svg {
    width: 16px;
    height: 16px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Informasi dan pagination */
.svc-foot {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 20px 16px;
    font-size: 13px;
    color: #475569;
}

.svc-pager { display: flex; }

.svc-pg {
    display: inline-flex;
    align-items: center;
    min-height: 34px;
    padding: 0 14px;
    margin-left: -1px;
    color: #495057;
    background: #fff;
    border: 1px solid #e0d6ca;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.svc-pg:first-child {
    margin-left: 0;
    border-radius: 8px 0 0 8px;
}

.svc-pg:last-child { border-radius: 0 8px 8px 0; }

.svc-pg:hover:not(:disabled):not(.on) {
    background: var(--brand-soft);
}

.svc-pg.on {
    color: #fff;
    background: var(--brand);
    border-color: var(--brand);
    cursor: default;
}

.svc-pg:disabled {
    color: #adb5bd;
    background: #f8f9fa;
    cursor: default;
}

.svc-empty {
    padding: 40px 15px;
    color: #6c757d;
    font-size: 13px;
    text-align: center;
}

/* Modal hapus */
.svc-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2200;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15,23,42,.55);
}

.svc-modal.show { display: flex; }

.svc-box {
    width: 100%;
    max-width: 390px;
    padding: 22px 20px 18px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 24px 70px rgba(0,0,0,.3);
}

.svc-box h4 {
    margin: 0 0 8px;
    font-size: 16px;
    font-weight: 800;
}

.svc-box p {
    margin: 0 0 18px;
    color: #6c757d;
    font-size: 14px;
    line-height: 1.7;
}

.svc-box-btns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.svc-box-btns button {
    min-height: 42px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

.svc-box-btns .batal {
    color: #536682;
    background: #fff;
    border: 1px solid #e8dfd5;
}

.svc-box-btns .batal:hover { background: var(--brand-soft); }

.svc-box-btns .ya {
    color: #fff;
    background: #dc3545;
    border: 1px solid #dc3545;
}

.svc-box-btns .ya:hover { background: #c82333; }

.svc-box-btns .ya:disabled {
    opacity: .7;
    cursor: wait;
}

/* Foto diperbesar */
.svc-lb {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 3000;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15,23,42,.72);
}

.svc-lb.show { display: flex; }

.svc-lb-box {
    position: relative;
    width: min(520px, calc(100vw - 40px));
    height: min(520px, calc(100vh - 40px));
    overflow: hidden;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 24px 70px rgba(0,0,0,.35);
    animation: svcLbIn .2s ease;
}

.svc-lb-box img {
    display: block;
    width: 100%;
    height: 100%;
    padding: 22px;
    object-fit: contain;
}

.svc-lb-close {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    padding: 0;
    color: #536682;
    background: #fff;
    border: 1px solid #ebe3da;
    border-radius: 50%;
    box-shadow: 0 3px 10px rgba(0,0,0,.12);
    cursor: pointer;
    transition: color .15s, background .15s, border-color .15s;
}

.svc-lb-close svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.4;
    stroke-linecap: round;
}

.svc-lb-close:hover {
    color: #dc3545;
    background: #fdeeee;
    border-color: #f3c9c6;
}

.svc-lb-close:focus-visible {
    outline: 0;
    box-shadow: 0 0 0 4px rgba(224,127,46,.35);
}

@keyframes svcLbIn {
    from { opacity: 0; transform: translateY(10px) scale(.98); }
    to { opacity: 1; transform: none; }
}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    // Total harga barang dan biaya jasa.
    $totalOf = fn ($s) => (float) (($s->harga_barang ?? 0) + ($s->biaya_jasa ?? 0));

    // Alamat foto layanan.
    $fotoOf = fn ($s) => $s->gambar ? asset('storage/' . $s->gambar) : null;

    // Mengubah menit menjadi format jam.
    $waktu = function ($menit) {
        $menit = (int) $menit;

        if ($menit <= 0) return '-';
        if ($menit < 60) return $menit . ' menit';

        $sisa = $menit % 60;

        return intdiv($menit, 60) . ' jam' . ($sisa ? ' ' . $sisa . ' menit' : '');
    };

    $items = method_exists($services, 'items')
        ? collect($services->items())
        : collect($services);

    $filter = [
        'harga' => [
            'Harga',
            [
                '' => 'Semua Harga',
                'low' => 'Di bawah Rp25.000',
                'mid' => 'Rp25.000 - Rp50.000',
                'high' => 'Di atas Rp50.000'
            ]
        ],
        'waktu' => [
            'Estimasi',
            [
                '' => 'Semua Estimasi',
                'fast' => 'Sampai 30 menit',
                'mid' => '31 - 60 menit',
                'long' => 'Lebih dari 1 jam'
            ]
        ],
    ];

    $kolom = [
        'No'           => ['', ''],
        'Foto'         => ['', ''],
        'Nama Layanan' => ['nama', 'teks'],
        'Deskripsi'    => ['desk', 'teks'],
        'Harga Barang' => ['barang', 'angka'],
        'Biaya Jasa'   => ['jasa', 'angka'],
        'Total Harga'  => ['total', 'angka'],
        'Estimasi'     => ['menit', 'angka'],
    ];
@endphp

@if (session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

<div class="svc-page">
    <section class="svc-panel">

        <div class="svc-head">
            <div>
                <h3 class="svc-title">Tabel Data Seluruh Layanan</h3>
                <p class="svc-sub"></p>
            </div>

            <a href="{{ route('admin.layanan.create') }}" class="svc-btn svc-btn-main">
                <svg viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Tambah Layanan
            </a>
        </div>

        @if ($items->isEmpty())
            <div class="svc-empty">Belum ada data layanan.</div>
        @else

            <div class="svc-toolbar" id="svcToolbar">

                <div class="svc-col">
                    <button type="button" class="svc-btn svc-btn-main" id="svcColBtn">
                        Atur Kolom
                    </button>

                    <div class="svc-col-menu" id="svcColMenu">
                        <b>Tampilkan / Sembunyikan Kolom</b>

                        @foreach (array_keys($kolom) as $i => $nama)
                            <label>
                                <input type="checkbox" data-col="{{ $i }}" checked>
                                {{ $nama }}
                            </label>
                        @endforeach
                    </div>
                </div>

                @foreach ($filter as $kunci => [$label, $pilihan])
                    <select class="svc-select" data-kunci="{{ $kunci }}" aria-label="{{ $label }}">
                        @foreach ($pilihan as $nilai => $tulisan)
                            <option value="{{ $nilai }}">
                                {{ $nilai === '' ? $label . ': ' . $tulisan : $tulisan }}
                            </option>
                        @endforeach
                    </select>
                @endforeach

                <button type="button" class="svc-btn svc-btn-reset" id="svcReset">
                    Reset Filter
                </button>

                <div class="svc-search">
                    <input
                        type="search"
                        id="svcSearch"
                        placeholder="Cari layanan"
                        autocomplete="off"
                    >

                    <button type="button" id="svcCari" aria-label="Cari">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="svc-wrap">
                <table id="tabelLayanan" class="svc-table">
                    <thead>
                        <tr>
                            @foreach ($kolom as $nama => [$kunci, $tipe])
                                @if ($kunci)
                                    <th
                                        class="urut {{ in_array($kunci, ['barang', 'jasa', 'total']) ? 'num' : '' }} {{ $kunci === 'menit' ? 'center' : '' }}"
                                        data-urut="{{ $kunci }}"
                                        data-tipe="{{ $tipe }}"
                                        tabindex="0"
                                        aria-sort="none"
                                    >
                                        {{ $nama }}
                                        <span class="arr">
                                            <i class="up">▲</i>
                                            <i class="dn">▼</i>
                                        </span>
                                    </th>
                                @else
                                    <th class="{{ $nama === 'Foto' ? 'center' : '' }}">
                                        {{ $nama }}
                                    </th>
                                @endif
                            @endforeach

                            <th class="center aksi">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($items as $service)
                            @php $foto = $fotoOf($service); @endphp

                            <tr
                                data-i="{{ $loop->index }}"
                                data-nama="{{ strtolower($service->nama_servis) }}"
                                data-desk="{{ strtolower($service->deskripsi ?? '') }}"
                                data-barang="{{ (float) ($service->harga_barang ?? 0) }}"
                                data-jasa="{{ (float) ($service->biaya_jasa ?? 0) }}"
                                data-total="{{ $totalOf($service) }}"
                                data-menit="{{ (int) ($service->estimasi_waktu ?? 0) }}"
                                data-search="{{ strtolower($service->nama_servis . ' ' . ($service->deskripsi ?? '') . ' ' . $service->id) }}"
                            >

                                <td>{{ $loop->iteration }}</td>

                                <td class="center">
                                    @if ($foto)
                                        <img
                                            src="{{ $foto }}"
                                            data-zoom="{{ $foto }}"
                                            class="svc-thumb"
                                            alt="{{ $service->nama_servis }}"
                                            title="Klik untuk memperbesar"
                                            loading="lazy"
                                        >
                                    @else
                                        <span class="svc-thumb svc-thumb-kosong" title="Belum ada foto">
                                            -
                                        </span>
                                    @endif
                                </td>

                                <td class="wrap">
                                    <b>{{ $service->nama_servis }}</b>
                                    <small>ID Layanan #{{ $service->id }}</small>
                                </td>

                                <td class="wrap desk">
                                    {{ $service->deskripsi ?: '-' }}
                                </td>

                                <td class="num">{{ $rp($service->harga_barang) }}</td>
                                <td class="num">{{ $rp($service->biaya_jasa) }}</td>

                                <td class="num">
                                    <span class="svc-total">{{ $rp($totalOf($service)) }}</span>
                                </td>

                                <td class="center">
                                    <span class="svc-pill">{{ $waktu($service->estimasi_waktu) }}</span>
                                </td>

                                <td class="center aksi">
                                    <div class="svc-aksi">
                                        <a
                                            href="{{ route('admin.layanan.show', $service->id) }}"
                                            class="svc-icon"
                                            title="Detail"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </a>

                                        <a
                                            href="{{ route('admin.layanan.edit', $service->id) }}"
                                            class="svc-icon"
                                            title="Edit"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        <tr id="svcEmptyRow" style="display:none">
                            <td colspan="9" class="svc-empty">
                                Layanan tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="svc-foot">
                <div id="svcInfo"></div>
                <div class="svc-pager" id="svcPager"></div>
            </div>

        @endif
    </section>

    {{-- Konfirmasi hapus --}}
    <div id="hapusModal" class="svc-modal">
        <div class="svc-box">
            <h4>Hapus layanan?</h4>

            <p>
                Layanan <strong id="hapusNama">-</strong> akan dihapus.
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <form id="formHapus" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="svc-box-btns">
                    <button type="button" class="batal" id="hapusBatal">Batal</button>
                    <button type="submit" class="ya" id="hapusYa">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Pembesaran foto --}}
    <div class="svc-lb" id="svcLb" aria-hidden="true">
        <div class="svc-lb-box" role="dialog" aria-modal="true" aria-label="Foto layanan">
            <button type="button" class="svc-lb-close" id="svcLbTutup" aria-label="Tutup">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <line x1="6" y1="6" x2="18" y2="18"/>
                    <line x1="18" y1="6" x2="6" y2="18"/>
                </svg>
            </button>

            <img src="" alt="Foto layanan">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const $ = id => document.getElementById(id);

    /* Foto layanan */
    const lb = $('svcLb');

    document.addEventListener('click', e => {
        const foto = e.target.closest('[data-zoom]');

        if (foto) {
            lb.querySelector('img').src = foto.dataset.zoom;
            lb.classList.add('show');
            lb.setAttribute('aria-hidden', 'false');
        }

        if (e.target === lb || e.target.closest('#svcLbTutup')) {
            lb.classList.remove('show');
            lb.setAttribute('aria-hidden', 'true');
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            lb.classList.remove('show');
            lb.setAttribute('aria-hidden', 'true');
        }
    });

    /* Hapus layanan */
    const modal = $('hapusModal');
    const formHapus = $('formHapus');
    const urlHapus = "{{ route('admin.layanan.destroy', '__ID__') }}";

    const tutup = () => modal.classList.remove('show');

    document.addEventListener('click', e => {
        const tombol = e.target.closest('[data-hapus-id]');

        if (tombol) {
            $('hapusNama').textContent = tombol.dataset.hapusNama;
            formHapus.action = urlHapus.replace('__ID__', tombol.dataset.hapusId);

            $('hapusYa').disabled = false;
            $('hapusYa').textContent = 'Ya, Hapus';

            modal.classList.add('show');
        }

        if (e.target === modal || e.target.id === 'hapusBatal') {
            tutup();
        }
    });

    formHapus.addEventListener('submit', () => {
        $('hapusYa').disabled = true;
        $('hapusYa').textContent = 'Menghapus...';
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') tutup();
    });

    @if ($items->isNotEmpty())

        /* Tabel: pencarian, filter, pengurutan, dan pagination */
        const tbody = $('tabelLayanan').tBodies[0];
        const kosong = $('svcEmptyRow');
        const baris = [...tbody.rows].filter(tr => tr !== kosong);
        const judul = [...document.querySelectorAll('#tabelLayanan th.urut')];

        const PER_HALAMAN = 5;

        const f = {
            cari: '',
            harga: '',
            waktu: '',
            urut: '',
            arah: 1,
            halaman: 1
        };

        /* Aturan filter */
        const aturan = {
            harga: {
                low: t => t < 25000,
                mid: t => t >= 25000 && t <= 50000,
                high: t => t > 50000
            },
            waktu: {
                fast: m => m > 0 && m <= 30,
                mid: m => m > 30 && m <= 60,
                long: m => m > 60
            }
        };

        /* Pengurutan */
        function bandingkan(a, b) {
            if (!f.urut) {
                return a.dataset.i - b.dataset.i;
            }

            const kolomAktif = judul.find(th => th.dataset.urut === f.urut);
            const tipe = kolomAktif.dataset.tipe;

            const x = a.dataset[f.urut];
            const y = b.dataset[f.urut];

            const selisih = tipe === 'angka'
                ? Number(x) - Number(y)
                : x.localeCompare(y, 'id');

            return selisih * f.arah || a.dataset.i - b.dataset.i;
        }

        /* Menampilkan data sesuai filter */
        function tampilkan() {
            const hasil = baris
                .filter(tr =>
                    tr.dataset.search.includes(f.cari) &&
                    (!f.harga || aturan.harga[f.harga](Number(tr.dataset.total))) &&
                    (!f.waktu || aturan.waktu[f.waktu](Number(tr.dataset.menit)))
                )
                .sort(bandingkan);

            const jumlahHalaman = Math.max(
                1,
                Math.ceil(hasil.length / PER_HALAMAN)
            );

            f.halaman = Math.min(f.halaman, jumlahHalaman);

            const awal = (f.halaman - 1) * PER_HALAMAN;
            const tampil = hasil.slice(awal, awal + PER_HALAMAN);

            baris.forEach(tr => {
                tr.style.display = 'none';
            });

            tampil.forEach((tr, i) => {
                tr.style.display = '';
                tr.cells[0].textContent = awal + i + 1;
                tbody.insertBefore(tr, kosong);
            });

            kosong.style.display = hasil.length ? 'none' : '';

            $('svcInfo').textContent = hasil.length
                ? `Menampilkan ${awal + 1} sampai ${awal + tampil.length} dari ${hasil.length} layanan` +
                    (hasil.length !== baris.length
                        ? ` (dari total ${baris.length} data)`
                        : '')
                : 'Tidak ada layanan';

            $('svcPager').innerHTML =
                `<button type="button" class="svc-pg" data-go="-1" ${f.halaman <= 1 ? 'disabled' : ''}>Sebelumnya</button>` +
                `<span class="svc-pg on">${f.halaman}</span>` +
                `<button type="button" class="svc-pg" data-go="1" ${f.halaman >= jumlahHalaman ? 'disabled' : ''}>Berikutnya</button>`;

            $('svcReset').classList.toggle(
                'show',
                !!(f.cari || f.harga || f.waktu || f.urut)
            );
        }

        /* Panah pengurutan */
        function perbaruiPanah() {
            judul.forEach(th => {
                const aktif = th.dataset.urut === f.urut;

                th.setAttribute(
                    'aria-sort',
                    aktif
                        ? (f.arah === 1 ? 'ascending' : 'descending')
                        : 'none'
                );
            });
        }

        function urutkan(th) {
            const kunci = th.dataset.urut;

            f.arah = (f.urut === kunci && f.arah === 1) ? -1 : 1;
            f.urut = kunci;
            f.halaman = 1;

            perbaruiPanah();
            tampilkan();
        }

        judul.forEach(th => {
            th.addEventListener('click', () => urutkan(th));

            th.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    urutkan(th);
                }
            });
        });

        /* PENCARIAN MANUAL */
        const cari = () => {
            f.cari = $('svcSearch').value.toLowerCase().trim();
            f.halaman = 1;
            tampilkan();
        };

        // Pencarian hanya berjalan ketika ikon diklik.
        $('svcCari').addEventListener('click', cari);

        // Enter juga menjalankan pencarian.
        $('svcSearch').addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                cari();
            }
        });

        // Tidak menggunakan event input, sehingga mengetik tidak langsung memfilter data.

        /* Filter harga dan estimasi */
        document.querySelectorAll('.svc-select').forEach(pilihan => {
            pilihan.addEventListener('change', () => {
                f[pilihan.dataset.kunci] = pilihan.value;
                f.halaman = 1;

                pilihan.classList.toggle('aktif', !!pilihan.value);

                tampilkan();
            });
        });

        /* Reset pencarian, filter, dan pengurutan */
        $('svcReset').addEventListener('click', () => {
            Object.assign(f, {
                cari: '',
                harga: '',
                waktu: '',
                urut: '',
                arah: 1,
                halaman: 1
            });

            $('svcSearch').value = '';

            document.querySelectorAll('.svc-select').forEach(pilihan => {
                pilihan.value = '';
                pilihan.classList.remove('aktif');
            });

            perbaruiPanah();
            tampilkan();
        });

        /* Pagination */
        $('svcPager').addEventListener('click', e => {
            const tombol = e.target.closest('[data-go]');

            if (tombol && !tombol.disabled) {
                f.halaman += Number(tombol.dataset.go);
                tampilkan();
            }
        });

        /* Atur kolom */
        const menu = $('svcColMenu');

        $('svcColBtn').addEventListener('click', e => {
            e.stopPropagation();
            menu.classList.toggle('show');
        });

        document.addEventListener('click', e => {
            if (!menu.contains(e.target)) {
                menu.classList.remove('show');
            }
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                menu.classList.remove('show');
            }
        });

        menu.addEventListener('change', e => {
            const checkbox = e.target.closest('input[data-col]');

            if (!checkbox) return;

            const indeks = Number(checkbox.dataset.col);

            [...$('tabelLayanan').rows].forEach(tr => {
                if (tr !== kosong && tr.cells[indeks]) {
                    tr.cells[indeks].style.display = checkbox.checked ? '' : 'none';
                }
            });
        });

        // Tampilan awal.
        tampilkan();

    @endif
})();
</script>
@endpush