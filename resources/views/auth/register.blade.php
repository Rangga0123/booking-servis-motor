<x-guest-layout>

    <div class="auth-card lebar">

        <div class="auth-heading">
            <div class="auth-logo">RM</div>
            <h1>ROYAL MOTOR</h1>
        </div>

        {{-- Ada 3 kemungkinan tampilan, tergantung pesan (session) dari controller --}}

        @if (session('verification_success'))

            {{-- 1. Email sudah berhasil diverifikasi --}}
            <div class="auth-state">
                <div class="auth-state-icon hijau">✓</div>
                <h2>Email Berhasil Diverifikasi!</h2>
                <p>
                    Akun Bengkel Royal Motor sekarang siap digunakan.
                    Silakan masuk dengan email dan kata sandi yang kamu gunakan saat mendaftar.
                </p>
                <a href="{{ route('login') }}" class="auth-button" style="margin-top: 18px;">Masuk ke Akun</a>
            </div>

        @elseif (session('verification_pending'))

            {{-- 2. Pendaftaran berhasil, tinggal verifikasi lewat email --}}
            <div class="auth-state">
                <div class="auth-state-icon oranye">✉</div>
                <h2>Cek Email Kamu!</h2>
                <p>
                    Akun berhasil dibuat. Kami sudah mengirim link verifikasi
                    ke alamat email di bawah ini. Klik link tersebut untuk mengaktifkan akun.
                </p>
                <div class="auth-state-email">{{ session('registered_email') }}</div>
                <p>Jika email belum terlihat, periksa folder Spam atau Promosi.</p>
            </div>

        @else

            {{-- 3. Form pendaftaran --}}
            <div class="auth-intro">
                <h2>Buat Akun Baru</h2>
                <p>Isi data berikut untuk mendaftar sebagai pelanggan.</p>
            </div>

            @if ($errors->any())
                <div class="auth-alert">
                    <strong>Pendaftaran belum berhasil.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="formDaftar">
                @csrf

                {{-- Nama + Nomor HP --}}
                <div class="auth-row-2">
                    <div class="auth-field @error('name') has-error @enderror">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" class="auth-input" type="text" name="name" value="{{ old('name') }}"
                            placeholder="Nama lengkap" required autofocus autocomplete="name">
                        @error('name') <p class="auth-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="auth-field @error('phone') has-error @enderror">
                        <label for="phone">Nomor HP</label>
                        <input id="phone" class="auth-input" type="tel" name="phone" value="{{ old('phone') }}"
                            placeholder="081234567890" required autocomplete="tel"
                            inputmode="numeric" maxlength="16">
                        @error('phone') <p class="auth-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Email --}}
                <div class="auth-field @error('email') has-error @enderror">
                    <label for="email">Email / Gmail</label>
                    <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}"
                        placeholder="nama@gmail.com" required autocomplete="username">
                    @error('email')
                        <p class="auth-error">{{ $message }}</p>
                    @else
                        <p class="auth-hint">Satu Gmail dan satu nomor HP hanya untuk satu akun.</p>
                    @enderror
                </div>

                {{-- Kata sandi + Ulangi kata sandi --}}
                <div class="auth-row-2">
                    <div class="auth-field @error('password') has-error @enderror">
                        <label for="password">Kata Sandi</label>
                        <div class="auth-group">
                            <input id="password" type="password" name="password"
                                placeholder="Min. 8 karakter" required autocomplete="new-password">
                            <button type="button" class="auth-eye" data-target="password" aria-label="Lihat password">
                                <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/></svg>
                            </button>
                        </div>
                        @error('password') <p class="auth-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">Ulangi Sandi</label>
                        <div class="auth-group">
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                placeholder="Ulangi kata sandi" required autocomplete="new-password">
                            <button type="button" class="auth-eye" data-target="password_confirmation" aria-label="Lihat password">
                                <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="auth-button" id="btnDaftar">Daftar Sekarang</button>
            </form>

            <p class="auth-text">
                Sudah punya akun? <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
            </p>

        @endif

    </div>

    <a href="{{ url('/') }}" class="auth-back-home">← Kembali ke beranda</a>

    <script>
        // Nomor HP: hanya boleh angka dan tanda +
        const phone = document.getElementById('phone');

        if (phone) {
            phone.addEventListener('input', function () {
                phone.value = phone.value.replace(/[^0-9+]/g, '');
            });
        }

        // Cegah klik ganda: tombol dimatikan setelah form dikirim
        const form = document.getElementById('formDaftar');

        if (form) {
            form.addEventListener('submit', function () {
                const tombol = document.getElementById('btnDaftar');

                tombol.disabled = true;
                tombol.textContent = 'Memproses...';
            });
        }
    </script>

</x-guest-layout>