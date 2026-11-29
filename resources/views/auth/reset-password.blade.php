<x-guest-layout>

    <div class="auth-card">

        <div class="auth-heading">
            <div class="auth-logo">RM</div>
            <h1>ROYAL MOTOR</h1>
        </div>

        <div class="auth-intro">
            <h2>Buat Password Baru</h2>
            <p>Silakan buat password baru untuk mengamankan kembali akun Bengkel Royal Motor kamu.</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            {{-- Token dari link di email (dipakai Laravel untuk memastikan link sah) --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Email --}}
            <div class="auth-field @error('email') has-error @enderror">
                <label for="email">Alamat Email</label>
                <input id="email" class="auth-input" type="email" name="email"
                    value="{{ old('email', $request->email) }}"
                    placeholder="Masukkan email kamu"
                    required autofocus autocomplete="username">
                @foreach ($errors->get('email') as $error)
                    <p class="auth-error">{{ $error }}</p>
                @endforeach
            </div>

            {{-- Password baru --}}
            <div class="auth-field @error('password') has-error @enderror">
                <label for="password">Password Baru</label>
                <div class="auth-group">
                    <input id="password" type="password" name="password"
                        placeholder="Masukkan password baru"
                        required autocomplete="new-password">
                    <button type="button" class="auth-eye" data-target="password" aria-label="Lihat password">
                        <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/></svg>
                    </button>
                </div>
                @foreach ($errors->get('password') as $error)
                    <p class="auth-error">{{ $error }}</p>
                @endforeach
            </div>

            {{-- Ulangi password baru --}}
            <div class="auth-field @error('password_confirmation') has-error @enderror">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <div class="auth-group">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        placeholder="Ulangi password baru"
                        required autocomplete="new-password">
                    <button type="button" class="auth-eye" data-target="password_confirmation" aria-label="Lihat password">
                        <svg viewBox="0 0 16 16" fill="currentColor"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/></svg>
                    </button>
                </div>
                @foreach ($errors->get('password_confirmation') as $error)
                    <p class="auth-error">{{ $error }}</p>
                @endforeach
            </div>

            <button type="submit" class="auth-button">Simpan Password Baru</button>
        </form>

    </div>

</x-guest-layout>