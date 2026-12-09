@extends('admin.layouts.app')

@section('title', 'Detail Layanan')

@push('styles')
<style>
    .fm-page, .fm-page * { box-sizing: border-box; }
    .fm-page {
        --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
        --brand-soft: #fef5ec; --brand-border: #f7d8bb;
        --line: #ebe3da;
        max-width: 980px; margin: 8px auto 20px; color: #1e293b;
    }

    /* kartu */
    .fm-page .fm-card { overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
    .fm-page .fm-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 24px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
    .fm-page .fm-title { margin: 0; font-size: 16px; font-weight: 800; }
    .fm-page .fm-head-btns { display: flex; gap: 8px; }
    .fm-page .fm-body { padding: 20px 24px 22px; }

    /* tombol */
    .fm-page .fm-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 36px; padding: 6px 16px; border: 1px solid transparent; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .15s, border-color .15s, transform .15s; }
    .fm-page .fm-btn-main { color: #fff; background: var(--brand); border-color: var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
    .fm-page .fm-btn-main:hover { color: #fff; background: var(--brand-hover); transform: translateY(-1px); }
    .fm-page .fm-btn-line { color: #536682; background: #fff; border-color: #e8dfd5; }
    .fm-page .fm-btn-line:hover { color: #536682; background: var(--brand-soft); border-color: var(--brand-border); }

    /* foto di kiri, nama dan deskripsi di kanan */
    .fm-page .fm-top { display: flex; align-items: flex-start; gap: 22px; }
    .fm-page .fm-top-text { flex: 1; min-width: 0; }
    .fm-page .fm-foto { display: block; flex-shrink: 0; width: 240px; aspect-ratio: 4 / 3; object-fit: cover; background: #fdf3e8; border: 1px solid var(--brand-border); border-radius: 10px; cursor: zoom-in; }
    .fm-page .fm-foto-kosong { display: flex; align-items: center; justify-content: center; color: #b99a7c; font-size: 13px; cursor: default; }

    .fm-page .fm-name { margin: 0; font-size: 22px; font-weight: 800; line-height: 1.3; overflow-wrap: anywhere; }
    .fm-page .fm-id { display: inline-block; margin: 6px 0 14px; padding: 2px 10px; color: var(--brand-dark); background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 999px; font-size: 11.5px; font-weight: 700; }

    .fm-page .fm-desc-box { padding: 12px 16px; background: #fdfaf7; border: 1px solid var(--line); border-left: 3px solid var(--brand); border-radius: 8px; }
    .fm-page .fm-desc-box h4 { margin: 0 0 4px; color: var(--brand-dark); font-size: 13px; font-weight: 700; }
    .fm-page .fm-desc-box p { margin: 0; color: #475569; font-size: 14px; line-height: 1.65; white-space: pre-line; overflow-wrap: anywhere; }

    /* rincian: empat kotak sejajar, total disorot */
    .fm-page .fm-info { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin: 18px 0 0; }
    .fm-page .fm-info-item { padding: 12px 16px; background: #fff; border: 1px solid var(--line); border-radius: 10px; }
    .fm-page .fm-info-item dt { margin: 0 0 3px; color: #7b879b; font-size: 12px; font-weight: 600; }
    .fm-page .fm-info-item dd { margin: 0; font-size: 16px; font-weight: 700; font-variant-numeric: tabular-nums; }
    .fm-page .fm-info-item.total { background: var(--brand-soft); border-color: var(--brand-border); }
    .fm-page .fm-info-item.total dt { color: #8a4516; }
    .fm-page .fm-info-item.total dd { color: var(--brand-dark); font-size: 20px; font-weight: 800; }

    /* foto diperbesar */
    .fm-lb { display: none; position: fixed; inset: 0; z-index: 3000; align-items: center; justify-content: center; padding: 20px; background: rgba(15,23,42,.72); }
    .fm-lb.show { display: flex; }
    .fm-lb-box { position: relative; width: min(520px, calc(100vw - 40px)); height: min(520px, calc(100vh - 40px)); overflow: hidden; background: #fff; border-radius: 14px; box-shadow: 0 24px 70px rgba(0,0,0,.35); animation: fmLbIn .2s ease; }
    .fm-lb-box img { display: block; width: 100%; height: 100%; padding: 22px; object-fit: contain; }
    .fm-lb-close { position: absolute; top: 12px; right: 12px; z-index: 2; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; padding: 0; color: #536682; background: #fff; border: 1px solid #ebe3da; border-radius: 50%; box-shadow: 0 3px 10px rgba(0,0,0,.12); cursor: pointer; transition: color .15s, background .15s, border-color .15s; }
    .fm-lb-close svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.4; stroke-linecap: round; }
    .fm-lb-close:hover { color: #dc3545; background: #fdeeee; border-color: #f3c9c6; }
    .fm-lb-close:focus-visible { outline: 0; box-shadow: 0 0 0 4px rgba(224,127,46,.35); }
    @keyframes fmLbIn { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: none; } }

    @media (max-width: 900px) {
        .fm-page .fm-info { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 700px) {
        .fm-page .fm-top { flex-direction: column; }
        .fm-page .fm-foto { width: 100%; max-height: 220px; }
        .fm-page .fm-body { padding: 16px; }
    }
</style>
@endpush

@section('content')
@php
    // Total selalu barang + jasa, sama dengan yang dihitung saat pelanggan booking
    $hargaBarang = $service->harga_barang ?? 0;
    $biayaJasa   = $service->biaya_jasa ?? 0;
    $total       = $hargaBarang + $biayaJasa;

    // Format rupiah, contoh 150000 -> Rp150.000
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    // 90 menit -> "1 jam 30 menit"
    $waktu = function ($menit) {
        $menit = (int) $menit;

        if ($menit <= 0) return '-';
        if ($menit < 60) return $menit . ' menit';

        $sisa = $menit % 60;

        return intdiv($menit, 60) . ' jam' . ($sisa ? ' ' . $sisa . ' menit' : '');
    };

    // Alamat foto (kosong kalau layanan belum punya foto)
    $fotoUrl = $service->gambar ? asset('storage/' . $service->gambar) : null;
@endphp

<div class="fm-page">
    <section class="fm-card">

        <div class="fm-head">
            <h2 class="fm-title">Informasi Layanan</h2>

            <div class="fm-head-btns">
                <a href="{{ route('admin.layanan.index') }}" class="fm-btn fm-btn-line">← Kembali</a>
                <a href="{{ route('admin.layanan.edit', $service->id) }}" class="fm-btn fm-btn-main">Edit Layanan</a>
            </div>
        </div>

        <div class="fm-body">

            <div class="fm-top">
                @if ($fotoUrl)
                    <img src="{{ $fotoUrl }}" class="fm-foto" data-zoom
                         alt="{{ $service->nama_servis }}" title="Klik untuk memperbesar">
                @else
                    <div class="fm-foto fm-foto-kosong">Belum ada foto</div>
                @endif

                <div class="fm-top-text">
                    <h3 class="fm-name">{{ $service->nama_servis }}</h3>
                    <span class="fm-id">ID Layanan #{{ $service->id }}</span>

                    <div class="fm-desc-box">
                        <h4>Deskripsi Layanan</h4>
                        <p>{{ $service->deskripsi ?: 'Belum ada deskripsi layanan.' }}</p>
                    </div>
                </div>
            </div>

            <dl class="fm-info">
                <div class="fm-info-item">
                    <dt>Estimasi Pengerjaan</dt>
                    <dd>{{ $waktu($service->estimasi_waktu) }}</dd>
                </div>

                <div class="fm-info-item">
                    <dt>Harga Barang</dt>
                    <dd>{{ $rp($hargaBarang) }}</dd>
                </div>

                <div class="fm-info-item">
                    <dt>Biaya Jasa Servis</dt>
                    <dd>{{ $rp($biayaJasa) }}</dd>
                </div>

                <div class="fm-info-item total">
                    <dt>Total Harga</dt>
                    <dd>{{ $rp($total) }}</dd>
                </div>
            </dl>

        </div>
    </section>
</div>

{{-- Jendela foto besar --}}
<div class="fm-lb" id="fotoLb" aria-hidden="true">
    <div class="fm-lb-box" role="dialog" aria-modal="true" aria-label="Foto layanan">
        <button type="button" class="fm-lb-close" id="fotoLbTutup" aria-label="Tutup"><svg viewBox="0 0 24 24" aria-hidden="true"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg></button>
        <img src="" alt="Foto layanan">
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Perbesar foto: klik gambar ber-atribut data-zoom. Tutup: tombol X, klik area gelap, atau Esc
    const lb = document.getElementById('fotoLb');

    document.addEventListener('click', function (e) {
        const foto = e.target.closest('[data-zoom]');

        if (foto) {
            lb.querySelector('img').src = foto.src;
            lb.classList.add('show');
        }

        if (e.target === lb || e.target.closest('#fotoLbTutup')) lb.classList.remove('show');
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') lb.classList.remove('show');
    });
</script>
@endpush