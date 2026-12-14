@extends('customer.layouts.app')

@section('title', 'Layanan & Harga')

@push('styles')
<style>
.pg, .pg * { box-sizing: border-box; }

.pg {
    --brand: #df812f;
    --brand-dark: #a85c20;
    --brand-soft: #fff7ef;
    --line: #eee6dd;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 18px;
    color: #263449;
}

.pg button, .pg input { font-family: inherit; }

/* Ringkasan */
.pg-sum {
    display: grid;
    grid-template-columns: .7fr 2fr;
    overflow: hidden;
    margin-bottom: 12px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 11px;
    box-shadow: 0 3px 12px rgba(80,50,20,.05);
}

.pg-main {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 9px 14px;
    color: #fff;
    text-align: center;
    background: linear-gradient(120deg,#d4772c,#e99a50);
    border-right: 2px solid #fff;
}

.pg-main small, .pg-cell small {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.pg-main strong {
    margin-top: 2px;
    font-size: 25px;
    line-height: 1.2;
    font-weight: 800;
}

.pg-main em {
    margin-top: 2px;
    font-size: 11px;
    font-style: normal;
}

.pg-sgrid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 2px;
    background: #fff;
}

.pg-cell {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 0;
    padding: 10px 8px;
    color: #fff;
    text-align: center;
    background: linear-gradient(110deg,var(--g1),var(--g2));
}

.pg-cell.t-ok { --g1:#278457; --g2:#43a675; }
.pg-cell.t-bad { --g1:#b94c50; --g2:#d66b69; }
.pg-cell.t-info { --g1:#3b70ad; --g2:#568dca; }

.pg-cell strong {
    display: block;
    margin-top: 3px;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.2;
}

.pg-cell em {
    display: block;
    margin-top: 2px;
    overflow: hidden;
    font-size: 10px;
    font-style: normal;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Panel utama */
.pg-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 11px;
    box-shadow: 0 3px 14px rgba(80,50,20,.045);
}

.pg-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 11px 16px;
    background: #fdfaf7;
    border-bottom: 1px solid var(--line);
}

.pg-card-title {
    margin: 0;
    color: #263449;
    font-size: 15px;
    font-weight: 800;
}

.pg-card-sub {
    margin: 2px 0 0;
    color: #8791a0;
    font-size: 11px;
}

/* Toolbar */
.pg-toolbar {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 10px 16px 0;
}

.pg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 34px;
    padding: 6px 12px;
    color: #526176;
    background: #fff;
    border: 1px solid #e8e0d7;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .15s ease;
}

.pg-btn:hover, .pg-btn.aktif {
    color: var(--brand-dark);
    background: var(--brand-soft);
    border-color: #e9b985;
}

.pg-btn svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pg-btn-reset {
    display: inline-flex;
    color: #b54742;
    background: #fff8f7;
    border-color: #f0d3cf;
}

.pg-btn-reset:hover {
    color: #a12e2a;
    background: #fff0ee;
    border-color: #e8b9b4;
}

.pg-colwrap { position: relative; }

.pg-colmenu {
    display: none;
    position: absolute;
    top: calc(100% + 5px);
    left: 0;
    z-index: 20;
    min-width: 190px;
    padding: 5px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 8px;
    box-shadow: 0 8px 22px rgba(50,40,25,.13);
}

.pg-colmenu.show { display: block; }

.pg-ddopt {
    display: block;
    cursor: pointer;
}

.pg-ddopt input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.pg-ddopt span {
    display: flex;
    justify-content: space-between;
    padding: 8px 9px;
    color: #526176;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
}

.pg-ddopt:hover span,
.pg-ddopt input:checked + span {
    color: var(--brand-dark);
    background: var(--brand-soft);
}

.pg-ddopt input:checked + span::after {
    content: "✓";
    font-weight: 800;
}

.pg-search {
    position: relative;
    width: 220px;
    margin-left: auto;
}

.pg-search input {
    width: 100%;
    height: 34px;
    padding: 0 38px 0 11px;
    color: #263449;
    background: #fff;
    border: 1px solid #e8e0d7;
    border-radius: 7px;
    outline: none;
    font-size: 12px;
}

.pg-search input:focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(223,129,47,.12);
}

.pg-search button {
    position: absolute;
    top: 3px;
    right: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    padding: 0;
    color: #fff;
    background: var(--brand);
    border: 0;
    border-radius: 5px;
    cursor: pointer;
}

.pg-search button:hover { background: #c96e25; }

.pg-search button svg {
    width: 14px;
    height: 14px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2.3;
    stroke-linecap: round;
}

/* Kartu layanan */
.pg-grid {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 11px;
    padding: 12px 16px 4px;
}

.pg-item {
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid #eae4dc;
    border-radius: 9px;
    box-shadow: 0 2px 8px rgba(60,45,25,.045);
    transition: border-color .18s, box-shadow .18s, transform .18s;
}

.pg-item:hover {
    transform: translateY(-2px);
    border-color: #e8bd94;
    box-shadow: 0 7px 17px rgba(80,50,20,.09);
}

/* Foto kartu tanpa garis tepi */
.pg-photo {
    position: relative;
    display: block;
    width: 100%;
    aspect-ratio: 16 / 9;
    padding: 0;
    overflow: hidden;
    background: #f6f2ed;
    border: 0;
    outline: none;
    cursor: zoom-in;
}

.pg-photo img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border: 0;
    outline: none;
    transition: transform .25s ease;
}

.pg-photo:hover img { transform: scale(1.035); }

.pg-photo:focus-visible {
    outline: none;
}

.pg-photo.kosong {
    cursor: default;
    background: #f7f5f2;
}

/* Isi kartu */
.pg-body {
    display: flex;
    flex: 1;
    flex-direction: column;
    padding: 10px 12px 11px;
}

.pg-name {
    margin: 0;
    color: #263449;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.35;
    text-align: center;
}

.pg-desc {
    min-height: 34px;
    margin: 6px 0 8px;
    padding: 6px 2px 0;
    color: #788393;
    border-top: 1px solid #eee9e3;
    font-size: 11px;
    line-height: 1.5;
    text-align: center;
}

.pg-rows { margin: 0 0 8px; }

.pg-rows div {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 5px 0;
    border-bottom: 1px solid #f2eee9;
    font-size: 11px;
}

.pg-rows dt {
    color: #8490a0;
    font-weight: 600;
}

.pg-rows dd {
    margin: 0;
    color: #344258;
    font-weight: 700;
    text-align: right;
    font-variant-numeric: tabular-nums;
}

.pg-total {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 2px;
    margin-top: auto;
    padding: 7px 8px;
    background: #f1f8f3;
    border: 1px solid #dceee1;
    border-radius: 7px;
    text-align: center;
}

.pg-total span {
    color: #64816d;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .07em;
    text-transform: uppercase;
}

.pg-total strong {
    color: #21804c;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
}

/* Kosong dan pagination */
.pg-empty-cell {
    grid-column: 1 / -1;
    padding: 30px 15px;
    color: #7b8795;
    font-size: 13px;
    text-align: center;
}

.pg-empty-cell[hidden] { display: none; }

.pg-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 16px 13px;
}

.pg-info {
    color: #778395;
    font-size: 11px;
}

.pg-pager { display: flex; }

.pg-pager button, .pg-pager span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    height: 30px;
    padding: 0 10px;
    margin-left: -1px;
    color: #526176;
    background: #fff;
    border: 1px solid #e5ddd3;
    font-size: 11px;
    font-weight: 700;
}

.pg-pager button { cursor: pointer; }
.pg-pager button:hover:not(:disabled) { background: var(--brand-soft); }
.pg-pager button:disabled { color: #b7bdc5; cursor: default; }
.pg-pager span { color: #fff; background: var(--brand); border-color: var(--brand); }
.pg-pager > :first-child { margin-left: 0; border-radius: 6px 0 0 6px; }
.pg-pager > :last-child { border-radius: 0 6px 6px 0; }

/* Lightbox: foto langsung tanpa bingkai atau latar tambahan */
.pg-lb {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 3000;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15,23,42,.86);
}

.pg-lb.show { display: flex; }

.pg-lb-box {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: fit-content;
    max-width: calc(100vw - 40px);
    max-height: 90vh;
    overflow: visible;
    background: transparent;
    border: 0;
    border-radius: 0;
    box-shadow: none;
    animation: pgLbIn .18s ease;
}

.pg-lb-img {
    display: flex;
    align-items: center;
    justify-content: center;
    width: auto;
    max-width: 100%;
    max-height: 90vh;
    padding: 0;
    overflow: hidden;
    background: transparent;
    border: 0;
}

.pg-lb-img img {
    display: block;
    width: auto;
    height: auto;
    max-width: calc(100vw - 40px);
    max-height: 90vh;
    object-fit: contain;
    border: 0;
    outline: none;
    box-shadow: none;
}

.pg-lb-close {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    padding: 0;
    color: #536176;
    background: #fff;
    border: 0;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(0,0,0,.18);
    cursor: pointer;
}

.pg-lb-close:hover {
    color: #c23d3d;
    background: #fff4f3;
}

.pg-lb-close svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2.3;
    stroke-linecap: round;
}

@keyframes pgLbIn {
    from { opacity: 0; transform: scale(.98); }
    to { opacity: 1; transform: scale(1); }
}
</style>
@endpush

@section('content')
@php
    $services = $services ?? collect();

    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $totalOf = fn ($s) =>
        (float) (($s->harga_barang ?? 0) + ($s->biaya_jasa ?? 0));

    $waktu = function ($menit) {
        $menit = (int) $menit;

        if ($menit <= 0) return '-';
        if ($menit < 60) return $menit . ' menit';

        $sisa = $menit % 60;

        return intdiv($menit, 60) . ' jam' .
            ($sisa ? ' ' . $sisa . ' menit' : '');
    };

    $items = method_exists($services, 'items')
        ? collect($services->items())
        : collect($services);

    $semuaTotal = $items->map($totalOf);
    $hargaAda = $semuaTotal->filter(fn ($t) => $t > 0);
    $menitAda = $items
        ->map(fn ($s) => (int) ($s->estimasi_waktu ?? 0))
        ->filter(fn ($m) => $m > 0);

    $termurah = $items
        ->filter(fn ($s) => $totalOf($s) > 0)
        ->sortBy($totalOf)
        ->first();

    $termahal = $items->sortByDesc($totalOf)->first();

    $tercepat = $items
        ->filter(fn ($s) => (int) ($s->estimasi_waktu ?? 0) > 0)
        ->sortBy(fn ($s) => (int) $s->estimasi_waktu)
        ->first();
@endphp

<div class="pg">

    @if ($items->isEmpty())

        <section class="pg-card">
            <div class="pg-empty-cell">
                Belum ada layanan yang tersedia. Silakan cek kembali nanti.
            </div>
        </section>

    @else

        <section class="pg-sum">
            <div class="pg-main">
                <small>Total Layanan</small>
                <strong>{{ $items->count() }}</strong>
                <em>layanan servis tersedia</em>
            </div>

            <div class="pg-sgrid">
                <div class="pg-cell t-ok">
                    <div>
                        <small>Harga Terendah</small>
                        <strong>{{ $hargaAda->isNotEmpty() ? $rp($hargaAda->min()) : '-' }}</strong>
                        <em>{{ $termurah?->nama_servis ?? '-' }}</em>
                    </div>
                </div>

                <div class="pg-cell t-bad">
                    <div>
                        <small>Harga Tertinggi</small>
                        <strong>{{ $semuaTotal->isNotEmpty() ? $rp($semuaTotal->max()) : '-' }}</strong>
                        <em>{{ $termahal?->nama_servis ?? '-' }}</em>
                    </div>
                </div>

                <div class="pg-cell t-info">
                    <div>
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

            <div class="pg-toolbar" id="toolbar">

                <div class="pg-colwrap pg-dd">
                    <button type="button" class="pg-btn" data-judul="Urutkan">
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

                <div class="pg-colwrap pg-dd">
                    <button type="button" class="pg-btn" data-judul="Harga">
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

                <div class="pg-colwrap pg-dd">
                    <button type="button" class="pg-btn" data-judul="Waktu">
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

                <button type="button" class="pg-btn pg-btn-reset" id="btnReset">
                    Reset Filter
                </button>

                <div class="pg-search">
                    <input type="search" id="fCari" placeholder="Cari layanan..." autocomplete="off">
                    <button type="button" id="btnCari" aria-label="Cari layanan">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="pg-grid" id="gridLayanan">

                @foreach ($items as $service)
                    @php
                        $gambarUrl = ($service->gambar ?? null)
                            ? asset('storage/' . ltrim($service->gambar, '/'))
                            : null;
                    @endphp

                    <article class="pg-item"
                        data-i="{{ $loop->index }}"
                        data-total="{{ $totalOf($service) }}"
                        data-menit="{{ (int) ($service->estimasi_waktu ?? 0) }}"
                        data-cari="{{ strtolower(($service->nama_servis ?? '') . ' ' . ($service->deskripsi ?? '')) }}">

                        @if ($gambarUrl)
                            <button type="button"
                                class="pg-photo"
                                data-img="{{ $gambarUrl }}"
                                data-nama="{{ $service->nama_servis }}"
                                aria-label="Perbesar foto {{ $service->nama_servis }}">
                                <img src="{{ $gambarUrl }}"
                                    alt="{{ $service->nama_servis }}"
                                    loading="lazy">
                            </button>
                        @else
                            <div class="pg-photo kosong"></div>
                        @endif

                        <div class="pg-body">
                            <h4 class="pg-name">{{ $service->nama_servis }}</h4>

                            <p class="pg-desc">
                                {{ $service->deskripsi ?: '-' }}
                            </p>

                            <dl class="pg-rows">
                                <div>
                                    <dt>Harga Barang</dt>
                                    <dd>{{ $rp($service->harga_barang ?? 0) }}</dd>
                                </div>
                                <div>
                                    <dt>Biaya Jasa</dt>
                                    <dd>{{ $rp($service->biaya_jasa ?? 0) }}</dd>
                                </div>
                                <div>
                                    <dt>Estimasi Waktu</dt>
                                    <dd>{{ $waktu($service->estimasi_waktu ?? 0) }}</dd>
                                </div>
                            </dl>

                            <div class="pg-total">
                                <span>Total Harga</span>
                                <strong>{{ $rp($totalOf($service)) }}</strong>
                            </div>
                        </div>
                    </article>
                @endforeach

                <div class="pg-empty-cell" id="barisKosong" hidden>
                    Layanan tidak ditemukan.
                </div>
            </div>

            <div class="pg-foot">
                <div class="pg-info" id="info"></div>
                <div class="pg-pager" id="pager"></div>
            </div>

        </section>

        {{-- Foto besar tanpa bingkai --}}
        <div class="pg-lb" id="lb" aria-hidden="true">
            <div class="pg-lb-box" role="dialog" aria-modal="true" aria-label="Foto layanan">
                <button type="button" class="pg-lb-close" id="lbTutup" aria-label="Tutup">
                    <svg viewBox="0 0 24 24">
                        <line x1="6" y1="6" x2="18" y2="18"/>
                        <line x1="18" y1="6" x2="6" y2="18"/>
                    </svg>
                </button>
                <div class="pg-lb-img">
                    <img id="lbGambar" src="" alt="">
                </div>
            </div>
        </div>

    @endif
</div>
@endsection

@push('scripts')
@if ($items->isNotEmpty())
<script>
(function () {
    const grid = document.getElementById('gridLayanan');
    const barisKosong = document.getElementById('barisKosong');
    const fCari = document.getElementById('fCari');
    const btnCari = document.getElementById('btnCari');
    const info = document.getElementById('info');
    const pager = document.getElementById('pager');
    const btnReset = document.getElementById('btnReset');

    const semuaKartu = Array.from(grid.querySelectorAll('.pg-item'));
    const semuaWrap = Array.from(document.querySelectorAll('#toolbar .pg-colwrap'));
    const dropdownFilter = Array.from(document.querySelectorAll('.pg-dd'));

    const PER_HALAMAN = 4;

    let halaman = 1;
    let urutan = 'awal';
    let fHarga = 'semua';
    let fWaktu = 'semua';
    let kataCari = '';

    function menit(kartu) {
        return Number(kartu.dataset.menit) || 999999;
    }

    function bandingkan(a, b) {
        let selisih = 0;

        if (urutan === 'termurah') {
            selisih = Number(a.dataset.total) - Number(b.dataset.total);
        }

        if (urutan === 'termahal') {
            selisih = Number(b.dataset.total) - Number(a.dataset.total);
        }

        if (urutan === 'tercepat') {
            selisih = menit(a) - menit(b);
        }

        return selisih || Number(a.dataset.i) - Number(b.dataset.i);
    }

    function lolosHarga(kartu) {
        const total = Number(kartu.dataset.total);

        if (fHarga === 'murah') return total < 25000;
        if (fHarga === 'sedang') return total >= 25000 && total <= 50000;
        if (fHarga === 'mahal') return total > 50000;

        return true;
    }

    function lolosWaktu(kartu) {
        const m = Number(kartu.dataset.menit);

        if (fWaktu === 'semua') return true;
        if (m <= 0) return false;

        if (fWaktu === 'cepat') return m <= 30;
        if (fWaktu === 'sedang') return m > 30 && m <= 120;
        if (fWaktu === 'lama') return m > 120;

        return true;
    }

    function tampilkan() {
        const hasil = semuaKartu
            .filter(function (kartu) {
                return kartu.dataset.cari.includes(kataCari)
                    && lolosHarga(kartu)
                    && lolosWaktu(kartu);
            })
            .sort(bandingkan);

        const jumlahHalaman = Math.max(1, Math.ceil(hasil.length / PER_HALAMAN));

        if (halaman > jumlahHalaman) halaman = jumlahHalaman;

        const awal = (halaman - 1) * PER_HALAMAN;
        const tampil = hasil.slice(awal, awal + PER_HALAMAN);

        semuaKartu.forEach(function (kartu) {
            kartu.style.display = 'none';
        });

        tampil.forEach(function (kartu) {
            kartu.style.display = '';
            grid.insertBefore(kartu, barisKosong);
        });

        barisKosong.hidden = hasil.length > 0;

        info.textContent = hasil.length
            ? 'Menampilkan ' + (awal + 1) + ' sampai ' +
              (awal + tampil.length) + ' dari ' + hasil.length + ' layanan'
            : 'Tidak ada layanan';

        pager.innerHTML =
            '<button type="button" data-ke="-1"' +
            (halaman <= 1 ? ' disabled' : '') +
            '>Sebelumnya</button>' +
            '<span>' + halaman + '</span>' +
            '<button type="button" data-ke="1"' +
            (halaman >= jumlahHalaman ? ' disabled' : '') +
            '>Berikutnya</button>';
    }

    // Pencarian dijalankan saat tombol atau Enter ditekan.
    function jalankanCari() {
        kataCari = fCari.value.toLowerCase().trim();
        halaman = 1;
        tampilkan();
    }

    btnCari.addEventListener('click', jalankanCari);

    fCari.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            jalankanCari();
        }
    });

    // Pagination
    pager.addEventListener('click', function (event) {
        const tombol = event.target.closest('button');

        if (!tombol || tombol.disabled) return;

        halaman += Number(tombol.dataset.ke);
        tampilkan();
    });

    // Dropdown filter
    function tutupSemua(kecuali) {
        semuaWrap.forEach(function (wrap) {
            if (wrap !== kecuali) {
                wrap.querySelector('.pg-colmenu').classList.remove('show');
            }
        });
    }

    semuaWrap.forEach(function (wrap) {
        wrap.querySelector('.pg-btn').addEventListener('click', function (event) {
            event.stopPropagation();

            const menu = wrap.querySelector('.pg-colmenu');
            const sedangTerbuka = menu.classList.contains('show');

            tutupSemua();
            menu.classList.toggle('show', !sedangTerbuka);
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('#toolbar .pg-colwrap')) {
            tutupSemua();
        }
    });

    function perbaruiTombol() {
        dropdownFilter.forEach(function (dd) {
            const tombol = dd.querySelector('.pg-btn');
            const dipilih = dd.querySelector('input:checked');
            const bawaan = dd.querySelector('input');
            const aktif = dipilih !== bawaan;

            tombol.querySelector('.t').textContent =
                tombol.dataset.judul +
                (aktif ? ': ' + dipilih.nextElementSibling.textContent : '');

            tombol.classList.toggle('aktif', aktif);
        });
    }

    dropdownFilter.forEach(function (dd) {
        dd.addEventListener('change', function (event) {
            const nama = event.target.name;

            if (nama === 'urut') urutan = event.target.value;
            if (nama === 'harga') fHarga = event.target.value;
            if (nama === 'waktu') fWaktu = event.target.value;

            dd.querySelector('.pg-colmenu').classList.remove('show');

            halaman = 1;
            perbaruiTombol();
            tampilkan();
        });
    });

    // Reset filter dan pencarian
    btnReset.addEventListener('click', function () {
        urutan = 'awal';
        fHarga = 'semua';
        fWaktu = 'semua';
        kataCari = '';
        fCari.value = '';

        dropdownFilter.forEach(function (dd) {
            const pilihanPertama = dd.querySelector('input');
            pilihanPertama.checked = true;
            dd.querySelector('.pg-colmenu').classList.remove('show');
        });

        halaman = 1;
        perbaruiTombol();
        tampilkan();
    });

    // Lightbox foto
    const lb = document.getElementById('lb');
    const lbGambar = document.getElementById('lbGambar');
    const lbTutup = document.getElementById('lbTutup');

    function bukaFoto(tombol) {
        lbGambar.src = tombol.dataset.img;
        lbGambar.alt = tombol.dataset.nama || 'Foto layanan';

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

    grid.addEventListener('click', function (event) {
        const tombol = event.target.closest('button.pg-photo');

        if (tombol) bukaFoto(tombol);
    });

    lbTutup.addEventListener('click', tutupFoto);

    lb.addEventListener('click', function (event) {
        if (event.target === lb) tutupFoto();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && lb.classList.contains('show')) {
            tutupFoto();
        }
    });

    perbaruiTombol();
    tampilkan();
})();
</script>
@endif
@endpush