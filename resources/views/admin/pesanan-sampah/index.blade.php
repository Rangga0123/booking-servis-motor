@extends('admin.layouts.app')

@section('title', 'Sampah Pesanan')

@push('styles')
<style>
.sampah-page,
.sampah-page * { box-sizing: border-box; }

.sampah-page {
    --brand: #e07f2e;
    --brand-dark: #9c5019;
    --border: #f7d8bb;
    --line: #ebe3da;
    color: #1e293b;
}

/* Baris atas */
.sampah-page .atas {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.sampah-page .btn-kembali {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 34px;
    padding: 0 14px;
    color: var(--brand-dark);
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.sampah-page .btn-kembali svg { width: 15px; height: 15px; }

.sampah-page .btn-kembali:hover {
    color: #fff;
    background: var(--brand);
    border-color: var(--brand);
}

.sampah-page .judul { font-size: 16px; font-weight: 800; }
.sampah-page .judul span { color: var(--brand); }

/* Kartu */
.sampah-page .sampah-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 14px;
}

.sampah-page .s-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(120,70,20,.05);
}

.sampah-page .s-head {
    padding: 12px 16px;
    background: #fdfaf7;
    border-bottom: 1px solid var(--line);
}

.sampah-page .s-name { font-size: 15px; font-weight: 800; }
.sampah-page .s-phone { margin-top: 2px; color: #7b879b; font-size: 12px; }

.sampah-page .s-rows { padding: 2px 16px 0; }

.sampah-page .s-row {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    padding: 9px 0;
    border-bottom: 1px solid #f0e8de;
}

.sampah-page .s-row:last-child { border-bottom: 0; }

.sampah-page .s-row small {
    color: #8d99aa;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
}

.sampah-page .s-row strong {
    font-size: 12.5px;
    text-align: right;
    overflow-wrap: anywhere;
}

/* Tombol */
.sampah-page .s-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    padding: 10px 16px 14px;
}

.sampah-page .s-actions form { margin: 0; }

.sampah-page .s-btn {
    width: 100%;
    min-height: 38px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.sampah-page .s-btn-restore {
    color: #fff;
    background: var(--brand);
    border: 1px solid var(--brand);
}

.sampah-page .s-btn-restore:hover { background: #cc6f20; }

.sampah-page .s-btn-danger {
    color: #b42318;
    background: #fff;
    border: 1px solid #f3c9c6;
}

.sampah-page .s-btn-danger:hover { background: #fdeeee; }

.sampah-page .s-empty {
    padding: 48px 18px;
    color: #7b879b;
    text-align: center;
    font-size: 13px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
}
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

    <div class="atas">
        <a href="{{ route('admin.pelanggan-pesanan') }}" class="btn-kembali">
            <svg viewBox="0 0 16 16" fill="currentColor">
                <path d="M15 8a.5.5 0 0 1-.5.5H2.7l4.15 4.15a.5.5 0 0 1-.7.7l-5-5a.5.5 0 0 1 0-.7l5-5a.5.5 0 1 1 .7.7L2.7 7.5h11.8A.5.5 0 0 1 15 8Z"/>
            </svg>
            Kembali ke Daftar
        </a>

        <div class="judul">
            Sampah Pesanan <span>({{ $bookings->count() }})</span>
        </div>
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
                        <form method="POST" action="{{ route('admin.pesanan.pulihkan', $b->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="s-btn s-btn-restore">Pulihkan</button>
                        </form>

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