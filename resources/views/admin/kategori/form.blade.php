@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@section('judul', $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('konten')
<x-form-shell eyebrow="Data Kategori" :judul="$kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori'" :kembali="route('admin.kategori.index')" lebar="640px">
    <form method="POST" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}" data-kunci-simpan>
        @csrf
        @if($kategori->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Kode Klasifikasi</label>
            <input type="text" name="kode_klasifikasi" value="{{ old('kode_klasifikasi', $kategori->kode_klasifikasi) }}" class="form-control @error('kode_klasifikasi') is-invalid @enderror" maxlength="20" placeholder="mis. 800">
            <div class="form-text">Opsional. Nomor kelas DDC, misalnya 800 untuk Sastra.</div>
            @error('kode_klasifikasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-1">
            <label class="form-label wajib">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="form-control @error('nama_kategori') is-invalid @enderror" maxlength="100" required placeholder="mis. Sastra">
            @error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @include('partials.form-aksi', ['batal' => route('admin.kategori.index')])
    </form>
</x-form-shell>
@endsection