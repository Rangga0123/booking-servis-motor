@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
.dash-page, .dash-page * { box-sizing: border-box; }
.dash-page {
    --brand: #e07f2e; --brand-dark: #9c5019; --brand-soft: #fef5ec; --brand-border: #f7d8bb; --line: #ebe3da;
    width: 100%; min-width: 0; color: #1e293b;
}
.dash-page button { font-family: inherit; }
.dash-page [hidden] { display: none !important; }
.sum-main strong, .sum-cell strong, .today-time, .mini-val { font-variant-numeric: tabular-nums; }

/* ringkasan di atas */
.dash-summary { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); margin-bottom: 14px; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); animation: dashUp .55s cubic-bezier(.2,.7,.2,1) backwards; }

/* kartu utama: oranye sama seperti header dashboard pelanggan */
.sum-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 10px 16px; text-align: center; color: #fff; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.sum-main small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; line-height: 1.45; text-transform: uppercase; }
.sum-main strong { display: block; margin-top: 1px; color: #fff; font-size: 26px; font-weight: 800; line-height: 1.15; letter-spacing: -.02em; text-shadow: 0 1px 3px rgba(0,0,0,.22); }
.sum-bar { width: 100%; max-width: 120px; height: 4px; margin-top: 5px; overflow: hidden; background: rgba(255,255,255,.3); border-radius: 99px; }
.sum-bar i { display: block; height: 100%; background: #fff; border-radius: 99px; transform-origin: left; animation: dashGrow .9s cubic-bezier(.2,.7,.2,1) .25s backwards; }
.sum-main em { margin-top: 3px; color: rgba(255,255,255,.92); font-size: 11px; font-style: normal; font-weight: 600; }

.sum-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }

/* kotak: gradasi tua (kiri) -> muda (kanan) */
.sum-cell { position: relative; display: flex; align-items: center; justify-content: center; gap: 9px; min-width: 0; padding: 12px 10px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); transition: filter .2s ease; }
.sum-cell:hover { filter: brightness(1.04); }
.sum-ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.sum-ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.sum-txt { min-width: 0; text-align: center; }
.sum-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; line-height: 1.45; text-transform: uppercase; }
.sum-cell strong { display: block; margin-top: 1px; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.2; overflow-wrap: anywhere; text-shadow: 0 1px 3px rgba(0,0,0,.28); }
.sum-cell em { display: block; margin-top: 1px; color: rgba(255,255,255,.88); font-size: 11px; font-style: normal; }
.tone-ok   { --g1: #2a8a58; --g2: #40a66f; }
.tone-warn { --g1: #c98a2a; --g2: #dda245; }
.tone-info { --g1: #3a6fb5; --g2: #548bcd; }

/* baris bawah ringkasan: status booking dan status mekanik */
.seg-ok { background: #28a745; }
.seg-warn { background: #e0a23a; }
.seg-info { background: #4f9fb8; }
.seg-off { background: #d9cfc3; }
.sum-foot { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 28px; grid-column: 1 / -1; padding: 9px 20px; background: #fdfaf7; border-top: 1px solid var(--line); }
.foot-group { display: flex; flex: 1 1 380px; flex-wrap: wrap; align-items: center; gap: 4px 12px; min-width: 0; }
.foot-title { color: #68758a; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; white-space: nowrap; }
.sum-track { display: flex; flex: 1 1 70px; height: 6px; overflow: hidden; background: #f0e8de; border-radius: 99px; }
.sum-track i, .mini-bar i { display: block; height: 100%; transform-origin: left; animation: dashGrow .9s cubic-bezier(.2,.7,.2,1) .25s backwards; }
.sum-legend { display: flex; flex-wrap: wrap; gap: 3px 12px; color: #718096; font-size: 11px; line-height: 1.5; }
.sum-legend span { display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
.sum-legend b { color: #4a5568; }
.sum-legend .dot { flex: 0 0 7px; width: 7px; height: 7px; border-radius: 50%; }

/* dua kolom panel */
.dash-cols { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.5fr); gap: 16px; align-items: start; }
.dash-col { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.dash-panel { overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.dash-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 13px 16px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
.dash-title { font-size: 15px; font-weight: 800; }
.dash-tag { padding: 4px 11px; color: var(--brand-dark); background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 99px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.dash-tag.ok { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }
.dash-tag.warn { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.dash-empty { padding: 28px 15px; color: #7b879b; font-size: 13px; text-align: center; }

/* panel yang bisa dilipat (jadwal servis) */
summary.dash-head { list-style: none; cursor: pointer; user-select: none; }
summary.dash-head::-webkit-details-marker { display: none; }
summary.dash-head:hover { background: #fffaf4; }
details.dash-panel:not([open]) > summary { border-bottom: 0; }
.dash-head-end { display: flex; align-items: center; gap: 12px; }
.chev { width: 8px; height: 8px; margin: -4px 4px 0 0; border-right: 2px solid #b99a7c; border-bottom: 2px solid #b99a7c; transform: rotate(45deg); transition: transform .2s, margin .2s; }
details[open] > summary .chev { margin-top: 4px; transform: rotate(-135deg); }

/* perlu perhatian (warna baris: ok, warn, red) */
.c-ok { --c: #28a745; --c-soft: #d4edda; --p: #155724; --p-bg: #d4edda; }
.c-warn { --c: #e0a23a; --c-soft: #fdf0d5; --p: #8a5a12; --p-bg: #fdf0d5; }
.c-red { --c: #dc3545; --c-soft: #f8d7da; --p: #721c24; --p-bg: #f8d7da; }
.att-row, .mini-row { padding: 12px 16px; border-top: 1px solid #f0e8de; }
.dash-head + .att-row, .dash-head + .mini-row { border-top: 0; }
.att-row { display: flex; align-items: center; gap: 12px; }
.att-dot { flex: 0 0 8px; width: 8px; height: 8px; background: var(--c); border-radius: 50%; box-shadow: 0 0 0 4px var(--c-soft); }
.att-label { flex: 1; min-width: 0; font-size: 13.5px; font-weight: 600; line-height: 1.4; }
.att-pill { padding: 3px 10px; color: var(--p); background: var(--p-bg); border-radius: 99px; font-size: 12px; font-weight: 700; white-space: nowrap; }

/* layanan terlaris */
.mini-row { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(40px, 1fr) 74px; align-items: center; gap: 12px; padding: 11px 16px; }
.mini-name { min-width: 0; font-size: 13px; font-weight: 600; line-height: 1.4; overflow-wrap: anywhere; }
.mini-bar { display: flex; height: 6px; overflow: hidden; background: #f0e8de; border-radius: 99px; }
.mini-bar i { background: var(--brand); }
.mini-val { color: #475569; font-size: 12px; font-weight: 600; text-align: right; white-space: nowrap; }

/* label status */
.dash-status { display: inline-flex; align-items: center; padding: 3px 10px; border: 1px solid; border-radius: 99px; font-size: 11px; font-weight: 700; white-space: nowrap; }
.dash-status::before { content: ""; width: 6px; height: 6px; margin-right: 5px; background: currentColor; border-radius: 50%; }
.dash-status.waiting { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.dash-status.process { color: #1f4f8a; background: #eaf3fd; border-color: #c6dcf5; }
.dash-status.done { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }

/* jadwal servis hari ini */
.today-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 10px; padding: 12px 14px; }
.today-item { min-width: 0; padding: 12px; background: #fff; border: 1px solid #f0e8de; border-left: 4px solid #e0a23a; border-radius: 12px; transition: opacity .18s, transform .18s; }
.today-item.process { border-left-color: #4f9fb8; }
.today-item.done { border-left-color: #28a745; }
.today-item.leaving { opacity: 0; transform: scale(.97); }
.today-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
.today-name { flex: 1; min-width: 0; padding-top: 1px; font-size: 14.5px; font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
.today-close { display: grid; place-items: center; flex: 0 0 auto; width: 32px; height: 32px; margin: -6px -6px 0 0; padding: 0 0 2px; color: #b99a7c; background: transparent; border: 0; border-radius: 50%; font-size: 22px; line-height: 1; cursor: pointer; transition: color .15s, background .15s; }
.today-close:hover { color: #dc3545; background: #fdecee; }
.today-chips { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 6px; }
.today-time { padding: 3px 10px; color: var(--brand-dark); background: var(--brand-soft); border-radius: 99px; font-size: 12px; font-weight: 800; white-space: nowrap; }
.today-time small { margin-left: 3px; color: #b99a7c; font-size: 9px; font-weight: 700; letter-spacing: .05em; }
.today-meta { display: grid; grid-template-columns: 56px minmax(0, 1fr); gap: 5px 10px; margin: 10px 0 0; padding-top: 10px; border-top: 1px dashed var(--brand-border); font-size: 12.5px; line-height: 1.5; }
.today-meta dt { color: #94a3b8; font-size: 12px; font-weight: 600; }
.today-meta dd { margin: 0; color: #334155; overflow-wrap: anywhere; }
.today-meta dd.muted { color: #dc3545; font-weight: 600; }
.today-foot { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px 12px; padding: 10px 16px; color: #7b879b; background: #fdfaf7; border-top: 1px solid var(--line); font-size: 12px; }
.today-restore { padding: 4px 0; color: var(--brand-dark); background: none; border: 0; font-size: 12px; font-weight: 700; cursor: pointer; }
.today-restore:hover { text-decoration: underline; }
.today-more { padding: 0 16px 12px; color: #7b879b; font-size: 12px; }

@keyframes dashUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
@keyframes dashGrow { from { transform: scaleX(0); } to { transform: scaleX(1); } }

@media (max-width: 900px) {
    .dash-summary, .dash-cols { grid-template-columns: 1fr; }
    .sum-main { border-right: 0; border-bottom: 2px solid #fff; }
}
@media (max-width: 600px) {
    .sum-grid { grid-template-columns: 1fr 1fr; }
    .sum-cell { gap: 7px; padding: 12px 8px; }
    .sum-cell:nth-child(3) { grid-column: 1 / -1; }
    .sum-ico { display: none; }
    .sum-cell strong { font-size: 16px; }
}
</style>
@endpush

@section('content')
@php
    $rupiah = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
    $persen = fn ($nilai, $total) => $total > 0 ? round($nilai / $total * 100, 2) : 0;

    // fungsi bantu untuk membaca data booking
    $status  = fn ($b) => strtolower(trim((string) $b->status));
    $tanggal = fn ($b) => $b->tanggal_booking ? \Carbon\Carbon::parse($b->tanggal_booking)->startOfDay() : null;

    $hariIni = now()->startOfDay();
    $hariIniYa = fn ($b) => $tanggal($b)?->equalTo($hariIni);   // true kalau jadwalnya hari ini

    // warna label status: waiting (menunggu), process (diproses), done (selesai)
    $kelasStatus = fn ($s) => match (strtolower(trim((string) $s))) {
        'selesai' => 'done',
        'disetujui', 'diterima', 'proses', 'diproses', 'sedang dikerjakan', 'dikerjakan' => 'process',
        default => 'waiting',
    };

    // kelompok booking: aktif (tidak batal), lalu dibagi selesai dan berjalan
    $aktif    = $bookings->reject(fn ($b) => in_array($status($b), ['ditolak', 'dibatalkan', 'batal']));
    $selesai  = $aktif->filter(fn ($b) => $status($b) === 'selesai');
    $berjalan = $aktif->reject(fn ($b) => $status($b) === 'selesai');

    // statistik booking
    $total    = $bookings->count();
    $menunggu = $bookings->filter(fn ($b) => in_array($status($b), ['menunggu', 'pending']))->count();
    $nSelesai = $selesai->count();
    $nProses  = $bookings->filter(fn ($b) => $kelasStatus($b->status) === 'process')->count();
    $nLain    = max(0, $total - $menunggu - $nSelesai - $nProses);
    $persenSelesai = round($persen($nSelesai, $total));

    // keuangan
    $pendapatan   = (float) $selesai->sum('harga');    // servis yang sudah selesai
    $belumDibayar = (float) $berjalan->sum('harga');   // servis yang masih berjalan

    // mekanik
    $nMekanik  = $mechanics->count();
    $mAktif    = $mechanics->filter(fn ($m) => strtolower($m->status ?? '') === 'aktif')->count();
    $mNonaktif = $nMekanik - $mAktif;

    // jadwal hari ini (diurutkan dari jam paling awal), yang ditampilkan maksimal 10
    $jadwal = $aktif->filter($hariIniYa)->sortBy(fn ($b) => str_replace(',', ':', (string) $b->jam_booking))->values();
    $tampil = $jadwal->take(10);
    $sisa   = $jadwal->count() - $tampil->count();

    // perlu perhatian: [tulisan, jumlah, warna, satuan], hanya yang jumlahnya lebih dari 0
    $perhatian = collect([
        ['Menunggu konfirmasi', $menunggu, 'c-warn', 'pesanan'],
        ['Jadwal hari ini tanpa mekanik', $jadwal->filter(fn ($b) => ! $b->mechanic?->nama_mekanik && $status($b) !== 'selesai')->count(), 'c-red', 'jadwal'],
        ['Lewat jadwal, belum selesai', $berjalan->filter(fn ($b) => $tanggal($b)?->lt($hariIni))->count(), 'c-red', 'pesanan'],
    ])->filter(fn ($baris) => $baris[1] > 0);

    // 3 layanan terlaris: [nama layanan => jumlah pesanan]
    $layanan = $aktif->countBy(fn ($b) => $b->service?->nama_servis ?? $b->jenis_servis ?? 'Lainnya')->sortDesc()->take(3);
    $layananMax = max(1, $layanan->max());

    // tiga kotak di ringkasan: [tulisan, nilai, warna, keterangan, format rupiah?, ikon]
    $kotak = [
        ['Pendapatan', $pendapatan, 'ok', "Dari $nSelesai servis selesai", true,
            '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
        ['Belum Dibayar', $belumDibayar, 'warn', $berjalan->count() . ' pesanan berjalan', true,
            '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
        ['Booking Hari Ini', $bookings->filter($hariIniYa)->count(), 'info', 'Jadwal servis hari ini', false,
            '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>'],
    ];
@endphp

<div class="dash-page">

    {{-- Ringkasan --}}
    <section class="dash-summary">
        <div class="sum-main">
            <small>Total Booking</small>
            <strong data-count="{{ $total }}">{{ $total }}</strong>
            <div class="sum-bar"><i style="width: {{ $persenSelesai }}%"></i></div>
            <em>{{ $persenSelesai }}% sudah selesai</em>
        </div>

        <div class="sum-grid">
            @foreach ($kotak as [$tulisan, $nilai, $warna, $keterangan, $dalamRupiah, $ikon])
                <div class="sum-cell tone-{{ $warna }}">
                    <div class="sum-ico"><svg viewBox="0 0 24 24">{!! $ikon !!}</svg></div>
                    <div class="sum-txt">
                        <small>{{ $tulisan }}</small>
                        <strong data-count="{{ $nilai }}" {!! $dalamRupiah ? 'data-fmt="rp"' : '' !!}>{{ $dalamRupiah ? $rupiah($nilai) : $nilai }}</strong>
                        <em>{{ $keterangan }}</em>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="sum-foot">
            <div class="foot-group">
                <span class="foot-title">Status booking</span>

                <div class="sum-track" aria-hidden="true">
                    <i class="seg-ok" style="width: {{ $persen($nSelesai, $total) }}%"></i>
                    <i class="seg-info" style="width: {{ $persen($nProses, $total) }}%"></i>
                    <i class="seg-warn" style="width: {{ $persen($menunggu, $total) }}%"></i>
                    <i class="seg-off" style="width: {{ $persen($nLain, $total) }}%"></i>
                </div>

                <div class="sum-legend">
                    <span><i class="dot seg-ok"></i><b>Selesai</b> {{ $nSelesai }} ({{ $persenSelesai }}%)</span>
                    <span><i class="dot seg-info"></i><b>Diproses</b> {{ $nProses }}</span>
                    <span><i class="dot seg-warn"></i><b>Menunggu</b> {{ $menunggu }}</span>
                    @if ($nLain > 0)
                        <span><i class="dot seg-off"></i><b>Lainnya</b> {{ $nLain }}</span>
                    @endif
                </div>
            </div>

            <div class="foot-group">
                <span class="foot-title">Status mekanik</span>

                <div class="sum-track" aria-hidden="true">
                    <i class="seg-ok" title="Aktif" style="width: {{ $persen($mAktif, $nMekanik) }}%"></i>
                    <i class="seg-off" title="Nonaktif" style="width: {{ $persen($mNonaktif, $nMekanik) }}%"></i>
                </div>

                <div class="sum-legend">
                    @if ($nMekanik > 0)
                        <span><i class="dot seg-ok"></i><b>Aktif</b> {{ $mAktif }}</span>
                        <span><i class="dot seg-off"></i><b>Nonaktif</b> {{ $mNonaktif }}</span>
                    @else
                        <span>Belum ada data mekanik.</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="dash-cols">

        {{-- Kolom kiri --}}
        <div class="dash-col">

            <section class="dash-panel">
                <div class="dash-head">
                    <div class="dash-title">Perlu Perhatian</div>
                    <span class="dash-tag {{ $perhatian->isEmpty() ? 'ok' : 'warn' }}">
                        {{ $perhatian->isEmpty() ? 'Semua aman' : $perhatian->count() . ' perlu tindakan' }}
                    </span>
                </div>

                @forelse ($perhatian as [$tulisan, $jumlah, $warna, $satuan])
                    <div class="att-row {{ $warna }}">
                        <span class="att-dot"></span>
                        <span class="att-label">{{ $tulisan }}</span>
                        <span class="att-pill">{{ $jumlah }} {{ $satuan }}</span>
                    </div>
                @empty
                    <div class="att-row c-ok">
                        <span class="att-dot"></span>
                        <span class="att-label">Tidak ada yang perlu ditindak.</span>
                    </div>
                @endforelse
            </section>

            <section class="dash-panel">
                <div class="dash-head">
                    <div class="dash-title">Layanan Terlaris</div>
                    <span class="dash-tag">Top {{ $layanan->count() }}</span>
                </div>

                @forelse ($layanan as $nama => $jumlah)
                    <div class="mini-row">
                        <div class="mini-name">{{ $nama }}</div>
                        <div class="mini-bar"><i style="width: {{ $persen($jumlah, $layananMax) }}%"></i></div>
                        <div class="mini-val">{{ $jumlah }} pesanan</div>
                    </div>
                @empty
                    <div class="dash-empty">Belum ada data layanan.</div>
                @endforelse
            </section>

        </div>

        {{-- Kolom kanan: jadwal hari ini (panel bisa dilipat, tiap kartu bisa ditutup) --}}
        <div class="dash-col">
            <details class="dash-panel" id="jadwalPanel" data-hari="{{ $hariIni->format('Y-m-d') }}" data-sisa="{{ $sisa }}" open>

                <summary class="dash-head">
                    <span class="dash-title">Jadwal Servis Hari Ini</span>
                    <span class="dash-head-end">
                        <span class="dash-tag" id="jadwalCount">{{ $jadwal->count() }} jadwal</span>
                        <i class="chev"></i>
                    </span>
                </summary>

                @if ($jadwal->isEmpty())
                    <div class="dash-empty">Belum ada jadwal servis hari ini.</div>
                @else
                    <div class="today-list">
                        @foreach ($tampil as $item)
                            @php
                                $mekanik = $item->mechanic?->nama_mekanik;
                                $servis  = $item->service?->nama_servis ?? $item->jenis_servis;
                                $kelas   = $kelasStatus($item->status);
                            @endphp

                            <article class="today-item {{ $kelas }}" data-id="{{ $item->id ?? $loop->index }}">
                                <div class="today-top">
                                    <div class="today-name">{{ $item->nama_pelanggan ?: '-' }}</div>
                                    <button type="button" class="today-close" title="Sembunyikan"
                                            aria-label="Sembunyikan jadwal {{ $item->nama_pelanggan }}">&times;</button>
                                </div>

                                <div class="today-chips">
                                    <span class="today-time">{{ substr(str_replace(',', ':', (string) $item->jam_booking), 0, 5) ?: '-' }}<small>WIB</small></span>
                                    <span class="dash-status {{ $kelas }}">{{ ucfirst($item->status ?? 'Menunggu') }}</span>
                                </div>

                                <dl class="today-meta">
                                    <dt>Motor</dt>
                                    <dd>{{ $item->nama_motor ?: '-' }}</dd>

                                    @if ($servis)
                                        <dt>Servis</dt>
                                        <dd>{{ $servis }}</dd>
                                    @endif

                                    <dt>Mekanik</dt>
                                    <dd class="{{ $mekanik ? '' : 'muted' }}">{{ $mekanik ?: 'Belum ditentukan' }}</dd>
                                </dl>
                            </article>
                        @endforeach
                    </div>

                    {{-- muncul kalau semua kartu sudah ditutup --}}
                    <div class="dash-empty" id="jadwalEmpty" hidden>Semua jadwal hari ini sudah ditutup.</div>

                    @if ($sisa > 0)
                        <div class="today-more">+ {{ $sisa }} jadwal lainnya hari ini</div>
                    @endif

                    {{-- info jumlah kartu yang ditutup --}}
                    <div class="today-foot" id="jadwalFoot" hidden>
                        <span id="jadwalFootText"></span>
                        <button type="button" class="today-restore" id="jadwalRestore">Tampilkan lagi</button>
                    </div>
                @endif
            </details>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const $ = id => document.getElementById(id);

    /* ---------- Angka ringkasan menghitung naik dari 0 ---------- */
    const format = new Intl.NumberFormat('id-ID');

    document.querySelectorAll('.dash-page [data-count]').forEach(el => {
        const target = +el.dataset.count || 0;
        const mulai = performance.now();
        const tampil = n => el.textContent = (el.dataset.fmt === 'rp' ? 'Rp' : '') + format.format(Math.round(n));

        function jalan(sekarang) {
            const progres = Math.min(1, (sekarang - mulai) / 900);

            tampil(target * (1 - Math.pow(1 - progres, 3)));   // melambat di akhir
            if (progres < 1) requestAnimationFrame(jalan);
        }

        tampil(0);
        requestAnimationFrame(jalan);
    });


    /* ---------- Panel jadwal servis ----------
       Panel bisa dilipat (kondisinya diingat), dan tiap kartu bisa ditutup.
       Kartu yang ditutup disimpan per tanggal, jadi besok jadwalnya tampil lagi. */
    const panel = $('jadwalPanel');
    const KEY = 'dashJadwalHidden:' + panel.dataset.hari;
    const sisa = +panel.dataset.sisa || 0;

    // baca dan tulis localStorage (pakai try supaya tidak error kalau diblokir browser)
    const baca = (kunci, cadangan) => { try { return JSON.parse(localStorage.getItem(kunci)) ?? cadangan; } catch (e) { return cadangan; } };
    const tulis = (kunci, nilai) => { try { localStorage.setItem(kunci, JSON.stringify(nilai)); } catch (e) {} };

    // kondisi panel (terbuka atau terlipat)
    if (baca('dashJadwalOpen', true) === false) panel.open = false;
    panel.addEventListener('toggle', () => tulis('dashJadwalOpen', panel.open));

    const kartu = [...panel.querySelectorAll('.today-item')];
    if (!kartu.length) return;

    let ditutup = baca(KEY, []);   // id kartu yang sedang ditutup

    // hapus data tanggal-tanggal sebelumnya
    try {
        Object.keys(localStorage)
            .filter(k => k.startsWith('dashJadwalHidden:') && k !== KEY)
            .forEach(k => localStorage.removeItem(k));
    } catch (e) {}

    // perbarui kartu, jumlah jadwal, dan info di bawah panel
    function perbarui() {
        kartu.forEach(el => {
            el.classList.remove('leaving');
            el.hidden = ditutup.includes(el.dataset.id);
        });

        const terlihat = kartu.filter(el => !el.hidden).length;
        const jumlahDitutup = kartu.length - terlihat;

        $('jadwalCount').textContent = (terlihat + sisa) + ' jadwal';
        $('jadwalEmpty').hidden = terlihat > 0;
        $('jadwalFoot').hidden = jumlahDitutup === 0;
        $('jadwalFootText').textContent = jumlahDitutup + ' jadwal ditutup';
    }

    // klik tombol × pada kartu
    panel.addEventListener('click', e => {
        const tombol = e.target.closest('.today-close');
        if (!tombol) return;

        const item = tombol.closest('.today-item');

        ditutup.push(item.dataset.id);
        tulis(KEY, ditutup);

        item.classList.add('leaving');
        setTimeout(perbarui, 180);   // tunggu animasi memudar selesai
    });

    // klik "Tampilkan lagi"
    $('jadwalRestore').addEventListener('click', () => {
        ditutup = [];
        tulis(KEY, ditutup);
        perbarui();
    });

    perbarui();
})();
</script>
@endpush