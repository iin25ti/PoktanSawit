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
</head>
<body class="login-page bg-body-secondary auth-bg">
<div class="@yield('box', 'login-box')">
    <div class="login-logo">
        <a href="{{ route('login') }}"><i class="bi bi-flower1 text-success"></i> <b>Poktan</b>Sawit</a>
    </div>
    <div class="card card-outline card-success">
        <div class="card-body login-card-body">
            @include('partials.alert')
            @yield('content')
        </div>
    </div>
    <p class="text-center text-secondary small mt-3">Sistem Informasi Kelompok Tani Kelapa Sawit &copy; {{ date('Y') }}</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('vendor/adminlte/js/adminlte.min.js') }}"></script>
</body>
</html>
