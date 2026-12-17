@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@section('judul', 'Tambah Eksemplar')
@section('konten')
<x-form-shell eyebrow="Data Eksemplar" judul="Tambah Eksemplar" :kembali="$idBuku ? route('admin.buku.show', $idBuku) : route('admin.eksemplar.index')">
    <form method="POST" action="{{ route('admin.eksemplar.store') }}" data-kunci-simpan>
        @csrf
        <div class="mb-3">
            <label class="form-label wajib">Judul Buku</label>
            <select name="id_buku" class="form-select @error('id_buku') is-invalid @enderror" data-ts data-placeholder="- Pilih judul buku -" data-cari="Cari judul atau penulis..." required>
                <option value="">- Pilih judul buku -</option>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}" @selected(old('id_buku', $idBuku) == $b->id)>{{ $b->judul }} — {{ $b->penulis }}</option>
                @endforeach
            </select>
            @error('id_buku')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label wajib">Jumlah Eksemplar</label>
                <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="50" step="1" class="form-control @error('jumlah') is-invalid @enderror" required>
                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label">Kode Eksemplar</label>
                <input type="text" name="kode_eksemplar" value="{{ old('kode_eksemplar') }}" maxlength="30" pattern="[A-Za-z0-9\-]+" data-pesan="Kode Eksemplar hanya boleh huruf, angka, dan tanda hubung" class="form-control @error('kode_eksemplar') is-invalid @enderror" placeholder="Kosongkan = otomatis mulai {{ $kodeBerikutnya }}">
                @error('kode_eksemplar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Lokasi Rak</label>
                <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak') }}" maxlength="50" class="form-control @error('lokasi_rak') is-invalid @enderror" placeholder="mis. Rak A-2">
                @error('lokasi_rak')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label wajib">Kondisi</label>
                <select name="kondisi" class="form-select" required>
                    @foreach(\App\Models\Eksemplar::KONDISI as $k)
                        <option value="{{ $k }}" @selected(old('kondisi', 'baik') === $k)>{{ ucfirst($k) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="alert alert-info small mt-3 mb-0 py-2"><i class="bi bi-info-circle me-1"></i> Status diisi otomatis: kondisi baik = tersedia, rusak/hilang = tidak tersedia.</div>
        @include('partials.form-aksi', ['batal' => $idBuku ? route('admin.buku.show', $idBuku) : route('admin.eksemplar.index')])
    </form>
</x-form-shell>
@endsection