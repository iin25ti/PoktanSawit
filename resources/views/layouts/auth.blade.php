<!DOCTYPE html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · PoktanSawit</title>
    {{-- Template: AdminLTE 4 (https://github.com/ColorlibHQ/AdminLTE, lisensi MIT) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/poktansawit.css') }}">
    <style>
        /* ---------- Panel kiri: foto kebun ---------- */
        .hero-foto { position: relative; overflow: hidden; color: #fff; }
        .hero-bg {
            position: absolute;
            inset: 0;
            background: url('{{ asset('images/kebunsawit.jpg') }}') center / cover no-repeat;
            animation: zoomPelan 25s ease-in-out infinite alternate;
        }
        /* Gradasi gelap di bagian atas agar tulisan putih mudah dibaca */
        .hero-foto::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10, 30, 18, .75) 0%, rgba(10, 30, 18, .35) 40%, rgba(10, 30, 18, 0) 65%);
            z-index: 1;
        }
        .hero-isi { position: relative; z-index: 2; padding: 3.5rem; }
        .hero-isi h1 {
            color: #fff;
            font-weight: 700;
            line-height: 1.15;
            max-width: 520px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, .35);
        }
        .hero-isi .auth-brand { color: #fff; }

        /* ---------- Panel kanan: latar hijau muda + kartu putih ---------- */
        .panel-form {
            position: relative;
            overflow: hidden;
            background: linear-gradient(160deg, #eef7f0 0%, #d6eadb 100%);
        }
        /* Hiasan lingkaran lembut */
        .panel-form::before,
        .panel-form::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(47, 111, 68, .08);
        }
        .panel-form::before { width: 420px; height: 420px; top: -140px; right: -140px; }
        .panel-form::after  { width: 300px; height: 300px; bottom: -110px; left: -110px; }

        .kartu-form {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 50px rgba(31, 61, 42, .12);
        }
        .kartu-form .form-control,
        .kartu-form .form-select { background-color: #f6faf7; border-color: #d8e6dc; }
        .kartu-form .form-control:focus,
        .kartu-form .form-select:focus { background-color: #fff; }
        .kartu-form .btn-success { border-radius: 10px; font-weight: 600; }
        .kartu-form h2 { color: #1f3d2a; }
        /* ================= ANIMASI ================= */
        @keyframes zoomPelan   { from { transform: scale(1); } to { transform: scale(1.12); } }
        @keyframes muncul      { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }
        @keyframes geserMasuk  { from { opacity: 0; transform: translateX(40px) scale(.97); } to { opacity: 1; transform: none; } }
        @keyframes melayang    { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-25px, 30px); } }
        @keyframes berputar    { to { transform: rotate(360deg); } }
        @keyframes kilau       { from { left: -60%; } to { left: 130%; } }

        /* Logo & judul muncul bergantian */
        .hero-isi .auth-brand { animation: muncul .8s ease-out both; }
        .hero-isi h1          { animation: muncul .9s ease-out .25s both; }
        .hero-isi .auth-brand-ikon i { display: inline-block; animation: berputar 12s linear infinite; }

        /* Kartu formulir meluncur masuk, lalu isian muncul satu per satu */
        .kartu-form { animation: geserMasuk .7s cubic-bezier(.2, .8, .2, 1) .1s both; }
        .kartu-form > *, .kartu-form form > * { animation: muncul .5s ease-out both; }
        .kartu-form form > *:nth-child(2) { animation-delay: .35s; }
        .kartu-form form > *:nth-child(3) { animation-delay: .42s; }
        .kartu-form form > *:nth-child(4) { animation-delay: .49s; }
        .kartu-form form > *:nth-child(5) { animation-delay: .56s; }
        .kartu-form form > *:nth-child(6) { animation-delay: .63s; }
        .kartu-form form > *:nth-child(7) { animation-delay: .70s; }
        .kartu-form > h2 { animation-delay: .2s; }
        .kartu-form > p  { animation-delay: .28s; }
        .kartu-form > p:last-child { animation-delay: .8s; }

        /* Lingkaran hiasan bergerak pelan */
        .panel-form::before { animation: melayang 14s ease-in-out infinite; }
        .panel-form::after  { animation: melayang 18s ease-in-out infinite reverse; }

        /* Efek kartu & tombol saat disentuh kursor */
        .kartu-form { transition: box-shadow .3s, transform .3s; }
        .kartu-form:hover { box-shadow: 0 28px 60px rgba(31, 61, 42, .18); transform: translateY(-3px); }
        .kartu-form .form-control, .kartu-form .form-select { transition: background-color .2s, border-color .2s, box-shadow .2s, transform .2s; }
        .kartu-form .form-control:focus, .kartu-form .form-select:focus { transform: translateY(-1px); }
        .kartu-form .btn-success { position: relative; overflow: hidden; transition: transform .2s, box-shadow .2s; }
        .kartu-form .btn-success:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(47, 111, 68, .35); }
        .kartu-form .btn-success::after {
            content: ""; position: absolute; top: 0; left: -60%; width: 40%; height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .35), transparent);
            transform: skewX(-20deg);
        }
        .kartu-form .btn-success:hover::after { animation: kilau .8s ease; }

        /* Hormati pengaturan "kurangi animasi" di perangkat pengguna */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body class="auth-page">
<div class="row g-0 min-vh-100">
    {{-- Panel kiri: logo + satu kalimat di bagian atas foto --}}
    <div class="col-lg-6 d-none d-lg-block hero-foto">
        <div class="hero-bg"></div>
        <div class="hero-isi">
            <div class="auth-brand mb-5"><span class="auth-brand-ikon"><i class="bi bi-flower1"></i></span> PoktanSawit</div>
            <h1 class="display-5">Kelola kelompok tani sawit dengan mudah.</h1>
        </div>
    </div>

    {{-- Panel kanan: formulir di dalam kartu --}}
    <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5 panel-form">
        <div class="kartu-form">
            <div class="auth-brand auth-brand-gelap d-lg-none mb-4"><span class="auth-brand-ikon"><i class="bi bi-flower1"></i></span> PoktanSawit</div>

            @if (session('success'))
                <div class="alert alert-success d-flex gap-2"><i class="bi bi-check-circle-fill"></i><div>{{ session('success') }}</div></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-triangle-fill"></i><div>{{ session('error') }}</div></div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script>
    // Tombol lihat/sembunyikan kata sandi
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.dataset.togglePassword);
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            btn.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
</body>
</html>
