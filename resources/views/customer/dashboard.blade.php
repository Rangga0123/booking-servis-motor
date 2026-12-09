@extends('customer.layouts.app')

@section('title', 'Dashboard Pelanggan - Bengkel Royal Motor')

@push('styles')
<style>
.cd-page, .cd-page * { box-sizing: border-box; }
.cd-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;
    width: 100%; max-width: 1500px; margin: auto; padding-bottom: 24px; color: #1e293b; font-family: inherit;
}
.cd-page [hidden] { display: none !important; }

/* ---------- Header oranye ---------- */
.hx {
    position: relative; display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 14px 24px; color: #fff; overflow: hidden;
    background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%);
}
.hx.solo { margin-bottom: 14px; border-radius: 14px; box-shadow: 0 8px 26px rgba(120,70,20,.12); }
.hx::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 2px; background: linear-gradient(90deg, rgba(255,255,255,.1), rgba(255,255,255,.7), rgba(255,255,255,.1)); }
.hx::before { content: ""; position: absolute; right: -40px; top: -60px; width: 170px; height: 170px; border: 1px solid rgba(255,255,255,.2); border-radius: 50%; box-shadow: 0 0 0 26px rgba(255,255,255,.05); pointer-events: none; }
.hx-main { position: relative; z-index: 1; display: flex; align-items: center; gap: 14px; min-width: 0; }
.hx-icon { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.35); box-shadow: inset 0 1px 0 rgba(255,255,255,.35); }
.hx-icon svg { width: 22px; height: 22px; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.hx-eyebrow { display: block; margin-bottom: 1px; color: rgba(255,255,255,.9); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
.hx-title { margin: 0; color: #fff; font-size: 20px; font-weight: 800; line-height: 1.25; letter-spacing: -.01em; }
.hx-sub { margin: 2px 0 0; color: rgba(255,255,255,.92); font-size: 12.5px; line-height: 1.5; }
.hx-side { position: relative; z-index: 1; display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 7px; }
.hx-chip { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.32); border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
.hx-chip svg { width: 13px; height: 13px; stroke: #fff; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

.cd-hero-top, .cd-panel-header, .cd-bk { display: flex; align-items: center; justify-content: space-between; gap: 12px; }

.cd-status, .cd-st {
    display: inline-flex; align-items: center; flex-shrink: 0; border: 1px solid transparent;
    border-radius: 99px; font-weight: 700; white-space: nowrap;
}
.cd-status { padding: 5px 12px; font-size: 11.5px; }
.cd-status::before, .cd-st::before { content: ""; width: 7px; height: 7px; margin-right: 7px; background: currentColor; border-radius: 50%; }
.open { color: #155724; background: #d4edda; border-color: #c3e6cb; }
.closed { color: #721c24; background: #f8d7da; border-color: #f5c6cb; }
.unknown { color: #856404; background: #fff3cd; border-color: #ffeeba; }

/* Susunan utama */
.cd-grid { display: grid; grid-template-columns: minmax(0,1.15fr) minmax(0,1fr); gap: 16px; align-items: start; }
.cd-grid.no-foto { grid-template-columns: 1fr; }
.cd-col { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.cd-panel { width: 100%; min-width: 0; margin: 0; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }

/* Judul panel: latar oranye transparan, bukan putih polos */
.cd-panel-header {
    padding: 13px 16px;
    background: linear-gradient(90deg, rgba(224,127,46,.17) 0%, rgba(224,127,46,.07) 60%, rgba(224,127,46,.02) 100%);
    border-bottom: 1px solid var(--brand-border);
}
.cd-panel-title { color: var(--brand-dark); font-size: 15px; font-weight: 800; letter-spacing: -.005em; }
.cd-panel-tag { padding: 4px 10px; color: var(--brand-dark); background: rgba(255,255,255,.75); border: 1px solid var(--brand-border); border-radius: 99px; font-size: 11px; font-weight: 600; }
.cd-panel-end { display: flex; align-items: center; gap: 12px; }
.cd-empty { padding: 24px 15px; color: #6c757d; text-align: center; font-size: 13px; line-height: 1.6; }

/* Accordion */
.cd-page details > summary { list-style: none; cursor: pointer; user-select: none; }
.cd-page details > summary::-webkit-details-marker { display: none; }
.cd-page details > summary:hover { background: linear-gradient(90deg, rgba(224,127,46,.24) 0%, rgba(224,127,46,.1) 60%, rgba(224,127,46,.03) 100%); }
.cd-page details:not([open]) > summary { border-bottom: 0; }
.cd-chev { width: 8px; height: 8px; margin: -4px 4px 0 0; border-right: 2px solid var(--brand-dark); border-bottom: 2px solid var(--brand-dark); transform: rotate(45deg); transition: transform .2s; }
.cd-page details[open] > summary .cd-chev { margin-top: 4px; transform: rotate(-135deg); }

/* Foto bengkel */
.cd-gallery { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; padding: 14px; }
.cd-gallery.is-single { grid-template-columns: 1fr; }
.cd-photo { position: relative; display: block; width: 100%; height: 170px; padding: 0; overflow: hidden; background: #f1f4f8; border: 1px solid #f0e8de; border-radius: 9px; cursor: zoom-in; }
.cd-gallery.is-single .cd-photo { height: 210px; }
.cd-photo img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
.cd-photo:hover img { transform: scale(1.055); }
.cd-photo::after { content: "Perbesar foto"; position: absolute; right: 9px; bottom: 9px; padding: 5px 9px; color: #fff; background: rgba(15,23,42,.72); border-radius: 6px; font-size: 10px; opacity: 0; transition: .2s; }
.cd-photo:hover::after { opacity: 1; }

/* Lightbox */
.cd-lightbox { position: fixed; inset: 0; z-index: 99999; display: flex; align-items: center; justify-content: center; padding: 55px 24px 24px; background: rgba(5,12,25,.92); opacity: 0; visibility: hidden; pointer-events: none; transition: .25s; }
.cd-lightbox.is-active { opacity: 1; visibility: visible; pointer-events: auto; }
.cd-lightbox-content { position: relative; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; }
.cd-lightbox-image { max-width: min(1100px,94vw); max-height: 88vh; object-fit: contain; border-radius: 8px; box-shadow: 0 15px 55px rgba(0,0,0,.45); }
.cd-lightbox-close { position: absolute; top: -42px; right: 0; display: grid; place-items: center; width: 38px; height: 38px; color: #fff; background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.25); border-radius: 50%; font-size: 24px; cursor: pointer; }
.cd-lightbox-hint { position: absolute; top: -34px; left: 0; color: rgba(255,255,255,.72); font-size: 11px; }

/* Pengumuman */
.cd-ann { padding: 13px 16px; }
.cd-ann + .cd-ann { border-top: 1px solid #f3ece3; }
.cd-ann-list:not(.show-all) .cd-ann.is-extra { display: none; }
.cd-ann-date { color: #94a3b8; font-size: 11px; font-weight: 600; }
.cd-ann-title { margin: 2px 0 4px; color: #1e293b; font-size: 14px; font-weight: 700; }
.cd-ann-text { display: -webkit-box; margin: 0; overflow: hidden; color: #64748b; font-size: 12.5px; line-height: 1.65; white-space: pre-line; overflow-wrap: anywhere; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
.cd-ann.is-open .cd-ann-text { display: block; -webkit-line-clamp: unset; }
.cd-ann-more { margin-top: 4px; padding: 2px 0; color: var(--brand-hover); background: none; border: 0; font-family: inherit; font-size: 12px; font-weight: 700; cursor: pointer; }
.cd-ann-all { display: block; width: calc(100% - 32px); min-height: 38px; margin: 2px 16px 14px; color: var(--brand-hover); background: #fff; border: 1px solid var(--brand-border); border-radius: 8px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; }
.cd-ann-all:hover { background: var(--brand-soft); }

/* Booking terakhir */
.cd-bk { padding: 12px 16px; }
.cd-bk + .cd-bk { border-top: 1px solid #f3ece3; }
.cd-bk-main { flex: 1; min-width: 0; }
.cd-bk-name { color: #1e293b; font-size: 14px; font-weight: 700; }
.cd-bk-meta { margin-top: 2px; color: #64748b; font-size: 12px; line-height: 1.5; }
.cd-st { padding: 3px 9px; font-size: 11px; }
.cd-st::before { width: 6px; height: 6px; margin-right: 5px; }
.waiting { color: #856404; background: #fff3cd; border-color: #ffeeba; }
.process { color: #0c5460; background: #d1ecf1; border-color: #bee5eb; }
.done { color: #155724; background: #d4edda; border-color: #c3e6cb; }
.cancel { color: #721c24; background: #f8d7da; border-color: #f5c6cb; }

/* ---------- Tips perawatan ---------- */
.cd-tips-body { padding: 4px 14px 14px; }

/* tiap kelompok punya warna aksen sendiri */
.cd-tipgrp { margin-top: 12px; }
.cd-tipgrp.g-hi  { --tg: #9c5019; --tc: #e07f2e; --tbg: #fef5ec; --tb: #f7d8bb; }
.cd-tipgrp.g-mid { --tg: #2f5f9e; --tc: #3a6fb5; --tbg: #edf4fc; --tb: #cfe0f4; }
.cd-tipgrp.g-lo  { --tg: #1f7a4c; --tc: #2a8a58; --tbg: #eaf7f0; --tb: #c5e8d5; }

.cd-tip-label { display: flex; align-items: center; gap: 10px; margin: 0 2px 6px; color: var(--tg); font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
.cd-tip-label::after { content: ""; flex: 1; height: 1px; background: var(--tb); }

.cd-tips { margin: 0; padding: 0; list-style: none; }
.cd-tip { display: flex; align-items: flex-start; gap: 12px; padding: 10px; border-radius: 10px; transition: background .15s ease; }
.cd-tip:hover { background: var(--tbg); }

.cd-tip-ic { display: flex; align-items: center; justify-content: center; flex: 0 0 38px; width: 38px; height: 38px; background: var(--tbg); border: 1px solid var(--tb); border-radius: 10px; }
.cd-tip-ic svg { width: 19px; height: 19px; stroke: var(--tc); fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }

.cd-tip-txt { min-width: 0; }
.cd-tip-txt strong { display: block; color: #1e293b; font-size: 13px; font-weight: 700; line-height: 1.4; }
.cd-tip-txt span { display: block; margin-top: 2px; color: #64748b; font-size: 12px; line-height: 1.6; }

/* Panduan booking */
.cd-guide { margin-top: 16px; }
.cd-guide-intro { margin: 0; padding: 12px 16px 0; color: #64748b; font-size: 12.5px; line-height: 1.6; }
.cd-steps { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 14px; margin: 16px 0 0; padding: 0 16px 16px; list-style: none; }
.cd-step { display: flex; align-items: flex-start; gap: 10px; min-width: 0; padding: 15px; background: #fff; border: 1px solid #f0e8de; border-radius: 10px; transition: .2s; }
.cd-step:hover { border-color: var(--brand-border); box-shadow: 0 3px 10px rgba(224,127,46,.1); }
.cd-step > div { flex: 1; min-width: 0; }
.cd-step strong { display: block; margin-bottom: 6px; color: #1e293b; font-size: 13px; line-height: 1.5; }
.cd-step-desc { display: block; color: #64748b; font-size: 12px; line-height: 1.7; }
.cd-step-no { display: flex; flex: 0 0 27px; align-items: center; justify-content: center; width: 27px; height: 27px; color: #fff; background: var(--brand); border-radius: 8px; font-size: 11px; font-weight: 700; }

@media (max-width: 900px) {
    .hx { flex-direction: column; align-items: flex-start; padding: 16px 18px; }
    .hx-side { justify-content: flex-start; }
    .cd-grid { grid-template-columns: 1fr; }
    .cd-steps { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
@php
    $namaPelanggan = auth()->user()->name ?? 'Pelanggan';
    $informasiBengkel = $informasiBengkel ?? null;

    $namaBengkel = $informasiBengkel?->nama_bengkel ?? 'Bengkel Royal Motor';

    $jamOperasional = $jamOperasional
        ?? (($informasiBengkel?->jam_buka && $informasiBengkel?->jam_tutup)
            ? $informasiBengkel->jam_buka . ' - ' . $informasiBengkel->jam_tutup . ' WIB'
            : '13.00 - 22.00 WIB');

    $statusOperasional = strtolower(trim(
        $statusOperasional ?? $informasiBengkel?->status_operasional ?? 'belum diatur'
    ));

    [$kelasStatus, $teksStatus] = match ($statusOperasional) {
        'buka' => ['open', 'Sedang Buka'],
        'tutup' => ['closed', 'Sedang Tutup'],
        'libur' => ['closed', 'Sedang Libur'],
        default => ['unknown', 'Belum Diatur'],
    };

    $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $hariOperasional = trim((string) ($informasiBengkel?->hari_operasional ?? ''), ' ,');
    $hariOperasional = $hariOperasional ?: 'Senin–Minggu';

    $daftarHari = collect(preg_split('/\s*[,;]\s*/u', $hariOperasional, -1, PREG_SPLIT_NO_EMPTY));
    $idxHari = $daftarHari->map(fn ($h) => array_search(ucfirst(mb_strtolower(trim($h))), $urutanHari, true));
    $hariTampil = $hariOperasional;

    if ($daftarHari->isNotEmpty() && ! $idxHari->contains(fn ($v) => $v === false)) {
        $idxHari = $idxHari->values();
        $berurutan = $idxHari->every(fn ($v, $k) => $k === 0 || $v === $idxHari[$k - 1] + 1);

        if ($daftarHari->count() === 7) {
            $hariTampil = 'Setiap hari';
        } elseif ($daftarHari->count() >= 3 && $berurutan) {
            $hariTampil = $urutanHari[$idxHari->first()] . ' – ' . $urutanHari[$idxHari->last()];
        }
    }

    $bookings = collect($bookings ?? []);
    $bookingTerakhir = $bookings->sortByDesc(function ($b) {
        $tanggal = $b->tanggal_booking
            ? \Carbon\Carbon::parse($b->tanggal_booking)->format('Y-m-d')
            : '';

        return $tanggal . ' ' . str_replace(',', ':', (string) ($b->jam_booking ?? ''));
    })->take(3)->values();

    $kelasBooking = fn ($status) => match (strtolower(trim((string) $status))) {
        'selesai' => 'done',
        'disetujui', 'diterima', 'proses', 'diproses', 'sedang dikerjakan', 'dikerjakan' => 'process',
        'ditolak', 'dibatalkan', 'batal' => 'cancel',
        default => 'waiting',
    };

    $fotoList = collect([$informasiBengkel?->foto_1, $informasiBengkel?->foto_2])
        ->filter()
        ->values();
@endphp

<div class="cd-page">

    {{-- Header --}}
    <section class="hx solo">
        <div class="hx-main">
            <div class="hx-icon">
                <svg viewBox="0 0 24 24"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/></svg>
            </div>
            <div>
                <span class="hx-eyebrow">Selamat datang</span>
                <h1 class="hx-title">{{ $namaPelanggan }}!</h1>
                <p class="hx-sub">{{ $namaBengkel }} siap melayani servis motor kamu.</p>
            </div>
        </div>

        <div class="hx-side">
            <span class="cd-status {{ $kelasStatus }}">{{ $teksStatus }}</span>
            <span class="hx-chip">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                {{ $jamOperasional }}
            </span>
            <span class="hx-chip">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                {{ $hariTampil }}
            </span>
        </div>
    </section>

    <div class="cd-grid {{ $fotoList->isEmpty() ? 'no-foto' : '' }}">

        @if ($fotoList->isNotEmpty())
            <div class="cd-col">
                <section class="cd-panel">
                    <div class="cd-panel-header">
                        <span class="cd-panel-title">Galeri Bengkel</span>
                    </div>

                    <div class="cd-gallery {{ $fotoList->count() === 1 ? 'is-single' : '' }}">
                        @foreach ($fotoList as $foto)
                            <button type="button" class="cd-photo" data-full-image="{{ asset($foto) }}" aria-label="Perbesar foto {{ $namaBengkel }}">
                                <img src="{{ asset($foto) }}" alt="Foto {{ $namaBengkel }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </section>
            </div>
        @endif

        <div class="cd-col">

            <details class="cd-panel" id="annPanel">
                <summary class="cd-panel-header">
                    <span class="cd-panel-title">Pengumuman Terbaru</span>
                    <span class="cd-panel-end">
                        @if ($pengumuman->isNotEmpty())
                            <span class="cd-panel-tag">{{ $pengumuman->count() }} info</span>
                        @endif
                        <i class="cd-chev"></i>
                    </span>
                </summary>

                @if ($pengumuman->isEmpty())
                    <div class="cd-empty">Belum ada pengumuman dari bengkel.</div>
                @else
                    <div class="cd-ann-list" id="annList">
                        @foreach ($pengumuman as $item)
                            <article class="cd-ann {{ $loop->index >= 3 ? 'is-extra' : '' }}">
                                @if ($item->created_at)
                                    <span class="cd-ann-date">{{ $item->created_at->format('d M Y') }}</span>
                                @endif

                                <h3 class="cd-ann-title">{{ $item->judul }}</h3>
                                <p class="cd-ann-text">{{ $item->isi }}</p>
                                <button type="button" class="cd-ann-more" hidden>Selengkapnya</button>
                            </article>
                        @endforeach
                    </div>

                    @if ($pengumuman->count() > 3)
                        <button type="button" class="cd-ann-all" id="annAll" data-total="{{ $pengumuman->count() }}">
                            Lihat semua ({{ $pengumuman->count() }})
                        </button>
                    @endif
                @endif
            </details>

            <details class="cd-panel" id="bookingPanel">
                <summary class="cd-panel-header">
                    <span class="cd-panel-title">Booking Terakhir Anda</span>
                    <span class="cd-panel-end">
                        @if ($bookings->isNotEmpty())
                            <span class="cd-panel-tag">{{ $bookings->count() }} booking</span>
                        @endif
                        <i class="cd-chev"></i>
                    </span>
                </summary>

                @forelse ($bookingTerakhir as $b)
                    @php
                        $tglB = $b->tanggal_booking
                            ? \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y')
                            : '-';

                        $jamB = substr(str_replace(',', ':', (string) ($b->jam_booking ?? '')), 0, 5);
                        $servisB = $b->service?->nama_servis ?? $b->jenis_servis ?? 'Servis';
                        $motorB = $b->nama_motor ?: '-';
                    @endphp

                    <div class="cd-bk">
                        <div class="cd-bk-main">
                            <div class="cd-bk-name">{{ $servisB }}</div>
                            <div class="cd-bk-meta">
                                {{ $tglB }}
                                @if ($jamB) &middot; {{ $jamB }} WIB @endif
                                &middot; {{ $motorB }}
                            </div>
                        </div>
                        <span class="cd-st {{ $kelasBooking($b->status) }}">
                            {{ ucfirst($b->status ?? 'Menunggu') }}
                        </span>
                    </div>
                @empty
                    <div class="cd-empty">
                        Anda belum punya booking. Ikuti panduan di bawah untuk booking servis pertama Anda.
                    </div>
                @endforelse
            </details>

            {{-- Tips perawatan (tertutup dulu, buka dengan klik) --}}
            <details class="cd-panel">
                <summary class="cd-panel-header">
                    <span class="cd-panel-title">Tips Perawatan Motor</span>
                    <span class="cd-panel-end">
                        <span class="cd-panel-tag">8 tips</span>
                        <i class="cd-chev"></i>
                    </span>
                </summary>

                <div class="cd-tips-body">

                    {{-- Paling penting --}}
                    <div class="cd-tipgrp g-hi">
                        <div class="cd-tip-label">Paling penting</div>
                        <ul class="cd-tips">
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><path d="M12 2.7s6 6.2 6 10.8a6 6 0 0 1-12 0c0-4.6 6-10.8 6-10.8z"/></svg></span>
                                <div class="cd-tip-txt"><strong>Ganti oli secara rutin</strong><span>Umumnya tiap 2.000–3.000 km atau sesuai buku servis. Oli lama membuat mesin cepat aus.</span></div>
                            </li>
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3"/></svg></span>
                                <div class="cd-tip-txt"><strong>Cek rem sebelum bepergian</strong><span>Kampas tipis atau rem terasa blong sangat berbahaya. Segera servis jika bunyi atau kurang pakem.</span></div>
                            </li>
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><path d="M12 3v5M12 16v5M3 12h5M16 12h5"/></svg></span>
                                <div class="cd-tip-txt"><strong>Periksa tekanan dan kondisi ban</strong><span>Ban kurang angin atau gundul mengurangi cengkeraman dan membuat bensin boros.</span></div>
                            </li>
                        </ul>
                    </div>

                    {{-- Cek berkala --}}
                    <div class="cd-tipgrp g-mid">
                        <div class="cd-tip-label">Cek berkala</div>
                        <ul class="cd-tips">
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><rect x="2" y="7" width="17" height="11" rx="2"/><path d="M22 11v3M7 12.5h5M9.5 10v5"/></svg></span>
                                <div class="cd-tip-txt"><strong>Perhatikan aki dan busi</strong><span>Mesin susah menyala atau tarikan berat bisa jadi tanda aki atau busi perlu dicek.</span></div>
                            </li>
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/><path d="M9.6 4.6A2 2 0 1 1 11 8H2"/><path d="M12.6 19.4A2 2 0 1 0 14 16H2"/></svg></span>
                                <div class="cd-tip-txt"><strong>Bersihkan atau ganti filter udara</strong><span>Filter kotor membuat tenaga turun dan bensin lebih boros.</span></div>
                            </li>
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg></span>
                                <div class="cd-tip-txt"><strong>Rawat rantai atau CVT</strong><span>Rantai perlu dilumasi dan disetel. Pada motor matic, periksa CVT bila terdengar bunyi kasar.</span></div>
                            </li>
                        </ul>
                    </div>

                    {{-- Pelengkap --}}
                    <div class="cd-tipgrp g-lo">
                        <div class="cd-tip-label">Pelengkap</div>
                        <ul class="cd-tips">
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-4 10.5c.9.9 1 1.7 1 2.5h6c0-.8.1-1.6 1-2.5A6 6 0 0 0 12 3z"/></svg></span>
                                <div class="cd-tip-txt"><strong>Pastikan lampu dan kelistrikan normal</strong><span>Cek lampu utama, lampu rem, dan sein agar aman dan terlihat pengendara lain.</span></div>
                            </li>
                            <li class="cd-tip">
                                <span class="cd-tip-ic"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg></span>
                                <div class="cd-tip-txt"><strong>Booking sebelum datang</strong><span>Pilih jadwal lebih dulu supaya servis lebih teratur dan tidak perlu menunggu lama.</span></div>
                            </li>
                        </ul>
                    </div>

                </div>
            </details>

        </div>
    </div>

    <details class="cd-panel cd-guide" id="guidePanel">
        <summary class="cd-panel-header">
            <span class="cd-panel-title">Panduan Booking</span>
            <i class="cd-chev"></i>
        </summary>

        <p class="cd-guide-intro">
            Booking online memudahkan Anda memilih layanan dan jadwal sebelum datang ke bengkel,
            sehingga kedatangan dapat direncanakan dengan lebih baik.
        </p>

        <ol class="cd-steps">
            <li class="cd-step">
                <span class="cd-step-no">01</span>
                <div>
                    <strong>Lengkapi data pelanggan</strong>
                    <span class="cd-step-desc">Masukkan nama pemesan, nomor HP atau WhatsApp aktif, serta alamat email jika tersedia. Data ini digunakan agar admin dapat mengenali dan menghubungi Anda terkait informasi atau konfirmasi booking.</span>
                </div>
            </li>

            <li class="cd-step">
                <span class="cd-step-no">02</span>
                <div>
                    <strong>Lengkapi data kendaraan</strong>
                    <span class="cd-step-desc">Masukkan merek dan tipe motor yang akan diservis agar pihak bengkel dapat mengetahui identitas kendaraan Anda.</span>
                </div>
            </li>

            <li class="cd-step">
                <span class="cd-step-no">03</span>
                <div>
                    <strong>Pilih layanan servis</strong>
                    <span class="cd-step-desc">Pilih jenis layanan sesuai kebutuhan motor Anda, seperti ganti oli, servis rutin, atau layanan lainnya yang tersedia.</span>
                </div>
            </li>

            <li class="cd-step">
                <span class="cd-step-no">04</span>
                <div>
                    <strong>Tentukan jadwal kedatangan</strong>
                    <span class="cd-step-desc">Pilih tanggal dan jam kedatangan sesuai waktu pelayanan bengkel. Pastikan jadwal yang dipilih sesuai dengan waktu luang Anda.</span>
                </div>
            </li>

            <li class="cd-step">
                <span class="cd-step-no">05</span>
                <div>
                    <strong>Tentukan rencana pembayaran</strong>
                    <span class="cd-step-desc">Pilih metode pembayaran yang tersedia sesuai rencana Anda. Pilihan ini hanya merupakan rencana pembayaran dan bukan transaksi online.</span>
                </div>
            </li>

            <li class="cd-step">
                <span class="cd-step-no">06</span>
                <div>
                    <strong>Kirim booking dan tunggu konfirmasi</strong>
                    <span class="cd-step-desc">Periksa kembali data pesanan, kemudian kirim booking. Admin akan memeriksa dan mengonfirmasi pesanan Anda. Pantau statusnya melalui menu Riwayat Booking.</span>
                </div>
            </li>

            <li class="cd-step">
                <span class="cd-step-no">07</span>
                <div>
                    <strong>Datang dan lakukan pembayaran</strong>
                    <span class="cd-step-desc">Datang ke Bengkel Royal Motor sesuai jadwal yang telah dikonfirmasi. Setelah servis selesai, lakukan pembayaran secara langsung di bengkel. Status pembayaran dapat dipantau melalui menu Riwayat Booking.</span>
                </div>
            </li>
        </ol>
    </details>

</div>

<div class="cd-lightbox" id="cdLightbox" aria-hidden="true">
    <div class="cd-lightbox-content">
        <span class="cd-lightbox-hint">Klik area luar atau tekan Esc untuk menutup</span>
        <button type="button" class="cd-lightbox-close" id="cdLightboxClose" aria-label="Tutup foto">&times;</button>
        <img src="" alt="Foto bengkel diperbesar" class="cd-lightbox-image" id="cdLightboxImage">
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    // Pengumuman
    const list = document.getElementById('annList');

    if (list) {
        const items = [...list.querySelectorAll('.cd-ann')];

        function cekPengumuman() {
            items.forEach(item => {
                const teks = item.querySelector('.cd-ann-text');
                const tombol = item.querySelector('.cd-ann-more');

                if (!teks || !tombol || item.classList.contains('is-open')) return;

                tombol.hidden = teks.scrollHeight <= teks.clientHeight + 1;
            });
        }

        items.forEach(item => {
            const tombol = item.querySelector('.cd-ann-more');

            tombol?.addEventListener('click', () => {
                const terbuka = item.classList.toggle('is-open');
                tombol.textContent = terbuka ? 'Tutup' : 'Selengkapnya';
            });
        });

        const tombolSemua = document.getElementById('annAll');

        tombolSemua?.addEventListener('click', () => {
            const terbuka = list.classList.toggle('show-all');

            tombolSemua.textContent = terbuka
                ? 'Tampilkan lebih sedikit'
                : 'Lihat semua (' + tombolSemua.dataset.total + ')';

            cekPengumuman();
        });

        cekPengumuman();
        window.addEventListener('load', cekPengumuman);
        window.addEventListener('resize', cekPengumuman);

        document.getElementById('annPanel')?.addEventListener('toggle', function () {
            if (this.open) requestAnimationFrame(cekPengumuman);
        });
    }

    // Perbesar foto bengkel
    const lightbox = document.getElementById('cdLightbox');
    const gambar = document.getElementById('cdLightboxImage');
    const tombolTutup = document.getElementById('cdLightboxClose');

    if (!lightbox || !gambar || !tombolTutup) return;

    let fotoTerakhir = null;

    function tutupFoto() {
        lightbox.classList.remove('is-active');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        gambar.src = '';
        fotoTerakhir?.focus();
    }

    document.querySelectorAll('.cd-photo').forEach(tombol => {
        tombol.addEventListener('click', () => {
            fotoTerakhir = tombol;
            gambar.src = tombol.dataset.fullImage;
            gambar.alt = tombol.querySelector('img')?.alt || 'Foto bengkel diperbesar';

            lightbox.classList.add('is-active');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            tombolTutup.focus();
        });
    });

    tombolTutup.addEventListener('click', tutupFoto);

    lightbox.addEventListener('click', event => {
        if (event.target === lightbox) tutupFoto();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && lightbox.classList.contains('is-active')) {
            tutupFoto();
        }
    });
})();
</script>
@endpush