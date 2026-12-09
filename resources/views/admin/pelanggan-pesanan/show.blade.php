@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')

@push('styles')
<style>
.detail-page { --brand: #e07f2e; --brand-dark: #9c5019; --soft: #fef5ec; --border: #f7d8bb; --line: #ebe3da; color: #1e293b; }

/* Baris atas: tombol kembali + judul */
.detail-page .atas { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
.detail-page .btn-kembali { display: inline-flex; align-items: center; gap: 8px; height: 38px; padding: 0 16px; color: var(--brand-dark); background: #fff; border: 1px solid var(--border); border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; transition: background .15s, color .15s; }
.detail-page .btn-kembali svg { width: 16px; height: 16px; }
.detail-page .btn-kembali:hover { color: #fff; background: var(--brand); border-color: var(--brand); }
.detail-page .judul { font-size: 16px; font-weight: 800; }
.detail-page .judul span { color: var(--brand); }

/* Kartu */
.detail-page .card { background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.detail-page .card-title { margin-bottom: 6px; padding-bottom: 10px; color: #7b879b; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; border-bottom: 1px solid #f0e8de; }

/* Profil pemesan */
.detail-page .profil { display: flex; align-items: center; gap: 16px; padding: 20px; background: linear-gradient(90deg, var(--soft), #fff 60%); border-radius: 12px 12px 0 0; }
.detail-page .avatar { width: 64px; height: 64px; flex-shrink: 0; padding: 0; overflow: hidden; border: 3px solid #fff; border-radius: 50%; box-shadow: 0 0 0 1px var(--border); background: #fff; color: var(--brand); font-size: 24px; font-weight: 800; cursor: zoom-in; }
.detail-page .avatar img { width: 100%; height: 100%; object-fit: cover; }
.detail-page div.avatar { display: grid; place-items: center; cursor: default; }
.detail-page .nama { font-size: 19px; font-weight: 800; }
.detail-page .hp { margin-top: 2px; color: #64748b; font-size: 13px; }
.detail-page .profil .status { margin-left: auto; }

/* Info jadwal dan layanan */
.detail-page .info { display: grid; grid-template-columns: repeat(3, 1fr); border-top: 1px solid #f0e8de; }
.detail-page .info div { padding: 14px 20px; border-right: 1px solid #f0e8de; border-bottom: 1px solid #f0e8de; }
.detail-page .info div:nth-child(3n) { border-right: 0; }
.detail-page .info div:nth-last-child(-n+3) { border-bottom: 0; }
.detail-page small { display: block; margin-bottom: 4px; color: #7b879b; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
.detail-page .info strong { font-size: 14px; }

/* Biaya dan keluhan (sama tinggi) */
.detail-page .bawah { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 12px; }
.detail-page .bawah .card { padding: 16px 18px; }
.detail-page .baris { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f5efe8; font-size: 13px; }
.detail-page .baris span { color: #64748b; }
.detail-page .total { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; padding: 13px 15px; background: var(--soft); border: 1px solid var(--border); border-radius: 10px; color: #8a4516; font-size: 13px; font-weight: 700; }
.detail-page .total strong { color: var(--brand-dark); font-size: 20px; }
.detail-page .keluhan { margin-top: 10px; padding: 12px 14px; background: #fdfaf7; border-left: 3px solid var(--brand); border-radius: 0 8px 8px 0; color: #475569; font-size: 13px; line-height: 1.8; white-space: pre-line; }
.detail-page .alasan { margin-top: 12px; padding: 12px 14px; background: #fdeeee; border: 1px solid #f6cccc; border-radius: 10px; color: #8f2a29; font-size: 13px; }
.detail-page .alasan small { color: #8f2a29; }

/* Status */
.detail-page .status { padding: 5px 14px; border: 1px solid; border-radius: 99px; font-size: 12px; font-weight: 700; }
.detail-page .status.waiting  { color: #8a5a12; background: #fdf3e0; border-color: #f3dcae; }
.detail-page .status.process  { color: #1f4f8a; background: #eaf3fd; border-color: #c6dcf5; }
.detail-page .status.done     { color: #14653a; background: #eaf8ef; border-color: #c5ebd2; }
.detail-page .status.rejected { color: #8f2a29; background: #fdeeee; border-color: #f6cccc; }

/* Foto diperbesar */
.foto-modal { display: none; position: fixed; inset: 0; z-index: 2000; align-items: center; justify-content: center; background: rgba(15,23,42,.72); cursor: zoom-out; }
.foto-modal.show { display: flex; }
.foto-modal img { max-width: min(90vw, 460px); max-height: 80vh; border-radius: 14px; }
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $nama = $booking->nama_pelanggan ?? $booking->user?->name ?? 'Pelanggan';
    $foto = $booking->user?->profile_photo_url;
    $jam  = $booking->jam_booking ? substr(str_replace(',', ':', $booking->jam_booking), 0, 5) . ' WIB' : '-';
    $tgl  = $booking->tanggal_booking ? \Carbon\Carbon::parse($booking->tanggal_booking)->format('d M Y') : '-';

    // Warna status: waiting, process, done, rejected
    $warna = match (strtolower(trim($booking->status ?? ''))) {
        'selesai' => 'done',
        'ditolak', 'dibatalkan', 'batal' => 'rejected',
        'disetujui', 'diterima', 'proses', 'diproses', 'dikerjakan' => 'process',
        default => 'waiting',
    };
@endphp

<div class="detail-page">

    {{-- Tombol kembali dan judul --}}
    <div class="atas">
        <a href="{{ route('admin.pelanggan-pesanan') }}" class="btn-kembali">
            <svg viewBox="0 0 16 16" fill="currentColor"><path d="M15 8a.5.5 0 0 1-.5.5H2.7l4.15 4.15a.5.5 0 0 1-.7.7l-5-5a.5.5 0 0 1 0-.7l5-5a.5.5 0 1 1 .7.7L2.7 7.5h11.8A.5.5 0 0 1 15 8Z"/></svg>
            Kembali ke Daftar Pesanan
        </a>
        <div class="judul">Detail Pesanan <span>#{{ $booking->id }}</span></div>
    </div>

    {{-- Profil pemesan dan info servis --}}
    <section class="card">
        <div class="profil">
            @if($foto)
                <button type="button" class="avatar" title="Lihat foto"
                        onclick="document.getElementById('fotoModal').classList.add('show')">
                    <img src="{{ $foto }}" alt="Foto {{ $nama }}">
                </button>
            @else
                <div class="avatar">{{ strtoupper(substr($nama, 0, 1)) }}</div>
            @endif

            <div>
                <div class="nama">{{ $nama }}</div>
                <div class="hp">{{ $booking->no_hp ?: '-' }}</div>
            </div>

            <span class="status {{ $warna }}">{{ ucfirst($booking->status ?? 'Menunggu') }}</span>
        </div>

        <div class="info">
            <div><small>Tanggal</small><strong>{{ $tgl }}</strong></div>
            <div><small>Jam</small><strong>{{ $jam }}</strong></div>
            <div><small>Layanan</small><strong>{{ $booking->service?->nama_servis ?? $booking->jenis_servis ?? '-' }}</strong></div>
            <div><small>Kendaraan</small><strong>{{ $booking->nama_motor ?: '-' }}</strong></div>
            <div><small>Mekanik</small><strong>{{ $booking->mechanic?->nama_mekanik ?? 'Belum dipilih' }}</strong></div>
            <div><small>Pembayaran</small><strong>{{ $booking->metode_pembayaran ?: '-' }}</strong></div>
        </div>
    </section>

    <div class="bawah">
        {{-- Rincian biaya --}}
        <section class="card">
            <div class="card-title">Rincian Biaya</div>
            <div class="baris"><span>Harga Barang / Sparepart</span><strong>{{ $rp($booking->harga_barang) }}</strong></div>
            <div class="baris"><span>Biaya Jasa Servis</span><strong>{{ $rp($booking->biaya_jasa) }}</strong></div>
            <div class="total"><span>Total Biaya</span><strong>{{ $rp($booking->harga) }}</strong></div>
        </section>

        {{-- Keluhan dan alasan penolakan --}}
        <section class="card">
            <div class="card-title">Keluhan Pelanggan</div>
            <div class="keluhan">{{ $booking->keluhan ?: '-' }}</div>

            @if($booking->alasan_penolakan)
                <div class="alasan">
                    <small>Alasan Penolakan</small>
                    {{ $booking->alasan_penolakan }}
                </div>
            @endif
        </section>
    </div>
</div>

{{-- Foto profil diperbesar, klik di mana saja untuk menutup --}}
@if($foto)
    <div id="fotoModal" class="foto-modal" onclick="this.classList.remove('show')">
        <img src="{{ $foto }}" alt="Foto {{ $nama }}">
    </div>
@endif
@endsection