@extends('layouts.app')
@section('judul', 'Data Buku')
@section('konten')
<x-page-header eyebrow="Data Buku" judul="Data Judul Buku" sub="Stok dihitung otomatis dari eksemplar yang berstatus tersedia.">
    <a href="{{ route('admin.buku.create') }}" data-modal-url="{{ route('admin.buku.create') }}" data-modal-ukuran="lg" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Buku</a>
</x-page-header>

<x-filter :kunci="['q', 'kategori']">
    <div class="col-md-6 col-lg-5">
        <label class="form-label">Cari</label>
        <div class="input-ikon"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Judul, penulis, atau ISBN"></div>
    </div>
    <div class="col-md-6 col-lg-4">
        <label class="form-label">Kategori</label>
        @include('partials.pilih-kategori')
    </div>
</x-filter>

<div class="kartu p-3">
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>No.</th><th>Judul</th><th>Penulis</th><th>Penerbit / Tahun</th><th>ISBN</th><th>Kategori</th><th>Stok</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($buku as $b)
                <tr>
                    <td class="text-muted">{{ $buku->firstItem() + $loop->index }}</td>
                    <td><a href="{{ route('admin.buku.show', $b) }}" class="fw-semibold text-decoration-none">{{ $b->judul }}</a></td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->penerbit }}, {{ $b->tahun_terbit }}</td>
                    <td class="text-nowrap small">{{ $b->isbn ?? '-' }}</td>
                    <td><span class="pill pill-netral">{{ $b->kategori->label }}</span></td>
                    <td><span class="pill {{ $b->jumlah_tersedia ? 'pill-success' : 'pill-danger' }}">{{ $b->jumlah_tersedia }} / {{ $b->jumlah_total }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.buku.show', $b) }}" class="btn btn-sm btn-outline-secondary btn-ikon" title="Detail & eksemplar"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.buku.edit', $b) }}" data-modal-url="{{ route('admin.buku.edit', $b) }}" data-modal-ukuran="lg" class="btn btn-sm btn-outline-primary btn-ikon" title="Ubah"><i class="bi bi-pencil"></i></a>
                        @include('partials.hapus', ['url' => route('admin.buku.destroy', $b), 'pesan' => "Hapus buku {$b->judul}?"])
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="kosong"><i class="bi bi-search"></i>Data buku tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
        <div class="small text-muted">Stok = eksemplar tersedia / total eksemplar (tidak termasuk yang hilang).</div>
        {{ $buku->links() }}
    </div>
</div>
@endsection
