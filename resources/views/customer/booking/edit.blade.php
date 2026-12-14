@extends('customer.layouts.app')

@section('title', 'Edit Booking - Bengkel Royal Motor')

@php
    $serviceTerpilih = old('service_id', $booking->service_id ?? '');

    $tanggalLama = old(
        'tanggal_booking',
        $booking->tanggal_booking
            ? \Illuminate\Support\Carbon::parse($booking->tanggal_booking)->format('Y-m-d')
            : ''
    );

    $jamLama = old(
        'jam_booking',
        $booking->jam_booking
            ? substr((string) $booking->jam_booking, 0, 5)
            : ''
    );
@endphp

@push('styles')
<style>
.pg, .pg * { box-sizing: border-box; }

.pg {
    --brand: #e07f2e;
    --brand-hover: #cc6f20;
    --brand-dark: #9c5019;
    --brand-soft: #fef5ec;
    --brand-border: #f7d8bb;
    --brand-ring: rgba(224,127,46,.16);
    --line: #ebe3da;

    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 0 20px;
    color: #1e293b;
}

.pg button, .pg input, .pg select, .pg textarea {
    font-family: inherit;
}

.pg-alert {
    padding: 10px 14px;
    margin-bottom: 12px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 13px;
    line-height: 1.6;
}

.pg-alert.error {
    color: #bd263e;
    background: #fff0f2;
    border-color: #ffd1d8;
}

.pg-alert ul {
    margin: 6px 0 0;
    padding-left: 20px;
}

/* Kartu utama */
.pg-card {
    min-width: 0;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 8px 26px rgba(120,70,20,.07),
                0 1px 3px rgba(120,70,20,.05);
    overflow: hidden;
}

/* Pengantar */
.pg-intro {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px 16px;
    padding: 14px 24px;
    background: #fdfaf7;
    border-bottom: 1px solid var(--line);
}

.pg-intro p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.5;
}

.pg-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}

.pg-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    color: var(--brand-dark);
    background: var(--brand-soft);
    border: 1px solid var(--brand-border);
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}

.pg-chip svg {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
    stroke: var(--brand);
    fill: none;
    stroke-width: 2.2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* Tombol */
.pg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 7px 20px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: transform .15s ease,
                box-shadow .15s ease,
                background .15s ease;
}

.pg-btn:hover {
    text-decoration: none;
}

.pg-btn-blue {
    color: #fff;
    background: var(--brand);
    border-color: var(--brand);
    box-shadow: 0 5px 14px rgba(224,127,46,.28);
}

.pg-btn-blue:hover {
    color: #fff;
    background: var(--brand-hover);
    transform: translateY(-1px);
}

.pg-btn-gray {
    color: #536682;
    background: #fff;
    border-color: var(--line);
}

.pg-btn-gray:hover {
    color: var(--brand-hover);
    background: var(--brand-soft);
    border-color: var(--brand-border);
}

/* Form */
.pg-body {
    padding: 18px 24px 4px;
}

.pg-columns {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 32px;
}

.pg-col {
    display: flex;
    flex-direction: column;
    gap: 13px;
    min-width: 0;
}

.pg-sub {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0;
    padding-bottom: 8px;
    color: #1e293b;
    font-size: 14px;
    font-weight: 700;
    border-bottom: 1px solid var(--line);
}

.pg-sub .no {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    color: #fff;
    background: var(--brand);
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 800;
}

.pg-row2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.pg-field {
    min-width: 0;
}

.pg-field label {
    display: block;
    margin-bottom: 5px;
    color: #334155;
    font-size: 12.5px;
    font-weight: 600;
}

.pg-field label span {
    color: #dc3545;
}

.pg-input {
    display: block;
    width: 100%;
    min-height: 40px;
    padding: 8px 12px;
    color: #243653;
    background: #fdfaf7;
    border: 1px solid #e8dfd5;
    border-radius: 9px;
    font-size: 14px;
    outline: none;
    transition: border-color .15s ease,
                box-shadow .15s ease,
                background .15s ease;
}

.pg-input::placeholder {
    color: #a3adbd;
}

.pg-input:hover {
    border-color: #dccfc0;
}

.pg-input:focus {
    background: #fff;
    border-color: var(--brand);
    box-shadow: 0 0 0 4px var(--brand-ring);
}

textarea.pg-input {
    resize: vertical;
}

.pg-error {
    display: block;
    margin-top: 5px;
    color: #dc3545;
    font-size: 12px;
}

/* Rincian harga */
.pg-price {
    margin-top: 10px;
    padding: 2px 14px;
    background: var(--brand-soft);
    border: 1px solid var(--brand-border);
    border-radius: 10px;
}

.pg-price div {
    display: flex;
    justify-content: space-between;
    padding: 7px 0;
    border-bottom: 1px dashed var(--brand-border);
    color: #5b6678;
    font-size: 13px;
}

.pg-price div:last-child {
    border-bottom: 0;
    color: var(--brand-dark);
    font-size: 14.5px;
    font-weight: 800;
}

/* Bagian bawah */
.pg-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-top: 14px;
    padding: 12px 24px;
    background: #fdfaf7;
    border-top: 1px solid var(--line);
}

.pg-footer p {
    margin: 0;
    color: #7b879b;
    font-size: 12.5px;
    line-height: 1.6;
}

.pg-actions {
    display: flex;
    gap: 10px;
    flex-shrink: 0;
}

.pg-actions .pg-btn {
    min-width: 120px;
    min-height: 40px;
}

.pg-actions button:disabled {
    opacity: .65;
    cursor: not-allowed;
}

@media (max-width: 860px) {
    .pg-columns {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .pg-intro {
        padding: 14px 18px;
    }

    .pg-body {
        padding: 18px 18px 4px;
    }

    .pg-footer {
        flex-direction: column;
        align-items: stretch;
        padding: 14px 18px;
    }

    .pg-actions .pg-btn {
        flex: 1;
    }
}

@media (max-width: 520px) {
    .pg-row2 {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('content')
<div class="pg">

    {{-- Pesan kesalahan --}}
    @if ($errors->any())
        <div class="pg-alert error">
            <strong>Ada data yang perlu diperbaiki.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('booking.update', $booking->id) }}"
          method="POST"
          id="bookingForm"
          class="pg-card">

        @csrf
        @method('PUT')

        {{-- Pengantar --}}
        <div class="pg-intro">
            <p>Ubah data booking kamu selama statusnya masih menunggu.</p>

            <div class="pg-chips">
                <span class="pg-chip">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    Status menunggu
                </span>

                <span class="pg-chip">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    Dicek admin
                </span>
            </div>
        </div>

        <div class="pg-body">
            <div class="pg-columns">

                {{-- Kolom kiri: data pemesan dan motor --}}
                <div class="pg-col">

                    <h2 class="pg-sub">
                        <span class="no">1</span>
                        Data Pemesan &amp; Motor
                    </h2>

                    <div class="pg-row2">

                        <div class="pg-field">
                            <label for="nama_pelanggan">
                                Nama Pemesan <span>*</span>
                            </label>

                            <input
                                class="pg-input"
                                type="text"
                                id="nama_pelanggan"
                                name="nama_pelanggan"
                                value="{{ old('nama_pelanggan', $booking->nama_pelanggan ?? Auth::user()->name) }}"
                                maxlength="255"
                                required
                                placeholder="Nama lengkap"
                            >

                            @error('nama_pelanggan')
                                <small class="pg-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="pg-field">
                            <label for="no_hp">
                                No. HP / WhatsApp <span>*</span>
                            </label>

                            <input
                                class="pg-input"
                                type="tel"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp', $booking->no_hp ?? '') }}"
                                maxlength="20"
                                required
                                placeholder="081234567890"
                            >

                            @error('no_hp')
                                <small class="pg-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="pg-field">
                        <label for="nama_motor">
                            Merek / Tipe Motor <span>*</span>
                        </label>

                        <input
                            class="pg-input"
                            type="text"
                            id="nama_motor"
                            name="nama_motor"
                            value="{{ old('nama_motor', $booking->nama_motor ?? '') }}"
                            maxlength="255"
                            required
                            placeholder="Honda Vario 160"
                        >

                        @error('nama_motor')
                            <small class="pg-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="pg-field">
                        <label for="keluhan">
                            Keluhan / Catatan <span>*</span>
                        </label>

                        <textarea
                            class="pg-input"
                            id="keluhan"
                            name="keluhan"
                            rows="4"
                            required
                            placeholder="Contoh: mesin kasar, rem berbunyi, atau susah distarter..."
                        >{{ old('keluhan', $booking->keluhan ?? '') }}</textarea>

                        @error('keluhan')
                            <small class="pg-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- Kolom kanan: layanan dan jadwal --}}
                <div class="pg-col">

                    <h2 class="pg-sub">
                        <span class="no">2</span>
                        Layanan &amp; Jadwal
                    </h2>

                    <div class="pg-field">
                        <label for="service_id">
                            Layanan Servis <span>*</span>
                        </label>

                        <select
                            class="pg-input"
                            id="service_id"
                            name="service_id"
                            required
                        >
                            <option value="">-- Pilih layanan servis --</option>

                            @foreach (($services ?? collect()) as $service)
                                <option
                                    value="{{ $service->id }}"
                                    data-barang="{{ $service->harga_barang ?? 0 }}"
                                    data-jasa="{{ $service->biaya_jasa ?? 0 }}"
                                    @selected((string) $serviceTerpilih === (string) $service->id)
                                >
                                    {{ $service->nama_servis }}
                                </option>
                            @endforeach
                        </select>

                        @error('service_id')
                            <small class="pg-error">{{ $message }}</small>
                        @enderror

                        <div class="pg-price">
                            <div>
                                <span>Harga barang</span>
                                <span id="hargaBarang">Rp0</span>
                            </div>

                            <div>
                                <span>Biaya jasa</span>
                                <span id="biayaJasa">Rp0</span>
                            </div>

                            <div>
                                <span>Total biaya</span>
                                <span id="totalHarga">Rp0</span>
                            </div>
                        </div>
                    </div>

                    <div class="pg-row2">

                        <div class="pg-field">
                            <label for="tanggal_booking">
                                Tanggal Servis <span>*</span>
                            </label>

                            <input
                                class="pg-input"
                                type="date"
                                id="tanggal_booking"
                                name="tanggal_booking"
                                value="{{ $tanggalLama }}"
                                min="{{ date('Y-m-d') }}"
                                required
                            >

                            @error('tanggal_booking')
                                <small class="pg-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="pg-field">
                            <label for="jam_booking">
                                Jam Servis <span>*</span>
                            </label>

                            <input
                                class="pg-input"
                                type="time"
                                id="jam_booking"
                                name="jam_booking"
                                value="{{ $jamLama }}"
                                required
                            >

                            @error('jam_booking')
                                <small class="pg-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                </div>

            </div>
        </div>

        {{-- Tombol aksi --}}
        <div class="pg-footer">
            <p>Pastikan data booking sudah benar sebelum menyimpan perubahan.</p>

            <div class="pg-actions">
                <a href="{{ route('booking.index') }}" class="pg-btn pg-btn-gray">
                    Batal
                </a>

                <button
                    type="submit"
                    class="pg-btn pg-btn-blue"
                    id="btnKirim"
                >
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('bookingForm');
    const servis = document.getElementById('service_id');
    const tombol = document.getElementById('btnKirim');

    if (!form || !servis || !tombol) {
        return;
    }

    // Format angka menjadi Rupiah
    function formatRupiah(angka) {
        return 'Rp' + angka.toLocaleString('id-ID');
    }

    // Menampilkan rincian harga layanan
    function tampilkanHarga() {
        const pilihan = servis.options[servis.selectedIndex];

        const barang = Number(pilihan.dataset.barang) || 0;
        const jasa = Number(pilihan.dataset.jasa) || 0;

        document.getElementById('hargaBarang').textContent =
            formatRupiah(barang);

        document.getElementById('biayaJasa').textContent =
            formatRupiah(jasa);

        document.getElementById('totalHarga').textContent =
            formatRupiah(barang + jasa);
    }

    servis.addEventListener('change', tampilkanHarga);

    // Mencegah pengiriman form berulang kali
    form.addEventListener('submit', function () {
        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';
    });

    tampilkanHarga();
})();
</script>
@endpush