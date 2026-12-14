@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')

@push('styles')
<style>
.detail-page,
.detail-page *,
.profil-modal,
.profil-modal * {
    box-sizing: border-box;
}

.detail-page {
    --brand: #e07f2e;
    --brand-dark: #9c5019;
    --soft: #fff6ed;
    --line: #eee5dc;
    width: 100%;
    max-width: 780px;
    margin: 0 auto;
    color: #263244;
}

/* Bagian atas */
.detail-page .atas {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 13px;
}

.detail-page .btn-kembali {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 34px;
    padding: 0 13px;
    color: #87501f;
    background: #fff;
    border: 1px solid #f0d7c0;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}

.detail-page .btn-kembali:hover {
    color: #fff;
    background: var(--brand);
    border-color: var(--brand);
}

.detail-page .judul {
    font-size: 15px;
    font-weight: 800;
}

.detail-page .judul span {
    color: var(--brand);
}

/* Kartu utama */
.detail-page .card {
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 13px;
    box-shadow: 0 5px 20px rgba(80, 50, 20, .045);
}

/* Profil pelanggan */
.detail-page .profil {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 17px;
    background: linear-gradient(100deg, #fff6ed, #fff);
    border-bottom: 1px solid var(--line);
}

.detail-page .avatar {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 45px;
    height: 45px;
    padding: 0;
    overflow: hidden;
    color: var(--brand);
    background: #fff;
    border: 2px solid #fff;
    border-radius: 50%;
    box-shadow: 0 0 0 1px #f0d7c0;
    font-size: 18px;
    font-weight: 800;
    cursor: pointer;
}

.detail-page .avatar:hover {
    box-shadow: 0 0 0 2px var(--brand);
}

.detail-page .avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.detail-page .nama {
    font-size: 15px;
    font-weight: 800;
}

.detail-page .hp {
    margin-top: 2px;
    color: #7b8797;
    font-size: 11.5px;
}

.detail-page .status {
    margin-left: auto;
    padding: 5px 12px;
    border: 1px solid;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.detail-page .status.waiting {
    color: #8a5a12;
    background: #fff6df;
    border-color: #f0dfb5;
}

.detail-page .status.process {
    color: #24558a;
    background: #edf5ff;
    border-color: #cbdff5;
}

.detail-page .status.done {
    color: #17653c;
    background: #eaf8ef;
    border-color: #c5ebd2;
}

.detail-page .status.rejected {
    color: #922f2c;
    background: #fff0ef;
    border-color: #f3d0ce;
}

/* Alasan pembatalan / penolakan */
.detail-page .alasan-box {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin: 13px 16px 3px;
    padding: 12px 14px;
    background: #fff8e9;
    border: 1px solid #f1dfb9;
    border-left: 3px solid #d99b36;
    border-radius: 9px;
}

.detail-page .alasan-icon {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 29px;
    height: 29px;
    color: #94651c;
    background: #f9edcf;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 800;
}

.detail-page .alasan-label {
    margin-bottom: 4px;
    color: #94651c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .65px;
    text-transform: uppercase;
}

.detail-page .alasan-text {
    color: #70572d;
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

/* Detail pesanan */
.detail-page table {
    width: 100%;
    border-collapse: collapse;
}

.detail-page th,
.detail-page td {
    padding: 10px 17px;
    border-bottom: 1px solid #f0e9e1;
    font-size: 12.5px;
    text-align: left;
    vertical-align: middle;
}

.detail-page tr:last-child th,
.detail-page tr:last-child td {
    border-bottom: 0;
}

.detail-page th {
    width: 180px;
    color: #8490a0;
    background: #fdfaf7;
    border-right: 1px solid #f0e9e1;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: .45px;
}

.detail-page td {
    color: #334155;
    font-weight: 600;
}

/* Keluhan dibuat lebih menonjol */
.detail-page .keluhan-cell {
    padding: 11px 14px;
}

.detail-page .keluhan-box {
    padding: 10px 12px;
    color: #475569;
    background: #f8fafc;
    border: 1px solid #e8edf2;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 500;
    line-height: 1.65;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.detail-page .total th,
.detail-page .total td {
    color: var(--brand-dark);
    background: var(--soft);
}

.detail-page .total td {
    font-size: 16px;
    font-weight: 800;
}

/* Modal profil */
.profil-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(15, 23, 42, .55);
}

.profil-modal.show {
    display: flex;
}

.profil-box {
    position: relative;
    width: 100%;
    max-width: 390px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 14px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .22);
}

.profil-x {
    position: absolute;
    top: 11px;
    right: 11px;
    z-index: 2;
    width: 30px;
    height: 30px;
    color: #64748b;
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 50%;
    cursor: pointer;
}

.profil-x:hover {
    color: #c0392b;
    background: #fff0ef;
}

.profil-top {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 24px 18px 17px;
    text-align: center;
    background: linear-gradient(180deg, #fff5eb, #fff);
    border-bottom: 1px solid var(--line);
}

.profil-foto {
    display: grid;
    place-items: center;
    width: 82px;
    height: 82px;
    overflow: hidden;
    color: var(--brand);
    background: #fff;
    border: 3px solid #fff;
    border-radius: 50%;
    box-shadow: 0 0 0 1px #f0d7c0;
    font-size: 30px;
    font-weight: 800;
}

.profil-foto img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profil-nama {
    margin-top: 10px;
    font-size: 16px;
    font-weight: 800;
}

.profil-keterangan {
    margin-top: 4px;
    color: #8a94a3;
    font-size: 11px;
}

.profil-box table {
    width: 100%;
    border-collapse: collapse;
}

.profil-box th,
.profil-box td {
    padding: 11px 17px;
    border-bottom: 1px solid #f0e9e1;
    font-size: 12px;
    text-align: left;
}

.profil-box tr:last-child th,
.profil-box tr:last-child td {
    border-bottom: 0;
}

.profil-box th {
    width: 115px;
    color: #8490a0;
    background: #fdfaf7;
    font-size: 10.5px;
    font-weight: 800;
}

.profil-box td {
    color: #334155;
    font-weight: 600;
    overflow-wrap: anywhere;
}
</style>
@endpush

@section('content')
@php
    $nama = $booking->nama_pelanggan ?? $booking->user?->name ?? 'Pelanggan';
    $foto = $booking->user?->profile_photo_url;
    $huruf = strtoupper(substr($nama, 0, 1));

    $emailPelanggan = $booking->email_pelanggan ?: ($booking->user?->email ?: '-');

    $bergabung = $booking->user?->created_at
        ? $booking->user->created_at->format('d M Y')
        : '-';

    $tgl = $booking->tanggal_booking
        ? \Carbon\Carbon::parse($booking->tanggal_booking)->format('d M Y')
        : '-';

    $jam = $booking->jam_booking
        ? substr(str_replace(',', ':', $booking->jam_booking), 0, 5) . ' WIB'
        : '-';

    $statusAsli = strtolower(trim($booking->status ?? ''));

    $warna = match ($statusAsli) {
        'selesai' => 'done',
        'ditolak', 'dibatalkan', 'batal' => 'rejected',
        'disetujui', 'diterima', 'proses', 'diproses',
        'dikerjakan', 'sedang dikerjakan' => 'process',
        default => 'waiting',
    };

    $statusTampil = match ($statusAsli) {
        'pending', 'menunggu' => 'Menunggu',
        'disetujui', 'diterima' => 'Diterima',
        'proses', 'diproses' => 'Diproses',
        'dikerjakan', 'sedang dikerjakan' => 'Sedang Dikerjakan',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
        'dibatalkan', 'batal' => 'Dibatalkan',
        default => ucfirst($booking->status ?? 'Menunggu'),
    };

    $keluhan = trim((string) ($booking->keluhan ?? ''));
    $alasanPenolakan = trim((string) ($booking->alasan_penolakan ?? ''));
    $alasanPembatalan = trim((string) ($booking->alasan_pembatalan ?? ''));

    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
@endphp

<div class="detail-page">

    <div class="atas">
        <a href="{{ route('admin.pelanggan-pesanan') }}" class="btn-kembali">
            ← Kembali ke Daftar
        </a>

        <div class="judul">
            Detail Pesanan <span>#{{ $booking->id }}</span>
        </div>
    </div>

    <section class="card">

        <div class="profil">
            <button type="button" class="avatar" id="bukaProfil"
                title="Lihat profil pelanggan">
                @if($foto)
                    <img src="{{ $foto }}" alt="Foto pelanggan">
                @else
                    {{ $huruf }}
                @endif
            </button>

            <div>
                <div class="nama">{{ $nama }}</div>
                <div class="hp">{{ $booking->no_hp ?: '-' }}</div>
            </div>

            <span class="status {{ $warna }}">{{ $statusTampil }}</span>
        </div>

        @if($statusAsli === 'dibatalkan' || $statusAsli === 'batal')
            <div class="alasan-box">
                <div class="alasan-icon">!</div>
                <div>
                    <div class="alasan-label">Alasan Pembatalan</div>
                    <div class="alasan-text">
                        {{ $alasanPembatalan !== '' ? $alasanPembatalan : 'Pelanggan belum mencantumkan alasan pembatalan.' }}
                    </div>
                </div>
            </div>
        @elseif($statusAsli === 'ditolak')
            <div class="alasan-box">
                <div class="alasan-icon">!</div>
                <div>
                    <div class="alasan-label">Alasan Penolakan</div>
                    <div class="alasan-text">
                        {{ $alasanPenolakan !== '' ? $alasanPenolakan : 'Admin belum mencantumkan alasan penolakan.' }}
                    </div>
                </div>
            </div>
        @endif

        <table>
            <tr>
                <th>Tanggal Servis</th>
                <td>{{ $tgl }}</td>
            </tr>
            <tr>
                <th>Jam Servis</th>
                <td>{{ $jam }}</td>
            </tr>
            <tr>
                <th>Layanan Servis</th>
                <td>{{ $booking->service?->nama_servis ?? $booking->jenis_servis ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kendaraan</th>
                <td>{{ $booking->nama_motor ?: '-' }}</td>
            </tr>
            <tr>
                <th>Keluhan</th>
                <td class="keluhan-cell">
                    <div class="keluhan-box">
                        {{ $keluhan !== '' ? $keluhan : 'Tidak ada keluhan yang dicantumkan.' }}
                    </div>
                </td>
            </tr>
            <tr class="total">
                <th>Total Biaya</th>
                <td>{{ $rp($booking->harga) }}</td>
            </tr>
        </table>

    </section>
</div>

{{-- Modal profil pelanggan --}}
<div id="profilModal" class="profil-modal">
    <div class="profil-box">

        <button type="button" class="profil-x" data-tutup aria-label="Tutup">
            ✕
        </button>

        <div class="profil-top">
            <div class="profil-foto">
                @if($foto)
                    <img src="{{ $foto }}" alt="Foto pelanggan">
                @else
                    {{ $huruf }}
                @endif
            </div>

            <div class="profil-nama">{{ $nama }}</div>
            <div class="profil-keterangan">Informasi akun pelanggan</div>
            <span class="status {{ $warna }}" style="margin:9px 0 0">
                Pesanan {{ $statusTampil }}
            </span>
        </div>

        <table>
            <tr>
                <th>Nama</th>
                <td>{{ $nama }}</td>
            </tr>
            <tr>
                <th>No. HP</th>
                <td>{{ $booking->no_hp ?: '-' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $emailPelanggan }}</td>
            </tr>
            <tr>
                <th>Bergabung</th>
                <td>{{ $bergabung }}</td>
            </tr>
        </table>

    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('profilModal');
    const tombol = document.getElementById('bukaProfil');

    if (!modal || !tombol) return;

    function buka() {
        modal.classList.add('show');
    }

    function tutup() {
        modal.classList.remove('show');
    }

    tombol.addEventListener('click', buka);

    modal.addEventListener('click', function (e) {
        if (e.target === modal || e.target.closest('[data-tutup]')) {
            tutup();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutup();
    });
})();
</script>
@endsection