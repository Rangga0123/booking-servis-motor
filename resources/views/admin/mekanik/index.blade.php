@extends('admin.layouts.app')

@section('title', 'Data Mekanik')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
.mech-page, .mech-page * { box-sizing: border-box; }
.mech-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    width: 100%; min-width: 0; color: #1e293b;
}
.mech-page button, .mech-page input, .mech-page select { font-family: inherit; }

/* kartu dan header */
.mech-panel { background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.mech-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.mech-title { margin: 0; font-size: 16px; font-weight: 800; }
.mech-sub { margin: 2px 0 0; color: #7b879b; font-size: 12.5px; }
.mech-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
.mech-empty { padding: 44px 15px; color: #6c757d; font-size: 13px; text-align: center; }

/* filter status dan tombol (tinggi sama, 36px) */
.mech-select { height: 36px; min-width: 150px; padding: 0 30px 0 12px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; font-weight: 600; outline: none; cursor: pointer; }
.mech-select:focus { border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
.mech-select.aktif { color: var(--brand-dark); background-color: var(--brand-soft); border-color: var(--brand); }
.mech-add { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 36px; padding: 7px 16px; color: #fff; background: var(--brand); border: 1px solid var(--brand); border-radius: 9px; box-shadow: 0 5px 14px rgba(224,127,46,.28); font-size: 13px; font-weight: 700; white-space: nowrap; text-decoration: none; transition: transform .15s, background .15s; }
.mech-add:hover { color: #fff; background: var(--brand-hover); transform: translateY(-1px); }
.mech-add svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

/* toolbar: Atur Kolom, filter status, reset (kiri) dan cari (kanan) */
.mech-btns { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
.mech-reset { display: none; align-items: center; min-height: 36px; padding: 7px 16px; color: #b42318; background: #fff; border: 1px solid #f3c9c6; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; }
.mech-reset:hover { background: #fdeeee; }
.mech-reset.show { display: inline-flex; }

/* tabel */
.mech-wrap { padding: 14px 20px 6px; overflow-x: auto; }
.mech-page table.mech-table { width: 100% !important; margin: 0 !important; border-collapse: collapse; border: 1px solid var(--line); background: #fff; }
.mech-page table.mech-table thead th { position: relative; padding: 11px 10px; color: #8a4516; background: var(--brand-soft); border: 1px solid var(--brand-border); border-bottom: 1px solid var(--brand-border); font-size: 13px; font-weight: 700; text-align: left; white-space: nowrap; }
.mech-page table.mech-table tbody td { padding: 10px; color: #1e293b; border: 1px solid #f0e8de; font-size: 13px; vertical-align: middle; white-space: nowrap; }
.mech-page table.mech-table tbody tr:hover > td { background: #fffaf4 !important; }
.mech-page table.dataTable.no-footer { border-bottom: 1px solid var(--line); }
.mech-page .center { text-align: center !important; }
.mech-table td b { display: block; }
.mech-table td small { color: #7b879b; font-size: 11px; }

/* ikon urut atas-bawah di judul kolom (bawaan DataTables, diberi warna tema) */
.mech-page table.dataTable thead th.sorting,
.mech-page table.dataTable thead th.sorting_asc,
.mech-page table.dataTable thead th.sorting_desc { padding-right: 28px !important; cursor: pointer; }
.mech-page table.dataTable thead th.sorting:hover { background: #fbe9d6; }
.mech-page table.dataTable thead th.sorting::before, .mech-page table.dataTable thead th.sorting::after,
.mech-page table.dataTable thead th.sorting_asc::before, .mech-page table.dataTable thead th.sorting_asc::after,
.mech-page table.dataTable thead th.sorting_desc::before, .mech-page table.dataTable thead th.sorting_desc::after { right: 9px !important; color: #dcc3ab !important; font-size: 9px !important; opacity: 1 !important; }
.mech-page table.dataTable thead th.sorting_asc::before, .mech-page table.dataTable thead th.sorting_desc::after { color: var(--brand) !important; }

/* status dan tombol aksi */
.mech-status { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border: 1px solid; border-radius: 999px; font-size: 12px; font-weight: 700; }
.mech-status::before { content: ""; width: 6px; height: 6px; background: currentColor; border-radius: 50%; }
.mech-status.aktif { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }
.mech-status.nonaktif { color: #8f2a29; background: #fdeeee; border-color: #f6cccc; }
.mech-aksi { display: inline-flex; align-items: center; gap: 4px; }
.mech-icon { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; padding: 0; color: #6b7280; background: #fff; border: 1px solid #e8dfd5; border-radius: 8px; text-decoration: none; cursor: pointer; transition: background .15s, border-color .15s; }
.mech-icon:hover { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand-border); }
.mech-icon.is-hapus, .mech-icon.is-hapus:hover { color: #dc3545; }
.mech-icon.is-hapus:hover { background: #fdeeee; border-color: #f3c9c6; }
.mech-icon svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

/* DataTables: cari, info, halaman */
.mech-page .dataTables_wrapper { color: #1e293b; font-size: 14px; }
.mech-top, .mech-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.mech-top { margin-bottom: 14px; }
.mech-bottom { margin-top: 12px; }
.mech-page .dataTables_filter, .mech-page .dataTables_info, .mech-page .dataTables_paginate { float: none !important; margin: 0 !important; padding: 0 !important; color: #475569 !important; }
.mech-page .dataTables_info { font-size: 13px; }
.mech-page .dataTables_filter label { position: relative; display: block; margin: 0; }
.mech-page .dataTables_filter label::after { content: ""; position: absolute; top: 3px; right: 3px; width: 30px; height: 30px; background: var(--brand) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") center / 15px no-repeat; border-radius: 7px; pointer-events: none; }
.mech-page .dataTables_filter input { display: block; width: 260px; max-width: 100%; height: 36px; margin: 0 !important; padding: 0 42px 0 12px; color: #243653 !important; background: #fdfaf7 !important; border: 1px solid #e8dfd5 !important; border-radius: 9px !important; font-size: 13px; outline: none; }
.mech-page .dataTables_filter input:focus { background: #fff !important; border-color: var(--brand) !important; box-shadow: 0 0 0 4px var(--brand-ring); }
.mech-page .dataTables_paginate .paginate_button { padding: 6px 14px !important; margin: 0 0 0 -1px !important; color: #495057 !important; background: #fff !important; background-image: none !important; border: 1px solid #e0d6ca !important; border-radius: 0 !important; box-shadow: none !important; font-size: 13px; font-weight: 600; }
.mech-page .dataTables_paginate .paginate_button.previous { border-radius: 8px 0 0 8px !important; }
.mech-page .dataTables_paginate .paginate_button.next { border-radius: 0 8px 8px 0 !important; }
.mech-page .dataTables_paginate .paginate_button.current { color: #fff !important; background: var(--brand) !important; border-color: var(--brand) !important; }
.mech-page .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) { color: var(--brand-dark) !important; background: var(--brand-soft) !important; }
.mech-page .dataTables_paginate .paginate_button.disabled { color: #adb5bd !important; background: #f8f9fa !important; cursor: default; }
/* hanya tampilkan Sebelumnya, halaman aktif, Berikutnya */
.mech-page .dataTables_paginate .paginate_button:not(.previous):not(.next):not(.current), .mech-page .dataTables_paginate .ellipsis { display: none !important; }

/* atur kolom */
.mech-col { position: relative; }
.mech-col-btn { display: inline-flex; align-items: center; min-height: 36px; padding: 7px 16px; color: #fff; background: var(--brand); border: 1px solid var(--brand); border-radius: 9px; box-shadow: 0 5px 14px rgba(224,127,46,.28); font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s; }
.mech-col-btn:hover { background: var(--brand-hover); }
.mech-col-menu { display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 1000; width: 230px; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 10px 26px rgba(120,70,20,.14); }
.mech-col-menu.show { display: block; }
.mech-col-menu b { display: block; padding: 4px 6px 8px; border-bottom: 1px solid #f0e8de; font-size: 12px; }
.mech-col-menu label { display: flex; align-items: center; gap: 8px; padding: 7px 6px; border-radius: 6px; font-size: 13px; cursor: pointer; }
.mech-col-menu label:hover { background: var(--brand-soft); }
.mech-col-menu input { accent-color: var(--brand); }

/* konfirmasi hapus */
.mech-modal { display: none; position: fixed; inset: 0; z-index: 2200; align-items: center; justify-content: center; padding: 20px; background: rgba(15,23,42,.55); }
.mech-modal.show { display: flex; }
.mech-box { width: 100%; max-width: 390px; padding: 22px 20px 18px; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.3); }
.mech-box h4 { margin: 0 0 8px; font-size: 16px; font-weight: 800; }
.mech-box p { margin: 0 0 18px; color: #6c757d; font-size: 14px; line-height: 1.7; }
.mech-box-btns { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.mech-box-btns button { min-height: 42px; border-radius: 9px; font-size: 14px; font-weight: 700; cursor: pointer; }
.mech-box-btns .batal { color: #536682; background: #fff; border: 1px solid #e8dfd5; }
.mech-box-btns .batal:hover { background: var(--brand-soft); }
.mech-box-btns .ya { color: #fff; background: #dc3545; border: 1px solid #dc3545; }
.mech-box-btns .ya:hover { background: #c82333; }
</style>
@endpush

@section('content')
@php
    $kolom = ['No', 'Nama Mekanik', 'Spesialisasi', 'Status', 'Pesanan'];
@endphp

@if (session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="notice notice-error">
        <strong>Periksa kembali data yang diisi.</strong>
        <ul style="margin:6px 0 0;padding-left:18px">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mech-page">
    <section class="mech-panel">

        <div class="mech-head">
            <div>
                <h3 class="mech-title">Daftar Mekanik</h3>
                <p class="mech-sub">Klik judul kolom untuk mengurutkan data.</p>
            </div>

            <div class="mech-actions">
                <a href="{{ route('admin.mekanik.create') }}" class="mech-add">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Mekanik
                </a>
            </div>
        </div>

        @if ($mekaniks->isEmpty())
            <div class="mech-empty">Belum ada data mekanik. Tambahkan mekanik untuk mulai mengelola data bengkel.</div>
        @else

            <div class="mech-wrap">
                {{-- menu Atur Kolom, nanti dipindah JavaScript ke sebelah kolom cari --}}
                <div id="mechTools" style="display:none">
                <div class="mech-col" id="mechCol">
                    <button type="button" class="mech-col-btn" id="mechColBtn">Atur Kolom</button>

                    <div class="mech-col-menu" id="mechColMenu">
                        <b>Tampilkan / Sembunyikan Kolom</b>
                        @foreach ($kolom as $i => $nama)
                            <label><input type="checkbox" data-col="{{ $i }}" checked>{{ $nama }}</label>
                        @endforeach
                    </div>
                </div>

                <select id="filterStatus" class="mech-select" aria-label="Status Mekanik">
                    <option value="">Status: Semua</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>

                <button type="button" class="mech-reset" id="mechReset">Reset Filter</button>
                </div>

                <table id="tabelMekanik" class="mech-table display">
                    <thead>
                        <tr>
                            @foreach ($kolom as $nama)
                                <th class="{{ $nama === 'Pesanan' ? 'center' : '' }}">{{ $nama }}</th>
                            @endforeach
                            <th class="center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($mekaniks as $m)
                            @php
                                $status = strtolower(trim($m->status ?? '')) === 'aktif' ? 'aktif' : 'nonaktif';
                                $nama   = $m->nama_mekanik ?: 'Mekanik';
                                $pesanan = (int) ($m->bookings_count ?? 0);
                            @endphp

                            {{-- data-status dipakai untuk filter status --}}
                            <tr data-status="{{ $status }}">
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <b>{{ $nama }}</b>
                                    <small>ID Mekanik #{{ $m->id }}</small>
                                </td>

                                <td>{{ $m->spesialisasi ?: '-' }}</td>
                                <td><span class="mech-status {{ $status }}">{{ ucfirst($status) }}</span></td>
                                <td class="center" data-order="{{ $pesanan }}">{{ $pesanan }}</td>

                                <td class="center">
                                    <div class="mech-aksi">
                                        <a href="{{ route('admin.mekanik.edit', $m->id) }}" class="mech-icon" title="Edit">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg>
                                        </a>

                                        <button type="button" class="mech-icon is-hapus" title="Hapus"
                                                data-hapus-id="{{ $m->id }}"
                                                data-hapus-nama="{{ $nama }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="m19 6-1 14H6L5 6"/><path d="M10 11v5M14 11v5"/></svg>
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

    {{-- konfirmasi hapus --}}
    <div id="hapusModal" class="mech-modal">
        <div class="mech-box">
            <h4>Hapus mekanik?</h4>
            <p>Data mekanik atas nama <strong id="hapusNama">-</strong> akan dihapus. Tindakan ini tidak dapat dibatalkan.</p>

            <form id="formHapus" method="POST" action="#">
                @csrf
                @method('DELETE')

                <div class="mech-box-btns">
                    <button type="button" class="batal" id="hapusBatal">Batal</button>
                    <button type="submit" class="ya">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const $ = id => document.getElementById(id);

    /* ---------- Hapus mekanik ---------- */
    const modal = $('hapusModal');
    const urlHapus = "{{ route('admin.mekanik.destroy', '__ID__') }}";   // __ID__ diganti id mekanik
    const tutup = () => modal.classList.remove('show');

    document.addEventListener('click', e => {
        const tombol = e.target.closest('[data-hapus-id]');

        if (tombol) {
            $('hapusNama').textContent = tombol.dataset.hapusNama;
            $('formHapus').action = urlHapus.replace('__ID__', tombol.dataset.hapusId);
            modal.classList.add('show');
        }

        // klik Batal atau area gelap = tutup
        if (e.target === modal || e.target.id === 'hapusBatal') tutup();
    });

    document.addEventListener('keydown', e => e.key === 'Escape' && tutup());


@if ($mekaniks->isNotEmpty())
    /* ---------- Tabel DataTables ---------- */
    function muatScript(src, lanjut) {
        const script = document.createElement('script');
        script.src = src;
        script.onload = lanjut;
        document.body.appendChild(script);
    }

    function aturTabel() {
        const filterStatus = $('filterStatus');

        const tabel = jQuery('#tabelMekanik').DataTable({
            // susunan: atur kolom + cari di atas, tabel, info + halaman di bawah
            dom: "<'mech-top'<'mech-btns'><'mech-search'f>>rt<'mech-bottom'ip>",
            pageLength: 5,
            order: [],
            autoWidth: false,

            columnDefs: [
                { targets: 0, width: '40px' },
                { targets: -1, orderable: false, searchable: false }   // kolom Aksi
            ],

            language: {
                search: '',
                searchPlaceholder: 'Cari mekanik',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ mekanik',
                infoEmpty: 'Belum ada data',
                infoFiltered: '(dari total _MAX_ data)',
                zeroRecords: 'Mekanik tidak ditemukan',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            }
        });

        // filter status: cocokkan data-status di setiap baris
        jQuery.fn.dataTable.ext.search.push((pengaturan, data, indeks) =>
            pengaturan.nTable.id !== 'tabelMekanik'
            || !filterStatus.value
            || tabel.row(indeks).node().dataset.status === filterStatus.value
        );

        filterStatus.addEventListener('change', () => {
            filterStatus.classList.toggle('aktif', !!filterStatus.value);
            tabel.draw();
        });

        // pindahkan Atur Kolom, filter status, dan Reset ke toolbar di atas tabel
        const menu = $('mechColMenu');
        const btnReset = $('mechReset');

        document.querySelector('.mech-btns').append(...$('mechTools').children);
        $('mechTools').remove();

        // tombol Reset muncul kalau ada filter, pencarian, atau urutan aktif
        tabel.on('draw', () => btnReset.classList.toggle('show',
            !!(filterStatus.value || tabel.search() || tabel.order().length)));

        btnReset.addEventListener('click', () => {
            filterStatus.value = '';
            filterStatus.classList.remove('aktif');
            tabel.search('').order([]).draw();
        });

        $('mechColBtn').addEventListener('click', e => {
            e.stopPropagation();
            menu.classList.toggle('show');
        });

        // klik di luar menu = menu tertutup
        document.addEventListener('click', e => !menu.contains(e.target) && menu.classList.remove('show'));

        // centang = tampilkan kolom, hapus centang = sembunyikan
        menu.addEventListener('change', e => tabel.column(+e.target.dataset.col).visible(e.target.checked));
    }

    // pakai jQuery bawaan layout kalau sudah ada, kalau belum muat dulu
    const mulai = () => muatScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js', aturTabel);

    window.jQuery ? mulai() : muatScript('https://code.jquery.com/jquery-3.7.1.min.js', mulai);
@endif
})();
</script>
@endpush