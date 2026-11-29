@php
    // Breadcrumb di topbar ditentukan dari nama route halaman yang sedang dibuka.
    // Format: [pola route, urutan breadcrumb]
    // Urutannya penting: pola yang lebih spesifik harus ditulis lebih dulu.
    $petaHalaman = [
        ['admin.dashboard',           ['Admin', 'Dashboard']],
        ['admin.pelanggan-pesanan*',  ['Admin', 'Pelanggan', 'Daftar Pesanan']],
        ['admin.pesanan.*',           ['Admin', 'Pelanggan', 'Sampah']],
        ['admin.jadwal-servis*',      ['Admin', 'Pelanggan', 'Jadwal Servis']],
        ['admin.mekanik.create',      ['Admin', 'Data Master', 'Data Mekanik', 'Tambah']],
        ['admin.mekanik.edit',        ['Admin', 'Data Master', 'Data Mekanik', 'Edit']],
        ['admin.mekanik.*',           ['Admin', 'Data Master', 'Data Mekanik']],
        ['admin.informasi-bengkel.*', ['Admin', 'Data Master', 'Informasi Bengkel']],
        ['admin.layanan.create',      ['Admin', 'Data Master', 'Kelola Layanan', 'Tambah']],
        ['admin.layanan.edit',        ['Admin', 'Data Master', 'Kelola Layanan', 'Edit']],
        ['admin.layanan.show',        ['Admin', 'Data Master', 'Kelola Layanan', 'Detail']],
        ['admin.layanan.*',           ['Admin', 'Data Master', 'Kelola Layanan']],
        ['admin.pembayaran.*',        ['Admin', 'Pembayaran']],
        ['admin.laporan.*',           ['Admin', 'Laporan']],
        ['profile.*',                 ['Admin', 'Profil Akun']],
    ];

    // Ambil breadcrumb pertama yang cocok dengan halaman saat ini
    $crumbs = null;

    foreach ($petaHalaman as [$pola, $jalur]) {
        if (request()->routeIs($pola)) {
            $crumbs = $jalur;
            break;
        }
    }

    // Data untuk topbar
    $namaAdmin = auth()->user()->name ?? 'Admin';
    $hariIni = now()->locale('id');

    // Menu sidebar yang harus terbuka sesuai halaman yang sedang dibuka
    $pesananAktif = request()->routeIs('admin.pelanggan-pesanan*')
        || request()->routeIs('admin.pesanan.*')
        || request()->routeIs('admin.jadwal-servis*');

    $masterAktif = request()->routeIs('admin.mekanik.*')
        || request()->routeIs('admin.informasi-bengkel.*')
        || request()->routeIs('admin.layanan.*');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Bengkel Royal Motor</title>

    <!-- Font: Plus Jakarta Sans (modern, ramah, tetap profesional) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ---------- Dasar ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Palet oranye muda: sama persis dengan halaman pelanggan.
           Oranyenya kalem (tidak neon) dan latarnya krem hangat supaya tidak silau. */
        :root {
            --brand: #e07f2e;          /* oranye utama (tombol, fokus) */
            --brand-hover: #cc6f20;    /* oranye hover */
            --brand-dark: #9c5019;     /* oranye tua (teks aksen) */
            --brand-soft: #fef5ec;     /* background halus */
            --brand-border: #f7d8bb;   /* garis oranye muda */
            --brand-ring: rgba(224,127,46,.16);

            --sidebar: #d4772c;        /* warna dasar sidebar */
            --sidebar-active: #a35219; /* menu yang sedang dibuka */
            --sidebar-hover: #e08a40;

            --bg: #fcf8f4;             /* latar halaman: krem hangat */
            --text: #1e293b;
            --muted: #7b879b;
            --border: #ebe3da;
        }

        body {
            min-height: 100vh;
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            font-size: 14px;
            line-height: 1.5;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            width: 278px;
            background: var(--sidebar);
            color: white;
            box-shadow: 8px 0 30px rgba(163,82,25,.14);
            transition: transform .3s ease;
        }

        /* sidebar ditutup lewat tombol menu di topbar */
        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-brand {
            position: relative;
            display: flex;
            align-items: center;
            flex-shrink: 0;
            min-height: 78px;
            padding: 0 25px;
            overflow: hidden;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        /* garis putih di sisi kiri */
        .sidebar-brand::before {
            content: "";
            position: absolute;
            left: 0;
            top: 22px;
            bottom: 22px;
            width: 3px;
            border-radius: 0 5px 5px 0;
            background: #fff;
            box-shadow: 0 0 12px rgba(255,255,255,.45);
        }

        /* kilau putih yang bergerak di atas brand */
        .sidebar-brand::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 65%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.8), transparent);
            animation: goldShimmer 7s ease-in-out infinite;
        }

        @keyframes goldShimmer {
            0%, 35%   { left: -100%; }
            75%, 100% { left: 140%; }
        }

        .brand-title {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .2px;
            line-height: 1.25;
            color: #fff;
        }

        /* "RM" dibuat lebih tegas dengan lencana kecil */
        .brand-rm {
            display: inline-block;
            margin-right: 6px;
            padding: 1px 7px;
            border-radius: 6px;
            background: rgba(255,255,255,.22);
            letter-spacing: .5px;
        }

        .brand-subtitle {
            margin-top: 5px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: rgba(255,255,255,.88);
        }

        /* label di atas daftar menu */
        .menu-label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 16px;
            margin: 0 0 12px;
            color: rgba(255,255,255,.95);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        /* garis tipis setelah label */
        .menu-label::after {
            content: "";
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,.3);
        }

        .sidebar-menu {
            flex: 1;
            padding: 22px 13px;
            overflow-y: auto;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.3);
            border-radius: 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            min-height: 46px;
            padding: 0 16px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: rgba(255,255,255,.95);
            font-size: 14px;
            font-weight: 500;
            letter-spacing: .1px;
            transition: background .2s ease, color .2s ease;
        }

        .menu-link svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            opacity: .95;
        }

        .menu-link:hover {
            background: var(--sidebar-hover);
            color: white;
        }

        /* menu yang sedang dibuka: lebih gelap + garis putih di kiri + teks tebal */
        .menu-link.active {
            background: var(--sidebar-active);
            box-shadow: inset 4px 0 0 #fff, 0 5px 16px rgba(80,35,8,.25);
            color: white;
            font-weight: 700;
        }

        /* ---------- Menu dengan submenu ---------- */
        .menu-link.has-sub {
            border: 0;
            background: transparent;
            text-align: left;
        }

        .menu-link.has-sub:hover {
            background: var(--sidebar-hover);
        }

        .menu-group.open > .has-sub {
            background: rgba(255,255,255,.16);
            color: white;
        }

        /* grup yang berisi halaman aktif: judulnya ikut ditebalkan */
        .menu-group.has-active > .has-sub {
            color: white;
            font-weight: 700;
        }

        /* panah di kanan menu */
        .menu-arrow {
            margin-left: auto;
            width: 16px !important;
            height: 16px !important;
            transform: rotate(-90deg);
            transition: transform .25s ease;
        }

        .menu-group.open .menu-arrow {
            transform: rotate(0deg);
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s ease;
        }

        .menu-group.open .submenu {
            max-height: 400px;
            padding: 6px 0 4px;
        }

        .submenu-link {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 40px;
            padding: 0 18px 0 50px;
            margin-bottom: 3px;
            border-radius: 9px;
            color: rgba(255,255,255,.9);
            font-size: 13px;
            font-weight: 400;
            transition: background .2s ease, color .2s ease;
        }

        /* titik kecil penanda submenu */
        .submenu-link::before {
            content: "";
            position: absolute;
            left: 27px;
            top: 50%;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
            opacity: .55;
            transform: translateY(-50%);
        }

        .submenu-link:hover {
            background: var(--sidebar-hover);
            color: white;
        }

        /* submenu aktif: gelap + garis putih di kiri + titik membesar */
        .submenu-link.active {
            background: var(--sidebar-active);
            box-shadow: inset 4px 0 0 #fff;
            color: white;
            font-weight: 700;
        }

        .submenu-link.active::before {
            width: 7px;
            height: 7px;
            opacity: 1;
        }

        /* ---------- Area utama ---------- */
        .main {
            margin-left: 278px;
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        .main.sidebar-collapsed {
            margin-left: 0;
        }

        /* ---------- Topbar ---------- */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 800;
            display: flex;
            align-items: center;
            gap: 14px;
            height: 68px;
            padding: 0 25px;
            background: rgba(255,255,255,.92);
            border-bottom: 1px solid #efe6dc;
            box-shadow: 0 4px 20px rgba(120,70,20,.04);
            backdrop-filter: blur(16px);
        }

        /* garis oranye tipis di bawah topbar */
        .topbar::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            height: 1px;
            background: linear-gradient(
                90deg,
                rgba(224,127,46,0),
                rgba(224,127,46,.55) 18%,
                rgba(224,127,46,.55) 82%,
                rgba(224,127,46,0)
            );
            pointer-events: none;
        }

        .sidebar-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border: 1px solid #ede4da;
            border-radius: 11px;
            background: #fff;
            color: #475569;
            transition: all .2s ease;
        }

        .sidebar-toggle:hover {
            background: var(--brand-soft);
            border-color: var(--brand-border);
            color: var(--brand-hover);
        }

        .topbar-divider {
            flex-shrink: 0;
            width: 1px;
            height: 22px;
            background: #eadfd3;
        }

        .topbar-spacer {
            flex: 1;
            min-width: 15px;
        }

        /* breadcrumb */
        .topbar-crumb {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            font-size: 13px;
        }

        .crumb-item {
            color: #8f98a8;
            font-weight: 500;
            white-space: nowrap;
        }

        .crumb-sep {
            color: #d6cdc3;
            font-weight: 300;
        }

        .crumb-item.is-current {
            padding: 6px 12px;
            border-radius: 8px;
            color: var(--brand-hover);
            background: var(--brand-soft);
            font-weight: 700;
        }

        /* tanggal hari ini */
        .topbar-date {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            gap: 4px;
            min-width: 135px;
            margin-left: 10px;
            padding-right: 20px;
            border-right: 1px solid #e6dccf;
            line-height: 1.3;
        }

        .topbar-date small {
            color: var(--brand-hover);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .topbar-date strong {
            color: #344054;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .1px;
        }

        /* ---------- Profil dan dropdown ---------- */
        .profile-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            min-height: 52px;
            padding: 5px 8px 5px 10px;
            border: 1px solid transparent;
            border-radius: 12px;
            background: transparent;
            text-align: left;
            transition: all .2s ease;
        }

        .profile-trigger:hover,
        .profile-trigger[aria-expanded="true"] {
            background: var(--brand-soft);
            border-color: var(--brand-border);
        }

        .profile-trigger:focus {
            outline: none;
        }

        .profile-trigger:focus-visible {
            outline: 2px solid rgba(224,127,46,.4);
            outline-offset: 2px;
        }

        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            min-width: 42px;
            overflow: hidden;
            border: 2px solid white;
            border-radius: 50%;
            background: linear-gradient(135deg, #fdecda, #f5c08f);
            box-shadow: 0 0 0 1px rgba(224,127,46,.55);
            color: var(--brand-dark);
            font-size: 15px;
            font-weight: 700;
        }

        .avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: 4px;
            min-width: 88px;
        }

        .profile-text strong {
            display: block;
            color: #1e293b;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: .1px;
        }

        .profile-text small {
            display: block;
            color: var(--brand-dark);
            font-size: 10px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .chevron {
            flex-shrink: 0;
            width: 15px;
            height: 15px;
            color: #64748b;
            transition: transform .2s ease;
        }

        .profile-trigger[aria-expanded="true"] .chevron {
            transform: rotate(180deg);
        }

        /* kartu dropdown: selebar tombol profil di atasnya */
        .profile-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            z-index: 1200;
            width: 100%;
            min-width: 176px;
            padding: 6px;
            overflow: hidden;
            border: 1px solid #ede4da;
            border-radius: 12px;
            background: white;
            box-shadow: 0 12px 30px rgba(120,70,20,.1);
        }

        .profile-dropdown.show {
            display: block;
            animation: dropIn .2s ease both;
        }

        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-7px) scale(.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* nama dan peran di dalam dropdown */
        .dropdown-heading {
            margin-bottom: 4px;
            padding: 10px 12px 12px;
            border-bottom: 1px solid #f1e9e0;
        }

        .dropdown-heading strong {
            display: block;
            color: #1e293b;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .1px;
            overflow-wrap: anywhere;
        }

        .dropdown-heading small {
            display: block;
            margin-top: 4px;
            color: var(--brand-dark);
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .dropdown-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 9px;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            transition: background .18s ease, color .18s ease;
        }

        .dropdown-link svg {
            flex-shrink: 0;
            width: 17px;
            height: 17px;
            color: #94a3b8;
            transition: color .18s ease;
        }

        .dropdown-link:hover {
            background: var(--brand-soft);
            color: #1e293b;
        }

        .dropdown-link:hover svg {
            color: var(--brand);
        }

        .dropdown-link:focus-visible {
            outline: 2px solid rgba(224,127,46,.35);
            outline-offset: -2px;
        }

        .dropdown-divider {
            height: 1px;
            margin: 4px 6px;
            background: #f1e9e0;
        }

        .dropdown-link.logout {
            width: 100%;
            border: 0;
            background: transparent;
            color: #dc2626;
            text-align: left;
        }

        .dropdown-link.logout svg {
            color: #dc2626;
        }

        .dropdown-link.logout:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .dropdown-link.logout:hover svg {
            color: #b91c1c;
        }

        /* ---------- Konten halaman ---------- */
        .content {
            max-width: 1600px;
            margin: auto;
            padding: 26px 32px 40px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }

        .breadcrumb {
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 12px;
        }

        /* breadcrumb di dalam halaman disembunyikan karena sudah ada di topbar */
        body.crumb-ready .page-heading .breadcrumb {
            display: none;
        }

        .page-title {
            color: var(--text);
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .page-description {
            margin-top: 8px;
            color: #8390a4;
            font-size: 13px;
            line-height: 1.7;
        }

        /* ---------- Tombol ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border: 0;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .btn-primary {
            background: var(--brand);
            color: white;
            box-shadow: 0 4px 12px rgba(224,127,46,.24);
        }

        .btn-primary:hover {
            background: var(--brand-hover);
            transform: translateY(-1px);
        }

        .btn-dark {
            background: var(--text);
            color: white;
        }

        .btn-dark:hover {
            background: #334155;
        }

        .btn-light {
            border: 1px solid var(--border);
            background: white;
            color: #536682;
        }

        .btn-light:hover {
            background: var(--brand-soft);
            border-color: var(--brand-border);
            color: var(--brand-hover);
        }

        .btn-sm {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
        }

        .btn-edit {
            background: #fbbf24;
            color: #3b2600;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        /* ---------- Notifikasi ---------- */
        .notice {
            position: relative;
            padding: 14px 44px 14px 16px;
            margin-bottom: 18px;
            border-radius: 11px;
            font-size: 13px;
            line-height: 1.7;
            transition: opacity .2s ease;
        }

        .notice-success {
            background: #e8f8ef;
            color: #137849;
            border: 1px solid #bcebd0;
        }

        .notice-error {
            background: #fff0f2;
            color: #bd263e;
            border: 1px solid #ffd1d8;
        }

        .notice ul {
            margin-top: 6px;
            padding-left: 20px;
        }

        .notice-close {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 26px;
            height: 26px;
            padding: 0;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: inherit;
            font-size: 20px;
            line-height: 1;
            opacity: .6;
            transition: opacity .15s ease, background .15s ease;
        }

        .notice-close:hover {
            opacity: 1;
            background: rgba(0,0,0,.08);
        }

        /* ---------- Kartu statistik ---------- */
        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 22px;
            border: 1px solid #efe6dc;
            border-radius: 15px;
            background: white;
            box-shadow: 0 5px 22px rgba(120,70,20,.04);
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 52px;
            height: 52px;
            border-radius: 14px;
        }

        /* nama class tetap .stat-blue supaya view lama tidak perlu diubah, warnanya sekarang oranye */
        .stat-blue {
            background: var(--brand-soft);
            color: var(--brand);
        }

        .stat-green {
            background: #def6ed;
            color: #19a875;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .stat-number {
            margin-top: 6px;
            color: var(--text);
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -.7px;
        }

        /* ---------- Panel dan tabel ---------- */
        .panel {
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: white;
            box-shadow: 0 5px 22px rgba(120,70,20,.04);
        }

        .panel-header {
            padding: 20px 23px;
            border-bottom: 1px solid #f0e8de;
        }

        .panel-title {
            font-size: 17px;
            font-weight: 700;
        }

        .panel-subtitle {
            margin-top: 5px;
            color: #8392aa;
            font-size: 13px;
        }

        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 16px;
        }

        .search-input {
            flex: 1;
            min-width: 190px;
            padding: 12px 14px;
            border: 1px solid #e8dfd5;
            border-radius: 9px;
            background: #fdfaf7;
            outline: none;
            color: #243653;
            font-size: 14px;
        }

        .search-input:focus,
        .form-control:focus {
            border-color: var(--brand);
            background: white;
            box-shadow: 0 0 0 .25rem var(--brand-ring);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 780px;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: var(--brand-soft);
        }

        th {
            padding: 15px 20px;
            border-bottom: 1px solid var(--brand-border);
            color: #8a4516;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .25px;
            white-space: nowrap;
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #f0e8de;
            color: #475569;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background: #fdfaf6;
        }

        tbody tr:hover {
            background: var(--brand-soft);
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .col-no {
            width: 70px;
            text-align: center;
        }

        .mechanic-name {
            color: #1e293b;
            font-size: 15px;
            font-weight: 700;
        }

        .mechanic-id {
            margin-top: 5px;
            color: #94a1b6;
            font-size: 12px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-active {
            color: #0f7a4d;
            background: #d6f5e5;
        }

        .status-inactive {
            color: #5f6c82;
            background: #e6eaf1;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .delete-form {
            display: inline-flex;
        }

        .empty-state {
            padding: 44px 18px;
            color: #8190a8;
            font-size: 14px;
            text-align: center;
        }

        .table-footer {
            padding: 14px 22px;
            border-top: 1px solid #f0e8de;
            background: #fefcfa;
            color: #8190a8;
            font-size: 13px;
        }

        /* ---------- Form ---------- */
        .form-card {
            max-width: 720px;
            padding: 28px;
        }

        .form-grid {
            display: grid;
            gap: 20px;
            margin-top: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e293b;
            font-size: 14px;
            font-weight: 700;
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e8dfd5;
            border-radius: 9px;
            background: #fdfaf7;
            outline: none;
            color: #243653;
            font-size: 14px;
            transition: border .2s ease, box-shadow .2s ease;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 6px;
        }
    </style>

    @stack('styles')
</head>

<body class="{{ $crumbs ? 'crumb-ready' : '' }}">

{{-- Sidebar --}}
<aside id="sidebar" class="sidebar">

    <div class="sidebar-brand">
        <div>
            <div class="brand-title"><span class="brand-rm">RM</span>Royal Motor</div>
            <div class="brand-subtitle">Panel Admin Bengkel</div>
        </div>
    </div>

    <nav class="sidebar-menu">

        <div class="menu-label">Menu Utama</div>

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 11 12 4l9 7"/>
                <path d="M5 10v10h14V10"/>
                <path d="M9 20v-6h6v6"/>
            </svg>

            Dashboard
        </a>

        {{-- Pelanggan --}}
        <div class="menu-group {{ $pesananAktif ? 'open has-active' : '' }}">

            <button type="button" class="menu-link has-sub" onclick="toggleSubmenu(this)">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>

                Pelanggan

                <svg class="menu-arrow" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>

            <div class="submenu">
                <a href="{{ route('admin.pelanggan-pesanan') }}"
                   class="submenu-link {{ request()->routeIs('admin.pelanggan-pesanan*') ? 'active' : '' }}">
                    Daftar Riwayat Pesanan
                </a>

                <a href="{{ route('admin.jadwal-servis') }}"
                   class="submenu-link {{ request()->routeIs('admin.jadwal-servis*') ? 'active' : '' }}">
                    Jadwal Servis
                </a>
            </div>
        </div>

        {{-- Data master --}}
        <div class="menu-group {{ $masterAktif ? 'open has-active' : '' }}">

            <button type="button" class="menu-link has-sub" onclick="toggleSubmenu(this)">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="6" rx="1"/>
                    <rect x="3" y="14" width="18" height="6" rx="1"/>
                </svg>

                Data Master

                <svg class="menu-arrow" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>

            <div class="submenu">
                <a href="{{ route('admin.mekanik.index') }}"
                   class="submenu-link {{ request()->routeIs('admin.mekanik.*') ? 'active' : '' }}">
                    Kelola Data Mekanik
                </a>

                <a href="{{ route('admin.informasi-bengkel.index') }}"
                   class="submenu-link {{ request()->routeIs('admin.informasi-bengkel.*') ? 'active' : '' }}">
                    Kelola Informasi Bengkel
                </a>

                <a href="{{ route('admin.layanan.index') }}"
                   class="submenu-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                    Kelola Layanan &amp; Harga
                </a>
            </div>
        </div>

        {{-- Pembayaran --}}
        <a href="{{ route('admin.pembayaran.index') }}"
           class="menu-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="M3 10h18M7 15h4"/>
            </svg>

            Pembayaran
        </a>

        {{-- Laporan --}}
        <a href="{{ route('admin.laporan.index') }}"
           class="menu-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19V5M4 19h16"/>
                <path d="M8 16v-5M12 16V8M16 16v-9"/>
            </svg>

            Laporan
        </a>

    </nav>
</aside>

{{-- Area utama --}}
<div class="main">

    <header class="topbar">

        {{-- Tombol buka/tutup sidebar --}}
        <button type="button" class="sidebar-toggle"
                onclick="toggleSidebar()"
                aria-label="Tampilkan atau sembunyikan menu"
                aria-controls="sidebar">

            <svg width="22" height="22" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round">
                <path d="M4 6h16"/>
                <path d="M4 12h16"/>
                <path d="M4 18h16"/>
            </svg>
        </button>

        <span class="topbar-divider"></span>

        {{-- Breadcrumb --}}
        <nav class="topbar-crumb" id="topbarCrumb" aria-label="Breadcrumb">
            @if ($crumbs)
                @foreach ($crumbs as $item)
                    <span class="crumb-item {{ $loop->last ? 'is-current' : '' }}">{{ $item }}</span>
                    @if (! $loop->last)<span class="crumb-sep">/</span>@endif
                @endforeach
            @else
                <span class="crumb-item is-current">@yield('title', 'Admin')</span>
            @endif
        </nav>

        <div class="topbar-spacer"></div>

        {{-- Tanggal hari ini --}}
        <div class="topbar-date">
            <small>{{ $hariIni->translatedFormat('l') }}</small>
            <strong>{{ $hariIni->translatedFormat('j F Y') }}</strong>
        </div>

        {{-- Profil dan menu dropdown --}}
        <div class="profile-wrap" id="profileWrap">

            <button type="button" class="profile-trigger"
                    id="profileTrigger" aria-expanded="false"
                    aria-controls="profileDropdown"
                    onclick="toggleProfileDropdown()">

                <div class="avatar">
                    @if (auth()->user()->profile_photo_url)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="Foto profil">
                    @else
                        {{ strtoupper(substr($namaAdmin, 0, 1)) }}
                    @endif
                </div>

                <div class="profile-text">
                    <strong>{{ $namaAdmin }}</strong>
                    <small>Administrator</small>
                </div>

                <svg class="chevron" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>

            <div class="profile-dropdown" id="profileDropdown">

                <div class="dropdown-heading">
                    <strong>{{ $namaAdmin }}</strong>
                    <small>Akun Administrator</small>
                </div>

                <a href="{{ route('profile.edit') }}" class="dropdown-link">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>

                    Profil Akun
                </a>

                <div class="dropdown-divider"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="dropdown-link logout">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path d="M10 17l5-5-5-5M15 12H3M21 19V5a2 2 0 0 0-2-2h-6"/>
                        </svg>

                        Logout
                    </button>
                </form>
            </div>
        </div>

    </header>

    {{-- Isi halaman dari masing-masing view --}}
    <main class="content">
        @yield('content')
    </main>

</div>

<script>
    /* ---------- Submenu sidebar ---------- */

    // Buka atau tutup submenu saat tombol Pelanggan / Data Master diklik
    function toggleSubmenu(tombol) {
        tombol.parentElement.classList.toggle('open');
    }


    /* ---------- Sidebar ---------- */

    // Tutup atau buka sidebar lewat tombol menu di topbar
    function toggleSidebar() {
        const tutup = document.getElementById('sidebar').classList.toggle('collapsed');

        document.querySelector('.main').classList.toggle('sidebar-collapsed', tutup);
    }


    /* ---------- Dropdown profil ---------- */

    const dropdownProfil = document.getElementById('profileDropdown');
    const tombolProfil   = document.getElementById('profileTrigger');
    const wadahProfil    = document.getElementById('profileWrap');

    function aturDropdown(buka) {
        dropdownProfil.classList.toggle('show', buka);
        tombolProfil.setAttribute('aria-expanded', buka ? 'true' : 'false');
    }

    function toggleProfileDropdown() {
        aturDropdown(!dropdownProfil.classList.contains('show'));
    }

    // Klik di luar dropdown = dropdown tertutup
    document.addEventListener('click', function (event) {
        if (!wadahProfil.contains(event.target)) {
            aturDropdown(false);
        }
    });

    // Tekan Esc = dropdown tertutup
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            aturDropdown(false);
        }
    });


    /* ---------- Tombol tutup (x) di notifikasi ---------- */

    document.querySelectorAll('.notice').forEach(function (notice) {
        // Lewati kalau notifikasi ini sudah punya tombol tutup
        if (notice.querySelector('.notice-close')) return;

        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'notice-close';
        tombol.setAttribute('aria-label', 'Tutup');
        tombol.innerHTML = '&times;';

        tombol.addEventListener('click', function () {
            notice.style.opacity = '0';
            setTimeout(function () { notice.remove(); }, 200);
        });

        notice.appendChild(tombol);
    });


    /* ---------- Breadcrumb cadangan ---------- */

    // Kalau halaman tidak terdaftar di $petaHalaman (bagian atas file),
    // breadcrumb diambil dari elemen .breadcrumb di dalam halaman itu sendiri.
    (function () {
        if (document.body.classList.contains('crumb-ready')) return;

        const crumb  = document.getElementById('topbarCrumb');
        const sumber = document.querySelector('.content .breadcrumb');

        if (!crumb || !sumber) return;

        // Pecah teks "Admin / Dashboard" jadi bagian-bagiannya
        const bagian = sumber.textContent
            .split('/')
            .map(function (teks) { return teks.trim(); })
            .filter(Boolean);

        if (!bagian.length) return;

        crumb.textContent = '';

        bagian.forEach(function (teks, urutan) {
            const terakhir = urutan === bagian.length - 1;

            const item = document.createElement('span');
            item.className = 'crumb-item' + (terakhir ? ' is-current' : '');
            item.textContent = teks;
            crumb.appendChild(item);

            if (!terakhir) {
                const pemisah = document.createElement('span');
                pemisah.className = 'crumb-sep';
                pemisah.textContent = '/';
                crumb.appendChild(pemisah);
            }
        });

        document.body.classList.add('crumb-ready');
    })();
</script>

@stack('scripts')

</body>
</html>