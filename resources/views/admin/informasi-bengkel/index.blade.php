@extends('admin.layouts.app')

@section('title', 'Informasi Bengkel')

@push('styles')
<style>
.inf-page,
.inf-page * {
    box-sizing: border-box;
}

.inf-page {
    --brand: #e07f2e;
    --brand-hover: #cc6f20;
    --brand-dark: #9c5019;
    --brand-soft: #fef5ec;
    --brand-border: #f7d8bb;
    --line: #ebe3da;
    --muted: #6b778c;
    --surface: #fdfaf7;

    color: #1e293b;
    font-size: 13px;
}

.inf-page button,
.inf-page input,
.inf-page select,
.inf-page textarea {
    font-family: inherit;
}

/* Notifikasi */
.inf-page .notice {
    margin-bottom: 12px;
    padding: 10px 14px;
    border: 1px solid;
    border-radius: 9px;
    font-size: 13px;
}

.inf-page .notice ul {
    margin: 4px 0 0;
    padding-left: 18px;
}

.inf-page .notice-success {
    color: #14653a;
    background: #eaf8ef;
    border-color: #c5ebd2;
}

.inf-page .notice-error {
    color: #b42318;
    background: #fdeeee;
    border-color: #f3c9c6;
}

/* Panel */
.inf-page .panel {
    margin-bottom: 16px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(120, 70, 20, .05);
}

.inf-page .panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 18px;
    background: var(--surface);
    border-bottom: 1px solid var(--line);
    border-radius: 12px 12px 0 0;
}

.inf-page .panel-title {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
}

.inf-page .panel-body {
    padding: 18px;
}

/* Form */
.inf-page .form-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 14px;
}

.inf-page .col-12 {
    grid-column: span 12;
}

.inf-page .col-6 {
    grid-column: span 6;
}

.inf-page label {
    display: block;
    margin-bottom: 5px;
    font-size: 12.5px;
    font-weight: 700;
}

.inf-page .form-control {
    display: block;
    width: 100%;
    min-height: 38px;
    padding: 7px 11px;
    color: #243653;
    background: var(--surface);
    border: 1px solid #e8dfd5;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
    transition: .15s;
}

.inf-page .form-control:focus {
    background: #fff;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(224, 127, 46, .15);
}

.inf-page textarea.form-control {
    min-height: 85px;
    resize: vertical;
    line-height: 1.5;
}

.inf-page .help {
    display: block;
    margin-top: 4px;
    color: var(--muted);
    font-size: 11.5px;
}

/* Tombol */
.inf-page .actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 16px;
    padding-top: 13px;
    border-top: 1px solid #f3ece3;
}

.inf-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 35px;
    padding: 6px 16px;
    border: 1px solid transparent;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: .15s;
}

.inf-page .btn-primary {
    color: #fff;
    background: var(--brand);
    border-color: var(--brand);
}

.inf-page .btn-primary:hover {
    background: var(--brand-hover);
}

.inf-page .btn-danger {
    color: #b42318;
    background: #fff;
    border-color: #f3c9c6;
}

.inf-page .btn-danger:hover {
    background: #fdeeee;
}

/* Pengumuman */
.inf-page .announcement-info {
    padding: 13px 15px;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 9px;
}

.inf-page .announcement-title {
    margin: 0 0 6px;
    font-size: 14px;
    font-weight: 800;
    color: #243653;
}

.inf-page .announcement-text {
    margin: 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.6;
}

.inf-page .empty {
    padding: 22px 15px;
    color: var(--muted);
    text-align: center;
    background: var(--surface);
    border: 1px dashed #dccfc0;
    border-radius: 9px;
}

@media (max-width: 800px) {
    .inf-page .col-6 {
        grid-column: span 12;
    }
}
</style>
@endpush

@section('content')

@php
    $info = $informasiBengkel ?? null;

    $pengumumanUtama = ($pengumuman ?? collect())->first();

    $jamBuka = $info?->jam_buka
        ? substr($info->jam_buka, 0, 5)
        : '13:00';

    $jamTutup = $info?->jam_tutup
        ? substr($info->jam_tutup, 0, 5)
        : '22:00';
@endphp

<div class="inf-page">

    {{-- Notifikasi --}}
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

    @if($errors->any())
        <div class="notice notice-error">
            <strong>Data belum berhasil disimpan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 1. INFORMASI BENGKEL --}}
    <section class="panel">

        <div class="panel-header">
            <h2 class="panel-title">Informasi Bengkel</h2>
        </div>

        <div class="panel-body">

            <form action="{{ route('admin.informasi-bengkel.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                <input type="hidden" name="status_operasional" value="otomatis">

                <div class="form-grid">

                    <div class="col-12">
                        <label for="nama_bengkel">Nama Bengkel</label>

                        <input
                            type="text"
                            id="nama_bengkel"
                            name="nama_bengkel"
                            class="form-control"
                            value="{{ old('nama_bengkel', $info?->nama_bengkel ?? 'Bengkel Royal Motor') }}"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label for="hari_operasional">Hari Operasional</label>

                        <input
                            type="text"
                            id="hari_operasional"
                            name="hari_operasional"
                            class="form-control"
                            value="{{ old('hari_operasional', $info?->hari_operasional ?? 'Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu') }}"
                            required
                        >

                        <span class="help">
                            Pisahkan nama hari menggunakan tanda koma.
                        </span>
                    </div>

                    <div class="col-6">
                        <label for="jam_buka">Jam Buka</label>

                        <input
                            type="time"
                            id="jam_buka"
                            name="jam_buka"
                            class="form-control"
                            value="{{ old('jam_buka', $jamBuka) }}"
                            required
                        >
                    </div>

                    <div class="col-6">
                        <label for="jam_tutup">Jam Tutup</label>

                        <input
                            type="time"
                            id="jam_tutup"
                            name="jam_tutup"
                            class="form-control"
                            value="{{ old('jam_tutup', $jamTutup) }}"
                            required
                        >
                    </div>

                    {{-- WhatsApp Pemilik dan Admin Website --}}
                    <div class="col-6">
                        <label for="wa_pemilik">WhatsApp Pemilik Bengkel</label>

                        <input
                            type="tel"
                            id="wa_pemilik"
                            name="wa_pemilik"
                            class="form-control"
                            value="{{ old('wa_pemilik', $info?->wa_pemilik) }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="20"
                            inputmode="numeric"
                        >

                        <span class="help">
                            Nomor WhatsApp Pak Ardi / Mr. Dadone.
                        </span>
                    </div>

                    <div class="col-6">
                        <label for="wa_admin_website">WhatsApp Admin Website</label>

                        <input
                            type="tel"
                            id="wa_admin_website"
                            name="wa_admin_website"
                            class="form-control"
                            value="{{ old('wa_admin_website', $info?->wa_admin_website) }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="20"
                            inputmode="numeric"
                        >

                        <span class="help">
                            Nomor untuk pertanyaan dan kendala website.
                        </span>
                    </div>

                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Informasi
                    </button>
                </div>

            </form>

        </div>
    </section>

    {{-- 2. PENGUMUMAN --}}
    <section class="panel">

        <div class="panel-header">
            <h2 class="panel-title">Pengumuman Bengkel</h2>
        </div>

        <div class="panel-body">

            @if($pengumumanUtama)

                <div class="announcement-info">
                    <h3 class="announcement-title">
                        {{ $pengumumanUtama->judul }}
                    </h3>

                    <p class="announcement-text">
                        {{ $pengumumanUtama->isi }}
                    </p>
                </div>

                <form
                    action="{{ route('admin.pengumuman.update', $pengumumanUtama->id) }}"
                    method="POST"
                    style="margin-top: 16px;"
                >

                    @csrf
                    @method('PUT')

                    <input type="hidden" name="aktif" value="1">

                    <div class="form-grid">

                        <div class="col-12">
                            <label for="judul">Judul Pengumuman</label>

                            <input
                                type="text"
                                id="judul"
                                name="judul"
                                class="form-control"
                                value="{{ old('judul', $pengumumanUtama->judul) }}"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label for="isi">Isi Pengumuman</label>

                            <textarea
                                id="isi"
                                name="isi"
                                class="form-control"
                                required
                            >{{ old('isi', $pengumumanUtama->isi) }}</textarea>
                        </div>

                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">
                            Simpan Pengumuman
                        </button>
                    </div>

                </form>

                <form
                    action="{{ route('admin.pengumuman.destroy', $pengumumanUtama->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')"
                    style="margin-top: 8px; text-align: right;"
                >

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Hapus Pengumuman
                    </button>

                </form>

            @else

                <form
                    action="{{ route('admin.pengumuman.store') }}"
                    method="POST"
                >

                    @csrf

                    <input type="hidden" name="aktif" value="1">

                    <div class="form-grid">

                        <div class="col-12">
                            <label for="judul">Judul Pengumuman</label>

                            <input
                                type="text"
                                id="judul"
                                name="judul"
                                class="form-control"
                                value="{{ old('judul') }}"
                                maxlength="255"
                                placeholder="Contoh: Informasi Jam Operasional"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label for="isi">Isi Pengumuman</label>

                            <textarea
                                id="isi"
                                name="isi"
                                class="form-control"
                                placeholder="Tulis pengumuman untuk pelanggan..."
                                required
                            >{{ old('isi') }}</textarea>
                        </div>

                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">
                            Tambah Pengumuman
                        </button>
                    </div>

                </form>

            @endif

        </div>
    </section>

</div>

@endsection