@extends('admin.layouts.app')

@section('title', 'Pelanggan & Pesanan')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
/* =====================================================
   HALAMAN PELANGGAN & PESANAN
===================================================== */
.order-page {
    --brand: #e07f2e;
    --brand-hover: #cc6f20;
    --brand-dark: #9c5019;
    --soft: #fef5ec;
    --border: #f7d8bb;
    --line: #ebe3da;

    color: #1e293b;
}

/* =====================================================
   PANEL
===================================================== */
.order-page .panel {
    overflow: visible;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(120,70,20,.05);
}

.order-page .panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 22px;
    background: #fdfaf7;
    border-bottom: 1px solid var(--line);
    border-radius: 12px 12px 0 0;
}

.order-page .panel-title {
    font-size: 16px;
    font-weight: 800;
    color: #1e293b;
}

.order-page .btn-sampah {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 38px;
    padding: 0 16px;
    color: #536682;
    background: #fff;
    border: 1px solid #e8dfd5;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s ease;
}

.order-page .btn-sampah:hover {
    color: var(--brand-dark);
    background: var(--soft);
    border-color: var(--border);
}

.order-page .badge {
    min-width: 18px;
    padding: 0 6px;
    color: #fff;
    background: #dc3545;
    border-radius: 99px;
    font-size: 10px;
    line-height: 18px;
    text-align: center;
}

/* =====================================================
   AREA TABEL
===================================================== */
.order-page .isi-tabel {
    padding: 20px 18px;
}

.order-page .empty-state {
    padding: 55px 20px;
    color: #7b879b;
    font-size: 14px;
    text-align: center;
}

/* =====================================================
   TOOLBAR
===================================================== */
.order-page .toolbar {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 17px;
}

.order-page .kontrol {
    height: 39px;
    padding: 0 12px;
    color: #243653;
    background: #fff;
    border: 1px solid #e8dfd5;
    border-radius: 9px;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: .2s ease;
}

.order-page .kontrol:focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(224,127,46,.10);
}

.order-page select.kontrol {
    min-width: 150px;
    background-color: #fff;
}

.order-page input[type="date"].kontrol {
    min-width: 145px;
}

/* RESET FILTER */
.order-page .btn-reset {
    color: #b42318;
    background: #fff;
    border-color: #f3c9c6;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.order-page .btn-reset:hover {
    background: #fdeeee;
    border-color: #e9aaa5;
}

/* PENCARIAN */
.order-page .search-box {
    display: flex;
    align-items: center;
    width: 235px;
    height: 39px;
    margin-left: auto;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e8dfd5;
    border-radius: 9px;
    transition: .2s ease;
}

.order-page .search-box:focus-within {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(224,127,46,.10);
}

.order-page .search-box .cari {
    flex: 1;
    width: 100%;
    min-width: 0;
    height: 100%;
    padding: 0 11px;
    color: #243653;
    background: transparent;
    border: none;
    outline: none;
    font-family: inherit;
    font-size: 13px;
}

.order-page .search-box .cari::placeholder {
    color: #8b929d;
}

.order-page .btn-cari {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 39px;
    height: 39px;
    color: #fff;
    background: var(--brand);
    border: none;
    cursor: pointer;
    transition: .2s ease;
}

.order-page .btn-cari:hover {
    background: var(--brand-hover);
}

.order-page .btn-cari svg {
    width: 17px;
    height: 17px;
}

/* =====================================================
   ATUR KOLOM
===================================================== */
.order-page .atur-kolom {
    position: relative;
}

.order-page .btn-kolom {
    color: #fff;
    background: var(--brand);
    border: 1px solid var(--brand);
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(224,127,46,.20);
    white-space: nowrap;
}

.order-page .btn-kolom:hover {
    background: var(--brand-hover);
    border-color: var(--brand-hover);
}

.order-page .menu-kolom {
    display: none;
    position: absolute;
    top: calc(100% + 7px);
    left: 0;
    z-index: 100;
    width: 205px;
    padding: 7px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 10px;
    box-shadow: 0 10px 26px rgba(120,70,20,.14);
}

.order-page .menu-kolom.show {
    display: block;
}

.order-page .menu-kolom label {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 9px 10px;
    border-radius: 7px;
    color: #475569;
    font-size: 13px;
    cursor: pointer;
}

.order-page .menu-kolom label:hover {
    background: var(--soft);
}

.order-page .menu-kolom input {
    accent-color: var(--brand);
    cursor: pointer;
}

/* =====================================================
   TABEL
===================================================== */
.order-page table.order-table {
    width: 100% !important;
    border-collapse: collapse;
}

.order-page .order-table thead {
    background: var(--soft);
}

.order-page .order-table th {
    padding: 13px 11px;
    color: #8a4516;
    background: var(--soft);
    border: 1px solid var(--border);
    font-size: 12px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
}

.order-page .order-table td {
    padding: 13px 11px;
    border: 1px solid #f0e8de;
    color: #475569;
    font-size: 13px;
    vertical-align: middle;
}

.order-page .order-table tbody tr:nth-child(even) {
    background: #fdfaf6;
}

.order-page .order-table tbody tr:hover > td {
    background: #fffaf4;
}

.order-page .tebal {
    color: #1e293b;
    font-weight: 700;
}

/* =====================================================
   STATUS
===================================================== */
.order-page .status {
    display: inline-block;
    padding: 5px 11px;
    border: 1px solid;
    border-radius: 99px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.order-page .status.waiting {
    color: #8a5a12;
    background: #fdf3e0;
    border-color: #f3dcae;
}

.order-page .status.process {
    color: #1f4f8a;
    background: #eaf3fd;
    border-color: #c6dcf5;
}

.order-page .status.done {
    color: #14653a;
    background: #eaf8ef;
    border-color: #c5ebd2;
}

.order-page .status.rejected {
    color: #8f2a29;
    background: #fdeeee;
    border-color: #f6cccc;
}

/* =====================================================
   TOMBOL AKSI
===================================================== */
.order-page .aksi {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.order-page .aksi-btn {
    display: grid;
    place-items: center;
    width: 33px;
    height: 33px;
    padding: 0;
    color: #6b7280;
    background: #fff;
    border: 1px solid #e8dfd5;
    border-radius: 8px;
    cursor: pointer;
    transition: .2s ease;
}

.order-page .aksi-btn:hover {
    color: var(--brand-dark);
    background: var(--soft);
    border-color: var(--border);
}

.order-page .aksi-btn svg {
    width: 16px;
    height: 16px;
}

.order-page .aksi-hapus {
    color: #dc3545;
}

.order-page .aksi-hapus:hover {
    color: #dc3545;
    background: #fdeeee;
    border-color: #f6cccc;
}

/* =====================================================
   PAGINATION
===================================================== */
.order-page .tabel-bawah {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 17px;
    color: #8190a8;
    font-size: 13px;
}

.order-page .dataTables_info,
.order-page .dataTables_paginate {
    padding: 0 !important;
}

.order-page .dataTables_paginate .paginate_button {
    padding: 7px 14px !important;
    color: #495057 !important;
    background: #fff !important;
    border: 1px solid #e0d6ca !important;
    border-radius: 8px !important;
    font-size: 12px;
    transition: .2s ease;
}

.order-page .dataTables_paginate .paginate_button:hover {
    color: var(--brand-dark) !important;
    background: var(--soft) !important;
    border-color: var(--border) !important;
}

.order-page .dataTables_paginate .paginate_button.current {
    color: #fff !important;
    background: var(--brand) !important;
    border-color: var(--brand) !important;
}

.order-page .dataTables_paginate .paginate_button.disabled {
    color: #adb5bd !important;
    cursor: not-allowed !important;
}

.order-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current),
.order-page .dataTables_paginate .ellipsis {
    display: none !important;
}

/* =====================================================
   CEGAH TABEL BERKEDIP
===================================================== */
.order-page #tabelPesanan:not(.dt-ready) {
    visibility: hidden;
}

/* =====================================================
   MODAL KONFIRMASI
===================================================== */
.order-page .modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
    align-items: center;
    justify-content: center;
    background: rgba(15,23,42,.55);
}

.order-page .modal.show {
    display: flex;
}

.order-page .confirm-box {
    width: 390px;
    padding: 24px 22px 20px;
    background: #fff;
    border: 1px solid #eee4da;
    border-radius: 14px;
    box-shadow: 0 15px 45px rgba(15,23,42,.16);
}

.order-page .confirm-box h4 {
    margin: 0 0 9px;
    color: #1e293b;
    font-size: 16px;
    font-weight: 800;
}

.order-page .confirm-box p {
    margin: 0 0 20px;
    color: #6c757d;
    font-size: 13px;
    line-height: 1.8;
}

.order-page .confirm-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.order-page .confirm-btn {
    min-height: 42px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.order-page .confirm-batal {
    color: #536682;
    background: #fff;
    border: 1px solid #e8dfd5;
}

.order-page .confirm-batal:hover {
    background: #f8fafc;
}

.order-page .confirm-hapus {
    color: #fff;
    background: #dc3545;
    border: 1px solid #dc3545;
}

.order-page .confirm-hapus:hover {
    background: #bb2d3b;
}
</style>
@endpush


@section('content')

@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $warnaStatus = fn ($status) => match (strtolower(trim((string) $status))) {
        'selesai' => 'done',
        'ditolak', 'dibatalkan', 'batal' => 'rejected',
        'disetujui', 'diterima' => 'process',
        default => 'waiting',
    };

    $opsiLayanan = $bookings
        ->map(fn ($b) => $b->service?->nama_servis ?? $b->jenis_servis)
        ->filter()
        ->unique()
        ->sort();
@endphp

@if(session('success'))
    <div class="notice notice-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="notice notice-error">
        {{ session('error') }}
    </div>
@endif

<div class="order-page">

    <section class="panel">

        <div class="panel-header">
            <div class="panel-title">
                Daftar Pesanan Servis Masuk
            </div>

            <a href="{{ route('admin.pesanan.sampah') }}" class="btn-sampah">
                <span>Sampah</span>

                @if($jumlahSampah > 0)
                    <span class="badge">{{ $jumlahSampah }}</span>
                @endif
            </a>
        </div>

        @if($bookings->isEmpty())

            <div class="empty-state">
                Belum ada pesanan servis.
            </div>

        @else

            <div class="isi-tabel">

                {{-- TOOLBAR --}}
                <div class="toolbar">

                    <div class="atur-kolom">
                        <button
                            type="button"
                            id="tombolKolom"
                            class="kontrol btn-kolom"
                        >
                            Atur Kolom
                        </button>

                        <div id="menuKolom" class="menu-kolom"></div>
                    </div>

                    <select id="filterStatus" class="kontrol filter">
                        <option value="">Semua Status</option>
                        <option value="belum">Belum selesai</option>
                        <option value="waiting">Menunggu</option>
                        <option value="process">Diterima</option>
                        <option value="done">Selesai</option>
                        <option value="rejected">Ditolak / Batal</option>
                    </select>

                    <input
                        type="date"
                        id="filterTanggal"
                        class="kontrol filter"
                        title="Filter tanggal booking"
                    >

                    <select id="filterLayanan" class="kontrol filter">
                        <option value="">Semua Layanan</option>

                        @foreach($opsiLayanan as $layanan)
                            <option value="{{ $layanan }}">
                                {{ $layanan }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="button"
                        id="resetFilter"
                        class="kontrol btn-reset"
                    >
                        Reset Filter
                    </button>

                    {{-- PENCARIAN SEPERTI HALAMAN KELOLA LAYANAN --}}
                    <div class="search-box">

                        <input
                            type="search"
                            id="cariPesanan"
                            class="cari"
                            placeholder="Cari pesanan..."
                        >

                        <button
                            type="button"
                            id="tombolCari"
                            class="btn-cari"
                            title="Cari pesanan"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <line x1="16.5" y1="16.5" x2="21" y2="21"></line>
                            </svg>
                        </button>

                    </div>

                </div>

                {{-- TABEL PESANAN --}}
                <table id="tabelPesanan" class="order-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pemesan</th>
                            <th>No. HP</th>
                            <th>Kendaraan</th>
                            <th>Layanan Servis</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($bookings as $b)

                            @php
                                $nama = $b->nama_pelanggan
                                    ?? $b->user?->name
                                    ?? 'Pelanggan';

                                $layanan = $b->service?->nama_servis
                                    ?? $b->jenis_servis
                                    ?? '-';

                                $tgl = $b->tanggal_booking
                                    ? \Carbon\Carbon::parse($b->tanggal_booking)
                                    : null;

                                $jam = $b->jam_booking
                                    ? substr(str_replace(',', ':', $b->jam_booking), 0, 5)
                                    : '';

                                $warna = $warnaStatus($b->status);

                                $statusTampil = match (strtolower(trim((string) $b->status))) {
                                    'disetujui', 'diterima' => 'Diterima',
                                    'selesai' => 'Selesai',
                                    'ditolak' => 'Ditolak',
                                    'dibatalkan', 'batal' => 'Dibatalkan',
                                    'pending', 'menunggu' => 'Menunggu',
                                    default => ucfirst($b->status ?? 'Menunggu'),
                                };
                            @endphp

                            <tr
                                data-status="{{ $warna }}"
                                data-tanggal="{{ $tgl?->format('Y-m-d') }}"
                                data-layanan="{{ $layanan }}"
                            >
                                <td>{{ $loop->iteration }}</td>

                                <td class="tebal">
                                    {{ $nama }}
                                </td>

                                <td>
                                    {{ $b->no_hp ?: '-' }}
                                </td>

                                <td>
                                    {{ $b->nama_motor ?: '-' }}
                                </td>

                                <td>
                                    {{ $layanan }}
                                </td>

                                <td data-order="{{ $tgl?->format('Y-m-d') }}">
                                    {{ $tgl ? $tgl->format('d M Y') : '-' }}
                                </td>

                                <td>
                                    {{ $jam ? $jam . ' WIB' : '-' }}
                                </td>

                                <td data-order="{{ $b->harga }}" class="tebal">
                                    {{ $rp($b->harga) }}
                                </td>

                                <td>
                                    <span class="status {{ $warna }}">
                                        {{ $statusTampil }}
                                    </span>
                                </td>

                                <td>
                                    <div class="aksi">

                                        {{-- DETAIL --}}
                                        <a
                                            href="{{ route('admin.pesanan.show', $b->id) }}"
                                            class="aksi-btn"
                                            title="Detail Pesanan"
                                        >
                                            <svg viewBox="0 0 16 16" fill="currentColor">
                                                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM8 11.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0-1.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/>
                                            </svg>
                                        </a>

                                        {{-- PINDAHKAN KE SAMPAH --}}
                                        <button
                                            type="button"
                                            class="aksi-btn aksi-hapus"
                                            title="Pindahkan ke sampah"
                                            data-hapus-id="{{ $b->id }}"
                                            data-hapus-nama="{{ $nama }}"
                                        >
                                            <svg viewBox="0 0 16 16" fill="currentColor">
                                                <path d="M6 1h4a1 1 0 0 1 1 1v1h3.5a.5.5 0 0 1 0 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4H1.5a.5.5 0 0 1 0-1H5V2a1 1 0 0 1 1-1Zm0 2h4V2H6v1ZM4 4v9a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4H4Zm2 2a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-1 0v-5A.5.5 0 0 1 6 6Zm4 0a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-1 0v-5A.5.5 0 0 1 10 6Z"/>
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

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div id="hapusModal" class="modal">

        <div class="confirm-box">

            <h4>Pindahkan ke sampah?</h4>

            <p>
                Pesanan atas nama
                <strong id="hapusNama">-</strong>
                akan dipindahkan ke sampah. Kamu masih bisa memulihkannya kapan saja.
            </p>

            <form id="formHapus" method="POST">
                @csrf
                @method('DELETE')

                <div class="confirm-actions">

                    <button
                        type="button"
                        class="confirm-btn confirm-batal"
                        data-tutup
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="confirm-btn confirm-hapus"
                    >
                        Ya, Hapus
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

    const elemenTabel = $('#tabelPesanan');

    if (!elemenTabel.length) {
        return;
    }

    /* =================================================
       INISIALISASI DATATABLES
    ================================================= */

    const tabel = elemenTabel.DataTable({

        dom: "rt<'tabel-bawah'ip>",

        pageLength: 5,
        lengthChange: false,
        paging: true,
        searching: true,
        ordering: true,
        order: [],
        autoWidth: false,
        deferRender: true,

        columnDefs: [
            {
                targets: [2, 7],
                visible: false
            },
            {
                targets: -1,
                orderable: false,
                searchable: false
            }
        ],

        language: {
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ pesanan',
            infoEmpty: 'Belum ada data',
            infoFiltered: '(dari total _MAX_ data)',
            zeroRecords: 'Pesanan tidak ditemukan',
            emptyTable: 'Belum ada data pesanan',

            paginate: {
                previous: 'Sebelumnya',
                next: 'Berikutnya'
            }
        }

    });

    // Tampilkan tabel setelah DataTables siap
    elemenTabel.addClass('dt-ready');


    /* =================================================
       ATUR KOLOM
    ================================================= */

    tabel.columns().every(function () {

        const kolom = this;
        const judul = $(kolom.header()).text().trim();

        if (judul === 'No' || judul === 'Aksi') {
            return;
        }

        const centang = $('<input>', {
            type: 'checkbox'
        })
        .prop('checked', kolom.visible())
        .on('change', function () {
            kolom.visible(this.checked);
        });

        const label = $('<label>')
            .append(centang)
            .append(document.createTextNode(judul));

        $('#menuKolom').append(label);

    });


    /* =================================================
       BUKA DAN TUTUP MENU KOLOM
    ================================================= */

    $('#tombolKolom').on('click', function (event) {

        event.stopPropagation();

        $('#menuKolom').toggleClass('show');

    });

    $('#menuKolom').on('click', function (event) {

        event.stopPropagation();

    });

    $(document).on('click', function () {

        $('#menuKolom').removeClass('show');

    });


    /* =================================================
       PENCARIAN DENGAN TOMBOL KACA PEMBESAR
    ================================================= */

    function cariPesanan() {

        const kataKunci = $('#cariPesanan').val().trim();

        tabel.search(kataKunci).draw();

    }

    // Pencarian hanya berjalan setelah tombol diklik
    $('#tombolCari').on('click', function () {

        cariPesanan();

    });

    // Tombol Enter juga menjalankan pencarian
    $('#cariPesanan').on('keydown', function (event) {

        if (event.key === 'Enter') {
            event.preventDefault();
            cariPesanan();
        }

    });


    /* =================================================
       FILTER STATUS, TANGGAL, DAN LAYANAN
    ================================================= */

    $.fn.dataTable.ext.search.push(function (
        settings,
        data,
        rowIndex
    ) {

        if (settings.nTable.id !== 'tabelPesanan') {
            return true;
        }

        const baris = tabel.row(rowIndex).node();

        if (!baris) {
            return true;
        }

        const status = $('#filterStatus').val();
        const tanggal = $('#filterTanggal').val();
        const layanan = $('#filterLayanan').val();

        const dataBaris = baris.dataset;

        const cocokStatus = !status
            || dataBaris.status === status
            || (
                status === 'belum'
                && ['waiting', 'process'].includes(dataBaris.status)
            );

        const cocokTanggal = !tanggal
            || dataBaris.tanggal === tanggal;

        const cocokLayanan = !layanan
            || dataBaris.layanan === layanan;

        return cocokStatus && cocokTanggal && cocokLayanan;

    });


    $('.filter').on('change', function () {

        tabel.draw();

    });


    /* =================================================
       RESET SEMUA FILTER DAN PENCARIAN
    ================================================= */

    $('#resetFilter').on('click', function () {

        $('#filterStatus').val('');
        $('#filterTanggal').val('');
        $('#filterLayanan').val('');

        $('#cariPesanan').val('');

        tabel.search('').draw();

    });


    /* =================================================
       KONFIRMASI PINDAH KE SAMPAH
    ================================================= */

    const alamatHapus = @json(
        route('admin.pesanan.hapus', ['id' => '__ID__'])
    );

    $(document).on('click', '[data-hapus-id]', function () {

        const id = this.dataset.hapusId;
        const nama = this.dataset.hapusNama;

        $('#hapusNama').text(nama);

        $('#formHapus').attr(
            'action',
            alamatHapus.replace('__ID__', id)
        );

        $('#hapusModal').addClass('show');

    });


    /* =================================================
       TUTUP MODAL
    ================================================= */

    $('#hapusModal').on('click', function (event) {

        if (
            event.target === this
            || $(event.target).is('[data-tutup]')
        ) {
            $(this).removeClass('show');
        }

    });

    $(document).on('keydown', function (event) {

        if (event.key === 'Escape') {
            $('#hapusModal').removeClass('show');
        }

    });

});
</script>

@endpush