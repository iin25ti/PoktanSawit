@extends('layouts.app')
@section('title', 'Dashboard Pengguna')

@section('content')
    @if (! $kelompok->alamat || ! $kelompok->tahun_berdiri || ! $kelompok->kontak)
        <div class="callout callout-warning d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div><strong>Lengkapi profil kelompok Anda.</strong> Alamat sekretariat, tahun berdiri, dan kontak belum diisi.</div>
            <a href="{{ route('pengguna.profil.edit') }}" class="btn btn-sm btn-warning">Lengkapi sekarang</a>
        </div>
    @endif
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="h4 mb-0">{{ $kelompok->nama_kelompok }}</h2>
            <span class="text-muted">{{ $kelompok->wilayah }} · Ketua: {{ $kelompok->nama_ketua }}</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pengguna.anggota.create') }}" class="btn btn-outline-success"><i class="bi bi-person-plus"></i> Anggota</a>
            <a href="{{ route('pengguna.panen.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Catat Panen</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">@include('partials.stat', ['nilai' => angka($ringkasan['anggota']), 'label' => 'Anggota Petani', 'ikon' => 'people'])</div>
        <div class="col-6 col-xl-3">@include('partials.stat', ['nilai' => angka($ringkasan['luas'], 2).' Ha', 'label' => 'Total Luas Lahan ('.$ringkasan['lahan'].' lahan)', 'ikon' => 'tree'])</div>
        <div class="col-6 col-xl-3">@include('partials.stat', ['nilai' => angka($ringkasan['panen_total'] / 1000, 2).' ton', 'label' => 'Total Hasil Panen (TBS)', 'ikon' => 'basket'])</div>
        <div class="col-6 col-xl-3">@include('partials.stat', ['nilai' => angka($ringkasan['panen_bulan_ini'] / 1000, 2).' ton', 'label' => 'Panen Bulan Ini', 'ikon' => 'calendar-check'])</div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-ps h-100">
                <div class="card-header">Grafik Hasil Panen 6 Bulan Terakhir (ton TBS)</div>
                <div class="card-body"><canvas id="grafikPanen" height="140"></canvas></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-ps h-100">
                <div class="card-header d-flex justify-content-between">
                    Panen Terbaru <a href="{{ route('pengguna.panen.index') }}" class="small">Lihat semua</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($panenTerbaru as $p)
                        <li class="list-group-item d-flex justify-content-between">
                            <div>
                                <div class="fw-semibold">{{ $p->lahan->anggota->nama_anggota }}</div>
                                <small class="text-muted">{{ tanggal($p->tanggal_panen) }} · {{ $p->lahan->lokasi_lahan }}</small>
                            </div>
                            <span class="fw-semibold text-success">{{ angka($p->jumlah_tbs_kg) }} kg</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada catatan panen.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafikPanen'), {
            type: 'bar',
            data: {
                labels: @json(array_keys($grafik)),
                datasets: [{ label: 'Ton TBS', data: @json(array_values($grafik)), backgroundColor: '#2f5e3f', borderRadius: 4 }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    </script>
@endpush
