@extends('customer.layouts.app')

@section('title', 'Detail Pesanan - Bengkel Royal Motor')

@push('styles')
<style>
.pg, .pg * { box-sizing: border-box; }

.pg {
    --brand: #e07f2e;
    --brand-hover: #cc6f20;
    --brand-dark: #9c5019;
    --brand-soft: #fef5ec;
    --brand-border: #f7d8bb;
    --line: #ebe3da;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 0 28px;
    color: #1e293b;
}

.pg button, .pg input, .pg select, .pg textarea {
    font-family: inherit;
}

.pg-top {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px 14px;
    margin-bottom: 14px;
}

.pg-top p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.5;
}

.pg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 36px;
    padding: 6px 16px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: .15s ease;
}

.pg-btn:hover { text-decoration: none; }

.pg-btn svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.4;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pg-btn-line {
    color: #536682;
    background: #fff;
    border-color: #e8dfd5;
}

.pg-btn-line:hover {
    color: var(--brand-hover);
    background: var(--brand-soft);
    border-color: var(--brand-border);
}

.pg-alert {
    padding: 10px 14px;
    margin-bottom: 12px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 13px;
    line-height: 1.6;
}

.pg-alert.success {
    color: #155724;
    background: #d4edda;
    border-color: #c3e6cb;
}

.pg-alert.error {
    color: #721c24;
    background: #f8d7da;
    border-color: #f5c6cb;
}

.pg-sum {
    display: grid;
    grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr);
    margin-bottom: 14px;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(120,70,20,.08);
}

.pg-main {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 0;
    padding: 14px 18px;
    text-align: center;
    color: #fff;
    background:
        radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%),
        linear-gradient(120deg, #d4772c 0%, #e58f3f 100%);
    border-right: 2px solid #fff;
}

.pg-main small {
    display: block;
    color: rgba(255,255,255,.95);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
}

.pg-main strong {
    display: block;
    margin-top: 3px;
    color: #fff;
    font-size: 28px;
    font-weight: 800;
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
    text-shadow: 0 1px 3px rgba(0,0,0,.25);
}

.pg-sgrid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 2px;
    min-width: 0;
    background: #fff;
}

.pg-cell {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-width: 0;
    padding: 16px 10px;
    color: #fff;
    background: linear-gradient(90deg, var(--g1), var(--g2));
}

.pg-ico {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    color: #fff;
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.38);
    border-radius: 50%;
}

.pg-ico svg {
    width: 19px;
    height: 19px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2.1;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pg-txt {
    min-width: 0;
    text-align: center;
}

.pg-cell small {
    display: block;
    color: rgba(255,255,255,.95);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
}

.pg-cell strong {
    display: block;
    margin-top: 2px;
    color: #fff;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.3;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
    text-shadow: 0 1px 3px rgba(0,0,0,.28);
}

/* Warna status */
.pg-cell.t-ok {
    --g1: #218653;
    --g2: #36a36b;
}

.pg-cell.t-warn {
    --g1: #bd7c1e;
    --g2: #d99b39;
}

.pg-cell.t-cyan {
    --g1: #2587a0;
    --g2: #3da5ba;
}

.pg-cell.t-info {
    --g1: #356bb0;
    --g2: #5089ca;
}

.pg-cell.t-bad {
    --g1: #c93636;
    --g2: #e05252;
}

.pg-card {
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(120,70,20,.05);
}

.pg-card-head {
    padding: 14px 20px;
    background: #fdfaf7;
    border-bottom: 1px solid var(--line);
}

.pg-card-title {
    margin: 0;
    color: #1e293b;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.4;
}

.pg-card-sub {
    margin: 2px 0 0;
    color: #7b879b;
    font-size: 12.5px;
    line-height: 1.5;
}

/* Informasi alasan */
.pg-notice {
    display: flex;
    flex-direction: column;
    padding: 13px 16px;
    margin-bottom: 14px;
    border: 1px solid;
    border-left-width: 4px;
    border-radius: 10px;
    font-size: 13px;
    line-height: 1.6;
    box-shadow: 0 3px 12px rgba(120,70,20,.04);
}

.pg-notice strong {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: 800;
}

.pg-notice strong::before {
    content: "!";
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
    flex-shrink: 0;
    color: #fff;
    border-radius: 50%;
    font-size: 13px;
    font-weight: 800;
}

.pg-notice p {
    margin: 0;
    padding-left: 28px;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.pg-notice.merah {
    color: #842029;
    background: #fff1f0;
    border-color: #f5c2c7;
    border-left-color: #dc3545;
}

.pg-notice.merah strong::before {
    background: #dc3545;
}

.pg-notice.orange {
    color: #92500f;
    background: #fff8ed;
    border-color: #f4d6ad;
    border-left-color: #e08a2e;
}

.pg-notice.orange strong::before {
    background: #e08a2e;
}

.pg-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    align-items: start;
}

.pg-rows { margin: 0; }

.pg-row {
    display: grid;
    grid-template-columns: 120px minmax(0, 1fr);
    gap: 14px;
    align-items: baseline;
    padding: 12px 20px;
    border-bottom: 1px solid #f3ece3;
}

.pg-row:last-child { border-bottom: 0; }

.pg-label {
    margin: 0;
    color: #7b879b;
    font-size: 13px;
}

.pg-value {
    margin: 0;
    color: #1e293b;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.pg-row.total {
    background: var(--brand-soft);
    border-top: 1px solid var(--brand-border);
    border-bottom: 1px solid var(--brand-border);
}

.pg-row.total .pg-value {
    color: var(--brand-dark);
    font-size: 16px;
    font-weight: 800;
}

.pg-row.stack {
    grid-template-columns: 1fr;
    gap: 8px;
}

.pg-note {
    margin: 0;
    padding: 12px 16px;
    color: #334155;
    background: #fdfaf7;
    border: 1px solid var(--line);
    border-radius: 9px;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.8;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

@media (max-width: 900px) {
    .pg-sum { grid-template-columns: 1fr; }

    .pg-main {
        border-right: 0;
        border-bottom: 2px solid #fff;
    }
}

@media (max-width: 860px) {
    .pg-grid { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
    .pg-sgrid { grid-template-columns: 1fr 1fr; }

    .pg-cell {
        gap: 7px;
        padding: 12px 8px;
    }

    .pg-cell:last-child:nth-child(odd) {
        grid-column: 1 / -1;
    }

    .pg-ico {
        width: 30px;
        height: 30px;
    }

    .pg-ico svg {
        width: 15px;
        height: 15px;
    }

    .pg-cell strong { font-size: 15px; }
}

@media (max-width: 480px) {
    .pg-row {
        grid-template-columns: 100px minmax(0, 1fr);
        padding: 12px 16px;
    }

    .pg-main strong { font-size: 25px; }
}
</style>
@endpush

@section('content')
@php
    // Tanggal dan jam booking
    $jam = $booking->jam_booking
        ? substr((string) $booking->jam_booking, 0, 5)
        : '-';

    $tanggal = $booking->tanggal_booking
        ? \Illuminate\Support\Carbon::parse($booking->tanggal_booking)->format('d M Y')
        : '-';

    // Pengelompokan status
    $status = strtolower(trim($booking->status ?? 'menunggu'));

    if ($status === 'selesai') {
        $kelas = 'selesai';
        $labelStatus = 'Selesai';
    } elseif (in_array($status, ['ditolak', 'dibatalkan', 'batal'])) {
        $kelas = 'ditolak';

        $labelStatus = in_array($status, ['dibatalkan', 'batal'])
            ? 'Dibatalkan'
            : 'Ditolak';
    } elseif (in_array($status, ['disetujui', 'diterima'])) {
        $kelas = 'proses';
        $labelStatus = 'Disetujui';
    } elseif (in_array($status, [
        'proses',
        'diproses',
        'sedang dikerjakan',
        'dikerjakan'
    ])) {
        $kelas = 'proses';
        $labelStatus = 'Diproses';
    } else {
        $kelas = 'menunggu';
        $labelStatus = 'Menunggu';
    }

    $warnaStatus = [
        'selesai'  => 't-ok',
        'ditolak'  => 't-bad',
        'proses'   => 't-cyan',
        'menunggu' => 't-warn',
    ][$kelas] ?? 't-warn';

    // Data booking
    $pemesan = $booking->nama_pelanggan ?? $booking->user?->name ?? '-';
    $servis = $booking->service?->nama_servis ?? $booking->jenis_servis ?? '-';

    // Rincian biaya
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $hargaBarang = (float) ($booking->harga_barang ?? 0);
    $biayaJasa = (float) ($booking->biaya_jasa ?? 0);
    $total = (float) ($booking->harga ?? 0);

    // Alasan penolakan dan pembatalan
    $alasanPenolakan = trim((string) ($booking->alasan_penolakan ?? ''));
    $alasanPembatalan = trim((string) ($booking->alasan_pembatalan ?? ''));
@endphp

<div class="pg">

    <div class="pg-top">
        <a href="{{ route('booking.index') }}" class="pg-btn pg-btn-line">
            <svg viewBox="0 0 24 24">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            Kembali ke Riwayat
        </a>

        <p></p>
    </div>

    @if (session('success'))
        <div class="pg-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="pg-alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Alasan hanya ditampilkan sesuai status --}}
    @if ($status === 'ditolak')
        <div class="pg-notice merah">
            <strong>Pesanan Ditolak</strong>
            <p>{{ $alasanPenolakan !== '' ? $alasanPenolakan : 'Admin tidak mencantumkan alasan penolakan.' }}</p>
        </div>
    @elseif (in_array($status, ['dibatalkan', 'batal']))
        <div class="pg-notice orange">
            <strong>Pesanan Dibatalkan</strong>
            <p>{{ $alasanPembatalan !== '' ? $alasanPembatalan : 'Pelanggan tidak mencantumkan alasan pembatalan.' }}</p>
        </div>
    @endif

    {{-- Ringkasan booking --}}
    <section class="pg-sum">

        <div class="pg-main">
            <small>Total Biaya</small>
            <strong>{{ $rp($total) }}</strong>
        </div>

        <div class="pg-sgrid">

            <div class="pg-cell {{ $warnaStatus }}">
                <div class="pg-ico">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
                <div class="pg-txt">
                    <small>Status</small>
                    <strong>{{ $labelStatus }}</strong>
                </div>
            </div>

            <div class="pg-cell t-info">
                <div class="pg-ico">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <div class="pg-txt">
                    <small>Tanggal</small>
                    <strong>{{ $tanggal }}</strong>
                </div>
            </div>

            <div class="pg-cell t-info">
                <div class="pg-ico">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div class="pg-txt">
                    <small>Jam</small>
                    <strong>{{ $jam !== '-' ? $jam . ' WIB' : '-' }}</strong>
                </div>
            </div>

        </div>
    </section>

    <div class="pg-grid">

        {{-- Data pemesan dan kendaraan --}}
        <section class="pg-card">
            <div class="pg-card-head">
                <h3 class="pg-card-title">Pemesan &amp; Kendaraan</h3>
                <p class="pg-card-sub"></p>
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

        {{-- Layanan dan biaya --}}
        <section class="pg-card">
            <div class="pg-card-head">
                <h3 class="pg-card-title">Layanan &amp; Biaya</h3>
                <p class="pg-card-sub"></p>
            </div>

            <dl class="pg-rows">
                <div class="pg-row">
                    <dt class="pg-label">Layanan</dt>
                    <dd class="pg-value">{{ $servis }}</dd>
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
            </dl>
        </section>

    </div>
</div>
@endsection