@extends('admin.layouts.app')

@section('title', 'Pelanggan & Pesanan')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<style>
.order-page { --brand: #e07f2e; --soft: #fef5ec; --border: #f7d8bb; --line: #ebe3da; color: #1e293b; }

/* Panel (overflow visible supaya menu Atur Kolom tidak terpotong) */
.order-page .panel { overflow: visible; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.order-page .panel-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.order-page .panel-title { font-size: 16px; font-weight: 800; }
.order-page .btn-sampah { display: inline-flex; align-items: center; gap: 7px; height: 38px; padding: 0 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; font-weight: 700; }
.order-page .btn-sampah:hover { background: var(--soft); }
.order-page .badge { min-width: 18px; padding: 0 6px; color: #fff; background: #dc3545; border-radius: 99px; font-size: 10px; line-height: 18px; text-align: center; }

/* Baris Atur Kolom + filter + cari (satu baris, tinggi sama) */
.order-page .toolbar { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
.order-page .kontrol { height: 38px; padding: 0 12px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-family: inherit; font-size: 13px; outline: none; }
.order-page .kontrol:focus { background: #fff; border-color: var(--brand); }
.order-page select.kontrol { min-width: 150px; }
.order-page .btn-reset { color: #b42318; background: #fff; border-color: #f3c9c6; font-weight: 700; cursor: pointer; }
.order-page .btn-reset:hover { background: #fdeeee; }
.order-page .cari { width: 220px; margin-left: auto; padding-left: 36px; background: #fdfaf7 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e07f2e' stroke-width='2.4' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") 12px center / 15px no-repeat; }

/* Atur Kolom */
.order-page .atur-kolom { position: relative; }
.order-page .btn-kolom { color: #fff; background: var(--brand); border-color: var(--brand); font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(224,127,46,.24); }
.order-page .btn-kolom:hover { background: #cc6f20; }
.order-page .menu-kolom { display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 100; width: 200px; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 10px 26px rgba(120,70,20,.14); }
.order-page .menu-kolom.show { display: block; }
.order-page .menu-kolom label { display: flex; align-items: center; gap: 8px; padding: 7px 8px; border-radius: 6px; font-size: 13px; cursor: pointer; }
.order-page .menu-kolom label:hover { background: var(--soft); }
.order-page .menu-kolom input { accent-color: var(--brand); }

/* Tabel */
.order-page .isi-tabel { padding: 16px 20px; }
.order-page table.order-table { width: 100% !important; min-width: 0; border-collapse: collapse; }
.order-page .order-table th { padding: 11px 10px; color: #8a4516; background: var(--soft); border: 1px solid var(--border); font-size: 13px; text-align: left; white-space: nowrap; }
.order-page .order-table td { padding: 10px; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; }
.order-page .order-table tbody tr:hover > td { background: #fffaf4; }
.order-page .tebal { font-weight: 700; }
.order-page .empty-state { padding: 44px 15px; color: #7b879b; text-align: center; font-size: 13px; }

/* Info dan halaman di bawah tabel */
.order-page .tabel-bawah { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 14px; font-size: 13px; }
.order-page .dataTables_info, .order-page .dataTables_paginate { padding: 0 !important; }
.order-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; color: #495057 !important; background: #fff !important; border: 1px solid #e0d6ca !important; border-radius: 8px !important; }
.order-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.order-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; }
/* tampilkan hanya Sebelumnya, halaman aktif, Berikutnya */
.order-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current),
.order-page .dataTables_paginate .ellipsis { display: none !important; }

/* Status */
.order-page .status { display: inline-block; padding: 4px 10px; border: 1px solid; border-radius: 99px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.order-page .status.waiting  { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.order-page .status.process  { color: #1f4f8a; background: #eaf3fd; border-color: #c6dcf5; }
.order-page .status.done     { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }
.order-page .status.rejected { color: #8f2a29; background: #fdeeee; border-color: #f6cccc; }

/* Tombol aksi */
.order-page .aksi { display: inline-flex; gap: 4px; }
.order-page .aksi-btn { display: grid; place-items: center; width: 32px; height: 32px; padding: 0; color: #6b7280; background: #fff; border: 1px solid #e8dfd5; border-radius: 8px; cursor: pointer; }
.order-page .aksi-btn:hover { color: #9c5019; background: var(--soft); }
.order-page .aksi-btn svg { width: 16px; height: 16px; }
.order-page .aksi-hapus { color: #dc3545; }
.order-page .aksi-hapus:hover { color: #dc3545; background: #fdeeee; }

/* Konfirmasi hapus */
.order-page .modal { display: none; position: fixed; inset: 0; z-index: 2000; align-items: center; justify-content: center; background: rgba(15,23,42,.55); }
.order-page .modal.show { display: flex; }
.order-page .confirm-box { width: 100%; max-width: 390px; padding: 22px 20px 18px; background: #fff; border-radius: 14px; }
.order-page .confirm-box h4 { margin: 0 0 8px; font-size: 16px; font-weight: 800; }
.order-page .confirm-box p { margin: 0 0 18px; color: #6c757d; font-size: 14px; line-height: 1.7; }
.order-page .confirm-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.order-page .confirm-btn { min-height: 42px; border-radius: 9px; font-size: 14px; font-weight: 700; cursor: pointer; }
.order-page .confirm-batal { color: #536682; background: #fff; border: 1px solid #e8dfd5; }
.order-page .confirm-hapus { color: #fff; background: #dc3545; border: 1px solid #dc3545; }
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    // Status dikelompokkan jadi 4 warna: waiting, process, done, rejected
    $warnaStatus = fn ($status) => match (strtolower(trim($status ?? ''))) {
        'selesai' => 'done',
        'ditolak', 'dibatalkan', 'batal' => 'rejected',
        'disetujui', 'diterima', 'proses', 'diproses', 'dikerjakan' => 'process',
        default => 'waiting',
    };

    // Pilihan dropdown Layanan diambil dari data yang ada
    $opsiLayanan = $bookings->map(fn ($b) => $b->service?->nama_servis ?? $b->jenis_servis)
        ->filter()->unique()->sort();
@endphp

@if(session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

<div class="order-page">
    <section class="panel">

        {{-- Header: judul dan tombol Sampah --}}
        <div class="panel-header">
            <div class="panel-title">Daftar Pesanan Servis Masuk</div>

            <a href="{{ route('admin.pesanan.sampah') }}" class="btn-sampah">
                Sampah
                @if($jumlahSampah > 0)<span class="badge">{{ $jumlahSampah }}</span>@endif
            </a>
        </div>

        @if($bookings->isEmpty())
            <div class="empty-state">Belum ada pesanan servis.</div>
        @else
            <div class="isi-tabel">

                {{-- Atur Kolom, filter, Reset, dan Cari dalam satu baris --}}
                <div class="toolbar">
                    <div class="atur-kolom">
                        <button type="button" id="tombolKolom" class="kontrol btn-kolom">Atur Kolom</button>
                        <div id="menuKolom" class="menu-kolom"></div>
                    </div>

                    <select id="filterStatus" class="kontrol filter">
                        <option value="">Semua Status</option>
                        <option value="belum">Belum selesai</option>
                        <option value="waiting">Menunggu</option>
                        <option value="process">Diproses</option>
                        <option value="done">Selesai</option>
                        <option value="rejected">Ditolak / Batal</option>
                    </select>

                    <input type="date" id="filterTanggal" class="kontrol filter" title="Tanggal booking">

                    <select id="filterLayanan" class="kontrol filter">
                        <option value="">Semua Layanan</option>
                        @foreach($opsiLayanan as $layanan)
                            <option value="{{ $layanan }}">{{ $layanan }}</option>
                        @endforeach
                    </select>

                    <button type="button" id="resetFilter" class="kontrol btn-reset">Reset Filter</button>

                    <input type="search" id="cariPesanan" class="kontrol cari" placeholder="Cari pesanan...">
                </div>

                {{-- No. HP, Mekanik, Total Biaya, Pembayaran disembunyikan dulu (bisa dimunculkan lewat Atur Kolom) --}}
                <table id="tabelPesanan" class="order-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pemesan</th>
                            <th>No. HP</th>
                            <th>Kendaraan</th>
                            <th>Layanan Servis</th>
                            <th>Mekanik</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Total Biaya</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $b)
                            @php
                                $nama    = $b->nama_pelanggan ?? $b->user?->name ?? 'Pelanggan';
                                $layanan = $b->service?->nama_servis ?? $b->jenis_servis ?? '-';
                                $tgl     = $b->tanggal_booking ? \Carbon\Carbon::parse($b->tanggal_booking) : null;
                                $jam     = $b->jam_booking ? substr(str_replace(',', ':', $b->jam_booking), 0, 5) : '';
                                $warna   = $warnaStatus($b->status);
                            @endphp

                            {{-- data-* dipakai untuk filter --}}
                            <tr data-status="{{ $warna }}"
                                data-tanggal="{{ $tgl?->format('Y-m-d') }}"
                                data-layanan="{{ $layanan }}">

                                <td>{{ $loop->iteration }}</td>
                                <td class="tebal">{{ $nama }}</td>
                                <td>{{ $b->no_hp ?: '-' }}</td>
                                <td>{{ $b->nama_motor ?: '-' }}</td>
                                <td>{{ $layanan }}</td>
                                <td>{{ $b->mechanic?->nama_mekanik ?? 'Belum dipilih' }}</td>

                                {{-- data-order dipakai DataTables untuk mengurutkan --}}
                                <td data-order="{{ $tgl?->format('Y-m-d') }}">{{ $tgl ? $tgl->format('d M Y') : '-' }}</td>
                                <td>{{ $jam ? $jam . ' WIB' : '-' }}</td>
                                <td data-order="{{ $b->harga }}" class="tebal">{{ $rp($b->harga) }}</td>
                                <td>{{ $b->metode_pembayaran ?: '-' }}</td>

                                <td><span class="status {{ $warna }}">{{ ucfirst($b->status ?? 'Menunggu') }}</span></td>

                                <td>
                                    <div class="aksi">
                                        {{-- Detail: buka halaman show --}}
                                        <a href="{{ route('admin.pesanan.show', $b->id) }}" class="aksi-btn" title="Detail">
                                            <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM8 11.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0-1.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg>
                                        </a>

                                        {{-- Hapus: pindah ke sampah --}}
                                        <button type="button" class="aksi-btn aksi-hapus" title="Hapus"
                                                data-hapus-id="{{ $b->id }}" data-hapus-nama="{{ $nama }}">
                                            <svg viewBox="0 0 16 16" fill="currentColor"><path d="M6 1h4a1 1 0 0 1 1 1v1h3.5a.5.5 0 0 1 0 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4H1.5a.5.5 0 0 1 0-1H5V2a1 1 0 0 1 1-1Zm0 2h4V2H6v1ZM4 4v9a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4H4Zm2 2a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-1 0v-5A.5.5 0 0 1 6 6Zm4 0a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-1 0v-5A.5.5 0 0 1 10 6Z"/></svg>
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
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
$(function () {

    /* ---------- Tabel DataTables ---------- */
    const tabel = $('#tabelPesanan').DataTable({
        dom: "rt<'tabel-bawah'ip>",   // tabel, lalu info + halaman di bawah
        pageLength: 5,
        order: [],                     // urutan awal mengikuti data dari server
        columnDefs: [
            { targets: [2, 5, 8, 9], visible: false },                  // No. HP, Mekanik, Total, Pembayaran
            { targets: -1, orderable: false, searchable: false }        // kolom Aksi
        ],
        language: {
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ pesanan',
            infoEmpty: 'Belum ada data',
            infoFiltered: '(dari total _MAX_ data)',
            zeroRecords: 'Pesanan tidak ditemukan',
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
    $('#cariPesanan').on('input', function () {
        tabel.search(this.value).draw();
    });

    /* ---------- Filter Status, Tanggal, Layanan ---------- */
    // Dicek untuk setiap baris tiap kali tabel digambar ulang
    $.fn.dataTable.ext.search.push(function (settings, data, i) {
        const baris   = tabel.row(i).node().dataset;
        const status  = $('#filterStatus').val();
        const tanggal = $('#filterTanggal').val();
        const layanan = $('#filterLayanan').val();

        const cocokStatus = !status
            || baris.status === status
            || (status === 'belum' && ['waiting', 'process'].includes(baris.status));

        return cocokStatus
            && (!tanggal || baris.tanggal === tanggal)
            && (!layanan || baris.layanan === layanan);
    });

    $('.filter').on('change', () => tabel.draw());

    $('#resetFilter').on('click', function () {
        $('.filter, #cariPesanan').val('');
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
@endpush