<!DOCTYPE html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · PoktanSawit</title>

    {{-- Template: AdminLTE 4 (https://github.com/ColorlibHQ/AdminLTE, lisensi MIT) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/poktansawit.css') }}">
    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
@php
    $user = auth()->user();
    $menu = $user->isSuperAdmin()
        ? [
            ['admin.dashboard', 'admin.dashboard', 'speedometer2', 'Dashboard'],
            '-- Pengelolaan',
            ['admin.verifikasi.index', 'admin.verifikasi.*', 'patch-check', 'Verifikasi Poktan'],
            ['admin.pengguna.index', 'admin.pengguna.*', 'people', 'Kelola Pengguna'],
            '-- Monitoring Data',
            ['admin.monitoring.kelompok', 'admin.monitoring.kelompok*', 'diagram-3', 'Kelompok Tani'],
            ['admin.monitoring.anggota', 'admin.monitoring.anggota', 'person-vcard', 'Anggota Petani'],
            ['admin.monitoring.lahan', 'admin.monitoring.lahan', 'tree', 'Lahan Sawit'],
            ['admin.monitoring.panen', 'admin.monitoring.panen', 'basket', 'Hasil Panen'],
            '-- Data Master',
            ['admin.master.index:kecamatan', 'kecamatan', 'geo-alt', 'Kecamatan'],
            ['admin.master.index:desa', 'desa', 'signpost-split', 'Desa'],
            ['admin.master.index:bibit', 'bibit', 'flower2', 'Jenis Bibit'],
            ['admin.master.index:legalitas', 'legalitas', 'file-earmark-check', 'Status Legalitas'],
            '-- Sistem',
            ['admin.laporan.index', 'admin.laporan.*', 'file-earmark-bar-graph', 'Laporan'],
            ['admin.log.index', 'admin.log.*', 'clock-history', 'Log Aktivitas'],
            ['admin.backup.index', 'admin.backup.*', 'database-down', 'Cadangan Data'],
        ]
        : [
            ['pengguna.dashboard', 'pengguna.dashboard', 'speedometer2', 'Dashboard'],
            ['pengguna.profil.edit', 'pengguna.profil.*', 'house-gear', 'Profil Kelompok'],
            '-- Data Kelompok',
            ['pengguna.anggota.index', 'pengguna.anggota.*', 'people', 'Anggota Petani'],
            ['pengguna.lahan.index', 'pengguna.lahan.*', 'tree', 'Lahan Sawit'],
            ['pengguna.panen.index', 'pengguna.panen.*', 'basket', 'Hasil Panen'],
            '-- Laporan',
            ['pengguna.laporan.index', 'pengguna.laporan.*', 'file-earmark-arrow-down', 'Cetak & Ekspor'],
        ];
@endphp

<div class="app-wrapper">
    {{-- Header --}}
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup menu"><i class="bi bi-list"></i></a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link text-secondary">
                        {{ $user->isSuperAdmin() ? 'Panel Super Admin' : ($user->kelompokTani->nama_kelompok ?? 'Pengurus Kelompok Tani') }}
                    </span>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Layar penuh">
                        <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                        <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                    </a>
                </li>
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <span class="avatar-inisial me-1">{{ strtoupper(mb_substr($user->nama_user, 0, 1)) }}</span>
                        <span class="d-none d-md-inline">{{ $user->nama_user }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <li class="user-header text-bg-success">
                            <span class="avatar-inisial avatar-besar">{{ strtoupper(mb_substr($user->nama_user, 0, 1)) }}</span>
                            <p>
                                {{ $user->nama_user }}
                                <small>{{ $user->isSuperAdmin() ? 'Super Admin' : 'Pengurus Kelompok Tani' }} · {{ $user->email }}</small>
                            </p>
                        </li>
                        <li class="user-footer">
                            <a href="{{ route('akun.edit') }}" class="btn btn-default btn-flat"><i class="bi bi-gear"></i> Akun</a>
                            <form action="{{ route('logout') }}" method="POST" class="float-end">@csrf
                                <button class="btn btn-default btn-flat text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Sidebar --}}
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <span class="brand-image brand-ikon"><i class="bi bi-flower1"></i></span>
                <span class="brand-text fw-semibold">PoktanSawit</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Menu utama">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false">
                    @foreach ($menu as $item)
                        @if (is_string($item))
                            <li class="nav-header">{{ strtoupper(ltrim($item, '- ')) }}</li>
                            @continue
                        @endif
                        @php
                            [$route, $pola, $ikon, $label] = $item;
                            if (str_contains($route, ':')) {
                                [$route, $param] = explode(':', $route);
                                $url = route($route, $param);
                                $aktif = request()->routeIs('admin.master.*') && request()->route('jenis') === $pola;
                            } else {
                                $url = route($route);
                                $aktif = request()->routeIs($pola);
                            }
                        @endphp
                        <li class="nav-item">
                            <a href="{{ $url }}" class="nav-link {{ $aktif ? 'active' : '' }}">
                                <i class="nav-icon bi bi-{{ $ikon }}"></i>
                                <p>{{ $label }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    {{-- Konten --}}
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h3 class="mb-0">@yield('title', 'Dashboard')</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                            @yield('breadcrumb')
                            <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Dashboard')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                @include('partials.alert')
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Bengkel Pemrograman Framework · Politeknik Caltex Riau</div>
        <strong>&copy; {{ date('Y') }} PoktanSawit.</strong> Sistem Informasi Kelompok Tani Kelapa Sawit.
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>
<script src="{{ asset('vendor/adminlte/js/adminlte.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const wrapper = document.querySelector('.sidebar-wrapper');
        if (wrapper && window.innerWidth > 992 && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars) {
            OverlayScrollbarsGlobal.OverlayScrollbars(wrapper, { scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true } });
        }
    });
</script>
@stack('scripts')
</body>
</html>
