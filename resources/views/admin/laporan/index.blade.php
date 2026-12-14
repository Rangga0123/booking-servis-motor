@extends('admin.layouts.app')

@section('title', 'Laporan')

@push('styles')
<style>
.lap-page, .lap-page * { box-sizing: border-box; }
.lap-page {
    --brand: #e07f2e; --brand-dark: #9c5019; --brand-soft: #fef5ec;
    --brand-border: #f7d8bb; --line: #ebe3da;
    display: flex; flex-direction: column; gap: 14px;
    width: 100%; min-width: 0; color: #1e293b;
}
.lap-page [hidden] { display: none !important; }
.lap-page .panel { background: #fff; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
.lap-page .panel-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px 14px; padding: 12px 18px; background: #fdfaf7; border-bottom: 1px solid var(--line); }
.lap-page .panel-title { font-size: 16px; font-weight: 800; }
.lap-page .panel-tag { padding: 4px 12px; color: var(--brand-dark); background: var(--brand-soft); border: 1px solid var(--brand-border); border-radius: 99px; font-size: 12px; font-weight: 700; }
.lap-page .empty-state { padding: 30px 15px; color: #7b879b; text-align: center; font-size: 13px; }

/* Ringkasan */
.lap-page .sum { display: grid; grid-template-columns: minmax(190px, .7fr) minmax(0, 2fr); overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 4px 18px rgba(120,70,20,.08); }
.lap-page .sum-main { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 0; padding: 14px 16px; color: #fff; text-align: center; background: radial-gradient(circle at 95% 0%, rgba(255,255,255,.22), transparent 45%), linear-gradient(120deg, #d4772c 0%, #e58f3f 100%); border-right: 2px solid #fff; }
.lap-page .sum-main small { display: block; color: rgba(255,255,255,.88); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.lap-page .sum-main strong { display: block; margin-top: 1px; font-size: 26px; font-weight: 800; line-height: 1.15; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.25); overflow-wrap: anywhere; }
.lap-page .sum-main em { margin-top: 2px; color: rgba(255,255,255,.9); font-size: 11px; font-style: normal; font-weight: 600; }
.lap-page .sum-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; min-width: 0; background: #fff; }
.lap-page .sum-cell { display: flex; align-items: center; justify-content: center; gap: 10px; min-width: 0; padding: 14px 12px; color: #fff; background: linear-gradient(90deg, var(--g1), var(--g2)); }
.lap-page .ico { flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.38); border-radius: 50%; }
.lap-page .ico svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
.lap-page .txt { min-width: 0; text-align: center; }
.lap-page .sum-cell small { display: block; color: rgba(255,255,255,.9); font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.lap-page .sum-cell strong { display: block; margin-top: 1px; font-size: 22px; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; text-shadow: 0 1px 3px rgba(0,0,0,.28); }
.lap-page .t-ok { --g1: #2a8a58; --g2: #40a66f; }
.lap-page .t-warn { --g1: #c98a2a; --g2: #dda245; }
.lap-page .t-bad { --g1: #c2474a; --g2: #d96563; }

/* Filter */
.lap-page .filter { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px; padding: 12px 16px; background: #fff; border: 1px solid var(--line); border-radius: 12px; }
.lap-page .filter label { display: block; margin-bottom: 4px; font-size: 12px; font-weight: 700; }
.lap-page .filter select,
.lap-page .filter input[type=date],
.lap-page .filter input[type=search] { min-height: 38px; width: 100%; padding: 6px 10px; color: #243653; background: #fff; border: 1px solid #e8dfd5; border-radius: 9px; font-family: inherit; font-size: 13px; }
.lap-page .filter select,
.lap-page .filter input[type=date] { min-width: 140px; }
.lap-page .filter select:focus,
.lap-page .filter input:focus { outline: 2px solid var(--brand); outline-offset: 0; }
.lap-page .filter-spacer { flex: 1; }
.lap-page .search-box { position: relative; width: 220px; }
.lap-page .search-box input[type=search] { padding-right: 38px; -webkit-appearance: none; appearance: none; }
.lap-page .search-box svg { position: absolute; top: 50%; right: 11px; width: 16px; height: 16px; margin-top: -8px; fill: none; stroke: var(--brand); stroke-width: 2.3; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }

/* Tombol */
.lap-page .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; padding: 7px 18px; color: #fff; background: var(--brand); border: 1px solid var(--brand); border-radius: 9px; font-family: inherit; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer; }
.lap-page .btn:hover { background: #cc6f20; }
.lap-page .btn:disabled { opacity: .65; cursor: wait; }
.lap-page .btn-light { color: var(--brand-dark); background: #fff; border-color: var(--brand-border); }
.lap-page .btn-light:hover { background: var(--brand-soft); }

/* Tab + tabel */
.lap-page .tabs { display: flex; flex-wrap: wrap; gap: 8px; padding: 14px 18px 0; }
.lap-page .tab { padding: 6px 16px; color: #536682; background: #fff; border: 1px solid #e8dfd5; border-radius: 99px; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
.lap-page .tab:hover { background: var(--brand-soft); border-color: var(--brand-border); }
.lap-page .tab.is-active { color: #fff; background: var(--brand); border-color: var(--brand); }
.lap-page .tbl-wrap { padding: 14px 18px 8px; overflow-x: auto; }
.lap-page table.tbl { width: 100%; border-collapse: collapse; border: 1px solid var(--line); }
.lap-page table.tbl th { padding: 10px 12px; color: #8a4516; background: var(--brand-soft); border: 1px solid var(--brand-border); font-size: 13px; font-weight: 700; text-align: left; white-space: nowrap; }
.lap-page table.tbl td { padding: 10px 12px; border: 1px solid #f0e8de; font-size: 13px; }
.lap-page table.tbl tbody tr:hover td { background: #fffaf4; }
.lap-page .num { text-align: right !important; white-space: nowrap; }
.lap-page .total { color: var(--brand-dark); font-weight: 800; }

/* Pagination */
.lap-page .pager { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; padding: 4px 18px 14px; color: #475569; font-size: 13px; }
.lap-page .pager-btns { display: flex; align-items: center; gap: 6px; }
.lap-page .pager-btns button { padding: 6px 14px; color: #495057; background: #fff; border: 1px solid #e0d6ca; border-radius: 8px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; }
.lap-page .pager-btns .cur { min-width: 34px; padding: 6px 12px; color: #fff; background: var(--brand); border: 1px solid var(--brand); border-radius: 8px; font-size: 13px; font-weight: 600; text-align: center; }
.lap-page .pager-btns button:hover:not(:disabled) { color: var(--brand-dark); background: var(--brand-soft); border-color: var(--brand-border); }
.lap-page .pager-btns button:disabled { color: #adb5bd; background: #f8f9fa; cursor: default; }

@media (max-width: 800px) {
    .lap-page .sum, .lap-page .sum-grid { grid-template-columns: 1fr; }
    .lap-page .sum-main { border-right: 0; border-bottom: 2px solid #fff; }
}
@media (max-width: 640px) {
    .lap-page .filter > div,
    .lap-page .filter .btn { flex: 1 1 100%; }
    .lap-page .search-box { width: 100%; flex: 1 1 100%; }
    .lap-page .filter-spacer { display: none; }
}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');

    $dariStr = $dari->format('Y-m-d');
    $sampaiStr = $sampai->format('Y-m-d');
    $hariIni = now()->format('Y-m-d');

    $presets = [
        'Hari ini'   => [$hariIni, $hariIni],
        'Bulan ini'  => [now()->startOfMonth()->format('Y-m-d'), $hariIni],
        'Bulan lalu' => [now()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'), now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')],
        'Tahun ini'  => [now()->startOfYear()->format('Y-m-d'), $hariIni],
        'Tahun lalu' => [now()->subYearNoOverflow()->startOfYear()->format('Y-m-d'), now()->subYearNoOverflow()->endOfYear()->format('Y-m-d')],
        '30 hari'    => [now()->subDays(29)->format('Y-m-d'), $hariIni],
        '7 hari'     => [now()->subDays(6)->format('Y-m-d'), $hariIni],
    ];

    $presetAktif = null;
    foreach ($presets as $nama => [$d1, $d2]) {
        if ($dariStr === $d1 && $sampaiStr === $d2) {
            $presetAktif = $nama;
            break;
        }
    }

    $urutTampil = ['Hari ini', '7 hari', '30 hari', 'Bulan ini', 'Bulan lalu', 'Tahun ini', 'Tahun lalu'];

    $labelPeriode = $dari->format('d M Y') . ' – ' . $sampai->format('d M Y');

    $selesai = $transaksi->sortByDesc('tanggal_booking')->values();

    $rekapList = [
        ['judul' => 'Layanan', 'kolom' => 'Layanan Servis', 'data' => $perLayanan],
    ];

    // Hitung total sebelum dipakai di data PDF
    $semuaPesanan = (int) $jumlahSelesai
    + (int) $jumlahBelum
    + (int) $jumlahBatal;

    $pdfData = [
        'semuaPesanan' => $semuaPesanan,
        // Isi data PDF lainnya tetap seperti semula.
    ];

    $pdfData = [
        'periode' => $labelPeriode,
        'dicetak' => now()->locale('id')->translatedFormat('j F Y'),
        'oleh' => auth()->user()->name ?? 'Admin',
        'ringkasan' => [
            ['Total Pesanan', (string) $semuaPesanan],
            ['Pesanan Selesai', (string) $jumlahSelesai],
            ['Pesanan Belum Selesai', (string) $jumlahBelum],
            ['Pesanan Ditolak / Dibatalkan', (string) $jumlahBatal],
        ],
        'rekap' => collect($rekapList)->map(fn ($r) => [
            'judul' => 'Rekap ' . $r['judul'],
            'kolom' => $r['kolom'],
            'rows' => $r['data']->map(fn ($x) => [
                $x['nama'],
                (string) $x['jumlah'],
                $rp($x['total']),
            ])->values(),
        ])->values(),
        'rincian' => $selesai->map(fn ($b, $i) => [
            $i + 1,
            $b->tanggal_booking ? \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') : '-',
            $b->nama_pelanggan ?? $b->user?->name ?? 'Pelanggan',
            $b->service?->nama_servis ?? $b->jenis_servis ?? '-',
            $rp($b->harga ?? 0),
        ]),
    ];
@endphp

@if(session('error'))
    <div style="margin-bottom:12px;padding:10px 14px;color:#842029;background:#f8d7da;border-radius:8px;">
        {{ session('error') }}
    </div>
@endif

<div class="lap-page">

    <section class="sum">
        <div class="sum-main">
            <small>Total Seluruh Pesanan</small>
            <strong>{{ $semuaPesanan }}</strong>
        </div>

        <div class="sum-grid">
            <div class="sum-cell t-ok">
                <div class="ico">
                    <svg viewBox="0 0 24 24">
                        <path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/>
                        <polyline points="22 4 12 14 9 11"/>
                    </svg>
                </div>
                <div class="txt">
                    <small>Selesai</small>
                    <strong>{{ $jumlahSelesai }}</strong>
                </div>
            </div>

            <div class="sum-cell t-warn">
                <div class="ico">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div class="txt">
                    <small>Belum Selesai</small>
                    <strong>{{ $jumlahBelum }}</strong>
                </div>
            </div>

            <div class="sum-cell t-bad">
                <div class="ico">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="15" y1="9" x2="9" y2="15"/>
                        <line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                </div>
                <div class="txt">
                    <small>Ditolak / Batal</small>
                    <strong>{{ $jumlahBatal }}</strong>
                </div>
            </div>
        </div>
    </section>

    <form method="GET" action="{{ route('admin.laporan.index') }}" class="filter">
        <div>
            <label for="cepat">Pilih cepat</label>
            <select id="cepat">
                @if(!$presetAktif)
                    <option value="" selected>Kustom</option>
                @endif

                @foreach($urutTampil as $nama)
                    <option value="{{ route('admin.laporan.index', ['dari' => $presets[$nama][0], 'sampai' => $presets[$nama][1]]) }}"
                            @selected($presetAktif === $nama)>
                        {{ $nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="dari">Dari</label>
            <input type="date" id="dari" name="dari" value="{{ $dariStr }}">
        </div>

        <div>
            <label for="sampai">Sampai</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampaiStr }}">
        </div>

        <button type="submit" class="btn">Tampilkan</button>
        <button type="button" class="btn btn-light" id="cetakLaporan">Cetak Laporan</button>

        <span class="filter-spacer"></span>

        <div class="search-box">
            <input type="search" id="cari" placeholder="Cari data..." aria-label="Cari data" autocomplete="off">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
        </div>

        <button type="button" class="btn" id="unduhPdf">Unduh PDF</button>
    </form>

    <section class="panel">
        <div class="panel-header">
            <div class="panel-title">Rincian &amp; Rekap Pesanan</div>
            <span class="panel-tag">{{ $labelPeriode }}</span>
        </div>

        <div class="tabs" role="tablist">
            <button type="button" class="tab is-active" data-pane="pane-0">
                Pesanan Selesai ({{ $selesai->count() }})
            </button>

            @foreach($rekapList as $i => $r)
                <button type="button" class="tab" data-pane="pane-{{ $i + 1 }}">
                    {{ $r['judul'] }}
                </button>
            @endforeach
        </div>

        <div class="pane" id="pane-0">
            @if($selesai->isEmpty())
                <div class="empty-state">Belum ada pesanan selesai pada periode ini.</div>
            @else
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th class="num">Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($selesai as $b)
                                <tr>
                                    <td>
                                        {{ $b->tanggal_booking ? \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') : '-' }}
                                    </td>
                                    <td>{{ $b->nama_pelanggan ?? $b->user?->name ?? 'Pelanggan' }}</td>
                                    <td>{{ $b->service?->nama_servis ?? $b->jenis_servis ?? '-' }}</td>
                                    <td class="num total">{{ $rp($b->harga ?? 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="empty-state nomatch" hidden>Data tidak ditemukan.</div>

                <div class="pager">
                    <span class="pager-info"></span>
                    <div class="pager-btns">
                        <button type="button" class="prev">Sebelumnya</button>
                        <span class="cur">1</span>
                        <button type="button" class="next">Berikutnya</button>
                    </div>
                </div>
            @endif
        </div>

        @foreach($rekapList as $i => $r)
            <div class="pane" id="pane-{{ $i + 1 }}" hidden>
                @if($r['data']->isEmpty())
                    <div class="empty-state">Belum ada data pada periode ini.</div>
                @else
                    <div class="tbl-wrap">
                        <table class="tbl">
                            <thead>
                                <tr>
                                    <th>{{ $r['kolom'] }}</th>
                                    <th class="num">Pesanan</th>
                                    <th class="num">Total Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($r['data'] as $row)
                                    <tr>
                                        <td>{{ $row['nama'] }}</td>
                                        <td class="num">{{ number_format($row['jumlah']) }}</td>
                                        <td class="num total">{{ $rp($row['total']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="empty-state nomatch" hidden>Data tidak ditemukan.</div>

                    <div class="pager">
                        <span class="pager-info"></span>
                        <div class="pager-btns">
                            <button type="button" class="prev">Sebelumnya</button>
                            <span class="cur">1</span>
                            <button type="button" class="next">Berikutnya</button>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </section>
</div>
@endsection

@push('scripts')
<script>
const LAP_DATA = @json($pdfData);

(function () {
    const PER_HALAMAN = 5;

    function loadScript(src, ok, fail) {
        const s = document.createElement('script');
        s.src = src;
        s.onload = ok;
        s.onerror = function () {
            console.error('Gagal memuat:', src);
            if (fail) fail();
        };
        document.body.appendChild(s);
    }

    function esc(s) {
        return String(s).replace(/[&<>"]/g, function (c) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;'
            }[c];
        });
    }

    const cepat = document.getElementById('cepat');

    cepat.addEventListener('change', function () {
        if (cepat.value) {
            window.location.href = cepat.value;
        }
    });

    const tabs = Array.from(document.querySelectorAll('.tab'));
    const panes = Array.from(document.querySelectorAll('.pane'));
    const cari = document.getElementById('cari');
    let paneAktif = panes[0];

    function render(pane) {
        const tbody = pane.querySelector('tbody');

        if (!tbody) return;

        const kata = cari.value.trim().toLowerCase();
        const baris = Array.from(tbody.rows);

        const cocok = baris.filter(function (tr) {
            tr.hidden = true;
            return !kata || tr.textContent.toLowerCase().indexOf(kata) > -1;
        });

        const total = cocok.length;
        const jmlHal = Math.max(1, Math.ceil(total / PER_HALAMAN));

        pane._hal = Math.min(pane._hal || 1, jmlHal);

        const awal = (pane._hal - 1) * PER_HALAMAN;

        cocok.slice(awal, awal + PER_HALAMAN).forEach(function (tr) {
            tr.hidden = false;
        });

        pane.querySelector('.nomatch').hidden = total > 0;
        pane.querySelector('.tbl-wrap').hidden = total === 0;

        pane.querySelector('.pager-info').textContent = total
            ? 'Menampilkan ' + (awal + 1) + ' sampai ' + Math.min(awal + PER_HALAMAN, total) + ' dari ' + total + ' data'
            : 'Belum ada data';

        pane.querySelector('.cur').textContent = pane._hal;
        pane.querySelector('.prev').disabled = pane._hal <= 1;
        pane.querySelector('.next').disabled = pane._hal >= jmlHal;
    }

    panes.forEach(function (pane) {
        const prev = pane.querySelector('.prev');
        const next = pane.querySelector('.next');

        if (!prev) return;

        prev.addEventListener('click', function () {
            pane._hal = (pane._hal || 1) - 1;
            render(pane);
        });

        next.addEventListener('click', function () {
            pane._hal = (pane._hal || 1) + 1;
            render(pane);
        });

        render(pane);
    });

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) {
                const aktif = t === tab;

                t.classList.toggle('is-active', aktif);
                document.getElementById(t.dataset.pane).hidden = !aktif;
            });

            paneAktif = document.getElementById(tab.dataset.pane);
            render(paneAktif);
        });
    });

    cari.addEventListener('input', function () {
        panes.forEach(function (p) {
            p._hal = 1;
        });

        render(paneAktif);
    });

    cari.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') e.preventDefault();
    });

    function tabelHtml(kepala, baris, kanan, kecil) {
        const rata = function (i) {
            return kanan.indexOf(i) > -1 ? ' class="num"' : '';
        };

        return '<table' + (kecil ? ' class="kecil"' : '') + '><thead><tr>' +
            kepala.map(function (h, i) {
                return '<th' + rata(i) + '>' + esc(h) + '</th>';
            }).join('') +
            '</tr></thead><tbody>' +
            baris.map(function (r) {
                return '<tr>' + r.map(function (c, i) {
                    return '<td' + rata(i) + '>' + esc(c) + '</td>';
                }).join('') + '</tr>';
            }).join('') +
            '</tbody></table>';
    }

    const cssCetak =
        '@@page { size: A4; margin: 16mm; }' +
        '* { box-sizing: border-box; }' +
        'body { margin: 0; color: #111; font-family: Arial, Helvetica, sans-serif; font-size: 12px; }' +
        '.kop { padding-bottom: 8px; border-bottom: 3px double #111; text-align: center; }' +
        '.kop h1 { margin: 0; font-size: 20px; }' +
        'h2 { margin: 14px 0 2px; font-size: 15px; text-align: center; }' +
        '.sub { margin: 0 0 12px; color: #444; text-align: center; }' +
        'h3 { margin: 14px 0 5px; font-size: 12px; text-transform: uppercase; letter-spacing: .4px; }' +
        'table { width: 100%; border-collapse: collapse; }' +
        'th, td { padding: 5px 8px; border: 1px solid #999; text-align: left; font-size: 12px; }' +
        'th { background: #e9edf5; }' +
        'table.kecil th, table.kecil td { padding: 3px 5px; font-size: 10px; }' +
        '.num { text-align: right; white-space: nowrap; }' +
        '.kosong { margin: 0; color: #666; font-style: italic; }' +
        '.rincian { page-break-before: always; }' +
        '.ttd { width: 200px; margin: 28px 0 0 auto; text-align: center; page-break-inside: avoid; }' +
        '.ttd p { margin: 0 0 56px; }' +
        '.garis { border-top: 1px solid #111; }';

    document.getElementById('cetakLaporan').addEventListener('click', function () {
        const D = LAP_DATA;

        let html = '<div class="kop"><h1>Bengkel Royal Motor</h1></div>' +
            '<h2>Laporan Pesanan Servis</h2>' +
            '<p class="sub">Periode ' + esc(D.periode) + ' &middot; Dicetak ' + esc(D.dicetak) + '</p>' +
            '<h3>Ringkasan Pesanan</h3>' +
            tabelHtml(['Keterangan', 'Jumlah'], D.ringkasan, [1]);

        D.rekap.forEach(function (r) {
            html += '<h3>' + esc(r.judul) + '</h3>' +
                (r.rows.length
                    ? tabelHtml([r.kolom, 'Pesanan', 'Total Biaya'], r.rows, [1, 2])
                    : '<p class="kosong">Belum ada data pada periode ini.</p>');
        });

        html += '<div class="rincian"><h3>Rincian Pesanan Selesai</h3>' +
            (D.rincian.length
                ? tabelHtml(['No', 'Tanggal', 'Pelanggan', 'Layanan', 'Total Biaya'], D.rincian, [4], true)
                : '<p class="kosong">Belum ada pesanan selesai pada periode ini.</p>') +
            '</div>' +
            '<div class="ttd"><p>Pemilik Bengkel</p><div class="garis"></div></div>';

        const w = window.open('', '_blank', 'width=900,height=1000');

        if (!w) {
            alert('Izinkan pop-up di browser untuk membuka laporan.');
            return;
        }

        w.document.write(
            '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">' +
            '<title>Laporan Bengkel Royal Motor</title><style>' +
            cssCetak +
            '</style></head><body>' +
            html +
            '</body></html>'
        );

        w.document.close();
        w.focus();

        setTimeout(function () {
            w.print();
        }, 300);
    });

    function bangunPdf() {
        const D = LAP_DATA;

        const garis = {
            hLineColor: function () { return '#C9D3E6'; },
            vLineColor: function () { return '#C9D3E6'; },
            hLineWidth: function () { return 0.5; },
            vLineWidth: function () { return 0.5; },
            paddingTop: function () { return 4; },
            paddingBottom: function () { return 4; }
        };

        function tabel(kepala, baris, lebar, kanan, ukuran) {
            ukuran = ukuran || 9;

            const rata = function (i) {
                return kanan.indexOf(i) > -1 ? 'right' : 'left';
            };

            return {
                table: {
                    headerRows: 1,
                    widths: lebar,
                    body: [
                        kepala.map(function (h, i) {
                            return {
                                text: h,
                                bold: true,
                                color: '#20345C',
                                fillColor: '#E8EDF8',
                                fontSize: ukuran,
                                alignment: rata(i)
                            };
                        })
                    ].concat(
                        baris.map(function (row) {
                            return row.map(function (c, i) {
                                return {
                                    text: String(c),
                                    fontSize: ukuran,
                                    alignment: rata(i)
                                };
                            });
                        })
                    )
                },
                layout: garis
            };
        }

        function judul(teks) {
            return {
                text: teks.toUpperCase(),
                bold: true,
                fontSize: 10,
                color: '#20345C',
                margin: [0, 12, 0, 5]
            };
        }

        const isi = [
            {
                text: 'Bengkel Royal Motor',
                alignment: 'center',
                bold: true,
                fontSize: 18
            },
            {
                text: 'Laporan Pesanan Servis',
                alignment: 'center',
                bold: true,
                fontSize: 13,
                margin: [0, 4, 0, 2]
            },
            {
                text: 'Periode ' + D.periode + ' | Dicetak ' + D.dicetak,
                alignment: 'center',
                fontSize: 9,
                color: '#555555',
                margin: [0, 0, 0, 4]
            },
            judul('Ringkasan Pesanan'),
            tabel(['Keterangan', 'Jumlah'], D.ringkasan, ['*', 'auto'], [1])
        ];

        D.rekap.forEach(function (r) {
            isi.push(judul(r.judul));

            isi.push(
                r.rows.length
                    ? tabel(
                        [r.kolom, 'Pesanan', 'Total Biaya'],
                        r.rows,
                        ['*', 60, 100],
                        [1, 2]
                    )
                    : {
                        text: 'Belum ada data pada periode ini.',
                        italics: true,
                        fontSize: 9,
                        color: '#777777'
                    }
            );
        });

        const jr = judul('Rincian Pesanan Selesai');
        jr.pageBreak = 'before';
        jr.margin = [0, 0, 0, 5];

        isi.push(jr);

        isi.push(
            D.rincian.length
                ? tabel(
                    ['No', 'Tanggal', 'Pelanggan', 'Layanan', 'Total Biaya'],
                    D.rincian,
                    [25, 65, 90, '*', 75],
                    [4],
                    8
                )
                : {
                    text: 'Belum ada pesanan selesai pada periode ini.',
                    italics: true,
                    fontSize: 9,
                    color: '#777777'
                }
        );

        isi.push({
            columns: [
                { width: '*', text: '' },
                {
                    width: 170,
                    stack: [
                        {
                            text: 'Pemilik Bengkel',
                            alignment: 'center',
                            fontSize: 10
                        },
                        {
                            canvas: [{
                                type: 'line',
                                x1: 0,
                                y1: 0,
                                x2: 170,
                                y2: 0,
                                lineWidth: 0.8
                            }],
                            margin: [0, 60, 0, 0]
                        }
                    ]
                }
            ],
            margin: [0, 30, 0, 0],
            unbreakable: true
        });

        return {
            pageSize: 'A4',
            pageMargins: [40, 40, 40, 50],
            content: isi,
            footer: function (page, pages) {
                return {
                    columns: [
                        {
                            text: 'Dicetak oleh ' + D.oleh,
                            fontSize: 8,
                            color: '#777777',
                            margin: [40, 0, 0, 0]
                        },
                        {
                            text: 'Halaman ' + page + ' dari ' + pages,
                            alignment: 'right',
                            fontSize: 8,
                            color: '#777777',
                            margin: [0, 0, 40, 0]
                        }
                    ]
                };
            }
        };
    }

    function siapkanPdf(ok, fail) {
        if (window.pdfMake && window.pdfMake.vfs) {
            return ok();
        }

        loadScript(
            'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js',
            function () {
                loadScript(
                    'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js',
                    ok,
                    fail
                );
            },
            fail
        );
    }

    document.getElementById('unduhPdf').addEventListener('click', function () {
        const tombol = this;
        const awal = tombol.textContent;

        function selesai() {
            tombol.disabled = false;
            tombol.textContent = awal;
        }

        tombol.disabled = true;
        tombol.textContent = 'Menyiapkan...';

        siapkanPdf(function () {
            window.pdfMake.createPdf(bangunPdf()).download(
                'Laporan Bengkel Royal Motor (' + LAP_DATA.periode + ').pdf'
            );

            selesai();
        }, function () {
            selesai();
            alert('PDF gagal disiapkan. Periksa koneksi internet lalu coba lagi.');
        });
    });
})();
</script>
@endpush