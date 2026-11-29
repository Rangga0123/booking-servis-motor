<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Bengkel Royal Motor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ===== DASAR ===== */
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

        /* ===== HALAMAN: kartu di tengah layar, latar oranye kalem seperti login ===== */
        .auth-page {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 24px 16px;
            background: linear-gradient(135deg, #c96a1f 0%, #e38a3f 100%);
        }

        /* ===== KARTU ===== */
        .auth-card {
            width: 100%;
            max-width: 400px;
            padding: 32px 30px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 15px 35px rgba(80, 35, 8, .22);
        }

        .auth-card.lebar { max-width: 480px; }

        /* Logo + nama */
        .auth-heading { margin-bottom: 20px; text-align: center; }

        .auth-logo {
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

        .auth-heading h1 { font-size: 22px; font-weight: 700; }

        /* Judul halaman + penjelasan */
        .auth-intro { margin-bottom: 20px; text-align: center; }
        .auth-intro h2 { font-size: 20px; font-weight: 700; color: var(--text); }
        .auth-intro p { margin-top: 6px; font-size: 13px; line-height: 1.7; color: var(--abu); }

        /* ===== PESAN ===== */
        .auth-alert {
            margin-bottom: 16px;
            padding: 10px 13px;
            border-radius: 8px;
            font-size: 12.5px;
            line-height: 1.6;
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .auth-alert ul { padding-left: 18px; }
        .auth-success { color: #15803d; background: #f0fdf4; border-color: #bbf7d0; }

        .auth-info {
            margin-bottom: 18px;
            padding: 14px;
            border: 1px solid var(--brand-border);
            border-radius: 10px;
            font-size: 12.5px;
            line-height: 1.7;
            color: var(--abu);
            background: var(--brand-soft);
        }

        .auth-info strong { display: block; margin-bottom: 4px; color: var(--brand-dark); }

        /* ===== FORM ===== */
        .auth-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 12px; }

        .auth-field { min-width: 0; margin-bottom: 16px; }
        .auth-field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #64748b; }

        .auth-input,
        .auth-group {
            width: 100%;
            height: 42px;
            border: 1px solid #e8dfd5;
            border-radius: 8px;
            background: #fdfaf7;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .auth-input { padding: 0 12px; outline: none; font-size: 14px; }

        .auth-input:focus,
        .auth-group:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 .25rem rgba(224, 127, 46, .18);
        }

        /* Kolom password + ikon mata */
        .auth-group { display: flex; align-items: stretch; overflow: hidden; }

        .auth-group input {
            flex: 1;
            min-width: 0;
            padding: 0 12px;
            border: 0;
            outline: none;
            background: #fdfaf7;
            font-size: 14px;
        }

        .auth-eye {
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

        .auth-eye:hover { color: var(--brand-hover); }
        .auth-eye svg { width: 16px; height: 16px; }

        /* Kolom yang salah diisi diberi garis merah */
        .auth-field.has-error .auth-input,
        .auth-field.has-error .auth-group { border-color: #fca5a5; }

        .auth-hint { margin-top: 5px; font-size: 11.5px; color: #94a3b8; }
        .auth-error { margin-top: 5px; font-size: 12px; color: #b91c1c; }

        /* ===== TOMBOL & LINK ===== */
        .auth-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 44px;
            margin-top: 8px;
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

        .auth-button:hover { background: var(--brand-hover); }
        .auth-button:disabled { opacity: .7; cursor: wait; }

        .auth-button-light {
            margin-top: 12px;
            border: 1px solid #e8dfd5;
            color: var(--abu);
            background: #fff;
            box-shadow: none;
        }

        .auth-button-light:hover { color: var(--brand-dark); background: var(--brand-soft); }

        .auth-link { font-weight: 600; color: var(--brand-hover); }
        .auth-link:hover { color: var(--brand-dark); text-decoration: underline; }

        .auth-text { margin-top: 18px; text-align: center; font-size: 13px; color: var(--abu); }

        .auth-back-home { margin-top: 18px; font-size: 13px; color: rgba(255, 255, 255, .92); }
        .auth-back-home:hover { color: #fff; text-decoration: underline; }

        /* ===== TAMPILAN SETELAH DAFTAR ===== */
        .auth-state { text-align: center; }

        .auth-state-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            border-radius: 50%;
            font-size: 26px;
            font-weight: 700;
        }

        .auth-state-icon.oranye { color: var(--brand-hover); background: var(--brand-soft); }
        .auth-state-icon.hijau { color: #16834b; background: #eaf8f0; }

        .auth-state h2 { font-size: 20px; font-weight: 700; }
        .auth-state p { margin-top: 10px; font-size: 13px; line-height: 1.7; color: var(--abu); }

        .auth-state-email {
            margin: 16px 0 4px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--brand-dark);
            background: var(--brand-soft);
            overflow-wrap: anywhere;
        }
    </style>
</head>

<body>
    <main class="auth-page">
        {{ $slot }}
    </main>

    <script>
        // Ikon mata: ganti jenis kolom antara password (titik-titik) dan text (terlihat)
        document.querySelectorAll('.auth-eye').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const kolom = document.getElementById(tombol.dataset.target);

                kolom.type = kolom.type === 'password' ? 'text' : 'password';
                tombol.style.color = kolom.type === 'text' ? '#cc6f20' : '';
            });
        });
    </script>
</body>
</html>