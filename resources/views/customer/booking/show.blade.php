@extends('customer.layouts.app')

@section('title', 'Detail Pesanan - Bengkel Royal Motor')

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

/* ---------- Baris atas: tombol kembali + keterangan ---------- */
.pg-top { display: flex; align-items: center; flex-wrap: wrap; gap: 8px 14px; margin-bottom: 14px; }
.pg-top p { margin: 0; color: #64748b; font-size: 13px; line-height: 1.5; }

.pg-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 36px; padding: 6px 16px; border: 1px solid transparent; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; cursor: pointer; transition: transform .15s ease, background .15s ease, border-color .15s ease; }
.pg-btn:hover { text-decoration: none; }
.pg-btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }
.pg-btn-line { color: #536682; background: #fff; border-color: #e8dfd5; }
.pg-btn-line:hover { color: var(--brand-hover); background: var(--brand-soft); border-color: var(--brand-border); }

/* pesan */
.pg-alert { padding: 10px 14px; margin-bottom: 12px; border: 1px solid transparent; border-radius: 10px; font-size: 13px; line-height: 1.6; }
.pg-alert.success { color: #155724; background: #d4edda; border-color: #c3e6cb; }
.pg-alert.error   { color: #721c24; background: #f8d7da; border-color: #f5c6cb; }

/* ---------- Ringkasan (satu panel: kartu utama + kotak berwarna gradasi) ---------- */
.pg-sum { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); margin-bottom: 14px; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); }

/* kartu utama: oranye tua -> oranye muda */
.pg-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 14px 18px; text-align: center; color: #fff; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.pg-main small { display: block; color: rgba(255,255,255,.88); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.pg-main strong { display: block; margin-top: 3px; color: #fff; font-size: 28px; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; text-shadow: 0 1px 3px rgba(0,0,0,.25); }

.pg-sgrid { display: grid; grid-template-columns: repeat(var(--n, 3), minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }

/* kotak status: gradasi tua (kiri) -> muda (kanan) */
.pg-cell { position: relative; display: flex; align-items: center; justify-content: center; gap: 9px; min-width: 0; padding: 16px 10px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); transition: filter .2s ease; }
.pg-cell:hover { filter: brightness(1.04); }
.pg-ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.pg-ico svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.pg-txt { min-width: 0; text-align: center; }
.pg-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.pg-cell strong { display: block; margin-top: 1px; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; text-shadow: 0 1px 3px rgba(0,0,0,.28); }
.pg-cell.t-ok   { --g1: #2a8a58; --g2: #40a66f; }
.pg-cell.t-warn { --g1: #c98a2a; --g2: #dda245; }
.pg-cell.t-cyan { --g1: #2587a0; --g2: #3da5ba; }
.pg-cell.t-info { --g1: #3a6fb5; --g2: #548bcd; }
.pg-cell.t-bad  { --g1: #c2474a; --g2: #d96563; }

/* kartu */
.pg-card { min-width: 0; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.pg-card-head { padding: 14px 20px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
.pg-card-title { margin: 0; color: #1e293b; font-size: 16px; font-weight: 800; line-height: 1.4; }
.pg-card-sub { margin: 2px 0 0; color: #7b879b; font-size: 12.5px; line-height: 1.5; }

/* peringatan */
.pg-notice { padding: 12px 16px; margin-bottom: 14px; border: 1px solid; border-left-width: 4px; border-radius: 10px; font-size: 13px; line-height: 1.6; }
.pg-notice strong { display: block; margin-bottom: 2px; }
.pg-notice p { margin: 0; white-space: pre-line; }
.pg-notice.merah  { color: #721c24; background: #fdf1f2; border-color: #f5c6cb; border-left-color: #dc3545; }
.pg-notice.kuning { color: #6b4a07; background: #fff8e1; border-color: #ffe08a; border-left-color: #f0ad4e; }

/* dua kartu data */
.pg-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; align-items: start; }

.pg-rows { margin: 0; }
.pg-row { display: grid; grid-template-columns: 120px minmax(0, 1fr); gap: 14px; align-items: baseline; padding: 12px 20px; border-bottom: 1px solid #f3ece3; }
.pg-row:last-child { border-bottom: 0; }
.pg-label { margin: 0; color: #7b879b; font-size: 13px; }
.pg-value { margin: 0; color: #1e293b; font-size: 14px; font-weight: 600; line-height: 1.6; overflow-wrap: anywhere; }
.pg-value.abu { color: #94a3b8; font-weight: 400; }

.pg-row.total { background: var(--brand-soft); border-top: 1px solid var(--brand-border); border-bottom: 1px solid var(--brand-border); }
.pg-row.total .pg-value { color: var(--brand-dark); font-size: 16px; font-weight: 800; }

.pg-row.stack { grid-template-columns: 1fr; gap: 8px; }
.pg-note { margin: 0; padding: 12px 16px; color: #334155; background: #fdfaf7; border: 1px solid var(--line); border-radius: 9px; font-size: 14px; font-weight: 400; line-height: 1.8; white-space: pre-line; overflow-wrap: anywhere; }

@media (max-width: 900px) {
    .pg-sum { grid-template-columns: 1fr; }
    .pg-main { border-right: 0; border-bottom: 2px solid #fff; }
}
@media (max-width: 860px) {
    .pg-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
    .pg-sgrid { grid-template-columns: 1fr 1fr; }
    .pg-cell { gap: 7px; padding: 12px 8px; }
    .pg-cell:last-child:nth-child(odd) { grid-column: 1 / -1; }
    .pg-ico { width: 30px; height: 30px; }
    .pg-ico svg { width: 15px; height: 15px; }
    .pg-cell strong { font-size: 16px; }
}
@media (max-width: 480px) {
    .pg-row { grid-template-columns: 100px minmax(0, 1fr); padding: 12px 16px; }
}
</style>
@endpush

@section('content')
@php
    // Tanggal dan jam (dipisah)
    $jam = $booking->jam_booking ? substr((string) $booking->jam_booking, 0, 5) : '-';

    $tanggal = $booking->tanggal_booking
        ? \Illuminate\Support\Carbon::parse($booking->tanggal_booking)->format('d M Y')
        : '-';

    // Status: label sama dengan tabel riwayat, warna dikelompokkan jadi 4
    $status = strtolower(trim($booking->status ?? 'menunggu'));

    if ($status === 'selesai') {
        $kelas = 'selesai';
    } elseif (in_array($status, ['ditolak', 'dibatalkan', 'batal'])) {
        $kelas = 'ditolak';
    } elseif (in_array($status, ['proses', 'diproses', 'sedang dikerjakan', 'dikerjakan', 'disetujui', 'diterima'])) {
        $kelas = 'proses';
    } else {
        $kelas = 'menunggu';
    }

    // Warna kotak status mengikuti kondisi booking
    $warnaStatus = [
        'selesai'  => 't-ok',
        'ditolak'  => 't-bad',
        'proses'   => 't-cyan',
        'menunggu' => 't-warn',
    ][$kelas];

    // Data booking (kalau kosong tampilkan "-")
    $pemesan = $booking->nama_pelanggan ?? $booking->user?->name ?? '-';
    $servis  = $booking->service?->nama_servis ?? $booking->jenis_servis ?? '-';
    $mekanik = $booking->mechanic?->nama_mekanik ?? 'Ditentukan admin';

    // Metode pembayaran (tulisan tunai diseragamkan)
    $metode = $booking->metode_pembayaran ?: '-';
    if (in_array(strtolower($metode), ['tunai', 'tunai / bayar di kasir', 'tunai (bayar di kasir)'])) {
        $metode = 'Tunai (bayar di kasir)';
    }

    // Biaya
    $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');

    $hargaBarang = (float) ($booking->harga_barang ?? 0);
    $biayaJasa   = (float) ($booking->biaya_jasa ?? 0);
    $total       = (float) ($booking->harga ?? 0);

    // Status pembayaran (pesanan yang ditolak tidak punya tagihan)
    $lunas = $booking->isLunas();

    $labelBayar = in_array($status, ['ditolak', 'dibatalkan', 'batal'])
        ? null
        : ($lunas ? 'Lunas' : 'Belum Lunas');

    $dibayarPada = $booking->paid_at
        ? $booking->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
        : null;
@endphp

<div class="pg">

    {{-- Baris atas --}}
    <div class="pg-top">
        <a href="{{ route('booking.index') }}" class="pg-btn pg-btn-line">
            <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali ke Riwayat
        </a>
        <p>Rincian lengkap booking servis kamu, mulai dari jadwal, layanan, hingga status pembayaran.</p>
    </div>

    {{-- Pesan dari server --}}
    @if (session('success'))
        <div class="pg-alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="pg-alert error">{{ session('error') }}</div>
    @endif

    {{-- Alasan penolakan --}}
    @if ($status === 'ditolak')
        <div class="pg-notice merah">
            <strong>Booking tidak dapat diproses</strong>
            <p>{{ $booking->alasan_penolakan ?: 'Admin tidak mencantumkan alasan penolakan.' }}</p>
        </div>
    @endif

    {{-- Pengingat bayar: servis sudah selesai tapi belum lunas --}}
    @if ($status === 'selesai' && ! $lunas)
        <div class="pg-notice kuning">
            <strong>Menunggu pembayaran</strong>
            <p>Servis motor kamu sudah selesai. Silakan lakukan pembayaran sebesar {{ $rp($total) }} langsung di Bengkel Royal Motor.</p>
        </div>
    @endif

    {{-- Ringkasan: total biaya, status, tanggal, jam, pembayaran --}}
    <section class="pg-sum">

        <div class="pg-main">
            <small>Total Biaya</small>
            <strong>{{ $rp($total) }}</strong>
        </div>

        <div class="pg-sgrid" style="--n: {{ $labelBayar ? 4 : 3 }}">

            <div class="pg-cell {{ $warnaStatus }}">
                <div class="pg-ico">
                    <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="m9 12 2 2 4-4"/></svg>
                </div>
                <div class="pg-txt">
                    <small>Status</small>
                    <strong>{{ ucfirst($status) }}</strong>
                </div>
            </div>

            <div class="pg-cell t-info">
                <div class="pg-ico">
                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div class="pg-txt">
                    <small>Tanggal</small>
                    <strong>{{ $tanggal }}</strong>
                </div>
            </div>

            <div class="pg-cell t-info">
                <div class="pg-ico">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="pg-txt">
                    <small>Jam</small>
                    <strong>{{ $jam !== '-' ? $jam . ' WIB' : '-' }}</strong>
                </div>
            </div>

            @if ($labelBayar)
                <div class="pg-cell {{ $lunas ? 't-ok' : 't-warn' }}">
                    <div class="pg-ico">
                        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    </div>
                    <div class="pg-txt">
                        <small>Pembayaran</small>
                        <strong>{{ $labelBayar }}</strong>
                    </div>
                </div>
            @endif

        </div>
    </section>

    <div class="pg-grid">

        {{-- Pemesan, kendaraan, dan keluhan --}}
        <section class="pg-card">
            <div class="pg-card-head">
                <h3 class="pg-card-title">Pemesan &amp; Kendaraan</h3>
                <p class="pg-card-sub">Data pemesan dan motor yang akan diservis.</p>
            </div>

            <dl class="pg-rows">
                <div class="pg-row">
                    <dt class="pg-label">Pemesan</dt>
                    <dd class="pg-value">{{ $pemesan }}</dd>
                </div>
                <div class="pg-row">
                    <dt class="pg-label">No. HP</dt>
                    <dd class="pg-value">{{ $booking->no_hp ?: '-' }}</dd>
                </div>
                <div class="pg-row">
                    <dt class="pg-label">Motor</dt>
                    <dd class="pg-value">{{ $booking->nama_motor ?: '-' }}</dd>
                </div>
                <div class="pg-row stack">
                    <dt class="pg-label">Keluhan / Catatan Servis</dt>
                    <dd class="pg-value">
                        <p class="pg-note">{{ $booking->keluhan ?: 'Tidak ada keluhan yang dicantumkan.' }}</p>
                    </dd>
                </div>
            </dl>
        </section>

        {{-- Layanan dan rincian biaya --}}
        <section class="pg-card">
            <div class="pg-card-head">
                <h3 class="pg-card-title">Layanan &amp; Biaya</h3>
                <p class="pg-card-sub">Layanan yang dipilih beserta rincian biayanya.</p>
            </div>

            <dl class="pg-rows">
                <div class="pg-row">
                    <dt class="pg-label">Layanan</dt>
                    <dd class="pg-value">{{ $servis }}</dd>
                </div>
                <div class="pg-row">
                    <dt class="pg-label">Mekanik</dt>
                    <dd class="pg-value {{ $mekanik === 'Ditentukan admin' ? 'abu' : '' }}">{{ $mekanik }}</dd>
                </div>
                <div class="pg-row">
                    <dt class="pg-label">Harga Barang</dt>
                    <dd class="pg-value">{{ $rp($hargaBarang) }}</dd>
                </div>
                <div class="pg-row">
                    <dt class="pg-label">Biaya Jasa</dt>
                    <dd class="pg-value">{{ $rp($biayaJasa) }}</dd>
                </div>
                <div class="pg-row total">
                    <dt class="pg-label">Total</dt>
                    <dd class="pg-value">{{ $rp($total) }}</dd>
                </div>

                {{-- Metode dan waktu pembayaran --}}
                @if ($labelBayar)
                    <div class="pg-row">
                        <dt class="pg-label">Metode</dt>
                        <dd class="pg-value">{{ $metode }}</dd>
                    </div>
                @endif

                @if ($lunas && $dibayarPada)
                    <div class="pg-row">
                        <dt class="pg-label">Dibayar</dt>
                        <dd class="pg-value">{{ $dibayarPada }}</dd>
                    </div>
                @endif
            </dl>
        </section>

    </div>

</div>
@endsection