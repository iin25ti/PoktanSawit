{{-- Tombol hapus dengan konfirmasi. Parameter: $url, $pesan (opsional), $label (opsional) --}}
<form action="{{ $url }}" method="POST" class="d-inline" onsubmit="return confirm('{{ $pesan ?? 'Yakin ingin menghapus data ini?' }}')">
    @csrf @method('DELETE')
    <button class="btn btn-link btn-sm text-danger p-0 text-decoration-none">{{ $label ?? 'Hapus' }}</button>
</form>
