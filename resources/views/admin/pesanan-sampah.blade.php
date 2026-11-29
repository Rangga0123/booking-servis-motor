@extends('admin.layouts.app')

@section('title', 'Sampah Pesanan')

@push('styles')
<style>
/* ---------- Dasar halaman ---------- */
.sampah-page,
.sampah-page * { box-sizing: border-box; }
.sampah-page {
    --brand: #e07f2e; --brand-hover: #cc6f20; --brand-dark: #9c5019;
    --brand-soft: #fef5ec; --brand-border: #f7d8bb; --line: #ebe3da;
    width: 100%; color: #1e293b;
}

/* ---------- Baris atas: tombol kembali ---------- */
.sampah-page .sampah-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
.sampah-page .back-link { display: inline-flex; align-items: center; min-height: 36px; padding: 7px 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none; transition: background .15s, border-color .15s; }
.sampah-page .back-link:hover { background: var(--brand-soft); border-color: var(--brand-border); }

/* ---------- Kartu pesanan di sampah ---------- */
.sampah-page .sampah-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px; }
.sampah-page .s-card { overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.05); }
.sampah-page .s-head { padding: 14px 16px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
.sampah-page .s-name { color: #1e293b; font-size: 15px; font-weight: 800; overflow-wrap: anywhere; }
.sampah-page .s-phone { margin-top: 3px; color: #7b879b; font-size: 12px; font-weight: 600; }

.sampah-page .s-rows { padding: 4px 16px 0; }
.sampah-page .s-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 11px 0; border-bottom: 1px solid #f0e8de; }
.sampah-page .s-row:last-child { border-bottom: 0; }
.sampah-page .s-row small { flex: 0 0 auto; color: #8d99aa; font-size: 10.5px; font-weight: 700; letter-spacing: .6px; text-transform: uppercase; line-height: 1.7; }
.sampah-page .s-row strong { min-width: 0; color: #334155; font-size: 12.5px; font-weight: 700; line-height: 1.55; text-align: right; overflow-wrap: anywhere; }

/* ---------- Tombol ---------- */
.sampah-page .s-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 10px 16px 16px; }
.sampah-page .s-actions form { margin: 0; }
.sampah-page .s-btn { width: 100%; min-height: 40px; border-radius: 9px; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s, transform .15s; }
.sampah-page .s-btn-restore { color: #fff; background: var(--brand); border: 1px solid var(--brand); box-shadow: 0 5px 14px rgba(224,127,46,.28); }
.sampah-page .s-btn-restore:hover { background: var(--brand-hover); transform: translateY(-1px); }
.sampah-page .s-btn-danger { color: #b42318; background: #fff; border: 1px solid #f3c9c6; }
.sampah-page .s-btn-danger:hover { background: #fdeeee; }

.sampah-page .s-empty { padding: 56px 18px; color: #7b879b; text-align: center; font-size: 13px; background: #fff; border: 1px solid var(--line); border-radius: 12px; }
</style>
@endpush

@section('content')
@if(session('success'))
    <div class="notice notice-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="notice notice-error">{{ session('error') }}</div>
@endif

<div class="sampah-page">

    {{-- Judul halaman dan breadcrumb sudah ada di topbar --}}
    <div class="sampah-bar">

        <a href="{{ route('admin.pelanggan-pesanan') }}" class="back-link">Kembali ke Daftar Pesanan</a>
    </div>

    @if($bookings->isEmpty())
        <div class="s-empty">Tong sampah kosong.</div>
    @else
        <div class="sampah-list">
            @foreach($bookings as $b)
                @php
                    $nama   = $b->nama_pelanggan ?? $b->user?->name ?? 'Pelanggan';
                    $servis = $b->service?->nama_servis ?? $b->jenis_servis ?? '-';

                    $tgl = $b->tanggal_booking
                        ? \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y')
                        : '-';

                    $jam = $b->jam_booking
                        ? substr(str_replace(',', ':', trim($b->jam_booking)), 0, 5)
                        : '';
                @endphp

                <article class="s-card">
                    <div class="s-head">
                        <div class="s-name">{{ $nama }}</div>
                        <div class="s-phone">{{ $b->no_hp ?: '-' }}</div>
                    </div>

                    <div class="s-rows">
                        <div class="s-row">
                            <small>Layanan</small>
                            <strong>{{ $servis }}</strong>
                        </div>
                        <div class="s-row">
                            <small>Jadwal</small>
                            <strong>{{ $tgl }}@if($jam) &middot; {{ $jam }} WIB @endif</strong>
                        </div>
                        <div class="s-row">
                            <small>Status</small>
                            <strong>{{ ucfirst($b->status ?? '-') }}</strong>
                        </div>
                        <div class="s-row">
                            <small>Dihapus</small>
                            <strong>{{ $b->deleted_at?->format('d M Y, H:i') }}</strong>
                        </div>
                    </div>

                    <div class="s-actions">
                        {{-- Pulihkan: kembali ke daftar pesanan --}}
                        <form method="POST" action="{{ route('admin.pesanan.pulihkan', $b->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="s-btn s-btn-restore">Pulihkan</button>
                        </form>

                        {{-- Hapus permanen: data hilang selamanya, jadi ada konfirmasi --}}
                        <form method="POST"
                              action="{{ route('admin.pesanan.hapus-permanen', $b->id) }}"
                              onsubmit="return confirm('Hapus permanen pesanan atas nama {{ e(addslashes($nama)) }}? Data tidak bisa dipulihkan lagi.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="s-btn s-btn-danger">Hapus Permanen</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection