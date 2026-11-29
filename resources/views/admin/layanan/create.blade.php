@extends('admin.layouts.app')

@section('title', 'Tambah Layanan')

@push('styles')
<style>
    .fm-page, .fm-page * { box-sizing: border-box; }
    .fm-page {
        --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
        --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
        --line: #ebe3da;
        max-width: 1120px; margin: 8px auto 28px; color: #1e293b;
    }
    .fm-page button, .fm-page input, .fm-page textarea { font-family: inherit; }
    .fm-page [hidden] { display: none !important; }

    /* kartu */
    .fm-page .fm-card { overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
    .fm-page .fm-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 16px 28px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
    .fm-page .fm-title { margin: 0; font-size: 17px; font-weight: 800; }
    .fm-page .fm-body { padding: 26px 28px; }

    /* tombol */
    .fm-page .fm-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 40px; padding: 8px 20px; border: 1px solid transparent; border-radius: 9px; font-size: 14px; font-weight: 700; text-decoration: none; white-space: nowrap; cursor: pointer; transition: background .15s, border-color .15s, transform .15s; }
    .fm-page .fm-btn-main { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
    .fm-page .fm-btn-main:hover { color: #fff; background: var(--brand-hover); transform: translateY(-1px); }
    .fm-page .fm-btn-line { color: #536682; background: #fff; border-color: #e8dfd5; }
    .fm-page .fm-btn-line:hover { color: #536682; background: var(--brand-soft); border-color: var(--brand-border); }
    .fm-page .fm-btn-danger { color: #b42318; background: #fff; border-color: #f3c9c6; }
    .fm-page .fm-btn-danger:hover { background: #fdeeee; }
    .fm-page .fm-btn-sm { min-height: 36px; padding: 6px 14px; font-size: 13px; }

    /* pesan error */
    .fm-page .fm-notice { padding: 11px 16px; margin-bottom: 14px; color: #8f2a29; background: #fdeeee; border: 1px solid #f6cccc; border-radius: 10px; font-size: 13px; line-height: 1.6; }
    .fm-page .fm-notice ul { padding-left: 20px; margin: 4px 0 0; }

    /* susunan: form di kiri, foto di kanan */
    .fm-page .fm-layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 36px; align-items: start; }
    .fm-page .fm-fields { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 22px 18px; }
    .fm-page .fm-g { display: flex; flex-direction: column; gap: 7px; min-width: 0; grid-column: span 3; }
    .fm-page .fm-g.w4 { grid-column: span 4; }
    .fm-page .fm-g.w2 { grid-column: span 2; }
    .fm-page .fm-g.full { grid-column: 1 / -1; }
    .fm-page .fm-g label, .fm-page .fm-lbl { font-size: 14px; font-weight: 700; }
    .fm-page .fm-g label span { color: #dc3545; }
    .fm-page .fm-g label em, .fm-page .fm-lbl em { color: #7b879b; font-style: normal; font-weight: 400; }
    .fm-page .fm-control { display: block; width: 100%; min-height: 44px; padding: 9px 14px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 14px; outline: none; transition: border-color .15s, box-shadow .15s; }
    .fm-page .fm-control:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
    .fm-page textarea.fm-control { min-height: 120px; resize: vertical; line-height: 1.55; }
    .fm-page .fm-help { color: #7b879b; font-size: 12.5px; line-height: 1.5; }

    /* total harga: kotak ringkas di dalam baris harga */
    .fm-page .fm-total { display: flex; flex-direction: column; justify-content: center; min-height: 44px; padding: 6px 14px; background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 9px; }
    .fm-page .fm-total b { color: var(--brand-dark); font-size: 18px; font-weight: 800; white-space: nowrap; }

    /* foto */
    .fm-page .fm-photo { padding: 16px; background: #fdfaf7; border: 1px dashed var(--brand-border); border-radius: 10px; }
    .fm-page .fm-preview { position: relative; display: flex; align-items: center; justify-content: center; width: 100%; aspect-ratio: 4 / 3; overflow: hidden; color: #b99a7c; background: #fff; border: 1px solid var(--line); border-radius: 8px; text-align: center; }
    .fm-page .fm-preview img { display: none; width: 100%; height: 100%; object-fit: cover; cursor: zoom-in; }
    .fm-page .fm-preview.ada img { display: block; }
    .fm-page .fm-preview.ada .fm-ph { display: none; }
    .fm-page .fm-ph { font-size: 12px; line-height: 1.5; }
    .fm-page .fm-ph svg { display: block; width: 30px; height: 30px; margin: 0 auto 4px; stroke: #d9a877; fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .fm-page .fm-photo-btns { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
    .fm-page .fm-file { position: absolute; width: 1px; height: 1px; overflow: hidden; opacity: 0; pointer-events: none; }
    .fm-page .fm-file:focus-visible + .fm-pick { box-shadow: 0 0 0 4px var(--brand-ring); }
    .fm-page .fm-fileinfo { margin: 8px 0 0; color: #475569; font-size: 12px; word-break: break-all; }
    .fm-page .fm-fileerror { margin: 8px 0 0; color: #dc3545; font-size: 12px; font-weight: 600; }
    .fm-page .fm-fileinfo:empty, .fm-page .fm-fileerror:empty { display: none; }

    /* tombol simpan */
    .fm-page .fm-actions { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 28px; background: #fdfaf7; border-top: 1px solid var(--line); }

    /* jendela foto besar */
    .fm-lb { display: none; position: fixed; inset: 0; z-index: 3000; align-items: center; justify-content: center; padding: 20px; background: rgba(15,23,42,.72); }
    .fm-lb.show { display: flex; }
    .fm-lb-box { position: relative; width: min(520px, calc(100vw - 40px)); height: min(520px, calc(100vh - 40px)); overflow: hidden; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.35); animation: fmLbIn .2s ease; }
    .fm-lb-box img { display: block; width: 100%; height: 100%; padding: 22px; object-fit: contain; }
    .fm-lb-close { position: absolute; top: 12px; right: 12px; z-index: 2; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; padding: 0; color: #536682; background: #fff; border: 1px solid #ebe3da; border-radius: 50%; box-shadow: 0 3px 10px rgba(0,0,0,.12); cursor: pointer; transition: color .15s, background .15s, border-color .15s; }
    .fm-lb-close svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.4; stroke-linecap: round; }
    .fm-lb-close:hover { color: #dc3545; background: #fdeeee; border-color: #f3c9c6; }
    .fm-lb-close:focus-visible { outline: 0; box-shadow: 0 0 0 4px rgba(224,127,46,.35); }
    @keyframes fmLbIn { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: none; } }

    @media (max-width: 800px) {
        .fm-page .fm-layout { grid-template-columns: 1fr; }
        .fm-page .fm-photo { order: -1; }
        .fm-page .fm-preview { max-height: 220px; }
    }
    @media (max-width: 560px) {
        .fm-page .fm-g, .fm-page .fm-g.w4, .fm-page .fm-g.w2 { grid-column: 1 / -1; }
    }
</style>
@endpush

@section('content')
<div class="fm-page">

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
            <h2 class="fm-title">Tambah Layanan</h2>
            <a href="{{ route('admin.layanan.index') }}" class="fm-btn fm-btn-line fm-btn-sm">← Kembali</a>
        </div>

        {{-- enctype wajib ada supaya foto bisa dikirim --}}
        <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="fm-body">
                <div class="fm-layout">

                    {{-- Kiri: data layanan --}}
                    <div class="fm-fields">

                        <div class="fm-g w4">
                            <label for="nama_servis">Nama Layanan <span>*</span></label>
                            <input id="nama_servis" name="nama_servis" type="text" class="fm-control"
                                   value="{{ old('nama_servis') }}"
                                   placeholder="Contoh: Ganti Oli Mesin" maxlength="255" required>
                        </div>

                        <div class="fm-g w2">
                            <label for="estimasi_waktu">Estimasi (menit) <span>*</span></label>
                            <input id="estimasi_waktu" name="estimasi_waktu" type="number" class="fm-control"
                                   value="{{ old('estimasi_waktu', 30) }}" min="1" step="1" required>
                        </div>

                        <div class="fm-g full">
                            <label for="deskripsi">Deskripsi Layanan <span>*</span></label>
                            <textarea id="deskripsi" name="deskripsi" class="fm-control" rows="4"
                                      placeholder="Jelaskan layanan atau pekerjaan yang dilakukan..."
                                      required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="fm-g w2">
                            <label for="harga_barang">Harga Barang (Rp) <span>*</span></label>
                            <input id="harga_barang" name="harga_barang" type="number" class="fm-control"
                                   value="{{ old('harga_barang', 0) }}" min="0" step="1" required>
                        </div>

                        <div class="fm-g w2">
                            <label for="biaya_jasa">Biaya Jasa (Rp) <span>*</span></label>
                            <input id="biaya_jasa" name="biaya_jasa" type="number" class="fm-control"
                                   value="{{ old('biaya_jasa', 0) }}" min="0" step="1" required>
                        </div>

                        <div class="fm-g w2">
                            <span class="fm-lbl">Total Harga</span>
                            <div class="fm-total"><b id="totalHarga">Rp0</b></div>
                        </div>

                        <small class="fm-help full" style="grid-column:1/-1;margin-top:-6px;">
                            Total = harga barang + biaya jasa, dihitung otomatis. Harga akhir tetap dihitung server saat booking.
                        </small>
                    </div>

                    {{-- Kanan: foto layanan --}}
                    <div class="fm-g" style="grid-column:auto;">
                        <span class="fm-lbl">Foto Layanan <em>(opsional)</em></span>

                        <div class="fm-photo">
                            <div class="fm-preview" id="fotoPreview">
                                <div class="fm-ph">
                                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                    Belum ada foto
                                </div>
                                <img id="fotoGambar" src="" alt="Pratinjau foto layanan" title="Klik untuk memperbesar">
                            </div>

                            <div class="fm-photo-btns">
                                <input id="gambar" name="gambar" type="file" class="fm-file" accept="image/jpeg,image/png,image/webp">
                                <label for="gambar" class="fm-btn fm-btn-main fm-btn-sm fm-pick" id="fotoPilih">Pilih Foto</label>
                                <button type="button" class="fm-btn fm-btn-line fm-btn-sm" id="fotoPerbesar" hidden>Perbesar</button>
                                <button type="button" class="fm-btn fm-btn-danger fm-btn-sm" id="fotoHapus" hidden>Hapus</button>
                            </div>

                            <p class="fm-fileinfo" id="fotoInfo"></p>
                            <p class="fm-fileerror" id="fotoError" role="alert"></p>
                        </div>

                        <small class="fm-help">JPG, PNG, atau WEBP, maksimal 2 MB. Disarankan landscape (4:3).</small>
                        @error('gambar') <small class="fm-help" style="color:#dc3545;">{{ $message }}</small> @enderror
                    </div>

                </div>
            </div>

            <div class="fm-actions">
                <a href="{{ route('admin.layanan.index') }}" class="fm-btn fm-btn-line">Batal</a>
                <button type="submit" class="fm-btn fm-btn-main">Simpan Layanan</button>
            </div>
        </form>
    </section>
</div>

{{-- Jendela foto besar --}}
<div class="fm-lb" id="fotoLb" aria-hidden="true">
    <div class="fm-lb-box" role="dialog" aria-modal="true" aria-label="Foto layanan">
        <button type="button" class="fm-lb-close" id="fotoLbTutup" aria-label="Tutup"><svg viewBox="0 0 24 24" aria-hidden="true"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg></button>
        <img id="fotoLbGambar" src="" alt="Foto layanan">
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const $ = id => document.getElementById(id);

    /* ---------- Total harga (hanya pratinjau) ---------- */
    const barang = $('harga_barang'), jasa = $('biaya_jasa');

    function hitungTotal() {
        $('totalHarga').textContent = 'Rp' + ((Number(barang.value) || 0) + (Number(jasa.value) || 0)).toLocaleString('id-ID');
    }

    barang.addEventListener('input', hitungTotal);
    jasa.addEventListener('input', hitungTotal);
    hitungTotal();

    /* ---------- Foto: pratinjau, cek file, perbesar ---------- */
    const input = $('gambar'), preview = $('fotoPreview'), gambar = $('fotoGambar');
    const info = $('fotoInfo'), galat = $('fotoError');
    const btnPilih = $('fotoPilih'), btnBesar = $('fotoPerbesar'), btnHapus = $('fotoHapus');
    const lb = $('fotoLb');

    const BOLEH = ['image/jpeg', 'image/png', 'image/webp'];
    const BATAS = 2 * 1024 * 1024;   // 2 MB
    let alamat = null;

    function kosongkan() {
        if (alamat) URL.revokeObjectURL(alamat);

        alamat = null;
        input.value = '';
        gambar.removeAttribute('src');
        preview.classList.remove('ada');
        btnBesar.hidden = btnHapus.hidden = true;
        btnPilih.textContent = 'Pilih Foto';
        info.textContent = '';
    }

    const ukuran = b => b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';

    input.addEventListener('change', () => {
        const berkas = input.files[0];

        galat.textContent = '';

        if (!berkas) return kosongkan();

        if (!BOLEH.includes(berkas.type)) {
            kosongkan();
            galat.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
            return;
        }

        if (berkas.size > BATAS) {
            kosongkan();
            galat.textContent = 'Ukuran foto terlalu besar (' + ukuran(berkas.size) + '). Maksimal 2 MB.';
            return;
        }

        if (alamat) URL.revokeObjectURL(alamat);

        alamat = URL.createObjectURL(berkas);
        gambar.src = alamat;
        preview.classList.add('ada');
        btnBesar.hidden = btnHapus.hidden = false;
        btnPilih.textContent = 'Ganti Foto';
        info.textContent = berkas.name + ' (' + ukuran(berkas.size) + ')';
    });

    btnHapus.addEventListener('click', () => { galat.textContent = ''; kosongkan(); });

    // perbesar: klik pratinjau atau tombol Perbesar, klik di mana saja untuk menutup
    function bukaFoto() {
        if (!alamat) return;

        $('fotoLbGambar').src = alamat;
        lb.classList.add('show');
        lb.setAttribute('aria-hidden', 'false');
    }

    function tutupFoto() {
        lb.classList.remove('show');
        lb.setAttribute('aria-hidden', 'true');
    }

    gambar.addEventListener('click', bukaFoto);
    btnBesar.addEventListener('click', bukaFoto);
    lb.addEventListener('click', e => { if (e.target === lb || e.target.closest('#fotoLbTutup')) tutupFoto(); });
    document.addEventListener('keydown', e => e.key === 'Escape' && tutupFoto());
})();
</script>
@endpush