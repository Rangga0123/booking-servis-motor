@extends('admin.layouts.app')

@section('title', 'Edit Mekanik')

@push('styles')
<style>
    .fm-page, .fm-page * { box-sizing: border-box; }
    .fm-page {
        --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
        --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
        --line: #ebe3da;
        max-width: 860px; margin: 8px auto 28px; color: #1e293b;
    }
    .fm-page button, .fm-page input, .fm-page select { font-family: inherit; }

    /* kartu */
    .fm-page .fm-card { overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
    .fm-page .fm-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 16px 28px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
    .fm-page .fm-title { margin: 0; font-size: 17px; font-weight: 800; }
    .fm-page .fm-body { padding: 26px 28px; }

    /* tombol */
    .fm-page .fm-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 40px; padding: 8px 20px; border: 1px solid transparent; border-radius: 9px; font-size: 14px; font-weight: 700; text-decoration: none; white-space: nowrap; cursor: pointer; transition: background .15s, border-color .15s, transform .15s; }
    .fm-page .fm-btn-main { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
    .fm-page .fm-btn-main:hover { color: #fff; background: var(--brand-hover); transform: translateY(-1px); }
    .fm-page .fm-btn-line { color: #536682; background: #fff; border-color: #e8dfd5; }
    .fm-page .fm-btn-line:hover { color: #536682; background: var(--brand-soft); border-color: var(--brand-border); }
    .fm-page .fm-btn-sm { min-height: 36px; padding: 6px 14px; font-size: 13px; }

    /* pesan error */
    .fm-page .fm-notice { padding: 11px 16px; margin-bottom: 14px; color: #8f2a29; background: #fdeeee; border: 1px solid #f6cccc; border-radius: 10px; font-size: 13px; line-height: 1.6; }
    .fm-page .fm-notice ul { padding-left: 20px; margin: 4px 0 0; }

    /* form: nama dan spesialisasi sebaris, status di bawahnya */
    .fm-page .fm-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px 18px; }
    .fm-page .fm-g { display: flex; flex-direction: column; gap: 7px; min-width: 0; }
    .fm-page .fm-g label { font-size: 14px; font-weight: 700; }
    .fm-page .fm-g label span { color: #dc3545; }
    .fm-page .fm-control { display: block; width: 100%; min-height: 44px; padding: 9px 14px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 14px; outline: none; transition: border-color .15s, box-shadow .15s; }
    .fm-page .fm-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
    .fm-page .fm-control::placeholder { color: #b8a899; }
    .fm-page select.fm-control { cursor: pointer; }

    /* tombol simpan */
    .fm-page .fm-actions { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 28px; background: #fdfaf7; border-top: 1px solid var(--line); }

    @media (max-width: 640px) {
        .fm-page .fm-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="fm-page">

    {{-- Daftar error jika isian tidak valid --}}
    @if ($errors->any())
        <div class="fm-notice" role="alert">
            <strong>Periksa kembali data yang diisi.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="fm-card">
        <div class="fm-head">
            <h2 class="fm-title">Informasi Mekanik</h2>
            <a href="{{ route('admin.mekanik.index') }}" class="fm-btn fm-btn-line fm-btn-sm">← Kembali ke Data Mekanik</a>
        </div>

        {{-- Form edit: dikirim ke route update dengan metode PUT --}}
        <form action="{{ route('admin.mekanik.update', $mekanik->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="fm-body">
                <div class="fm-grid">
                    <div class="fm-g">
                        <label for="nama_mekanik">Nama Mekanik <span>*</span></label>
                        <input type="text" id="nama_mekanik" name="nama_mekanik" value="{{ old('nama_mekanik', $mekanik->nama_mekanik) }}"
                               required maxlength="255" class="fm-control">
                    </div>

                    <div class="fm-g">
                        <label for="spesialisasi">Spesialisasi <span>*</span></label>
                        <input type="text" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $mekanik->spesialisasi) }}"
                               required maxlength="255" class="fm-control">
                    </div>

                    <div class="fm-g">
                        <label for="status">Status <span>*</span></label>
                        <select id="status" name="status" required class="fm-control">
                            <option value="aktif" @selected(old('status', $mekanik->status) === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(old('status', $mekanik->status) === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="fm-actions">
                <a href="{{ route('admin.mekanik.index') }}" class="fm-btn fm-btn-line">Batal</a>
                <button type="submit" class="fm-btn fm-btn-main">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection