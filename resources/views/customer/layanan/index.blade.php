@extends('customer.layouts.app')

@section('title', 'Layanan & Harga')

@push('styles')
<style>
.pg, .pg * { box-sizing: border-box; }

.pg {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 0 28px; color: #1e293b;
}

.pg button, .pg input, .pg select, .pg textarea { font-family: inherit; }

/* ---------- Ringkasan (satu panel: kartu utama + kotak gradasi) ---------- */
.pg-sum { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); margin-bottom: 14px; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); }

.pg-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 10px 16px; text-align: center; color: #fff; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.pg-main small { display: block; color: rgba(255,255,255,.88); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.pg-main strong { display: block; margin-top: 1px; color: #fff; font-size: 26px; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.25); }
.pg-main em { margin-top: 2px; color: rgba(255,255,255,.9); font-size: 11px; font-style: normal; font-weight: 600; }

.pg-sgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }

.pg-cell { position: relative; display: flex; align-items: center; justify-content: center; gap: 9px; min-width: 0; padding: 12px 10px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); transition: filter .2s ease; }
.pg-cell:hover { filter: brightness(1.04); }
.pg-ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.pg-ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.pg-txt { min-width: 0; text-align: center; }
.pg-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.pg-cell strong { display: block; margin-top: 1px; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.28); }
.pg-cell em { display: block; margin-top: 1px; overflow: hidden; color: rgba(255,255,255,.85); font-size: 11px; font-style: normal; text-overflow: ellipsis; white-space: nowrap; }
.pg-cell.t-ok   { --g1: #2a8a58; --g2: #40a66f; }
.pg-cell.t-bad  { --g1: #c2474a; --g2: #d96563; }
.pg-cell.t-info { --g1: #3a6fb5; --g2: #548bcd; }

/* kartu pembungkus */
.pg-card { min-width: 0; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.pg-card-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); border-radius: 12px 12px 0 0; }
.pg-card-title { margin: 0; color: #1e293b; font-size: 16px; font-weight: 800; line-height: 1.4; }
.pg-card-sub { margin: 2px 0 0; color: #7b879b; font-size: 12.5px; line-height: 1.5; }

/* tombol */
.pg-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 36px; padding: 7px 16px; border: 1px solid transparent; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; cursor: pointer; transition: transform .15s ease, background .15s ease, border-color .15s ease; }
.pg-btn svg { width: 14px; height: 14px; flex-shrink: 0; stroke: currentColor; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
.pg-btn-line { color: #536682; background: #fff; border-color: #e8dfd5; }
.pg-btn-line:hover { background: var(--brand-soft); border-color: var(--brand-border); }
.pg-btn-line.aktif { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand); }
.pg-btn-reset { display: none; color: #b42318; background: #fff; border-color: #f3c9c6; }
.pg-btn-reset:hover { background: #fdeeee; }
.pg-btn-reset.show { display: inline-flex; }

/* toolbar */
.pg-toolbar { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; padding: 14px 20px 0; }

.pg-search { position: relative; width: 260px; max-width: 100%; margin-left: auto; }
.pg-search input { display: block; width: 100%; height: 36px; padding: 0 42px 0 12px; color: #243653; background: #fdfaf7; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; outline: none; transition: border-color .15s, box-shadow .15s; }
.pg-search input:focus { background: #fff; border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-ring); }
.pg-search button { position: absolute; top: 3px; right: 3px; display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; padding: 0; background: var(--brand); border: 0; border-radius: 7px; cursor: pointer; transition: background .15s; }
.pg-search button:hover { background: var(--brand-hover); }
.pg-search button svg { width: 15px; height: 15px; stroke: #fff; fill: none; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }

/* dropdown (Urutkan, Harga, Waktu) */
.pg-colwrap { position: relative; }
.pg-colmenu { display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 10; min-width: 210px; padding: 6px; background: #fff; border: 1px solid var(--line); border-radius: 10px; box-shadow: 0 10px 26px rgba(120,70,20,.14); }
.pg-colmenu.show { display: block; }

.pg-ddopt { position: relative; display: block; cursor: pointer; }
.pg-ddopt input { position: absolute; opacity: 0; pointer-events: none; }
.pg-ddopt span { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 8px 10px; border-radius: 6px; color: #475569; font-size: 13px; font-weight: 600; white-space: nowrap; }
.pg-ddopt:hover span { background: var(--brand-soft); }
.pg-ddopt input:checked + span { color: var(--brand-dark); background: var(--brand-soft); font-weight: 800; }
.pg-ddopt input:checked + span::after { content: "\2713"; color: var(--brand); font-weight: 800; }
.pg-ddopt input:focus-visible + span { box-shadow: 0 0 0 3px var(--brand-ring); }

/* ---------- Katalog kartu layanan (4 kolom) ---------- */
.pg-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; padding: 16px 20px 4px; }

.pg-item { display: flex; flex-direction: column; min-width: 0; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 3px 12px rgba(120,70,20,.06); transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
.pg-item:hover { transform: translateY(-3px); border-color: var(--brand-border); box-shadow: 0 10px 26px rgba(120,70,20,.14); }

/* foto (tombol, bisa diklik untuk memperbesar) */
.pg-photo { position: relative; display: block; width: 100%; aspect-ratio: 4 / 3; padding: 0; overflow: hidden; background: #fdf3e8; border: 0; border-bottom: 1px solid var(--line); cursor: zoom-in; }
.pg-photo img { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .3s ease; }
.pg-photo:hover img { transform: scale(1.06); }
.pg-photo:focus-visible { outline: 0; box-shadow: inset 0 0 0 3px var(--brand); }

.pg-photo .ph { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
.pg-photo .ph svg { width: 52px; height: 52px; stroke: #d9a877; fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }

/* ikon kaca pembesar saat foto disorot */
.pg-photo .zoom { position: absolute; inset: 0; z-index: 2; display: flex; align-items: center; justify-content: center; background: rgba(70,35,8,.38); opacity: 0; transition: opacity .15s ease; }
.pg-photo:hover .zoom, .pg-photo:focus-visible .zoom { opacity: 1; }
.pg-photo .zoom svg { width: 30px; height: 30px; stroke: #fff; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

/* belum ada foto, atau foto gagal dimuat */
.pg-photo.kosong, .pg-photo.rusak { cursor: default; }
.pg-photo.kosong .zoom, .pg-photo.rusak .zoom, .pg-photo.rusak img { display: none; }

.pg-body { display: flex; flex: 1; flex-direction: column; padding: 14px 16px 16px; }
.pg-name { margin: 0; color: #1e293b; font-size: 15.5px; font-weight: 800; line-height: 1.35; }
.pg-desc { display: -webkit-box; min-height: calc(12.5px * 1.55 * 2); margin: 4px 0 0; overflow: hidden; color: #64748b; font-size: 12.5px; line-height: 1.55; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }

.pg-rows { margin: 12px 0 12px; }
.pg-rows div { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 7px 0; border-top: 1px dashed #eadfd2; font-size: 13px; }
.pg-rows dt { color: #7b879b; font-weight: 600; }
.pg-rows dd { margin: 0; color: #1e293b; font-weight: 700; font-variant-numeric: tabular-nums; text-align: right; }

.pg-total { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: auto; padding: 10px 12px; background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 9px; }
.pg-total span { color: #8a4516; font-size: 11.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
.pg-total strong { color: var(--brand-dark); font-size: 16px; font-weight: 800; font-variant-numeric: tabular-nums; }

.pg-empty-cell { grid-column: 1 / -1; padding: 40px 20px; color: #64748b; text-align: center; }
.pg-empty-cell[hidden] { display: none; }

/* info dan halaman */
.pg-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 20px 16px; }
.pg-info { color: #475569; font-size: 13px; }
.pg-pager { display: flex; }
.pg-pager button, .pg-pager span { min-height: 34px; padding: 0 14px; margin-left: -1px; color: #495057; background: #fff; border: 1px solid #e0d6ca; font-size: 13px; font-weight: 600; }
.pg-pager button { cursor: pointer; }
.pg-pager button:hover:not(:disabled) { background: var(--brand-soft); }
.pg-pager button:disabled { color: #adb5bd; background: #f8f9fa; cursor: default; }
.pg-pager span { display: inline-flex; align-items: center; color: #fff; background: var(--brand); border-color: var(--brand); }
.pg-pager > :first-child { margin-left: 0; border-radius: 8px 0 0 8px; }
.pg-pager > :last-child { border-radius: 0 8px 8px 0; }

/* ---------- Jendela foto besar ---------- */
.pg-lb { display: none; position: fixed; inset: 0; z-index: 3000; align-items: center; justify-content: center; padding: 20px; background: rgba(15,23,42,.72); }
.pg-lb.show { display: flex; }
.pg-lb-box { position: relative; display: flex; flex-direction: column; width: min(560px, calc(100vw - 40px)); max-height: calc(100vh - 40px); overflow: hidden; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.35); animation: pgLbIn .2s ease; }
.pg-lb-img { display: flex; flex: 1; align-items: center; justify-content: center; min-height: 0; background: #fdf3e8; }
.pg-lb-img img { display: block; width: 100%; max-height: calc(100vh - 140px); object-fit: contain; }
.pg-lb-cap { padding: 12px 18px; color: #1e293b; background: #fff; border-top: 1px solid var(--line); font-size: 15px; font-weight: 800; text-align: center; }
.pg-lb-close { position: absolute; top: 12px; right: 12px; z-index: 2; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; padding: 0; color: #536682; background: #fff; border: 1px solid #ebe3da; border-radius: 50%; box-shadow: 0 3px 10px rgba(0,0,0,.12); cursor: pointer; transition: color .15s, background .15s, border-color .15s; }
.pg-lb-close svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.4; stroke-linecap: round; }
.pg-lb-close:hover { color: #dc3545; background: #fdeeee; border-color: #f3c9c6; }
.pg-lb-close:focus-visible { outline: 0; box-shadow: 0 0 0 4px rgba(224,127,46,.35); }
@keyframes pgLbIn { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: none; } }

/* ---------- Layar kecil ---------- */
@media (max-width: 1100px) {
    .pg-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 900px) {
    .pg-sum { grid-template-columns: 1fr; }
    .pg-main { border-right: 0; border-bottom: 2px solid #fff; }
    .pg-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 700px) {
    .pg-search { width: 100%; margin-left: 0; order: 9; }
}
@media (max-width: 600px) {
    .pg-sgrid { grid-template-columns: 1fr 1fr; }
    .pg-cell { gap: 7px; padding: 12px 8px; }
    .pg-cell:last-child:nth-child(odd) { grid-column: 1 / -1; }
    .pg-ico { display: none; }
    .pg-cell strong { font-size: 16px; }
    .pg-grid { grid-template-columns: 1fr; padding: 14px 14px 4px; }
    .pg-toolbar { padding: 14px 14px 0; }
}
@media (max-width: 480px) {
    .pg-lb { padding: 12px; }
}
</style>
@endpush

@section('content')
@php
    $services = $services ?? collect();

    // Format angka jadi rupiah, contoh 150000 -> Rp150.000
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    // Total harga = harga barang + biaya jasa
    $totalOf = fn ($s) => (float) (($s->harga_barang ?? 0) + ($s->biaya_jasa ?? 0));

    // Ubah menit jadi teks, contoh 45 -> "45 menit", 90 -> "1 jam 30 menit", 120 -> "2 jam"
    $waktu = function ($menit) {
        $menit = (int) $menit;

        if ($menit <= 0) {
            return '-';
        }

        if ($menit < 60) {
            return $menit . ' menit';
        }

        $sisa = $menit % 60;

        return intdiv($menit, 60) . ' jam' . ($sisa ? ' ' . $sisa . ' menit' : '');
    };

    // Data bisa berupa collection biasa atau hasil paginate
    $items = method_exists($services, 'items') ? collect($services->items()) : collect($services);

    // Angka untuk kotak ringkasan
    $semuaTotal = $items->map($totalOf);
    $hargaAda   = $semuaTotal->filter(fn ($t) => $t > 0);   // layanan Rp0 tidak dihitung sebagai terendah
    $menitAda   = $items->map(fn ($s) => (int) ($s->estimasi_waktu ?? 0))->filter(fn ($m) => $m > 0);

    // Layanan di balik angka ringkasan (namanya ditampilkan di bawah angka)
    $termurah = $items->filter(fn ($s) => $totalOf($s) > 0)->sortBy($totalOf)->first();
    $termahal = $items->sortByDesc($totalOf)->first();
    $tercepat = $items->filter(fn ($s) => (int) ($s->estimasi_waktu ?? 0) > 0)->sortBy(fn ($s) => (int) $s->estimasi_waktu)->first();
@endphp

<div class="pg">

    @if ($items->isEmpty())

        <section class="pg-card">
            <div class="pg-empty-cell">Belum ada layanan yang tersedia. Silakan cek kembali nanti.</div>
        </section>

    @else

        {{-- Ringkasan --}}
        <section class="pg-sum">

            <div class="pg-main">
                <small>Total Layanan</small>
                <strong>{{ $items->count() }}</strong>
                <em>layanan servis tersedia</em>
            </div>

            <div class="pg-sgrid">

                <div class="pg-cell t-ok">
                    <div class="pg-ico">
                        <svg viewBox="0 0 24 24"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg>
                    </div>
                    <div class="pg-txt">
                        <small>Harga Terendah</small>
                        <strong>{{ $hargaAda->isNotEmpty() ? $rp($hargaAda->min()) : '-' }}</strong>
                        <em>{{ $termurah?->nama_servis ?? '-' }}</em>
                    </div>
                </div>

                <div class="pg-cell t-bad">
                    <div class="pg-ico">
                        <svg viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    </div>
                    <div class="pg-txt">
                        <small>Harga Tertinggi</small>
                        <strong>{{ $rp($semuaTotal->max()) }}</strong>
                        <em>{{ $termahal?->nama_servis ?? '-' }}</em>
                    </div>
                </div>

                <div class="pg-cell t-info">
                    <div class="pg-ico">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="pg-txt">
                        <small>Estimasi Tercepat</small>
                        <strong>{{ $menitAda->isNotEmpty() ? $waktu($menitAda->min()) : '-' }}</strong>
                        <em>{{ $tercepat?->nama_servis ?? '-' }}</em>
                    </div>
                </div>

            </div>
        </section>

        <section class="pg-card">

            <div class="pg-card-head">
                <div>
                    <h3 class="pg-card-title">Daftar Layanan Servis</h3>
                    <p class="pg-card-sub"></p>
                </div>
            </div>

            {{-- Satu baris: tiga dropdown filter, Reset, dan pencarian --}}
            <div class="pg-toolbar" id="toolbar">

                {{-- Urutkan --}}
                <div class="pg-colwrap pg-dd">
                    <button type="button" class="pg-btn pg-btn-line" data-judul="Urutkan">
                        <span class="t">Urutkan</span>
                        <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="pg-colmenu">
                        <label class="pg-ddopt"><input type="radio" name="urut" value="awal" checked><span>Semua</span></label>
                        <label class="pg-ddopt"><input type="radio" name="urut" value="termurah"><span>Termurah</span></label>
                        <label class="pg-ddopt"><input type="radio" name="urut" value="termahal"><span>Termahal</span></label>
                        <label class="pg-ddopt"><input type="radio" name="urut" value="tercepat"><span>Tercepat</span></label>
                    </div>
                </div>

                {{-- Rentang Harga --}}
                <div class="pg-colwrap pg-dd">
                    <button type="button" class="pg-btn pg-btn-line" data-judul="Harga">
                        <span class="t">Harga</span>
                        <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="pg-colmenu">
                        <label class="pg-ddopt"><input type="radio" name="harga" value="semua" checked><span>Semua harga</span></label>
                        <label class="pg-ddopt"><input type="radio" name="harga" value="murah"><span>&lt; Rp25.000</span></label>
                        <label class="pg-ddopt"><input type="radio" name="harga" value="sedang"><span>Rp25.000 - Rp50.000</span></label>
                        <label class="pg-ddopt"><input type="radio" name="harga" value="mahal"><span>&gt; Rp50.000</span></label>
                    </div>
                </div>

                {{-- Estimasi Waktu --}}
                <div class="pg-colwrap pg-dd">
                    <button type="button" class="pg-btn pg-btn-line" data-judul="Waktu">
                        <span class="t">Waktu</span>
                        <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="pg-colmenu">
                        <label class="pg-ddopt"><input type="radio" name="waktu" value="semua" checked><span>Semua waktu</span></label>
                        <label class="pg-ddopt"><input type="radio" name="waktu" value="cepat"><span>&le; 30 menit</span></label>
                        <label class="pg-ddopt"><input type="radio" name="waktu" value="sedang"><span>31 menit - 2 jam</span></label>
                        <label class="pg-ddopt"><input type="radio" name="waktu" value="lama"><span>&gt; 2 jam</span></label>
                    </div>
                </div>

                {{-- Reset (muncul kalau ada filter aktif) --}}
                <button type="button" class="pg-btn pg-btn-reset" id="btnReset">Reset</button>

                {{-- Pencarian --}}
                <div class="pg-search">
                    <input type="search" id="fCari" placeholder="Cari layanan" autocomplete="off">
                    <button type="button" id="btnCari" aria-label="Cari">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </button>
                </div>
            </div>

            {{-- Katalog kartu layanan --}}
            <div class="pg-grid" id="gridLayanan">

                @foreach ($items as $service)
                    @php
                        // Alamat foto (kolom "gambar" di tabel layanan). Kosong = belum ada foto.
                        $gambarUrl = ($service->gambar ?? null)
                            ? asset('storage/' . ltrim($service->gambar, '/'))
                            : null;
                    @endphp

                    {{-- data-* dibaca JavaScript untuk mencari, menyaring, dan mengurutkan --}}
                    <article class="pg-item"
                             data-i="{{ $loop->index }}"
                             data-total="{{ $totalOf($service) }}"
                             data-menit="{{ (int) ($service->estimasi_waktu ?? 0) }}"
                             data-cari="{{ strtolower(($service->nama_servis ?? '') . ' ' . ($service->deskripsi ?? '')) }}">

                        @if ($gambarUrl)
                            {{-- Foto bisa diklik untuk diperbesar --}}
                            <button type="button" class="pg-photo"
                                    data-img="{{ $gambarUrl }}"
                                    data-nama="{{ $service->nama_servis }}"
                                    aria-label="Perbesar foto {{ $service->nama_servis }}">
                                <span class="ph">
                                    <svg viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
                                </span>
                                <img src="{{ $gambarUrl }}" alt="{{ $service->nama_servis }}" loading="lazy">
                                <span class="zoom">
                                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                                </span>
                            </button>
                        @else
                            {{-- Belum ada foto --}}
                            <div class="pg-photo kosong" title="Belum ada foto">
                                <span class="ph">
                                    <svg viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
                                </span>
                            </div>
                        @endif

                        <div class="pg-body">
                            <h4 class="pg-name">{{ $service->nama_servis }}</h4>
                            <p class="pg-desc">{{ $service->deskripsi ?: '-' }}</p>

                            <dl class="pg-rows">
                                <div><dt>Harga Barang</dt><dd>{{ $rp($service->harga_barang ?? 0) }}</dd></div>
                                <div><dt>Biaya Jasa</dt><dd>{{ $rp($service->biaya_jasa ?? 0) }}</dd></div>
                                <div><dt>Estimasi Waktu</dt><dd>{{ $waktu($service->estimasi_waktu ?? 0) }}</dd></div>
                            </dl>

                            <div class="pg-total">
                                <span>Total</span>
                                <strong>{{ $rp($totalOf($service)) }}</strong>
                            </div>
                        </div>
                    </article>
                @endforeach

                {{-- Tampil kalau hasil pencarian kosong --}}
                <div class="pg-empty-cell" id="barisKosong" hidden>Layanan tidak ditemukan.</div>
            </div>

            <div class="pg-foot">
                <div class="pg-info" id="info"></div>
                <div class="pg-pager" id="pager"></div>
            </div>

        </section>

        {{-- Jendela foto besar --}}
        <div class="pg-lb" id="lb" aria-hidden="true">
            <div class="pg-lb-box" role="dialog" aria-modal="true" aria-label="Foto layanan">
                <button type="button" class="pg-lb-close" id="lbTutup" aria-label="Tutup"><svg viewBox="0 0 24 24" aria-hidden="true"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg></button>
                <div class="pg-lb-img"><img id="lbGambar" src="" alt=""></div>
                <div class="pg-lb-cap" id="lbNama"></div>
            </div>
        </div>

    @endif

</div>
@endsection

@push('scripts')
@if ($items->isNotEmpty())
<script>
(function () {
    // Cari, filter, urutkan, dan halaman untuk katalog layanan
    const grid        = document.getElementById('gridLayanan');
    const barisKosong = document.getElementById('barisKosong');
    const fCari       = document.getElementById('fCari');
    const btnCari     = document.getElementById('btnCari');
    const info        = document.getElementById('info');
    const pager       = document.getElementById('pager');

    // Semua kartu layanan (tanpa kotak "tidak ditemukan")
    const semuaKartu = Array.from(grid.querySelectorAll('.pg-item'));

    const PER_HALAMAN = 4;   // jumlah kartu per halaman
    let halaman = 1;
    let urutan  = 'awal';    // awal, termurah, termahal, atau tercepat
    let fHarga  = 'semua';   // semua, murah, sedang, mahal
    let fWaktu  = 'semua';   // semua, cepat, sedang, lama

    // Layanan tanpa estimasi waktu ditaruh paling akhir saat diurutkan "Tercepat"
    function menit(kartu) {
        return Number(kartu.dataset.menit) || 999999;
    }

    // Aturan urutan dua kartu. Kalau sama, ikut urutan awal.
    function bandingkan(a, b) {
        let selisih = 0;

        if (urutan === 'termurah') selisih = a.dataset.total - b.dataset.total;
        if (urutan === 'termahal') selisih = b.dataset.total - a.dataset.total;
        if (urutan === 'tercepat') selisih = menit(a) - menit(b);

        return selisih || (a.dataset.i - b.dataset.i);
    }

    // Filter rentang harga (berdasarkan total harga)
    function lolosHarga(kartu) {
        const total = Number(kartu.dataset.total);

        if (fHarga === 'murah')  return total < 25000;
        if (fHarga === 'sedang') return total >= 25000 && total <= 50000;
        if (fHarga === 'mahal')  return total > 50000;

        return true;
    }

    // Filter estimasi waktu (layanan tanpa estimasi tidak ikut kalau filter waktu dipakai)
    function lolosWaktu(kartu) {
        const m = Number(kartu.dataset.menit);

        if (fWaktu === 'semua') return true;
        if (m <= 0) return false;

        if (fWaktu === 'cepat')  return m <= 30;
        if (fWaktu === 'sedang') return m > 30 && m <= 120;
        if (fWaktu === 'lama')   return m > 120;

        return true;
    }

    function tampilkan() {
        const cari = fCari.value.toLowerCase().trim();

        // 1. saring (pencarian, harga, waktu), 2. urutkan
        const hasil = semuaKartu
            .filter(function (kartu) {
                return kartu.dataset.cari.includes(cari) && lolosHarga(kartu) && lolosWaktu(kartu);
            })
            .sort(bandingkan);

        // 3. ambil kartu untuk halaman yang aktif
        const jumlahHalaman = Math.max(1, Math.ceil(hasil.length / PER_HALAMAN));

        if (halaman > jumlahHalaman) halaman = jumlahHalaman;

        const awal = (halaman - 1) * PER_HALAMAN;
        const tampil = hasil.slice(awal, awal + PER_HALAMAN);

        semuaKartu.forEach(function (kartu) {
            kartu.style.display = 'none';
        });

        tampil.forEach(function (kartu) {
            kartu.style.display = '';
            grid.insertBefore(kartu, barisKosong);           // susun sesuai urutan
        });

        barisKosong.hidden = hasil.length > 0;

        info.textContent = hasil.length
            ? 'Menampilkan ' + (awal + 1) + ' sampai ' + (awal + tampil.length) + ' dari ' + hasil.length + ' layanan'
            : 'Tidak ada layanan';

        pager.innerHTML =
            '<button type="button" data-ke="-1"' + (halaman <= 1 ? ' disabled' : '') + '>Sebelumnya</button>' +
            '<span>' + halaman + '</span>' +
            '<button type="button" data-ke="1"' + (halaman >= jumlahHalaman ? ' disabled' : '') + '>Berikutnya</button>';
    }

    // ---------- Pencarian ----------
    fCari.addEventListener('input', function () {
        halaman = 1;
        tampilkan();
    });

    // Klik ikon cari (atau tekan Enter)
    btnCari.addEventListener('click', function () {
        halaman = 1;
        tampilkan();
        fCari.focus();
    });

    fCari.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            halaman = 1;
            tampilkan();
        }
    });

    // Tombol Sebelumnya / Berikutnya
    pager.addEventListener('click', function (event) {
        const tombol = event.target.closest('button');

        if (tombol) {
            halaman += Number(tombol.dataset.ke);
            tampilkan();
        }
    });

    // ---------- Buka / tutup dropdown (Urutkan, Harga, Waktu) ----------
    const semuaWrap = Array.from(document.querySelectorAll('#toolbar .pg-colwrap'));

    function tutupSemua(kecuali) {
        semuaWrap.forEach(function (wrap) {
            if (wrap !== kecuali) wrap.querySelector('.pg-colmenu').classList.remove('show');
        });
    }

    semuaWrap.forEach(function (wrap) {
        wrap.querySelector('.pg-btn').addEventListener('click', function () {
            tutupSemua(wrap);
            wrap.querySelector('.pg-colmenu').classList.toggle('show');
        });
    });

    // Klik di luar = semua dropdown tertutup
    document.addEventListener('click', function (event) {
        if (!event.target.closest('#toolbar .pg-colwrap')) tutupSemua(null);
    });

    // ---------- Filter ----------
    const dropdownFilter = Array.from(document.querySelectorAll('.pg-dd'));
    const btnReset       = document.getElementById('btnReset');

    // Judul tombol ikut pilihan yang aktif, contoh "Urutkan: Termurah"
    function perbaruiTombol() {
        let adaAktif = false;

        dropdownFilter.forEach(function (dd) {
            const tombol  = dd.querySelector('.pg-btn');
            const dipilih = dd.querySelector('input:checked');
            const bawaan  = dd.querySelector('input');            // pilihan pertama = bawaan
            const aktif   = dipilih !== bawaan;

            tombol.querySelector('.t').textContent =
                tombol.dataset.judul + (aktif ? ': ' + dipilih.nextElementSibling.textContent : '');
            tombol.classList.toggle('aktif', aktif);

            if (aktif) adaAktif = true;
        });

        btnReset.classList.toggle('show', adaAktif);
    }

    dropdownFilter.forEach(function (dd) {
        dd.addEventListener('change', function (event) {
            const nama = event.target.name;

            if (nama === 'urut')  urutan = event.target.value;
            if (nama === 'harga') fHarga = event.target.value;
            if (nama === 'waktu') fWaktu = event.target.value;

            dd.querySelector('.pg-colmenu').classList.remove('show');   // menu menutup setelah memilih

            halaman = 1;
            perbaruiTombol();
            tampilkan();
        });
    });

    // Reset semua filter
    btnReset.addEventListener('click', function () {
        urutan = 'awal';
        fHarga = 'semua';
        fWaktu = 'semua';

        dropdownFilter.forEach(function (dd) {
            dd.querySelector('input').checked = true;
        });

        halaman = 1;
        perbaruiTombol();
        tampilkan();
    });

    // ---------- Foto layanan ----------
    const lb       = document.getElementById('lb');
    const lbGambar = document.getElementById('lbGambar');
    const lbNama   = document.getElementById('lbNama');

    function bukaFoto(tombol) {
        lbGambar.src = tombol.dataset.img;
        lbGambar.alt = tombol.dataset.nama;
        lbNama.textContent = tombol.dataset.nama;

        lb.classList.add('show');
        lb.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function tutupFoto() {
        lb.classList.remove('show');
        lb.setAttribute('aria-hidden', 'true');
        lbGambar.src = '';
        document.body.style.overflow = '';
    }

    // Klik foto = perbesar
    grid.addEventListener('click', function (event) {
        const tombol = event.target.closest('button.pg-photo');

        if (tombol && !tombol.classList.contains('rusak')) bukaFoto(tombol);
    });

    // Foto gagal dimuat: tampilkan ikon pengganti dan matikan perbesar
    grid.addEventListener('error', function (event) {
        if (event.target.tagName === 'IMG') {
            const kotak = event.target.closest('.pg-photo');

            if (kotak) kotak.classList.add('rusak');
        }
    }, true);

    document.getElementById('lbTutup').addEventListener('click', tutupFoto);

    // Klik area gelap di luar kotak = tutup
    lb.addEventListener('click', function (event) {
        if (event.target === lb) tutupFoto();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && lb.classList.contains('show')) tutupFoto();
    });

    perbaruiTombol();
    tampilkan();
})();
</script>
@endif
@endpush