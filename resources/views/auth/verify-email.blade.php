<x-guest-layout>

    <div class="auth-card">

        <div class="auth-heading">
            <div class="auth-logo">RM</div>
            <h1>ROYAL MOTOR</h1>
        </div>

        <div class="auth-intro">
            <h2>Verifikasi Email</h2>
            <p>Satu langkah lagi untuk mengaktifkan akun Bengkel Royal Motor kamu.</p>
        </div>

        <div class="auth-info">
            <strong>Periksa kotak masuk Gmail kamu</strong>
            Kami sudah mengirimkan tautan verifikasi ke alamat email yang kamu daftarkan.
            Klik tautan tersebut untuk memverifikasi akun.
        </div>

        {{-- Muncul setelah tombol "Kirim Ulang" ditekan --}}
        @if (session('status') == 'verification-link-sent')
            <div class="auth-alert auth-success">
                Tautan verifikasi baru berhasil dikirim. Silakan periksa Gmail kamu.
            </div>
        @endif

        {{-- Kirim ulang email verifikasi --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="auth-button" style="margin-top: 0;">Kirim Ulang Email Verifikasi</button>
        </form>

        {{-- Keluar dari akun --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="auth-button auth-button-light">Keluar dari Akun</button>
        </form>

    </div>

</x-guest-layout>