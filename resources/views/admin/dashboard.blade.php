@extends('layouts.app')
@section('title', 'Dashboard Super Admin')

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => angka($jumlahKelompok), 'label' => 'Kelompok Tani Terverifikasi', 'ikon' => 'diagram-3', 'url' => route('admin.monitoring.kelompok')])</div>
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => angka($ringkasan['anggota']), 'label' => 'Anggota Petani', 'ikon' => 'people', 'warna' => 'primary', 'url' => route('admin.monitoring.anggota')])</div>
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => angka($ringkasan['luas'], 2).' Ha', 'label' => 'Total Luas Lahan', 'ikon' => 'tree', 'warna' => 'info', 'url' => route('admin.monitoring.lahan')])</div>
        <div class="col-lg-3 col-6">@include('partials.stat', ['nilai' => $menunggu->count(), 'label' => 'Menunggu Verifikasi', 'ikon' => 'hourglass-split', 'warna' => 'warning', 'url' => route('admin.verifikasi.index')])</div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card card-ps mb-4">
                <div class="card-header"><h3 class="card-title">Anggota & Luas Lahan per Kecamatan</h3></div>
                <div class="card-body"><canvas id="grafikKecamatan" height="150"></canvas></div>
            </div>
            <div class="card card-ps mb-4">
                <div class="card-header"><h3 class="card-title">Hasil Panen 6 Bulan Terakhir (ton TBS)</h3></div>
                <div class="card-body"><canvas id="grafikPanen" height="110"></canvas></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-ps mb-4">
                <div class="card-header">
                    <h3 class="card-title">Kelompok Tani Menunggu Verifikasi</h3>
                    <div class="card-tools"><span class="badge text-bg-warning">{{ $menunggu->count() }}</span></div>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($menunggu as $k)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $k->nama_kelompok }}</div>
                                <small class="text-secondary">{{ $k->wilayah }} · daftar {{ $k->created_at->diffForHumans() }}</small>
                            </div>
                            <a href="{{ route('admin.verifikasi.show', $k) }}" class="btn btn-sm btn-success">Verifikasi</a>
                        </li>
                    @empty
                        <li class="list-group-item text-secondary">Tidak ada pendaftaran yang menunggu.</li>
                    @endforelse
                </ul>
            </div>
            <div class="card card-ps mb-4">
                <div class="card-header"><h3 class="card-title">Ringkasan Produksi</h3></div>
                <div class="card-body">
                    <p class="mb-2 d-flex justify-content-between"><span>Total hasil panen tercatat</span><strong>{{ angka($ringkasan['panen_total'] / 1000, 2) }} ton</strong></p>
                    <p class="mb-2 d-flex justify-content-between"><span>Panen bulan ini</span><strong>{{ angka($ringkasan['panen_bulan_ini'] / 1000, 2) }} ton</strong></p>
                    <p class="mb-0 d-flex justify-content-between"><span>Jumlah lahan</span><strong>{{ angka($ringkasan['lahan']) }} lahan</strong></p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafikKecamatan'), {
            type: 'bar',
            data: {
                labels: @json($rekap->pluck('kecamatan')),
                datasets: [
                    { label: 'Anggota', data: @json($rekap->pluck('jumlah_anggota')), backgroundColor: '#2f6f44', borderRadius: 4, yAxisID: 'y' },
                    { label: 'Luas Lahan (Ha)', data: @json($rekap->pluck('luas_lahan')), backgroundColor: '#9cc8a6', borderRadius: 4, yAxisID: 'y1' }
                ]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, position: 'left', title: { display: true, text: 'Anggota' } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Ha' } }
                }
            }
        });
        new Chart(document.getElementById('grafikPanen'), {
            type: 'line',
            data: {
                labels: @json(array_keys($panenBulanan)),
                datasets: [{ label: 'Ton TBS', data: @json(array_values($panenBulanan)), borderColor: '#2f6f44', backgroundColor: 'rgba(47,111,68,.15)', fill: true, tension: .3 }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    </script>
@endpush
