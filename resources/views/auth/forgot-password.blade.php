<x-guest-layout>

    <div class="auth-card">

        <div class="auth-heading">
            <div class="auth-logo">RM</div>
            <h1>ROYAL MOTOR</h1>
        </div>

        <div class="auth-intro">
            <h2>Lupa Password?</h2>
            <p>
                Tidak perlu khawatir. Masukkan alamat Gmail yang terdaftar dan kami akan
                mengirimkan tautan untuk membuat password baru.
            </p>
        </div>

        {{-- Pesan sukses setelah link reset terkirim --}}
        @if (session('status'))
            <div class="auth-alert auth-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="auth-field @error('email') has-error @enderror">
                <label for="email">Alamat Email / Gmail</label>
                <input id="email" class="auth-input" type="email" name="email"
                    value="{{ old('email', request('email')) }}"
                    placeholder="nama@gmail.com"
                    required autofocus autocomplete="username">

                {{-- Pesan bawaan Laravel (bahasa Inggris) diganti ke bahasa Indonesia --}}
                @foreach ($errors->get('email') as $error)
                    <p class="auth-error">
                        @if ($error === "We can't find a user with that email address.")
                            Email belum terdaftar. Silakan daftar akun terlebih dahulu.
                        @else
                            {{ $error }}
                        @endif
                    </p>
                @endforeach
            </div>

            <button type="submit" class="auth-button">Kirim Link Reset Password</button>
        </form>

        <p class="auth-text">
            <a href="{{ route('login') }}" class="auth-link">← Kembali ke Halaman Login</a>
        </p>

    </div>

</x-guest-layout>