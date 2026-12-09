@extends('admin.layouts.app')

@section('title', 'Kelola Informasi Bengkel')

@push('styles')
<style>
.inf-page, .inf-page * { box-sizing: border-box; }
.inf-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    color: #1e293b;
}
.inf-page button, .inf-page input, .inf-page select, .inf-page textarea { font-family: inherit; }

/* ---------- Panel ---------- */
.inf-page .panel { margin-bottom: 18px; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.inf-page .panel-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.inf-page .panel-title { font-size: 16px; font-weight: 800; color: #1e293b; }
.inf-page .panel-tag { padding: 5px 12px; color: var(--brand-dark); background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 99px; font-size: 12px; font-weight: 700; }
.inf-page .panel-body { padding: 22px 24px; }
.inf-page .help { display: block; margin-top: 5px; font-size: 12px; color: #7b879b; }
.inf-page .kosong { padding: 40px 15px; text-align: center; font-size: 13px; color: #7b879b; }

/* ---------- Form dua kolom ---------- */
.inf-page .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.inf-page .full { grid-column: 1 / -1; }
.inf-page label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 700; color: #1e293b; }
.inf-page .form-control { display: block; width: 100%; min-height: 42px; padding: 8px 12px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; outline: none; transition: border-color .15s, box-shadow .15s; }
.inf-page .form-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
.inf-page textarea.form-control { min-height: 100px; resize: vertical; line-height: 1.6; }
.inf-page .foto { display: block; width: 100%; max-width: 340px; aspect-ratio: 16 / 9; margin-bottom: 10px; object-fit: cover; border: 1px solid var(--line); border-radius: 10px; }

/* ---------- Tombol ---------- */
.inf-page .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 36px; padding: 7px 18px; border: 1px solid transparent; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s, border-color .15s, transform .15s; }
.inf-page .btn-primary { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
.inf-page .btn-primary:hover { background: var(--brand-hover); transform: translateY(-1px); }
.inf-page .btn-edit { color: var(--brand-dark); background: #fff; border-color: #e8dfd5; }
.inf-page .btn-edit:hover { background: var(--brand-soft); border-color: var(--brand-border); }
.inf-page .btn-danger { color: #b42318; background: #fff; border-color: #f3c9c6; }
.inf-page .btn-danger:hover { background: #fdeeee; }
.inf-page .aksi-form { margin-top: 20px; padding-top: 16px; border-top: 1px solid #f0e8de; }

/* ---------- Status ---------- */
.inf-page .status { padding: 4px 12px; border-radius: 99px; font-size: 11px; font-weight: 700; }
.inf-page .status.aktif { color: #14653a; background: #eaf8ef; border: 1px solid #c5ebd2; }
.inf-page .status.nonaktif { color: #8a5a12; background: #fdf3e0; border: 1px solid #f3dcae; }

/* ---------- Daftar pengumuman ---------- */
.inf-page .ann { margin: 16px 20px; padding: 16px 18px; border: 1px solid var(--line); border-left: 3px solid var(--brand); border-radius: 10px; }
.inf-page .ann.nonaktif { border-left-color: #d9c3a5; }
.inf-page .ann-top { display: flex; justify-content: space-between; gap: 12px; }
.inf-page .ann-title { margin: 0; font-size: 15px; font-weight: 800; }
.inf-page .ann-text { margin: 6px 0 0; font-size: 13px; line-height: 1.7; color: #64748b; white-space: pre-line; }
.inf-page .ann-aksi { display: flex; gap: 8px; margin-top: 12px; padding-top: 12px; border-top: 1px solid #f0e8de; }
.inf-page .ann-aksi form { margin: 0; }

/* Tombol Edit memakai <details>: klik membuka form, klik lagi menutup (tanpa JavaScript) */
.inf-page details { flex: 1; }
.inf-page details summary { list-style: none; cursor: pointer; }
.inf-page details summary::-webkit-details-marker { display: none; }
.inf-page details .form-edit { margin-top: 14px; padding-top: 14px; border-top: 1px dashed var(--brand-border); }

@media (max-width: 700px) {
    .inf-page .form-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
@php
    $info = $informasiBengkel ?? null;
    $daftarPengumuman = $pengumuman ?? collect();

    // Jam dari database berformat 13:00:00, sedangkan kolom jam butuh 13:00
    $jamBuka  = $info?->jam_buka ? substr($info->jam_buka, 0, 5) : '13:00';
    $jamTutup = $info?->jam_tutup ? substr($info->jam_tutup, 0, 5) : '22:00';

    $statusOps = old('status_operasional', $info?->status_operasional ?? 'otomatis');
@endphp

{{-- Pesan sukses dan error --}}
@if(session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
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

<div class="inf-page">

    {{-- 1. INFORMASI BENGKEL: data utama, jam, kontak WhatsApp, dan foto (satu form) --}}
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">Informasi Bengkel</div>
        </div>

        <div class="panel-body">
            <form action="{{ route('admin.informasi-bengkel.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="full">
                        <label for="nama_bengkel">Nama Bengkel</label>
                        <input type="text" id="nama_bengkel" name="nama_bengkel" class="form-control"
                            value="{{ old('nama_bengkel', $info?->nama_bengkel ?? 'Bengkel Royal Motor') }}">
                    </div>

                    <div class="full">
                        <label for="deskripsi">Deskripsi Bengkel</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control"
                            placeholder="Ceritakan secara singkat tentang bengkel...">{{ old('deskripsi', $info?->deskripsi) }}</textarea>
                    </div>

                    {{-- Hari dan jam dipakai dashboard pelanggan untuk label Buka / Tutup --}}
                    <div>
                        <label for="hari_operasional">Hari Operasional</label>
                        <input type="text" id="hari_operasional" name="hari_operasional" class="form-control"
                            value="{{ old('hari_operasional', $info?->hari_operasional ?? 'Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu') }}"
                            placeholder="Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu">
                        <span class="help">Tulis nama hari dipisah koma. Dipakai untuk status Buka/Tutup otomatis.</span>
                    </div>

                    <div>
                        <label for="status_operasional">Status Operasional</label>
                        <select id="status_operasional" name="status_operasional" class="form-control">
                            <option value="buka" @selected($statusOps === 'buka')>Buka</option>
                            <option value="tutup" @selected($statusOps === 'tutup')>Tutup</option>
                            <option value="libur" @selected($statusOps === 'libur')>Libur</option>
                            <option value="otomatis" @selected($statusOps === 'otomatis')>Otomatis (ikut hari dan jam)</option>
                        </select>
                    </div>

                    <div>
                        <label for="jam_buka">Jam Buka</label>
                        <input type="time" id="jam_buka" name="jam_buka" class="form-control"
                            value="{{ old('jam_buka', $jamBuka) }}">
                    </div>

                    <div>
                        <label for="jam_tutup">Jam Tutup</label>
                        <input type="time" id="jam_tutup" name="jam_tutup" class="form-control"
                            value="{{ old('jam_tutup', $jamTutup) }}">
                    </div>

                    {{-- Kontak WhatsApp, tampil di halaman Kontak pelanggan --}}
                    <div>
                        <label for="wa_pemilik">WhatsApp Pemilik Bengkel</label>
                        <input type="tel" id="wa_pemilik" name="wa_pemilik" class="form-control"
                            value="{{ old('wa_pemilik', $info?->wa_pemilik) }}"
                            placeholder="Contoh: 081234567890" maxlength="20" inputmode="numeric">
                        <span class="help">Kontak Ardi / Mr. Dadone.</span>
                    </div>

                    <div>
                        <label for="wa_admin_website">WhatsApp Admin Website</label>
                        <input type="tel" id="wa_admin_website" name="wa_admin_website" class="form-control"
                            value="{{ old('wa_admin_website', $info?->wa_admin_website) }}"
                            placeholder="Contoh: 081234567890" maxlength="20" inputmode="numeric">
                        <span class="help">Kontak Rangga sebagai Admin Website.</span>
                    </div>

                    {{-- Foto bengkel, tampil di dashboard pelanggan --}}
                    <div>
                        <label for="foto_1">Foto 1 — Tampilan Bengkel</label>
                        @if($info?->foto_1)
                            <img class="foto" src="{{ asset($info->foto_1) }}" alt="Foto bengkel">
                        @endif
                        <input type="file" id="foto_1" name="foto_1" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <span class="help">Pilih foto baru jika ingin mengganti.</span>
                    </div>

                    <div>
                        <label for="foto_2">Foto 2 — Aktivitas Servis</label>
                        @if($info?->foto_2)
                            <img class="foto" src="{{ asset($info->foto_2) }}" alt="Aktivitas servis bengkel">
                        @endif
                        <input type="file" id="foto_2" name="foto_2" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <span class="help">Pilih foto baru jika ingin mengganti.</span>
                    </div>
                </div>

                <div class="aksi-form">
                    <button type="submit" class="btn btn-primary">Simpan Informasi</button>
                </div>
            </form>
        </div>
    </section>

    {{-- 2. TAMBAH PENGUMUMAN --}}
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">Tambah Pengumuman</div>
        </div>

        <div class="panel-body">
            <form action="{{ route('admin.pengumuman.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="full">
                        <label for="judul">Judul Pengumuman</label>
                        <input type="text" id="judul" name="judul" class="form-control"
                            value="{{ old('judul') }}" maxlength="255" required>
                    </div>

                    <div class="full">
                        <label for="isi">Isi Pengumuman</label>
                        <textarea id="isi" name="isi" class="form-control" required
                            placeholder="Tulis informasi yang ingin disampaikan...">{{ old('isi') }}</textarea>
                    </div>

                    <div>
                        <label for="aktif">Status Pengumuman</label>
                        <select id="aktif" name="aktif" class="form-control" required>
                            <option value="1">Aktif — tampil ke pelanggan</option>
                            <option value="0">Nonaktif — disembunyikan</option>
                        </select>
                    </div>
                </div>

                <div class="aksi-form">
                    <button type="submit" class="btn btn-primary">Tambah Pengumuman</button>
                </div>
            </form>
        </div>
    </section>

    {{-- 3. DAFTAR PENGUMUMAN --}}
    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">Daftar Pengumuman</div>
            <span class="panel-tag">{{ $daftarPengumuman->count() }} Pengumuman</span>
        </div>

        @forelse($daftarPengumuman as $item)
            <article class="ann {{ $item->aktif ? '' : 'nonaktif' }}">
                <div class="ann-top">
                    <div>
                        <h3 class="ann-title">{{ $item->judul }}</h3>
                        <p class="ann-text">{{ $item->isi }}</p>
                    </div>

                    <span class="status {{ $item->aktif ? 'aktif' : 'nonaktif' }}">
                        {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="ann-aksi">
                    {{-- Edit: klik untuk membuka form di bawahnya --}}
                    <details>
                        <summary><span class="btn btn-edit">Edit</span></summary>

                        <form action="{{ route('admin.pengumuman.update', $item->id) }}" method="POST" class="form-edit">
                            @csrf
                            @method('PUT')

                            <div class="form-grid">
                                <div class="full">
                                    <label>Judul Pengumuman</label>
                                    <input type="text" name="judul" class="form-control"
                                        value="{{ $item->judul }}" maxlength="255" required>
                                </div>

                                <div class="full">
                                    <label>Isi Pengumuman</label>
                                    <textarea name="isi" class="form-control" required>{{ $item->isi }}</textarea>
                                </div>

                                <div>
                                    <label>Status</label>
                                    <select name="aktif" class="form-control" required>
                                        <option value="1" @selected((bool) $item->aktif)>Aktif</option>
                                        <option value="0" @selected(! (bool) $item->aktif)>Nonaktif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="aksi-form">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </details>

                    {{-- Hapus: muncul kotak konfirmasi bawaan browser --}}
                    <form action="{{ route('admin.pengumuman.destroy', $item->id) }}" method="POST"
                        onsubmit="return confirm('Hapus pengumuman ini? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="kosong">Belum ada pengumuman. Silakan buat pengumuman pertama.</div>
        @endforelse
    </section>

</div>
@endsection