{{-- Small box AdminLTE. Parameter: $nilai, $label, $ikon, $warna (opsional), $url (opsional) --}}
<div class="small-box text-bg-{{ $warna ?? 'success' }}">
    <div class="inner">
        <h3>{{ $nilai }}</h3>
        <p>{{ $label }}</p>
    </div>
    <i class="small-box-icon bi bi-{{ $ikon }}"></i>
    @isset($url)
        <a href="{{ $url }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat detail <i class="bi bi-arrow-right-circle"></i>
        </a>
    @endisset
</div>
