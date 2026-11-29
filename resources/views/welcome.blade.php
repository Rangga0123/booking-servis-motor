<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Motor - Booking Servis Motor</title>

    <style>
        /* ===== DASAR ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #102d4d;
            --navy-gelap: 7, 24, 42;
            --gold: #d8b77d;
            --gold-soft: rgba(216, 183, 125, .16);
            --garis: rgba(255, 255, 255, .2);
            --kartu: rgba(7, 27, 47, .58);
        }

        html, body { height: 100%; }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            color: #fff;
            background: var(--navy);
        }

        a { text-decoration: none; color: inherit; }

        /* ===== SATU LAYAR PENUH (tanpa scroll di laptop/desktop) ===== */
        .page {
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            background-image:
                /* kiri gelap agar teks terbaca, kanan lebih terang agar foto bengkel terlihat */
                linear-gradient(100deg, rgba(var(--navy-gelap), .88) 0%, rgba(var(--navy-gelap), .62) 45%, rgba(var(--navy-gelap), .38) 100%),
                url("{{ asset('images/bengkel-royal.jpg') }}");
            background-size: cover;
            background-position: center;
        }

        .container {
            display: grid;
            grid-template-rows: auto 1fr auto;
            height: 100%;
            width: 100%;
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ===== 1. BAR ATAS ===== */
        .topbar {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 16px;
            padding: clamp(14px, 2.6vh, 24px) 0 4px;
        }

        /* Banner selamat datang: besar, di tengah, huruf serif */
        .welcome-badge {
            justify-self: center;
            padding: 12px 34px;
            color: #f3dcae;
            background: linear-gradient(90deg, rgba(216, 183, 125, .12), rgba(216, 183, 125, .3), rgba(216, 183, 125, .12));
            border: 1px solid rgba(216, 183, 125, .6);
            border-radius: 999px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(17px, 1.9vw, 24px);
            font-weight: 700;
            font-style: italic;
            letter-spacing: .6px;
            text-align: center;
            text-shadow: 0 2px 10px rgba(0, 0, 0, .55);
            box-shadow: 0 6px 22px rgba(0, 0, 0, .28);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
        }

        .brand { display: inline-flex; align-items: center; gap: 12px; }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border: 1px solid var(--gold);
            border-radius: 10px;
            background: rgba(var(--navy-gelap), .6);
            color: var(--gold);
            font-size: 21px;
            font-weight: 800;
        }

        .brand-name { font-size: 21px; font-weight: 700; text-shadow: 0 1px 6px rgba(0,0,0,.5); }
        .brand-sub { font-size: 13px; color: #e3ebf3; text-shadow: 0 1px 6px rgba(0,0,0,.5); }

        /* ===== TOMBOL ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 50px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn-gold {
            border: 1px solid var(--gold);
            background: var(--gold);
            color: var(--navy);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .3);
        }

        .btn-gold:hover { background: #e6c88f; }

        .btn-outline {
            border: 1.5px solid rgba(255, 255, 255, .85);
            background: rgba(var(--navy-gelap), .4);
            color: #fff;
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
        }

        .btn-outline:hover { background: #fff; color: var(--navy); }

        /* ===== PANGGUNG: hero + keunggulan dikelompokkan, jarak rapat ===== */
        .stage {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: clamp(18px, 3.4vh, 34px);
            min-height: 0;
        }

        /* ===== 2. ISI: teks kiri, info bengkel kanan ===== */
        .hero {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            align-items: center;
            gap: 56px;
            min-height: 0;
        }

        .hero-text { text-shadow: 0 2px 12px rgba(0, 0, 0, .5); }

        .hero h1 {
            font-size: clamp(30px, 4.4vw, 48px);
            line-height: 1.15;
            text-wrap: balance;
        }

        .lead {
            margin-top: 16px;
            max-width: 500px;
            font-size: 16px;
            line-height: 1.7;
            color: #eef3f8;
        }

        .cta {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 14px;
            max-width: 500px;
            margin-top: clamp(16px, 3vh, 28px);
        }

        .cta-item { display: flex; flex-direction: column; gap: 8px; }

        .cta-caption {
            font-size: 12.5px;
            color: #e3ebf3;
            text-shadow: 0 1px 6px rgba(0, 0, 0, .5);
        }

        /* Panel informasi bengkel (kaca) */
        .info-panel {
            overflow: hidden;
            border: 1px solid var(--garis);
            border-radius: 16px;
            background: var(--kartu);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            box-shadow: 0 12px 34px rgba(0, 0, 0, .3);
        }

        /* Judul panel: latar emas transparan */
        .info-head {
            padding: 16px 24px;
            background: linear-gradient(90deg, rgba(216, 183, 125, .28), rgba(216, 183, 125, .06));
            border-bottom: 1px solid rgba(216, 183, 125, .35);
        }

        .info-title { font-size: 20px; }
        .info-subtitle { margin-top: 3px; font-size: 13.5px; color: #e3ebf3; }

        .info-body { padding: 4px 24px 8px; }

        .info-row { padding: 12px 0; }
        .info-row + .info-row { border-top: 1px solid var(--garis); }

        .info-label {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 6px;
            background: var(--gold-soft);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: var(--gold);
        }

        .info-value { margin-top: 6px; font-size: 16px; font-weight: 600; }
        .info-note { margin-top: 2px; font-size: 13.5px; line-height: 1.5; color: #e3ebf3; }

        /* ===== 3. KEUNGGULAN ===== */
        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            padding: 0;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            border: 1px solid var(--garis);
            border-radius: 14px;
            background: var(--kartu);
            -webkit-backdrop-filter: blur(8px);
            backdrop-filter: blur(8px);
        }

        .feature-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border: 1px solid var(--gold);
            border-radius: 50%;
            background: var(--gold-soft);
            font-weight: 700;
            color: var(--gold);
        }

        .feature h3 { font-size: 16px; }
        .feature p { margin-top: 2px; font-size: 13.5px; line-height: 1.45; color: #e3ebf3; }

        /* ===== 4. BAWAH ===== */
        .footer {
            padding: 0 0 clamp(8px, 1.6vh, 16px);
            font-size: 12.5px;
            color: #d3deea;
            text-shadow: 0 1px 6px rgba(0, 0, 0, .5);
        }

        /* ===== LAPTOP LAYAR PENDEK ===== */
        @media (max-height: 760px) {
            .hero { gap: 40px; }
            .hero h1 { font-size: 34px; }
            .lead { margin-top: 10px; font-size: 14.5px; line-height: 1.6; }
            .cta .btn { height: 44px; }
            .info-head { padding: 12px 22px; }
            .info-body { padding: 2px 22px 4px; }
            .info-row { padding: 8px 0; }
            .info-value { font-size: 15px; }
            .info-note { font-size: 13px; }
            .feature { padding: 10px 16px; }
            .feature p { font-size: 13px; }
        }

        /* ===== HP & TABLET: satu kolom, boleh digeser ===== */
        @media (max-width: 900px) {
            .page { height: auto; min-height: 100dvh; overflow: visible; }
            .container { height: auto; min-height: 100dvh; }
            .hero { grid-template-columns: 1fr; gap: 28px; padding: 24px 0; }
            .cta { grid-template-columns: 1fr; }
            .features { grid-template-columns: 1fr; }
            .brand-sub { display: none; }
            .topbar { grid-template-columns: 1fr; justify-items: center; }
            .welcome-badge { font-size: 16px; padding: 9px 20px; }
            .stage { gap: 20px; }
        }
    </style>
</head>

<body>
<div class="page">
<div class="container">

    {{-- 1. BAR ATAS (logo saja) --}}
    <header class="topbar">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-logo">RM</div>
            <div>
                <div class="brand-name">Royal Motor</div>
                <div class="brand-sub">Sistem Booking Servis Motor</div>
            </div>
        </a>

        <p class="welcome-badge">Selamat Datang di Bengkel Royal Motor</p>

        <span></span>
    </header>

    <div class="stage">

    {{-- 2. ISI --}}
    <main class="hero">

        {{-- Kiri: judul, penjelasan, tombol --}}
        <div class="hero-text">
            <h1>Servis Motor Lebih Mudah dan Praktis</h1>

            <p class="lead">
                Kami melayani <strong>perawatan dan servis motor</strong> di Mauk, Tangerang.
                Tentukan jadwal kedatangan lebih dulu lewat website, sehingga servis
                lebih teratur dan <strong>tidak perlu menunggu lama</strong>.
            </p>

            <div class="cta">
                <div class="cta-item">
                    <span class="cta-caption">Belum punya akun?</span>
                    <a href="{{ route('register') }}" class="btn btn-gold">Daftar &amp; Mulai Booking</a>
                </div>

                <div class="cta-item">
                    <span class="cta-caption">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                </div>
            </div>
        </div>

        {{-- Kanan: informasi bengkel --}}
        <aside class="info-panel">
            <div class="info-head">
                <h2 class="info-title">Informasi Bengkel</h2>
                <p class="info-subtitle">Datang langsung atau booking dulu lewat website.</p>
            </div>

            <div class="info-body">
                <div class="info-row">
                    <span class="info-label">Lokasi Bengkel</span>
                    <p class="info-value">Jl. Raya Tj. Kait, Ruko</p>
                    <p class="info-note">Sebelah Balai Desa Tj. Anom, Mauk, Tangerang 15131. RT 01 RW 03.</p>
                </div>

                <div class="info-row">
                    <span class="info-label">Layanan Kami</span>
                    <p class="info-value">Servis Rutin &amp; Ganti Oli</p>
                    <p class="info-note">Tune up, rem, kelistrikan, dan perawatan lainnya.</p>
                </div>

                <div class="info-row">
                    <span class="info-label">Pemimpin Bengkel</span>
                    <p class="info-value">Ardi (MR.DADONE)</p>
                    <p class="info-note">Bengkel &amp; servis motor roda dua.</p>
                </div>
            </div>
        </aside>

    </main>

    {{-- 3. KEUNGGULAN BOOKING ONLINE --}}
    <section class="features">
        <div class="feature">
            <div class="feature-number">1</div>
            <div>
                <h3>Booking Online</h3>
                <p>Pilih sendiri jadwal kedatanganmu, tanpa antre.</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-number">2</div>
            <div>
                <h3>Pantau Status Servis</h3>
                <p>Lihat perkembangan servis langsung dari akunmu.</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-number">3</div>
            <div>
                <h3>Layanan &amp; Harga Jelas</h3>
                <p>Cek layanan dan harga sebelum datang ke bengkel.</p>
            </div>
        </div>
    </section>

    </div>

    {{-- 4. BAWAH --}}
    <footer class="footer">
        &copy; {{ date('Y') }} Royal Motor &nbsp;·&nbsp; Tempat Di Map : In Autostar’s
    </footer>

</div>
</div>
</body>
</html>