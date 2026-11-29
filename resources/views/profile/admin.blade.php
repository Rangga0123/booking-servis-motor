@extends('admin.layouts.app')

@section('title', 'Profil Akun - Bengkel Royal Motor')

@php
    $user = auth()->user();

    $photoError = $errors->updatePhoto->any();
    $passwordError = $errors->updatePassword->any();
    $profileError = $errors->any();

    $editProfileOpen = $profileError || $photoError;

    $registeredSince = $user->created_at
        ? $user->created_at->translatedFormat('d F Y')
        : '-';
@endphp

@push('styles')
<style>
    .pf-page,
    .pf-page * {
        box-sizing: border-box;
    }

    .pf-page {
        width: 100%;
        max-width: 760px;
        margin: 0 auto;
        padding: 5px 0 35px;
        color: #344054;
    }

    .pf-shell {
        overflow: hidden;
        border: 1px solid #e3e8ed;
        background: #f8fafb;
        box-shadow: 0 5px 22px rgba(30, 41, 59, .035);
    }

    /* IDENTITAS */

    .pf-identity {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 30px 22px 27px;
        text-align: center;
        background: #f1f5f7;
    }

    .pf-avatar {
        width: 78px !important;
        height: 78px !important;
        min-width: 78px;
        min-height: 78px;
        aspect-ratio: 1 / 1;
        border-radius: 50% !important;
        overflow: hidden;
        font-size: 27px;
    }

    .pf-avatar img {
        width: 100%;
        height: 100%;
        display: block;
        border-radius: 50% !important;
        object-fit: cover;
    }

    /* Foto profil yang bisa diketuk (dibuka dan di-zoom).
       Tombolnya transparan dan menutupi foto, jadi tampilan foto tidak berubah. */

    .pf-avatar-zoom {
        position: relative;
    }

    .pf-avatar-hit {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: transparent;
        cursor: zoom-in;
        -webkit-tap-highlight-color: transparent;
    }

    .pf-avatar-hit:focus-visible {
        outline: 3px solid rgba(96, 120, 142, .6);
        outline-offset: -3px;
    }

    .pf-identity h2 {
        margin: 0;
        color: #293544;
        font-size: 20px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .pf-identity p {
        margin: 5px 0 10px;
        color: #8993a1;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .pf-role {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border: 1px solid #cce8d4;
        background: #edf8f0;
        color: #287544;
        font-size: 10px;
        font-weight: 700;
    }

    /* BAGIAN DALAM */

    .pf-section {
        padding: 21px 25px;
        border-top: 1px solid #e5eaee;
        scroll-margin-top: 90px;
    }

    .pf-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 17px;
    }

    .pf-section-icon {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e0e6ea;
        background: #eef2f4;
        color: #718196;
    }

    .pf-section-icon svg {
        width: 17px;
        height: 17px;
    }

    .pf-section-heading h3 {
        margin: 0;
        color: #344054;
        font-size: 13px;
        font-weight: 750;
    }

    .pf-section-heading p {
        margin: 4px 0 0;
        color: #929ba7;
        font-size: 10px;
    }

    /* INFORMASI */

    .pf-info-list {
        display: flex;
        flex-direction: column;
    }

    .pf-info-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 2px;
        border-bottom: 1px solid #e9edf0;
    }

    .pf-info-item:first-child {
        padding-top: 2px;
    }

    .pf-info-item:last-child {
        padding-bottom: 2px;
        border-bottom: 0;
    }

    .pf-info-label {
        flex: 0 0 140px;
        color: #8993a1;
        font-size: 12px;
    }

    .pf-info-value {
        flex: 1;
        min-width: 0;
        color: #344054;
        font-size: 12px;
        font-weight: 650;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .pf-empty {
        color: #a0a8b2;
        font-weight: 400;
        font-style: italic;
    }

    /* TOMBOL */

    .pf-btn {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 3px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .pf-btn svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .pf-primary {
        background: #60788e;
        border-color: #60788e;
        color: #fff;
    }

    .pf-primary:hover {
        background: #4e667c;
        border-color: #4e667c;
    }

    .pf-secondary {
        background: #fff;
        border-color: #dfe4e9;
        color: #596779;
    }

    .pf-secondary:hover {
        background: #f1f4f6;
    }

    .pf-danger {
        background: #fff;
        border-color: #eadada;
        color: #b45151;
    }

    .pf-danger:hover {
        background: #fff6f6;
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
        margin-top: 19px;
    }

    .pf-main-action .pf-btn {
        width: 100%;
        max-width: 300px;
        min-height: 45px;
    }

    /* FORM */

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
        color: #586575;
        font-size: 11px;
        font-weight: 700;
    }

    .pf-input {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #dfe4e9;
        border-radius: 3px;
        outline: none;
        background: #fff;
        color: #344054;
        font-family: inherit;
        font-size: 13px;
    }

    .pf-input:focus {
        border-color: #8297aa;
        box-shadow: 0 0 0 2px rgba(100, 125, 150, .10);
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
        color: #929ba7;
        font-size: 10px;
        line-height: 1.6;
    }

    .pf-divider {
        height: 1px;
        margin: 21px 0;
        border: 0;
        background: #e5eaee;
    }

    .pf-subtitle {
        margin: 0 0 14px;
        color: #455365;
        font-size: 12px;
        font-weight: 750;
    }

    /* FOTO PROFIL */

    .pf-photo-edit {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 13px;
        border: 1px solid #e5eaee;
        background: #f4f7f8;
    }

    .pf-photo-preview {
        width: 75px;
        height: 75px;
        flex-shrink: 0;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce3e8;
        border-radius: 50%;
        background: #e5ebef;
        color: #647789;
        font-size: 25px;
        font-weight: 750;
    }

    .pf-photo-preview img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .pf-photo-content {
        flex: 1;
        min-width: 0;
    }

    .pf-photo-content strong {
        display: block;
        margin-bottom: 5px;
        color: #465365;
        font-size: 12px;
    }

    .pf-photo-content p {
        margin: 0 0 9px;
        color: #929ba7;
        font-size: 10px;
        line-height: 1.6;
    }

    /* PASSWORD */

    .pf-security-note {
        padding: 13px 14px;
        border: 1px solid #e5eaee;
        background: #f4f7f8;
        color: #7c8795;
        font-size: 11px;
        line-height: 1.7;
    }

    /* NOTIFIKASI */

    .pf-alert,
    .pf-error-alert {
        padding: 12px 15px;
        margin-bottom: 14px;
        font-size: 12px;
        line-height: 1.6;
    }

    .pf-alert {
        border: 1px solid #d2e8d9;
        background: #f3faf5;
        color: #34734a;
    }

    .pf-error-alert {
        border: 1px solid #f0d6d6;
        background: #fff7f7;
        color: #b54b4b;
    }

    /* PENAMPIL FOTO (ZOOM) */

    .pv-viewer {
        position: fixed;
        inset: 0;
        z-index: 3000;
        display: none;
        overflow: hidden;
        background: rgba(0, 0, 0, .9);
        touch-action: none;
    }

    .pv-viewer *,
    .pv-viewer *::before,
    .pv-viewer *::after {
        box-sizing: border-box;
    }

    .pv-viewer.is-open {
        display: block;
        animation: pvFade .18s ease-out;
    }

    @keyframes pvFade {
        from { opacity: 0; }
        to { opacity: 1; }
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
        max-width: none;
        object-fit: cover;
        border-radius: 50%;
        transform-origin: center;
        will-change: transform;
        user-select: none;
        -webkit-user-drag: none;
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
        top: max(12px, env(safe-area-inset-top, 0px));
        justify-content: flex-end;
        padding: 0 14px;
    }

    .pv-bottom {
        bottom: max(18px, env(safe-area-inset-bottom, 0px));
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

    .pv-btn:focus-visible {
        outline: 3px solid #fff;
        outline-offset: 2px;
    }

    .pv-level {
        min-width: 64px;
        text-align: center;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
    }

    /* Di layar sentuh pakai jari saja (cubit, geser, ketuk dua kali) */
    @media (pointer: coarse) {
        .pv-bottom {
            display: none;
        }

        .pv-stage {
            padding-bottom: 64px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pv-viewer.is-open {
            animation: none;
        }
    }

    /* RESPONSIVE */

    @media (max-width: 700px) {
        .pf-page {
            padding: 3px 0 25px;
        }

        .pf-identity {
            padding: 23px 15px;
        }

        .pf-avatar {
            width: 78px;
            height: 78px;
            font-size: 27px;
        }

        .pf-section {
            padding: 17px 15px;
        }

        .pf-info-item {
            gap: 10px;
        }

        .pf-info-label {
            flex-basis: 110px;
            font-size: 11px;
        }

        .pf-info-value {
            font-size: 11px;
        }

        .pf-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .pf-field.full {
            grid-column: auto;
        }

        .pf-input {
            min-height: 45px;
            font-size: 16px;
        }

        .pf-actions {
            flex-direction: column;
        }

        .pf-actions .pf-btn {
            width: 100%;
            min-height: 45px;
        }

        .pf-main-action .pf-btn {
            max-width: none;
            min-height: 47px;
        }

        .pf-photo-edit {
            align-items: flex-start;
            gap: 11px;
            padding: 10px;
        }

        .pf-photo-preview {
            width: 63px;
            height: 63px;
        }
    }

    @media (max-width: 360px) {
        .pf-section {
            padding: 15px 12px;
        }

        .pf-info-label {
            flex-basis: 95px;
        }
    }
</style>
@endpush

@section('content')

<div class="pf-page">

    {{-- NOTIFIKASI --}}

    @if(session('status') === 'profile-updated')
        <div class="pf-alert">
            ✓ Informasi profil berhasil diperbarui.
        </div>
    @endif

    @if(session('status') === 'photo-updated')
        <div class="pf-alert">
            ✓ Foto profil berhasil diperbarui.
        </div>
    @endif

    @if(session('status') === 'photo-deleted')
        <div class="pf-alert">
            ✓ Foto profil berhasil dihapus.
        </div>
    @endif

    @if(session('status') === 'password-updated')
        <div class="pf-alert">
            ✓ Password berhasil diperbarui.
        </div>
    @endif

    @if($profileError && !$photoError && !$passwordError)
        <div class="pf-error-alert">
            Ada informasi yang belum sesuai. Silakan periksa kembali.
        </div>
    @endif

    <div class="pf-shell">

        {{-- IDENTITAS ADMIN --}}

        <div class="pf-identity">

            <div class="pf-avatar {{ $user->profile_photo_url ? 'pf-avatar-zoom' : '' }}" id="identityAvatar">
                @if($user->profile_photo_url)
                    <img
                        src="{{ $user->profile_photo_url }}"
                        alt="Foto profil {{ $user->name }}"
                    >

                    {{-- Tombol transparan di atas foto: ketuk untuk membuka dan zoom --}}
                    <button type="button"
                            class="pf-avatar-hit"
                            id="avatarBtn"
                            aria-label="Lihat foto profil {{ $user->name }}"></button>
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>

            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>

            <span class="pf-role">Administrator</span>

        </div>

        {{-- INFORMASI PRIBADI --}}

        <section class="pf-section" id="profile-info">

            <div class="pf-section-heading">

                <div class="pf-section-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                </div>

                <div>
                    <h3>Informasi Pribadi</h3>
                    <p>Data akun administrator</p>
                </div>

            </div>

            {{-- TAMPILAN INFORMASI --}}

            <div id="profileView"
                 class="pf-view"
                 @if($editProfileOpen) hidden @endif>

                <div class="pf-info-list">

                    <div class="pf-info-item">
                        <span class="pf-info-label">Nama Lengkap</span>
                        <span class="pf-info-value">{{ $user->name }}</span>
                    </div>

                    <div class="pf-info-item">
                        <span class="pf-info-label">Nomor WhatsApp</span>
                        <span class="pf-info-value">
                            @if($user->phone)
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
                    <button type="button"
                            class="pf-btn pf-primary"
                            onclick="showProfileEdit()">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="m16 4 4 4L9 19H5v-4L16 4Z"/>
                            <path d="m14 6 4 4"/>
                        </svg>

                        Edit Profil
                    </button>
                </div>

            </div>

            {{-- FORM EDIT PROFIL --}}

            <div id="profileForm"
                 class="pf-form"
                 @if(!$editProfileOpen) hidden @endif>

                <h4 class="pf-subtitle">Informasi Akun</h4>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="pf-grid">

                        <div class="pf-field">
                            <label for="name">Nama Lengkap</label>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="pf-input"
                                value="{{ old('name', $user->name) }}"
                                maxlength="255"
                                autocomplete="name"
                                required
                            >

                            @error('name')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pf-field">
                            <label for="phone">Nomor WhatsApp</label>

                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                class="pf-input"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="Contoh: 081234567890"
                                inputmode="numeric"
                                maxlength="20"
                                autocomplete="tel"
                            >

                            @error('phone')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror

                            <div class="pf-hint">
                                Nomor ini digunakan sebagai kontak administrator bengkel.
                            </div>
                        </div>

                        <div class="pf-field full">
                            <label for="email">Alamat Email</label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="pf-input"
                                value="{{ old('email', $user->email) }}"
                                maxlength="255"
                                autocomplete="email"
                                required
                            >

                            @error('email')
                                <div class="pf-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="pf-actions">
                        <button type="submit" class="pf-btn pf-primary">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

                <hr class="pf-divider">

                {{-- FOTO PROFIL --}}

                <h4 class="pf-subtitle">Foto Profil</h4>

                <div class="pf-photo-edit">

                    <div class="pf-photo-preview" id="photoPreview">
                        @if($user->profile_photo_url)
                            <img
                                src="{{ $user->profile_photo_url }}"
                                alt="Foto profil"
                            >
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="pf-photo-content">
                        <strong>Foto Akun Administrator</strong>

                        <p>
                            Format JPG, PNG, atau WEBP.
                            Maksimal 2 MB.
                        </p>

                        <button type="button"
                                class="pf-btn pf-secondary"
                                onclick="showPhotoForm()">
                            {{ $user->profile_photo ? 'Ubah Foto Profil' : 'Tambah Foto Profil' }}
                        </button>

                        @if($user->profile_photo)
                            <form
                                method="POST"
                                action="{{ route('profile.photo.destroy') }}"
                                style="margin-top:8px"
                                onsubmit="return confirm('Yakin ingin menghapus foto profil?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="pf-btn pf-danger">
                                    Hapus Foto
                                </button>
                            </form>
                        @endif
                    </div>

                </div>

                <form id="photoForm"
                      class="pf-photo-form"
                      method="POST"
                      action="{{ route('profile.photo.update') }}"
                      enctype="multipart/form-data"
                      @if(!$photoError) hidden @endif>

                    @csrf

                    <div class="pf-field" style="margin-top:15px">
                        <label for="profile_photo">Pilih Foto Baru</label>

                        <input
                            id="profile_photo"
                            name="profile_photo"
                            type="file"
                            class="pf-input"
                            accept="image/png,image/jpeg,image/webp"
                            required
                        >

                        <div class="pf-hint">
                            Ukuran file maksimal 2 MB.
                        </div>

                        @if($photoError)
                            <div class="pf-error">
                                {{ $errors->updatePhoto->first('profile_photo') }}
                            </div>
                        @endif
                    </div>

                    <div class="pf-actions">
                        <button type="submit" class="pf-btn pf-primary">
                            Simpan Foto
                        </button>

                        <button type="button"
                                class="pf-btn pf-secondary"
                                onclick="hidePhotoForm()">
                            Batal
                        </button>
                    </div>

                </form>

                <hr class="pf-divider">

                <div class="pf-actions">
                    <button type="button"
                            class="pf-btn pf-secondary"
                            onclick="hideProfileEdit()">
                        Tutup Edit Profil
                    </button>
                </div>

            </div>

        </section>

        {{-- KEAMANAN AKUN --}}

        <section class="pf-section" id="update-password">

            <div class="pf-section-heading">

                <div class="pf-section-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                </div>

                <div>
                    <h3>Keamanan Akun</h3>
                    <p>Pengaturan password administrator</p>
                </div>

            </div>

            {{-- TAMPILAN PASSWORD --}}

            <div id="passwordView"
                 class="pf-view"
                 @if($passwordError) hidden @endif>

                <div class="pf-security-note">
                    Password tidak ditampilkan demi keamanan akun.
                    Anda dapat menggantinya melalui pengaturan ini.
                </div>

                <div class="pf-actions">
                    <button type="button"
                            class="pf-btn pf-secondary"
                            onclick="showPasswordEdit()">
                        Ubah Password
                    </button>
                </div>

            </div>

            {{-- FORM PASSWORD --}}

            <form id="passwordForm"
                  class="pf-form"
                  method="POST"
                  action="{{ route('password.update') }}"
                  @if(!$passwordError) hidden @endif>

                @csrf
                @method('PUT')

                <div class="pf-field">
                    <label for="current_password">Password Saat Ini</label>

                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        class="pf-input"
                        autocomplete="current-password"
                    >

                    @if($errors->updatePassword->has('current_password'))
                        <div class="pf-error">
                            {{ $errors->updatePassword->first('current_password') }}
                        </div>
                    @endif
                </div>

                <div class="pf-field">
                    <label for="password">Password Baru</label>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="pf-input"
                        autocomplete="new-password"
                    >

                    @if($errors->updatePassword->has('password'))
                        <div class="pf-error">
                            {{ $errors->updatePassword->first('password') }}
                        </div>
                    @endif
                </div>

                <div class="pf-field">
                    <label for="password_confirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="pf-input"
                        autocomplete="new-password"
                    >
                </div>

                <div class="pf-actions">
                    <button type="submit" class="pf-btn pf-primary">
                        Simpan Password
                    </button>

                    <button type="button"
                            class="pf-btn pf-secondary"
                            onclick="hidePasswordEdit()">
                        Batal
                    </button>
                </div>

            </form>

        </section>

    </div>

</div>

{{-- PENAMPIL FOTO PROFIL (buka besar dan zoom) --}}

@if($user->profile_photo_url)
    <div class="pv-viewer" id="photoViewer" role="dialog" aria-modal="true" aria-label="Foto profil">

        <div class="pv-bar pv-top">
            <button type="button" class="pv-btn" id="pvClose" aria-label="Tutup">&times;</button>
        </div>

        <div class="pv-stage" id="pvStage">
            <img
                class="pv-image"
                id="pvImage"
                src="{{ $user->profile_photo_url }}"
                alt="Foto profil {{ $user->name }} ukuran besar"
                draggable="false"
            >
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
    // EDIT PROFIL

    function showProfileEdit() {
        document.getElementById('profileView').hidden = true;
        document.getElementById('profileForm').hidden = false;

        document.getElementById('profile-info')
            .scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function hideProfileEdit() {
        document.getElementById('profileForm').hidden = true;
        document.getElementById('profileView').hidden = false;

        document.getElementById('profile-info')
            .scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // FORM FOTO

    function showPhotoForm() {
        document.getElementById('photoForm').hidden = false;

        document.getElementById('photoForm')
            .scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function hidePhotoForm() {
        const form = document.getElementById('photoForm');

        form.hidden = true;
        form.reset();

        const input = document.getElementById('profile_photo');

        if (input) {
            input.value = '';
        }
    }

    // PREVIEW FOTO

    const fotoInput = document.getElementById('profile_photo');
    const fotoPreview = document.getElementById('photoPreview');

    if (fotoInput && fotoPreview) {
        fotoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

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

    // EDIT PASSWORD

    function showPasswordEdit() {
        document.getElementById('passwordView').hidden = true;
        document.getElementById('passwordForm').hidden = false;

        document.getElementById('update-password')
            .scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function hidePasswordEdit() {
        const form = document.getElementById('passwordForm');

        form.hidden = true;
        form.reset();

        document.getElementById('passwordView').hidden = false;
    }

    // NOMOR WHATSAPP

    const phoneInput = document.getElementById('phone');

    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+]/g, '');
        });
    }

    // BUKA BAGIAN JIKA ADA VALIDASI

    @if($editProfileOpen)
        document.getElementById('profile-info')
            .scrollIntoView({ behavior: 'smooth', block: 'start' });
    @endif

    @if($photoError)
        document.getElementById('photoForm').hidden = false;
    @endif

    @if($passwordError)
        document.getElementById('update-password')
            .scrollIntoView({ behavior: 'smooth', block: 'start' });
    @endif

    // PENAMPIL FOTO PROFIL: buka besar, zoom, geser

    (function () {
        const avatarBtn = document.getElementById('avatarBtn');
        const avatarBox = document.getElementById('identityAvatar');
        const viewer = document.getElementById('photoViewer');
        const img = document.getElementById('pvImage');
        const stage = document.getElementById('pvStage');
        const level = document.getElementById('pvLevel');

        if (!avatarBtn || !viewer || !img) return;

        const MIN = 1;
        const MAX = 5;

        let scale = 1;
        let posX = 0;
        let posY = 0;

        const pointers = {};
        let startDistance = 0;
        let startScale = 1;

        function render() {
            if (scale <= 1.001) {
                scale = 1;
                posX = 0;
                posY = 0;
            }

            // batas geser supaya foto tidak keluar dari bingkai
            const limit = (img.offsetWidth * (scale - 1)) / 2;

            posX = Math.max(-limit, Math.min(limit, posX));
            posY = Math.max(-limit, Math.min(limit, posY));

            img.style.transform =
                'translate(' + posX + 'px,' + posY + 'px) scale(' + scale + ')';

            img.classList.toggle('is-zoomed', scale > 1);

            if (level) {
                level.textContent = Math.round(scale * 100) + '%';
            }
        }

        function setZoom(value) {
            scale = Math.max(MIN, Math.min(MAX, value));
            render();
        }

        function openViewer() {
            // selalu pakai foto terbaru yang tampil di halaman
            const current = avatarBox ? avatarBox.querySelector('img') : null;

            if (current && current.src) {
                img.src = current.src;
            }

            scale = 1;
            posX = 0;
            posY = 0;
            render();

            viewer.classList.add('is-open');
            document.body.style.overflow = 'hidden';

            document.getElementById('pvClose').focus();
        }

        function closeViewer() {
            viewer.classList.remove('is-open');
            document.body.style.overflow = '';

            avatarBtn.focus();
        }

        avatarBtn.addEventListener('click', openViewer);
        document.getElementById('pvClose').addEventListener('click', closeViewer);

        document.getElementById('pvZoomIn').addEventListener('click', function () {
            setZoom(scale + 0.5);
        });

        document.getElementById('pvZoomOut').addEventListener('click', function () {
            setZoom(scale - 0.5);
        });

        // klik area gelap untuk menutup
        stage.addEventListener('click', function (event) {
            if (event.target === stage) closeViewer();
        });

        // keyboard
        document.addEventListener('keydown', function (event) {
            if (!viewer.classList.contains('is-open')) return;

            if (event.key === 'Escape') closeViewer();
            if (event.key === '+' || event.key === '=') setZoom(scale + 0.5);
            if (event.key === '-') setZoom(scale - 0.5);
        });

        // scroll mouse atau trackpad
        viewer.addEventListener('wheel', function (event) {
            event.preventDefault();
            setZoom(scale * (event.deltaY < 0 ? 1.15 : 1 / 1.15));
        }, { passive: false });

        // klik dua kali atau ketuk dua kali
        img.addEventListener('dblclick', function () {
            setZoom(scale > 1 ? 1 : 2.5);
        });

        // geser satu jari dan cubit dua jari
        function pinchDistance() {
            const list = Object.keys(pointers).map(function (id) {
                return pointers[id];
            });

            return Math.hypot(list[0].x - list[1].x, list[0].y - list[1].y);
        }

        img.addEventListener('pointerdown', function (event) {
            img.setPointerCapture(event.pointerId);
            pointers[event.pointerId] = { x: event.clientX, y: event.clientY };

            if (Object.keys(pointers).length === 2) {
                startDistance = pinchDistance();
                startScale = scale;
            }

            img.classList.add('is-dragging');
        });

        img.addEventListener('pointermove', function (event) {
            const previous = pointers[event.pointerId];

            if (!previous) return;

            const count = Object.keys(pointers).length;

            if (count === 2) {
                pointers[event.pointerId] = { x: event.clientX, y: event.clientY };
                setZoom(startScale * pinchDistance() / startDistance);
            } else if (scale > 1) {
                posX += event.clientX - previous.x;
                posY += event.clientY - previous.y;

                pointers[event.pointerId] = { x: event.clientX, y: event.clientY };
                render();
            }
        });

        function releasePointer(event) {
            delete pointers[event.pointerId];

            if (!Object.keys(pointers).length) {
                img.classList.remove('is-dragging');
            }
        }

        img.addEventListener('pointerup', releasePointer);
        img.addEventListener('pointercancel', releasePointer);
    })();
</script>
@endpush