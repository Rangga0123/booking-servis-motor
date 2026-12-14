<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ROYAL MOTOR</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        /* Palet oranye kalem: sama dengan layout admin dan pelanggan */
        :root {
            --brand: #e07f2e;
            --brand-hover: #cc6f20;
            --brand-dark: #9c5019;
            --brand-soft: #fef5ec;
            --brand-border: #f7d8bb;
            --text: #1e293b;
            --abu: #64748b;
        }

        body {
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a { text-decoration: none; }
        button, input { font: inherit; }

        /* Halaman: kartu di tengah layar */
        .page {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 24px 16px;
            background: linear-gradient(135deg, #c96a1f 0%, #e38a3f 100%);
        }

        /* Kartu login */
        .box {
            width: 100%;
            max-width: 400px;
            padding: 32px 30px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 15px 35px rgba(80, 35, 8, .22);
        }

        /* Logo + judul */
        .heading { margin-bottom: 24px; text-align: center; }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            margin: 0 auto 8px;
            border-radius: 16px;
            background: #000;
            color: #fff;
            font-size: 28px;
            font-weight: 700;
        }

        .heading h1 { font-size: 22px; font-weight: 700; color: var(--text); }

        /* Pesan sukses / error */
        .alert {
            margin-bottom: 16px;
            padding: 10px 13px;
            border-radius: 8px;
            font-size: 12.5px;
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .alert-success { color: #15803d; background: #f0fdf4; border-color: #bbf7d0; }

        /* Form */
        .field { margin-bottom: 16px; }

        /* Hanya label judul kolom (ikon tidak ikut terkena) */
        .field > label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
        }

        /* Baris input: kotak ikon + kolom isian */
        .input-group {
            display: flex;
            align-items: stretch;
            height: 42px;
            border: 1px solid #e8dfd5;
            border-radius: 8px;
            overflow: hidden;
            background: #fdfaf7;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .input-group:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 .25rem rgba(224, 127, 46, .18);
        }

        /* Kolom yang salah diberi garis merah */
        .input-group.salah { border-color: #fca5a5; }

        /* Ikon amplop/gembok: bisa diklik untuk memfokuskan kolom */
        .icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            color: #a39a90;
            background: #fdfaf7;
            border-right: 1px solid #e8dfd5;
            cursor: pointer;
        }

        .icon-box:hover { color: var(--brand-hover); }
        .icon-box svg { width: 16px; height: 16px; }

        .input-group input {
            flex: 1;
            min-width: 0;
            padding: 0 12px;
            border: 0;
            outline: none;
            background: #fdfaf7;
            font-size: 14px;
        }

        /* Tombol ikon mata */
        .eye {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            border: 0;
            border-left: 1px solid #e8dfd5;
            color: #a39a90;
            background: #fdfaf7;
            cursor: pointer;
        }

        .eye:hover { color: var(--brand-hover); }
        .eye svg { width: 16px; height: 16px; }

        /* "Ingat saya" dan "Lupa password?" */
        .options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .remember { display: flex; align-items: center; gap: 6px; color: var(--abu); cursor: pointer; }
        .remember input { accent-color: var(--brand); }

        .link { font-weight: 600; color: var(--brand-hover); }
        .link:hover { color: var(--brand-dark); text-decoration: underline; }

        /* Tombol masuk */
        .button {
            width: 100%;
            height: 44px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: var(--brand);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(224, 127, 46, .24);
            transition: background .2s ease;
        }

        .button:hover { background: var(--brand-hover); }

        .back-home { margin-top: 18px; font-size: 13px; color: rgba(255,255,255,.92); }
        .back-home:hover { color: #fff; text-decoration: underline; }

        /* HP: huruf input 16px supaya iPhone tidak zoom sendiri */
        @media (max-width: 480px) {
            .box { padding: 24px 18px; }
            .input-group input { font-size: 16px; }
        }
    </style>
</head>

<body>
<div class="page">

    <main class="box">

        <div class="heading">
            <div class="logo">RM</div>
            <h1>ROYAL MOTOR</h1>
        </div>

        {{-- Pesan sukses (misal setelah reset password) --}}
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Pesan error dalam bahasa Indonesia --}}
        @if ($errors->any())
            @php
                $pesan = $errors->first();

                // Cadangan: kalau pesan bawaan Laravel masih bahasa Inggris, ganti ke bahasa Indonesia
                if ($pesan === 'These credentials do not match our records.') {
                    $pesan = 'Email atau password salah. Periksa lagi lalu coba masuk kembali.';
                } elseif (preg_match('/Too many login attempts.*?(\d+)\s*seconds?/i', $pesan, $cocok)) {
                    $pesan = 'Terlalu banyak percobaan login. Coba lagi dalam ' . $cocok[1] . ' detik.';
                } elseif ($pesan === 'The email field is required.') {
                    $pesan = 'Email wajib diisi.';
                } elseif ($pesan === 'The password field is required.') {
                    $pesan = 'Password wajib diisi.';
                } elseif ($pesan === 'The email field must be a valid email address.') {
                    $pesan = 'Format email tidak valid.';
                }
            @endphp
            <div class="alert">{{ $pesan }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Alamat Email</label>
                <div class="input-group {{ $errors->any() ? 'salah' : '' }}">
                    <label class="icon-box" for="email">
                        <svg viewBox="0 0 16 16" fill="currentColor"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/></svg>
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        placeholder="nama@gmail.com" required autofocus autocomplete="username"
                        list="daftarEmail">
                    <datalist id="daftarEmail"></datalist>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-group {{ $errors->any() ? 'salah' : '' }}">
                    <label class="icon-box" for="password">
                        <svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2Zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2ZM5 8h6a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z"/></svg>
                    </label>
                    <input id="password" type="password" name="password"
                        placeholder="••••••••" required autocomplete="current-password">
                    <button type="button" class="eye" id="togglePassword" aria-label="Lihat password">
                        <svg viewBox="0 0 16 16" fill="currentColor" id="eyeIcon"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Z"/></svg>
                    </button>
                </div>
            </div>

            <div class="options">
                <label class="remember">
                    <input type="checkbox" name="remember" value="1"> Ingat saya
                </label>
                <a class="link" href="{{ route('password.request') }}">Lupa password?</a>
            </div>

            <button type="submit" class="button">Masuk ke Akun</button>
        </form>

    </main>

    <a href="{{ url('/') }}" class="back-home">← Kembali ke beranda</a>

</div>

<script>
    // Ikon mata: ganti jenis kolom antara password (titik-titik) dan text (terlihat)
    const tombol = document.getElementById('togglePassword');
    const kolom = document.getElementById('password');

    tombol.addEventListener('click', function () {
        kolom.type = kolom.type === 'password' ? 'text' : 'password';
        tombol.style.color = kolom.type === 'text' ? '#cc6f20' : '';
    });

    // Tampilkan email yang pernah dipakai login (hanya email, tanpa password)
    const daftarEmail = document.getElementById('daftarEmail');
    let tersimpan = [];

    try { tersimpan = JSON.parse(localStorage.getItem('rm_emails')) || []; } catch (e) {}

    tersimpan.forEach(function (email) {
        const opsi = document.createElement('option');
        opsi.value = email;
        daftarEmail.appendChild(opsi);
    });

    // Simpan email saat form dikirim dan "Ingat saya" dicentang
    document.querySelector('form').addEventListener('submit', function () {
        const remember = document.querySelector('input[name="remember"]').checked;
        const email = document.getElementById('email').value.trim();

        if (remember && email) {
            tersimpan = [email].concat(tersimpan.filter(function (e) { return e !== email; })).slice(0, 5);
            try { localStorage.setItem('rm_emails', JSON.stringify(tersimpan)); } catch (e) {}
        }
    });
</script>

</body>
</html>