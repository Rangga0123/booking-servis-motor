@extends('customer.layouts.app')

@section('title', 'Booking Servis - Bengkel Royal Motor')

@push('styles')
<style>
/* =====================================================
   BOOKING PELANGGAN
===================================================== */
.pg,
.pg * {
    box-sizing: border-box;
}

.pg {
    --brand: #df853d;
    --brand-hover: #ca702d;
    --brand-dark: #a85d25;
    --brand-soft: #fff6ed;
    --brand-border: #f1d7bf;
    --brand-ring: rgba(223, 133, 61, .13);

    --text: #263445;
    --muted: #8491a2;
    --line: #e9edf2;

    width: 100%;
    max-width: 1160px;
    margin: 0 auto;
    padding-bottom: 22px;
    color: var(--text);
}

.pg button,
.pg input,
.pg select,
.pg textarea {
    font-family: inherit;
}

/* =====================================================
   NOTIFIKASI
===================================================== */
.pg-alert {
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 12px;
    line-height: 1.6;
}

.pg-alert.error {
    color: #a52d39;
    background: #fff2f3;
    border-color: #f5d0d4;
}

.pg-alert ul {
    margin: 6px 0 0;
    padding-left: 19px;
}

/* =====================================================
   KARTU UTAMA
===================================================== */
.pg-card {
    overflow: hidden;
    min-width: 0;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 13px;
    box-shadow: 0 4px 18px rgba(31, 41, 55, .045);
}

/* =====================================================
   PENGANTAR
===================================================== */
.pg-intro {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 15px 23px;
    background: #fffaf5;
    border-bottom: 1px solid var(--line);
}

.pg-intro-text {
    margin: 0;
    color: #68778a;
    font-size: 12px;
    line-height: 1.6;
}

.pg-chips {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}

.pg-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    color: var(--brand-dark);
    background: var(--brand-soft);
    border: 1px solid var(--brand-border);
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.pg-chip svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: var(--brand);
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* =====================================================
   FORM
===================================================== */
.pg-body {
    padding: 22px 24px;
}

.pg-columns {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 30px;
}

.pg-col {
    display: flex;
    flex-direction: column;
    gap: 15px;
    min-width: 0;
}

.pg-sub {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 2px;
    padding-bottom: 11px;
    color: #29394d;
    border-bottom: 1px solid var(--line);
    font-size: 14px;
    font-weight: 800;
}

.pg-sub .no {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    flex-shrink: 0;
    color: #fff;
    background: var(--brand);
    border-radius: 7px;
    font-size: 11px;
    font-weight: 800;
}

.pg-row2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
}

.pg-field {
    min-width: 0;
}

.pg-field label {
    display: block;
    margin-bottom: 7px;
    color: #465467;
    font-size: 12px;
    font-weight: 700;
}

.pg-field label span {
    color: #dc5555;
}

.pg-input {
    display: block;
    width: 100%;
    min-height: 41px;
    padding: 9px 12px;
    color: #334155;
    background: #fbfcfd;
    border: 1px solid #e1e7ed;
    border-radius: 8px;
    outline: none;
    font-size: 12px;
    transition: border-color .2s, box-shadow .2s, background .2s;
}

.pg-input::placeholder {
    color: #a2adba;
}

.pg-input:hover {
    border-color: #d4dce5;
}

.pg-input:focus {
    background: #fff;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px var(--brand-ring);
}

textarea.pg-input {
    min-height: 105px;
    resize: vertical;
    line-height: 1.6;
}

.pg-error {
    display: block;
    margin-top: 5px;
    color: #d33c48;
    font-size: 11px;
}

.pg-hint {
    display: block;
    margin-top: 6px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.5;
}

/* =====================================================
   RINCIAN HARGA
===================================================== */
.pg-price {
    margin-top: 10px;
    padding: 5px 13px;
    background: var(--brand-soft);
    border: 1px solid var(--brand-border);
    border-radius: 9px;
}

.pg-price div {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 8px 0;
    color: #687487;
    border-bottom: 1px dashed var(--brand-border);
    font-size: 11px;
}

.pg-price div:last-child {
    color: var(--brand-dark);
    border-bottom: 0;
    font-size: 13px;
    font-weight: 800;
}

/* =====================================================
   INFORMASI ALUR
===================================================== */
.pg-info {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    background: #f8fafc;
    border: 1px solid #e7edf3;
    border-radius: 9px;
}

.pg-info-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    flex-shrink: 0;
    color: var(--brand-dark);
    background: var(--brand-soft);
    border-radius: 7px;
    font-size: 12px;
    font-weight: 800;
}

.pg-info p {
    margin: 0;
    color: #68778a;
    font-size: 11px;
    line-height: 1.65;
}

/* =====================================================
   FOOTER
===================================================== */
.pg-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 15px 24px;
    background: #fbfcfd;
    border-top: 1px solid var(--line);
}

.pg-footer p {
    margin: 0;
    color: #7b8797;
    font-size: 11px;
    line-height: 1.6;
}

.pg-footer a {
    color: var(--brand-dark);
    font-weight: 700;
    text-decoration: none;
}

.pg-footer a:hover {
    text-decoration: underline;
}

.pg-actions {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-shrink: 0;
}

.pg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 115px;
    min-height: 39px;
    padding: 8px 17px;
    border: 1px solid transparent;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: background .18s, border-color .18s, transform .18s;
}

.pg-btn:hover {
    text-decoration: none;
}

.pg-btn-primary {
    color: #fff;
    background: var(--brand);
    border-color: var(--brand);
    box-shadow: 0 3px 9px rgba(223, 133, 61, .18);
}

.pg-btn-primary:hover {
    color: #fff;
    background: var(--brand-hover);
    border-color: var(--brand-hover);
    transform: translateY(-1px);
}

.pg-btn-secondary {
    color: #64748b;
    background: #fff;
    border-color: #e1e7ed;
}

.pg-btn-secondary:hover {
    color: var(--brand-dark);
    background: var(--brand-soft);
    border-color: var(--brand-border);
}

.pg-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
}

/* =====================================================
   RESPONSIVE
===================================================== */
@media (max-width: 860px) {
    .pg-columns {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .pg-intro {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 600px) {
    .pg-body {
        padding: 17px;
    }

    .pg-row2 {
        grid-template-columns: 1fr;
    }

    .pg-footer {
        align-items: stretch;
        flex-direction: column;
        padding: 15px 17px;
    }

    .pg-actions {
        width: 100%;
    }

    .pg-actions .pg-btn {
        flex: 1;
    }
}
</style>
@endpush

@section('content')
<div class="pg">

    {{-- PESAN VALIDASI --}}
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

    <form
        action="{{ route('booking.store') }}"
        method="POST"
        id="bookingForm"
        class="pg-card"
    >
        @csrf

        {{-- PENGANTAR --}}
        <div class="pg-intro">
            <p class="pg-intro-text">
                Lengkapi data booking servis. Admin akan memeriksa dan memberikan konfirmasi.
            </p>

            <div class="pg-chips">
                <span class="pg-chip">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Booking Terjadwal
                </span>

                <span class="pg-chip">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                    Diperiksa Admin
                </span>
            </div>
        </div>

        <div class="pg-body">
            <div class="pg-columns">

                {{-- KOLOM KIRI --}}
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
                                value="{{ old('nama_pelanggan', Auth::user()->name) }}"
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
                                value="{{ old('no_hp', Auth::user()->phone) }}"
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
                            value="{{ old('nama_motor') }}"
                            maxlength="255"
                            required
                            placeholder="Contoh: Honda Vario 160"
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
                            placeholder="Contoh: mesin terasa kasar, rem berbunyi, atau motor sulit distarter..."
                        >{{ old('keluhan') }}</textarea>

                        @error('keluhan')
                            <small class="pg-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- KOLOM KANAN --}}
                <div class="pg-col">
                    <h2 class="pg-sub">
                        <span class="no">2</span>
                        Layanan &amp; Jadwal Servis
                    </h2>

                    <div class="pg-field">
                        <label for="service_id">
                            Pilih Layanan Servis <span>*</span>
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
                                    @selected((string) old('service_id') === (string) $service->id)
                                >
                                    {{ $service->nama_servis }}
                                </option>
                            @endforeach
                        </select>

                        @error('service_id')
                            <small class="pg-error">{{ $message }}</small>
                        @enderror

                        {{-- RINCIAN BIAYA --}}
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

                        <small class="pg-hint">
                            Rincian biaya mengikuti layanan yang dipilih.
                        </small>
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
                                value="{{ old('tanggal_booking') }}"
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
                                value="{{ old('jam_booking') }}"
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

        {{-- FOOTER --}}
        <div class="pg-footer">
            <p>
                Ingin melihat pesanan sebelumnya?
                <a href="{{ route('booking.index') }}">Lihat Riwayat Booking</a>
            </p>

            <div class="pg-actions">
                <a
                    href="{{ route('booking.index') }}"
                    class="pg-btn pg-btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="pg-btn pg-btn-primary"
                    id="btnKirim"
                >
                    Kirim Booking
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

    function formatRupiah(angka) {
        return 'Rp' + angka.toLocaleString('id-ID');
    }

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

    form.addEventListener('submit', function () {
        if (!form.checkValidity()) {
            return;
        }

        tombol.disabled = true;
        tombol.textContent = 'Mengirim...';
    });

    tampilkanHarga();
})();
</script>
@endpush