@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@section('judul', $buku->exists ? 'Ubah Buku' : 'Tambah Buku')
@section('konten')
<x-form-shell eyebrow="Data Buku" :judul="$buku->exists ? 'Ubah Data Buku' : 'Tambah Buku'" :kembali="$buku->exists ? route('admin.buku.show', $buku) : route('admin.buku.index')" lebar="880px">
    <form method="POST" enctype="multipart/form-data" action="{{ $buku->exists ? route('admin.buku.update', $buku) : route('admin.buku.store') }}" data-kunci-simpan>
        @csrf
        @if($buku->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label wajib">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" class="form-control @error('judul') is-invalid @enderror" maxlength="255" required>
                @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn', $buku->isbn) }}" class="form-control @error('isbn') is-invalid @enderror" maxlength="20" pattern="[0-9Xx\-]+" data-pesan="ISBN hanya boleh angka, tanda hubung, dan huruf X" placeholder="978-...">
                <div class="form-text">Boleh kosong untuk buku tanpa ISBN.</div>
                @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label wajib">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}" class="form-control @error('penulis') is-invalid @enderror" maxlength="255" required>
                @error('penulis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label wajib">Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" class="form-control @error('penerbit') is-invalid @enderror" maxlength="255" required>
                @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label wajib">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="form-control @error('tahun_terbit') is-invalid @enderror" min="1901" max="{{ date('Y') }}" step="1" required>
                @error('tahun_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label wajib">Kategori</label>
                <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" data-ts data-placeholder="- Pilih kategori -" data-cari="Cari kategori..." required>
                    <option value="">- Pilih kategori -</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}" @selected(old('id_kategori', $buku->id_kategori) == $k->id)>{{ $k->label }}</option>
                    @endforeach
                </select>
                @error('id_kategori')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi / Sinopsis</label>
                <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Boleh kosong">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Sampul</label>
                <div class="d-flex gap-3 align-items-start">
                    @if($buku->sampul_url)
                        <img src="{{ $buku->sampul_url }}" class="sampul" alt="Sampul">
                    @endif
                    <div class="flex-grow-1">
                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" data-maks-mb="2" class="form-control @error('gambar') is-invalid @enderror">
                        <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.</div>
                        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($buku->sampul_url)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus_gambar">
                                <label class="form-check-label" for="hapus_gambar">Hapus sampul</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @include('partials.form-aksi', ['batal' => $buku->exists ? route('admin.buku.show', $buku) : route('admin.buku.index'), 'ukuran' => 'lg'])
    </form>
</x-form-shell>
@endsection