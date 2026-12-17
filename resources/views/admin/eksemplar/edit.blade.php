@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@section('judul', 'Ubah Eksemplar')
@section('konten')
<x-form-shell eyebrow="Data Eksemplar" :judul="'Ubah Eksemplar '.$eksemplar->kode_eksemplar" :kembali="route('admin.buku.show', $eksemplar->id_buku)">
    <div class="info-box mb-3 d-flex justify-content-between align-items-center gap-2">
        <div><div class="small text-muted">Judul buku</div><div class="fw-semibold">{{ $eksemplar->buku->judul }}</div></div>
        @include('partials.badge-eksemplar', ['e' => $eksemplar])
    </div>
    <form method="POST" action="{{ route('admin.eksemplar.update', $eksemplar) }}" data-kunci-simpan>
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label wajib">Kode Eksemplar</label>
                <input type="text" name="kode_eksemplar" value="{{ old('kode_eksemplar', $eksemplar->kode_eksemplar) }}" maxlength="30" pattern="[A-Za-z0-9\-]+" data-pesan="Kode Eksemplar hanya boleh huruf, angka, dan tanda hubung" class="form-control @error('kode_eksemplar') is-invalid @enderror" required>
                @error('kode_eksemplar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Lokasi Rak</label>
                <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak', $eksemplar->lokasi_rak) }}" maxlength="50" class="form-control @error('lokasi_rak') is-invalid @enderror">
                @error('lokasi_rak')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label wajib">Kondisi</label>
                <select name="kondisi" class="form-select" required>
                    @foreach(\App\Models\Eksemplar::KONDISI as $k)
                        <option value="{{ $k }}" @selected(old('kondisi', $eksemplar->kondisi) === $k)>{{ ucfirst($k) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @if($eksemplar->status === 'dipinjam')
            <div class="alert alert-info small mt-3 mb-0 py-2"><i class="bi bi-info-circle me-1"></i> Eksemplar ini sedang dipinjam. Statusnya berubah otomatis saat dikembalikan.</div>
        @endif
        @include('partials.form-aksi', ['batal' => route('admin.buku.show', $eksemplar->id_buku)])
    </form>
</x-form-shell>
@endsection