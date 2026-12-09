@extends('admin.layouts.app')

@section('title', 'Pembayaran')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<style>
.pay-page, .pay-page * { box-sizing: border-box; }
.pay-page {
    --brand: #e07f2e; --soft: #fef5ec; --border: #f7d8bb; --line: #ebe3da; --brand-dark: #9c5019;
    display: flex; flex-direction: column; gap: 14px;
    width: 100%; min-width: 0; color: #1e293b;
}
.pay-page [hidden] { display: none !important; }

/* Ringkasan: satu panel (kartu utama + 3 kotak gradasi), isi rata tengah */
.pay-page .sum { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); }
.pay-page .sum-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 14px 16px; color: #fff; text-align: center; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.pay-page .sum-main small { display: block; color: rgba(255,255,255,.88); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.pay-page .sum-main strong { display: block; margin-top: 1px; font-size: 26px; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.25); overflow-wrap: anywhere; }
.pay-page .sum-main em { margin-top: 2px; color: rgba(255,255,255,.9); font-size: 11px; font-style: normal; font-weight: 600; }
.pay-page .sum-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }
.pay-page .sum-cell { display: flex; align-items: center; justify-content: center; gap: 10px; min-width: 0; padding: 14px 12px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); }
.pay-page .ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.pay-page .ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.pay-page .txt { min-width: 0; text-align: center; }
.pay-page .sum-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.pay-page .sum-cell strong { display: block; margin-top: 1px; font-size: 18px; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.28); overflow-wrap: anywhere; }
.pay-page .sum-cell em { display: block; margin-top: 1px; color: rgba(255,255,255,.85); font-size: 11px; font-style: normal; }
.pay-page .t-ok   { --g1: #2a8a58; --g2: #40a66f; }
.pay-page .t-warn { --g1: #c98a2a; --g2: #dda245; }
.pay-page .t-info { --g1: #3a6fb5; --g2: #548bcd; }

/* Panel (overflow visible supaya menu Atur Kolom tidak terpotong) */
.pay-page .panel { overflow: visible; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.pay-page .panel-header { padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.pay-page .panel-title { font-size: 16px; font-weight: 800; }
.pay-page .panel-sub { margin-top: 3px; color: #7b879b; font-size: 12.5px; line-height: 1.6; }
.pay-page .empty-state { padding: 44px 15px; color: #7b879b; text-align: center; font-size: 13px; }

/* Baris Atur Kolom + filter + cari (satu baris, tinggi sama) */
.pay-page .toolbar { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
.pay-page .kontrol { height: 38px; padding: 0 12px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-family: inherit; font-size: 13px; outline: none; }
.pay-page .kontrol:focus { background: #fff; border-color: var(--brand); }
.pay-page select.kontrol { min-width: 150px; }
.pay-page .btn-reset { color: #b42318; background: #fff; border-color: #f3c9c6; font-weight: 700; cursor: pointer; }
.pay-page .btn-reset:hover { background: #fdeeee; }
.pay-page .cari { width: 220px; margin-left: auto; padding-left: 36px; background: #fdfaf7 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e07f2e' stroke-width='2.4' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") 12px center / 15px no-repeat; }

/* Atur Kolom */
.pay-page .atur-kolom { position: relative; }
.pay-page .btn-kolom { color: #fff; background: var(--brand); border-color: var(--brand); font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(224,127,46,.24); }
.pay-page .btn-kolom:hover { background: #cc6f20; }
.pay-page .menu-kolom { display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 100; width: 200px; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 10px 26px rgba(120,70,20,.14); }
.pay-page .menu-kolom.show { display: block; }
.pay-page .menu-kolom label { display: flex; align-items: center; gap: 8px; padding: 7px 8px; border-radius: 6px; font-size: 13px; cursor: pointer; }
.pay-page .menu-kolom label:hover { background: var(--soft); }
.pay-page .menu-kolom input { accent-color: var(--brand); }

/* Tabel */
.pay-page .isi-tabel { padding: 16px 20px; }
.pay-page .tabel-scroll { width: 100%; overflow-x: auto; }
.pay-page table.pay-table { width: 100% !important; min-width: 0; border-collapse: collapse; }
.pay-page .pay-table th { padding: 11px 10px; color: #8a4516; background: var(--soft); border: 1px solid var(--border); font-size: 13px; text-align: left; white-space: nowrap; }
.pay-page .pay-table td { padding: 10px; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; }
.pay-page .pay-table tbody tr:hover > td { background: #fffaf4; }
.pay-page .tebal { font-weight: 700; }

/* Info dan halaman di bawah tabel */
.pay-page .tabel-bawah { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 14px; font-size: 13px; }
.pay-page .dataTables_info, .pay-page .dataTables_paginate { padding: 0 !important; }
.pay-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; color: #495057 !important; background: #fff !important; border: 1px solid #e0d6ca !important; border-radius: 8px !important; }
.pay-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.pay-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; }
.pay-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current),
.pay-page .dataTables_paginate .ellipsis { display: none !important; }

/* Status */
.pay-page .status { display: inline-block; padding: 4px 10px; border: 1px solid; border-radius: 99px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.pay-page .status.waiting { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.pay-page .status.process { color: #5b6574; background: #f1f3f6; border-color: #dde1e8; }
.pay-page .status.done    { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }

/* Tombol aksi */
.pay-page .aksi { display: inline-flex; gap: 4px; }
.pay-page .aksi-btn { display: grid; place-items: center; width: 32px; height: 32px; padding: 0; color: #6b7280; background: #fff; border: 1px solid #e8dfd5; border-radius: 8px; cursor: pointer; }
.pay-page .aksi-btn:hover { color: var(--brand-dark); background: var(--soft); }
.pay-page .aksi-btn svg { width: 16px; height: 16px; }
.pay-page .aksi-hapus, .pay-page .aksi-hapus:hover { color: #dc3545; }
.pay-page .aksi-hapus:hover { background: #fdeeee; }

/* Konfirmasi hapus */
.pay-page .modal { display: none; position: fixed; inset: 0; z-index: 2000; align-items: center; justify-content: center; background: rgba(15,23,42,.55); }
.pay-page .modal.show { display: flex; }
.pay-page .confirm-box { width: 100%; max-width: 390px; padding: 22px 20px 18px; background: #fff; border-radius: 14px; }
.pay-page .confirm-box h4 { margin: 0 0 8px; font-size: 16px; font-weight: 800; }
.pay-page .confirm-box p { margin: 0 0 18px; color: #6c757d; font-size: 14px; line-height: 1.7; }
.pay-page .confirm-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.pay-page .confirm-btn { min-height: 42px; border-radius: 9px; font-size: 14px; font-weight: 700; cursor: pointer; }
.pay-page .confirm-batal { color: #536682; background: #fff; border: 1px solid #e8dfd5; }
.pay-page .confirm-hapus { color: #fff; background: #dc3545; border: 1px solid #dc3545; }

@media (max-width: 800px) {
    .pay-page .sum, .pay-page .sum-grid { grid-template-columns: 1fr; }
    .pay-page .sum-main { border-right: 0; border-bottom: 2px solid #fff; }
}
@media (max-width: 600px) {
    .pay-page .cari { width: 100%; margin-left: 0; }
    .pay-page .panel-header, .pay-page .isi-tabel { padding-left: 13px; padding-right: 13px; }
}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    // Kelompokkan metode jadi 4 kategori (detail asli tetap bisa dicari lewat kolom Metode)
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
        ->reject(fn ($b) => in_array(strtolower(trim($b->status ?? '')), ['ditolak', 'dibatalkan', 'batal']))
        ->map(function ($item) use ($rp, $kategoriMetode) {
            $selesai = strtolower(trim($item->status ?? '')) === 'selesai';
            $lunas = $item->isLunas();
            $tgl = $item->tanggal_booking ? \Carbon\Carbon::parse($item->tanggal_booking) : null;

            $metode = $item->metode_pembayaran ?: '-';
            if (in_array(strtolower($metode), ['tunai', 'tunai / bayar di kasir', 'tunai (bayar di kasir)'])) {
                $metode = 'Tunai (bayar di kasir)';
            }

            return [
                'id' => $item->id,
                'pemesan' => $item->nama_pelanggan ?? $item->user?->name ?? 'Pelanggan',
                'hp' => $item->no_hp ?: '-',
                'servis' => $item->service?->nama_servis ?? $item->jenis_servis ?? '-',
                'tanggal' => $tgl ? $tgl->format('d M Y') : '-',
                'tanggalFilter' => $tgl ? $tgl->format('Y-m-d') : '',
                'barang' => (float) ($item->harga_barang ?? 0),
                'jasa' => (float) ($item->biaya_jasa ?? 0),
                'total' => (float) ($item->harga ?? 0),
                'metode' => $metode,
                'kategori' => $kategoriMetode($metode),
                'bayarRaw' => $lunas ? 'lunas' : ($selesai ? 'belum' : 'proses'),
                'bayarLabel' => $lunas ? 'Lunas' : ($selesai ? 'Menunggu Pembayaran' : 'Belum Dapat Ditagihkan'),
                'bayarKelas' => $lunas ? 'done' : ($selesai ? 'waiting' : 'process'),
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

    $opsiKategori = collect(['Tunai', 'Transfer Bank', 'E-Wallet', 'QRIS'])
        ->merge($daftar->pluck('kategori')->unique()->reject(fn ($k) => in_array($k, ['Tunai', 'Transfer Bank', 'E-Wallet', 'QRIS', 'Belum dipilih'])))
        ->values();
@endphp

@if(session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

<div class="pay-page">

    {{-- RINGKASAN --}}
    <section class="sum">
        <div class="sum-main">
            <small>Total Nilai Pesanan</small>
            <strong>{{ $rp($totalTagihan) }}</strong>
            <em>{{ $persenLunas }}% sudah lunas</em>
        </div>

        <div class="sum-grid">
            <div class="sum-cell t-ok">
                <div class="ico"><svg viewBox="0 0 24 24"><path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/><polyline points="22 4 12 14 9 11"/></svg></div>
                <div class="txt">
                    <small>Lunas</small>
                    <strong>{{ $rp($totalLunas) }}</strong>
                    <em>{{ $lunasList->count() }} transaksi</em>
                </div>
            </div>

            <div class="sum-cell t-warn">
                <div class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                <div class="txt">
                    <small>Menunggu Pembayaran</small>
                    <strong>{{ $rp($totalBelum) }}</strong>
                    <em>{{ $belumList->count() }} transaksi</em>
                </div>
            </div>

            <div class="sum-cell t-info">
                <div class="ico"><svg viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg></div>
                <div class="txt">
                    <small>Total Transaksi</small>
                    <strong>{{ $totalData }}</strong>
                    <em>{{ $jumlahProses }} belum selesai</em>
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR PEMBAYARAN --}}
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">Daftar Pembayaran Pesanan</div>
            <div class="panel-sub">Pembayaran dilakukan langsung di bengkel. Konfirmasi lunas ada di menu Jadwal Servis, halaman ini untuk memantau riwayatnya.</div>
        </div>

        @if($daftar->isEmpty())
            <div class="empty-state">Belum ada data pembayaran.</div>
        @else
            <div class="isi-tabel">

                {{-- Atur Kolom, filter, Reset, dan Cari dalam satu baris --}}
                <div class="toolbar">
                    <div class="atur-kolom">
                        <button type="button" id="tombolKolom" class="kontrol btn-kolom">Atur Kolom</button>
                        <div id="menuKolom" class="menu-kolom"></div>
                    </div>

                    <select id="filterStatus" class="kontrol filter" aria-label="Status pembayaran">
                        <option value="">Semua Status</option>
                        <option value="belum">Menunggu Pembayaran</option>
                        <option value="proses">Belum Dapat Ditagihkan</option>
                        <option value="lunas">Lunas</option>
                    </select>

                    <select id="filterMetode" class="kontrol filter" aria-label="Metode pembayaran">
                        <option value="">Semua Metode</option>
                        @foreach($opsiKategori as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>

                    <input type="date" id="filterDari" class="kontrol filter" title="Dari tanggal">
                    <input type="date" id="filterSampai" class="kontrol filter" title="Sampai tanggal">

                    <button type="button" id="resetFilter" class="kontrol btn-reset">Reset Filter</button>

                    <input type="search" id="cariPembayaran" class="kontrol cari" placeholder="Cari pembayaran...">
                </div>

                {{-- No. HP, Harga Barang, Biaya Jasa disembunyikan dulu (bisa dimunculkan lewat Atur Kolom) --}}
                <div class="tabel-scroll">
                    <table id="tabelPembayaran" class="pay-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pemesan</th>
                                <th>No. HP</th>
                                <th>Layanan Servis</th>
                                <th>Tanggal</th>
                                <th>Harga Barang</th>
                                <th>Biaya Jasa</th>
                                <th>Total Biaya</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftar as $d)
                                {{-- data-* dipakai untuk filter --}}
                                <tr data-bayar="{{ $d['bayarRaw'] }}" data-kategori="{{ $d['kategori'] }}" data-tanggal="{{ $d['tanggalFilter'] }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="tebal">{{ $d['pemesan'] }}</td>
                                    <td>{{ $d['hp'] }}</td>
                                    <td>{{ $d['servis'] }}</td>
                                    <td data-order="{{ $d['tanggalFilter'] }}">{{ $d['tanggal'] }}</td>
                                    <td data-order="{{ $d['barang'] }}">{{ $rp($d['barang']) }}</td>
                                    <td data-order="{{ $d['jasa'] }}">{{ $rp($d['jasa']) }}</td>
                                    <td data-order="{{ $d['total'] }}" class="tebal">{{ $rp($d['total']) }}</td>
                                    <td>{{ $d['metode'] }}</td>
                                    <td><span class="status {{ $d['bayarKelas'] }}">{{ $d['bayarLabel'] }}</span></td>
                                    <td>
                                        <div class="aksi">
                                            {{-- Detail: buka halaman show --}}
                                            <a href="{{ route('admin.pembayaran.show', $d['id']) }}" class="aksi-btn" title="Detail">
                                                <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM8 11.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0-1.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg>
                                            </a>

                                            {{-- Hapus: pindah ke sampah --}}
                                            <button type="button" class="aksi-btn aksi-hapus" title="Hapus"
                                                    data-hapus-id="{{ $d['id'] }}" data-hapus-nama="{{ $d['pemesan'] }}">
                                                <svg viewBox="0 0 16 16" fill="currentColor"><path d="M6 1h4a1 1 0 0 1 1 1v1h3.5a.5.5 0 0 1 0 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4H1.5a.5.5 0 0 1 0-1H5V2a1 1 0 0 1 1-1Zm0 2h4V2H6v1ZM4 4v9a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4H4Zm2 2a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-1 0v-5A.5.5 0 0 1 6 6Zm4 0a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-1 0v-5A.5.5 0 0 1 10 6Z"/></svg>
                                            </button>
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

    @if(!$daftar->isEmpty())
        {{-- Konfirmasi hapus --}}
        <div id="hapusModal" class="modal">
            <div class="confirm-box">
                <h4>Pindahkan ke sampah?</h4>
                <p>Pesanan atas nama <strong id="hapusNama">-</strong> akan dipindahkan ke sampah. Kamu masih bisa memulihkannya kapan saja.</p>

                <form id="formHapus" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="confirm-actions">
                        <button type="button" class="confirm-btn confirm-batal" data-tutup>Batal</button>
                        <button type="submit" class="confirm-btn confirm-hapus">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
@if(!$daftar->isEmpty())
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
$(function () {

    /* ---------- Tabel DataTables ---------- */
    const tabel = $('#tabelPembayaran').DataTable({
        dom: "rt<'tabel-bawah'ip>",   // tabel, lalu info + halaman di bawah
        pageLength: 5,
        order: [],                     // urutan awal mengikuti data dari server
        columnDefs: [
            { targets: [2, 5, 6], visible: false },                     // No. HP, Harga Barang, Biaya Jasa
            { targets: -1, orderable: false, searchable: false }        // kolom Aksi
        ],
        language: {
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ transaksi',
            infoEmpty: 'Belum ada data',
            infoFiltered: '(dari total _MAX_ data)',
            zeroRecords: 'Transaksi tidak ditemukan',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });

    /* ---------- Atur Kolom ---------- */
    // Satu kotak centang untuk setiap kolom (No dan Aksi selalu tampil)
    tabel.columns().every(function (i) {
        const judul = $(this.header()).text();
        if (judul === 'No' || judul === 'Aksi') return;

        const centang = $('<input type="checkbox">')
            .prop('checked', this.visible())
            .on('change', function () { tabel.column(i).visible(this.checked); });

        $('#menuKolom').append($('<label>').append(centang, judul));
    });

    $('#tombolKolom').on('click', function (e) {
        e.stopPropagation();
        $('#menuKolom').toggleClass('show');
    });
    $('#menuKolom').on('click', e => e.stopPropagation());
    $(document).on('click', () => $('#menuKolom').removeClass('show'));   // klik di luar = tutup

    /* ---------- Cari ---------- */
    $('#cariPembayaran').on('input', function () {
        tabel.search(this.value).draw();
    });

    /* ---------- Filter Status, Metode, Tanggal ---------- */
    $.fn.dataTable.ext.search.push(function (settings, data, i) {
        if (settings.nTable.id !== 'tabelPembayaran') return true;

        const baris  = tabel.row(i).node().dataset;
        const status = $('#filterStatus').val();
        const metode = $('#filterMetode').val();
        const dari   = $('#filterDari').val();
        const sampai = $('#filterSampai').val();

        return (!status || baris.bayar === status)
            && (!metode || baris.kategori === metode)
            && (!dari   || (baris.tanggal && baris.tanggal >= dari))
            && (!sampai || (baris.tanggal && baris.tanggal <= sampai));
    });

    $('.filter').on('change', () => tabel.draw());

    $('#resetFilter').on('click', function () {
        $('.filter, #cariPembayaran').val('');
        tabel.search('').draw();
    });

    /* ---------- Hapus (pindah ke sampah) ---------- */
    const alamatHapus = "{{ route('admin.pesanan.hapus', ['id' => '__ID__']) }}";

    $(document).on('click', '[data-hapus-id]', function () {
        $('#hapusNama').text(this.dataset.hapusNama);
        $('#formHapus').attr('action', alamatHapus.replace('__ID__', this.dataset.hapusId));
        $('#hapusModal').addClass('show');
    });

    // Tutup lewat tombol Batal, klik area gelap, atau tombol Esc
    $('#hapusModal').on('click', function (e) {
        if (e.target === this || $(e.target).is('[data-tutup]')) $(this).removeClass('show');
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') $('#hapusModal').removeClass('show');
    });
});
</script>
@endif
@endpush