@extends('layouts.app')
@section('judul', $buku->judul)
@section('konten')
<x-page-header eyebrow="Detail Buku" :judul="$buku->judul" :kembali="route('admin.buku.index')">
    <a href="{{ route('admin.buku.edit', $buku) }}" data-modal-url="{{ route('admin.buku.edit', $buku) }}" data-modal-ukuran="lg" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i> Ubah Data Buku</a>
    <form method="POST" action="{{ route('admin.buku.destroy', $buku) }}" data-konfirmasi="Hapus buku {{ $buku->judul }}?">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger"><i class="bi bi-trash3 me-1"></i> Hapus</button>
    </form>
</x-page-header>

<div class="kartu p-3 p-md-4 mb-3">
    <div class="d-flex gap-4 flex-wrap">
        @if($buku->sampul_url)
            <img src="{{ $buku->sampul_url }}" class="sampul sampul-besar" alt="Sampul">
        @else
            <div class="sampul sampul-besar"><i class="bi bi-book"></i></div>
        @endif
        <div class="flex-grow-1">
            <table class="table table-sm table-borderless mb-2" style="max-width: 560px">
                <tr><th style="width:150px">Penulis</th><td>{{ $buku->penulis }}</td></tr>
                <tr><th>Penerbit</th><td>{{ $buku->penerbit }}</td></tr>
                <tr><th>Tahun Terbit</th><td>{{ $buku->tahun_terbit }}</td></tr>
                <tr><th>ISBN</th><td>{{ $buku->isbn ?? '-' }}</td></tr>
                <tr><th>Kategori</th><td><span class="pill pill-netral">{{ $buku->kategori->label }}</span></td></tr>
                <tr><th>Stok</th><td class="fw-semibold">{{ $buku->eksemplar->where('status', 'tersedia')->count() }} tersedia dari {{ $buku->eksemplar->where('kondisi', '!=', 'hilang')->count() }} eksemplar</td></tr>
            </table>
            @if($buku->deskripsi)<p class="text-muted mb-0" style="max-width: 720px">{{ $buku->deskripsi }}</p>@endif
        </div>
    </div>
</div>

<div class="kartu p-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="judul-kartu">Eksemplar ({{ $buku->eksemplar->count() }})</h2>
        <div class="d-flex gap-2 flex-wrap">
            @if(session('label_baru'))
                <a href="{{ route('admin.eksemplar.label', ['ids' => session('label_baru')]) }}" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-upc-scan me-1"></i> Cetak label eksemplar baru</a>
            @endif
            @if($buku->eksemplar->isNotEmpty())
                <a href="{{ route('admin.eksemplar.label', ['buku' => $buku->id]) }}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i> Cetak semua label</a>
            @endif
            <a href="{{ route('admin.eksemplar.create', ['buku' => $buku->id]) }}" data-modal-url="{{ route('admin.eksemplar.create', ['buku' => $buku->id]) }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Eksemplar</a>
        </div>
    </div>
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Kode Eksemplar</th><th>Lokasi Rak</th><th>Kondisi</th><th>Status</th><th>Peminjam</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($buku->eksemplar as $e)
                <tr>
                    <td><code>{{ $e->kode_eksemplar }}</code></td>
                    <td>{{ $e->lokasi_rak ?? '-' }}</td>
                    <td>@include('partials.badge-eksemplar', ['e' => $e, 'tampil' => 'kondisi'])</td>
                    <td>@include('partials.badge-eksemplar', ['e' => $e])</td>
                    <td>
                        @if($e->peminjamanAktif)
                            {{ $e->peminjamanAktif->anggota->name }} <span class="small text-muted">(s.d. {{ tgl($e->peminjamanAktif->tanggal_jatuh_tempo) }})</span>
                        @else - @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.eksemplar.label', ['ids' => [$e->id]]) }}" target="_blank" class="btn btn-sm btn-outline-secondary btn-ikon" title="Cetak label"><i class="bi bi-upc"></i></a>
                        <a href="{{ route('admin.eksemplar.edit', $e) }}" data-modal-url="{{ route('admin.eksemplar.edit', $e) }}" class="btn btn-sm btn-outline-primary btn-ikon" title="Ubah"><i class="bi bi-pencil"></i></a>
                        @include('partials.hapus', ['url' => route('admin.eksemplar.destroy', $e), 'pesan' => "Hapus eksemplar {$e->kode_eksemplar}?"])
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong"><i class="bi bi-inbox"></i>Belum ada eksemplar. Klik "Tambah Eksemplar".</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
</div>
@endsection
