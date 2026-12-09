@extends('admin.layouts.app')

@section('title', 'Detail Pembayaran')

@push('styles')
<style>
.show-page, .show-page * { box-sizing: border-box; }
.show-page {
    --brand: #e07f2e; --soft: #fef5ec; --border: #f7d8bb; --line: #ebe3da; --brand-dark: #9c5019;
    display: flex; flex-direction: column; gap: 14px;
    width: 100%; min-width: 0; color: #1e293b;
}

/* Header */
.show-page .head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px 16px; }
.show-page .head-left { display: flex; align-items: center; gap: 12px; }
.show-page .btn-kembali { display: inline-flex; align-items: center; min-height: 38px; padding: 0 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; }
.show-page .btn-kembali:hover { background: var(--soft); border-color: var(--border); }
.show-page .head h1 { margin: 0; font-size: 18px; font-weight: 800; }
.show-page .head small { display: block; color: #7b879b; font-size: 12px; font-weight: 400; }

/* Status */
.show-page .status { display: inline-block; padding: 5px 12px; border: 1px solid; border-radius: 99px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.show-page .status.waiting { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.show-page .status.process { color: #5b6574; background: #f1f3f6; border-color: #dde1e8; }
.show-page .status.done    { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }

/* Kartu */
.show-page .grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 14px; align-items: start; }
.show-page .col { display: flex; flex-direction: column; gap: 14px; min-width: 0; }
.show-page .card { overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.show-page .card-title { padding: 12px 18px; background: #fdfaf7; border-bottom: 1px solid var(--line); font-size: 14px; font-weight: 800; }
.show-page .card-body { padding: 6px 18px 14px; }

/* Pelanggan */
.show-page .person { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border-bottom: 1px solid #f0e8de; }
.show-page .avatar { flex: 0 0 56px; width: 56px; height: 56px; overflow: hidden; display: grid; place-items: center; color: var(--brand-dark); background: var(--soft); border: 2px solid #fff; border-radius: 50%; box-shadow: 0 0 0 1px var(--border); font-size: 20px; font-weight: 800; }
.show-page .avatar img { width: 100%; height: 100%; object-fit: cover; }
.show-page .person-name { font-size: 16px; font-weight: 800; }
.show-page .person-contact { margin-top: 2px; color: #64748b; font-size: 12.5px; line-height: 1.6; overflow-wrap: anywhere; }

/* Baris informasi */
.show-page .row { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 11px 0; border-bottom: 1px solid #f5efe8; font-size: 13px; }
.show-page .row:last-child { border-bottom: 0; }
.show-page .row span { flex-shrink: 0; color: #7b879b; }
.show-page .row strong { font-weight: 600; text-align: right; overflow-wrap: anywhere; }

/* Total */
.show-page .total { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 10px; padding: 12px 14px; background: var(--soft); border: 1px solid var(--border); border-radius: 10px; }
.show-page .total span { color: #8a4516; font-size: 13px; font-weight: 700; }
.show-page .total strong { color: var(--brand-dark); font-size: 20px; font-weight: 800; }

.show-page .note { padding: 14px 18px; font-size: 13px; line-height: 1.7; color: #475569; }
.show-page .note.ok { color: #14653a; }

@media (max-width: 800px) {
    .show-page .grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $selesai = strtolower(trim($booking->status ?? '')) === 'selesai';
    $lunas = $booking->isLunas();

    $statusLabel = $lunas ? 'Lunas' : ($selesai ? 'Menunggu Pembayaran' : 'Belum Dapat Ditagihkan');
    $statusKelas = $lunas ? 'done' : ($selesai ? 'waiting' : 'process');

    $nama = $booking->nama_pelanggan ?? $booking->user?->name ?? 'Pelanggan';
    $foto = $booking->user?->profile_photo_url ?? '';
    $servis = $booking->service?->nama_servis ?? $booking->jenis_servis ?? '-';

    $tgl = $booking->tanggal_booking ? \Carbon\Carbon::parse($booking->tanggal_booking) : null;
    $jam = $booking->jam_booking ? substr(str_replace(',', ':', trim($booking->jam_booking)), 0, 5) : '';

    $metode = $booking->metode_pembayaran ?: '-';
    if (in_array(strtolower($metode), ['tunai', 'tunai / bayar di kasir', 'tunai (bayar di kasir)'])) {
        $metode = 'Tunai (bayar di kasir)';
    }

    $paidAt = $booking->paid_at
        ? $booking->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
        : null;

    $urlKembali = \Illuminate\Support\Facades\Route::has('admin.pembayaran.index')
        ? route('admin.pembayaran.index')
        : url()->previous();
@endphp

<div class="show-page">

    {{-- Header --}}
    <div class="head">
        <div class="head-left">
            <a href="{{ $urlKembali }}" class="btn-kembali">&larr; Kembali</a>
            <h1>
                Detail Pembayaran
                <small>Pesanan #{{ $booking->id }}</small>
            </h1>
        </div>

        <span class="status {{ $statusKelas }}">{{ $statusLabel }}</span>
    </div>

    <div class="grid">

        {{-- Kiri: pelanggan dan pesanan --}}
        <div class="col">
            <section class="card">
                <div class="person">
                    <div class="avatar">
                        @if($foto)
                            <img src="{{ $foto }}" alt="Foto {{ $nama }}">
                        @else
                            {{ mb_strtoupper(mb_substr($nama, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div class="person-name">{{ $nama }}</div>
                        <div class="person-contact">
                            {{ $booking->no_hp ?: '-' }}<br>
                            {{ $booking->user?->email ?? 'Email tidak tersedia' }}
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row"><span>Layanan</span><strong>{{ $servis }}</strong></div>
                    <div class="row"><span>Motor</span><strong>{{ $booking->nama_motor ?: '-' }}</strong></div>
                    <div class="row"><span>Keluhan</span><strong>{{ $booking->keluhan ?: '-' }}</strong></div>
                    <div class="row"><span>Jadwal</span><strong>{{ $tgl ? $tgl->translatedFormat('d M Y') : '-' }}{{ $jam ? ', ' . $jam . ' WIB' : '' }}</strong></div>
                    <div class="row"><span>Mekanik</span><strong>{{ $booking->mechanic?->nama_mekanik ?? 'Belum dipilih' }}</strong></div>
                </div>
            </section>
        </div>

        {{-- Kanan: biaya dan status pembayaran --}}
        <div class="col">
            <section class="card">
                <div class="card-title">Rincian Biaya</div>
                <div class="card-body">
                    <div class="row"><span>Harga barang / sparepart</span><strong>{{ $rp($booking->harga_barang ?? 0) }}</strong></div>
                    <div class="row"><span>Biaya jasa servis</span><strong>{{ $rp($booking->biaya_jasa ?? 0) }}</strong></div>

                    <div class="total">
                        <span>Total biaya</span>
                        <strong>{{ $rp($booking->harga ?? 0) }}</strong>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-title">Pembayaran</div>
                <div class="card-body">
                    <div class="row"><span>Metode</span><strong>{{ $metode }}</strong></div>
                    <div class="row"><span>Status</span><strong>{{ $statusLabel }}</strong></div>
                    @if($lunas && $paidAt)
                        <div class="row"><span>Dibayar pada</span><strong>{{ $paidAt }}</strong></div>
                    @endif
                </div>

                @if($lunas)
                    <div class="note ok">Pembayaran sudah diterima{{ $paidAt ? ' pada ' . $paidAt : '' }} lewat {{ $metode }}.</div>
                @elseif(!$selesai)
                    <div class="note">Servis belum selesai, jadi belum masuk tagihan pembayaran.</div>
                @else
                    <div class="note">Servis sudah selesai dan menunggu pembayaran. Konfirmasi lunas dilakukan di menu Jadwal Servis, tahap Selesai / Belum Bayar.</div>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection