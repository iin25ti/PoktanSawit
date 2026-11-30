@php
    $warna = ['aktif' => 'success', 'disetujui' => 'success', 'menunggu' => 'warning', 'nonaktif' => 'secondary', 'ditolak' => 'danger'][$status] ?? 'secondary';
@endphp
<span class="badge text-bg-{{ $warna }} text-capitalize">{{ $status }}</span>
