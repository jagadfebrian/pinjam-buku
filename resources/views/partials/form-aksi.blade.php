{{-- Tombol Simpan/Batal + penanda form modal (agar modal terbuka lagi jika validasi gagal) --}}
@if(request()->ajax())
    <input type="hidden" name="_modal" value="{{ request()->fullUrl() }}">
    <input type="hidden" name="_modal_ukuran" value="{{ $ukuran ?? '' }}">
@endif
<div class="form-actions">
    @if(request()->ajax())
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
    @else
        <a href="{{ $batal }}" class="btn btn-light">Batal</a>
    @endif
    <button class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i> Simpan</button>
</div>
