<form method="POST" action="{{ $url }}" class="d-inline" data-konfirmasi="{{ $pesan ?? 'Yakin ingin menghapus data ini?' }}">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger btn-ikon" title="Hapus" aria-label="Hapus"><i class="bi bi-trash3"></i></button>
</form>
