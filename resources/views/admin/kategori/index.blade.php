@extends('layouts.app')
@section('judul', 'Data Kategori')
@section('konten')
<x-page-header eyebrow="Data Buku" judul="Data Kategori" sub="Kelompok koleksi berdasarkan kode klasifikasi (DDC).">
    <a href="{{ route('admin.kategori.create') }}" data-modal-url="{{ route('admin.kategori.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Kategori</a>
</x-page-header>

<x-filter :kunci="['q']">
    <div class="col-md-6 col-lg-5">
        <label class="form-label">Cari</label>
        <div class="input-ikon"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama atau kode klasifikasi"></div>
    </div>
</x-filter>

<div class="kartu p-3">
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th style="width:70px">No.</th><th>Kode Klasifikasi (DDC)</th><th>Nama Kategori</th><th>Jumlah Judul</th><th style="width:110px" class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($kategori as $k)
                <tr>
                    <td class="text-muted">{{ $kategori->firstItem() + $loop->index }}</td>
                    <td>@if($k->kode_klasifikasi)<span class="pill pill-netral">{{ $k->kode_klasifikasi }}</span>@else - @endif</td>
                    <td class="fw-semibold">{{ $k->nama_kategori }}</td>
                    <td>{{ $k->bukus_count }} judul</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.kategori.edit', $k) }}" data-modal-url="{{ route('admin.kategori.edit', $k) }}" class="btn btn-sm btn-outline-primary btn-ikon" title="Ubah"><i class="bi bi-pencil"></i></a>
                        @include('partials.hapus', ['url' => route('admin.kategori.destroy', $k), 'pesan' => "Hapus kategori {$k->nama_kategori}?"])
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="kosong"><i class="bi bi-inbox"></i>Belum ada data kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $kategori->links() }}</div>
</div>
@endsection
