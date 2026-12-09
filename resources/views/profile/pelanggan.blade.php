@extends('customer.layouts.app')

@section('title', 'Profil Akun - Bengkel Royal Motor')

@php
    $user = auth()->user();

    // Error validasi: bag default untuk profil, bag khusus untuk foto dan password
    $profileError  = $errors->any();
    $photoError    = $errors->updatePhoto->any();
    $passwordError = $errors->updatePassword->any();

    // Form edit profil langsung terbuka kalau ada error
    $editProfileOpen = $profileError || $photoError;

    $registeredSince = $user->created_at
        ? $user->created_at->translatedFormat('d F Y')
        : '-';

    // Pesan sukses dari controller (session 'status')
    $pesanStatus = [
        'profile-updated'  => 'Profil berhasil diperbarui.',
        'photo-updated'    => 'Foto profil berhasil diperbarui.',
        'photo-deleted'    => 'Foto profil berhasil dihapus.',
        'password-updated' => 'Password berhasil diperbarui.',
    ];
@endphp

@push('styles')
<style>
    /* ---------- Dasar halaman ---------- */
    .pf-page,
    .pf-page * {
        box-sizing: border-box;
    }

    .pf-page {
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
        padding: 5px 0 35px;
        color: #344b50;
    }

    /* ---------- Notifikasi ---------- */
    .pf-alert,
    .pf-error-alert {
        padding: 12px 15px;
        margin-bottom: 14px;
        font-size: 12px;
        line-height: 1.6;
    }

    .pf-alert {
        border: 1px solid #cce5d8;
        background: #edf8f2;
        color: #347451;
    }

    .pf-error-alert {
        border: 1px solid #ecd6d6;
        background: #fff6f6;
        color: #b45151;
    }

    /* ---------- Panel utama ---------- */
    .pf-shell {
        overflow: hidden;
        border: 1px solid #d9e7e3;
        background: #edf5f2;
        box-shadow: 0 4px 18px rgba(55, 84, 77, .045);
    }

    /* ---------- Identitas ---------- */
    .pf-identity {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 29px 22px 25px;
        text-align: center;
        background: #eaf3f0;
        border-bottom: 1px solid #d8e6e1;
    }

    .pf-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 88px;
        height: 88px;
        margin-bottom: 12px;
        overflow: hidden;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #dceae5;
        color: #58776e;
        font-size: 30px;
        font-weight: 750;
        box-shadow: 0 2px 9px rgba(44, 75, 65, .10);
    }

    .pf-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* foto yang bisa diketuk untuk dibuka besar */
    .pf-avatar-btn {
        padding: 0;
        font-family: inherit;
        cursor: zoom-in;
        transition: transform .15s ease;
    }

    .pf-avatar-btn:hover {
        transform: scale(1.03);
    }

    .pf-avatar-btn:focus-visible {
        outline: 3px solid rgba(100, 135, 124, .55);
        outline-offset: 3px;
    }

    .pf-identity h2 {
        margin: 0;
        color: #304b45;
        font-size: 20px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .pf-identity p {
        margin: 5px 0 10px;
        color: #788e87;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .pf-role {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border: 1px solid #d2e3dc;
        background: #f5faf7;
        color: #55766b;
        font-size: 10px;
        font-weight: 700;
    }

    /* ---------- Bagian profil ---------- */
    .pf-section {
        padding: 21px 25px;
        border-bottom: 1px solid #d9e6e1;
        background: #f0f6f4;
        scroll-margin-top: 90px;
    }

    .pf-section:last-child {
        border-bottom: 0;
    }

    .pf-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 17px;
    }

    .pf-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border: 1px solid #d9e6e1;
        background: #e5efeb;
        color: #64847a;
    }

    .pf-section-icon svg {
        width: 17px;
        height: 17px;
    }

    .pf-section-heading h3 {
        margin: 0;
        color: #354e48;
        font-size: 13px;
        font-weight: 750;
    }

    .pf-section-heading p {
        margin: 4px 0 0;
        color: #82958e;
        font-size: 10px;
    }

    /* ---------- Daftar informasi ---------- */
    .pf-info-list {
        display: flex;
        flex-direction: column;
        padding: 0 14px;
        border: 1px solid #dce8e3;
        background: #f8fbfa;
    }

    .pf-info-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 2px;
        border-bottom: 1px solid #e8efec;
    }

    .pf-info-item:last-child {
        border-bottom: 0;
    }

    .pf-info-label {
        flex: 0 0 130px;
        color: #80918b;
        font-size: 12px;
    }

    .pf-info-value {
        flex: 1;
        min-width: 0;
        color: #405950;
        font-size: 12px;
        font-weight: 650;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .pf-empty {
        color: #a0aaa5;
        font-weight: 400;
        font-style: italic;
    }

    /* ---------- Tombol ---------- */
    .pf-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 10px 18px;
        border: 1px solid transparent;
        border-radius: 2px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease;
    }

    .pf-btn svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .pf-primary {
        background: #64877c;
        border-color: #64877c;
        color: #fff;
    }

    .pf-primary:hover {
        background: #527469;
        border-color: #527469;
    }

    .pf-secondary {
        background: #f8fbfa;
        border-color: #d5e2dc;
        color: #5c746b;
    }

    .pf-secondary:hover {
        background: #eaf2ee;
    }

    .pf-danger {
        background: #fffafa;
        border-color: #eadada;
        color: #b45151;
    }

    .pf-danger:hover {
        background: #fff0f0;
    }

    .pf-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 18px;
    }

    .pf-main-action {
        display: flex;
        justify-content: center;
        margin-top: 17px;
    }

    .pf-main-action .pf-btn {
        width: 100%;
        max-width: 340px;
        min-height: 46px;
    }

    /* ---------- Form ---------- */
    .pf-form[hidden],
    .pf-view[hidden],
    .pf-photo-form[hidden] {
        display: none !important;
    }

    .pf-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 15px;
    }

    .pf-field {
        min-width: 0;
        margin-bottom: 15px;
    }

    .pf-field.full {
        grid-column: 1 / -1;
    }

    .pf-field label {
        display: block;
        margin-bottom: 7px;
        color: #526b62;
        font-size: 11px;
        font-weight: 700;
    }

    .pf-input {
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #d4e1db;
        border-radius: 2px;
        outline: none;
        background: #fbfdfc;
        color: #354e48;
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .pf-input:focus {
        border-color: #83a397;
        box-shadow: 0 0 0 2px rgba(100, 135, 124, .12);
    }

    .pf-input[type="file"] {
        padding: 8px;
    }

    .pf-error {
        margin-top: 6px;
        color: #b94c4c;
        font-size: 11px;
        line-height: 1.5;
    }

    .pf-hint {
        margin-top: 6px;
        color: #879991;
        font-size: 10px;
        line-height: 1.6;
    }

    .pf-divider {
        height: 1px;
        margin: 21px 0;
        border: 0;
        background: #dce8e3;
    }

    .pf-subtitle {
        margin: 0 0 14px;
        color: #405950;
        font-size: 12px;
        font-weight: 750;
    }

    /* ---------- Foto profil ---------- */
    .pf-photo-edit {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 13px;
        border: 1px solid #dce8e3;
        background: #f8fbfa;
    }

    .pf-photo-preview {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 75px;
        height: 75px;
        overflow: hidden;
        border: 1px solid #dce6e1;
        border-radius: 50%;
        background: #e5efeb;
        color: #64877c;
        font-size: 25px;
        font-weight: 750;
    }

    .pf-photo-preview img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .pf-photo-content {
        flex: 1;
        min-width: 0;
    }

    .pf-photo-content strong {
        display: block;
        margin-bottom: 5px;
        color: #465e55;
        font-size: 12px;
    }

    .pf-photo-content p {
        margin: 0 0 9px;
        color: #879991;
        font-size: 10px;
        line-height: 1.6;
    }

    /* ---------- Password ---------- */
    .pf-security-note {
        padding: 13px 14px;
        border: 1px solid #dce8e3;
        background: #f8fbfa;
        color: #74877e;
        font-size: 11px;
        line-height: 1.7;
    }

    /* ---------- Penampil foto (zoom) ---------- */
    .pv-viewer {
        position: fixed;
        inset: 0;
        z-index: 3000;
        display: none;
        overflow: hidden;
        background: rgba(0, 0, 0, .9);
    }

    .pv-viewer.is-open {
        display: block;
    }

    .pv-stage {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 64px 16px 88px;
    }

    .pv-image {
        width: min(86vw, 70vh, 560px);
        height: min(86vw, 70vh, 560px);
        object-fit: cover;
        border-radius: 50%;
        user-select: none;
        cursor: zoom-in;
        touch-action: none;
    }

    .pv-image.is-zoomed {
        cursor: grab;
    }

    .pv-image.is-dragging {
        cursor: grabbing;
    }

    .pv-bar {
        position: absolute;
        left: 0;
        right: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .pv-top {
        top: 12px;
        justify-content: flex-end;
        padding: 0 14px;
    }

    .pv-bottom {
        bottom: 18px;
    }

    .pv-btn {
        min-width: 46px;
        height: 46px;
        padding: 0 14px;
        border: 0;
        border-radius: 999px;
        background: rgba(255, 255, 255, .16);
        color: #fff;
        font-family: inherit;
        font-size: 22px;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
    }

    .pv-btn:hover {
        background: rgba(255, 255, 255, .28);
    }

    .pv-level {
        min-width: 64px;
        text-align: center;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
    }
</style>
@endpush

@section('content')

<div class="pf-page">

    {{-- Notifikasi --}}
    @if (isset($pesanStatus[session('status')]))
        <div class="pf-alert">✓ {{ $pesanStatus[session('status')] }}</div>
    @endif

    @if ($profileError && ! $photoError && ! $passwordError)
        <div class="pf-error-alert">
            Ada informasi yang belum sesuai. Silakan periksa kembali.
        </div>
    @endif

    <div class="pf-shell">

        {{-- Identitas pelanggan --}}
        <div class="pf-identity">

            @if ($user->profile_photo_url)
                {{-- Ada foto: bisa diketuk untuk dibuka besar --}}
                <button type="button" class="pf-avatar pf-avatar-btn" id="avatarBtn"
                        aria-label="Lihat foto profil {{ $user->name }}">
                    <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}">
                </button>
            @else
                <div class="pf-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            @endif

            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>

            <span class="pf-role">Pelanggan</span>
        </div>

        {{-- Informasi pribadi --}}
        <section class="pf-section" id="profile-info">

            <div class="pf-section-heading">
                <div class="pf-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                </div>

                <div>
                    <h3>Informasi Pribadi</h3>
                    <p>Data akun pelanggan</p>
                </div>
            </div>

            {{-- Tampilan informasi --}}
            <div id="profileView" class="pf-view" @if ($editProfileOpen) hidden @endif>

                <div class="pf-info-list">
                    <div class="pf-info-item">
                        <span class="pf-info-label">Nama Lengkap</span>
                        <span class="pf-info-value">{{ $user->name }}</span>
                    </div>

                    <div class="pf-info-item">
                        <span class="pf-info-label">Nomor Telepon</span>
                        <span class="pf-info-value">
                            @if ($user->phone)
                                {{ $user->phone }}
                            @else
                                <span class="pf-empty">Belum diisi</span>
                            @endif
                        </span>
                    </div>

                    <div class="pf-info-item">
                        <span class="pf-info-label">Alamat Email</span>
                        <span class="pf-info-value">{{ $user->email }}</span>
                    </div>

                    <div class="pf-info-item">
                        <span class="pf-info-label">Terdaftar Sejak</span>
                        <span class="pf-info-value">{{ $registeredSince }}</span>
                    </div>
                </div>

                <div class="pf-main-action">
                    <button type="button" class="pf-btn pf-primary" onclick="showProfileEdit()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="m16 4 4 4L9 19H5v-4L16 4Z"/>
                            <path d="m14 6 4 4"/>
                        </svg>
                        Edit Profil
                    </button>
                </div>
            </div>

            {{-- Form edit profil --}}
            <div id="profileForm" class="pf-form" @if (! $editProfileOpen) hidden @endif>

                <h4 class="pf-subtitle">Informasi Akun</h4>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="pf-grid">
                        <div class="pf-field">
                            <label for="name">Nama Lengkap</label>
                            <input id="name" name="name" type="text" class="pf-input"
                                   value="{{ old('name', $user->name) }}"
                                   maxlength="255" autocomplete="name" required>
                            @error('name') <div class="pf-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="pf-field">
                            <label for="phone">Nomor Telepon</label>
                            <input id="phone" name="phone" type="tel" class="pf-input"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Contoh: 081234567890"
                                   inputmode="numeric" maxlength="20" autocomplete="tel">
                            @error('phone') <div class="pf-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="pf-field full">
                            <label for="email">Alamat Email</label>
                            <input id="email" name="email" type="email" class="pf-input"
                                   value="{{ old('email', $user->email) }}"
                                   maxlength="255" autocomplete="email" required>
                            @error('email') <div class="pf-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="pf-actions">
                        <button type="submit" class="pf-btn pf-primary">Simpan Perubahan</button>
                    </div>
                </form>

                <hr class="pf-divider">

                {{-- Foto profil --}}
                <h4 class="pf-subtitle">Foto Profil</h4>

                <div class="pf-photo-edit">
                    <div class="pf-photo-preview" id="photoPreview">
                        @if ($user->profile_photo_url)
                            <img src="{{ $user->profile_photo_url }}" alt="Foto profil">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="pf-photo-content">
                        <strong>Foto Akun</strong>
                        <p>JPG, PNG, atau WEBP. Maksimal 2 MB.</p>

                        <button type="button" class="pf-btn pf-secondary" onclick="showPhotoForm()">
                            {{ $user->profile_photo ? 'Ubah Foto Profil' : 'Tambah Foto Profil' }}
                        </button>

                        @if ($user->profile_photo)
                            <form method="POST" action="{{ route('profile.photo.destroy') }}"
                                  style="margin-top:8px"
                                  onsubmit="return confirm('Yakin ingin menghapus foto profil?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="pf-btn pf-danger">Hapus Foto</button>
                            </form>
                        @endif
                    </div>
                </div>

                <form id="photoForm" class="pf-photo-form" method="POST"
                      action="{{ route('profile.photo.update') }}"
                      enctype="multipart/form-data"
                      @if (! $photoError) hidden @endif>
                    @csrf

                    <div class="pf-field" style="margin-top:15px">
                        <label for="profile_photo">Pilih Foto Baru</label>
                        <input id="profile_photo" name="profile_photo" type="file" class="pf-input"
                               accept="image/png,image/jpeg,image/webp" required>
                        <div class="pf-hint">Ukuran file maksimal 2 MB.</div>

                        @if ($photoError)
                            <div class="pf-error">{{ $errors->updatePhoto->first('profile_photo') }}</div>
                        @endif
                    </div>

                    <div class="pf-actions">
                        <button type="submit" class="pf-btn pf-primary">Simpan Foto</button>
                        <button type="button" class="pf-btn pf-secondary" onclick="hidePhotoForm()">Batal</button>
                    </div>
                </form>

                <hr class="pf-divider">

                <div class="pf-actions">
                    <button type="button" class="pf-btn pf-secondary" onclick="hideProfileEdit()">
                        Tutup Edit Profil
                    </button>
                </div>
            </div>
        </section>

        {{-- Keamanan akun --}}
        <section class="pf-section" id="update-password">

            <div class="pf-section-heading">
                <div class="pf-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                </div>

                <div>
                    <h3>Keamanan Akun</h3>
                    <p>Pengaturan password akun</p>
                </div>
            </div>

            {{-- Tampilan password --}}
            <div id="passwordView" class="pf-view" @if ($passwordError) hidden @endif>
                <div class="pf-security-note">
                    Password tidak ditampilkan demi keamanan akun.
                    Anda dapat menggantinya melalui pengaturan ini.
                </div>

                <div class="pf-actions">
                    <button type="button" class="pf-btn pf-secondary" onclick="showPasswordEdit()">
                        Ubah Password
                    </button>
                </div>
            </div>

            {{-- Form password --}}
            <form id="passwordForm" class="pf-form" method="POST"
                  action="{{ route('password.update') }}"
                  @if (! $passwordError) hidden @endif>
                @csrf
                @method('PUT')

                <div class="pf-field">
                    <label for="current_password">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password"
                           class="pf-input" autocomplete="current-password">
                    @if ($errors->updatePassword->has('current_password'))
                        <div class="pf-error">{{ $errors->updatePassword->first('current_password') }}</div>
                    @endif
                </div>

                <div class="pf-field">
                    <label for="password">Password Baru</label>
                    <input id="password" name="password" type="password"
                           class="pf-input" autocomplete="new-password">
                    @if ($errors->updatePassword->has('password'))
                        <div class="pf-error">{{ $errors->updatePassword->first('password') }}</div>
                    @endif
                </div>

                <div class="pf-field">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           class="pf-input" autocomplete="new-password">
                </div>

                <div class="pf-actions">
                    <button type="submit" class="pf-btn pf-primary">Simpan Password</button>
                    <button type="button" class="pf-btn pf-secondary" onclick="hidePasswordEdit()">Batal</button>
                </div>
            </form>
        </section>

    </div>
</div>

{{-- Penampil foto profil (buka besar dan zoom) --}}
@if ($user->profile_photo_url)
    <div class="pv-viewer" id="photoViewer" role="dialog" aria-modal="true" aria-label="Foto profil">

        <div class="pv-bar pv-top">
            <button type="button" class="pv-btn" id="pvClose" aria-label="Tutup">&times;</button>
        </div>

        <div class="pv-stage" id="pvStage">
            <img class="pv-image" id="pvImage"
                 src="{{ $user->profile_photo_url }}"
                 alt="Foto profil {{ $user->name }} ukuran besar"
                 draggable="false">
        </div>

        <div class="pv-bar pv-bottom">
            <button type="button" class="pv-btn" id="pvZoomOut" aria-label="Perkecil">&minus;</button>
            <span class="pv-level" id="pvLevel">100%</span>
            <button type="button" class="pv-btn" id="pvZoomIn" aria-label="Perbesar">+</button>
        </div>

    </div>
@endif

@endsection

@push('scripts')
<script>
    /* ---------- Buka dan tutup bagian form ---------- */

    // Pindah layar ke bagian tertentu dengan halus
    function keBagian(id, posisi) {
        document.getElementById(id).scrollIntoView({ behavior: 'smooth', block: posisi || 'start' });
    }

    function showProfileEdit() {
        document.getElementById('profileView').hidden = true;
        document.getElementById('profileForm').hidden = false;
        keBagian('profile-info');
    }

    function hideProfileEdit() {
        document.getElementById('profileForm').hidden = true;
        document.getElementById('profileView').hidden = false;
        keBagian('profile-info');
    }

    function showPhotoForm() {
        document.getElementById('photoForm').hidden = false;
        keBagian('photoForm', 'center');
    }

    function hidePhotoForm() {
        const form = document.getElementById('photoForm');

        form.hidden = true;
        form.reset();
    }

    function showPasswordEdit() {
        document.getElementById('passwordView').hidden = true;
        document.getElementById('passwordForm').hidden = false;
        keBagian('update-password');
    }

    function hidePasswordEdit() {
        const form = document.getElementById('passwordForm');

        form.hidden = true;
        form.reset();
        document.getElementById('passwordView').hidden = false;
    }


    /* ---------- Pratinjau foto sebelum disimpan ---------- */

    const fotoInput   = document.getElementById('profile_photo');
    const fotoPreview = document.getElementById('photoPreview');

    if (fotoInput && fotoPreview) {
        fotoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            // Cek jenis dan ukuran file di browser (server tetap memeriksa lagi)
            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                fotoPreview.innerHTML = '';

                const img = document.createElement('img');
                img.src = event.target.result;
                img.alt = 'Pratinjau foto profil';

                fotoPreview.appendChild(img);
            };

            reader.readAsDataURL(file);
        });
    }


    /* ---------- Nomor telepon: hanya angka dan + ---------- */

    const phoneInput = document.getElementById('phone');

    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+]/g, '');
        });
    }


    /* ---------- Kalau ada error validasi, arahkan ke bagian yang bermasalah ---------- */

    @if ($editProfileOpen)
        keBagian('profile-info');
    @endif

    @if ($passwordError)
        keBagian('update-password');
    @endif


    /* ---------- Penampil foto: buka besar, zoom, geser ---------- */

    (function () {
        const tombolFoto = document.getElementById('avatarBtn');
        const viewer     = document.getElementById('photoViewer');

        if (!tombolFoto || !viewer) return;

        const img   = document.getElementById('pvImage');
        const stage = document.getElementById('pvStage');
        const level = document.getElementById('pvLevel');

        const MIN = 1;
        const MAX = 5;

        let scale = 1;   // tingkat zoom
        let posX  = 0;   // pergeseran foto
        let posY  = 0;
        let tarik = null; // posisi mouse terakhir saat foto digeser

        // Terapkan zoom dan posisi ke foto
        function render() {
            if (scale <= 1.001) {
                scale = 1;
                posX = 0;
                posY = 0;
            }

            // batas geser supaya foto tidak keluar dari bingkai
            const batas = (img.offsetWidth * (scale - 1)) / 2;

            posX = Math.max(-batas, Math.min(batas, posX));
            posY = Math.max(-batas, Math.min(batas, posY));

            img.style.transform = 'translate(' + posX + 'px,' + posY + 'px) scale(' + scale + ')';
            img.classList.toggle('is-zoomed', scale > 1);
            level.textContent = Math.round(scale * 100) + '%';
        }

        function setZoom(nilai) {
            scale = Math.max(MIN, Math.min(MAX, nilai));
            render();
        }

        function bukaViewer() {
            scale = 1;
            posX = 0;
            posY = 0;
            render();

            viewer.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function tutupViewer() {
            viewer.classList.remove('is-open');
            document.body.style.overflow = '';
            tombolFoto.focus();
        }

        // Tombol
        tombolFoto.addEventListener('click', bukaViewer);
        document.getElementById('pvClose').addEventListener('click', tutupViewer);
        document.getElementById('pvZoomIn').addEventListener('click', function () { setZoom(scale + 0.5); });
        document.getElementById('pvZoomOut').addEventListener('click', function () { setZoom(scale - 0.5); });

        // Klik area gelap = tutup
        stage.addEventListener('click', function (event) {
            if (event.target === stage) tutupViewer();
        });

        // Keyboard: Esc tutup, + dan - zoom
        document.addEventListener('keydown', function (event) {
            if (!viewer.classList.contains('is-open')) return;

            if (event.key === 'Escape') tutupViewer();
            if (event.key === '+' || event.key === '=') setZoom(scale + 0.5);
            if (event.key === '-') setZoom(scale - 0.5);
        });

        // Scroll mouse = zoom
        viewer.addEventListener('wheel', function (event) {
            event.preventDefault();
            setZoom(scale * (event.deltaY < 0 ? 1.15 : 1 / 1.15));
        }, { passive: false });

        // Klik dua kali = zoom masuk atau kembali normal
        img.addEventListener('dblclick', function () {
            setZoom(scale > 1 ? 1 : 2.5);
        });

        // Geser foto saat sedang di-zoom
        img.addEventListener('pointerdown', function (event) {
            if (scale <= 1) return;

            tarik = { x: event.clientX, y: event.clientY };
            img.setPointerCapture(event.pointerId);
            img.classList.add('is-dragging');
        });

        img.addEventListener('pointermove', function (event) {
            if (!tarik) return;

            posX += event.clientX - tarik.x;
            posY += event.clientY - tarik.y;
            tarik = { x: event.clientX, y: event.clientY };

            render();
        });

        function lepas() {
            tarik = null;
            img.classList.remove('is-dragging');
        }

        img.addEventListener('pointerup', lepas);
        img.addEventListener('pointercancel', lepas);
    })();
</script>
@endpush