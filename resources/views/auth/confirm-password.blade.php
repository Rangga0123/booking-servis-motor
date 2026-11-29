<x-guest-layout>

    <div class="auth-card">

        <div class="auth-heading">
            <div class="auth-logo">RM</div>
            <h1>ROYAL MOTOR</h1>
        </div>

        <div class="auth-intro">
            <h2>Konfirmasi Password</h2>
            <p>Pastikan keamanan akun kamu sebelum melanjutkan.</p>
        </div>

        <div class="auth-info">
            Ini adalah bagian aman dari aplikasi. Silakan masukkan kembali
            password akun kamu untuk melanjutkan.
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="auth-field @error('password') has-error @enderror">
                <label for="password">Password Akun</label>
                <div class="auth-group">
                    <input id="password" type="password" name="password"
                        placeholder="Masukkan password kamu"
                        required autofocus autocomplete="current-password">
                    <button type="button" class="auth-eye" data-target="password" aria-label="Lihat password">
                        <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/></svg>
                    </button>
                </div>

                {{-- Pesan error jika password salah --}}
                @foreach ($errors->get('password') as $error)
                    <p class="auth-error">{{ $error }}</p>
                @endforeach
            </div>

            <button type="submit" class="auth-button">Konfirmasi dan Lanjutkan</button>
        </form>

    </div>

</x-guest-layout>